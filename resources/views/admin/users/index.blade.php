<x-layouts.dashboard :title="__('users.page.index.title')">
    @php
        $sortField = $sort['field'] ?? 'created_at';
        $sortDirection = $sort['direction'] ?? 'desc';
        $stickyQuery = collect($query ?? [])->except(['_token', '_method']);

        $sortUrl = function (string $field) use ($sortField, $sortDirection, $stickyQuery) {
            $direction = ($sortField === $field && $sortDirection === 'asc') ? 'desc' : 'asc';
            return route('admin.users.index', $stickyQuery->merge(['sort' => $field, 'direction' => $direction])->forget('page')->all());
        };

        $sortIcon = function (string $field) use ($sortField, $sortDirection) {
            if ($sortField !== $field) {
                return 'M8 12h8';
            }

            return $sortDirection === 'asc'
                ? 'M4 16h16M4 12h16M4 8h16'
                : 'M4 8h16M4 12h16M4 16h16';
        };
    @endphp

    <div class="space-y-6">
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('users.page.index.title') }}</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('users.page.index.subtitle') }}</p>
                </div>
                <a href="{{ route('admin.users.create') }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    {{ __('users.buttons.add') }}
                </a>
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <x-admin.users.stat-card :label="__('users.stats.total')" :value="$stats['total'] ?? 0" color="blue" icon="users" />
                <x-admin.users.stat-card :label="__('users.stats.active')" :value="$stats['active'] ?? 0" color="green" icon="check" />
                <x-admin.users.stat-card :label="__('users.stats.admins')" :value="$stats['admin'] ?? 0" color="yellow" icon="shield" />
                <x-admin.users.stat-card :label="__('users.stats.verified')" :value="$stats['verified'] ?? 0" color="purple" icon="badge" />
            </div>
        </section>

        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <form method="GET" class="grid grid-cols-1 gap-4 lg:grid-cols-12">
                <div class="lg:col-span-3">
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300" for="search">{{ __('users.filters.search_label') }}</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 19l-4-4m1-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input id="search" name="search" value="{{ request('search', '') }}" type="text"
                               placeholder="{{ __('users.filters.search_placeholder') }}"
                               class="w-full rounded-lg border border-gray-300 py-2 pl-9 pr-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" />
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300" for="user_type">{{ __('users.filters.user_type_label') }}</label>
                    <select id="user_type" name="user_type"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="">{{ __('users.filters.user_type_all') }}</option>
                        @foreach($userTypes as $value => $label)
                            <option value="{{ $value }}" @selected(request('user_type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300" for="is_active">{{ __('users.filters.status_label') }}</label>
                    <select id="is_active" name="is_active"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="">{{ __('users.filters.status_all') }}</option>
                        <option value="1" @selected(request('is_active', '') === '1')>{{ __('users.status.active') }}</option>
                        <option value="0" @selected(request('is_active', '') === '0')>{{ __('users.status.inactive') }}</option>
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300" for="is_admin">{{ __('users.filters.admin_label') }}</label>
                    <select id="is_admin" name="is_admin"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="">{{ __('users.filters.admin_all') }}</option>
                        <option value="1" @selected(request('is_admin', '') === '1')>{{ __('users.filters.admin_only') }}</option>
                        <option value="0" @selected(request('is_admin', '') === '0')>{{ __('users.filters.admin_non') }}</option>
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300" for="agency_id">{{ __('users.filters.agency_label') }}</label>
                    <select id="agency_id" name="agency_id"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="">{{ __('users.filters.agency_all') }}</option>
                        @foreach($agencies as $agency)
                            <option value="{{ $agency->id }}" @selected((string) request('agency_id', '') === (string) $agency->id)>
                                {{ $agency->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300" for="taxi_provider_id">{{ __('users.filters.provider_label') }}</label>
                    <select id="taxi_provider_id" name="taxi_provider_id"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="">{{ __('users.filters.provider_all') }}</option>
                        @foreach($taxiProviders as $provider)
                            <option value="{{ $provider->id }}" @selected((string) request('taxi_provider_id', '') === (string) $provider->id)>
                                {{ $provider->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300" for="per_page">{{ __('users.filters.per_page') }}</label>
                    <select id="per_page" name="per_page"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        @foreach($perPageOptions as $option)
                            <option value="{{ $option }}" @selected((int) request('per_page', $perPage) === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2 flex items-end gap-3">
                    <button type="submit"
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        {{ __('users.buttons.apply_filters') }}
                    </button>
                    @if(request()->hasAny(['search','user_type','is_active','is_admin','agency_id','taxi_provider_id','per_page']))
                        <a href="{{ route('admin.users.index') }}"
                           class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-600 transition hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                            {{ __('users.buttons.reset_filters') }}
                        </a>
                    @endif
                </div>
            </form>
        </section>

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                    <thead class="bg-gray-50 dark:bg-gray-800/60">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                <a href="{{ $sortUrl('name') }}" class="inline-flex items-center gap-1">
                                    {{ __('users.table.columns.user') }}
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $sortIcon('name') }}" />
                                    </svg>
                                </a>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                {{ __('users.table.columns.contact') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                {{ __('users.table.columns.assignments') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                <a href="{{ $sortUrl('user_type') }}" class="inline-flex items-center gap-1">
                                    {{ __('users.table.columns.type') }}
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $sortIcon('user_type') }}" />
                                    </svg>
                                </a>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                <a href="{{ $sortUrl('is_active') }}" class="inline-flex items-center gap-1">
                                    {{ __('users.table.columns.status') }}
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $sortIcon('is_active') }}" />
                                    </svg>
                                </a>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                <a href="{{ $sortUrl('created_at') }}" class="inline-flex items-center gap-1">
                                    {{ __('users.table.columns.created') }}
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $sortIcon('created_at') }}" />
                                    </svg>
                                </a>
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                {{ __('users.table.columns.actions') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                        @forelse($users as $user)
                            @php
                                $typeClasses = match($user->user_type) {
                                    'super_admin', 'admin' => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-200',
                                    'agency' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-200',
                                    'provider' => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-200',
                                    'employee' => 'bg-slate-100 text-slate-800 dark:bg-slate-800/60 dark:text-slate-200',
                                    default => 'bg-gray-100 text-gray-800 dark:bg-gray-800/60 dark:text-gray-200',
                                };
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600 dark:bg-blue-900/40 dark:text-blue-200">
                                            {{ strtoupper(Str::substr($user->name, 0, 2)) }}
                                        </span>
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $user->name }}</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('users.table.meta.id') }} {{ $user->id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                                    <div class="flex flex-col">
                                        <span class="font-medium text-gray-700 dark:text-gray-200">{{ $user->email }}</span>
                                        @if($user->username)
                                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ '@' . $user->username }}</span>
                                        @endif
                                        @if($user->phone ?? false)
                                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ $user->phone }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                                    <div class="flex flex-col gap-1">
                                        <span class="inline-flex items-center gap-2">
                                            <span class="text-xs uppercase text-gray-400 dark:text-gray-500">{{ __('users.table.assignment_labels.agency') }}</span>
                                            <span class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ $user->agency?->name ?? __('users.form.no_agency') }}</span>
                                        </span>
                                        <span class="inline-flex items-center gap-2">
                                            <span class="text-xs uppercase text-gray-400 dark:text-gray-500">{{ __('users.table.assignment_labels.provider') }}</span>
                                            <span class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ $user->taxiProvider?->name ?? __('users.form.no_provider') }}</span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $typeClasses }}">
                                            {{ ucfirst($user->user_type) }}
                                        </span>
                                        @if($user->is_admin)
                                            <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-200">
                                                {{ __('users.user_types.admin') }}
                                            </span>
                                        @endif
                                        @if($user->email_verified_at)
                                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200">
                                                {{ __('users.stats.verified') }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        @foreach($stickyQuery as $name => $value)
                                            @if(is_array($value))
                                                @foreach($value as $key => $nested)
                                                    <input type="hidden" name="{{ $name }}[{{ $key }}]" value="{{ $nested }}" />
                                                @endforeach
                                            @else
                                                <input type="hidden" name="{{ $name }}" value="{{ $value }}" />
                                            @endif
                                        @endforeach
                                        <button type="submit"
                                                class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold transition {{ $user->is_active ? 'bg-green-100 text-green-700 hover:bg-green-200 dark:bg-green-900/40 dark:text-green-200 dark:hover:bg-green-900/60' : 'bg-red-100 text-red-700 hover:bg-red-200 dark:bg-red-900/40 dark:text-red-200 dark:hover:bg-red-900/60' }}">
                                            {{ $user->is_active ? __('users.status.active') : __('users.status.inactive') }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ optional($user->created_at)->format('d.m.Y H:i') ?? '—' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                           class="inline-flex items-center rounded-lg border border-transparent bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-600 transition hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:bg-blue-900/30 dark:text-blue-200 dark:hover:bg-blue-900/50">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232a2.25 2.25 0 013.182 3.182L9.75 17.078l-4.5 1.5 1.5-4.5 8.482-8.846z" />
                                            </svg>
                                        </a>
                                        @if(! $user->is_admin)
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('{{ __('users.messages.delete_confirm') }}');">
                                                @csrf
                                                @method('DELETE')
                                                @foreach($stickyQuery as $name => $value)
                                                    @if(is_array($value))
                                                        @foreach($value as $key => $nested)
                                                            <input type="hidden" name="{{ $name }}[{{ $key }}]" value="{{ $nested }}" />
                                                        @endforeach
                                                    @else
                                                        <input type="hidden" name="{{ $name }}" value="{{ $value }}" />
                                                    @endif
                                                @endforeach
                                                <button type="submit"
                                                        class="inline-flex items-center rounded-lg border border-transparent bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:bg-red-900/30 dark:text-red-200 dark:hover:bg-red-900/50">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12m-1 0-1 12H8L7 7m5-3h0a1 1 0 0 1 1 1v2H11V5a1 1 0 0 1 1-1z" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="mx-auto flex max-w-sm flex-col items-center gap-3 text-gray-500 dark:text-gray-300">
                                        <svg class="h-12 w-12 text-gray-300 dark:text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5.5 21h13a2.5 2.5 0 0 0 2.5-2.5V8A2.5 2.5 0 0 0 18.5 5.5H5.5A2.5 2.5 0 0 0 3 8v10.5A2.5 2.5 0 0 0 5.5 21z" />
                                        </svg>
                                        <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ __('users.table.empty.title') }}</h3>
                                        <p class="text-sm">{{ __('users.table.empty.description') }}</p>
                                        <a href="{{ route('admin.users.create') }}"
                                           class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                            </svg>
                                            {{ __('users.buttons.add') }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->count() > 0)
                <div class="flex items-center justify-between border-t border-gray-200 bg-gray-50 px-6 py-4 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900/60 dark:text-gray-300">
                    <div>
                        {{ trans_choice('users.table.meta.showing', $users->count(), ['count' => $users->count()]) }}
                    </div>
                    <div>
                        {{ $users->withQueryString()->links() }}
                    </div>
                </div>
            @endif
        </section>
    </div>
</x-layouts.dashboard>