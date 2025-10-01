<x-layouts.dashboard :title="__('Edit Department')">
    <h1 class="text-2xl font-semibold mb-6 text-gray-900 dark:text-white">{{ __('Edit Department') }}</h1>

    @php($dep = app(\App\Services\Settings\DepartmentService::class)->getDepartmentById(request()->route('department')))

    <form action="{{ route('admin.settings.departments.update', $dep->id) }}" method="post" class="bg-white rounded-lg shadow p-6 space-y-6 dark:bg-gray-900 dark:border dark:border-gray-700" x-data="{ tab: 'tr' }">
        @csrf
        @method('PUT')

        <div class="border-b mb-3">
            <nav class="flex space-x-4">
                @foreach(['tr','en','ru'] as $loc)
                    <button type="button" class="py-2 px-3 text-gray-700 dark:text-gray-300" :class="{ 'border-b-2 border-blue-600 font-semibold': tab === '{{ $loc }}' }" @click.prevent="tab='{{ $loc }}'">{{ strtoupper($loc) }}</button>
                @endforeach
            </nav>
        </div>

        @foreach(['tr','en','ru'] as $loc)
            <div x-show="tab==='{{ $loc }}'" x-transition>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('Name') }} ({{ strtoupper($loc) }})</label>
                <input type="text" name="name[{{ $loc }}]" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ old("name.$loc", is_array($dep->name) ? ($dep->name[$loc] ?? '') : $dep->name) }}">
            </div>
        @endforeach

        <div class="flex items-center gap-4">
            <label class="inline-flex items-center space-x-2 text-gray-700 dark:text-gray-300"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $dep->is_active))> <span>{{ __('users.status.active') }}</span></label>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('admin.settings.departments.index') }}" class="text-gray-600 dark:text-gray-300">&larr; {{ __('Back') }}</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('dashboard.save') }}</button>
        </div>
    </form>
</x-layouts.dashboard>
