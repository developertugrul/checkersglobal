<?php

namespace App\Livewire\Admin\Vehicles;

use App\Services\Users\UserService;
use App\Services\Taxi\TaxiProviderService;
use App\Services\Vehicles\VehicleService;
use App\Services\Vehicles\VehicleTypeService;
use Livewire\Component;

class VehicleCreate extends Component
{
    public $driverId = '';
    public $vehicleTypeId = '';
    public $taxiProviderId = '';
    public $isOurVehicle = true;
    public $licensePlate = '';
    public $brand = '';
    public $model = '';
    public $year = '';
    public $seatingCapacity = '';
    public $luggageCapacity = '';
    public $fuelType = '';
    public $transmissionType = '';
    public $color = '';
    public $image = '';
    public $image2 = '';
    public $image3 = '';
    public $image4 = '';
    public $isAvailable = true;
    public $lastServiceDate = '';
    public $isWifiAvailable = false;
    public $isAirConditioningAvailable = false;
    public $isWheelchairAccessible = false;
    public $isSmokingAllowed = false;
    public $isPetAllowed = false;
    public $isCdPlayerAvailable = false;
    public $isRadioAvailable = false;
    public $isDvdPlayerAvailable = false;
    public $isGpsAvailable = false;
    public $isAirbagAvailable = false;
    public $isAbsAvailable = false;
    public $isCentralLockingAvailable = false;
    public $isAlarmAvailable = false;
    public $isParkingSensorAvailable = false;
    public $isCameraAvailable = false;
    public $isSunroofAvailable = false;
    public $isHeatedSeatsAvailable = false;
    public $isRoofRackAvailable = false;
    public $isSnowTiresAvailable = false;
    public $isBicycleRackAvailable = false;
    public $isChildSeatAvailable = false;
    public $isSkiRackAvailable = false;
    public $isSnowChainsAvailable = false;
    public $isTowbarAvailable = false;
    public $features = [];
    public $notes = '';

    public $drivers = [];
    public $vehicleTypes = [];
    public $taxiProviders = [];

    protected $rules = [
        'driverId' => 'nullable|exists:users,id',
        'vehicleTypeId' => 'required|exists:vehicle_types,id',
        'taxiProviderId' => 'nullable|exists:taxi_providers,id',
        'isOurVehicle' => 'boolean',
        'licensePlate' => 'required|string|max:20|unique:vehicles,license_plate',
        'brand' => 'required|string|max:50',
        'model' => 'required|string|max:50',
        'year' => 'required|integer|min:1900|max:2030',
        'seatingCapacity' => 'required|integer|min:1|max:50',
        'luggageCapacity' => 'nullable|integer|min:0',
        'fuelType' => 'required|string|max:20',
        'transmissionType' => 'required|string|max:20',
        'color' => 'required|string|max:30',
        'image' => 'nullable|string',
        'image2' => 'nullable|string',
        'image3' => 'nullable|string',
        'image4' => 'nullable|string',
        'isAvailable' => 'boolean',
        'lastServiceDate' => 'nullable|date',
        'isWifiAvailable' => 'boolean',
        'isAirConditioningAvailable' => 'boolean',
        'isWheelchairAccessible' => 'boolean',
        'isSmokingAllowed' => 'boolean',
        'isPetAllowed' => 'boolean',
        'isCdPlayerAvailable' => 'boolean',
        'isRadioAvailable' => 'boolean',
        'isDvdPlayerAvailable' => 'boolean',
        'isGpsAvailable' => 'boolean',
        'isAirbagAvailable' => 'boolean',
        'isAbsAvailable' => 'boolean',
        'isCentralLockingAvailable' => 'boolean',
        'isAlarmAvailable' => 'boolean',
        'isParkingSensorAvailable' => 'boolean',
        'isCameraAvailable' => 'boolean',
        'isSunroofAvailable' => 'boolean',
        'isHeatedSeatsAvailable' => 'boolean',
        'isRoofRackAvailable' => 'boolean',
        'isSnowTiresAvailable' => 'boolean',
        'isBicycleRackAvailable' => 'boolean',
        'isChildSeatAvailable' => 'boolean',
        'isSkiRackAvailable' => 'boolean',
        'isSnowChainsAvailable' => 'boolean',
        'isTowbarAvailable' => 'boolean',
        'features' => 'array',
        'notes' => 'nullable|string',
    ];

    protected $messages = [
        'driverId.exists' => 'The selected driver does not exist.',
        'vehicleTypeId.required' => 'Vehicle type is required.',
        'vehicleTypeId.exists' => 'The selected vehicle type does not exist.',
        'taxiProviderId.exists' => 'The selected taxi provider does not exist.',
        'licensePlate.required' => 'License plate is required.',
        'licensePlate.unique' => 'This license plate is already registered.',
        'brand.required' => 'Brand is required.',
        'model.required' => 'Model is required.',
        'year.required' => 'Year is required.',
        'year.integer' => 'Year must be a number.',
        'year.min' => 'Year must be at least 1900.',
        'year.max' => 'Year cannot be in the future.',
        'seatingCapacity.required' => 'Seating capacity is required.',
        'seatingCapacity.integer' => 'Seating capacity must be a number.',
        'seatingCapacity.min' => 'Seating capacity must be at least 1.',
        'seatingCapacity.max' => 'Seating capacity cannot exceed 50.',
        'luggageCapacity.integer' => 'Luggage capacity must be a number.',
        'luggageCapacity.min' => 'Luggage capacity cannot be negative.',
        'fuelType.required' => 'Fuel type is required.',
        'transmissionType.required' => 'Transmission type is required.',
        'color.required' => 'Color is required.',
        'lastServiceDate.date' => 'Last service date must be a valid date.',
    ];

    public function mount()
    {
        $this->loadRelatedData();
    }

    public function loadRelatedData()
    {
        $userService = app(UserService::class);
        $vehicleTypeService = app(VehicleTypeService::class);
        $taxiProviderService = app(TaxiProviderService::class);

        $this->drivers = $userService->getUsers(['user_type' => 'driver'])->items();
        $this->vehicleTypes = $vehicleTypeService->getActiveVehicleTypes();
        $this->taxiProviders = $taxiProviderService->getActiveTaxiProviders();
    }

    public function saveVehicle()
    {
        $this->validate();

        $vehicleService = app(VehicleService::class);

        $data = [
            'driver_id' => $this->driverId ?: null,
            'vehicle_type_id' => $this->vehicleTypeId,
            'taxi_provider_id' => $this->taxiProviderId ?: null,
            'is_our_vehicle' => $this->isOurVehicle,
            'license_plate' => $this->licensePlate,
            'brand' => $this->brand,
            'model' => $this->model,
            'year' => $this->year,
            'seating_capacity' => $this->seatingCapacity,
            'luggage_capacity' => $this->luggageCapacity ?: null,
            'fuel_type' => $this->fuelType,
            'transmission_type' => $this->transmissionType,
            'color' => $this->color,
            'image' => $this->image ?: null,
            'image2' => $this->image2 ?: null,
            'image3' => $this->image3 ?: null,
            'image4' => $this->image4 ?: null,
            'is_available' => $this->isAvailable,
            'last_service_date' => $this->lastServiceDate ?: null,
            'is_wifi_available' => $this->isWifiAvailable,
            'is_air_conditioning_available' => $this->isAirConditioningAvailable,
            'is_wheelchair_accessible' => $this->isWheelchairAccessible,
            'is_smoking_allowed' => $this->isSmokingAllowed,
            'is_pet_allowed' => $this->isPetAllowed,
            'is_cd_player_available' => $this->isCdPlayerAvailable,
            'is_radio_available' => $this->isRadioAvailable,
            'is_dvd_player_available' => $this->isDvdPlayerAvailable,
            'is_gps_available' => $this->isGpsAvailable,
            'is_airbag_available' => $this->isAirbagAvailable,
            'is_abs_available' => $this->isAbsAvailable,
            'is_central_locking_available' => $this->isCentralLockingAvailable,
            'is_alarm_available' => $this->isAlarmAvailable,
            'is_parking_sensor_available' => $this->isParkingSensorAvailable,
            'is_camera_available' => $this->isCameraAvailable,
            'is_sunroof_available' => $this->isSunroofAvailable,
            'is_heated_seats_available' => $this->isHeatedSeatsAvailable,
            'is_roof_rack_available' => $this->isRoofRackAvailable,
            'is_snow_tires_available' => $this->isSnowTiresAvailable,
            'is_bicycle_rack_available' => $this->isBicycleRackAvailable,
            'is_child_seat_available' => $this->isChildSeatAvailable,
            'is_ski_rack_available' => $this->isSkiRackAvailable,
            'is_snow_chains_available' => $this->isSnowChainsAvailable,
            'is_towbar_available' => $this->isTowbarAvailable,
            'features' => $this->features,
            'notes' => $this->notes ?: null,
        ];

        $vehicleService->createVehicle($data);

        session()->flash('message', __('vehicles.Vehicle created successfully.'));

        return redirect()->route('admin.vehicles.index');
    }

    public function resetForm()
    {
        $this->reset([
            'driverId', 'vehicleTypeId', 'taxiProviderId', 'isOurVehicle',
            'licensePlate', 'brand', 'model', 'year', 'seatingCapacity',
            'luggageCapacity', 'fuelType', 'transmissionType', 'color',
            'image', 'image2', 'image3', 'image4', 'isAvailable',
            'lastServiceDate', 'isWifiAvailable', 'isAirConditioningAvailable',
            'isWheelchairAccessible', 'isSmokingAllowed', 'isPetAllowed',
            'isCdPlayerAvailable', 'isRadioAvailable', 'isDvdPlayerAvailable',
            'isGpsAvailable', 'isAirbagAvailable', 'isAbsAvailable',
            'isCentralLockingAvailable', 'isAlarmAvailable', 'isParkingSensorAvailable',
            'isCameraAvailable', 'isSunroofAvailable', 'isHeatedSeatsAvailable',
            'isRoofRackAvailable', 'isSnowTiresAvailable', 'isBicycleRackAvailable',
            'isChildSeatAvailable', 'isSkiRackAvailable', 'isSnowChainsAvailable',
            'isTowbarAvailable', 'features', 'notes'
        ]);
    }

    public function render()
    {
        return view('livewire.admin.vehicles.vehicle-create');
    }
}
