<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'identifier' => ['required','string'],
            'password' => ['required','string'],
        ]);

        $this->ensureIsNotRateLimited($request);

        $field = filter_var($validated['identifier'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (! Auth::attempt([$field => $validated['identifier'], 'password' => $validated['password']], $request->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey($request));

            throw ValidationException::withMessages([
                'identifier' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey($request));
        Session::regenerate();

        $user = $request->user();
        if ($user->user_type === 'admin' || $user->user_type === 'super_admin') {
            return redirect()->intended(route('admin.dashboard'));
        } elseif ($user->user_type === 'agency') {
            return redirect()->intended(route('agency.dashboard'));
        } elseif ($user->user_type === 'provider') {
            return redirect()->intended(route('taxi_provider.dashboard'));
        } elseif ($user->user_type === 'customer') {
            return redirect()->intended(route('customer.dashboard'));
        } elseif ($user->user_type === 'employee') {
            return redirect()->intended(route('employee.dashboard'));
        }

        Auth::logout();
        throw ValidationException::withMessages([
            'identifier' => __('auth.failed'),
        ]);
    }

    protected function ensureIsNotRateLimited(Request $request): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            return;
        }

        event(new Lockout($request));

        $seconds = RateLimiter::availableIn($this->throttleKey($request));

        throw ValidationException::withMessages([
            'identifier' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(Str::lower((string) $request->input('identifier')).'|'.$request->ip());
    }
}

