<nav class="bg-white border-gray-200 shadow-md px-1 md:px-0">
    <div class="container flex flex-wrap items-center justify-between mx-auto py-4">
		<a href="{{ route('home') }}" class="flex items-center space-x-1 md:space-x-3 rtl:space-x-reverse">
			<img src="{{ \App\Helpers\Settings::get()->logo_path ? asset(\App\Helpers\Settings::get()->logo_path) : asset('images/checkers-logo.webp') }}" class="h-8" alt="{{ config('app.name') }}" />
			<span class="self-center text-md md:text-2xl font-semibold whitespace-nowrap ">{{ \App\Helpers\Settings::get()->site_name ?? 'CHECKERS' }}</span>
		</a>
        <div class="flex md:order-2 space-x-1  md:space-x-0 rtl:space-x-reverse">
            <a href="{{ route('login') }}"
                    class="text-white bg-colored-main rounded-full text-xs focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium px-2 py-0.5 md:px-4 md:py-2 text-center inline-flex items-center justify-center">
                <span class="text-colored-main bg-white p-0.5 mr-1 rounded-full text-xs "><i class="fa-solid fa-user-tie"></i></span>
                <span class="hidden md:inline-flex">{{ __('routes.login') }}</span>
            </a>
            <a href="{{ route('support') }}" class="text-colored-main border border-colored-main ml-1 md:ml-2 bg-white rounded-full font-medium text-xs px-2 py-0.5 md:px-4 md:py-2 text-center inline-flex items-center justify-center">
                <span class="text-colored-main bg-white p-0.5 mr-1 rounded-full text-xs"><i class="fa-regular fa-comments"></i></span>
            <span class="hidden md:inline-block">{{ __('routes.support') }}</span></a>
            <button data-collapse-toggle="navbar-cta" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 " aria-controls="navbar-cta" aria-expanded="false">
                <span class="sr-only">{{ __('frontend.open_main_menu') }}</span>
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
                </svg>
            </button>
        </div>
        <div class="items-center justify-between hidden w-full md:flex md:w-auto md:order-1" id="navbar-cta">
            <ul class="flex flex-col font-medium p-4 md:p-0 mt-4 border border-gray-100 rounded-lg bg-gray-50 md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-white ">
                <li>
                    <a href="{{ route('page.show','for-agencies-and-businesses') }}" class="block py-2 px-3 md:p-0 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700">{{ __('routes.for_agencies_and_businesses') }}</a>
                </li>
                <li>
                    <a href="{{ route('page.show','for-drivers') }}" class="block py-2 px-3 md:p-0 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 ">{{ __('routes.for_drivers') }}</a>
                </li>
                <li>
                    <button id="dropdownNavbarLink" data-dropdown-toggle="dropdownNavbar" class="flex items-center justify-between w-full py-2 px-3 text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 md:w-auto">
                        <span class="mr-1 text-md font-bold uppercase text-colored-main ">{{ \App\Helpers\CurrencyHelper::getCurrencySymbol() }}</span>
                        {{ __('routes.currency') }}
                        <svg class="w-2.5 h-2.5 ms-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <!-- Dropdown menu -->
                    <div id="dropdownNavbar" class="z-10 hidden font-normal bg-white divide-y divide-gray-100 rounded-lg shadow-sm w-44 ">
                        <ul class="py-2 text-sm text-gray-700 " aria-labelledby="dropdownLargeButton">
                            <li>
                                <a href="{{ route('currency.switch', 'EUR') }}" class="block px-4 py-2 hover:bg-gray-100 js-currency-switch {{ \App\Helpers\CurrencyHelper::getCurrentCurrency() === 'EUR' ? 'bg-blue-50 text-blue-700' : '' }}">
                                    {{ __('frontend.eur') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('currency.switch', 'USD') }}" class="block px-4 py-2 hover:bg-gray-100 js-currency-switch {{ \App\Helpers\CurrencyHelper::getCurrentCurrency() === 'USD' ? 'bg-blue-50 text-blue-700' : '' }}">
                                    {{ __('frontend.usd') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('currency.switch', 'TRY') }}" class="block px-4 py-2 hover:bg-gray-100 js-currency-switch {{ \App\Helpers\CurrencyHelper::getCurrentCurrency() === 'TRY' ? 'bg-blue-50 text-blue-700' : '' }}">
                                    {{ __('frontend.try') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('currency.switch', 'RUB') }}" class="block px-4 py-2 hover:bg-gray-100 js-currency-switch {{ \App\Helpers\CurrencyHelper::getCurrentCurrency() === 'RUB' ? 'bg-blue-50 text-blue-700' : '' }}">
                                    {{ __('frontend.rub') }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li>
                    <button id="dropdownNavbarLink1" data-dropdown-toggle="dropdownNavbar1" class="flex items-center justify-between w-full py-2 px-3 text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 md:w-auto ">
                        <span class="mr-1 text-sm font-bold uppercase text-colored-main ">{{ strtoupper(app()->getLocale()) }}</span>
                        {{ __('routes.language') }}
                        <svg class="w-2.5 h-2.5 ms-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <!-- Dropdown menu -->
                    <div id="dropdownNavbar1" class="z-10 hidden font-normal bg-white divide-y divide-gray-100 rounded-lg shadow-sm w-44 ">
                        <ul class="py-2 text-sm text-gray-700 " aria-labelledby="dropdownLargeButton">
                            <li>
                                <a href="{{ route('locale.switch', 'tr') }}" class="block px-4 py-2 hover:bg-gray-100 js-locale-switch {{ app()->getLocale() === 'tr' ? 'bg-blue-50 text-blue-700' : '' }}">
                                    {{ __('frontend.tr') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('locale.switch', 'en') }}" class="block px-4 py-2 hover:bg-gray-100 js-locale-switch {{ app()->getLocale() === 'en' ? 'bg-blue-50 text-blue-700' : '' }}">
                                    {{ __('frontend.en') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('locale.switch', 'ru') }}" class="block px-4 py-2 hover:bg-gray-100 js-locale-switch {{ app()->getLocale() === 'ru' ? 'bg-blue-50 text-blue-700' : '' }}">
                                    {{ __('frontend.ru') }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>
