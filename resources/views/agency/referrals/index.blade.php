<x-layouts.dashboard :title="[__('agencies.referrals.title')]"><div class="grid gap-4">
    <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <h2 class="text-lg font-semibold mb-2">{{ __('agencies.referrals.your_referral_code') }}</h2>
        <div class="flex items-center gap-3">
            <div class="rounded-lg bg-gray-50 px-3 py-2 text-sm dark:bg-gray-800">{{ $refCode ?? '-' }}</div>
            <button type="button" class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900" onclick="navigator.clipboard.writeText('{{ $refCode }}')">
                {{ __('dashboard.copy') }}
            </button>
        </div>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <h2 class="text-lg font-semibold mb-3">{{ __('agencies.referrals.registered_with_code') }}</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left text-gray-500">
                <tr>
                    <th class="py-2">ID</th>
                    <th class="py-2">{{ __('agencies.fields.name') }}</th>
                    <th class="py-2">{{ __('reservation.labels.date') }}</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse($referredAgencies as $a)
                    <tr>
                        <td class="py-2">{{ $a->id }}</td>
                        <td class="py-2">{{ $a->name }}</td>
                        <td class="py-2">{{ $a->created_at?->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="py-4 text-center text-gray-500" colspan="3">{{ __('reservation.labels.no_data') }}</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $referredAgencies->links() }}</div>
    </div>
</div></x-layouts.dashboard>


