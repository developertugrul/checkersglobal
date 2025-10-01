<?php

namespace App\Http\Middleware\Auth;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProviderApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && $user->user_type === 'provider') {
            $provider = $user->taxiProvider ?? $user->taxiProvider()->first();
            if ($provider && !($provider->is_approved)) {
                if (! $request->routeIs('taxi_provider.waiting') && ! $request->routeIs('taxi_provider.settings.company*')) {
                    return redirect()->route('taxi_provider.waiting')
                        ->with('error', __('agencies.status.pending'));
                }
            }
        }
        return $next($request);
    }
}


