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

@php($agency = Auth::user()?->agency ?? Auth::user()?->agencies()->with('wallet')->first())
<nav class="space-y-6">
    <div>
        @if($agency)
            <div class="mb-3 rounded-xl border border-gray-200 bg-white px-3 py-2 dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-center justify-between">
                    <div class="text-xs text-gray-500">{{ __('agencies.wallet.title') }}</div>
                    <a href="{{ route('agency.wallet.index') }}" class="text-xs text-blue-600 hover:underline">{{ __('reservation.details.details') }}</a>
                </div>
                <div class="mt-1 text-sm font-semibold">{{ $agency->wallet?->balance ?? 0 }} {{ $agency->wallet?->currency ?? 'EUR' }}</div>
            </div>
        @endif
        <p class="px-3 text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-gray-500">{{ __('routes.dashboard_menu_navigation') }}</p>
        <ul class="mt-3 space-y-1">
            @php
                $items = [
                    [
                        'label' => __('routes.dashboard_menu_items.dashboard'),
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.75 12 3l8.25 6.75v8.25A2.25 2.25 0 0 1 18 20.25H6A2.25 2.25 0 0 1 3.75 18V9.75z"/></svg>',
                        'route' => 'agency.dashboard',
                        'active' => ['agency.dashboard'],
                    ],
                    [
                        'label' => __('reservation.title'),
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h7.5M8.25 9.75h7.5m-7.5 3h4.5M6 3.75A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25h12A2.25 2.25 0 0 0 20.25 18V6A2.25 2.25 0 0 0 18 3.75H6z"/></svg>',
                        'route' => 'agency.reservations.index',
                        'active' => ['agency.reservations.*'],
                    ],
                    [
                        'label' => __('agencies.wallet.title', [], app()->getLocale()),
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.75V6.75A2.25 2.25 0 0 0 18.75 4.5H5.25A2.25 2.25 0 0 0 3 6.75v10.5A2.25 2.25 0 0 0 5.25 19.5h13.5A2.25 2.25 0 0 0 21 17.25v-1.5m0-3H15.75a1.5 1.5 0 0 1 0-3H21v3z"/></svg>',
                        'route' => 'agency.wallet.index',
                        'active' => ['agency.wallet.*'],
                    ],
                    [
                        'label' => __('agencies.referrals.title', [], app()->getLocale()),
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 13.5a3 3 0 1 0-6 0m9 8.25a6 6 0 0 0-12 0M8.25 9A3.75 3.75 0 1 1 12 12.75 3.75 3.75 0 0 1 8.25 9z"/></svg>',
                        'route' => 'agency.referrals.index',
                        'active' => ['agency.referrals.*'],
                    ],
                    [
                        'label' => __('agencies.referrals.commissions', [], app()->getLocale()),
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6"/></svg>',
                        'route' => 'agency.commissions.index',
                        'active' => ['agency.commissions.*'],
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

    <div class="pt-2 border-t border-gray-100 dark:border-gray-800">
        <p class="px-3 text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-gray-500">{{ __('routes.dashboard_menu_settings.title') }}</p>
        @php
            $settingsItems = [
                [
                    'label' => __('agencies.settings.company'),
                    'route' => 'agency.settings.company',
                    'active' => ['agency.settings.company'],
                ],
            ];
            $settingsPatterns = collect($settingsItems)->pluck('active')->flatten()->all();
            $settingsOpen = $isActive($settingsPatterns);
        @endphp
        <div class="mt-3 space-y-1">
            <button type="button"
                    class="{{ $linkClasses }} w-full justify-between text-gray-600 hover:bg-blue-50 hover:text-blue-700 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white"
                    data-collapse-toggle="agency-settings-menu" aria-controls="agency-settings-menu" aria-expanded="{{ $settingsOpen ? 'true' : 'false' }}">
                <span class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93l.76.318c.493.207.706.78.48 1.248l-.383.777a1.125 1.125 0 0 0 .21 1.248l.58.58c.39.389.39 1.022 0 1.41l-.58.58a1.125 1.125 0 0 0-.21 1.248l.384.777c.225.468.013 1.041-.48 1.248l-.76.318a1.125 1.125 0 0 0-.78.93l-.15.894c-.09.542-.56.94-1.109.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894a1.125 1.125 0 0 0-.781-.93l-.76-.318c-.494-.207-.707-.78-.482-1.248l.384-.777a1.125 1.125 0 0 0-.21-1.248l-.581-.58c-.389-.389-.389-1.022 0-1.41l.581-.58a1.125 1.125 0 0 0 .21-1.248l-.384-.777c-.225-.468-.012-1.041.482-1.248l.76-.318c.397-.166.71-.506.781-.93l.149-.894z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/></svg>
                    <span>{{ __('routes.dashboard_menu_configuration') }}</span>
                </span>
                <svg class="h-4 w-4 transition-transform {{ $settingsOpen ? 'rotate-180' : '' }}" data-collapse-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                </svg>
            </button>
            <ul id="agency-settings-menu" class="ml-3 space-y-1 border-l border-gray-200 pl-3 {{ $settingsOpen ? '' : 'hidden' }} dark:border-gray-700">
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

<ul class="space-y-2 font-medium">
    <li>
       <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
          <svg class="w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 21">
             <path d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z"/>
             <path d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z"/>
          </svg>
          <span class="ms-3">Dashboard</span>
       </a>
    </li>
    <li>
       <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
          <svg class="shrink-0 w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 18">
             <path d="M6.143 0H1.857A1.857 1.857 0 0 0 0 1.857v4.286C0 7.169.831 8 1.857 8h4.286A1.857 1.857 0 0 0 8 6.143V1.857A1.857 1.857 0 0 0 6.143 0Zm10 0h-4.286A1.857 1.857 0 0 0 10 1.857v4.286C10 7.169 10.831 8 11.857 8h4.286A1.857 1.857 0 0 0 18 6.143V1.857A1.857 1.857 0 0 0 16.143 0Zm-10 10H1.857A1.857 1.857 0 0 0 0 11.857v4.286C0 17.169.831 18 1.857 18h4.286A1.857 1.857 0 0 0 8 16.143v-4.286A1.857 1.857 0 0 0 6.143 10Zm10 0h-4.286A1.857 1.857 0 0 0 10 11.857v4.286c0 1.026.831 1.857 1.857 1.857h4.286A1.857 1.857 0 0 0 18 16.143v-4.286A1.857 1.857 0 0 0 16.143 10Z"/>
          </svg>
          <span class="flex-1 ms-3 whitespace-nowrap">Kanban</span>
          <span class="inline-flex items-center justify-center px-2 ms-3 text-sm font-medium text-gray-800 bg-gray-100 rounded-full dark:bg-gray-700 dark:text-gray-300">Pro</span>
       </a>
    </li>
    <li>
       <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
          <svg class="shrink-0 w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
             <path d="m17.418 3.623-.018-.008a6.713 6.713 0 0 0-2.4-.569V2h1a1 1 0 1 0 0-2h-2a1 1 0 0 0-1 1v2H9.89A6.977 6.977 0 0 1 12 8v5h-2V8A5 5 0 1 0 0 8v6a1 1 0 0 0 1 1h8v4a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-4h6a1 1 0 0 0 1-1V8a5 5 0 0 0-2.582-4.377ZM6 12H4a1 1 0 0 1 0-2h2a1 1 0 0 1 0 2Z"/>
          </svg>
          <span class="flex-1 ms-3 whitespace-nowrap">Inbox</span>
          <span class="inline-flex items-center justify-center w-3 h-3 p-3 ms-3 text-sm font-medium text-blue-800 bg-blue-100 rounded-full dark:bg-blue-900 dark:text-blue-300">3</span>
       </a>
    </li>
    <li>
       <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
          <svg class="shrink-0 w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 18">
             <path d="M14 2a3.963 3.963 0 0 0-1.4.267 6.439 6.439 0 0 1-1.331 6.638A4 4 0 1 0 14 2Zm1 9h-1.264A6.957 6.957 0 0 1 15 15v2a2.97 2.97 0 0 1-.184 1H19a1 1 0 0 0 1-1v-1a5.006 5.006 0 0 0-5-5ZM6.5 9a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9ZM8 10H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5Z"/>
          </svg>
          <span class="flex-1 ms-3 whitespace-nowrap">Users</span>
       </a>
    </li>
    <li>
       <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
          <svg class="shrink-0 w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
             <path d="M17 5.923A1 1 0 0 0 16 5h-3V4a4 4 0 1 0-8 0v1H2a1 1 0 0 0-1 .923L.086 17.846A2 2 0 0 0 2.08 20h13.84a2 2 0 0 0 1.994-2.153L17 5.923ZM7 9a1 1 0 0 1-2 0V7h2v2Zm0-5a2 2 0 1 1 4 0v1H7V4Zm6 5a1 1 0 1 1-2 0V7h2v2Z"/>
          </svg>
          <span class="flex-1 ms-3 whitespace-nowrap">Products</span>
       </a>
    </li>
    <li>
       <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
          <svg class="shrink-0 w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 16">
             <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 8h11m0 0L8 4m4 4-4 4m4-11h3a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-3"/>
          </svg>
          <span class="flex-1 ms-3 whitespace-nowrap">Sign In</span>
       </a>
    </li>
    <li>
       <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
          <svg class="shrink-0 w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
             <path d="M5 5V.13a2.96 2.96 0 0 0-1.293.749L.879 3.707A2.96 2.96 0 0 0 .13 5H5Z"/>
             <path d="M6.737 11.061a2.961 2.961 0 0 1 .81-1.515l6.117-6.116A4.839 4.839 0 0 1 16 2.141V2a1.97 1.97 0 0 0-1.933-2H7v5a2 2 0 0 1-2 2H0v11a1.969 1.969 0 0 0 1.933 2h12.134A1.97 1.97 0 0 0 16 18v-3.093l-1.546 1.546c-.413.413-.94.695-1.513.81l-3.4.679a2.947 2.947 0 0 1-1.85-.227 2.96 2.96 0 0 1-1.635-3.257l.681-3.397Z"/>
             <path d="M8.961 16a.93.93 0 0 0 .189-.019l3.4-.679a.961.961 0 0 0 .49-.263l6.118-6.117a2.884 2.884 0 0 0-4.079-4.078l-6.117 6.117a.96.96 0 0 0-.263.491l-.679 3.4A.961.961 0 0 0 8.961 16Zm7.477-9.8a.958.958 0 0 1 .68-.281.961.961 0 0 1 .682 1.644l-.315.315-1.36-1.36.313-.318Zm-5.911 5.911 4.236-4.236 1.359 1.359-4.236 4.237-1.7.339.341-1.699Z"/>
          </svg>
          <span class="flex-1 ms-3 whitespace-nowrap">Sign Up</span>
       </a>
    </li>
 </ul>
