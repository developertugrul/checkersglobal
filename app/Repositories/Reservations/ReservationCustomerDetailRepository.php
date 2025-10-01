<?php

namespace App\Repositories\Reservations;

use App\Models\Reservations\ReservationCustomerDetail;
use App\Repositories\BaseRepository;

class ReservationCustomerDetailRepository extends BaseRepository
{

    protected function model(): string
    {
        return ReservationCustomerDetail::class;
    }
}
