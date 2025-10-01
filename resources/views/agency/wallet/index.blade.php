<x-layouts.dashboard :title="[__('agencies.wallet.title')]"><div class="grid gap-4">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <div class="text-sm text-gray-500">{{ __('agencies.fields.commission_rate') }}</div>
            <div class="text-xl font-semibold">{{ data_get($walletSummary,'commission_rate', 0) }}%</div>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <div class="text-sm text-gray-500">{{ __('agencies.fields.debt_limit') }}</div>
            <div class="text-xl font-semibold">{{ data_get($walletSummary,'debt_limit', 0) }}</div>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <div class="text-sm text-gray-500">{{ __('agencies.fields.current_debt') }}</div>
            <div class="text-xl font-semibold">{{ data_get($walletSummary,'current_debt', 0) }}</div>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <div class="text-sm text-gray-500">{{ __('agencies.fields.available_credit') }}</div>
            <div class="text-xl font-semibold">{{ data_get($walletSummary,'available_credit', 0) }}</div>
        </div>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <h2 class="text-lg font-semibold mb-3">{{ __('agencies.wallet.transactions') }}</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left text-gray-500">
                <tr>
                    <th class="py-2">#</th>
                    <th class="py-2">{{ __('agencies.wallet.type') }}</th>
                    <th class="py-2">{{ __('agencies.wallet.amount') }}</th>
                    <th class="py-2">{{ __('agencies.wallet.description') }}</th>
                    <th class="py-2">{{ __('agencies.wallet.date') }}</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse($transactions as $tx)
                    <tr>
                        <td class="py-2">{{ $tx->id }}</td>
                        <td class="py-2">{{ ucfirst($tx->type) }}</td>
                        <td class="py-2">{{ $tx->amount }} {{ $tx->currency }}</td>
                        <td class="py-2">{{ $tx->description }}</td>
                        <td class="py-2">{{ $tx->transacted_at?->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="py-4 text-center text-gray-500" colspan="5">{{ __('reservation.labels.no_data') }}</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $transactions->links() }}</div>
    </div>
</div></x-layouts.dashboard>


