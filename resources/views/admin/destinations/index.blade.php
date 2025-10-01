<x-layouts.dashboard :title="__('destinations.Destinations')">
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('destinations.Destinations') }}</h2>
                <p class="text-gray-600 dark:text-gray-400">{{ __('destinations.Manage your destinations and boundaries') }}</p>
            </div>
            <a href="{{ route('admin.destinations.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                {{ __('destinations.Add Destination') }}
            </a>
        </div>

        <form method="GET" class="mb-3 flex items-center gap-2">
            <label class="text-sm text-gray-600 dark:text-gray-300" for="per_page">{{ __('destinations.per page') }}:</label>
            <select id="per_page" name="per_page" class="rounded border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200" onchange="this.form.submit()">
                @foreach([15,25,50,100] as $pp)
                    <option value="{{ $pp }}" @selected((int)request('per_page', 15) === $pp)>{{ $pp }}</option>
                @endforeach
            </select>
        </form>

        <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-900">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                <tr>
                    <th class="px-4 py-3 w-10"></th>
                    <th class="px-4 py-3">{{ __('destinations.Name') }}</th>
                    <th class="px-4 py-3">{{ __('destinations.Type') }}</th>
                    <th class="px-4 py-3">{{ __('destinations.Coordinates') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('destinations.Actions') }}</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800" id="destinations-tbody">
                @foreach(($destinations ?? collect()) as $row)
                    @php($name = is_array($row->name) ? ($row->name[app()->getLocale()] ?? ($row->name['tr'] ?? ($row->name['en'] ?? reset($row->name)))) : $row->name)
                    <tr class="dest-row hover:bg-gray-50 dark:hover:bg-gray-800/40" data-id="{{ $row->id }}" data-name="{{ e($name) }}">
                        <td class="px-4 py-3 align-top">
                            <button type="button" class="dest-expander inline-flex h-8 w-8 items-center justify-center rounded-md border border-gray-200 bg-white text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                                <svg class="icon-down h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                                <svg class="icon-up h-4 w-4 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 15 6-6 6 6"/></svg>
                            </button>
                        </td>
                        <td class="px-4 py-3 align-top">
                            <div class="font-medium text-gray-900 dark:text-white">
                                {{ $name }}
                            </div>
                            @if(!empty($row->description))
                                @php($desc = is_array($row->description) ? ($row->description[app()->getLocale()] ?? ($row->description['tr'] ?? ($row->description['en'] ?? ''))) : $row->description)
                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ Str::limit($desc, 80) }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 align-top">
                            <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-700 dark:bg-blue-900/40 dark:text-blue-200">{{ ucfirst($row->osm_type ?? 'manual') }}</span>
                        </td>
                        <td class="px-4 py-3 align-top text-gray-600 dark:text-gray-300">
                            {{ number_format((float)$row->latitude, 6) }}, {{ number_format((float)$row->longitude, 6) }}
                        </td>
                        <td class="px-4 py-3 align-top text-right">
                            <a href="{{ route('admin.destinations.show', $row->id) }}" class="text-blue-600 hover:text-blue-800">{{ __('destinations.View') }}</a>
                            <span class="mx-2">•</span>
                            <a href="{{ route('admin.destinations.edit', $row->id) }}" class="text-indigo-600 hover:text-indigo-800">{{ __('destinations.Edit') }}</a>
                            <span class="mx-2">•</span>
                            <form action="{{ route('admin.destinations.destroy', $row->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('destinations.Are you sure you want to delete this destination?') }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">{{ __('destinations.Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                    {{-- expand row enjekte edilecek --}}
                @endforeach
                @if(($destinations ?? collect())->isEmpty())
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">{{ __('destinations.No destinations found') }}</td>
                    </tr>
                @endif
                </tbody>
            </table>
        </div>

        @if(isset($destinations) && method_exists($destinations, 'links'))
            <div>{{ $destinations->withQueryString()->links() }}</div>
        @endif
    </div>

    @push('scripts')
        <style>
            .dest-expand-row td { background: #f8fafc; }
            .dest-expand-wrapper { padding: 12px 8px; }
            .dest-map { height: 340px; border-radius: 8px; border: 1px solid #e5e7eb; }
        </style>
        <script>
            window.__DEST_DATA__ = @json(($destinations ?? collect())->items() ?? []);
            window.__DEST_INDEX__ = {};
            (window.__DEST_DATA__ || []).forEach((d, i) => { window.__DEST_INDEX__[String(d.id)] = i; });

            (function(){
                const tbody = document.getElementById('destinations-tbody');
                if (!tbody) return;
                let openId = null;

                function closeOpenExpand() {
                    const openRow = tbody.querySelector('.dest-expand-row');
                    if (openRow) openRow.remove();
                    const toggled = tbody.querySelector('.dest-row.open');
                    if (toggled) toggled.classList.remove('open');
                }

                function toggleIcons(tr, isOpen) {
                    const down = tr.querySelector('.icon-down');
                    const up = tr.querySelector('.icon-up');
                    if (down && up) {
                        if (isOpen) { down.classList.add('hidden'); up.classList.remove('hidden'); }
                        else { up.classList.add('hidden'); down.classList.remove('hidden'); }
                    }
                }

                function toggleExpand(tr) {
                    const id = tr.dataset.id;
                    const name = tr.dataset.name;

                    if (openId && openId !== id) closeOpenExpand();

                    const next = tr.nextElementSibling;
                    const alreadyOpen = next && next.classList.contains('dest-expand-row');
                    if (alreadyOpen) { closeOpenExpand(); toggleIcons(tr, false); openId = null; return; }

                    const idx = window.__DEST_INDEX__[String(id)];
                    const rec = (idx !== undefined) ? window.__DEST_DATA__[idx] : null;
                    const geom = rec && rec.boundary ? rec.boundary : null;

                    const expand = document.createElement('tr');
                    expand.className = 'dest-expand-row';
                    expand.innerHTML = `
                        <td colspan="5">
                            <div class="dest-expand-wrapper">
                                <div class="mb-2 text-sm"><strong>${name}</strong></div>
                                <div id="map-${id}" class="dest-map"></div>
                            </div>
                        </td>`;
                    tr.after(expand);
                    tr.classList.add('open');
                    toggleIcons(tr, true);
                    openId = id;

                    // Leaflet init
                    const map = L.map(`map-${id}`, { preferCanvas: true, scrollWheelZoom: false });
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(map);

                    if (geom && geom.type) {
                        const feature = { type: 'Feature', geometry: geom };
                        const layer = L.geoJSON(feature, { style: { color: '#2563eb', weight: 2, fillOpacity: 0.15 } }).addTo(map);
                        if (layer.getBounds) {
                            const b = layer.getBounds();
                            if (b && b.isValid && b.isValid()) map.fitBounds(b, { padding: [20,20] }); else map.setView([39,35], 6);
                        } else { map.setView([39,35], 6); }
                    } else {
                        map.setView([39,35], 6);
                    }

                    requestAnimationFrame(() => map.invalidateSize());
                    setTimeout(() => map.invalidateSize(), 200);
                }

                // Expand icon click
                tbody.addEventListener('click', (ev) => {
                    const btn = ev.target.closest('.dest-expander');
                    if (!btn) return;
                    const tr = btn.closest('tr.dest-row');
                    if (!tr) return;
                    toggleExpand(tr);
                });

                // Row double click
                tbody.addEventListener('dblclick', (ev) => {
                    const tr = ev.target.closest('tr.dest-row');
                    if (!tr) return;
                    toggleExpand(tr);
                });
            })();
        </script>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    @endpush
</x-layouts.dashboard>
