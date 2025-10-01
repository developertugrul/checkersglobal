<x-layouts.dashboard :title="[__('routes.dashboard_menu_settings.price_lists')]"><div class="grid gap-4">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold">{{ __('routes.dashboard_menu_settings.price_lists') }}</h2>
        <a href="{{ route('taxi_provider.prices.create') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">{{ __('dashboard.create') }}</a>
    </div>
    <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left text-gray-500">
                <tr>
                    <th class="py-2 px-3">From</th>
                    <th class="py-2 px-3">To</th>
                    <th class="py-2 px-3">Vehicle</th>
                    <th class="py-2 px-3">Round Trip</th>
                    <th class="py-2 px-3">Price</th>
                    <th class="py-2 px-3"></th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse($prices as $p)
                    <tr>
                        <td class="py-2 px-3">{{ $p->from_location_id }}</td>
                        <td class="py-2 px-3">{{ $p->to_location_id }}</td>
                        <td class="py-2 px-3">{{ $p->vehicle_type_id }}</td>
                        <td class="py-2 px-3">{{ $p->is_round_trip ? 'Yes' : 'No' }}</td>
                        <td class="py-2 px-3">{{ $p->price }} {{ $p->currency }}</td>
                        <td class="py-2 px-3 text-right">
                            <a href="{{ route('taxi_provider.prices.edit', $p->id) }}" class="inline-flex items-center rounded-lg border border-gray-200 px-3 py-1.5 text-sm hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800">{{ __('dashboard.edit') }}</a>
                            <form method="POST" action="{{ route('taxi_provider.prices.destroy', $p->id) }}" class="inline ml-2" onsubmit="return confirm('Delete?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center rounded-lg bg-red-600 px-3 py-1.5 text-sm text-white hover:bg-red-700">{{ __('dashboard.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-4 text-center text-gray-500">{{ __('reservation.labels.no_data') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $prices->links() }}</div>
    </div>
</div></x-layouts.dashboard>


