<x-layouts.dashboard :title="__('Promo Codes')">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Promo Codes') }}</h1>
        <a href="{{ route('admin.settings.promo-codes.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('dashboard.create') }}</a>
    </div>

    <div class="bg-white rounded-lg shadow p-4 dark:bg-gray-900 dark:border dark:border-gray-700">
        <form method="get" class="grid grid-cols-1 md:grid-cols-5 gap-3 mb-4">
            <div>
                <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">{{ __('Status') }}</label>
                <select name="is_active" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                    <option value="">{{ __('All Status') }}</option>
                    <option value="1" @selected(request('is_active')==='1')>{{ __('users.status.active') }}</option>
                    <option value="0" @selected(request('is_active')==='0')>{{ __('users.status.inactive') }}</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">{{ __('Validity') }}</label>
                <select name="validity_period" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                    <option value="">—</option>
                    <option value="active" @selected(request('validity_period')==='active')>{{ __('Active') }}</option>
                    <option value="expired" @selected(request('validity_period')==='expired')>{{ __('Expired') }}</option>
                    <option value="future" @selected(request('validity_period')==='future')>{{ __('Future') }}</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">{{ __('Discount Type') }}</label>
                <select name="discount_type" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                    <option value="">—</option>
                    <option value="amount" @selected(request('discount_type')==='amount')>{{ __('Amount') }}</option>
                    <option value="percentage" @selected(request('discount_type')==='percentage')>{{ __('Percentage') }}</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">{{ __('Per Page') }}</label>
                <select name="per_page" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                    @foreach([10,20,50,100] as $pp)
                        <option value="{{ $pp }}" @selected((int)request('per_page', 20)===$pp)>{{ $pp }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg">{{ __('Filter') }}</button>
            </div>
        </form>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-4">
            <div class="rounded border p-3 text-sm dark:border-gray-700">
                <div class="text-gray-600 dark:text-gray-400">{{ __('Total') }}</div>
                <div class="text-xl font-semibold">{{ $stats['total_promo_codes'] ?? 0 }}</div>
            </div>
            <div class="rounded border p-3 text-sm dark:border-gray-700">
                <div class="text-gray-600 dark:text-gray-400">{{ __('Active') }}</div>
                <div class="text-xl font-semibold">{{ $stats['active_promo_codes'] ?? 0 }}</div>
            </div>
            <div class="rounded border p-3 text-sm dark:border-gray-700">
                <div class="text-gray-600 dark:text-gray-400">{{ __('Single Use') }}</div>
                <div class="text-xl font-semibold">{{ $stats['single_use_promo_codes'] ?? 0 }}</div>
            </div>
            <div class="rounded border p-3 text-sm dark:border-gray-700">
                <div class="text-gray-600 dark:text-gray-400">{{ __('Expired') }}</div>
                <div class="text-xl font-semibold">{{ $stats['expired_promo_codes'] ?? 0 }}</div>
            </div>
            <div class="rounded border p-3 text-sm dark:border-gray-700">
                <div class="text-gray-600 dark:text-gray-400">{{ __('High Usage') }}</div>
                <div class="text-xl font-semibold">{{ $stats['high_usage_promo_codes'] ?? 0 }}</div>
            </div>
        </div>
        <table class="min-w-full text-left">
            <thead>
            <tr>
                <th class="py-2 px-3">#</th>
                <th class="py-2 px-3">{{ __('Code') }}</th>
                <th class="py-2 px-3">{{ __('Discount') }}</th>
                <th class="py-2 px-3">{{ __('Usage') }}</th>
                <th class="py-2 px-3">{{ __('Validity') }}</th>
                <th class="py-2 px-3">{{ __('Status') }}</th>
                <th class="py-2 px-3"></th>
            </tr>
            </thead>
            <tbody id="promo-tbody">
            @foreach($promos as $promo)
                <tr class="border-t hover:bg-gray-50 dark:hover:bg-gray-800/40" data-id="{{ $promo->id }}">
                    <td class="py-2 px-3">{{ $promo->id }}</td>
                    <td class="py-2 px-3 font-medium">{{ $promo->code }}</td>
                    <td class="py-2 px-3">
                        @if($promo->discount_amount)
                            {{ $promo->discount_amount }}
                        @elseif($promo->discount_percentage)
                            {{ $promo->discount_percentage }}%
                        @else
                            -
                        @endif
                    </td>
                    <td class="py-2 px-3">{{ $promo->total_used }} @if($promo->usage_limit)/ {{ $promo->usage_limit }}@endif</td>
                    <td class="py-2 px-3">{{ optional($promo->valid_from)->format('Y-m-d') }} - {{ optional($promo->valid_until)->format('Y-m-d') }}</td>
                    <td class="py-2 px-3">
                        <span class="inline-flex items-center rounded px-2 py-0.5 text-xs font-medium {{ $promo->is_active ? 'bg-green-200 dark:bg-green-700 text-green-800 dark:text-green-300' : 'bg-red-200 dark:bg-red-700 text-red-800 dark:text-red-300' }}">{{ $promo->is_active ? __('users.status.active') : __('users.status.inactive') }}</span>
                    </td>
                    <td class="py-2 px-3 text-right space-x-2">
                        <a href="{{ route('admin.settings.promo-codes.edit', $promo->id) }}" class="text-blue-600">{{ __('dashboard.edit') }}</a>
                        <form action="{{ route('admin.settings.promo-codes.toggle', $promo->id) }}" method="post" class="inline">
                            @csrf
                            <button class="text-indigo-600">{{ __('Toggle') }}</button>
                        </form>
                        <form action="{{ route('admin.settings.promo-codes.destroy', $promo->id) }}" method="post" class="inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">{{ __('dashboard.delete') }}</button>
                        </form>
                    </td>
                </tr>
                <tr class="promo-expand-row hidden bg-gray-50 dark:bg-gray-800/30">
                    <td colspan="7" class="px-3 py-3">
                        <div class="promo-details" data-loaded="0"></div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $promos->links() }}</div>
    </div>

    @push('scripts')
        <script>
            (function(){
                const tbody = document.getElementById('promo-tbody');
                if (!tbody) return;
                tbody.addEventListener('click', async function(ev){
                    const tr = ev.target.closest('tr[data-id]');
                    if (!tr) return;
                    const next = tr.nextElementSibling;
                    if (!next || !next.classList.contains('promo-expand-row')) return;
                    const isHidden = next.classList.contains('hidden');
                    next.classList.toggle('hidden');
                    if (isHidden) {
                        const holder = next.querySelector('.promo-details');
                        if (holder && holder.getAttribute('data-loaded') !== '1') {
                            holder.innerHTML = '<div class="text-sm text-gray-500">Loading...</div>';
                            try {
                                const id = tr.getAttribute('data-id');
                                const res = await fetch(`{{ url('/admin/settings/promo-codes') }}/${id}/details`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                                const html = await res.text();
                                holder.innerHTML = html;
                                holder.setAttribute('data-loaded', '1');
                            } catch (e) {
                                holder.innerHTML = '<div class="text-sm text-red-600">Failed to load.</div>';
                            }
                        }
                    }
                });
            })();
        </script>
    @endpush
</x-layouts.dashboard>
