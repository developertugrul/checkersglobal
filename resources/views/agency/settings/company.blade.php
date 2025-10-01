<x-layouts.dashboard :title="[__('agencies.settings.company')]"><div class="grid gap-4">
    <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <h2 class="text-lg font-semibold mb-4">{{ __('agencies.settings.company') }}</h2>
        <form method="POST" action="{{ route('agency.settings.company.update') }}" class="grid gap-4 max-w-2xl">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('agencies.fields.name') }}</label>
                <input name="name" value="{{ old('name', $agency?->name) }}" class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 dark:border-gray-700 dark:bg-gray-900" />
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('agencies.fields.commission_rate') }}</label>
                    <input type="number" step="0.01" name="commission_rate" value="{{ old('commission_rate', $agency?->commission_rate) }}" class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 dark:border-gray-700 dark:bg-gray-900" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('agencies.fields.debt_limit') }}</label>
                    <input type="number" step="0.01" name="debt_limit" value="{{ old('debt_limit', $agency?->debt_limit) }}" class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 dark:border-gray-700 dark:bg-gray-900" />
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('agencies.fields.payment_period') }}</label>
                    <input type="number" name="payment_period" value="{{ old('payment_period', $agency?->payment_period) }}" class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 dark:border-gray-700 dark:bg-gray-900" />
                </div>
                <div class="flex items-center gap-2 mt-6">
                    <input id="can_borrow" type="checkbox" name="can_borrow" value="1" {{ old('can_borrow', $agency?->can_borrow) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600" />
                    <label for="can_borrow" class="text-sm">{{ __('agencies.fields.can_borrow') }}</label>
                </div>
            </div>
            <div class="flex justify-end">
                <button class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white shadow hover:bg-blue-700" type="submit">{{ __('dashboard.save') }}</button>
            </div>
        </form>
    </div>
</div></x-layouts.dashboard>


