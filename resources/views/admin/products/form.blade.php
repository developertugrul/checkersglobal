@php($locales = $locales ?? ['tr','en','ru'])
<div class="space-y-6" x-data="{ tab: '{{ $locales[0] }}' }" x-cloak>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('products.Category') }}</label>
            <select name="category_id" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                <option value="">—</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id ?? null) == $cat->id)>{{ $cat->getTranslation('name', app()->getLocale()) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('products.Price') }}</label>
            <input type="number" step="0.01" name="price" class="w-full border dark:bg-gray-900 dark:border-gray-700 rounded p-2" value="{{ old('price', $product->price ?? 0) }}">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('products.Discount') }}</label>
            <input type="number" step="0.01" name="discount" class="w-full border dark:bg-gray-900 dark:border-gray-700 rounded p-2" value="{{ old('discount', $product->discount ?? 0) }}">
        </div>
        <div class="flex items-end gap-4">
            <label class="inline-flex items-center space-x-2 text-gray-700 dark:text-gray-300"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))> <span>{{ __('users.status.active') }}</span></label>
            <label class="inline-flex items-center space-x-2 text-gray-700 dark:text-gray-300"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false))> <span>{{ __('frontend.featured') }}</span></label>
        </div>
    </div>

    <div>
        <div class="border-b mb-3">
            <nav class="flex space-x-4">
                @foreach($locales as $loc)
                    <button type="button" class="py-2 px-3 text-gray-700 dark:text-gray-300" :class="{ 'border-b-2 border-blue-600 font-semibold': tab === '{{ $loc }}' }" @click.prevent="tab='{{ $loc }}'">{{ strtoupper($loc) }}</button>
                @endforeach
            </nav>
        </div>
        @foreach($locales as $loc)
            <div x-show="tab==='{{ $loc }}'" x-transition class="space-y-3">
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('products.Name') }} ({{ strtoupper($loc) }})</label>
                    <input type="text" name="name[{{ $loc }}]" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ old("name.$loc", isset($product)? $product->getTranslation('name', $loc) : '') }}">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('products.Description') }} ({{ strtoupper($loc) }})</label>
                    <textarea name="description[{{ $loc }}]" rows="4" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">{{ old("description.$loc", isset($product)? $product->getTranslation('description', $loc) : '') }}</textarea>
                </div>
            </div>
        @endforeach
    </div>

    <div>
        <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('products.Image') }}</label>
        <input type="file" name="image" accept="image/*" class="border rounded p-2 w-full dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
        @if(!empty($product->image))
            <div class="mt-2"><img src="/{{ $product->image }}" alt="" class="h-24"></div>
        @endif
    </div>
</div>
