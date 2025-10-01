<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class EmailVerificationNotificationController
{
    public function show()
    {
        return view('auth.verify-email');
    }

    public function store(): RedirectResponse
    {
        if (Auth::user()?->hasVerifiedEmail()) {
            return redirect()->intended(route('home'));
        }

        Auth::user()?->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }
}
