<x-layout.frontend.landing-layout>
    <div class="container my-24 mx-auto grid items-center justify-center gap-6">
        <div class="flex flex-col gap-6 rounded-xl bg-white p-8 shadow-md">
            <x-auth-header :title="__('auth.forgot_password_title')" :description="__('auth.forgot_password_description')" />

            <x-auth-session-status class="text-center" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-6">
                @csrf

                <label for="email" class="text-sm font-medium text-gray-700">{{ __('auth.email_address') }}</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="email@example.com"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                />
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                <button type="submit" class="w-full rounded-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4">
                    {{ __('auth.email_password_reset_link') }}
                </button>
            </form>

            <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-400">
                <span>{{ __('auth.or_return_to') }}</span>
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-500">{{ __('auth.log_in') }}</a>
            </div>
        </div>
    </div>
</x-layout.frontend.landing-layout>

