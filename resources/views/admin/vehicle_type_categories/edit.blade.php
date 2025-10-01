<x-layouts.dashboard :title="__('dashboard.edit')">
    <form method="POST" action="{{ route('admin.vehicle-type-categories.update', $category->id) }}" class="bg-white rounded-lg shadow p-6 space-y-6 dark:bg-gray-900 dark:border dark:border-gray-700">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('products.Category') }}</label>
                <select name="parent_id" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700">
                    <option value="">—</option>
                    @foreach($parents as $p)
                        <option value="{{ $p->id }}" @selected($category->parent_id==$p->id)>{{ $p->getTranslation('name', app()->getLocale()) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('vehicles.Sort Order') }}</label>
                <input type="number" name="sort_order" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700" value="{{ $category->sort_order }}">
            </div>
            <label class="inline-flex items-center space-x-2"><input type="checkbox" name="is_active" value="1" @checked($category->is_active)> <span>{{ __('users.status.active') }}</span></label>
        </div>

        @php($locales = ['tr','en','ru'])
        <div class="border-b mb-3"><nav class="flex space-x-4">
                @foreach($locales as $loc)
                    <button type="button" class="py-2 px-3" x-data x-on:click.prevent="$dispatch('tab-{{ $loc }}')">{{ strtoupper($loc) }}</button>
                @endforeach
            </nav></div>
        <div x-data="{tab:'tr'}" x-on:tab-tr.window="tab='tr'" x-on:tab-en.window="tab='en'" x-on:tab-ru.window="tab='ru'">
            @foreach($locales as $loc)
                <div x-show="tab==='{{ $loc }}'" class="space-y-3">
                    <label class="block text-sm font-medium mb-1">{{ __('products.Name') }} ({{ strtoupper($loc) }})</label>
                    <input type="text" name="name[{{ $loc }}]" value="{{ $category->getTranslation('name', $loc) }}" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700">
                </div>
            @endforeach
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('dashboard.save') }}</button>
        </div>
    </form>
</x-layouts.dashboard>


