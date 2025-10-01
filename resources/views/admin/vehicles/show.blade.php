<x-layouts.dashboard :title="__('vehicles.Vehicle')">
    <h1 class="text-2xl font-semibold mb-6 text-gray-900 dark:text-white">{{ __('vehicles.Vehicle') }}</h1>

    <div class="bg-white rounded-lg shadow p-6 dark:bg-gray-900 dark:border dark:border-gray-700">
        @include('admin.vehicles.partials.details', ['vehicle' => $vehicle])
    </div>
</x-layouts.dashboard>


