<?php

namespace App\Services\Vehicles;

use App\Models\Vehicles\Vehicles;
use App\Repositories\Vehicles\VehicleRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class VehicleService
{
    public function __construct(
        private VehicleRepository $vehicleRepository
    ) {}

    /**
     * Get all vehicles with filters
     */
    public function getVehicles(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->vehicleRepository->getVehicles($filters, $perPage);
    }

    /**
     * Get vehicle by ID
     */
    public function getVehicleById(int $id): ?Vehicles
    {
        return $this->vehicleRepository->findById($id);
    }

    /**
     * Create a new vehicle
     */
    public function createVehicle(array $data): Vehicles
    {
        return $this->vehicleRepository->create($data);
    }

    /**
     * Update vehicle
     */
    public function updateVehicle(int $id, array $data): bool
    {
        return $this->vehicleRepository->update($id, $data);
    }

    /**
     * Delete vehicle
     */
    public function deleteVehicle(int $id): bool
    {
        return $this->vehicleRepository->delete($id);
    }

    /**
     * Toggle vehicle availability
     */
    public function toggleVehicleAvailability(int $id): bool
    {
        $vehicle = $this->vehicleRepository->findById($id);
        if (!$vehicle) {
            return false;
        }

        $vehicle->is_available = !$vehicle->is_available;
        return $vehicle->save();
    }

    /**
     * Get vehicle statistics
     */
    public function getVehicleStats(): array
    {
        return $this->vehicleRepository->getVehicleStats();
    }

    /**
     * Search vehicles
     */
    public function searchVehicles(string $query, array $filters = []): LengthAwarePaginator
    {
        return $this->vehicleRepository->searchVehicles($query, $filters);
    }

    /**
     * Get available vehicles
     */
    public function getAvailableVehicles(): Collection
    {
        return $this->vehicleRepository->getAvailableVehicles();
    }

    /**
     * Get vehicles by type
     */
    public function getVehiclesByType(int $vehicleTypeId): Collection
    {
        return $this->vehicleRepository->getVehiclesByType($vehicleTypeId);
    }

    /**
     * Get vehicles by provider
     */
    public function getVehiclesByProvider(int $providerId): Collection
    {
        return $this->vehicleRepository->getVehiclesByProvider($providerId);
    }

    /**
     * Get vehicles needing service
     */
    public function getVehiclesNeedingService(): Collection
    {
        return $this->vehicleRepository->getVehiclesNeedingService();
    }

    /**
     * Get vehicles by driver
     */
    public function getVehiclesByDriver(int $driverId): Collection
    {
        return $this->vehicleRepository->getVehiclesByDriver($driverId);
    }

    /**
     * Get our vehicles
     */
    public function getOurVehicles(): Collection
    {
        return $this->vehicleRepository->getOurVehicles();
    }

    /**
     * Get provider vehicles
     */
    public function getProviderVehicles(): Collection
    {
        return $this->vehicleRepository->getProviderVehicles();
    }

    /**
     * Get recent vehicles
     */
    public function getRecentVehicles(int $limit = 10): Collection
    {
        return $this->vehicleRepository->getRecentVehicles($limit);
    }

    /**
     * Get vehicle with relations
     */
    public function getVehicleWithRelations(int $id): ?Vehicles
    {
        return $this->vehicleRepository->getVehicleWithRelations($id);
    }

    /**
     * Get vehicles with expiring service
     */
    public function getVehiclesWithExpiringService(int $days = 30): Collection
    {
        return $this->vehicleRepository->getVehiclesWithExpiringService($days);
    }

    /**
     * Get vehicles by features
     */
    public function getVehiclesByFeatures(array $features): Collection
    {
        return $this->vehicleRepository->getVehiclesByFeatures($features);
    }

    /**
     * Get vehicles by capacity range
     */
    public function getVehiclesByCapacityRange(int $minCapacity, int $maxCapacity): Collection
    {
        return $this->vehicleRepository->getVehiclesByCapacityRange($minCapacity, $maxCapacity);
    }
}
