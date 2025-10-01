<x-layouts.dashboard :title="__('reservation.title')">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('reservation.title') }}</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-4 dark:bg-gray-900 dark:border dark:border-gray-700">
        <form method="get" class="grid grid-cols-1 md:grid-cols-7 gap-3 mb-4">
            <div>
                <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">{{ __('reservation.filters.status') }}</label>
                <select name="status" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                    <option value="">{{ __('reservation.labels.all') }}</option>
                    <option value="pending" @selected(request('status')==='pending')>{{ __('reservation.labels.pending') }}</option>
                    <option value="confirmed" @selected(request('status')==='confirmed')>{{ __('reservation.labels.confirmed') }}</option>
                    <option value="completed" @selected(request('status')==='completed')>{{ __('reservation.labels.completed') }}</option>
                    <option value="cancelled" @selected(request('status')==='cancelled')>{{ __('reservation.labels.cancelled') }}</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">{{ __('reservation.filters.payment_status') }}</label>
                <select name="payment_status" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                    <option value="">{{ __('reservation.labels.paid_default') }}</option>
                    <option value="paid" @selected(request('payment_status')==='paid')>{{ __('reservation.labels.paid') }}</option>
                    <option value="pending" @selected(request('payment_status')==='pending')>{{ __('reservation.labels.pending_payment') }}</option>
                </select>
            </div>
            <label class="inline-flex items-center space-x-2 mt-6"><input type="checkbox" name="has_cancel_request" value="1" @checked(request('has_cancel_request'))> <span class="text-sm text-gray-700 dark:text-gray-300">{{ __('reservation.filters.cancel_requests') }}</span></label>
            <label class="inline-flex items-center space-x-2 mt-6"><input type="checkbox" name="has_flight" value="1" @checked(request('has_flight'))> <span class="text-sm text-gray-700 dark:text-gray-300">{{ __('reservation.filters.flight_info') }}</span></label>
            <div>
                <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">{{ __('reservation.filters.per_page') }}</label>
                <select name="per_page" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                    @foreach([10,20,50,100] as $pp)
                        <option value="{{ $pp }}" @selected((int)request('per_page', 20)===$pp)>{{ $pp }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">Linked</label>
                <select name="has_parent" class="w-full border rounded p-2 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                    <option value="">—</option>
                    <option value="1" @selected(request('has_parent')==='1')>Return Legs</option>
                    <option value="0" @selected(request('has_parent')==='0')>Outbound Only</option>
                </select>
            </div>
            <div class="flex items-end">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg">{{ __('reservation.actions.filter') }}</button>
            </div>
        </form>

        <table class="min-w-full text-left">
            <thead>
            <tr>
                <th class="py-2 px-3 w-10"></th>
                <th class="py-2 px-3">{{ __('reservation.table.code') }}</th>
                <th class="py-2 px-3">{{ __('reservation.table.route') }}</th>
                <th class="py-2 px-3">{{ __('reservation.table.customer_agency') }}</th>
                <th class="py-2 px-3">{{ __('reservation.table.total') }}</th>
                <th class="py-2 px-3">{{ __('reservation.table.assigned') }}</th>
                <th class="py-2 px-3">{{ __('reservation.table.driver') }}</th>
                <th class="py-2 px-3">{{ __('reservation.table.payment') }}</th>
                <th class="py-2 px-3 w-24"></th>
            </tr>
            </thead>
            <tbody id="res-tbody">
            @foreach($reservations as $r)
                <tr class="border-t hover:bg-gray-50 dark:hover:bg-gray-800/40" data-id="{{ $r->id }}">
                    <td class="py-2 px-3 align-top">
                        <button type="button" class="res-expander inline-flex h-8 w-8 items-center justify-center rounded-md border border-gray-200 bg-white text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                            <svg class="icon-down h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                            <svg class="icon-up h-4 w-4 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 15 6-6 6 6"/></svg>
                        </button>
                    </td>
                    <td class="py-2 px-3 align-top font-medium">{{ $r->unique_id }}</td>
                    <td class="py-2 px-3 align-top">{{ $r->pickup_address }} → {{ $r->dropoff_address }}</td>
                    <td class="py-2 px-3 align-top">
                        @if($r->agency)
                            {{ __('reservation.labels.agency') }}: {{ $r->agency?->name }}
                        @else
                            {{ __('reservation.labels.customer') }}: {{ $r->user?->name }}
                        @endif
                    </td>
                    <td class="py-2 px-3 align-top">{{ $r->total_price }} {{ $r->currency }}</td>
                    <td class="py-2 px-3 align-top">
                        @if($r->taxiProvider)
                            {{ __('reservation.labels.taxi_provider') }}: {{ $r->taxiProvider?->name }}
                        @elseif($r->vehicle)
                            {{ __('reservation.labels.our_vehicle') }}: #{{ $r->vehicle?->id }}
                        @else
                            —
                        @endif
                    </td>
                    <td class="py-2 px-3 align-top">{{ $r->driver?->name ?? '—' }}</td>
                    <td class="py-2 px-3 align-top">
                        <span class="inline-flex items-center rounded px-2 py-0.5 text-xs font-medium {{ $r->isPaid() ? 'bg-green-200 dark:bg-green-700 text-green-800 dark:text-green-300' : 'bg-yellow-200 dark:bg-yellow-700 text-yellow-800 dark:text-yellow-300' }}">{{ $r->isPaid() ? __('reservation.labels.paid') : __('reservation.labels.pending_payment') }}</span>
                    </td>
                    <td class="py-2 px-3 align-top">
                        <a href="{{ route('admin.reservations.show', $r->id) }}" class="inline-flex items-center rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                            {{ __('dashboard.details') }}
                        </a>
                    </td>
                </tr>
                <tr class="res-expand-row hidden bg-gray-50 dark:bg-gray-800/30">
                    <td colspan="9" class="px-3 py-3">
                        <div class="res-details" data-loaded="0">
                            <div id="res-map-{{ $r->id }}" class="h-48 w-full rounded-lg" data-pick-lat="{{ $r->pickup_latitude }}" data-pick-lng="{{ $r->pickup_longitude }}" data-drop-lat="{{ $r->dropoff_latitude }}" data-drop-lng="{{ $r->dropoff_longitude }}"></div>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $reservations->links() }}</div>
    </div>

    @push('scripts')
        <script>
            (function(){
                const tbody = document.getElementById('res-tbody');
                if (!tbody) return;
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
                    // Simple polyline decoder (Google Encoded Polyline Algorithm)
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
                tbody.addEventListener('click', async function(ev){
                    const btn = ev.target.closest('.res-expander');
                    if (!btn) return;
                    const tr = btn.closest('tr');
                    const next = tr.nextElementSibling;
                    const down = btn.querySelector('.icon-down');
                    const up = btn.querySelector('.icon-up');
                    if (next && next.classList.contains('res-expand-row')) {
                        const isHidden = next.classList.contains('hidden');
                        next.classList.toggle('hidden');
                        if (down && up) { if (isHidden) { down.classList.add('hidden'); up.classList.remove('hidden'); } else { up.classList.add('hidden'); down.classList.remove('hidden'); } }
                        if (isHidden) {
                            const holder = next.querySelector('.res-details');
                            if (holder && holder.getAttribute('data-loaded') !== '1') {
                                holder.innerHTML = '<div class="text-sm text-gray-500">Loading...</div>';
                                try {
                                    const id = tr.getAttribute('data-id');
                                    const res = await fetch(`{{ url('/admin/reservations') }}/${id}/details`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                                    const html = await res.text();
                                    holder.innerHTML = html;
                                    holder.setAttribute('data-loaded', '1');
                                    ensureLeafletAssets();
                                    const mapDiv = holder.querySelector("[id^='res-map-']");
                                    if (mapDiv) initMap(mapDiv);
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
