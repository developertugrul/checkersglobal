<x-layouts.dashboard :title="[__('routes.dashboard_menu_settings.price_lists'), __('dashboard.edit')]"><div class="grid gap-4">
    <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <form method="POST" action="{{ route('taxi_provider.prices.update', $price->id) }}" class="grid gap-4 max-w-2xl">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Price</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $price->price) }}" class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 dark:border-gray-700 dark:bg-gray-900" required />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Currency</label>
                    <input name="currency" value="{{ old('currency', $price->currency) }}" class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 dark:border-gray-700 dark:bg-gray-900" required />
                </div>
            </div>
            <div class="flex justify-end">
                <button class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700" type="submit">{{ __('dashboard.save') }}</button>
            </div>
        </form>
    </div>
</div></x-layouts.dashboard>


