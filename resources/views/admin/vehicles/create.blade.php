<x-layouts.dashboard :title="__('vehicles.Create Vehicle')">
    <h1 class="text-2xl font-semibold mb-6 text-gray-900 dark:text-white">{{ __('vehicles.Create Vehicle') }}</h1>

    <form action="{{ route('admin.vehicles.store') }}" method="post" class="bg-white rounded-lg shadow p-6 space-y-6 dark:bg-gray-900 dark:border dark:border-gray-700">
        @csrf
        @include('admin.vehicles.form', ['vehicle' => null])
        <div class="flex justify-end">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('dashboard.save') }}</button>
        </div>
    </form>
</x-layouts.dashboard>


