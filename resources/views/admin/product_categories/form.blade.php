@php($locales = $locales ?? ['tr','en','ru'])
<div class="space-y-6" x-data="{ tab: '{{ $locales[0] }}' }">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('products.Parent') }}</label>
            <select name="parent_id" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                <option value="">—</option>
                @foreach($parents as $p)
                    <option value="{{ $p->id }}" @selected(old('parent_id', $category->parent_id ?? null) == $p->id)>{{ $p->getTranslation('name', app()->getLocale()) }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end">
            <label class="inline-flex items-center space-x-2 text-gray-700 dark:text-gray-300"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))> <span>{{ __('users.status.active') }}</span></label>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('products.Image') }}</label>
            <input type="file" name="image" accept="image/*" class="border rounded p-2 w-full dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
            @if(!empty($category->image))
                <div class="mt-2"><img src="/{{ $category->image }}" class="h-24" alt=""></div>
            @endif
        </div>
    </div>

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
                <input type="text" name="name[{{ $loc }}]" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ old("name.$loc", isset($category)? $category->getTranslation('name', $loc) : '') }}">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('products.Description') }} ({{ strtoupper($loc) }})</label>
                <textarea name="description[{{ $loc }}]" rows="4" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">{{ old("description.$loc", isset($category)? $category->getTranslation('description', $loc) : '') }}</textarea>
            </div>
        </div>
    @endforeach
</div>


