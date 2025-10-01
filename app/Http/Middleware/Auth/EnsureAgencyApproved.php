<?php

namespace App\Http\Middleware\Auth;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAgencyApproved
{
    /**
     * Block agency users from accessing the panel unless their company is approved.
     * Allow access to waiting page and company settings for updates.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && $user->user_type === 'agency') {
            $agency = $user->agency ?? $user->agencies()->first();
            // If no agency, setup middleware will redirect. If exists but not approved → send to waiting.
            if ($agency && !($agency->is_approved)) {
                // Allow only waiting and company settings routes
                if (! $request->routeIs('agency.waiting') && ! $request->routeIs('agency.settings.company*')) {
                    return redirect()->route('agency.waiting')
                        ->with('error', __('agencies.messages.complete_company_profile'));
                }
            }
        }
        return $next($request);
    }
}


