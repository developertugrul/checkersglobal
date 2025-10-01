<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password as PasswordRule;

class RegisteredUserController
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:' . User::class, 'regex:/^[a-zA-Z0-9_]+$/'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', PasswordRule::defaults()],
            'user_type' => ['required', 'in:agency,provider,customer'],
            'referrer_code' => ['nullable','string','max:50'],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        // If registering as agency, store referrer relationship later when company created,
        // but keep the code in session to associate on company save
        if (($validated['user_type'] ?? null) === 'agency' && $request->filled('referrer_code')) {
            $request->session()->put('agency_referrer_code', trim((string)$request->string('referrer_code')));
        }

        event(new Registered($user));

        Auth::login($user);

        $user = $request->user();
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'user_id' => $user->id,
                'message' => __('auth.verify_email_message'),
            ]);
        }
        if ($user->user_type === 'agency') {
            return redirect()->intended(route('agency.settings.company'));
        } elseif ($user->user_type === 'provider') {
            return redirect()->intended(route('taxi_provider.dashboard'));
        } elseif ($user->user_type === 'customer') {
            return redirect()->intended(route('customer.dashboard'));
        } elseif ($user->user_type === 'employee') {
            return redirect()->intended(route('employee.dashboard'));
        }

        Auth::logout();
        User::whereKey($user->id)->delete();

        return back()->withErrors(['user_type' => __('auth.user_type_invalid')])->withInput();
    }
}
