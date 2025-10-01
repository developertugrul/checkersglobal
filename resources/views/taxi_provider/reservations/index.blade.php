<x-layouts.dashboard :title="[__('reservation.title')]"><div class="grid gap-4">
    <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <h2 class="text-lg font-semibold mb-3">{{ __('reservation.title') }}</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left text-gray-500">
                <tr>
                    <th class="py-2 px-3">{{ __('reservation.table.code') }}</th>
                    <th class="py-2 px-3">{{ __('reservation.table.route') }}</th>
                    <th class="py-2 px-3">{{ __('reservation.labels.date') }}</th>
                    <th class="py-2 px-3">{{ __('reservation.table.assigned') }}</th>
                    <th class="py-2 px-3">{{ __('reservation.labels.status') }}</th>
                    <th class="py-2 px-3" style="width: 220px"></th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse($reservations as $res)
                    <tr>
                        <td class="py-2 px-3">{{ $res->unique_id }}</td>
                        <td class="py-2 px-3">{{ $res->pickup_address }} → {{ $res->dropoff_address }}</td>
                        <td class="py-2 px-3">{{ $res->date_of_arrival?->format('Y-m-d') }}</td>
                        <td class="py-2 px-3">#{{ $res->taxi_provider_id }}</td>
                        <td class="py-2 px-3">
                            <span class="inline-flex items-center rounded px-2 py-1 text-xs {{ $res->provider_status==='approved' ? 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-200' : ($res->provider_status==='rejected' ? 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-200' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-200') }}">
                                {{ ucfirst($res->provider_status ?? 'pending') }}
                            </span>
                        </td>
                        <td class="py-2 px-3 text-right">
                            <form method="POST" action="{{ route('taxi_provider.reservations.accept', $res->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center rounded-lg bg-green-600 px-3 py-1.5 text-sm text-white hover:bg-green-700">{{ __('reservation.details.assignments') }}</button>
                            </form>
                            <form method="POST" action="{{ route('taxi_provider.reservations.reject', $res->id) }}" class="inline ml-2">
                                @csrf
                                <button type="submit" class="inline-flex items-center rounded-lg bg-red-600 px-3 py-1.5 text-sm text-white hover:bg-red-700">{{ __('reservation.labels.cancelled') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-4 text-center text-gray-500">{{ __('reservation.labels.no_data') }}</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $reservations->links() }}</div>
    </div>
</div></x-layouts.dashboard>


