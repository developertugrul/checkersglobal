<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="rounded border border-gray-200 p-3 dark:border-gray-700">
        <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('vehicles.Vehicle') }}</h4>
        <ul class="text-sm text-gray-600 dark:text-gray-300 space-y-1">
            <li>{{ $vehicle->getSummary() }}</li>
            <li>{{ $vehicle->getCapacitySummary() }}</li>
            <li>{{ __('vehicles.Vehicle Type') }}: {{ $vehicle->vehicleType?->getTranslation('name', app()->getLocale()) }}</li>
            <li>{{ __('Taxi Provider') }}: {{ $vehicle->taxiProvider?->name }}</li>
            <li>
                {{ __('Status') }}:
                @php($avail = $vehicle->is_available ? \App\Enums\Vehicles\VehicleAvailabilityEnum::AVAILABLE : \App\Enums\Vehicles\VehicleAvailabilityEnum::UNAVAILABLE)
                <span class="inline-flex items-center rounded px-2 py-0.5 text-xs font-medium {{ $avail->color() }}">{{ $avail->label() }}</span>
            </li>
        </ul>
    </div>
    <div class="rounded border border-gray-200 p-3 dark:border-gray-700 md:col-span-2">
        <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('vehicles.Photos') }}</h4>
        <div class="flex flex-wrap gap-2">
            @foreach(['image','image2','image3','image4'] as $slot)
                @if(!empty($vehicle->{$slot}))
                    <img src="/{{ $vehicle->{$slot} }}" class="h-20 w-20 rounded object-cover" alt="">
                @endif
            @endforeach
            @if(empty($vehicle->image) && empty($vehicle->image2) && empty($vehicle->image3) && empty($vehicle->image4))
                <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('No image') }}</div>
            @endif
        </div>
    </div>
</div>

