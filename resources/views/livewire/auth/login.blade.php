<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layout.frontend.landing-layout')] class extends Component {
    #[Validate('required|string')]
    public string $identifier = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        // Determine if login is email or username
        $field = filter_var($this->identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (! Auth::attempt([$field => $this->identifier, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'identifier' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        if (auth()->user()->user_type === 'admin') {
            $this->redirectIntended(default: route('admin.dashboard', absolute: false), navigate: true);
        } elseif (auth()->user()->user_type === 'agency') {
            $this->redirectIntended(default: route('agency.dashboard', absolute: false), navigate: true);
        } elseif (auth()->user()->user_type === 'provider') {
            $this->redirectIntended(default: route('taxi_provider.dashboard', absolute: false), navigate: true);
        } elseif (auth()->user()->user_type === 'customer') {
            $this->redirectIntended(default: route('customer.dashboard', absolute: false), navigate: true);
        } elseif (auth()->user()->user_type === 'employee') {
            $this->redirectIntended(default: route('employee.dashboard', absolute: false), navigate: true);
        } elseif (auth()->user()->user_type === 'super_admin') {
            $this->redirectIntended(default: route('admin.dashboard', absolute: false), navigate: true);
        } else {
            Auth::logout();
            throw ValidationException::withMessages([
                'identifier' => __('auth.failed'),
            ]);
        }
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'identifier' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->identifier).'|'.request()->ip());
    }
}; ?>

<div class="container my-24 mx-auto grid items-center justify-center gap-6">
    <div class="flex flex-col gap-6 rounded-xl bg-white p-8 shadow-md">
        <div class="flex w-full flex-col text-center">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('auth.login_title') }}</h1>
            <p class="text-gray-600 dark:text-gray-400">{{ __('auth.login_description') }}</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form wire:submit.prevent="login" class="flex flex-col gap-6">
            <!-- Email or Username -->
            <div>
                <label for="identifier" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    {{ __('auth.email_or_username') }}
                </label>
                <input
                    type="text"
                    id="identifier"
                    wire:model="identifier"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="{{ __('auth.email_or_username_placeholder') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                />
                @error('identifier') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Password -->
            <div class="relative">
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    {{ __('auth.password') }}
                </label>
                <input
                    type="password"
                    id="password"
                    wire:model="password"
                    required
                    autocomplete="current-password"
                    placeholder="{{ __('auth.password') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                />
                @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="absolute right-0 top-0 text-sm text-blue-600 hover:text-blue-500">
                        {{ __('auth.forgot_password') }}
                    </a>
                @endif
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <input
                    type="checkbox"
                    id="remember"
                    wire:model="remember"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                />
                <label for="remember" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                    {{ __('auth.remember_me') }}
                </label>
            </div>

            <div class="flex items-center justify-end">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    {{ __('auth.log_in') }}
                </button>
            </div>
        </form>

        @if (Route::has('register'))
            <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
                <span>{{ __('auth.dont_have_account') }}</span>
                <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-500">{{ __('auth.sign_up') }}</a>
            </div>
        @endif
    </div>
</div>
