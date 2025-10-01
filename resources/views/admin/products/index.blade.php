<x-layouts.dashboard :title="__('products.Products')">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('products.Products') }}</h1>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.product-categories.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">{{ __('products.Categories') }}</a>
            <a href="{{ route('admin.products.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('dashboard.create') }}</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-4 dark:bg-gray-900 dark:border dark:border-gray-700">
        <table class="min-w-full text-left">
            <thead>
            <tr>
                <th class="py-2 px-3 w-10"></th>
                <th class="py-2 px-3">#</th>
                <th class="py-2 px-3">{{ __('products.Name') }}</th>
                <th class="py-2 px-3">{{ __('products.Category') }}</th>
                <th class="py-2 px-3">{{ __('products.Price') }}</th>
                <th class="py-2 px-3">{{ __('products.Status') }}</th>
                <th class="py-2 px-3"></th>
            </tr>
            </thead>
            <tbody id="products-tbody">
            @foreach($products as $p)
                <tr class="border-t hover:bg-gray-50 dark:hover:bg-gray-800/40" data-id="{{ $p->id }}">
                    <td class="py-2 px-3 align-top">
                        <button type="button" class="p-expander inline-flex h-8 w-8 items-center justify-center rounded-md border border-gray-200 bg-white text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                            <svg class="icon-down h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                            <svg class="icon-up h-4 w-4 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 15 6-6 6 6"/></svg>
                        </button>
                    </td>
                    <td class="py-2 px-3 align-top">{{ $p->id }}</td>
                    <td class="py-2 px-3 align-top">
                        <div class="flex items-center gap-3">
                            @if($p->image)
                                <img src="/{{ $p->image }}" class="h-10 w-10 rounded object-cover" alt="">
                            @else
                                <div class="h-10 w-10 rounded bg-gray-100"></div>
                            @endif
                            <div>
                                <div class="font-medium">{{ $p->getTranslation('name', app()->getLocale()) }}</div>
                                <div class="text-xs text-gray-500">ID: {{ $p->id }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="py-2 px-3 align-top">{{ $p->category?->getTranslation('name', app()->getLocale()) }}</td>
                    <td class="py-2 px-3 align-top">{{ $p->price }}</td>
                    <td class="py-2 px-3 align-top">{{ $p->is_active ? __('users.status.active') : __('users.status.inactive') }}</td>
                    <td class="py-2 px-3 text-right space-x-2 align-top">
                        <a href="{{ route('admin.products.edit', $p->id) }}" class="text-blue-600">{{ __('dashboard.edit') }}</a>
                        <form action="{{ route('admin.products.destroy', $p->id) }}" method="post" class="inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600">{{ __('dashboard.delete') }}</button>
                        </form>
                    </td>
                </tr>
                <tr class="p-expand-row hidden bg-gray-50 dark:bg-gray-800/30">
                    <td colspan="7" class="px-3 py-3">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="rounded border border-gray-200 p-3 dark:border-gray-700">
                                <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('products.Details') }}</h4>
                                <ul class="text-sm text-gray-600 dark:text-gray-300 space-y-1">
                                    <li>{{ __('products.Price') }}: {{ $p->price }}</li>
                                    <li>{{ __('products.Discount') }}: {{ $p->discount }}</li>
                                    <li>{{ __('products.Status') }}: {{ $p->is_active ? __('users.status.active') : __('users.status.inactive') }}</li>
                                    <li>{{ __('products.Featured') }}: {{ $p->is_featured ? __('users.status.yes') : __('users.status.no') }}</li>
                                </ul>
                            </div>
                            <div class="rounded border border-gray-200 p-3 dark:border-gray-700 md:col-span-2">
                                <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('products.Description') }}</h4>
                                <div class="text-sm text-gray-600 dark:text-gray-300">{!! nl2br(e($p->getTranslation('description', app()->getLocale()))) !!}</div>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>

    @push('scripts')
        <script>
            (function(){
                const tbody = document.getElementById('products-tbody');
                if (!tbody) return;
                tbody.addEventListener('click', function(ev){
                    const btn = ev.target.closest('.p-expander');
                    if (!btn) return;
                    const tr = btn.closest('tr');
                    const next = tr.nextElementSibling;
                    const down = btn.querySelector('.icon-down');
                    const up = btn.querySelector('.icon-up');
                    if (next && next.classList.contains('p-expand-row')) {
                        const isHidden = next.classList.contains('hidden');
                        next.classList.toggle('hidden');
                        if (down && up) { if (isHidden) { down.classList.add('hidden'); up.classList.remove('hidden'); } else { up.classList.add('hidden'); down.classList.remove('hidden'); } }
                    }
                });
            })();
        </script>
    @endpush
</x-layouts.dashboard>

<x-layouts.dashboard :title="__('products.Products')">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">{{ __('products.Products') }}</h1>
        <a href="{{ route('admin.products.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('Create') }}</a>
    </div>

    <div class="bg-white rounded-lg shadow p-4">
        <table class="min-w-full text-left">
            <thead>
            <tr>
                <th class="py-2 px-3">#</th>
                <th class="py-2 px-3">{{ __('auth.name') }}</th>
                <th class="py-2 px-3">{{ __('products.Category') }}</th>
                <th class="py-2 px-3">{{ __('products.Price') }}</th>
                <th class="py-2 px-3">{{ __('dashboard.active') }}</th>
                <th class="py-2 px-3"></th>
            </tr>
            </thead>
            <tbody>
            @foreach($products as $product)
                <tr class="border-t">
                    <td class="py-2 px-3">{{ $product->id }}</td>
                    <td class="py-2 px-3">{{ $product->getTranslation('name', app()->getLocale()) }}</td>
                    <td class="py-2 px-3">{{ $product->category?->getTranslation('name', app()->getLocale()) }}</td>
                    <td class="py-2 px-3">€{{ number_format($product->price,2) }}</td>
                    <td class="py-2 px-3">{{ $product->is_active ? __('dashboard.yes') : __('dashboard.no') }}</td>
                    <td class="py-2 px-3 text-right space-x-2">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="text-blue-600">{{ __('dashboard.edit') }}</a>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="post" class="inline" onsubmit="return confirm('{{ __('dashboard.delete') }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600">{{ __('dashboard.delete') }}</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>
</x-layouts.dashboard>
