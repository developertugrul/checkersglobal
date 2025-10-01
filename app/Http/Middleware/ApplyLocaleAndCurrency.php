<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;

class ApplyLocaleAndCurrency
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Locale
        $supportedLocales = ['en', 'tr', 'ru'];
        $locale = $request->cookie('locale');
        if (! $locale || ! in_array($locale, $supportedLocales, true)) {
            $locale = config('app.locale', 'en');
            // Persist default so refresh keeps it
            Cookie::queue('locale', $locale, 525600);
        }
        App::setLocale($locale);

        // Currency
        $supportedCurrencies = ['USD', 'EUR', 'TRY', 'RUB'];
        $currency = $request->cookie('currency');
        if (! $currency || ! in_array($currency, $supportedCurrencies, true)) {
            $currency = config('app.currency', 'EUR');
            Cookie::queue('currency', $currency, 525600);
        }

        // Make currency available via config for parts not using helper
        config(['app.currency' => $currency]);

        return $next($request);
    }
}

