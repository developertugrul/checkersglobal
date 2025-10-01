<x-layouts.dashboard :title="[__('agencies.status.pending')]">
    <div class="mx-auto max-w-2xl">
        <div class="rounded-2xl border border-yellow-200 bg-yellow-50 p-6 text-yellow-900 dark:border-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-100">
            <div class="mb-2 text-lg font-semibold">{{ __('agencies.status.pending') }}</div>
            <p class="text-sm">{{ __('agencies.messages.complete_company_profile') }}</p>
            <div class="mt-4 flex items-center gap-2">
                <a href="{{ route('agency.settings.company') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">{{ __('agencies.settings.company') }}</a>
            </div>
        </div>
    </div>
</x-layouts.dashboard>


