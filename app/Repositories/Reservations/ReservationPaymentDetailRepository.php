<?php

namespace App\Repositories\Reservations;

use App\Models\Reservations\ReservationPaymentDetail;
use App\Repositories\BaseRepository;

class ReservationPaymentDetailRepository extends BaseRepository
{

    protected function model(): string
    {
        return ReservationPaymentDetail::class;
    }
}
