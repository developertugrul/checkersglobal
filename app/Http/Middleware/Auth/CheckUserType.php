<?php

namespace App\Http\Middleware\Auth;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserType
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next, string $type): Response
    {
        if ($request->user()->user_type === 'super_admin') {
            return $next($request);
        }

        if ($request->user()->user_type === $type) {
            return $next($request);
        }

        return redirect()->route('home')->with('error', __('errors.dont_have_permission'));
    }
}
