<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layout.frontend.landing-layout')]
class extends Component {
    public string $name = '';
    public string $username = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $user_type = 'customer';
    public ?string $usernameError = null;
    public ?string $emailError = null;

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:' . User::class, 'regex:/^[a-zA-Z0-9_]+$/'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            'user_type' => ['required', 'in:agency,provider,customer'],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered(($user = User::create($validated))));

        Auth::login($user);


        if (auth()->user()->user_type === 'agency') {
            $this->redirectIntended(default: route('agency.dashboard', absolute: false), navigate: true);
        } elseif (auth()->user()->user_type === 'provider') {
            $this->redirectIntended(default: route('taxi_provider.dashboard', absolute: false), navigate: true);
        } elseif (auth()->user()->user_type === 'customer') {
            $this->redirectIntended(default: route('customer.dashboard', absolute: false), navigate: true);
        } elseif (auth()->user()->user_type === 'employee') {
            $this->redirectIntended(default: route('employee.dashboard', absolute: false), navigate: true);
        } else {
            Auth::logout();
            // remove user from database
            User::where('id', $user->id)->delete();
            $this->addError('user_type', __('auth.user_type_invalid'));
        }
    }

    /**
     * Check if username is available
     */
    public function checkUsername(): void
    {
        if (empty($this->username)) {
            $this->usernameError = null;
            return;
        }

        if (!preg_match('/^[a-zA-Z0-9_]+$/', $this->username)) {
            $this->usernameError = __('auth.username_invalid_format');
            return;
        }

        $exists = User::where('username', $this->username)->exists();

        if ($exists) {
            $this->usernameError = __('auth.username_taken');
        } else {
            $this->usernameError = null;
        }
    }

    /**
     * Check if email is available
     */
    public function checkEmail(): void
    {
        if (empty($this->email)) {
            $this->emailError = null;
            return;
        }

        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->emailError = __('auth.email_invalid_format');
            return;
        }

        $exists = User::where('email', $this->email)->exists();

        if ($exists) {
            $this->emailError = __('auth.email_taken');
        } else {
            $this->emailError = null;
        }
    }
}; ?>

<div class="container my-24 mx-auto grid items-center justify-center gap-6">
    <div class="flex flex-col gap-6 rounded-xl bg-white p-8 shadow-md">
        <h1 class="text-center text-xl md:text-2xl lg:text-3xl font-bold">
            {{__('auth.register_title')}}
        </h1>
        <p class="text-center text-sm text-zinc-600">
            {{ __('auth.register_description') }}
        </p>

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')"/>

        <form wire:submit.prevent="register" x-on:submit.prevent method="POST" class="flex flex-col gap-6">
            @csrf
            <!-- Name -->
            <input
                wire:model="name"
                type="text"
                required
                autofocus
                autocomplete="name"
                placeholder="{{ __('auth.full_name') }}"
            />

            <!-- Username -->
            <input
                wire:model="username"
                :label="__('auth.username')"
                type="text"
                required
                autocomplete="username"
                placeholder="{{ __('auth.username') }}"
            />
            @if($username && !$usernameError)
                <div class="text-sm text-green-600">{{ __('auth.username_available') }}</div>
            @endif
            @if($usernameError)
                <div class="text-sm text-red-600">{{ $usernameError }}</div>
            @endif

            <!-- Email Address -->
            <input
                wire:model="email"
                :label="__('auth.email_address')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />
            @if($email && !$emailError)
                <div class="text-sm text-green-600">{{ __('auth.email_available') }}</div>
            @endif
            @if($emailError)
                <div class="text-sm text-red-600">{{ $emailError }}</div>
            @endif

            <!-- Password -->
            <input
                wire:model="password"
                type="password"
                required
                autocomplete="new-password"
                placeholder="{{__('auth.password')}}"
                class="mt-2 "
            />

            <!-- Confirm Password -->
            <input
                wire:model="password_confirmation"
                type="password"
                required
                autocomplete="new-password"
                placeholder="{{__('auth.confirm_password')}}"
                class="mt-2 "
            />

            <!-- User Type -->
            <div class="grid gap-2">
                <label class="text-sm font-medium text-gray-500">{{ __('frontend.user_type') }}</label>
                <div class="flex flex-wrap gap-2">
                    <label class="inline-flex items-center gap-2 border rounded-full px-3 py-2 cursor-pointer">
                        <input type="radio" name="user_type" class="accent-colored-main" wire:model="user_type" value="agency">
                        <span>{{ __('frontend.agency') }}</span>
                    </label>
                    <label class="inline-flex items-center gap-2 border rounded-full px-3 py-2 cursor-pointer">
                        <input type="radio" name="user_type" class="accent-colored-main" wire:model="user_type" value="provider">
                        <span>{{ __('frontend.provider') }}</span>
                    </label>
                    <label class="inline-flex items-center gap-2 border rounded-full px-3 py-2 cursor-pointer">
                        <input type="radio" name="user_type" class="accent-colored-main" wire:model="user_type" value="customer">
                        <span>{{ __('frontend.customer') }}</span>
                    </label>
                </div>

                @error('user_type')
                <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end">
                <button type="submit" variant="primary" class="w-full rounded-full bg-blue-800 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer">
                    {{ __('auth.create_account') }}
                </button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 ">
            <span>{{ __('auth.already_have_account') }}</span>
            <a href="{{route('login')}}" wire:navigate>{{ __('auth.log_in') }}</a>
        </div>
    </div>
</div>
