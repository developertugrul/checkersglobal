<x-layouts.dashboard :title="[__('agencies.settings.company')]"><div class="grid gap-4">
    <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <h2 class="text-lg font-semibold mb-4">{{ __('agencies.settings.company') }}</h2>
        <form method="POST" action="{{ route('taxi_provider.settings.company.update') }}" class="grid gap-4 max-w-2xl">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('agencies.fields.name') }}</label>
                <input name="name" value="{{ old('name', $provider?->name) }}" class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 dark:border-gray-700 dark:bg-gray-900" />
            </div>
            <div class="flex justify-end">
                <button class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700" type="submit">{{ __('dashboard.save') }}</button>
            </div>
        </form>
    </div>
</div></x-layouts.dashboard>


