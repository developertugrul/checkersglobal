<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php($settings = \App\Helpers\Settings::get())
    <title>{{ $title ?? ($settings->getTranslation('default_meta_title', app()->getLocale()) ?: config('app.name')) }}</title>
    @if($settings->default_meta_image)
        <meta property="og:image" content="{{ asset($settings->default_meta_image) }}" />
    @endif
    @if($settings->getTranslation('default_meta_description', app()->getLocale()))
        <meta name="description" content="{{ $settings->getTranslation('default_meta_description', app()->getLocale()) }}" />
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>[x-cloak]{display:none !important;}</style>
    <style>
        /* Ensure Google Places dropdown appears above modal/overlays */
        .pac-container { z-index: 2147483647 !important; }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Hide browser validation messages */
        input:invalid,
        input:required:invalid {
            box-shadow: none !important;
        }

        /* Hide validation messages */
        input:invalid::placeholder,
        input:required:invalid::placeholder {
            color: #9CA3AF !important;
        }

        /* Remove browser validation styling */
        input:invalid {
            border-color: inherit !important;
        }

        /* Hide validation tooltips */
        input:invalid::-webkit-validation-bubble-message {
            display: none !important;
        }

        /* Disable browser validation completely */
        form[novalidate] input {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }
    </style>
    @livewireStyles
    @laravelPWA
</head>
<body>
<x-layout.frontend.landing-navbar />

@if(session('success'))
    <div class="fixed top-4 right-4 z-50 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded shadow-lg">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            {{ session('success') }}
        </div>
    </div>
@endif
<main class="min-h-screen ">
    {{ $slot }}
</main>
<x-layout.frontend.landing-footer />
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>

<!-- Translations for JavaScript -->
<script>
    window.translations = {
        frontend: {
            add_to_cart: '{{ __("frontend.add_to_cart") }}',
            no_items_in_cart: '{{ __("frontend.no_items_in_cart") }}',
            continue: '{{ __("frontend.continue") }}',
            back: '{{ __("frontend.back") }}',
            loading_vehicles: '{{ __("frontend.loading_vehicles") }}',
            loading_categories: '{{ __("frontend.loading_categories") }}',
            no_categories_available: '{{ __("frontend.no_categories_available") }}',
            no_vehicles_in_category: '{{ __("frontend.no_vehicles_in_category") }}',
            price_not_available: '{{ __("frontend.price_not_available") }}',
            round_trip: '{{ __("frontend.round_trip") }}',
            try_again: '{{ __("frontend.try_again") }}',
            loading: '{{ __("frontend.loading") }}'
        }
    };
</script>

<script>
    window.appCurrency = {
        code: '{{ \App\Helpers\CurrencyHelper::getCurrentCurrency() }}',
        symbol: '{{ \App\Helpers\CurrencyHelper::getCurrencySymbol() }}'
    };
    window.isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};
</script>

<!-- Reservation Form JavaScript Files -->
<script src="{{ asset('js/reservation/user-type-selection.js') }}"></script>
<script src="{{ asset('js/reservation/product-management.js') }}"></script>
<script src="{{ asset('js/reservation/card-formatting.js') }}"></script>
<script src="{{ asset('js/reservation/price-management.js') }}"></script>
<script src="{{ asset('js/reservation/reservation-form.js') }}"></script>
<script src="{{ asset('js/reservation/places-autocomplete.js') }}"></script>

<script>
    // Auto-hide success messages after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        // Force navigation on locale/currency links even if UI libs intercept clicks
        document.addEventListener('click', function (e) {
            const anchor = e.target.closest && e.target.closest('a.js-currency-switch, a.js-locale-switch');
            if (anchor && anchor.href) {
                e.preventDefault();
                try { window.location.assign(anchor.href); } catch (_) { window.location.href = anchor.href; }
            }
        }, true);

        const successMessage = document.querySelector('.bg-green-100');
        if (successMessage) {
            setTimeout(function() {
                successMessage.style.transition = 'opacity 0.5s ease-out';
                successMessage.style.opacity = '0';
                setTimeout(function() {
                    successMessage.remove();
                }, 500);
            }, 5000);
        }
    });
</script>

@livewireScripts

</body>
</html>
