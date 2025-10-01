<?php

namespace App\Services\Commissions;

use App\Models\Agencies\Agencies;
use App\Models\Agencies\AgencyWallet;
use App\Models\Agencies\AgencyWalletTransaction;
use App\Models\Agencies\Commission;
use App\Models\Reservations\Reservations;
use App\Repositories\CommissionRepository;
use Illuminate\Support\Facades\DB;

class CommissionService
{
    public function __construct(private CommissionRepository $repository)
    {
    }

    public function maybeCreateCommissionForReservation(Reservations $reservation): ?Commission
    {
        if ($reservation->payment_status !== 'paid') {
            return null;
        }
        if (!$reservation->agency_id) {
            return null;
        }
        $agency = Agencies::find($reservation->agency_id);
        if (!$agency || !$agency->referrer_id) {
            return null;
        }
        $referrer = Agencies::find($agency->referrer_id);
        if (!$referrer) {
            return null;
        }

        $rate = (float)($referrer->commission_rate ?? 0.0);
        if ($rate <= 0) {
            return null;
        }
        $amount = round(((float)$reservation->total_price) * $rate / 100, 2);
        if ($amount <= 0) {
            return null;
        }

        // Avoid duplicates
        $exists = Commission::query()
            ->where('reservation_id', $reservation->id)
            ->where('referrer_agency_id', $referrer->id)
            ->exists();
        if ($exists) {
            return null;
        }

        return $this->repository->createPendingForReservation($reservation, $referrer, $rate, $amount);
    }

    public function processPendingCommissions(): int
    {
        $pending = $this->repository->findPending();
        $processed = 0;
        foreach ($pending as $commission) {
            $reservation = $commission->reservation;
            if (!$reservation) {
                continue;
            }
            // Criteria: reservation completed and not cancelled
            if ($reservation->isCancelled()) {
                // You may mark as cancelled/void
                $commission->status = 'void';
                $commission->save();
                continue;
            }
            if (!$reservation->isCompleted() && !$reservation->isConfirmed()) {
                continue; // not yet eligible
            }

            DB::transaction(function () use ($commission) {
                // Credit referrer agency wallet
                $wallet = AgencyWallet::firstOrCreate(
                    ['agency_id' => $commission->referrer_agency_id],
                    ['balance' => 0, 'currency' => 'EUR']
                );
                $wallet->balance = ((float)$wallet->balance) + (float)$commission->commission_amount;
                $wallet->save();

                AgencyWalletTransaction::create([
                    'agency_id' => $commission->referrer_agency_id,
                    'reservation_id' => $commission->reservation_id,
                    'type' => 'commission_income',
                    'amount' => $commission->commission_amount,
                    'currency' => $wallet->currency,
                    'description' => 'Referral commission for reservation #' . $commission->reservation?->unique_id,
                    'transacted_at' => now(),
                ]);

                $this->repository->markPaid($commission);
            });
            $processed++;
        }
        return $processed;
    }
}


