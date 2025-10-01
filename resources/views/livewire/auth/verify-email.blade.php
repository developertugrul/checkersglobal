<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layout.frontend.landing-layout')] class extends Component {
    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);

            return;
        }

        Auth::user()->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div class="container my-24 mx-auto grid items-center justify-center gap-6">
    <div class="flex flex-col gap-6 rounded-xl bg-white p-8 shadow-md">
        <flux:text class="text-center">
            {{ __('auth.verify_email_message') }}
        </flux:text>

        @if (session('status') == 'verification-link-sent')
            <flux:text class="text-center font-medium !dark:text-green-400 !text-green-600">
                {{ __('auth.verification_link_sent') }}
            </flux:text>
        @endif

        <div class="flex flex-col items-center justify-between space-y-3">
            <flux:button wire:click="sendVerification" variant="primary" class="w-full">
                {{ __('auth.resend_verification_email') }}
            </flux:button>

            <flux:link class="text-sm cursor-pointer" wire:click="logout">
                {{ __('auth.log_out') }}
            </flux:link>
        </div>
    </div>
</div>
