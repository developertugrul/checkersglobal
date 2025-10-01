<?php

namespace App\Livewire\Admin\Vehicles;

use App\Services\Vehicles\VehicleService;
use Livewire\Component;
use Livewire\WithPagination;

class VehicleList extends Component
{
    use WithPagination;

    public $search = '';
    public $isAvailable = '';
    public $isOurVehicle = '';
    public $vehicleTypeId = '';
    public $taxiProviderId = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    public $totalVehicles = 0;
    public $availableVehicles = 0;
    public $ourVehicles = 0;
    public $providerVehicles = 0;
    public $vehiclesNeedingService = 0;

    protected $queryString = [
        'search' => ['except' => ''],
        'isAvailable' => ['except' => ''],
        'isOurVehicle' => ['except' => ''],
        'vehicleTypeId' => ['except' => ''],
        'taxiProviderId' => ['except' => ''],
    ];

    public function mount()
    {
        $this->loadStats();
    }

    public function loadStats()
    {
        $stats = app(VehicleService::class)->getVehicleStats();
        $this->totalVehicles = $stats['total_vehicles'];
        $this->availableVehicles = $stats['available_vehicles'];
        $this->ourVehicles = $stats['our_vehicles'];
        $this->providerVehicles = $stats['provider_vehicles'];
        $this->vehiclesNeedingService = $stats['vehicles_needing_service'];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingIsAvailable()
    {
        $this->resetPage();
    }

    public function updatingIsOurVehicle()
    {
        $this->resetPage();
    }

    public function updatingVehicleTypeId()
    {
        $this->resetPage();
    }

    public function updatingTaxiProviderId()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function deleteVehicle($id)
    {
        $vehicleService = app(VehicleService::class);
        $vehicleService->deleteVehicle($id);

        $this->loadStats();
        session()->flash('message', __('vehicles.Vehicle deleted successfully.'));
    }

    public function toggleVehicleAvailability($id)
    {
        $vehicleService = app(VehicleService::class);
        $vehicleService->toggleVehicleAvailability($id);

        $this->loadStats();
        session()->flash('message', __('vehicles.Vehicle status updated successfully.'));
    }

    public function render()
    {
        $vehicleService = app(VehicleService::class);

        $filters = [
            'is_available' => $this->isAvailable !== '' ? (bool) $this->isAvailable : null,
            'is_our_vehicle' => $this->isOurVehicle !== '' ? (bool) $this->isOurVehicle : null,
            'vehicle_type_id' => $this->vehicleTypeId ?: null,
            'taxi_provider_id' => $this->taxiProviderId ?: null,
            'sort_field' => $this->sortField,
            'sort_direction' => $this->sortDirection,
        ];

        $vehicles = $this->search
            ? $vehicleService->searchVehicles($this->search, $filters)
            : $vehicleService->getVehicles($filters);

        return view('livewire.admin.vehicles.vehicle-list', [
            'vehicles' => $vehicles,
        ]);
    }
}
