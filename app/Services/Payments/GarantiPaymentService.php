<?php

namespace App\Services\Payments;

use App\Models\Reservations\Reservations;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Mews\Pos\Entity\Card\CreditCardInterface;
use Mews\Pos\Exceptions\HashMismatchException;
use Mews\Pos\Factory\CreditCardFactory;
use Mews\Pos\PosInterface;
use Symfony\Component\HttpFoundation\Request as SymfonyRequest;

class GarantiPaymentService
{
    public function __construct(private PosInterface $pos)
    {
    }

    /**
     * $payload:
     *  - reservation_id (int)
     *  - amount (EUR)
     *  - installment? (int)
     *  - card: { name, number, month, year, cvv }
     */
    public function initiatePayment(array $payload, string $ip): array
    {
        $reservation = Reservations::findOrFail((int)$payload['reservation_id']);
        $cardData = $payload['card'];

        // 1) Kart ülke tespiti
        $cardCountry = $this->detectCardCountry($cardData['number']);
        $isDomestic = $cardCountry === 'TR';

        // 2) Model + para birimi kararı
        $originalAmountEUR = (float)$payload['amount'];
        $decision = $this->decidePaymentModelAndCurrency($originalAmountEUR, $isDomestic);

        // 3) Taksit kuralı
        $installment = (int)($payload['installment'] ?? 0);
        if (!$decision['installment_allowed']) {
            $installment = 0;
        }

        // 4) Sipariş (order)
        $orderId = $reservation->unique_id . '-' . time();
        $callbackUrl = route('payment.3d.response');
        $context = (string)($payload['context'] ?? 'public');
        // Distinct success/fail URLs per context (e.g., agency) so we can decide UX after bank return
        $successUrl = route('payment.3d.response', ['ctx' => $context, 'status' => 'success']);
        $failUrl = route('payment.3d.response', ['ctx' => $context, 'status' => 'fail']);
        $firstCD = $reservation->customerDetails()->first();

        $order = [
            'id' => $orderId,
            'amount' => number_format($decision['final_amount'], 2, '.', ''),
            'currency' => $decision['currency'], // TRY|EUR
            'installment' => $installment,
            'ip' => $ip ?: '127.0.0.1',
            'success_url' => $successUrl,
            'fail_url' => $failUrl,
            'lang' => config('payments.pos.lang', PosInterface::LANG_TR),
            'email' => $firstCD->email ?? 'customer@example.com',
            'name' => $firstCD->name ?? 'Customer Name',
            'user_id' => $reservation->customer_id,
        ];

        // 5) Kart nesnesi (gateway'e özel + kart tipi; yıl/ay sırası doğru)
        $card = $this->createCard($cardData);

        // 6) Payment detail bootstrap (sütun adlarını modelinize göre uyarlayın)
        $paymentDetail = $reservation->paymentDetails()->firstOrCreate([], [
            'payment_gateway' => 'garanti',
            'payment_status' => 'pending',
            'currency' => $order['currency'],
            'amount' => $order['amount'],
        ]);

        // 7) 3D akışı
        if ($decision['model'] === PosInterface::MODEL_3D_SECURE) {
            try {
                $formData = $this->pos->get3DFormData(
                    $order,
                    PosInterface::MODEL_3D_SECURE,
                    PosInterface::TX_TYPE_PAY_AUTH,
                    $card
                );
            } catch (\Throwable $e) {
                Log::error('3D form generation failed', ['error' => $e->getMessage()]);
                return ['success' => false, 'message' => 'Ödeme başlatılırken hata oluştu'];
            }

            Cache::put('pos_order:' . $orderId, $order, now()->addMinutes(30));
            $paymentDetail->update(['transaction_id' => $orderId]);

            return [
                'success' => true,
                'model' => '3D_SECURE',
                'form' => $formData,
                'meta' => [
                    'currency' => $order['currency'],
                    'amount' => $order['amount'],
                    'domestic' => $isDomestic,
                ],
            ];
        }

        // 8) Non-3D akışı (yalnızca config izinliyse bu moda karar verilir)
        try {
            $this->pos->payment(
                PosInterface::MODEL_NON_SECURE,
                $order,
                PosInterface::TX_TYPE_PAY_AUTH,
                $card
            );
        } catch (\Throwable $e) {
            Log::error('Non-3D payment error', ['error' => $e->getMessage(), 'reservation_id' => $reservation->id]);
            return ['success' => false, 'message' => 'Ödeme gerçekleştirilemedi'];
        }

        $response = $this->pos->getResponse();
        $approved = $this->pos->isSuccess();

        // 8.a) Non-3D red → 3D fallback (banka 3D zorlarsa)
        if (!$approved && $this->shouldFallbackTo3D($response)) {
            $fallbackOrderId = $reservation->unique_id . '-' . time() . '-3d';
            $fallbackOrder = $order;
            $fallbackOrder['id'] = $fallbackOrderId;

            try {
                $formData = $this->pos->get3DFormData(
                    $fallbackOrder,
                    PosInterface::MODEL_3D_SECURE,
                    PosInterface::TX_TYPE_PAY_AUTH,
                    $card
                );
            } catch (\Throwable $e) {
                Log::error('Non-3D declined → 3D fallback form failed', ['order_id' => $fallbackOrderId, 'error' => $e->getMessage()]);
                return [
                    'success' => false,
                    'message' => 'Banka 3D doğrulama istiyor ancak 3D formu üretilemedi.',
                    'response' => $response,
                ];
            }

            Cache::put('pos_order:' . $fallbackOrderId, $fallbackOrder, now()->addMinutes(30));
            $paymentDetail->update(['transaction_id' => $fallbackOrderId]);

            return [
                'success' => true,
                'model' => '3D_SECURE',
                'form' => $formData,
                'meta' => [
                    'currency' => $fallbackOrder['currency'],
                    'amount' => $fallbackOrder['amount'],
                    'domestic' => false,
                    'fallback_of' => $orderId,
                    'reason' => 'non3d_declined_requires_3d',
                ],
                'non3d_response' => $response,
            ];
        }

        // 8.b) Non-3D finalizasyon (başarı/başarısız)
        $paymentDetail->update([
            'transaction_id' => $orderId,
            'payment_status' => $approved ? 'paid' : 'failed',
            'payment_data' => $response, // JSON cast varsa dizi saklanabilir
            'paid_at' => $approved ? now() : null,
        ]);

        $reservation->update([
            'payment_status' => $approved ? 'paid' : 'pending',
            'payment_method' => 'credit_card',
            'payment_date' => $approved ? now() : null,
        ]);

        // Send receipts
        $this->sendReceiptEmails($reservation, $approved, $response);

        return [
            'success' => $approved,
            'model' => 'NON_SECURE',
            'response' => $response,
            'reservation_id' => $reservation->id,
            'reservation_unique_id' => $reservation->unique_id,
        ];
    }

    /**
     * 3D callback (banka POST dönüşü).
     * $input: request()->all()
     */
    public function handle3DResponse(array $input): array
    {
        try {
            // Yaygın alanlar: oid | OrderId | order_id
            $orderId = (string)($input['oid'] ?? $input['OrderId'] ?? $input['order_id'] ?? '');
            if (!$orderId) {
                return ['success' => false, 'message' => 'Sipariş numarası bulunamadı'];
            }

            $order = Cache::pull('pos_order:' . $orderId) ?? [];

            try {
                $symfonyRequest = SymfonyRequest::create('', 'POST', $input);
                $this->pos->make3DPayment(
                    $symfonyRequest,
                    $order,
                    PosInterface::TX_TYPE_PAY_AUTH
                );
            } catch (HashMismatchException $e) {
                Log::error('3D hash mismatch', ['order_id' => $orderId, 'error' => $e->getMessage()]);
                return ['success' => false, 'message' => 'Ödeme güvenliği doğrulaması başarısız oldu.'];
            }

            $response = $this->pos->getResponse();
            $approved = $this->pos->isSuccess();

            $message = null;
            if (!$approved) {
                $message = $response['md_error_message']
                    ?? $response['error_message']
                    ?? $response['status_detail']
                    ?? null;

                if (!$message && isset($response['md_status'])) {
                    $message = '3D doğrulaması tamamlanamadı (mdStatus: ' . $response['md_status'] . ').';
                } elseif (!$message && isset($input['mdstatus'])) {
                    $message = '3D doğrulaması tamamlanamadı (mdStatus: ' . $input['mdstatus'] . ').';
                } elseif (!$message && isset($response['proc_return_code'])) {
                    $message = 'Bankadan dönen kod: ' . $response['proc_return_code'];
                }
            }

            // İlgili rezervasyon
            $base = explode('-', $orderId)[0] ?? '';
            $reservation = $base ? Reservations::where('unique_id', 'like', $base . '%')->first() : null;

            if ($reservation) {
                $reservation->paymentDetails()->updateOrCreate(
                    ['transaction_id' => $orderId],
                    [
                        'payment_gateway' => 'garanti',
                        'payment_status' => $approved ? 'paid' : 'failed',
                        'amount' => $order['amount'] ?? null,
                        'currency' => $order['currency'] ?? null,
                        'payment_data' => $response,
                        'paid_at' => $approved ? now() : null,
                    ]
                );

                $reservation->update([
                    'payment_status' => $approved ? 'paid' : 'pending',
                    'payment_method' => 'credit_card',
                    'payment_date' => $approved ? now() : null,
                ]);

                // Send receipt emails to customer and office
                $this->sendReceiptEmails($reservation, $approved, $response);
            }

            return [
                'success' => $approved,
                'response' => $response,
                'reservation_id' => $reservation?->id,
                'reservation_unique_id' => $reservation?->unique_id,
                'message' => $message,
            ];
        } catch (\Throwable $e) {
            Log::error('3D response handling failed', ['e' => $e->getMessage()]);
            return ['success' => false, 'message' => 'Ödeme doğrulaması başarısız'];
        }
    }

    /** Refund operations */
    public function refund(Reservations $reservation, float $amount = null): array
    {
        $detail = $reservation->paymentDetails()->latest('id')->first();
        if (!$detail || !$detail->transaction_id) {
            return ['success' => false, 'message' => 'Ödeme kaydı bulunamadı'];
        }
        // Guard: already fully refunded
        $paid = (float) $detail->amount;
        $alreadyRefunded = (float) $detail->refunded_amount;
        $available = max(0.0, $paid - $alreadyRefunded);
        if ($available <= 0) {
            return ['success' => false, 'message' => 'Rezervasyon zaten tamamen iade edilmiş'];
        }

        $amountToRefund = $amount !== null ? $amount : $available;
        if ($amountToRefund <= 0) {
            return ['success' => false, 'message' => 'İade tutarı geçersiz'];
        }
        if ($amountToRefund > $available) {
            return ['success' => false, 'message' => 'İade tutarı, ödenen tutardan fazla olamaz'];
        }

        $order = [
            'id' => $detail->transaction_id,
            'amount' => number_format($amountToRefund, 2, '.', ''),
            'currency' => $detail->currency,
        ];

        try {
            $this->pos->refund($order);
        } catch (\Throwable $e) {
            Log::error('Refund error', ['reservation_id' => $reservation->id, 'e' => $e->getMessage()]);
            return ['success' => false, 'message' => 'İade başarısız'];
        }

        $response = $this->pos->getResponse();
        $approved = $this->pos->isSuccess();
        if ($approved) {
            $detail->refunded_amount = (float)$detail->refunded_amount + $amountToRefund;
            $detail->refunded_at = now();
            $detail->refund_transaction_id = data_get($response, 'transaction_id') ?: ($detail->refund_transaction_id ?? null);
            $detail->refund_data = $response;
            if ($detail->refunded_amount >= (float)$detail->amount) {
                $detail->payment_status = 'refunded';
                $reservation->payment_status = 'refunded';
                $reservation->save();
            }
            $detail->save();
            // notify
            try {
                $email = optional($reservation->customerDetails()->first())->email;
                $targets = [];
                if ($email) $targets[] = $email;
                $targets[] = 'info@checkersglobal.com';
                foreach (array_unique($targets) as $to) {
                    Mail::raw('İade tamamlandı: '.$reservation->unique_id.' - Tutar: '.$amountToRefund.' '.$detail->currency, function($m) use ($to){ $m->to($to)->subject('Rezervasyon İadesi'); });
                }
            } catch (\Throwable) {}
        }

        return ['success' => $approved, 'response' => $response];
    }

    /** ---------- Yardımcılar ---------- */

    /** Kart nesnesi: gateway'e özel + kart tipi (yıl/ay sırası doğru) */
    private function createCard(array $cardData): CreditCardInterface
    {
        return CreditCardFactory::createForGateway(
            $this->pos,
            $cardData['number'],
            $cardData['year'],   // önce yıl
            $cardData['month'],  // sonra ay
            $cardData['cvv'],
            $cardData['name'] ?? null,
            $this->inferCardType($cardData['number'])
        );
    }

    /** Non-3D → 3D fallback kararı */
    private function shouldFallbackTo3D(mixed $resp): bool
    {
        $code = data_get($resp, 'proc_return_code') ?: data_get($resp, 'all.Transaction.Response.Code');
        $reason = data_get($resp, 'all.Transaction.Response.ReasonCode');
        $errMsg = mb_strtolower((string)(data_get($resp, 'error_message') ?: data_get($resp, 'all.Transaction.Response.ErrorMsg')));
        $sysErr = (string)data_get($resp, 'all.Transaction.Response.SysErrMsg');

        if ((string)$code === '92') {
            if ($reason === '0800') return true;
            if (str_contains($sysErr, '0800')) return true;
            if (str_contains($errMsg, 'sadece şifreli') || str_contains($errMsg, 'sadece sifreli') || str_contains($errMsg, 'only encrypted')) return true;
            if (in_array((string)$reason, ['0763'], true)) return true;
        }
        return false;
    }

    /** BIN → ülke tespiti (TR whitelist + binlist) */
    private function detectCardCountry(string $cardNumber): ?string
    {
        $digits = preg_replace('/[\s-]+/', '', $cardNumber);
        $bin6 = substr($digits, 0, 6);
        $bin8 = substr($digits, 0, 8);

        // TROY
        if (str_starts_with($bin6, '9792')) {
            return 'TR';
        }

        try {
            $resp = Http::timeout(1.5)
                ->withHeaders(['Accept' => 'application/json'])
                ->get('https://lookup.binlist.net/' . $bin6);

            if ($resp->ok()) {
                $alpha2 = strtoupper((string)data_get($resp->json(), 'country.alpha2'));
                if ($alpha2) return $alpha2;
            }
        } catch (\Throwable $e) {
            Log::notice('BIN lookup failed, using whitelist', ['e' => $e->getMessage()]);
        }

        $turkishBins = [
            '428254', '428255', '428256', '428257', '554960',
            '454360', '552659', '456502', '552401', '450668', '553100',
            '476842', '552091', '498717', '553216', '552822', '557839', '510427', '400801'
        ];
        if (in_array($bin6, $turkishBins, true) || in_array(substr($bin8, 0, 6), $turkishBins, true)) {
            return 'TR';
        }

        return null;
    }

    /**
     * EUR→TRY oranı + ödeme modeli kararı.
     * - config('payments.pos.payment_model'): 'auto' | '3d_secure' | 'non_secure'
     */
    private function decidePaymentModelAndCurrency(float $amountEur, bool $isDomestic): array
    {
        $forced = (string)config('payments.pos.payment_model', 'auto');

        // TR kart: TRY + 3D + taksit açık
        if ($isDomestic) {
            $tryAmount = round($amountEur * $this->getEuroRate(), 2);
            return [
                'is_domestic' => true,
                'final_amount' => $tryAmount,
                'currency' => 'TRY',
                'model' => PosInterface::MODEL_3D_SECURE,
                'installment_allowed' => true,
            ];
        }

        // Yabancı kart:
        if ($forced === '3d_secure') {
            return [
                'is_domestic' => false,
                'final_amount' => round($amountEur, 2),
                'currency' => 'EUR',
                'model' => PosInterface::MODEL_3D_SECURE,
                'installment_allowed' => false,
            ];
        }

        if ($forced === 'non_secure') {
            return [
                'is_domestic' => false,
                'final_amount' => round($amountEur, 2),
                'currency' => 'EUR',
                'model' => PosInterface::MODEL_NON_SECURE,
                'installment_allowed' => false,
            ];
        }

        // 'auto' modu: allow_non3d config'ine göre karar
        $allowNon3D = (bool)config('payments.pos.allow_non3d', false);

        if ($allowNon3D) {
            return [
                'is_domestic' => false,
                'final_amount' => round($amountEur, 2),
                'currency' => 'EUR',
                'model' => PosInterface::MODEL_NON_SECURE,
                'installment_allowed' => false,
            ];
        }

        return [
            'is_domestic' => false,
            'final_amount' => round($amountEur, 2),
            'currency' => 'EUR',
            'model' => PosInterface::MODEL_3D_SECURE,
            'installment_allowed' => false,
        ];
    }

    /** TCMB EUR/TRY kuru (4 saat cache) */
    private function getEuroRate(): float
    {
        return Cache::remember('eur_try_rate', now()->addHours(4), function () {
            try {
                $response = Http::timeout(3)->get('https://www.tcmb.gov.tr/kurlar/today.xml');
                if ($response->successful()) {
                    $xml = simplexml_load_string($response->body());
                    if ($xml !== false) {
                        $euro = $xml->xpath("//Currency[@CurrencyCode='EUR']");
                        if (!empty($euro) && isset($euro[0]->BanknoteSelling)) {
                            $raw = (string)$euro[0]->BanknoteSelling;
                            $rate = (float)str_replace(',', '.', $raw);
                            if ($rate > 0) {
                                return $rate;
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {
                Log::error('TCMB rate fetch failed', ['e' => $e->getMessage()]);
            }
            return 48.0; // güvenli fallback
        });
    }

    /** Kart tipi (Visa/Mastercard) */
    private function inferCardType(string $number): ?string
    {
        $digits = preg_replace('/[\s-]+/', '', $number);
        if (preg_match('/^4/', $digits)) {
            return 'visa';
        }
        if (preg_match('/^5[1-5]/', $digits)) {
            return 'mastercard';
        }
        return null;
    }

    private function sendReceiptEmails(Reservations $reservation, bool $success, array $payment = []): void
    {
        try {
            $email = optional($reservation->customerDetails()->first())->email;
            $mailable = new \App\Mail\ReservationReceipt($reservation, $success, $payment);
            $targets = [];
            if ($email) $targets[] = $email;
            $targets[] = 'info@checkersglobal.com';
            foreach (array_unique($targets) as $to) {
                Mail::to($to)->send($mailable);
            }
        } catch (\Throwable $e) {
            Log::error('Sending reservation receipt mail failed', ['e' => $e->getMessage(), 'reservation_id' => $reservation->id]);
        }
    }
}
