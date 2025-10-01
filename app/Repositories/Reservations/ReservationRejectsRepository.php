<?php

namespace App\Repositories\Reservations;

use App\Models\Reservations\ReservationRejects;
use App\Repositories\BaseRepository;

class ReservationRejectsRepository extends BaseRepository
{

    protected function model(): string
    {
        return ReservationRejects::class;
    }
}
