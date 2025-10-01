<x-layouts.dashboard :title="__('reservation.title')">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('reservation.title') }} — {{ $res->unique_id }}</h1>
        <a href="{{ route('admin.reservations.index') }}" class="inline-flex items-center rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">← {{ __('dashboard.back') }}</a>
    </div>

    @include('admin.reservations.partials.details', ['res' => $res, 'route' => $route])

    <div class="mt-4">
        <div class="rounded border border-gray-200 p-3 dark:border-gray-700">
            <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('reservation.details.links') }}</h4>
            <div class="flex flex-wrap gap-2">
                @if($res->parentReservation)
                    <a class="inline-flex items-center rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200" href="{{ route('admin.reservations.show', $res->parentReservation->id) }}">↑ Parent: {{ $res->parentReservation->unique_id }}</a>
                @endif
                @foreach($res->childReservations as $child)
                    <a class="inline-flex items-center rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200" href="{{ route('admin.reservations.show', $child->id) }}">↓ Child: {{ $child->unique_id }}</a>
                @endforeach
            </div>
        </div>
    </div>

</x-layouts.dashboard>

@push('scripts')
    <script>
        (function(){
            function ensureLeafletAssets() {
                if (!document.getElementById('leaflet-css')) {
                    const link = document.createElement('link');
                    link.id = 'leaflet-css';
                    link.rel = 'stylesheet';
                    link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                    document.head.appendChild(link);
                }
                if (!window.L && !document.getElementById('leaflet-js')) {
                    const script = document.createElement('script');
                    script.id = 'leaflet-js';
                    script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                    document.body.appendChild(script);
                }
            }
            function decodePolyline(str) {
                let index = 0, lat = 0, lng = 0, coordinates = [];
                const len = str.length;
                while (index < len) {
                    let b, shift = 0, result = 0;
                    do { b = str.charCodeAt(index++) - 63; result |= (b & 0x1f) << shift; shift += 5; } while (b >= 0x20);
                    const dlat = ((result & 1) ? ~(result >> 1) : (result >> 1));
                    lat += dlat;
                    shift = 0; result = 0;
                    do { b = str.charCodeAt(index++) - 63; result |= (b & 0x1f) << shift; shift += 5; } while (b >= 0x20);
                    const dlng = ((result & 1) ? ~(result >> 1) : (result >> 1));
                    lng += dlng;
                    coordinates.push([(lat / 1e5), (lng / 1e5)]);
                }
                return coordinates;
            }
            function initMap(container){
                if (!container) return;
                const lat1 = parseFloat(container.getAttribute('data-pick-lat'));
                const lng1 = parseFloat(container.getAttribute('data-pick-lng'));
                const lat2 = parseFloat(container.getAttribute('data-drop-lat'));
                const lng2 = parseFloat(container.getAttribute('data-drop-lng'));
                const encoded = container.getAttribute('data-polyline') || '';
                if (isNaN(lat1) || isNaN(lng1) || isNaN(lat2) || isNaN(lng2)) return;
                const tryInit = () => {
                    if (!window.L) { setTimeout(tryInit, 100); return; }
                    const map = L.map(container.id).setView([lat1, lng1], 10);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
                    const m1 = L.marker([lat1, lng1]).addTo(map).bindPopup('Pickup');
                    const m2 = L.marker([lat2, lng2]).addTo(map).bindPopup('Dropoff');
                    const layers = [m1, m2];
                    if (encoded && encoded.length > 0) {
                        try {
                            const coords = decodePolyline(encoded);
                            if (coords && coords.length > 1) {
                                const line = L.polyline(coords, { color: '#2563eb', weight: 4, opacity: 0.9 }).addTo(map);
                                layers.push(line);
                            }
                        } catch(e) {}
                    }
                    const group = L.featureGroup(layers);
                    map.fitBounds(group.getBounds().pad(0.2));
                };
                tryInit();
            }
            ensureLeafletAssets();
            const mapDiv = document.querySelector("[id^='res-map-']");
            if (mapDiv) initMap(mapDiv);
        })();
    </script>
@endpush


