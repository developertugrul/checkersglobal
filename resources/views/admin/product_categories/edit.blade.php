<x-layouts.dashboard :title="__('products.Edit Category')">
    <h1 class="text-2xl font-semibold mb-6 text-gray-900 dark:text-white">{{ __('products.Edit Category') }}</h1>

    <form action="{{ route('admin.product-categories.update', $category->id) }}" method="post" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 space-y-6 dark:bg-gray-900 dark:border dark:border-gray-700">
        @csrf
        @include('admin.product_categories.form', ['category' => $category])
        <div class="flex justify-end">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('dashboard.save') }}</button>
        </div>
    </form>

    <form action="{{ route('admin.product-categories.destroy', $category->id) }}" method="post" class="mt-4" onsubmit="return confirm('{{ __('Are you sure?') }}')">
        @csrf
        @method('DELETE')
        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg">{{ __('dashboard.delete') }}</button>
    </form>
</x-layouts.dashboard>


