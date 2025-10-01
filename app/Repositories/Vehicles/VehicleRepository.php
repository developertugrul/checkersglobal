<?php

namespace App\Repositories\Vehicles;

use App\Models\Vehicles\Vehicles;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class VehicleRepository
{
    /**
     * Get all vehicles with filters
     */
    public function getVehicles(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Vehicles::with(['driver', 'vehicleType', 'taxiProvider']);

        // Apply filters
        if (isset($filters['is_available'])) {
            $query->where('is_available', $filters['is_available']);
        }

        if (isset($filters['is_our_vehicle'])) {
            $query->where('is_our_vehicle', $filters['is_our_vehicle']);
        }

        if (isset($filters['vehicle_type_id'])) {
            $query->where('vehicle_type_id', $filters['vehicle_type_id']);
        }

        if (isset($filters['taxi_provider_id'])) {
            $query->where('taxi_provider_id', $filters['taxi_provider_id']);
        }

        if (isset($filters['driver_id'])) {
            $query->where('driver_id', $filters['driver_id']);
        }

        if (isset($filters['brand'])) {
            $query->where('brand', 'like', '%' . $filters['brand'] . '%');
        }

        if (isset($filters['model'])) {
            $query->where('model', 'like', '%' . $filters['model'] . '%');
        }

        if (isset($filters['license_plate'])) {
            $query->where('license_plate', 'like', '%' . $filters['license_plate'] . '%');
        }

        // Apply sorting
        $sortField = $filters['sort_field'] ?? 'created_at';
        $sortDirection = $filters['sort_direction'] ?? 'desc';
        $query->orderBy($sortField, $sortDirection);

        return $query->paginate($perPage);
    }

    /**
     * Find vehicle by ID
     */
    public function findById(int $id): ?Vehicles
    {
        return Vehicles::with(['driver', 'vehicleType', 'taxiProvider'])->find($id);
    }

    /**
     * Create new vehicle
     */
    public function create(array $data): Vehicles
    {
        return Vehicles::create($data);
    }

    /**
     * Update vehicle
     */
    public function update(int $id, array $data): bool
    {
        $vehicle = Vehicles::find($id);
        if (!$vehicle) {
            return false;
        }

        return $vehicle->update($data);
    }

    /**
     * Delete vehicle
     */
    public function delete(int $id): bool
    {
        $vehicle = Vehicles::find($id);
        if (!$vehicle) {
            return false;
        }

        return $vehicle->delete();
    }

    /**
     * Get vehicle statistics
     */
    public function getVehicleStats(): array
    {
        $totalVehicles = Vehicles::count();
        $availableVehicles = Vehicles::where('is_available', true)->count();
        $ourVehicles = Vehicles::where('is_our_vehicle', true)->count();
        $providerVehicles = Vehicles::where('is_our_vehicle', false)->count();
        $vehiclesNeedingService = $this->getVehiclesNeedingService()->count();

        return [
            'total_vehicles' => $totalVehicles,
            'available_vehicles' => $availableVehicles,
            'our_vehicles' => $ourVehicles,
            'provider_vehicles' => $providerVehicles,
            'vehicles_needing_service' => $vehiclesNeedingService,
        ];
    }

    /**
     * Search vehicles
     */
    public function searchVehicles(string $query, array $filters = []): LengthAwarePaginator
    {
        $searchQuery = Vehicles::with(['driver', 'vehicleType', 'taxiProvider'])
            ->where(function ($q) use ($query) {
                $q->where('license_plate', 'like', '%' . $query . '%')
                  ->orWhere('brand', 'like', '%' . $query . '%')
                  ->orWhere('model', 'like', '%' . $query . '%')
                  ->orWhere('color', 'like', '%' . $query . '%');
            });

        // Apply additional filters
        if (isset($filters['is_available'])) {
            $searchQuery->where('is_available', $filters['is_available']);
        }

        if (isset($filters['vehicle_type_id'])) {
            $searchQuery->where('vehicle_type_id', $filters['vehicle_type_id']);
        }

        return $searchQuery->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get available vehicles
     */
    public function getAvailableVehicles(): Collection
    {
        return Vehicles::with(['driver', 'vehicleType'])
            ->where('is_available', true)
            ->get();
    }

    /**
     * Get vehicles by type
     */
    public function getVehiclesByType(int $vehicleTypeId): Collection
    {
        return Vehicles::with(['driver', 'taxiProvider'])
            ->where('vehicle_type_id', $vehicleTypeId)
            ->get();
    }

    /**
     * Get vehicles by provider
     */
    public function getVehiclesByProvider(int $providerId): Collection
    {
        return Vehicles::with(['driver', 'vehicleType'])
            ->where('taxi_provider_id', $providerId)
            ->get();
    }

    /**
     * Get vehicles needing service
     */
    public function getVehiclesNeedingService(): Collection
    {
        return Vehicles::with(['driver', 'vehicleType'])
            ->where(function ($query) {
                $query->whereNull('last_service_date')
                      ->orWhere('last_service_date', '<', now()->subMonths(6));
            })
            ->get();
    }

    /**
     * Get vehicles by driver
     */
    public function getVehiclesByDriver(int $driverId): Collection
    {
        return Vehicles::with(['vehicleType', 'taxiProvider'])
            ->where('driver_id', $driverId)
            ->get();
    }

    /**
     * Get our vehicles
     */
    public function getOurVehicles(): Collection
    {
        return Vehicles::with(['driver', 'vehicleType'])
            ->where('is_our_vehicle', true)
            ->get();
    }

    /**
     * Get provider vehicles
     */
    public function getProviderVehicles(): Collection
    {
        return Vehicles::with(['driver', 'vehicleType', 'taxiProvider'])
            ->where('is_our_vehicle', false)
            ->get();
    }

    /**
     * Get recent vehicles
     */
    public function getRecentVehicles(int $limit = 10): Collection
    {
        return Vehicles::with(['driver', 'vehicleType'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get vehicle with relations
     */
    public function getVehicleWithRelations(int $id): ?Vehicles
    {
        return Vehicles::with(['driver', 'vehicleType', 'taxiProvider', 'reservations'])
            ->find($id);
    }

    /**
     * Get vehicles with expiring service
     */
    public function getVehiclesWithExpiringService(int $days = 30): Collection
    {
        $expiryDate = now()->addDays($days);

        return Vehicles::with(['driver', 'vehicleType'])
            ->where('last_service_date', '<', $expiryDate)
            ->get();
    }

    /**
     * Get vehicles by features
     */
    public function getVehiclesByFeatures(array $features): Collection
    {
        $query = Vehicles::with(['driver', 'vehicleType']);

        foreach ($features as $feature) {
            $query->where($feature, true);
        }

        return $query->get();
    }

    /**
     * Get vehicles by capacity range
     */
    public function getVehiclesByCapacityRange(int $minCapacity, int $maxCapacity): Collection
    {
        return Vehicles::with(['driver', 'vehicleType'])
            ->whereBetween('seating_capacity', [$minCapacity, $maxCapacity])
            ->get();
    }

    /**
     * Count vehicles
     */
    public function count(): int
    {
        return Vehicles::count();
    }

    /**
     * Get vehicles by fuel type
     */
    public function getVehiclesByFuelType(string $fuelType): Collection
    {
        return Vehicles::with(['driver', 'vehicleType'])
            ->where('fuel_type', $fuelType)
            ->get();
    }

    /**
     * Get vehicles by transmission type
     */
    public function getVehiclesByTransmissionType(string $transmissionType): Collection
    {
        return Vehicles::with(['driver', 'vehicleType'])
            ->where('transmission_type', $transmissionType)
            ->get();
    }

    /**
     * Get vehicles by year range
     */
    public function getVehiclesByYearRange(int $minYear, int $maxYear): Collection
    {
        return Vehicles::with(['driver', 'vehicleType'])
            ->whereBetween('year', [$minYear, $maxYear])
            ->get();
    }
}
