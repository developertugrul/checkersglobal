<x-layouts.dashboard :title="__('Taxi Providers')">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Taxi Providers') }}</h1>
        <a href="{{ route('admin.taxi-providers.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('dashboard.create') }}</a>
    </div>

    <div class="bg-white rounded-lg shadow p-4 dark:bg-gray-900 dark:border dark:border-gray-700">
        <form method="get" class="grid grid-cols-1 md:grid-cols-6 gap-3 mb-4">
            <div class="md:col-span-2">
                <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">{{ __('Search') }}</label>
                <input type="text" name="q" value="{{ request('q') }}" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" placeholder="{{ __('Search providers...') }}">
            </div>
            <div>
                <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">{{ __('Status') }}</label>
                <select name="is_active" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                    <option value="">{{ __('All Status') }}</option>
                    <option value="1" @selected(request('is_active')==='1')>{{ __('users.status.active') }}</option>
                    <option value="0" @selected(request('is_active')==='0')>{{ __('users.status.inactive') }}</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">{{ __('Approval') }}</label>
                <select name="is_approved" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                    <option value="">—</option>
                    <option value="1" @selected(request('is_approved')==='1')>{{ __('Approved') }}</option>
                    <option value="0" @selected(request('is_approved')==='0')>{{ __('Pending') }}</option>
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

        <table class="min-w-full text-left">
            <thead>
            <tr>
                <th class="py-2 px-3 w-10"></th>
                <th class="py-2 px-3">#</th>
                <th class="py-2 px-3">{{ __('Name') }}</th>
                <th class="py-2 px-3">{{ __('Owner') }}</th>
                <th class="py-2 px-3">{{ __('Status') }}</th>
                <th class="py-2 px-3">{{ __('Approval') }}</th>
                <th class="py-2 px-3"></th>
            </tr>
            </thead>
            <tbody id="tp-tbody">
            @foreach($providers as $p)
                <tr class="border-t hover:bg-gray-50 dark:hover:bg-gray-800/40" data-id="{{ $p->id }}">
                    <td class="py-2 px-3 align-top">
                        <button type="button" class="tp-expander inline-flex h-8 w-8 items-center justify-center rounded-md border border-gray-200 bg-white text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                            <svg class="icon-down h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                            <svg class="icon-up h-4 w-4 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 15 6-6 6 6"/></svg>
                        </button>
                    </td>
                    <td class="py-2 px-3 align-top">{{ $p->id }}</td>
                    <td class="py-2 px-3 align-top font-medium">{{ $p->name }}</td>
                    <td class="py-2 px-3 align-top">{{ $p->owner?->name }}</td>
                    <td class="py-2 px-3 align-top">
                        <span class="inline-flex items-center rounded px-2 py-0.5 text-xs font-medium {{ $p->is_active ? 'bg-green-200 dark:bg-green-700 text-green-800 dark:text-green-300' : 'bg-red-200 dark:bg-red-700 text-red-800 dark:text-red-300' }}">{{ $p->is_active ? __('users.status.active') : __('users.status.inactive') }}</span>
                    </td>
                    <td class="py-2 px-3 align-top">
                        <span class="inline-flex items-center rounded px-2 py-0.5 text-xs font-medium {{ $p->is_approved ? 'bg-blue-200 dark:bg-blue-700 text-blue-800 dark:text-blue-300' : 'bg-yellow-200 dark:bg-yellow-700 text-yellow-800 dark:text-yellow-300' }}">{{ $p->is_approved ? __('Approved') : __('Pending') }}</span>
                    </td>
                    <td class="py-2 px-3 text-right space-x-2 align-top">
                        <a href="{{ route('admin.taxi-providers.edit', $p->id) }}" class="text-blue-600">{{ __('dashboard.edit') }}</a>
                        <form action="{{ route('admin.taxi-providers.toggle-status', $p->id) }}" method="post" class="inline">
                            @csrf
                            @method('PATCH')
                            <button class="text-indigo-600">{{ __('Toggle') }}</button>
                        </form>
                        @unless($p->is_approved)
                            <form action="{{ route('admin.taxi-providers.approve', $p->id) }}" method="post" class="inline">
                                @csrf
                                @method('PATCH')
                                <button class="text-green-600">{{ __('Approve') }}</button>
                            </form>
                        @endunless
                    </td>
                </tr>
                <tr class="tp-expand-row hidden bg-gray-50 dark:bg-gray-800/30">
                    <td colspan="7" class="px-3 py-3">
                        <div class="tp-details" data-loaded="0"></div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $providers->links() }}</div>
    </div>

    @push('scripts')
        <script>
            (function(){
                const tbody = document.getElementById('tp-tbody');
                if (!tbody) return;
                tbody.addEventListener('click', async function(ev){
                    const btn = ev.target.closest('.tp-expander');
                    if (!btn) return;
                    const tr = btn.closest('tr');
                    const next = tr.nextElementSibling;
                    const down = btn.querySelector('.icon-down');
                    const up = btn.querySelector('.icon-up');
                    if (next && next.classList.contains('tp-expand-row')) {
                        const isHidden = next.classList.contains('hidden');
                        next.classList.toggle('hidden');
                        if (down && up) { if (isHidden) { down.classList.add('hidden'); up.classList.remove('hidden'); } else { up.classList.add('hidden'); down.classList.remove('hidden'); } }
                        if (isHidden) {
                            const holder = next.querySelector('.tp-details');
                            if (holder && holder.getAttribute('data-loaded') !== '1') {
                                holder.innerHTML = '<div class="text-sm text-gray-500">Loading...</div>';
                                try {
                                    const id = tr.getAttribute('data-id');
                                    const res = await fetch(`{{ url('/admin/taxi-providers') }}/${id}/details`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                                    const html = await res.text();
                                    holder.innerHTML = html;
                                    holder.setAttribute('data-loaded', '1');
                                } catch (e) {
                                    holder.innerHTML = '<div class="text-sm text-red-600">Failed to load.</div>';
                                }
                            }
                        }
                    }
                });
            })();
        </script>
    @endpush
</x-layouts.dashboard>

<x-layouts.dashboard :title="__('Taxi Providers')">
    <div class="flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-200 bg-white p-10 text-center text-sm text-gray-500">
        <p>{{ __('Taxi provider management dashboard will be crafted here.') }}</p>
    </div>
</x-layouts.dashboard>
