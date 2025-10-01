<x-layouts.dashboard :title="__('users.page.edit.title')">
    <div class="mx-auto max-w-5xl space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('users.page.edit.heading') }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('users.page.edit.subtitle', ['name' => $user->name]) }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.users.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-600 transition hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.75 19.25L3.5 12l7.25-7.25m10.75 7.25H4" />
                    </svg>
                    {{ __('users.buttons.back_to_list') }}
                </a>
                @if(! $user->is_admin)
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('{{ __('users.messages.delete_confirm') }}');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12m-1 0-1 12H8L7 7m5-3h0a1 1 0 0 1 1 1v2H11V5a1 1 0 0 1 1-1z" />
                            </svg>
                            {{ __('users.buttons.delete') }}
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[2fr,1fr]">
            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-8 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('users.form.name') }}</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" />
                    </div>
                    <div>
                        <label for="email" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('users.form.email') }}</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" />
                    </div>
                    <div>
                        <label for="username" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('users.form.username') }}</label>
                        <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" />
                    </div>
                    <div>
                        <label for="user_type" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('users.form.user_type') }}</label>
                        <select id="user_type" name="user_type"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                            @foreach($userTypes as $value => $label)
                                <option value="{{ $value }}" @selected(old('user_type', $user->user_type) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="password" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('users.form.new_password') }}</label>
                        <input id="password" name="password" type="password" autocomplete="new-password"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" />
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('users.form.leave_password_blank') }}</p>
                    </div>
                    <div>
                        <label for="password_confirmation" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('users.form.new_password_confirm') }}</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="agency_id" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('users.form.agency') }}</label>
                        <select id="agency_id" name="agency_id"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                            <option value="">{{ __('users.form.no_agency') }}</option>
                            @foreach($agencies as $agency)
                                <option value="{{ $agency->id }}" @selected((string) old('agency_id', $user->agency_id) === (string) $agency->id)>{{ $agency->name }}</option>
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
                                <option value="{{ $provider->id }}" @selected((string) old('taxi_provider_id', $user->taxi_provider_id) === (string) $provider->id)>{{ $provider->name }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('users.form.provider_help') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div class="rounded-xl border border-gray-200 bg-gray-50/80 p-4 dark:border-gray-700 dark:bg-gray-800/60">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">{{ __('users.form.active_account.title') }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('users.form.active_account.help') }}</p>
                            </div>
                            <label class="relative inline-flex cursor-pointer items-center">
                                <input type="checkbox" class="peer sr-only" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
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
                                <input type="checkbox" class="peer sr-only" name="is_admin" value="1" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
                                <span class="peer h-5 w-9 rounded-full bg-gray-200 transition peer-checked:bg-blue-600 dark:bg-gray-700"></span>
                                <span class="absolute left-1 top-1 h-3 w-3 rounded-full bg-white transition peer-checked:translate-x-4"></span>
                            </label>
                        </div>
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ __('users.form.admin_privileges.extra') }}</p>
                    </div>

                    <div>
                        <label for="email_verified_at" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('users.form.email_verified_at.label') }}</label>
                        <input id="email_verified_at" name="email_verified_at" type="datetime-local" value="{{ old('email_verified_at', optional($user->email_verified_at)->format('Y-m-d\TH:i')) }}"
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
                        {{ __('users.buttons.save') }}
                    </button>
                </div>
            </form>

            <aside class="space-y-6">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600 dark:bg-blue-900/40 dark:text-blue-200">
                            {{ strtoupper(Str::substr($user->name, 0, 2)) }}
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $user->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                        </div>
                    </div>
                    <dl class="mt-4 space-y-3 text-sm text-gray-600 dark:text-gray-300">
                        <div class="flex items-center justify-between">
                            <dt class="text-xs uppercase text-gray-400 dark:text-gray-500">{{ __('users.table.meta.created_at') }}</dt>
                            <dd>{{ optional($user->created_at)->format('d.m.Y H:i') ?? '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-xs uppercase text-gray-400 dark:text-gray-500">{{ __('users.table.meta.updated_at') }}</dt>
                            <dd>{{ optional($user->updated_at)->format('d.m.Y H:i') ?? '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-xs uppercase text-gray-400 dark:text-gray-500">{{ __('users.table.meta.last_login') }}</dt>
                            <dd>{{ optional($user->last_login_at ?? null)->format('d.m.Y H:i') ?? __('users.status.not_recorded') }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-xs uppercase text-gray-400 dark:text-gray-500">{{ __('users.table.columns.status') }}</dt>
                            <dd>
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $user->is_active ? 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-200' : 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-200' }}">
                                    {{ $user->is_active ? __('users.status.active') : __('users.status.inactive') }}
                                </span>
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl border border-dashed border-gray-300 bg-gray-50 p-6 text-sm text-gray-600 dark:border-gray-700 dark:bg-gray-800/50 dark:text-gray-300">
                    <h3 class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ __('users.page.edit.impersonate_title') }}</h3>
                    <p class="mt-2 text-xs">{{ __('users.page.edit.impersonate_help') }}</p>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.dashboard>