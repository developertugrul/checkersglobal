<x-layouts.dashboard :title="__('Edit Promo Code')">
    <h1 class="text-2xl font-semibold mb-6 text-gray-900 dark:text-white">{{ __('Edit Promo Code') }}</h1>

    <form action="{{ route('admin.settings.promo-codes.update', $promo->id) }}" method="post" class="bg-white rounded-lg shadow p-6 space-y-6 dark:bg-gray-900 dark:border dark:border-gray-700">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('Code') }}</label>
                <input type="text" name="code" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ old('code', $promo->code) }}">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('Discount Amount') }}</label>
                <input type="number" step="0.01" name="discount_amount" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ old('discount_amount', $promo->discount_amount) }}">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('Discount %') }}</label>
                <input type="number" step="0.01" name="discount_percentage" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ old('discount_percentage', $promo->discount_percentage) }}">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('Valid From') }}</label>
                <input type="date" name="valid_from" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ old('valid_from', optional($promo->valid_from)->format('Y-m-d')) }}">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('Valid Until') }}</label>
                <input type="date" name="valid_until" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ old('valid_until', optional($promo->valid_until)->format('Y-m-d')) }}">
            </div>
            <div class="flex items-end gap-4">
                <label class="inline-flex items-center space-x-2 text-gray-700 dark:text-gray-300"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $promo->is_active))> <span>{{ __('users.status.active') }}</span></label>
                <label class="inline-flex items-center space-x-2 text-gray-700 dark:text-gray-300"><input type="checkbox" name="is_single_use" value="1" @checked(old('is_single_use', $promo->is_single_use))> <span>{{ __('Single Use') }}</span></label>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('Description') }}</label>
            <textarea name="description" rows="4" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">{{ old('description', $promo->description) }}</textarea>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('admin.settings.promo-codes.index') }}" class="text-gray-600 dark:text-gray-300">&larr; {{ __('Back') }}</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('dashboard.save') }}</button>
        </div>
    </form>
</x-layouts.dashboard>
