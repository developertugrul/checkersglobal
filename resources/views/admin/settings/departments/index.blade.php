<x-layouts.dashboard :title="__('Departments')">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Departments') }}</h1>
        <a href="{{ route('admin.settings.departments.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('dashboard.create') }}</a>
    </div>

    <div class="bg-white rounded-lg shadow p-4 dark:bg-gray-900 dark:border dark:border-gray-700">
        <table class="min-w-full text-left">
            <thead>
            <tr>
                <th class="py-2 px-3">#</th>
                <th class="py-2 px-3">{{ __('Name') }}</th>
                <th class="py-2 px-3">{{ __('Status') }}</th>
                <th class="py-2 px-3"></th>
            </tr>
            </thead>
            <tbody>
            @php($departments = app(\App\Services\Settings\DepartmentService::class)->getDepartments([], 50))
            @foreach($departments as $dep)
                <tr class="border-t hover:bg-gray-50 dark:hover:bg-gray-800/40">
                    <td class="py-2 px-3">{{ $dep->id }}</td>
                    <td class="py-2 px-3">{{ is_array($dep->name) ? ($dep->name[app()->getLocale()] ?? reset($dep->name)) : $dep->name }}</td>
                    <td class="py-2 px-3">
                        <span class="inline-flex items-center rounded px-2 py-0.5 text-xs font-medium {{ $dep->is_active ? 'bg-green-200 dark:bg-green-700 text-green-800 dark:text-green-300' : 'bg-red-200 dark:bg-red-700 text-red-800 dark:text-red-300' }}">{{ $dep->is_active ? __('users.status.active') : __('users.status.inactive') }}</span>
                    </td>
                    <td class="py-2 px-3 text-right space-x-2">
                        <a href="{{ route('admin.settings.departments.edit', $dep->id) }}" class="text-blue-600">{{ __('dashboard.edit') }}</a>
                        <form action="{{ route('admin.settings.departments.destroy', $dep->id) }}" method="post" class="inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">{{ __('dashboard.delete') }}</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $departments->links() }}</div>
    </div>
</x-layouts.dashboard>
