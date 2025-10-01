<x-layouts.dashboard :title="__('products.Edit Product')">
    <h1 class="text-2xl font-semibold mb-6 text-gray-900 dark:text-white">{{ __('products.Edit Product') }}</h1>

    <form action="{{ route('admin.products.update', $product->id) }}" method="post" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 space-y-6 dark:bg-gray-900 dark:border dark:border-gray-700">
        @csrf
        @include('admin.products.form', ['product' => $product])
        <div class="flex justify-end">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('dashboard.save') }}</button>
        </div>
    </form>

    <form action="{{ route('admin.products.destroy', $product->id) }}" method="post" class="mt-4" onsubmit="return confirm('{{ __('Are you sure?') }}')">
        @csrf
        @method('DELETE')
        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg">{{ __('dashboard.delete') }}</button>
    </form>
</x-layouts.dashboard>

<x-layouts.dashboard :title="__('dashboard.edit')">
    <h1 class="text-2xl font-semibold mb-6">{{ __('dashboard.edit') }}</h1>

    <div class="bg-white rounded-lg shadow p-6 space-y-6">
        <form action="{{ route('admin.products.update', $product->id) }}" method="post" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @include('admin.products.form', ['product' => $product])

            <div class="flex justify-end">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('users.buttons.save') }}</button>
            </div>
        </form>

        <form action="{{ route('admin.products.destroy', $product->id) }}" method="post" onsubmit="return confirm('Delete?')" class="flex justify-between">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg">{{ __('dashboard.delete') }}</button>
        </form>
    </div>
</x-layouts.dashboard>
