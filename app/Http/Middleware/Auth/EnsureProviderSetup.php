<?php

namespace App\Http\Middleware\Auth;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProviderSetup
{
    /**
     * Ensure taxi provider user has a provider record; else redirect to company settings.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && $user->user_type === 'provider') {
            $provider = $user->taxiProvider ?? $user->taxiProvider()->first();
            if (!$provider && ! $request->routeIs('taxi_provider.settings.company*')) {
                return redirect()->route('taxi_provider.settings.company')
                    ->with('error', __('agencies.messages.complete_company_profile'));
            }
        }
        return $next($request);
    }
}


