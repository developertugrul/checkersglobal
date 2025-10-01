<?php
declare(strict_types=1);

namespace App\Helpers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CurrencyHelper
{
    /**
     * Get the current currency from cookie or config
     */
    public static function getCurrentCurrency(): string
    {
        $request = request();

        if ($request && $request->cookie('currency')) {
            $currency = $request->cookie('currency');
            $supportedCurrencies = ['USD', 'EUR', 'TRY', 'RUB'];

            if (in_array($currency, $supportedCurrencies, true)) {
                return $currency;
            }
        }

        return config('app.currency', 'EUR');
    }

    /**
     * Get currency symbol
     */
    public static function getCurrencySymbol(string $currency = null): string
    {
        $currency = $currency ?: self::getCurrentCurrency();

        return match($currency) {
            'USD' => '$',
            'EUR' => '€',
            'TRY' => '₺',
            'RUB' => '₽',
            default => '$'
        };
    }

    /**
     * Format price with currency
     */
    public static function formatPrice(float $price, string $currency = null): string
    {
        $currency = $currency ?: self::getCurrentCurrency();
        $symbol = self::getCurrencySymbol($currency);

        return $symbol . number_format($price, 2);
    }

    /**
     * Convert an amount in EUR to the target currency using TCMB rates.
     * Supports: USD, EUR, TRY, RUB and any currency code present in TCMB today.xml.
     *
     * @param float $amountEur Amount in EUR
     * @param string $toCurrency Target currency code (e.g. "USD", "TRY", "RUB")
     */
    public static function convertFromEur(float $amountEur, string $toCurrency): float
    {
        $to = strtoupper(trim($toCurrency));
        if ($to === 'EUR') {
            return $amountEur;
        }

        $rates = self::getTcmbRates(); // TRY per 1 unit of currency

        if (!isset($rates['EUR'])) {
            // Without EUR rate, return original amount
            return $amountEur;
        }

        $eurTry = $rates['EUR'];

        // Direct TRY conversion
        if ($to === 'TRY') {
            return $amountEur * $eurTry;
        }

        if (!isset($rates[$to])) {
            // Unknown code, return original amount
            return $amountEur;
        }

        $targetTry = $rates[$to];

        // amount_EUR * (TRY/EUR) / (TRY/TO) = amount in TO
        return $amountEur * ($eurTry / $targetTry);
    }

    /**
     * Fetch and cache TCMB (Central Bank of Turkey) daily exchange rates.
     * Returns a map of [CurrencyCode => TRY per 1 unit], using ForexSelling and normalizing by Unit.
     * Cached for 10 minutes and keeps last successful snapshot as fallback.
     *
     * @return array<string,float>
     */
    public static function getTcmbRates(): array
    {
        $cacheKey = 'tcmb_rates_today_v1';
        $lastKey = 'tcmb_rates_last_success_v1';

        $rates = Cache::remember($cacheKey, 600, function () {
            try {
                $response = Http::timeout(8)->get('https://www.tcmb.gov.tr/kurlar/today.xml');
                if (!$response->ok()) {
                    return [];
                }

                $xml = @simplexml_load_string($response->body());
                if ($xml === false) {
                    return [];
                }

                $result = [];
                foreach ($xml->Currency as $node) {
                    $code = (string)($node['CurrencyCode'] ?? '');
                    if ($code === '') {
                        continue;
                    }

                    $unit = (float)($node->Unit ?? 1);
                    $rateStr = trim((string)($node->ForexSelling ?? ''));
                    if ($rateStr === '') {
                        // fallback to ForexBuying if selling missing
                        $rateStr = trim((string)($node->ForexBuying ?? ''));
                    }
                    if ($rateStr === '') {
                        continue;
                    }

                    $rate = (float)str_replace([','], ['.'], $rateStr);
                    if ($rate <= 0.0 || $unit <= 0.0) {
                        continue;
                    }

                    // Normalize: TRY per 1 unit of currency
                    $tryPerUnit = $rate / $unit;
                    $result[$code] = $tryPerUnit;
                }

                return $result;
            } catch (\Throwable $e) {
                Log::warning('TCMB rates fetch failed: '.$e->getMessage());
                return [];
            }
        });

        if (!empty($rates)) {
            Cache::put($lastKey, $rates, 86400);
            return $rates;
        }

        // Fallback to last success snapshot if available
        $last = Cache::get($lastKey, []);
        if (!empty($last)) {
            return $last;
        }

        return [];
    }
}
