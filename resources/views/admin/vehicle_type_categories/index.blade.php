<x-layouts.dashboard :title="__('vehicles.Categories')">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">{{ __('vehicles.Categories') }}</h1>
        <a href="{{ route('admin.vehicle-type-categories.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('dashboard.create') }}</a>
    </div>

    <div class="bg-white rounded-lg shadow p-4 dark:bg-gray-900 dark:border dark:border-gray-700">
        <table class="min-w-full text-left">
            <thead>
            <tr>
                <th class="py-2 px-3">#</th>
                <th class="py-2 px-3">{{ __('products.Name') }}</th>
                <th class="py-2 px-3">{{ __('users.status.active') }}</th>
                <th class="py-2 px-3">{{ __('vehicles.Sort Order') }}</th>
                <th class="py-2 px-3">{{ __('vehicles.Vehicles') }}</th>
                <th class="py-2 px-3"></th>
            </tr>
            </thead>
            <tbody>
            @foreach($categories as $cat)
                <tr class="border-t">
                    <td class="py-2 px-3">{{ $cat->id }}</td>
                    <td class="py-2 px-3">{{ $cat->getTranslation('name', app()->getLocale()) }}</td>
                    <td class="py-2 px-3">{{ $cat->is_active ? __('users.status.yes') : __('users.status.no') }}</td>
                    <td class="py-2 px-3">{{ $cat->sort_order }}</td>
                    <td class="py-2 px-3">{{ $cat->vehicle_types_count }}</td>
                    <td class="py-2 px-3 text-right space-x-2">
                        <a href="{{ route('admin.vehicle-type-categories.edit', $cat->id) }}" class="text-blue-600">{{ __('dashboard.edit') }}</a>
                        <form action="{{ route('admin.vehicle-type-categories.destroy', $cat->id) }}" method="post" class="inline" onsubmit="return confirm('Delete?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600">{{ __('dashboard.delete') }}</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $categories->links() }}
        </div>
    </div>
</x-layouts.dashboard>


