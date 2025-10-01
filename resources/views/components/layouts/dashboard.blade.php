<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ ($title ?? null) ? ((is_array($title) ? implode(' - ', $title) : (string) $title) . ' - ' . config('app.name')) : config('app.name') }}</title>

    <script>
        // Apply dark mode class ASAP to avoid FOUC based on Flowbite recommendation
        try {
            if (localStorage.getItem('color-theme') === 'dark' ||
                (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        } catch (e) {}
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
          integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />

    @stack('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @laravelPWA
</head>

<body class="font-sans antialiased bg-gray-50 text-gray-900 dark:bg-gray-900 dark:text-gray-100">
    <div class="min-h-screen flex">
        <aside id="layout-sidebar"
               class="fixed inset-y-0 left-0 z-40 w-72 transform bg-white border-r border-gray-200 transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-0 dark:bg-gray-900 dark:border-gray-800"
               aria-label="Sidebar">
            <div class="flex h-16 items-center border-b border-gray-200 px-6 dark:border-gray-700">
                @php
                    $user = Auth::user();
                    $homeRoute = 'admin.dashboard';
                    if ($user?->user_type === 'agency') {
                        $homeRoute = 'agency.dashboard';
                    } elseif ($user?->user_type === 'taxi_provider' || $user?->user_type === 'provider') {
                        $homeRoute = 'taxi_provider.dashboard';
                    } elseif ($user?->user_type === 'customer') {
                        $homeRoute = 'customer.dashboard';
                    } elseif ($user?->user_type === 'employee') {
                        $homeRoute = 'employee.dashboard';
                    }
                @endphp
                <a href="{{ route($homeRoute) }}" class="flex items-center gap-2">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white font-semibold">{{ strtoupper(Str::substr(config('app.name'), 0, 2)) }}</span>
                    <div class="flex flex-col">
                        <span class="text-base font-semibold text-gray-900 dark:text-white">{{ config('app.name') }}</span>
                        @if($title ?? false)
                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ is_array($title) ? implode(' - ', $title) : (string) $title }}</span>
                        @endif
                    </div>
                </a>
            </div>
            <div class="h-[calc(100vh-4rem)] overflow-y-auto px-4 py-6">
                @if(Auth::user()?->user_type === 'agency')
                    <x-agency.sidebar :title="$title ?? null" />
                @else
                    <x-admin.sidebar :title="$title ?? null" />
                @endif
            </div>
        </aside>

        <div class="min-h-screen w-full">
            <header class="flex h-16 w-full items-center justify-between border-b border-gray-200 bg-white px-4 shadow-sm dark:border-gray-800 dark:bg-gray-900 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button"
                            class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white p-2 text-gray-600 shadow-sm hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 lg:hidden dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
                            data-drawer-target="layout-sidebar" data-drawer-toggle="layout-sidebar" aria-controls="layout-sidebar">
                        <span class="sr-only">{{ __('dashboard.header.toggle_navigation') }}</span>
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 5.25h16.5m-16.5 6.75h16.5m-16.5 6.75h16.5" />
                        </svg>
                    </button>
                    <div class="hidden lg:block">
                        <h1 class="text-lg font-semibold text-gray-900 dark:text-white">{{ ($title ?? null) ? (is_array($title) ? implode(' - ', $title) : (string) $title) : __('dashboard.header.default_title') }}</h1>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('dashboard.header.subtitle') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="hidden sm:flex items-center rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-500 shadow-sm dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                        <svg class="mr-2 h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0a7.5 7.5 0 10-10.607-10.607 7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <span>{{ now()->translatedFormat('d F Y, H:i') }}</span>
                    </div>
                    @php($currentCurrency = request()->cookie('currency') ?? 'EUR')
                    @php($currentLocale = app()->getLocale())

                    <div class="relative hidden sm:block">
                        <button id="dashboard-language-button" data-dropdown-toggle="dashboard-language-menu"
                                class="inline-flex items-center rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                            <span class="mr-1 text-xs font-bold uppercase">{{ strtoupper($currentLocale) }}</span>
                            <span>{{ __('routes.language') }}</span>
                            <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div id="dashboard-language-menu" class="z-50 hidden w-44 rounded-lg border border-gray-100 bg-white p-1 text-sm shadow-lg dark:border-gray-700 dark:bg-gray-900">
                            <a href="{{ route('locale.switch', 'tr') }}" class="block rounded px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 {{ $currentLocale==='tr' ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-200' : 'text-gray-700 dark:text-gray-200' }}">Türkçe</a>
                            <a href="{{ route('locale.switch', 'en') }}" class="block rounded px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 {{ $currentLocale==='en' ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-200' : 'text-gray-700 dark:text-gray-200' }}">English</a>
                            <a href="{{ route('locale.switch', 'ru') }}" class="block rounded px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 {{ $currentLocale==='ru' ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-200' : 'text-gray-700 dark:text-gray-200' }}">Русский</a>
                        </div>
                    </div>

                    <div class="relative hidden sm:block">
                        <button id="dashboard-currency-button" data-dropdown-toggle="dashboard-currency-menu"
                                class="inline-flex items-center rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                            <span class="mr-1 text-xs font-bold uppercase">{{ $currentCurrency }}</span>
                            <span>{{ __('frontend.currency') }}</span>
                            <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div id="dashboard-currency-menu" class="z-50 hidden w-44 rounded-lg border border-gray-100 bg-white p-1 text-sm shadow-lg dark:border-gray-700 dark:bg-gray-900">
                            <a href="{{ route('currency.switch', 'EUR') }}" class="block rounded px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 {{ $currentCurrency==='EUR' ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-200' : 'text-gray-700 dark:text-gray-200' }}">EUR</a>
                            <a href="{{ route('currency.switch', 'USD') }}" class="block rounded px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 {{ $currentCurrency==='USD' ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-200' : 'text-gray-700 dark:text-gray-200' }}">USD</a>
                            <a href="{{ route('currency.switch', 'TRY') }}" class="block rounded px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 {{ $currentCurrency==='TRY' ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-200' : 'text-gray-700 dark:text-gray-200' }}">TRY</a>
                            <a href="{{ route('currency.switch', 'RUB') }}" class="block rounded px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 {{ $currentCurrency==='RUB' ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-200' : 'text-gray-700 dark:text-gray-200' }}">RUB</a>
                        </div>
                    </div>

                    <button id="theme-toggle"
                            class="hidden sm:inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white p-2 text-gray-600 shadow-sm hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                        <svg id="theme-toggle-dark-icon" class="hidden h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707 8.001 8.001 0 1017.293 13.293z"/></svg>
                        <svg id="theme-toggle-light-icon" class="hidden h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4.22 1.03a1 1 0 011.415 1.414l-.707.707a1 1 0 11-1.414-1.414l.706-.707zM18 9a1 1 0 100 2h-1a1 1 0 100-2h1zM4 10a1 1 0 100-2H3a1 1 0 100 2h1zm1.072 6.364a1 1 0 001.414 0l.707-.707a1 1 0 10-1.414-1.414l-.707.707a1 1 0 000 1.414zM10 16a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zm7-4a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                    <div class="relative">
                        <button type="button"
                                class="flex items-center gap-3 rounded-full border border-gray-200 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                                data-dropdown-toggle="user-menu">
                            <span class="hidden text-right sm:block">
                                <span class="block text-sm font-semibold">{{ Auth::user()?->name }}</span>
                                <span class="block text-xs text-gray-500">{{ Auth::user()?->email }}</span>
                            </span>
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-600 text-sm font-semibold text-white">
                                {{ strtoupper(Str::of(Auth::user()?->name ?? 'AD')->substr(0, 2)) }}
                            </span>
                        </button>
                        <div id="user-menu" class="z-40 hidden w-56 divide-y divide-gray-100 rounded-xl border border-gray-200 bg-white shadow-lg dark:divide-gray-700 dark:border-gray-700 dark:bg-gray-900">
                            <div class="px-4 py-3">
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ Auth::user()?->name }}</p>
                                <p class="mt-1 truncate text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()?->email }}</p>
                            </div>
                            <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="user-menu">
                                <li>
                                    <a href="{{ route('settings.profile') }}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-800">{{ __('dashboard.user_menu.profile') }}</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.settings.general') }}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-800">{{ __('dashboard.user_menu.settings') }}</a>
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="block">
                                        @csrf
                                        <button type="submit" class="w-full px-4 py-2 text-left hover:bg-gray-100 dark:hover:bg-gray-800">{{ __('dashboard.user_menu.sign_out') }}</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>

            <main class="w-full p-2">
                @php($user = Auth::user())
                @if($user?->user_type === 'agency')
                    @php($agency = $user->agency ?? $user->agencies()->first())
                    @if(!$agency)
                        <div class="mb-4 flex items-start gap-3 rounded-lg border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800 dark:border-blue-700 dark:bg-blue-900/40 dark:text-blue-200" role="alert">
                            <svg class="h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008zM21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <div class="flex-1">
                                <p class="font-semibold">{{ __('agencies.settings.company') }}</p>
                                <p class="mt-1">{{ __('agencies.messages.complete_company_profile') }}</p>
                            </div>
                            <a href="{{ route('agency.settings.company') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-3 py-1.5 text-white hover:bg-blue-700">{{ __('agencies.settings.company') }}</a>
                        </div>
                    @elseif(!$agency->is_approved)
                        <div class="mb-4 flex items-start gap-3 rounded-lg border border-yellow-200 bg-yellow-50 p-4 text-sm text-yellow-800 dark:border-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-100" role="alert">
                            <svg class="h-5 w-5 text-yellow-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008zM21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <div class="flex-1">
                                <p class="font-semibold">{{ __('agencies.status.pending') }}</p>
                                <p class="mt-1">{{ __('agencies.messages.complete_company_profile') }}</p>
                            </div>
                            <a href="{{ route('agency.waiting') }}" class="inline-flex items-center rounded-lg border border-yellow-300 px-3 py-1.5 hover:bg-yellow-100 dark:border-yellow-700 dark:hover:bg-yellow-900/50">{{ __('reservation.labels.details') }}</a>
                        </div>
                    @endif
                @endif
                @if (session('success'))
                    <div class="mb-4 flex items-start gap-3 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800 dark:border-green-700 dark:bg-green-900/40 dark:text-green-200" role="alert">
                        <svg class="h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-700 dark:bg-red-900/40 dark:text-red-200" role="alert">
                        <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008zM21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-lg border border-yellow-200 bg-yellow-50 p-4 text-sm text-yellow-800 dark:border-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-100" role="alert">
                        <div class="flex items-start gap-3">
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 9v2.25m0 1.5h.008v.008H11.25v-.008zM2.25 12c0 5.385 4.365 9.75 9.75 9.75s9.75-4.365 9.75-9.75S17.385 2.25 12 2.25 2.25 6.615 2.25 12z" />
                            </svg>
                            <div>
                                <p class="font-semibold">{{ __('dashboard.alerts.validation_errors') }}</p>
                                <ul class="mt-2 list-disc space-y-1 pl-5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <div>
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js" defer></script>
    @push('scripts')
        <script>
            // Flowbite dark mode toggle script
            (function() {
                var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
                var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

                // Change icons based on stored preference
                if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    themeToggleLightIcon && themeToggleLightIcon.classList.remove('hidden');
                } else {
                    themeToggleDarkIcon && themeToggleDarkIcon.classList.remove('hidden');
                }

                var themeToggleBtn = document.getElementById('theme-toggle');
                if (!themeToggleBtn) return;

                themeToggleBtn.addEventListener('click', function() {
                    // toggle icons
                    themeToggleDarkIcon && themeToggleDarkIcon.classList.toggle('hidden');
                    themeToggleLightIcon && themeToggleLightIcon.classList.toggle('hidden');

                    // if set via local storage previously
                    if (localStorage.getItem('color-theme')) {
                        if (localStorage.getItem('color-theme') === 'light') {
                            document.documentElement.classList.add('dark');
                            localStorage.setItem('color-theme', 'dark');
                        } else {
                            document.documentElement.classList.remove('dark');
                            localStorage.setItem('color-theme', 'light');
                        }
                    } else {
                        // if NOT set via local storage previously
                        if (document.documentElement.classList.contains('dark')) {
                            document.documentElement.classList.remove('dark');
                            localStorage.setItem('color-theme', 'light');
                        } else {
                            document.documentElement.classList.add('dark');
                            localStorage.setItem('color-theme', 'dark');
                        }
                    }
                });
            })();
        </script>
    @endpush
    @stack('scripts')
</body>

</html>
