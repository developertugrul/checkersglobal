<x-layout.frontend.landing-layout>
    <div class="container my-24 mx-auto grid items-center justify-center gap-6">
        <div class="flex flex-col gap-6 rounded-xl bg-white p-8 shadow-md">
            <x-auth-header :title="__('auth.reset_password_title')" :description="__('auth.reset_password_description')" />

            <x-auth-session-status class="text-center" :status="session('status')" />

            <form method="POST" action="{{ route('password.store') }}" class="flex flex-col gap-6">
                @csrf

                <input type="hidden" name="token" value="{{ request()->route('token') }}" />

                <label for="email" class="text-sm font-medium text-gray-700">{{ __('auth.email_address') }}</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', request('email')) }}"
                    required
                    autocomplete="email"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                />
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                <label for="password" class="text-sm font-medium text-gray-700">{{ __('auth.password') }}</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="{{ __('auth.password') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                />
                @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                <label for="password_confirmation" class="text-sm font-medium text-gray-700">{{ __('auth.confirm_password') }}</label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="{{ __('auth.confirm_password') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                />

                <div class="flex items-center justify-end">
                    <button type="submit" class="w-full rounded-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4">
                        {{ __('auth.reset_password') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout.frontend.landing-layout>

