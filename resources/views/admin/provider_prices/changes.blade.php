<x-layouts.dashboard :title="[__('provider_prices.title')]"><div class="grid gap-4">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold">{{ __('provider_prices.title') }} — {{ __('provider_prices.last_3_days') }}</h2>
        <div class="flex items-center gap-2">
            <form method="get" class="flex items-center gap-2">
                <input type="text" name="q" value="{{ request('q') }}" class="w-48 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900" placeholder="{{ __('provider_prices.search_provider') }}" />
                <select name="provider_id" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900">
                    <option value="">{{ __('provider_prices.all_providers') }}</option>
                    @foreach($providers as $prov)
                        <option value="{{ $prov->id }}" @selected((int)request('provider_id')===$prov->id)>{{ $prov->name }}</option>
                    @endforeach
                </select>
                <select name="is_round_trip" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900">
                    <option value="">—</option>
                    <option value="1" @selected(request('is_round_trip')==='1')>{{ __('price_lists.labels.round_trip') }}</option>
                    <option value="0" @selected(request('is_round_trip')==='0')>{{ __('price_lists.labels.one_way') }}</option>
                </select>
                <select name="per_page" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900">
                    @foreach([10,20,50,100] as $pp)
                        <option value="{{ $pp }}" @selected((int)request('per_page',20)===$pp)>{{ $pp }}</option>
                    @endforeach
                </select>
                <button class="rounded-lg border border-gray-200 px-3 py-2 text-sm hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800">{{ __('reservation.actions.filter') }}</button>
            </form>
            <button type="button" id="admin-provider-bulk-save" class="rounded-lg bg-green-600 px-3 py-2 text-sm text-white hover:bg-green-700">{{ __('dashboard.save') }}</button>
        </div>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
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
                <tbody id="admin-provider-pl-tbody">
                @foreach($rows as $row)
                    <tr class="border-t hover:bg-gray-50 dark:hover:bg-gray-800/40" data-from="{{ $row->from_location_id }}" data-to="{{ $row->to_location_id }}" data-rt="{{ (int)$row->is_round_trip }}">
                        <td class="py-2 px-3 align-top">
                            <button type="button" class="pl-expander inline-flex h-8 w-8 items-center justify-center rounded-md border border-gray-200 bg-white text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                                <svg class="icon-down h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                                <svg class="icon-up h-4 w-4 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 15 6-6 6 6"/></svg>
                            </button>
                        </td>
                        <td class="py-2 px-3 align-top text-sm">{{ optional(\App\Models\Destination\Destinations::find($row->from_location_id))->getNameInLanguage() }} → {{ optional(\App\Models\Destination\Destinations::find($row->to_location_id))->getNameInLanguage() }}</td>
                        @foreach($vehicleTypes as $vt)
                            @php($providerCell = \App\Models\Taxi\TaxiProviderPrice::with('taxiProvider')->where('from_location_id',$row->from_location_id)->where('to_location_id',$row->to_location_id)->where('vehicle_type_id',$vt->id)->where('is_round_trip',$row->is_round_trip)->orderByDesc('updated_at')->first())
                            @php($defaultCell = \App\Models\Destination\PriceLists::where('from_location_id',$row->from_location_id)->where('to_location_id',$row->to_location_id)->where('vehicle_type_id',$vt->id)->where('is_round_trip',$row->is_round_trip)->latest()->first())
                            <td class="py-2 px-3 align-top">
                                <div class="flex flex-col gap-1 w-full">
                                    <div class="flex items-center gap-1 text-[10px] text-gray-600 dark:text-gray-300">
                                        <span class="font-semibold">T:</span>
                                        <span class="text-xs">{{ $providerCell?->price ? ($providerCell->price.' '.$providerCell->currency) : '-' }}</span>
                                        @if($providerCell?->taxiProvider)
                                            <span class="ml-1 inline-flex items-center rounded bg-gray-100 px-1.5 py-0.5 text-[10px] text-gray-700 dark:bg-gray-800 dark:text-gray-200">{{ $providerCell->taxiProvider->name }}</span>
                                        @endif
                                    </div>
                                    <label class="flex items-center gap-1 text-[10px] text-gray-600 dark:text-gray-300">
                                        <span class="font-semibold">CA:</span>
                                        <input type="number" step="0.01" data-field="tourism_agency_price" data-from="{{ $row->from_location_id }}" data-to="{{ $row->to_location_id }}" data-vt="{{ $vt->id }}" data-rt="{{ (int)$row->is_round_trip }}" class="w-full border rounded p-1 text-xs dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ $defaultCell?->tourism_agency_price ?? 0 }}">
                                    </label>
                                    <label class="flex items-center gap-1 text-[10px] text-gray-600 dark:text-gray-300">
                                        <span class="font-semibold">CT:</span>
                                        <input type="number" step="0.01" data-field="taxi_provider_price" data-from="{{ $row->from_location_id }}" data-to="{{ $row->to_location_id }}" data-vt="{{ $vt->id }}" data-rt="{{ (int)$row->is_round_trip }}" class="w-full border rounded p-1 text-xs dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ $defaultCell?->taxi_provider_price ?? 0 }}">
                                    </label>
                                </div>
                            </td>
                        @endforeach
                    </tr>
                    <tr class="pl-expand-row hidden bg-gray-50 dark:bg-gray-800/30">
                        <td colspan="{{ 2 + $vehicleTypes->count() }}" class="px-3 py-3">
                            <div class="text-xs text-gray-500">{{ __('price_lists.labels.one_way') }} / {{ __('price_lists.labels.round_trip') }}</div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $rows->links() }}</div>
    </div>
</div>

@push('scripts')
<script>
    (function(){
        const tbody = document.getElementById('admin-provider-pl-tbody');
        if (!tbody) return;
        document.getElementById('admin-provider-bulk-save')?.addEventListener('click', async function(){
            const inputs = Array.from(document.querySelectorAll('#admin-provider-pl-tbody input[type="number"]'));
            const map = new Map();
            inputs.forEach(i => {
                const key = `${i.dataset.from}-${i.dataset.to}-${i.dataset.vt}-${i.dataset.rt}`;
                const obj = map.get(key) || {
                    from_location_id: i.dataset.from,
                    to_location_id: i.dataset.to,
                    vehicle_type_id: i.dataset.vt,
                    is_round_trip: i.dataset.rt === '1'
                };
                obj[i.dataset.field] = i.value;
                map.set(key, obj);
            });
            const payload = Array.from(map.values());
            await fetch(`{{ route('admin.provider-prices.bulk') }}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ prices: payload })
            });
        });

        tbody.addEventListener('click', function(ev){
            const btn = ev.target.closest('.pl-expander');
            if (!btn) return;
            const tr = btn.closest('tr');
            const next = tr.nextElementSibling;
            const down = btn.querySelector('.icon-down');
            const up = btn.querySelector('.icon-up');
            const isHidden = next.classList.contains('hidden');
            next.classList.toggle('hidden');
            if (down && up) { if (isHidden) { down.classList.add('hidden'); up.classList.remove('hidden'); } else { up.classList.add('hidden'); down.classList.remove('hidden'); } }
        });
    })();
</script>
@endpush
</x-layouts.dashboard>


