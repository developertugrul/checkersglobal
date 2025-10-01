<x-layouts.dashboard :title="__('agencies.page.index.title')">
    @php
        $sortField = $sort['field'] ?? 'created_at';
        $sortDirection = $sort['direction'] ?? 'desc';
        $stickyQuery = collect($query ?? [])->except(['_token', '_method']);

        $sortUrl = function (string $field) use ($stickyQuery, $sortField, $sortDirection) {
            $direction = ($sortField === $field && $sortDirection === 'asc') ? 'desc' : 'asc';
            return route('admin.agencies.index', $stickyQuery->merge(['sort' => $field, 'direction' => $direction])->forget('page')->all());
        };

        $badgeClass = static function ($status, $trueClass, $falseClass) {
            return $status ? $trueClass : $falseClass;
        };
    @endphp

    <div class="space-y-6">
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('agencies.page.index.title') }}</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('agencies.page.index.subtitle') }}</p>
                </div>
                <a href="{{ route('admin.agencies.create') }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    {{ __('agencies.buttons.add') }}
                </a>
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <x-admin.users.stat-card :label="__('agencies.stats.total')" :value="$stats['total'] ?? 0" color="blue" icon="users" />
                <x-admin.users.stat-card :label="__('agencies.stats.active')" :value="$stats['active'] ?? 0" color="green" icon="check" />
                <x-admin.users.stat-card :label="__('agencies.stats.approved')" :value="$stats['approved'] ?? 0" color="purple" icon="badge" />
                <x-admin.users.stat-card :label="__('agencies.stats.with_debt')" :value="$stats['with_debt'] ?? 0" color="yellow" icon="shield" />
            </div>
        </section>

        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <form method="GET" class="grid grid-cols-1 gap-4 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300" for="search">{{ __('agencies.filters.search_label') }}</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 19l-4-4m1-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input id="search" name="search" value="{{ request('search', '') }}" type="text"
                               placeholder="{{ __('agencies.filters.search_placeholder') }}"
                               class="w-full rounded-lg border border-gray-300 py-2 pl-9 pr-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" />
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300" for="is_active">{{ __('agencies.filters.status_label') }}</label>
                    <select id="is_active" name="is_active"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="">{{ __('agencies.filters.status_all') }}</option>
                        <option value="1" @selected(request('is_active') === '1')>{{ __('agencies.filters.status_active') }}</option>
                        <option value="0" @selected(request('is_active') === '0')>{{ __('agencies.filters.status_inactive') }}</option>
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300" for="is_approved">{{ __('agencies.filters.approval_label') }}</label>
                    <select id="is_approved" name="is_approved"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="">{{ __('agencies.filters.approval_all') }}</option>
                        <option value="1" @selected(request('is_approved') === '1')>{{ __('agencies.filters.approval_approved') }}</option>
                        <option value="0" @selected(request('is_approved') === '0')>{{ __('agencies.filters.approval_pending') }}</option>
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300" for="can_borrow">{{ __('agencies.filters.borrow_label') }}</label>
                    <select id="can_borrow" name="can_borrow"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="">{{ __('agencies.filters.borrow_all') }}</option>
                        <option value="1" @selected(request('can_borrow') === '1')>{{ __('agencies.filters.borrow_can') }}</option>
                        <option value="0" @selected(request('can_borrow') === '0')>{{ __('agencies.filters.borrow_cannot') }}</option>
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300" for="owner_id">{{ __('agencies.filters.owner_label') }}</label>
                    <select id="owner_id" name="owner_id"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="">{{ __('agencies.filters.owner_all') }}</option>
                        @foreach($owners as $owner)
                            <option value="{{ $owner->id }}" @selected((string) request('owner_id') === (string) $owner->id)>{{ $owner->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300" for="referrer_id">{{ __('agencies.filters.referrer_label') }}</label>
                    <select id="referrer_id" name="referrer_id"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="">{{ __('agencies.filters.referrer_all') }}</option>
                        @foreach($referrers as $referrer)
                            <option value="{{ $referrer->id }}" @selected((string) request('referrer_id') === (string) $referrer->id)>{{ $referrer->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300" for="per_page">{{ __('agencies.filters.per_page') }}</label>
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
                        {{ __('agencies.buttons.apply_filters') }}
                    </button>
                    @if(request()->hasAny(['search','is_active','is_approved','can_borrow','owner_id','referrer_id','per_page']))
                        <a href="{{ route('admin.agencies.index') }}"
                           class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-600 transition hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                            {{ __('agencies.buttons.reset_filters') }}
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
                                    {{ __('agencies.table.columns.agency') }}
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $sortField === 'name' && $sortDirection === 'asc' ? 'M6 16l6-6 6 6' : 'M6 8l6 6 6-6' }}" />
                                    </svg>
                                </a>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                {{ __('agencies.table.columns.owner') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                {{ __('agencies.table.columns.referral') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                <a href="{{ $sortUrl('commission_rate') }}" class="inline-flex items-center gap-1">
                                    {{ __('agencies.table.columns.commission') }}
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $sortField === 'commission_rate' && $sortDirection === 'asc' ? 'M6 16l6-6 6 6' : 'M6 8l6 6 6-6' }}" />
                                    </svg>
                                </a>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                <a href="{{ $sortUrl('current_debt') }}" class="inline-flex items-center gap-1">
                                    {{ __('agencies.table.columns.debt') }}
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $sortField === 'current_debt' && $sortDirection === 'asc' ? 'M6 16l6-6 6 6' : 'M6 8l6 6 6-6' }}" />
                                    </svg>
                                </a>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                {{ __('agencies.table.columns.status') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                <a href="{{ $sortUrl('created_at') }}" class="inline-flex items-center gap-1">
                                    {{ __('agencies.table.columns.created') }}
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $sortField === 'created_at' && $sortDirection === 'asc' ? 'M6 16l6-6 6 6' : 'M6 8l6 6 6-6' }}" />
                                    </svg>
                                </a>
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                {{ __('agencies.table.columns.actions') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                        @forelse($agencies as $agency)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $agency->name }}</span>
                                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ __('agencies.table.rows.debt_label') }} {{ number_format($agency->current_debt, 2) }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">{{ $agency->owner?->name ?? '—' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">{{ $agency->referrer?->name ?? '—' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-200">{{ number_format($agency->commission_rate, 2) }}%</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-200">
                                    <div class="flex flex-col text-xs">
                                        <span>{{ __('agencies.table.rows.debt_label') }} {{ number_format($agency->current_debt, 2) }}</span>
                                        <span class="text-gray-500 dark:text-gray-400">{{ __('agencies.table.rows.limit_label') }} {{ number_format($agency->debt_limit, 2) }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex flex-col gap-1">
                                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $badgeClass($agency->is_active, 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-200', 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-200') }}">
                                            {{ $agency->is_active ? __('agencies.status.active') : __('agencies.status.inactive') }}
                                        </span>
                                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $badgeClass($agency->is_approved, 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-200', 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-200') }}">
                                            {{ $agency->is_approved ? __('agencies.status.approved') : __('agencies.status.pending') }}
                                        </span>
                                        @if($agency->can_borrow)
                                            <span class="inline-flex items-center rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-purple-700 dark:bg-purple-900/40 dark:text-purple-200">{{ __('agencies.table.badges.credit_enabled') }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ optional($agency->created_at)->format('d.m.Y H:i') ?? '—' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.agencies.show', $agency) }}"
                                           class="inline-flex items-center rounded-lg border border-transparent bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:bg-slate-800/60 dark:text-slate-200 dark:hover:bg-slate-800">
                                            {{ __('agencies.buttons.view') }}
                                        </a>
                                        <a href="{{ route('admin.agencies.commissions', $agency) }}"
                                           class="inline-flex items-center rounded-lg border border-transparent bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:bg-emerald-900/30 dark:text-emerald-200 dark:hover:bg-emerald-900/50">
                                            {{ __('agencies.referrals.commissions') }}
                                        </a>
                                        <a href="{{ route('admin.agencies.edit', $agency) }}"
                                           class="inline-flex items-center rounded-lg border border-transparent bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-600 transition hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:bg-blue-900/30 dark:text-blue-200 dark:hover:bg-blue-900/50">
                                            {{ __('agencies.buttons.edit') }}
                                        </a>
                                        <form method="POST" action="{{ route('admin.agencies.toggle-status', $agency) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            @foreach($stickyQuery as $name => $value)
                                                @if(is_array($value))
                                                    @foreach($value as $key => $nested)
                                                        <input type="hidden" name="{{ $name }}[{{ $key }}]" value="{{ $nested }}">
                                                    @endforeach
                                                @else
                                                    <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                                                @endif
                                            @endforeach
                                            <button type="submit"
                                                    class="inline-flex items-center rounded-lg border border-transparent bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-600 transition hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:bg-green-900/30 dark:text-green-200 dark:hover:bg-green-900/50">
                                                {{ $agency->is_active ? __('agencies.buttons.deactivate') : __('agencies.buttons.activate') }}
                                            </button>
                                        </form>
                                        @if(! $agency->is_approved)
                                            <form method="POST" action="{{ route('admin.agencies.approve', $agency) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                @foreach($stickyQuery as $name => $value)
                                                    @if(is_array($value))
                                                        @foreach($value as $key => $nested)
                                                            <input type="hidden" name="{{ $name }}[{{ $key }}]" value="{{ $nested }}">
                                                        @endforeach
                                                    @else
                                                        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                                                    @endif
                                                @endforeach
                                                <button type="submit"
                                                        class="inline-flex items-center rounded-lg border border-transparent bg-purple-50 px-3 py-1.5 text-xs font-semibold text-purple-600 transition hover:bg-purple-100 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 dark:bg-purple-900/30 dark:text-purple-200 dark:hover:bg-purple-900/50">
                                                    {{ __('agencies.buttons.approve') }}
                                                </button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.agencies.destroy', $agency) }}" class="inline" onsubmit="return confirm('{{ __('agencies.messages.delete_confirm') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center rounded-lg border border-transparent bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:bg-red-900/30 dark:text-red-200 dark:hover:bg-red-900/50">
                                                {{ __('agencies.buttons.delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-300">
                                    <div class="mx-auto flex max-w-sm flex-col items-center gap-3">
                                        <svg class="h-12 w-12 text-gray-300 dark:text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 0 0 1 1h3m10-11l2 2m-2-2v10a1 1 0 0 1-1 1h-3m-6 0h6" />
                                        </svg>
                                        <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ __('agencies.table.empty.title') }}</h3>
                                        <p class="text-xs">{{ __('agencies.table.empty.description') }}</p>
                                        <a href="{{ route('admin.agencies.create') }}"
                                           class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                            </svg>
                                            {{ __('agencies.buttons.add') }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($agencies->count() > 0)
                <div class="flex items-center justify-between border-t border-gray-200 bg-gray-50 px-6 py-4 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900/60 dark:text-gray-300">
                    <div>{{ trans_choice('agencies.table.meta.showing', $agencies->count(), ['count' => $agencies->count()]) }}</div>
                    <div>{{ $agencies->withQueryString()->links() }}</div>
                </div>
            @endif
        </section>
    </div>
</x-layouts.dashboard>
