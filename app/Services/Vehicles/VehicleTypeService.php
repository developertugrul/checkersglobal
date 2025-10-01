<?php

namespace App\Services\Vehicles;

use App\Models\Vehicles\VehicleType;
use Illuminate\Support\Collection;

class VehicleTypeService
{
    /**
     * Get all active vehicle types
     */
    public function getActiveVehicleTypes(): Collection
    {
        return VehicleType::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Get all vehicle types
     */
    public function getAllVehicleTypes(): Collection
    {
        return VehicleType::orderBy('sort_order')->get();
    }

    /**
     * Get vehicle type by ID
     */
    public function getVehicleTypeById(int $id): ?VehicleType
    {
        return VehicleType::find($id);
    }

    /**
     * Get vehicle types by category
     */
    public function getVehicleTypesByCategory(int $categoryId): Collection
    {
        return VehicleType::where('vehicle_types_category_id', $categoryId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }
}
