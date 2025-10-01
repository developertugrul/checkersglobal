<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layout.frontend.landing-layout')] class extends Component {
    public string $password = '';

    /**
     * Confirm the current user's password.
     */
    public function confirmPassword(): void
    {
        $this->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard('web')->validate([
            'email' => Auth::user()->email,
            'password' => $this->password,
        ])) {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        session(['auth.password_confirmed_at' => time()]);

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="container my-24 mx-auto grid items-center justify-center gap-6">
    <div class="flex flex-col gap-6 rounded-xl bg-white p-8 shadow-md">
        <x-auth-header
            :title="__('auth.confirm_password_title')"
            :description="__('auth.confirm_password_description')"
        />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form wire:submit="confirmPassword" class="flex flex-col gap-6">
            <!-- Password -->
            <flux:input
                wire:model="password"
                :label="__('auth.password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('auth.password')"
                viewable
            />

            <flux:button variant="primary" type="submit" class="w-full rounded-full">{{ __('auth.confirm') }}</flux:button>
        </form>
    </div>
</div>
