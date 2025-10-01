<x-layout.frontend.landing-layout>
    <div class="container my-24 mx-auto grid items-center justify-center gap-6">
        <div class="flex flex-col gap-6 rounded-xl bg-white p-8 shadow-md">
            <h1 class="text-center text-xl md:text-2xl lg:text-3xl font-bold">
                {{ __('auth.register_title') }}
            </h1>
            <p class="text-center text-sm text-zinc-600">
                {{ __('auth.register_description') }}
            </p>

            <x-auth-session-status class="text-center" :status="session('status')" />

            <form method="POST" action="{{ route('register.post') }}" class="flex flex-col gap-6">
                @csrf
                <input
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="{{ __('auth.full_name') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                />
                @error('name')<div class="text-sm text-red-600">{{ $message }}</div>@enderror

                <input
                    name="username"
                    type="text"
                    value="{{ old('username') }}"
                    required
                    autocomplete="username"
                    placeholder="{{ __('auth.username') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                />
                @error('username')<div class="text-sm text-red-600">{{ $message }}</div>@enderror

                <input
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    placeholder="email@example.com"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                />
                @error('email')<div class="text-sm text-red-600">{{ $message }}</div>@enderror

                <input
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="{{ __('auth.password') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                />
                @error('password')<div class="text-sm text-red-600">{{ $message }}</div>@enderror

                <input
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="{{ __('auth.confirm_password') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                />

                <div class="grid gap-2">
                    <label class="text-sm font-medium text-gray-500">{{ __('frontend.user_type') }}</label>
                    <div class="flex flex-wrap gap-2">
                        <label class="inline-flex items-center gap-2 border rounded-full px-3 py-2 cursor-pointer">
                            <input type="radio" name="user_type" class="accent-colored-main" value="agency" {{ old('user_type', 'customer')==='agency' ? 'checked' : '' }}>
                            <span>{{ __('frontend.agency') }}</span>
                        </label>
                        <label class="inline-flex items-center gap-2 border rounded-full px-3 py-2 cursor-pointer">
                            <input type="radio" name="user_type" class="accent-colored-main" value="provider" {{ old('user_type', 'customer')==='provider' ? 'checked' : '' }}>
                            <span>{{ __('frontend.provider') }}</span>
                        </label>
                        <label class="inline-flex items-center gap-2 border rounded-full px-3 py-2 cursor-pointer">
                            <input type="radio" name="user_type" class="accent-colored-main" value="customer" {{ old('user_type', 'customer')==='customer' ? 'checked' : '' }}>
                            <span>{{ __('frontend.customer') }}</span>
                        </label>
                    </div>
                    @error('user_type')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div id="agency-referrer-wrap" class="grid gap-2 {{ old('user_type','customer')==='agency' ? '' : 'hidden' }}">
                    <label class="text-sm font-medium text-gray-500">{{ __('agencies.referrals.your_referral_code') }}</label>
                    <input
                        name="referrer_code"
                        type="text"
                        value="{{ old('referrer_code') }}"
                        placeholder="ABC12345"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    />
                    @error('referrer_code')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
                    <p class="text-xs text-gray-500">{{ __('frontend.optional') }}</p>
                </div>

                <div class="flex items-center justify-end">
                    <button type="submit" class="w-full rounded-full bg-blue-800 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        {{ __('auth.create_account') }}
                    </button>
                </div>
            </form>

            <script>
                (function(){
                    try {
                        const radios = document.querySelectorAll('input[name="user_type"]');
                        const wrap = document.getElementById('agency-referrer-wrap');
                        radios.forEach(r => {
                            r.addEventListener('change', function(){
                                if (this.value === 'agency') { wrap.classList.remove('hidden'); }
                                else { wrap.classList.add('hidden'); }
                            });
                        });
                    } catch(e) {}
                })();
            </script>

            <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600">
                <span>{{ __('auth.already_have_account') }}</span>
                <a href="{{ route('login') }}">{{ __('auth.log_in') }}</a>
            </div>
        </div>
    </div>
</x-layout.frontend.landing-layout>

