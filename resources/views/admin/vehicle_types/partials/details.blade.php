<div class="grid grid-cols-1 gap-4 md:grid-cols-3">
    <div class="rounded border border-gray-200 p-3 dark:border-gray-700">
        <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('vehicles.Features') }}</h4>
        <ul class="text-sm text-gray-600 dark:text-gray-300 space-y-1">
            <li>{{ __('products.Name') }}: {{ $type->getTranslation('name', app()->getLocale()) }}</li>
            <li>{{ __('products.Category') }}: {{ $type->category?->getTranslation('name', app()->getLocale()) }}</li>
            <li>{{ __('vehicles.Seating Capacity') }}: {{ $type->passenger_capacity }}</li>
            <li>{{ __('vehicles.Luggage Capacity') }}: {{ $type->luggage_capacity }}</li>
            <li>{{ __('vehicles.Status') }}: {{ $type->is_active ? __('users.status.active') : __('users.status.inactive') }}</li>
            <li>{{ __('vehicles.Total Vehicles') }}: {{ $type->vehicles_count }}</li>
            <li>{{ __('Price Lists') }}: {{ $type->price_lists_count ?? $type->priceLists()->count() }}</li>
            <li>{{ __('Last Updated') }}: {{ optional($type->updated_at)->format('Y-m-d H:i') }}</li>
        </ul>
    </div>
    <div class="rounded border border-gray-200 p-3 dark:border-gray-700 md:col-span-2">
        <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('vehicles.Photos') }}</h4>
        <div class="flex flex-wrap gap-2">
            @if($type->icon)
                <img src="/{{ $type->icon }}" class="h-20 w-20 rounded object-cover" alt="">
            @endif
            @forelse($type->photos as $p)
                <img src="/{{ $p->photo?->path ?? $type->icon }}" class="h-20 w-20 rounded object-cover" alt="">
            @empty
                @if(!$type->icon)
                    <div class="text-sm text-gray-500">{{ __('No image') }}</div>
                @endif
            @endforelse
        </div>
    </div>
</div>

