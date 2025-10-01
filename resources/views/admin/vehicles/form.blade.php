@php($locales = $locales ?? ['tr','en','ru'])
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('vehicles.Vehicle Type') }}</label>
            <select name="vehicle_type_id" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                @foreach($types as $t)
                    <option value="{{ $t->id }}" @selected(old('vehicle_type_id', $vehicle->vehicle_type_id ?? null) == $t->id)>{{ $t->getTranslation('name', app()->getLocale()) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('Taxi Provider') }}</label>
            <select name="taxi_provider_id" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                <option value="">—</option>
                @foreach($providers as $p)
                    <option value="{{ $p->id }}" @selected(old('taxi_provider_id', $vehicle->taxi_provider_id ?? null) == $p->id)>{{ $p->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('vehicles.Driver') }}</label>
            <select name="driver_id" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                <option value="">—</option>
                @foreach($drivers as $d)
                    <option value="{{ $d->id }}" @selected(old('driver_id', $vehicle->driver_id ?? null) == $d->id)>{{ $d->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('vehicles.License Plate') }}</label>
            <input type="text" name="license_plate" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ old('license_plate', $vehicle->license_plate ?? '') }}">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('vehicles.Brand') }}</label>
            <input type="text" name="brand" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ old('brand', $vehicle->brand ?? '') }}">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('vehicles.Model') }}</label>
            <input type="text" name="model" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ old('model', $vehicle->model ?? '') }}">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('vehicles.Year') }}</label>
            <input type="number" name="year" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ old('year', $vehicle->year ?? date('Y')) }}">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('vehicles.Seating Capacity') }}</label>
            <input type="number" name="seating_capacity" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ old('seating_capacity', $vehicle->seating_capacity ?? 1) }}">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('vehicles.Luggage Capacity') }}</label>
            <input type="number" name="luggage_capacity" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ old('luggage_capacity', $vehicle->luggage_capacity ?? 0) }}">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('vehicles.Color') }}</label>
            <input type="text" name="color" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ old('color', $vehicle->color ?? '') }}">
        </div>
        <div class="flex items-end">
            <label class="inline-flex items-center space-x-2 text-gray-700 dark:text-gray-300"><input type="checkbox" name="is_available" value="1" @checked(old('is_available', $vehicle->is_available ?? true))> <span>{{ __('users.status.active') }}</span></label>
        </div>
    </div>
</div>


