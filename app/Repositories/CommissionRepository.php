<?php

namespace App\Repositories;

use App\Models\Agencies\Agencies;
use App\Models\Agencies\Commission;
use App\Models\Reservations\Reservations;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;

class CommissionRepository
{
    public function createPendingForReservation(Reservations $reservation, Agencies $referrer, float $rate, float $amount): Commission
    {
        return Commission::query()->create([
            'reservation_id' => $reservation->id,
            'agency_id' => $reservation->agency_id,
            'referrer_agency_id' => $referrer->id,
            'source_type' => 'reservation',
            'commission_rate' => $rate,
            'commission_amount' => $amount,
            'status' => 'pending',
            'earned_at' => Carbon::now(),
        ]);
    }

    public function findPending(): \Illuminate\Database\Eloquent\Collection
    {
        return Commission::query()
            ->where('status', 'pending')
            ->with(['reservation', 'referrerAgency', 'agency'])
            ->get();
    }

    public function markPaid(Commission $commission): void
    {
        $commission->status = 'paid';
        $commission->save();
    }

    public function listForReferrer(Agencies $referrer, int $perPage = 15): LengthAwarePaginator
    {
        return Commission::query()
            ->where('referrer_agency_id', $referrer->id)
            ->with(['reservation', 'agency'])
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function listForAgency(Agencies $agency, int $perPage = 15): LengthAwarePaginator
    {
        return Commission::query()
            ->where('agency_id', $agency->id)
            ->with(['reservation', 'referrerAgency'])
            ->orderByDesc('id')
            ->paginate($perPage);
    }
}


