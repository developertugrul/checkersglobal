<?php

namespace App\Http\Middleware\Auth;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAgencySetup
{
    /**
     * Ensure agency user has an associated agency record before accessing certain pages.
     * Redirect to company settings if missing.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && $user->user_type === 'agency') {
            $agency = $user->agency ?? $user->agencies()->first();
            if (!$agency && ! $request->routeIs('agency.settings.company*')) {
                return redirect()->route('agency.settings.company')
                    ->with('error', __('agencies.messages.complete_company_profile'));
            }
        }
        return $next($request);
    }
}


