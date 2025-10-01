<x-layout.frontend.landing-layout>
    <div class="container my-24 mx-auto grid items-center justify-center gap-6">
        <div class="flex flex-col gap-6 rounded-xl bg-white p-8 shadow-md">
            <div class="flex w-full flex-col text-center">
                <h1 class="text-2xl font-bold text-gray-900">{{ __('auth.login_title') }}</h1>
                <p class="text-gray-600">{{ __('auth.login_description') }}</p>
            </div>

            <x-auth-session-status class="text-center" :status="session('status')" />

            <form method="POST" action="{{ route('login.post') }}" class="flex flex-col gap-6">
                @csrf

                <div>
                    <label for="identifier" class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('auth.email_or_username') }}
                    </label>
                    <input
                        type="text"
                        id="identifier"
                        name="identifier"
                        value="{{ old('identifier') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="{{ __('auth.email_or_username_placeholder') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    />
                    @error('identifier') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="relative">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('auth.password') }}
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="{{ __('auth.password') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    />
                    @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="absolute right-0 top-0 text-sm text-blue-600 hover:text-blue-500">
                            {{ __('auth.forgot_password') }}
                        </a>
                    @endif
                </div>

                <div class="flex items-center">
                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                        {{ old('remember') ? 'checked' : '' }}
                    />
                    <label for="remember" class="ml-2 block text-sm text-gray-700">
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
                <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600">
                    <span>{{ __('auth.dont_have_account') }}</span>
                    <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-500">{{ __('auth.sign_up') }}</a>
                </div>
            @endif
        </div>
    </div>
</x-layout.frontend.landing-layout>

