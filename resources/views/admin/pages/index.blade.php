<x-layouts.dashboard :title="__('Pages')">
    <div class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-semibold">{{ __('Pages') }}</h1>
            <a href="{{ route('admin.pages.create') }}" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2">{{ __('New Page') }}</a>
        </div>
        <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
            <table class="min-w-full text-xs">
                <thead class="bg-gray-50 text-gray-500 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-3 text-left">ID</th>
                        <th class="px-4 py-3 text-left">{{ __('Title') }}</th>
                        <th class="px-4 py-3 text-left">Slug</th>
                        <th class="px-4 py-3 text-left">{{ __('Status') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pages as $page)
                    <tr class="border-t dark:border-gray-700">
                        <td class="px-4 py-2">{{ $page->id }}</td>
                        <td class="px-4 py-2">{{ $page->getTranslation('title', app()->getLocale()) }}</td>
                        <td class="px-4 py-2">{{ $page->slug }}</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 text-xs rounded-full {{ $page->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $page->is_published ? __('Published') : __('Draft') }}</span>
                        </td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.pages.edit', $page) }}" class="text-blue-600 hover:underline">{{ __('Edit') }}</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $pages->links() }}</div>
    </div>
</x-layouts.dashboard>
