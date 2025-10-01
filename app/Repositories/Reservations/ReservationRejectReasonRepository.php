<?php

namespace App\Repositories\Reservations;

use App\Models\Reservations\ReservationRejectReason;
use App\Repositories\BaseRepository;

class ReservationRejectReasonRepository extends BaseRepository
{

    protected function model(): string
    {
        return ReservationRejectReason::class;
    }
}
