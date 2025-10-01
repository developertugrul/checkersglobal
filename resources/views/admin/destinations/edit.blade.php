<x-layouts.dashboard :title="__('destinations.Edit Destination')">
    <form method="POST" action="{{ route('admin.destinations.update', $destination->id) }}" class="space-y-6">
        @csrf
        @method('PUT')
        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-900">
            <h3 class="mb-3 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('destinations.Basic Information') }}</h3>
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('destinations.Destination Name') }}</label>
                    <input type="text" name="name" value="{{ $destination->getNameInLanguage(app()->getLocale()) }}" class="w-full rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200" required>
                </div>
                <div class="relative">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('destinations.Search from Nominatim') }}</label>
                    <input type="text" id="nominatim-input" name="search_query" class="w-full rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200" placeholder="{{ __('destinations.e.g., Istanbul, Turkey') }}" autocomplete="off">
                    <div id="nominatim-list" class="absolute z-50 mt-1 hidden w-full rounded-lg border border-gray-200 bg-white text-sm shadow-lg dark:border-gray-700 dark:bg-gray-900"></div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('destinations.Or Enter GeoJSON Manually') }}</label>
                    <textarea name="geojson" rows="6" class="w-full rounded border-gray-300 font-mono text-xs dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">{{ $featureCollectionJson ?? '' }}</textarea>
                    <input type="hidden" name="place_data" id="place_data">
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('destinations.Boundary Preview') }}</label>
                    <div id="edit-boundary-map" class="h-72 w-full rounded border border-gray-200 dark:border-gray-700"></div>
                </div>
            </div>
        </div>
        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.destinations.show', $destination->id) }}" class="rounded border border-gray-300 px-4 py-2 text-gray-700 dark:border-gray-600 dark:text-gray-200">{{ __('destinations.View') }}</a>
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white">{{ __('destinations.Update') }}</button>
        </div>
    </form>

    @push('scripts')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script>
            (function(){
                const map = L.map('edit-boundary-map', { scrollWheelZoom: false });
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
                let _geomLayer = null;
                const initialGeom = @json($boundaryGeoJson);
                if (initialGeom) { _geomLayer = L.geoJSON(initialGeom, { style: { color: '#2563eb', weight: 2, fillOpacity: .15 } }).addTo(map); map.fitBounds(_geomLayer.getBounds(), { padding: [20,20] }); } else { map.setView([39,35], 6); }

                function draw(g){
                    try {
                        if (_geomLayer) { map.removeLayer(_geomLayer); _geomLayer = null; }
                        let payload = g;
                        if (g && g.type && (g.type==='Polygon' || g.type==='MultiPolygon' || g.type==='LineString' || g.type==='Point')) {
                            payload = { type:'Feature', geometry: g };
                        }
                        _geomLayer = L.geoJSON(payload, { style: { color: '#2563eb', weight: 2, fillOpacity: .15 } }).addTo(map);
                        if (_geomLayer.getBounds) { const b = _geomLayer.getBounds(); if (b && b.isValid && b.isValid()) map.fitBounds(b, { padding:[20,20] }); }
                        requestAnimationFrame(()=> map.invalidateSize()); setTimeout(()=> map.invalidateSize(),150);
                    } catch(e) { console.warn('draw failed', e); }
                }

                function draw(g){
                    try {
                        map.eachLayer(l => { if (l instanceof L.GeoJSON) map.removeLayer(l); });
                        const layer = L.geoJSON(g, { style: { color: '#2563eb', weight: 2, fillOpacity: .15 } }).addTo(map);
                        map.fitBounds(layer.getBounds(), { padding: [20,20] });
                    } catch(e) { console.warn(e); }
                }

                const input = document.getElementById('nominatim-input');
                const list  = document.getElementById('nominatim-list');
                let timer;
                const endpoint = '{{ route('admin.destinations.nominatim') }}';
                input.addEventListener('input', function(){
                    const q = this.value.trim();
                    clearTimeout(timer);
                    if (q.length < 3) { list.innerHTML=''; list.classList.add('hidden'); return; }
                    timer = setTimeout(async () => {
                        try {
                            const url = endpoint + '?format=json&polygon_geojson=1&limit=5&addressdetails=1&q=' + encodeURIComponent(q);
                            const res = await fetch(url, { headers: { 'Accept':'application/json' } });
                            const data = await res.json();
                            if (!Array.isArray(data) || data.length === 0) { list.innerHTML=''; list.classList.add('hidden'); return; }
                            list.innerHTML = data.map((r,i)=>`<button type=\"button\" data-idx=\"${i}\" class=\"block w-full text-left px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 ${i?'' : 'rounded-t-lg'}\">${r.display_name}</button>`).join('');
                            list.classList.remove('hidden');
                            list.querySelectorAll('button[data-idx]').forEach(btn=>{
                                btn.addEventListener('click', ()=>{
                                    const idx = parseInt(btn.dataset.idx,10);
                                    const r = data[idx];
                                    input.value = r.display_name;
                                    list.innerHTML=''; list.classList.add('hidden');
                                        try {
                                            if (r && r.geojson && (r.geojson.type==='Polygon' || r.geojson.type==='MultiPolygon')) {
                                                const fc = { type: 'FeatureCollection', features: [{ type:'Feature', geometry: r.geojson }] };
                                                document.querySelector('textarea[name=\"geojson\"]').value = JSON.stringify(fc);
                                                const hidden = document.getElementById('place_data');
                                                if (hidden) hidden.value = JSON.stringify({ success:true, data: { display_name: r.display_name, lat: r.lat, lon: r.lon, osm_id: r.osm_id, osm_type: r.osm_type, geometry: r.geojson } });
                                                draw({ type:'Feature', geometry: r.geojson });
                                            }
                                        } catch(e) { console.warn(e); }
                                });
                            });
                        } catch(e) { list.innerHTML=''; list.classList.add('hidden'); }
                    }, 250);
                });
            })();
        </script>
    @endpush
</x-layouts.dashboard>
