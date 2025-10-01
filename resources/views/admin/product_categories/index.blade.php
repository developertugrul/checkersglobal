<x-layouts.dashboard :title="__('products.Categories')">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('products.Categories') }}</h1>
        <a href="{{ route('admin.product-categories.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('dashboard.create') }}</a>
    </div>

    <div class="bg-white rounded-lg shadow p-4 dark:bg-gray-900 dark:border dark:border-gray-700">
        <table class="min-w-full text-left">
            <thead>
            <tr>
                <th class="py-2 px-3">#</th>
                <th class="py-2 px-3">{{ __('products.Name') }}</th>
                <th class="py-2 px-3">{{ __('products.Parent') }}</th>
                <th class="py-2 px-3">{{ __('Status') }}</th>
                <th class="py-2 px-3"></th>
            </tr>
            </thead>
            <tbody>
            @foreach($categories as $cat)
                <tr class="border-t hover:bg-gray-50 dark:hover:bg-gray-800/40">
                    <td class="py-2 px-3">{{ $cat->id }}</td>
                    <td class="py-2 px-3">{{ $cat->getTranslation('name', app()->getLocale()) }}</td>
                    <td class="py-2 px-3">{{ $cat->parent?->getTranslation('name', app()->getLocale()) }}</td>
                    <td class="py-2 px-3">
                        <span class="inline-flex items-center rounded px-2 py-0.5 text-xs font-medium {{ $cat->is_active ? 'bg-green-200 dark:bg-green-700 text-green-800 dark:text-green-300' : 'bg-red-200 dark:bg-red-700 text-red-800 dark:text-red-300' }}">{{ $cat->is_active ? __('users.status.active') : __('users.status.inactive') }}</span>
                    </td>
                    <td class="py-2 px-3 text-right space-x-2">
                        <a href="{{ route('admin.product-categories.edit', $cat->id) }}" class="text-blue-600">{{ __('dashboard.edit') }}</a>
                        <form action="{{ route('admin.product-categories.destroy', $cat->id) }}" method="post" class="inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">{{ __('dashboard.delete') }}</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $categories->links() }}</div>
    </div>
</x-layouts.dashboard>


