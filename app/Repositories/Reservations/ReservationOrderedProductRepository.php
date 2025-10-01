<?php

namespace App\Repositories\Reservations;

use App\Models\Reservations\ReservationOrderedProduct;
use App\Repositories\BaseRepository;

class ReservationOrderedProductRepository extends BaseRepository
{

    protected function model(): string
    {
        return ReservationOrderedProduct::class;
    }
}
