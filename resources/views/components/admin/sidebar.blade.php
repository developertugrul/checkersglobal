@php
    $isActive = static function (array|string $patterns): bool {
        foreach ((array) $patterns as $pattern) {
            if (request()->routeIs($pattern)) {
                return true;
            }
        }
        return false;
    };

    $linkClasses = 'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors';
@endphp

<nav class="space-y-6">
    <div>
        <p class="px-3 text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-gray-500">{{ __('routes.dashboard_menu_navigation') }}</p>
        <ul class="mt-3 space-y-1">
            @php
                $items = [
                    [
                        'label' => __('routes.dashboard_menu_items.dashboard'),
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.75 12 3l8.25 6.75v8.25A2.25 2.25 0 0 1 18 20.25H6A2.25 2.25 0 0 1 3.75 18V9.75z"/></svg>',
                        'route' => 'admin.dashboard',
                        'active' => ['admin.dashboard'],
                    ],
                    [
                        'label' => __('routes.dashboard_menu_items.users'),
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9 9 0 0 0-6 0M18.364 16.364A9 9 0 0 0 21 12M5.636 16.364A9 9 0 0 1 3 12m6-7.128a9 9 0 0 1 6 0M5.636 7.636A9 9 0 0 0 3 12m12-7.128A9 9 0 0 1 21 12M8.25 15a3.75 3.75 0 1 0 7.5 0 3.75 3.75 0 0 0-7.5 0z"/></svg>',
                        'route' => 'admin.users.index',
                        'active' => ['admin.users.*'],
                    ],
                    [
                        'label' => 'Pages',
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-7.5A3.375 3.375 0 0 0 5.25 11.625V18A2.25 2.25 0 0 0 7.5 20.25h9.75"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25H8.25A2.25 2.25 0 0 1 6 12V6.75A2.25 2.25 0 0 1 8.25 4.5h7.5A2.25 2.25 0 0 1 18 6.75V12a2.25 2.25 0 0 0 2.25 2.25z"/></svg>',
                        'route' => 'admin.pages.index',
                        'active' => ['admin.pages.*'],
                    ],
                    [
                        'label' => __('routes.dashboard_menu_items.agencies'),
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75V15a2.25 2.25 0 0 1 4.5 0v6h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/></svg>',
                        'route' => 'admin.agencies.index',
                        'active' => ['admin.agencies.*'],
                    ],
                    [
                        'label' => __('routes.dashboard_menu_items.taxi_providers'),
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5l1.5-6A2.25 2.25 0 0 1 6.68 6h10.64a2.25 2.25 0 0 1 2.18 1.5l1.5 6M3 13.5h18M3 13.5l-.75 3.75A2.25 2.25 0 0 0 4.455 19.5H19.545a2.25 2.25 0 0 0 2.205-2.25L21 13.5M21 13.5h-9m0 0V9"/></svg>',
                        'route' => 'admin.taxi-providers.index',
                        'active' => ['admin.taxi-providers.*'],
                    ],
                    [
                        'label' => __('routes.dashboard_menu_items.reservations'),
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h7.5M8.25 9.75h7.5m-7.5 3h4.5M6 3.75A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25h12A2.25 2.25 0 0 0 20.25 18V6A2.25 2.25 0 0 0 18 3.75H6z"/></svg>',
                        'route' => 'admin.reservations.index',
                        'active' => ['admin.reservations.*'],
                    ],
                    [
                        'label' => __('routes.dashboard_menu_items.products'),
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l9.72-9.72c.44-.44 1.15-.44 1.59 0L21.25 10.9m0 0v8.35a1.75 1.75 0 0 1-1.75 1.75H4.5A1.75 1.75 0 0 1 2.75 19.25V10.9m18.5 0L12 21.25 2.75 10.9"/></svg>',
                        'route' => 'admin.products.index',
                        'active' => ['admin.products.*'],
                    ],
                    [
                        'label' => __('routes.dashboard_menu_items.provider_price_changes'),
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 13l4 4 6-8"/></svg>',
                        'route' => 'admin.provider-prices.changes',
                        'active' => ['admin.provider-prices.*'],
                    ],
                    [
                        'label' => __('routes.dashboard_menu_items.vehicle_types'),
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75v-1.5a2.25 2.25 0 0 1 2.25-2.25h15a2.25 2.25 0 0 1 2.25 2.25v1.5M4.5 11.25V6.75a2.25 2.25 0 0 1 2.25-2.25h10.5A2.25 2.25 0 0 1 19.5 6.75v4.5M6 18.75a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zm12 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"/></svg>',
                        'route' => 'admin.vehicle-types.index',
                        'active' => ['admin.vehicle-types.*'],
                    ],
                    [
                        'label' => __('routes.dashboard_menu_items.vehicles'),
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 15.75v-2.25a2.25 2.25 0 0 1 2.25-2.25h12a2.25 2.25 0 0 1 2.25 2.25v2.25M5.25 9.75V7.5A2.25 2.25 0 0 1 7.5 5.25h9a2.25 2.25 0 0 1 2.25 2.25v2.25M6.75 18.75a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zm10.5 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"/></svg>',
                        'route' => 'admin.vehicles.index',
                        'active' => ['admin.vehicles.*'],
                    ],
                ];
            @endphp
            @foreach ($items as $item)
                @php $active = $isActive($item['active']); @endphp
                <li>
                    <a href="{{ route($item['route']) }}"
                       class="{{ $linkClasses }} {{ $active ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/60 dark:text-white' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-700 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white' }}">
                        {!! $item['icon'] !!}
                        <span>{{ $item['label'] }}</span>
                        @if ($active)
                            <span class="ml-auto h-2 w-2 rounded-full bg-blue-600"></span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <div>
        <p class="px-3 text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-gray-500">{{ __('routes.dashboard_menu_settings.title') }}</p>
        @php
            $settingsItems = [
                [
                    'label' => 'Site Settings',
                    'route' => 'admin.settings.site',
                    'active' => ['admin.settings.site'],
                ],
                [
                    'label' => __('routes.dashboard_menu_settings.destinations'),
                    'route' => 'admin.destinations.index',
                    'active' => ['admin.destinations.*'],
                ],
                [
                    'label' => __('routes.dashboard_menu_settings.price_lists'),
                    'route' => 'admin.price-list.index',
                    'active' => ['admin.price-list.*'],
                ],
                [
                    'label' => __('routes.dashboard_menu_settings.departments'),
                    'route' => 'admin.settings.departments.index',
                    'active' => ['admin.settings.departments.*'],
                ],
                [
                    'label' => __('routes.dashboard_menu_settings.promo_codes'),
                    'route' => 'admin.settings.promo-codes.index',
                    'active' => ['admin.settings.promo-codes.*'],
                ],
                [
                    'label' => __('routes.dashboard_menu_settings.general'),
                    'route' => 'admin.settings.general',
                    'active' => ['admin.settings.general'],
                ],
            ];
            $settingsPatterns = collect($settingsItems)->pluck('active')->flatten()->all();
            $settingsOpen = $isActive($settingsPatterns);
        @endphp
        <div class="mt-3 space-y-1">
            <button type="button"
                    class="{{ $linkClasses }} w-full justify-between text-gray-600 hover:bg-blue-50 hover:text-blue-700 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white"
                    data-collapse-toggle="settings-menu" aria-controls="settings-menu" aria-expanded="{{ $settingsOpen ? 'true' : 'false' }}">
                <span class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93l.76.318c.493.207.706.78.48 1.248l-.383.777a1.125 1.125 0 0 0 .21 1.248l.58.58c.39.389.39 1.022 0 1.41l-.58.58a1.125 1.125 0 0 0-.21 1.248l.384.777c.225.468.013 1.041-.48 1.248l-.76.318a1.125 1.125 0 0 0-.78.93l-.15.894c-.09.542-.56.94-1.109.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894a1.125 1.125 0 0 0-.781-.93l-.76-.318c-.494-.207-.707-.78-.482-1.248l.384-.777a1.125 1.125 0 0 0-.21-1.248l-.581-.58c-.389-.389-.389-1.022 0-1.41l.581-.58a1.125 1.125 0 0 0 .21-1.248l-.384-.777c-.225-.468-.012-1.041.482-1.248l.76-.318c.397-.166.71-.506.781-.93l.149-.894z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/></svg>
                    <span>{{ __('routes.dashboard_menu_configuration') }}</span>
                </span>
                <svg class="h-4 w-4 transition-transform {{ $settingsOpen ? 'rotate-180' : '' }}" data-collapse-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                </svg>
            </button>
            <ul id="settings-menu" class="ml-3 space-y-1 border-l border-gray-200 pl-3 {{ $settingsOpen ? '' : 'hidden' }} dark:border-gray-700">
                @foreach ($settingsItems as $item)
                    @php $active = $isActive($item['active']); @endphp
                    <li>
                        <a href="{{ route($item['route']) }}"
                           class="{{ $linkClasses }} {{ $active ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/60 dark:text-white' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-700 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white' }}">
                            <span>{{ $item['label'] }}</span>
                            @if ($active)
                                <span class="ml-auto h-2 w-2 rounded-full bg-blue-600"></span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</nav>
