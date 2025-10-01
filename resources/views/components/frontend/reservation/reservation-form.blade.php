<section class="container mx-auto max-w-7xl relative z-10 p-3">
            <form>
        <div class="bg-white py-3 px-4 md:py-6 md:px-8 rounded-3xl shadow shadow-gray-300">
            <div class="flex flex-col md:flex-row items-center justify-start gap-2">
            <div class="border border-gray-300 rounded-lg p-2 flex items-center justify-start gap-0 flex-1 w-full md:w-auto">
                <i class="fa-solid fa-location-dot text-xl text-colored-main"></i>
                <input type="text"
                       id="from-input"
                       class="bg-transparent w-full p-2 outline-none border-none focus:ring-0"
                       placeholder="{{ __('frontend.from') }}"
                       autocomplete="off">
                <input type="hidden" id="from-place-id" name="from_place_id">
                <input type="hidden" id="from-lat" name="from_lat">
                <input type="hidden" id="from-lng" name="from_lng">
            </div>
            <div class="hidden lg:block">
                <i class="fa-solid fa-right-left text-3xl text-colored-main "></i>
            </div>
            <div class="border border-gray-300 rounded-lg p-2 flex items-center justify-start gap-0 flex-1 w-full md:w-auto">
                <i class="fa-solid fa-location-dot text-xl text-colored-main"></i>
                <input type="text"
                       id="to-input"
                       class="bg-transparent w-full p-2 outline-none border-none focus:ring-0"
                       placeholder="{{ __('frontend.to') }}"
                       autocomplete="off">
                <input type="hidden" id="to-place-id" name="to_place_id">
                <input type="hidden" id="to-lat" name="to_lat">
                <input type="hidden" id="to-lng" name="to_lng">
            </div>
            <div class="border border-gray-300 rounded-lg p-2 flex items-center justify-start gap-0 w-full md:w-auto">
                <i class="fa-solid fa-calendar-days text-xl text-colored-main"></i>
                <div class="relative max-w-sm">
                    <input id="datepicker-format"
                           datepicker
                           datepicker-min-date="today"
                           datepicker-format="dd-mm-yyyy"
                           type="text"
                           class="bg-transparent w-full p-2 outline-none border-none focus:ring-0"
                           placeholder="{{ __('frontend.departure') }}"
                    />
                </div>
            </div>
            <div class="border border-gray-300 rounded-lg p-2 flex items-center justify-start gap-0 w-full md:w-auto">
                <div class="relative flex items-center max-w-[8rem]">
                    <button type="button" id="decrement-button" data-input-counter-decrement="passenger-input"
                            class="bg-transparent border-0 focus:ring-0 text-[#CED4D9] p-2">
                        <svg class="w-3 h-3 text-gray-900 dark:text-white" aria-hidden="true"
                             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 2">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M1 1h16"/>
                        </svg>
                    </button>
                    <input type="text" id="passenger-input" data-input-counter
                           aria-describedby="helper-text-explanation" min="1" max="20"
                           class="bg-transparent w-full p-2 outline-none border-none focus:ring-0"
                           placeholder="{{ __('frontend.passengers') }}"
                           value="1"/>
                    <button type="button" id="increment-button" data-input-counter-increment="passenger-input"
                            class="bg-transparent border-0 focus:ring-0 text-[#CED4D9] p-2">
                        <svg class="w-3 h-3 text-gray-900 dark:text-white" aria-hidden="true"
                             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 18">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 1v16M1 9h16"/>
                        </svg>
                    </button>
                </div>

            </div>
            <button onclick="openReservationModal()"
                    class="rounded-full bg-colored-main text-white px-6 py-4 opacity-50 cursor-not-allowed"
                    type="button" disabled id="continue-btn">
                {{ __('frontend.continue') }}
            </button>
        </div>
    </div>
    </form>

    <!-- Extra Large Modal -->
    <div id="reservation-modal" class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <!-- Modal backdrop -->
        <div class="fixed inset-0 opacity-30 bg-black transition-opacity" onclick="closeReservationModal()"></div>
        <!-- Modal content -->
        <div class="relative w-full max-w-7xl max-h-full mx-auto">
            <div class="relative bg-[#F7FBFF] rounded-lg shadow-sm">
                <!-- Modal header -->
                <div class="flex items-center justify-start p-4 md:p-5 border-b rounded-t border-gray-200">
                    <button type="button"
                            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm inline-flex justify-center items-center"
                            onclick="closeReservationModal()">
                        <span class="text-lg text-[#808D99]"><i class="fa-solid fa-angle-left"></i> {{ __('frontend.back') }}</span>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="p-4 md:p-5 space-y-4">
                    <x-frontend.reservation.step-1-vehicle-selection />
                    <x-frontend.reservation.step-1-5-products :categories="$categories" :products="$products" />
                    <x-frontend.reservation.step-2-booking-details />
                    <x-frontend.reservation.step-3-booking-summary />
                    <x-frontend.reservation.step-4-payment />
                </div>
            </div>
        </div>
    </div>



    <!-- Define the function first, then load Google Maps API -->
    <script>
        // Define the function globally before loading the API
        window.initPlacesAutocomplete = function () {
            console.log('Initializing Places Autocomplete...');

            // Check if Google Maps API is loaded
            if (typeof google === 'undefined' || typeof google.maps === 'undefined' || typeof google.maps.places === 'undefined') {
                console.error('Google Maps Places API not loaded');
                return;
            }

            // Initialize Places Autocomplete for "from" input using legacy API (still works)
            const fromInput = document.getElementById('from-input');
            if (fromInput) {
                const fromPlaceIdInput = document.getElementById('from-place-id');
                const fromLatInput = document.getElementById('from-lat');
                const fromLngInput = document.getElementById('from-lng');
                const fromAutocomplete = new google.maps.places.Autocomplete(fromInput, {
                    types: ['geocode', 'establishment'],
                    componentRestrictions: {country: ['TR', 'US', 'RU', 'DE', 'FR', 'GB', 'IT', 'ES']},
                    fields: ['place_id', 'geometry', 'formatted_address', 'name']
                });

                // Handle place selection for "from" input
                fromAutocomplete.addListener('place_changed', function () {
                    const place = fromAutocomplete.getPlace();
                    console.log('From place selected:', place);

                    if (place.geometry) {
                        fromPlaceIdInput.value = place.place_id || '';
                        fromLatInput.value = place.geometry.location.lat();
                        fromLngInput.value = place.geometry.location.lng();

                        // Update input with formatted address
                        fromInput.value = place.formatted_address || place.name || '';

                        // Close the autocomplete dropdown
                        fromAutocomplete.set('place', null);

                        fromInput.dispatchEvent(new Event('input'));
                        fromLatInput.dispatchEvent(new Event('input'));
                        fromLngInput.dispatchEvent(new Event('input'));
                        console.log('From location selected:', {
                            place_id: place.place_id,
                            lat: place.geometry.location.lat(),
                            lng: place.geometry.location.lng(),
                            address: place.formatted_address || place.name
                        });
                    }
                });
                console.log('From autocomplete initialized');
            }

            // Initialize Places Autocomplete for "to" input using legacy API (still works)
            const toInput = document.getElementById('to-input');
            if (toInput) {
                const toPlaceIdInput = document.getElementById('to-place-id');
                const toLatInput = document.getElementById('to-lat');
                const toLngInput = document.getElementById('to-lng');

                const toAutocomplete = new google.maps.places.Autocomplete(toInput, {
                    types: ['geocode', 'establishment'],
                    componentRestrictions: {country: ['TR', 'US', 'RU', 'DE', 'FR', 'GB', 'IT', 'ES']},
                    fields: ['place_id', 'geometry', 'formatted_address', 'name']
                });

                // Handle place selection for "to" input
                toAutocomplete.addListener('place_changed', function () {
                    const place = toAutocomplete.getPlace();
                    console.log('To place selected:', place);

                    if (place.geometry) {
                        toPlaceIdInput.value = place.place_id || '';
                        toLatInput.value = place.geometry.location.lat();
                        toLngInput.value = place.geometry.location.lng();

                        // Update input with formatted address
                        toInput.value = place.formatted_address || place.name || '';

                        // Close the autocomplete dropdown
                        toAutocomplete.set('place', null);

                        toInput.dispatchEvent(new Event('input'));
                        toLatInput.dispatchEvent(new Event('input'));
                        toLngInput.dispatchEvent(new Event('input'));

                        toInput.dispatchEvent(new Event('place_changed'));
                        console.log('To location selected:', {
                            place_id: place.place_id,
                            lat: place.geometry.location.lat(),
                            lng: place.geometry.location.lng(),
                            address: place.formatted_address || place.name
                        });
                    }
                });

                console.log('To autocomplete initialized');
            }

            // Prevent form submission on Enter key in autocomplete inputs
            fromInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                }
            });

            toInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                }
            });

            // Add loading state management
            fromInput.addEventListener('input', function () {
                if (this.value.length >= 3) {
                    this.style.backgroundImage = 'url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'%236B7280\'%3E%3Cpath stroke-linecap=\'round\' stroke-linejoin=\'2\' d=\'M19 9l-7 7-7-7\'%3E%3C/path%3E%3C/svg%3E")';
                    this.style.backgroundRepeat = 'no-repeat';
                    this.style.backgroundPosition = 'right 8px center';
                    this.style.backgroundSize = '16px';
                } else {
                    this.style.backgroundImage = 'none';
                }
            });

            toInput.addEventListener('input', function () {
                if (this.value.length >= 3) {
                    this.style.backgroundImage = 'url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'%236B7280\'%3E%3Cpath stroke-linecap=\'round\' stroke-linejoin=\'2\' d=\'M19 9l-7 7-7-7\'%3E%3C/path%3E%3C/svg%3E")';
                    this.style.backgroundRepeat = 'no-repeat';
                    this.style.backgroundPosition = 'right 8px center';
                    this.style.backgroundSize = '16px';
                } else {
                    this.style.backgroundImage = 'none';
                }
            });

            console.log('Places Autocomplete initialization complete');
        };

        // Handle API loading errors
        window.gm_authFailure = function () {
            console.error('Google Maps API authentication failed. Please check your API key.');
        };

        // Alternative initialization if callback fails
        window.addEventListener('load', function () {
            if (typeof google !== 'undefined' && typeof google.maps !== 'undefined' && typeof google.maps.places !== 'undefined') {
                console.log('Google Maps API loaded, initializing...');
                window.initPlacesAutocomplete();
            }
        });
    </script>

    <!-- Load Google Maps API after function is defined -->
    <script async
            src="https://maps.googleapis.com/maps/api/js?key={{config('services.google.api_key')}}&loading=async&libraries=places&callback=initPlacesAutocomplete">
    </script>

    <script>
        function openReservationModal() {
            const modal = document.getElementById('reservation-modal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('show');

                // Fiyatları yükle
                if (window.priceManagement) {
                    setTimeout(() => {
                        window.priceManagement.loadPrices();
                    }, 100);
                }
            }
        }

        function closeReservationModal() {
            const modal = document.getElementById('reservation-modal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('show');
            }
        }

        // ESC tuşu ile modal kapatma
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeReservationModal();
            }
        });
    </script>
</section>
