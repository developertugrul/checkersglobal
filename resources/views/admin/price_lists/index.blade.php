<x-layouts.dashboard :title="__('price_lists.title')">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('price_lists.title') }}</h1>
        <button type="button" data-modal-target="pl-create" data-modal-toggle="pl-create" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('price_lists.actions.create') }}</button>
    </div>

    <div class="bg-white rounded-lg shadow p-4 dark:bg-gray-900 dark:border dark:border-gray-700">
        <form method="get" class="grid grid-cols-1 md:grid-cols-5 gap-3 mb-4">
            <div class="md:col-span-2">
                <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">{{ __('price_lists.filters.search') }}</label>
                <input type="text" name="q" value="{{ request('q') }}" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" placeholder="{{ __('price_lists.filters.search_placeholder') }}">
            </div>
            <div>
                <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">{{ __('price_lists.filters.round_trip') }}</label>
                <select name="is_round_trip" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                    <option value="">—</option>
                    <option value="1" @selected(request('is_round_trip')==='1')>{{ __('price_lists.labels.round_trip') }}</option>
                    <option value="0" @selected(request('is_round_trip')==='0')>{{ __('price_lists.labels.one_way') }}</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">{{ __('reservation.filters.per_page') }}</label>
                <select name="per_page" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                    @foreach([10,20,50,100] as $pp)
                        <option value="{{ $pp }}" @selected((int)request('per_page', 20)===$pp)>{{ $pp }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg">{{ __('reservation.actions.filter') }}</button>
            </div>
        </form>

        <div class="overflow-x-auto" x-data="{ editable: false }">
            <div class="flex items-center justify-between mb-2">
                <div class="text-sm text-gray-600 dark:text-gray-300">{{ __('price_lists.labels.one_way') }} / {{ __('price_lists.labels.round_trip') }}</div>
                <div class="flex items-center gap-2">
                    <button type="button" class="px-3 py-1 rounded bg-gray-700 text-white text-xs" @click="editable = !editable">{{ __('price_lists.actions.edit') }}</button>
                    <button type="button" id="pl-bulk-save" class="px-3 py-1 rounded bg-green-600 text-white text-xs">{{ __('dashboard.save') }}</button>
                </div>
            </div>
            <table class="min-w-full text-left">
                <thead>
                <tr>
                    <th class="py-2 px-3 w-10"></th>
                    <th class="py-2 px-3">{{ __('price_lists.table.route') }}</th>
                    @foreach($vehicleTypes as $vt)
                        <th class="py-2 px-3 text-xs">{{ $vt->getTranslation('name', app()->getLocale()) }}</th>
                    @endforeach
                </tr>
                </thead>
                <tbody id="pl-tbody">
                @foreach($routes as $row)
                <tr class="border-t hover:bg-gray-50 dark:hover:bg-gray-800/40" data-id="{{ $row->id }}">
                        <td class="py-2 px-3 align-top">
                            <button type="button" class="pl-expander inline-flex h-8 w-8 items-center justify-center rounded-md border border-gray-200 bg-white text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                                <svg class="icon-down h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                                <svg class="icon-up h-4 w-4 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 15 6-6 6 6"/></svg>
                            </button>
                        </td>
                        <td class="py-2 px-3 align-top text-sm">
                            @php($fromFull = $destNameMap[$row->from_location_id] ?? '')
                            @php($toFull = $destNameMap[$row->to_location_id] ?? '')
                            <span title="{{ $fromFull }}">{{ \Illuminate\Support\Str::limit($fromFull, 17, '…') }}</span>
                            →
                            <span title="{{ $toFull }}">{{ \Illuminate\Support\Str::limit($toFull, 17, '…') }}</span>
                        </td>
                        @foreach($vehicleTypes as $vt)
                            @php($cell = \App\Models\Destination\PriceLists::where('from_location_id',$row->from_location_id)->where('to_location_id',$row->to_location_id)->where('vehicle_type_id',$vt->id)->where('is_round_trip',$row->is_round_trip)->latest()->first())
                            <td class="py-2 px-3 align-top">
                                @if($cell)
                                    <div class="flex flex-col gap-1 w-full">
                                        <label class="flex items-center gap-1 text-[10px] text-gray-600 dark:text-gray-300">
                                            <span class="font-semibold">A:</span>
                                            <input type="number" step="0.01" data-field="tourism_agency_price" data-from="{{ $row->from_location_id }}" data-to="{{ $row->to_location_id }}" data-vt="{{ $vt->id }}" data-rt="{{ (int)$row->is_round_trip }}" class="w-full border rounded p-1 text-xs dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ $cell->tourism_agency_price }}" :disabled="!editable">
                                        </label>
                                        <label class="flex items-center gap-1 text-[10px] text-gray-600 dark:text-gray-300">
                                            <span class="font-semibold">T:</span>
                                            <input type="number" step="0.01" data-field="taxi_provider_price" data-from="{{ $row->from_location_id }}" data-to="{{ $row->to_location_id }}" data-vt="{{ $vt->id }}" data-rt="{{ (int)$row->is_round_trip }}" class="w-full border rounded p-1 text-xs dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ $cell->taxi_provider_price }}" :disabled="!editable">
                                        </label>
                                    </div>
                                @else
                                    <button type="button" class="pl-create-one px-2 py-1 text-xs rounded bg-green-600 text-white" data-from="{{ $row->from_location_id }}" data-to="{{ $row->to_location_id }}" data-vt="{{ $vt->id }}" data-rt="{{ (int)$row->is_round_trip }}">{{ __('price_lists.actions.create_price') }}</button>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    <tr class="pl-expand-row hidden bg-gray-50 dark:bg-gray-800/30">
                        <td colspan="{{ 2 + $vehicleTypes->count() }}" class="px-3 py-3">
                            <div class="pl-details" data-loaded="0"></div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $rows->links() }}</div>
    </div>

    <!-- Create Modal -->
    <div id="pl-create" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-2xl max-h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-900 dark:border dark:border-gray-700">
                <div class="flex items-center justify-between p-4 border-b rounded-t dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('price_lists.modal.title') }}</h3>
                    <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-700 dark:hover:text-white" data-modal-hide="pl-create">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <form action="{{ route('admin.price-list.store') }}" method="post" enctype="multipart/form-data" class="p-4 space-y-4" x-data="{ lang: 'tr' }">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('price_lists.fields.from_location') }}</label>
                            <input type="number" name="from_location_id" required class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('price_lists.fields.to_location') }}</label>
                            <input type="number" name="to_location_id" required class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                        </div>
                        <div class="flex items-end gap-3">
                            <label class="inline-flex items-center space-x-2 text-gray-700 dark:text-gray-300"><input type="checkbox" name="is_round_trip" value="1"> <span>{{ __('price_lists.labels.round_trip') }}</span></label>
                            <div class="flex-1">
                                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('price_lists.fields.waiting_minutes') }}</label>
                                <input type="number" name="waiting_minutes" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('price_lists.fields.image') }}</label>
                            <input type="file" name="image" accept="image/*" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                        </div>
                        <div class="md:col-span-2">
                            <div class="border-b mb-2">
                                <nav class="flex gap-2">
                                    @foreach(['tr','en','ru'] as $loc)
                                        <button type="button" class="py-1 px-2 text-xs text-gray-700 dark:text-gray-300" :class="{ 'border-b-2 border-blue-600 font-semibold': lang==='{{ $loc }}' }" @click.prevent="lang='{{ $loc }}'">{{ strtoupper($loc) }}</button>
                                    @endforeach
                                </nav>
                            </div>
                            @foreach(['tr','en','ru'] as $loc)
                                <div x-show="lang==='{{ $loc }}'">
                                    <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('price_lists.fields.voucher_note') }} ({{ strtoupper($loc) }})</label>
                                    <textarea name="voucher_note[{{ $loc }}]" rows="3" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200"></textarea>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('dashboard.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            (function(){
                const tbody = document.getElementById('pl-tbody');
                if (!tbody) return;
                const detailsUrlTemplate = @json(route('admin.price-list.details', ['id' => '__ID__']));
                tbody.addEventListener('click', async function(ev){
                    const btn = ev.target.closest('.pl-expander');
                    if (btn) {
                        const tr = btn.closest('tr');
                        const next = tr.nextElementSibling;
                        const down = btn.querySelector('.icon-down');
                        const up = btn.querySelector('.icon-up');
                        const isHidden = next.classList.contains('hidden');
                        next.classList.toggle('hidden');
                        if (down && up) { if (isHidden) { down.classList.add('hidden'); up.classList.remove('hidden'); } else { up.classList.add('hidden'); down.classList.remove('hidden'); } }
                        if (isHidden) {
                            const holder = next.querySelector('.pl-details');
                            if (holder && holder.getAttribute('data-loaded') !== '1') {
                                holder.innerHTML = '<div class="text-sm text-gray-500">Loading...</div>';
                                try {
                                    const id = tr.getAttribute('data-id');
                                    const detailsUrl = detailsUrlTemplate.replace('__ID__', id);
                                    const res = await fetch(detailsUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                                    const html = await res.text();
                                    holder.innerHTML = html;
                                    holder.setAttribute('data-loaded', '1');
                                } catch (e) { holder.innerHTML = '<div class="text-sm text-red-600">Failed to load.</div>'; }
                            }
                        }
                    }

                    // bulk save button
                    const bulkBtn = document.getElementById('pl-bulk-save');
                    if (bulkBtn && ev.target === bulkBtn) {
                        return;
                    }

                    const createOne = ev.target.closest('.pl-create-one');
                    if (createOne) {
                        const payload = [{
                            from_location_id: createOne.dataset.from,
                            to_location_id: createOne.dataset.to,
                            vehicle_type_id: createOne.dataset.vt,
                            tourism_agency_price: 0,
                            taxi_provider_price: 0,
                            is_round_trip: createOne.dataset.rt === '1'
                        }];
                        await fetch(`{{ route('admin.price-list.bulk') }}`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ prices: payload })
                        });
                        location.reload();
                    }

                    document.getElementById('pl-bulk-save')?.addEventListener('click', async function(){
                        const inputs = Array.from(document.querySelectorAll('input[type="number"][data-field]'));
                        const map = new Map();
                        inputs.forEach(i => {
                            const key = `${i.dataset.from}-${i.dataset.to}-${i.dataset.vt}`;
                            const obj = map.get(key) || {
                                from_location_id: i.dataset.from,
                                to_location_id: i.dataset.to,
                                vehicle_type_id: i.dataset.vt,
                                is_round_trip: i.dataset.rt === '1',
                            };
                            obj[i.dataset.field] = i.value;
                            map.set(key, obj);
                        });
                        const payload = Array.from(map.values());
                        await fetch(`{{ route('admin.price-list.bulk') }}`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ prices: payload })
                        });
                    });
                });
            })();
        </script>
    @endpush
</x-layouts.dashboard>


