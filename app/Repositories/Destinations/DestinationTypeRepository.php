<?php

namespace App\Repositories\Destinations;

use App\Models\Destination\DestinationType;
use App\Repositories\BaseRepository;

class DestinationTypeRepository extends BaseRepository
{

    protected function model(): string
    {
        return DestinationType::class;
    }
}
