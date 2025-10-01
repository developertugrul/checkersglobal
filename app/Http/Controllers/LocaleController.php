<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;

class LocaleController extends Controller
{
    /**
     * Switch the application locale
     */
    public function switchLocale(Request $request, string $locale)
    {
        $supportedLocales = ['en', 'tr', 'ru'];

        if (!in_array($locale, $supportedLocales)) {
            $locale = config('app.fallback_locale', 'en');
        }

        // Set the locale for this request
        App::setLocale($locale);

        // Store in cookie for 1 year
        Cookie::queue('locale', $locale, 525600);

        return redirect()->back()->with('success', __('Language changed to :language', ['language' => __('frontend.' . $locale)]));
    }

    /**
     * Switch the application currency
     */
    public function switchCurrency(Request $request, string $currency)
    {
        $supportedCurrencies = ['USD', 'EUR', 'TRY', 'RUB'];

        if (!in_array($currency, $supportedCurrencies)) {
            $currency = config('app.currency', 'EUR');
        }

        // Store in cookie for 1 year
        Cookie::queue('currency', $currency, 525600);

        return redirect()->back()->with('success', __('Currency changed to :currency', ['currency' => $currency]));
    }
}
