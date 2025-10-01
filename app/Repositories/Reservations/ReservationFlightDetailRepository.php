<?php

namespace App\Repositories\Reservations;

use App\Models\Reservations\ReservationFlightDetail;
use App\Repositories\BaseRepository;

class ReservationFlightDetailRepository extends BaseRepository
{

    protected function model(): string
    {
        return ReservationFlightDetail::class;
    }
}
