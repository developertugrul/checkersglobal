<?php

namespace App\Repositories\Vehicles;

use App\Models\Vehicles\VehicleTypeCategory;
use App\Repositories\BaseRepository;

class VehicleTypeCategoryRepository extends BaseRepository
{

    protected function model(): string
    {
        return VehicleTypeCategory::class;
    }
}
