<div class="p-6 bg-white rounded-lg shadow-sm">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ __('destinations.Edit Destination') }}</h2>
            <p class="text-gray-600 mt-1">{{ __('destinations.Update destination information and boundary') }}</p>
        </div>
                <a href="{{ route('admin.destinations.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            {{ __('destinations.Back to List') }}
        </a>
    </div>

    <!-- Success/Error Messages -->
    @if($successMessage)
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
            <div class="flex">
                <svg class="w-5 h-5 text-green-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-green-800">{{ $successMessage }}</span>
            </div>
        </div>
    @endif

    @if($errorMessage)
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
            <div class="flex">
                <svg class="w-5 h-5 text-red-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-red-800">{{ $errorMessage }}</span>
            </div>
        </div>
    @endif

    @if($destination)
        <form wire:submit.prevent="updateDestination">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Column - Form -->
                <div class="space-y-6">
                    <!-- Basic Information -->
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Basic Information') }}</h3>

                        <div class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('Destination Name') }} *
                                </label>
                                <input wire:model="name"
                                       type="text"
                                       id="name"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                                       placeholder="{{ __('Enter destination name') }}">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('Description') }}
                                </label>
                                <textarea wire:model="description"
                                          id="description"
                                          rows="3"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror"
                                          placeholder="{{ __('Enter description (optional)') }}"></textarea>
                                @error('description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Current Destination Info -->
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="text-lg font-medium text-blue-900 mb-4">{{ __('Current Information') }}</h3>
                        <div class="space-y-2 text-sm">
                            <div>
                                <span class="font-medium text-blue-800">{{ __('Type:') }}</span>
                                <span class="text-blue-700">{{ ucfirst($destination->osm_type ?? 'manual') }}</span>
                            </div>
                            <div>
                                <span class="font-medium text-blue-800">{{ __('Coordinates:') }}</span>
                                <span class="text-blue-700">{{ number_format($destination->latitude, 6) }}, {{ number_format($destination->longitude, 6) }}</span>
                            </div>
                            @if($destination->osm_id)
                                <div>
                                    <span class="font-medium text-blue-800">{{ __('OSM ID:') }}</span>
                                    <span class="text-blue-700">{{ $destination->osm_type }}{{ $destination->osm_id }}</span>
                                </div>
                            @endif
                            <div>
                                <span class="font-medium text-blue-800">{{ __('Created:') }}</span>
                                <span class="text-blue-700">{{ $destination->created_at ? $destination->created_at->format('d.m.Y H:i') : 'N/A' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Update Boundary -->
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Update Boundary (Optional)') }}</h3>
                        <p class="text-sm text-gray-600 mb-4">{{ __('Leave empty to keep the current boundary, or enter new GeoJSON to update it.') }}</p>

                        <div class="space-y-2">
                            <textarea wire:model="geojsonString"
                                      rows="8"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 font-mono text-sm @error('geojsonString') border-red-500 @enderror"
                                      placeholder='{"type": "FeatureCollection", "features": [{"type": "Feature", "geometry": {"type": "Polygon", "coordinates": [[[...]]]}}]}'></textarea>
                            <div class="flex gap-2">
                                <button type="button"
                                        wire:click="validateGeoJson"
                                        class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition-colors">
                                    {{ __('Validate GeoJSON') }}
                                </button>
                                <a href="https://geojson.io"
                                   target="_blank"
                                   class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors">
                                    {{ __('Create GeoJSON') }}
                                </a>
                            </div>
                        </div>
                        @error('geojsonString')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-3">
                        <button type="submit"
                                wire:loading.attr="disabled"
                                class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 disabled:bg-blue-400 text-white font-medium rounded-lg transition-colors">
                            <span wire:loading.remove>{{ __('Update Destination') }}</span>
                            <span wire:loading>
                                <svg class="animate-spin h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                {{ __('Updating...') }}
                            </span>
                        </button>
                        <a href="{{ route('admin.destinations.index') }}"
                           class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition-colors">
                            {{ __('Cancel') }}
                        </a>
                    </div>
                </div>

                <!-- Right Column - Map Preview -->
                <div class="space-y-6">
                    <!-- Map Container -->
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Boundary Preview') }}</h3>

                        @if($showMap && $mapData)
                            <div id="map" class="w-full h-96 rounded-lg border border-gray-300"></div>
                        @else
                            <div class="w-full h-96 rounded-lg border border-gray-300 bg-gray-100 flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-1.447-.894L15 4m0 13V4m-6 3l6-3"></path>
                                    </svg>
                                    <p class="text-gray-500">{{ __('No boundary data available') }}</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Boundary Information -->
                    @if($destination->boundary)
                        <div class="bg-green-50 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-green-900 mb-4">{{ __('Current Boundary') }}</h3>
                            <div class="space-y-2 text-sm">
                                <div>
                                    <span class="font-medium text-green-800">{{ __('Type:') }}</span>
                                    <span class="text-green-700">{{ $destination->boundary['type'] ?? 'Unknown' }}</span>
                                </div>
                                @if(isset($destination->boundary['coordinates']))
                                    <div>
                                        <span class="font-medium text-green-800">{{ __('Points:') }}</span>
                                        <span class="text-green-700">{{ count($destination->boundary['coordinates'][0] ?? []) }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </form>
    @else
        <div class="text-center py-12">
            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('Destination not found') }}</h3>
            <p class="text-gray-500 mb-4">{{ __('The destination you are looking for does not exist.') }}</p>
            <a href="{{ route('admin.destinations.index') }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                {{ __('Back to List') }}
            </a>
        </div>
    @endif
</div>

@if($showMap && $mapData)
    @push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('livewire:init', () => {
            let map = null;
            let layer = null;

            function initMap() {
                if (map) {
                    map.remove();
                }

                map = L.map('map').setView([0, 0], 2);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);

                // Add the boundary data
                if (@json($mapData)) {
                    layer = L.geoJSON(@json($mapData), {
                        style: {
                            color: '#3B82F6',
                            weight: 2,
                            fillColor: '#3B82F6',
                            fillOpacity: 0.2
                        }
                    }).addTo(map);

                    map.fitBounds(layer.getBounds());
                }
            }

            // Initialize map when component loads
            initMap();

            // Listen for map data changes
            Livewire.on('mapDataUpdated', (data) => {
                initMap();
            });
        });
    </script>
    @endpush
@endif
