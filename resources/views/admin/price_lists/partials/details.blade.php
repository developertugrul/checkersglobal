<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="rounded border border-gray-200 p-3 dark:border-gray-700">
        <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('price_lists.details.title') }}</h4>
        <ul class="text-sm text-gray-600 dark:text-gray-300 space-y-1">
            <li>{{ $pl->fromLocation?->getDisplayName(app()->getLocale()) }} → {{ $pl->toLocation?->getDisplayName(app()->getLocale()) }}</li>
            <li>{{ $pl->vehicleType?->getTranslation('name', app()->getLocale()) }}</li>
            <li>{{ $pl->is_round_trip ? __('price_lists.labels.round_trip') : __('price_lists.labels.one_way') }}</li>
            <li>{{ __('price_lists.fields.waiting_minutes') }}: {{ $pl->waiting_minutes }}</li>
        </ul>
    </div>
    <div class="rounded border border-gray-200 p-3 dark:border-gray-700 md:col-span-2">
        <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('price_lists.details.edit_meta') }}</h4>
        <form action="{{ route('admin.price-list.meta', $pl->id) }}" method="post" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-3" x-data="{ vtab: 'tr' }">
            @csrf
            <label class="inline-flex items-center space-x-2 text-gray-700 dark:text-gray-300"><input type="checkbox" name="is_round_trip" value="1" @checked($pl->is_round_trip)> <span>{{ __('price_lists.labels.round_trip') }}</span></label>
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('price_lists.fields.waiting_minutes') }}</label>
                <input type="number" name="waiting_minutes" value="{{ $pl->waiting_minutes }}" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('price_lists.fields.image') }}</label>
                <input type="file" name="image" accept="image/*" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
            </div>
            <div class="md:col-span-3">
                <div class="border-b mb-2">
                    <nav class="flex gap-2">
                        @foreach(['tr','en','ru'] as $loc)
                            <button type="button" class="py-1 px-2 text-xs text-gray-700 dark:text-gray-300" :class="{ 'border-b-2 border-blue-600 font-semibold': vtab==='{{ $loc }}' }" @click.prevent="vtab='{{ $loc }}'">{{ strtoupper($loc) }}</button>
                        @endforeach
                    </nav>
                </div>
                @foreach(['tr','en','ru'] as $loc)
                    <div x-show="vtab==='{{ $loc }}'">
                        <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('price_lists.fields.voucher_note') }} ({{ strtoupper($loc) }})</label>
                        <textarea name="voucher_note[{{ $loc }}]" rows="3" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">{{ is_array($pl->voucher_note) ? ($pl->voucher_note[$loc] ?? '') : ($pl->voucher_note ?? '') }}</textarea>
                    </div>
                @endforeach
            </div>
            <div class="md:col-span-3 flex justify-end">
                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('dashboard.save') }}</button>
            </div>
        </form>
    </div>
</div>

<div class="mt-4 grid grid-cols-1 gap-4">
    <div class="rounded border border-gray-200 p-3 dark:border-gray-700">
        <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('reservation.details.map_route') }}</h4>
        <div id="pl-map-{{ $pl->id }}" class="h-72 w-full rounded"></div>
    </div>
</div>

@push('scripts')
    <script>
        (function(){
            const mid = 'pl-map-{{ $pl->id }}';
            const from = @json(optional($pl->fromLocation)->boundary ?? null);
            const to = @json(optional($pl->toLocation)->boundary ?? null);
            if (!window.L || (!from && !to)) return;
            const map = L.map(mid).setView([39, 35], 5);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
            const layers = [];
            try {
                if (from) {
                    const f = L.geoJSON(JSON.parse(from));
                    f.addTo(map);
                    layers.push(f);
                }
                if (to) {
                    const t = L.geoJSON(JSON.parse(to));
                    t.addTo(map);
                    layers.push(t);
                }
                if (layers.length) {
                    const group = L.featureGroup(layers);
                    map.fitBounds(group.getBounds().pad(0.2));
                }
            } catch (e) {}
        })();
    </script>
@endpush


