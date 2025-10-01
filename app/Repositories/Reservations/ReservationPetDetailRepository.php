<?php

namespace App\Repositories\Reservations;

use App\Models\Reservations\ReservationPetDetail;
use App\Repositories\BaseRepository;

class ReservationPetDetailRepository extends BaseRepository
{

    protected function model(): string
    {
        return ReservationPetDetail::class;
    }
}
