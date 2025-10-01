<x-layouts.dashboard :title="__('destinations.Destination')">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
        <div class="lg:col-span-1 space-y-4">
            <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-900">
                <h3 class="mb-3 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('destinations.Basic Information') }}</h3>
                <dl class="text-sm text-gray-700 dark:text-gray-300 space-y-2">
                    <div><dt class="font-medium">{{ __('destinations.Name') }}</dt><dd>{{ $destination->getNameInLanguage(app()->getLocale()) }}</dd></div>
                    <div><dt class="font-medium">Slug</dt><dd>{{ $destination->slug }}</dd></div>
                    <div><dt class="font-medium">{{ __('destinations.Type') }}</dt><dd>{{ ucfirst($destination->osm_type) }}</dd></div>
                    <div><dt class="font-medium">{{ __('destinations.Coordinates') }}</dt><dd>{{ $destination->getCoordinatesString() }}</dd></div>
                </dl>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-900">
                <h3 class="mb-3 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('destinations.Boundary Preview') }}</h3>
                <div class="h-64 w-full" id="dest-boundary-map"></div>
            </div>
        </div>
        <div class="lg:col-span-3 space-y-4">
            <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-900">
                <h3 class="mb-3 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('destinations.Related Price Lists') }}</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left">
                        <thead>
                        <tr>
                            <th class="py-2 px-3 w-10"></th>
                            <th class="py-2 px-3">{{ __('price_lists.table.route') }}</th>
                            @foreach($vehicleTypes as $vt)
                                @php($vtName = is_array($vt->name) ? ($vt->name[app()->getLocale()] ?? ($vt->name['tr'] ?? ($vt->name['en'] ?? reset($vt->name)))) : $vt->name)
                                <th class="py-2 px-3 text-xs">{{ $vtName }}</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($routeRows as $row)
                            @php($from = $destNameMap[$row->from_location_id] ?? '')
                            @php($to = $destNameMap[$row->to_location_id] ?? '')
                            <tr class="border-t">
                                <td class="py-2 px-3 align-top">
                                    <span class="inline-block text-[10px] px-2 py-0.5 rounded-full {{ $row->is_round_trip ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600' }}">{{ $row->is_round_trip ? __('price_lists.labels.round_trip') : __('price_lists.labels.one_way') }}</span>
                                </td>
                                <td class="py-2 px-3 align-top text-sm">{{ $from }} → {{ $to }}</td>
                                @foreach($vehicleTypes as $vt)
                                    @php($cell = \App\Models\Destination\PriceLists::where('from_location_id',$row->from_location_id)->where('to_location_id',$row->to_location_id)->where('vehicle_type_id',$vt->id)->where('is_round_trip',$row->is_round_trip)->latest()->first())
                                    <td class="py-2 px-3 align-top text-xs">
                                        @if($cell)
                                            {{ number_format($cell->price, 2) }} {{ $cell->currency }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script>
            (function(){
                const map = L.map('dest-boundary-map', { scrollWheelZoom: false });
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
                const feature = L.geoJSON(@json($boundaryGeoJson)).addTo(map);
                map.fitBounds(feature.getBounds(), { padding: [10,10] });
            })();
        </script>
    @endpush
</x-layouts.dashboard>
