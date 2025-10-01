<x-layouts.dashboard :title="[__('agencies.referrals.commissions'), $agency->name]">
    <div class="grid gap-4">
        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-base font-semibold">{{ $agency->name }} — {{ __('agencies.referrals.commissions') }}</h3>
                <a href="{{ route('admin.agencies.index') }}" class="text-sm text-blue-600 hover:underline">{{ __('reservation.details.back') }}</a>
            </div>
            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                        <tr>
                            <th class="px-3 py-2">{{ __('reservation.table.code') }}</th>
                            <th class="px-3 py-2">{{ __('agencies.labels.agency') }}</th>
                            <th class="px-3 py-2">{{ __('reservation.table.total') }}</th>
                            <th class="px-3 py-2">{{ __('agencies.labels.commission_rate') }}</th>
                            <th class="px-3 py-2">{{ __('agencies.labels.commission_amount') }}</th>
                            <th class="px-3 py-2">{{ __('agencies.labels.status') }}</th>
                            <th class="px-3 py-2">{{ __('reservation.labels.date') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach($commissions as $c)
                            <tr>
                                <td class="px-3 py-2">{{ $c->reservation?->unique_id ?? '—' }}</td>
                                <td class="px-3 py-2">{{ $c->agency?->name ?? '—' }}</td>
                                <td class="px-3 py-2">{{ number_format((float)$c->reservation?->total_price, 2) }} {{ $c->reservation?->currency }}</td>
                                <td class="px-3 py-2">{{ number_format((float)$c->commission_rate, 2) }}%</td>
                                <td class="px-3 py-2 font-semibold">{{ number_format((float)$c->commission_amount, 2) }} {{ $c->reservation?->currency ?? 'EUR' }}</td>
                                <td class="px-3 py-2">
                                    <span class="inline-flex items-center rounded px-2 py-1 text-xs {{ $c->status==='paid' ? 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-200' : ($c->status==='pending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-200') }}">
                                        {{ ucfirst($c->status) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2">{{ optional($c->earned_at)->format('d.m.Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $commissions->links() }}</div>
        </div>
    </div>
</x-layouts.dashboard>


