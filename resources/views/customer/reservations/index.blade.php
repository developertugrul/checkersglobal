<x-layouts.dashboard :title="[__('reservation.title')]"><div class="grid gap-4">
    <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-semibold">{{ __('reservation.title') }}</h2>
            <a href="{{ route('customer.reservations.create') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">{{ __('dashboard.create') }}</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left text-gray-500">
                <tr>
                    <th class="py-2 px-3">{{ __('reservation.table.code') }}</th>
                    <th class="py-2 px-3">{{ __('reservation.table.route') }}</th>
                    <th class="py-2 px-3">{{ __('reservation.labels.date') }}</th>
                    <th class="py-2 px-3">{{ __('reservation.labels.status') }}</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse($rows as $res)
                    <tr>
                        <td class="py-2 px-3">{{ $res->unique_id }}</td>
                        <td class="py-2 px-3">{{ $res->pickup_address }} → {{ $res->dropoff_address }}</td>
                        <td class="py-2 px-3">{{ $res->date_of_arrival?->format('Y-m-d') }} {{ $res->time_of_arrival }}</td>
                        <td class="py-2 px-3">{{ ucfirst($res->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-center text-gray-500">{{ __('reservation.labels.no_data') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $rows->links() }}</div>
    </div>
</div></x-layouts.dashboard>


