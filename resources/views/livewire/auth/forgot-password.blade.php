<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layout.frontend.landing-layout')] class extends Component {
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        Password::sendResetLink($this->only('email'));

        session()->flash('status', __('auth.reset_link_sent'));
    }
}; ?>

<div class="container my-24 mx-auto grid items-center justify-center gap-6">
    <div class="flex flex-col gap-6 rounded-xl bg-white p-8 shadow-md">
        <x-auth-header :title="__('auth.forgot_password_title')" :description="__('auth.forgot_password_description')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form wire:submit="sendPasswordResetLink" class="flex flex-col gap-6">
            <!-- Email Address -->
            <flux:input
                wire:model="email"
                :label="__('auth.email_address')"
                type="email"
                required
                autofocus
                placeholder="email@example.com"
            />

            <flux:button variant="primary" type="submit" class="w-full rounded-full">{{ __('auth.email_password_reset_link') }}</flux:button>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-400">
            <span>{{ __('auth.or_return_to') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('auth.log_in') }}</flux:link>
        </div>
    </div>
</div>
