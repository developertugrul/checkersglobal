<section id="reservation-wizard" class="container mx-auto max-w-7xl relative z-10 p-3">
    <form>
        <div class="bg-white py-3 px-4 md:py-6 md:px-8 rounded-3xl shadow shadow-gray-300">
            <div class="flex flex-col md:flex-row items-center justify-start gap-2">
                <div wire:ignore class="border border-gray-300 rounded-lg p-2 flex items-center justify-start gap-0 flex-1 w-full md:w-auto">
                    <i class="fa-solid fa-location-dot text-xl text-colored-main"></i>
                    <input type="text" wire:ignore
                           id="from-input"
                           class="bg-transparent w-full p-2 outline-none border-none focus:ring-0"
                           placeholder="{{ __('frontend.from') }}"
                           autocomplete="off">
                    <input type="hidden" id="from-text" wire:model.live="from">
                    <input type="hidden" id="from-place-id" wire:model.live="fromPlaceId">
                    <input type="hidden" id="from-lat" wire:model.live="fromLat">
                    <input type="hidden" id="from-lng" wire:model.live="fromLng">
                    <input type="hidden" id="selected-vehicle-id" wire:model.live="selectedVehicleId">
                </div>
                <div class="hidden lg:block">
                    <i class="fa-solid fa-right-left text-3xl text-colored-main "></i>
                </div>
                <div wire:ignore class="border border-gray-300 rounded-lg p-2 flex items-center justify-start gap-0 flex-1 w-full md:w-auto">
                    <i class="fa-solid fa-location-dot text-xl text-colored-main"></i>
                    <input type="text" wire:ignore
                           id="to-input"
                           class="bg-transparent w-full p-2 outline-none border-none focus:ring-0"
                           placeholder="{{ __('frontend.to') }}"
                           autocomplete="off">
                    <input type="hidden" id="to-text" wire:model.live="to">
                    <input type="hidden" id="to-place-id" wire:model.live="toPlaceId">
                    <input type="hidden" id="to-lat" wire:model.live="toLat">
                    <input type="hidden" id="to-lng" wire:model.live="toLng">
                </div>
                <div class="border border-gray-300 rounded-lg p-2 flex items-center justify-start gap-0 w-full md:w-auto">
                    <i class="fa-solid fa-calendar-days text-xl text-colored-main"></i>
                    <div class="relative max-w-sm w-full">
                        <input type="text"
                               id="datepicker-format"
                               datepicker
                               datepicker-min-date="today"
                               datepicker-format="dd-mm-yyyy"
                               class="bg-transparent w-full p-2 outline-none border-none focus:ring-0"
                               placeholder="{{ __('frontend.departure') }}"
                               autocomplete="off"
                               wire:model.live="date"
                        />
                    </div>
                </div>
                <div class="border border-gray-300 rounded-lg p-2 flex items-center justify-start gap-0 w-full md:w-auto">
                    <div class="relative flex items-center max-w-[8rem]">
                        <button type="button" id="decrement-button" class="bg-transparent border-0 focus:ring-0 text-[#CED4D9] p-2" wire:click="decrementPassenger">
                            <svg class="w-3 h-3 text-gray-900 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 2">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h16"/>
                            </svg>
                        </button>
                        <input type="text" id="passenger-input" min="1" max="20" class="bg-transparent w-full p-2 outline-none border-none focus:ring-0" placeholder="{{ __('frontend.passengers') }}" wire:model.live="passenger">
                        <button type="button" id="increment-button" class="bg-transparent border-0 focus:ring-0 text-[#CED4D9] p-2" wire:click="incrementPassenger">
                            <svg class="w-3 h-3 text-gray-900 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 18">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 1v16M1 9h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <button class="rounded-full bg-colored-main text-white px-6 py-4 {{ $canContinue ? '' : 'opacity-50 cursor-not-allowed' }}" type="button" id="continue-btn" wire:click="continueFromSearch" @disabled(!$canContinue)>
                    {{ __('frontend.continue') }}
                </button>
            </div>
        </div>
    </form>

    <!-- Modal (match legacy id and structure) -->
    @if($showModal)
    <div id="reservation-modal" class="fixed top-0 left-0 right-0 z-50 w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="fixed inset-0 opacity-30 bg-black transition-opacity" wire:click="$set('showModal', false)"></div>
        <div class="relative w-full max-w-7xl max-h-full mx-auto">
            <div class="relative bg-[#F7FBFF] rounded-lg shadow-sm">
                <div class="flex items-center justify-start p-4 md:p-5 border-b rounded-t border-gray-200">
                    <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm inline-flex justify-center items-center" wire:click="$set('showModal', false)">
                        <span class="text-lg text-[#808D99]"><i class="fa-solid fa-angle-left"></i> {{ __('frontend.back') }}</span>
                    </button>
                </div>
                <div class="p-4 md:p-5 space-y-4">
                    <!-- Step 1 results: vehicles & prices (legacy JS renders here) -->
                    <div id="step-1" class="space-y-4">
                        @include('components.frontend.reservation.booking-summary')
                        <div id="vehicle-categories" class="flex items-center gap-2 flex-wrap"></div>
                        <div id="vehicle-grid" class="grid grid-cols-1 md:grid-cols-3 gap-3"></div>
                        <div class="mt-4 flex items-center justify-end">
                            <button type="button"
                                    class="px-4 py-2 border rounded {{ $selectedVehicleId ? '' : 'opacity-50 cursor-not-allowed' }}"
                                    @disabled(!$selectedVehicleId)
                                    wire:click="goToStep('1.5')">{{ __('frontend.continue') }}</button>
                        </div>
                    </div>

                    <!-- Step 1.5 products -->
                    <div id="step-1-5" class="space-y-4">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            @forelse($products as $product)
                                <div class="border rounded p-3 flex flex-col gap-2">
                                    @if(!empty($product['image']))
                                        <img src="{{ $product['image'] }}" alt="{{ $product['name'] ?? '' }}" class="h-24 w-full object-cover rounded" />
                                    @endif
                                    <div class="font-medium">{{ $product['name'] ?? '' }}</div>
                                    <div class="text-sm">{{ $product['price'] ?? '' }}</div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" class="px-2 py-1 border rounded" wire:click="removeProduct({{ (int)($product['id'] ?? 0) }})">-</button>
                                        <div class="min-w-6 text-center">{{ (int)($cart[(string)($product['id'] ?? 0)] ?? 0) }}</div>
                                        <button type="button" class="px-2 py-1 border rounded" wire:click="addProduct({{ (int)($product['id'] ?? 0) }})">+</button>
                                    </div>
                                </div>
                            @empty
                                <div class="text-gray-500">{{ __('frontend.no_products') }}</div>
                            @endforelse
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <button type="button" class="px-4 py-2 border rounded" wire:click="goToStep('1')">{{ __('frontend.back') }}</button>
                            <button type="button" class="px-4 py-2 border rounded" wire:click="goToStep('2')">{{ __('frontend.continue') }}</button>
                        </div>
                    </div>

                    <!-- Step 2 booking details -->
                    <div id="step-2" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium">{{ __('frontend.first_name') }}</label>
                                <input type="text" wire:model.defer="booking.first_name" class="w-full border rounded px-3 py-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">{{ __('frontend.last_name') }}</label>
                                <input type="text" wire:model.defer="booking.last_name" class="w-full border rounded px-3 py-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">{{ __('frontend.email') }}</label>
                                <input type="email" wire:model.defer="booking.email" class="w-full border rounded px-3 py-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">{{ __('frontend.phone') }}</label>
                                <input type="text" wire:model.defer="booking.phone" class="w-full border rounded px-3 py-2" />
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium">{{ __('frontend.notes') }}</label>
                                <textarea wire:model.defer="booking.notes" class="w-full border rounded px-3 py-2" rows="3"></textarea>
                            </div>
                        <div>
                            <label class="block text-sm font-medium">{{ __('reservation.filters.flight_info') }}</label>
                            <input type="text" wire:model.defer="booking.flight_code" class="w-full border rounded px-3 py-2" placeholder="TK1234" />
                        </div>
                        <div class="flex items-center gap-2">
                            <input id="is_round_trip" type="checkbox" wire:model.live="isRoundTrip" class="rounded border-gray-300 text-blue-600" />
                            <label for="is_round_trip" class="text-sm">{{ __('reservation.labels.is_round_trip') ?? __('reservation.labels.status') }}</label>
                        </div>
                        @if($isRoundTrip)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:col-span-2">
                                <div>
                                    <label class="block text-sm font-medium">{{ __('reservation.labels.date') }} ({{ __('price_lists.labels.round_trip') }})</label>
                                    <input type="text" id="return-date" class="w-full border rounded px-3 py-2" placeholder="dd-mm-yyyy" wire:model.defer="booking.return_date" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">{{ __('frontend.time_of_transfer') }}</label>
                                    <input type="text" id="return-time" class="w-full border rounded px-3 py-2" placeholder="HH:MM" wire:model.defer="booking.return_time" />
                                </div>
                            </div>
                        @endif
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <button type="button" class="px-4 py-2 border rounded" wire:click="goToStep('1.5')">{{ __('frontend.back') }}</button>
                        <button type="button" class="px-4 py-2 border rounded" wire:click="goToStep('3')">{{ __('frontend.continue') }}</button>
                        </div>
                    </div>

                    <!-- Step 3 summary -->
                    <div id="step-3" class="space-y-2">
                        @if(!is_null($paymentSuccess))
                            <div class="mb-3 px-4 py-2 rounded {{ $paymentSuccess ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $paymentMessage }}
                            </div>
                        @endif
                        <div class="text-sm">{{ __('frontend.from') }}: {{ $from }}</div>
                        <div class="text-sm">{{ __('frontend.to') }}: {{ $to }}</div>
                        <div class="text-sm">{{ __('frontend.departure') }}: {{ $date }}</div>
                        <div class="text-sm">{{ __('frontend.passengers') }}: {{ $passenger }}</div>
                        <div class="text-sm">Vehicle: {{ $selectedVehicleId }}</div>
                        <div class="flex items-center justify-between gap-2 mt-3">
                            <button type="button" class="px-4 py-2 border rounded" wire:click="goToStep('2')">{{ __('frontend.back') }}</button>
                            <button type="button" class="px-4 py-2 border rounded" wire:click="goToStep('4')">{{ __('frontend.continue') }}</button>
                        </div>
                    </div>

                    <!-- Step 4 payment -->
                    <div id="step-4" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium">{{ __('frontend.card_holder') }}</label>
                                <input type="text" wire:model.defer="card.holder" class="w-full border rounded px-3 py-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">{{ __('frontend.card_number') }}</label>
                                <input type="text" wire:model.defer="card.number" class="w-full border rounded px-3 py-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">{{ __('frontend.expiry_month') }}</label>
                                <input type="text" wire:model.defer="card.expiry_month" class="w-full border rounded px-3 py-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">{{ __('frontend.expiry_year') }}</label>
                                <input type="text" wire:model.defer="card.expiry_year" class="w-full border rounded px-3 py-2" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium">CVV</label>
                                <input type="text" wire:model.defer="card.cvv" class="w-full border rounded px-3 py-2" />
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <button type="button" class="px-4 py-2 border rounded" wire:click="goToStep('3')">{{ __('frontend.back') }}</button>
                            <button type="button" class="px-4 py-2 border rounded" wire:click="startPayment">{{ __('frontend.pay') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</section>

<script>
    // Auto-attach Google Places; update hidden wire:model fields (no Alpine or $wire usage here)
    (function initWizardPlacesAuto(){
        // Prefer backend-powered autocomplete; skip Google Autocomplete binder entirely
        try { if (window.__PREFER_BACKEND_PLACES !== false) { return; } } catch (e) { return; }
        function setup() {
            if (typeof google === 'undefined' || !google.maps || !google.maps.places) {
                console.error('Google Maps Places API not loaded');
                return;
            }

            const fromInput = document.getElementById('from-input');
            const toInput = document.getElementById('to-input');

            if (fromInput && !fromInput.__acBound) {
                fromInput.__acBound = true;
                const fromAutocomplete = new google.maps.places.Autocomplete(fromInput, {
                    types: ['geocode', 'establishment'],
                    componentRestrictions: { country: ['TR','US','RU','DE','FR','GB','IT','ES'] },
                    fields: ['place_id', 'geometry', 'formatted_address', 'name']
                });
                // Prevent Livewire morphing to interfere
                fromInput.setAttribute('autocomplete', 'off');
                // Prevent form submission when pressing Enter inside autocomplete
                fromInput.addEventListener('keydown', function (e) { if (e.key === 'Enter') e.preventDefault(); });
                fromAutocomplete.addListener('place_changed', function() {
                    const place = fromAutocomplete.getPlace();
                    if (place && place.geometry) {
                        const address = place.formatted_address || place.name || '';
                        fromInput.value = address;
                        const lat = place.geometry.location.lat();
                        const lng = place.geometry.location.lng();
                        const hidId = document.getElementById('from-place-id');
                        const hidLat = document.getElementById('from-lat');
                        const hidLng = document.getElementById('from-lng');
                        const hidTxt = document.getElementById('from-text');
                        if (hidTxt) { hidTxt.value = address; hidTxt.dispatchEvent(new Event('input')); hidTxt.dispatchEvent(new Event('change')); }
                        if (hidId) { hidId.value = place.place_id || ''; hidId.dispatchEvent(new Event('input')); }
                        if (hidLat) { hidLat.value = lat; hidLat.dispatchEvent(new Event('input')); }
                        if (hidLng) { hidLng.value = lng; hidLng.dispatchEvent(new Event('input')); }
                        // Notify other listeners (like price-management.js)
                        fromInput.dispatchEvent(new Event('change'));
                        fromInput.dispatchEvent(new Event('place_changed'));
                    }
                    fromAutocomplete.set('place', null);
                });
            }

            if (toInput && !toInput.__acBound) {
                toInput.__acBound = true;
                const toAutocomplete = new google.maps.places.Autocomplete(toInput, {
                    types: ['geocode', 'establishment'],
                    componentRestrictions: { country: ['TR','US','RU','DE','FR','GB','IT','ES'] },
                    fields: ['place_id', 'geometry', 'formatted_address', 'name']
                });
                toInput.setAttribute('autocomplete', 'off');
                toInput.addEventListener('keydown', function (e) { if (e.key === 'Enter') e.preventDefault(); });
                toAutocomplete.addListener('place_changed', function() {
                    const place = toAutocomplete.getPlace();
                    if (place && place.geometry) {
                        const address = place.formatted_address || place.name || '';
                        toInput.value = address;
                        const lat = place.geometry.location.lat();
                        const lng = place.geometry.location.lng();
                        const hidId = document.getElementById('to-place-id');
                        const hidLat = document.getElementById('to-lat');
                        const hidLng = document.getElementById('to-lng');
                        const hidTxt = document.getElementById('to-text');
                        if (hidTxt) { hidTxt.value = address; hidTxt.dispatchEvent(new Event('input')); hidTxt.dispatchEvent(new Event('change')); }
                        if (hidId) { hidId.value = place.place_id || ''; hidId.dispatchEvent(new Event('input')); }
                        if (hidLat) { hidLat.value = lat; hidLat.dispatchEvent(new Event('input')); }
                        if (hidLng) { hidLng.value = lng; hidLng.dispatchEvent(new Event('input')); }
                        // Notify other listeners (like price-management.js)
                        toInput.dispatchEvent(new Event('change'));
                        toInput.dispatchEvent(new Event('place_changed'));
                    }
                    toAutocomplete.set('place', null);
                });
            }
        }

        // If Google is ready now, initialize immediately, else queue for callback
        if (typeof google !== 'undefined' && google.maps && google.maps.places) {
            setup();
        } else {
            // Save a callback to run once Google Maps JS calls our global callback
            window.__wizardPlacesSetup = setup;
        }
    })();

    // Global callback used by the Google Maps API script tag
    window.initWizardPlaces = function () {
        if (typeof window.__wizardPlacesSetup === 'function') {
            try { window.__wizardPlacesSetup(); } catch (e) { console.error(e); }
            // Clear after running once
            window.__wizardPlacesSetup = null;
        }
    };

    // Also try to run on window load as a fallback
    window.addEventListener('load', function() {
        if (typeof window.__wizardPlacesSetup === 'function' && typeof google !== 'undefined' && google.maps && google.maps.places) {
            try { window.__wizardPlacesSetup(); } catch (e) { console.error(e); }
            window.__wizardPlacesSetup = null;
        }
    });
</script>

<script src="/js/reservation/places-autocomplete.js"></script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key={{config('services.google.api_key')}}&libraries=places&callback=initWizardPlaces"></script>

<script>
    function initWizardDatepicker() {
        if (typeof window.initFlowbite === 'function') {
            try { window.initFlowbite(); } catch (e) { console.error('Flowbite init error', e); }
        }
    }

    document.addEventListener('livewire:init', () => {
        initWizardDatepicker();
        if (window.Livewire && Livewire.hook) {
            Livewire.hook('morph.updated', () => {
                initWizardDatepicker();
            });
        }
    });

    window.addEventListener('load', initWizardDatepicker);

    // Handle Livewire 3D Secure form injection & submit
    window.addEventListener('submit-3d-form', function (event) {
        try {
            const html = event.detail && event.detail.html ? event.detail.html : '';
            if (!html) return;
            const wrap = document.createElement('div');
            wrap.style.display = 'none';
            wrap.innerHTML = html;
            document.body.appendChild(wrap);
            const form = wrap.querySelector('form');
            if (form) form.submit();
        } catch (e) {
            console.error('3D form submit error', e);
        }
    });

    // Legacy-compatible modal helpers (used by Continue button and legacy JS)
    window.openReservationModal = function() {
        try {
            const modal = document.getElementById('reservation-modal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('show');
            }
            // Also set Alpine/Livewire state if available
            try {
                const root = document.currentScript.closest('section');
                if (root && root.__x) { root.__x.$data.showModal = true; }
            } catch (e) {}
            // Trigger price loading once modal is visible
            if (window.priceManagement) {
                setTimeout(() => { window.priceManagement.loadPrices(); }, 150);
            }
        } catch (e) { console.error('openReservationModal error', e); }
    };

    window.closeReservationModal = function() {
        try {
            const modal = document.getElementById('reservation-modal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('show');
            }
            try {
                const root = document.currentScript.closest('section');
                if (root && root.__x) { root.__x.$data.showModal = false; }
            } catch (e) {}
        } catch (e) { console.error('closeReservationModal error', e); }
    };
</script>
