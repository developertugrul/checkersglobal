<?php

namespace App\Repositories\Reservations;

use App\Models\Reservations\Reservations;
use App\Repositories\BaseRepository;

class ReservationRepository extends BaseRepository
{
    protected function model(): string
    {
        return Reservations::class;
    }
}
