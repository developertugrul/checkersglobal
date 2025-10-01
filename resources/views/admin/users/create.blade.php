<x-layouts.dashboard :title="__('users.page.create.title')">
    <div class="mx-auto max-w-5xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('users.page.create.heading') }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('users.page.create.subtitle') }}</p>
            </div>
            <a href="{{ route('admin.users.index') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-600 transition hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.75 19.25L3.5 12l7.25-7.25m10.75 7.25H4" />
                </svg>
                {{ __('users.buttons.back_to_list') }}
            </a>
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-8 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            @csrf
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <div class="space-y-4">
                    <div>
                        <label for="name" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('users.form.name') }}</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" />
                    </div>
                    <div>
                        <label for="email" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('users.form.email') }}</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" />
                    </div>
                    <div>
                        <label for="username" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('users.form.username') }}</label>
                        <input id="username" name="username" type="text" value="{{ old('username') }}"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" />
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="password" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('users.form.password') }}</label>
                        <input id="password" name="password" type="password" required autocomplete="new-password"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" />
                    </div>
                    <div>
                        <label for="password_confirmation" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('users.form.password_confirm') }}</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" />
                    </div>
                    <div>
                        <label for="user_type" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('users.form.user_type') }}</label>
                        <select id="user_type" name="user_type" required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                            @foreach($userTypes as $value => $label)
                                <option value="{{ $value }}" @selected(old('user_type') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <div>
                    <label for="agency_id" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('users.form.agency') }}</label>
                    <select id="agency_id" name="agency_id"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="">{{ __('users.form.no_agency') }}</option>
                        @foreach($agencies as $agency)
                            <option value="{{ $agency->id }}" @selected((string) old('agency_id') === (string) $agency->id)>{{ $agency->name }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('users.form.agency_help') }}</p>
                </div>
                <div>
                    <label for="taxi_provider_id" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('users.form.provider') }}</label>
                    <select id="taxi_provider_id" name="taxi_provider_id"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="">{{ __('users.form.no_provider') }}</option>
                        @foreach($taxiProviders as $provider)
                            <option value="{{ $provider->id }}" @selected((string) old('taxi_provider_id') === (string) $provider->id)>{{ $provider->name }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('users.form.provider_help') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="rounded-xl border border-gray-200 bg-gray-50/80 p-4 dark:border-gray-700 dark:bg-gray-800/60">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">{{ __('users.form.active_account.title') }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('users.form.active_account.help') }}</p>
                        </div>
                        <label class="relative inline-flex cursor-pointer items-center">
                            <input type="checkbox" class="peer sr-only" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <span class="peer h-5 w-9 rounded-full bg-gray-200 transition peer-checked:bg-blue-600 dark:bg-gray-700"></span>
                            <span class="absolute left-1 top-1 h-3 w-3 rounded-full bg-white transition peer-checked:translate-x-4"></span>
                        </label>
                    </div>
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ __('users.form.active_account.disabled_help') }}</p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-gray-50/80 p-4 dark:border-gray-700 dark:bg-gray-800/60">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">{{ __('users.form.admin_privileges.title') }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('users.form.admin_privileges.help') }}</p>
                        </div>
                        <label class="relative inline-flex cursor-pointer items-center">
                            <input type="checkbox" class="peer sr-only" name="is_admin" value="1" {{ old('is_admin') ? 'checked' : '' }}>
                            <span class="peer h-5 w-9 rounded-full bg-gray-200 transition peer-checked:bg-blue-600 dark:bg-gray-700"></span>
                            <span class="absolute left-1 top-1 h-3 w-3 rounded-full bg-white transition peer-checked:translate-x-4"></span>
                        </label>
                    </div>
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ __('users.form.admin_privileges.extra') }}</p>
                </div>

                <div>
                    <label for="email_verified_at" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('users.form.email_verified_at.label') }}</label>
                    <input id="email_verified_at" name="email_verified_at" type="datetime-local" value="{{ old('email_verified_at') }}"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" />
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('users.form.email_verified_at.help') }}</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.users.index') }}"
                   class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-600 transition hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                    {{ __('users.buttons.cancel') }}
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ __('users.buttons.create') }}
                </button>
            </div>
        </form>
    </div>
</x-layouts.dashboard>