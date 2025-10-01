// Price Management JavaScript
class PriceManagement {
    constructor() {
        this.prices = [];
        this.selectedVehicle = null;
        this.selectedCategory = 0; // 0 = all categories
    }

    currencySymbol(code) {
        const map = { EUR: '€', USD: '$', TRY: '₺', RUB: '₽' };
        return map[String(code || '').toUpperCase()] || '€';
    }

    init() {
        this.initializePriceManagement();
        this.loadVehicleCategories();
    }

    initializePriceManagement() {
        // Modal açıldığında fiyatları yükle
        this.setupModalListeners();

        // Ana form değişikliklerini dinle
        this.setupFormListeners();

        // sessionStorage'dan verileri yükle
        this.loadFromStorage();
    }

    setupModalListeners() {
        // Modal açıldığında fiyatları yükle - artık openReservationModal() fonksiyonunda yapılıyor
        console.log('Modal listeners setup complete');
    }

    setupFormListeners() {
        // Ana form inputları değiştiğinde fiyatları yükle
        const fromInput = document.getElementById('from-input');
        const toInput = document.getElementById('to-input');
        const dateInput = document.getElementById('datepicker-format');
        const passengerInput = document.getElementById('passenger-input');
        const roundTripInput = document.getElementById('default-checkbox');

        if (fromInput) fromInput.addEventListener('change', () => this.loadPrices());
        if (toInput) toInput.addEventListener('change', () => this.loadPrices());
        if (dateInput) dateInput.addEventListener('change', () => this.loadPrices());
        if (passengerInput) passengerInput.addEventListener('change', () => this.loadPrices());
        if (roundTripInput) roundTripInput.addEventListener('change', () => {
            // Round trip değiştiğinde fiyatları ve özetleri güncelle
            this.updateBookingSummary();
            this.loadPrices();
        });

        // Google Places Autocomplete için özel event listener
        if (fromInput) {
            fromInput.addEventListener('place_changed', () => this.loadPrices());
        }
        if (toInput) {
            toInput.addEventListener('place_changed', () => this.loadPrices());
        }
    }

    async loadVehicleCategories() {
        console.log('loadVehicleCategories called');
        try {
            console.log('Sending request to /api/vehicle-type-categories');
            const response = await fetch('/api/vehicle-type-categories', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            console.log('Vehicle categories response status:', response.status);
            const result = await response.json();
            console.log('Vehicle categories response:', result);

            if (result.success) {
                this.renderVehicleCategories(result.categories);
            } else {
                console.error('Error loading vehicle categories:', result.message);
            }
        } catch (error) {
            console.error('Error loading vehicle categories:', error);
        }
    }

    renderVehicleCategories(categories) {
        const categoriesContainer = document.getElementById('vehicle-categories');
        if (!categoriesContainer) return;

        if (categories.length === 0) {
            categoriesContainer.innerHTML = `
                <div class="text-center py-2 px-4 text-gray-500">
                    ${window.translations?.frontend?.no_categories_available || 'Kategoriler bulunamadı'}
                </div>
            `;
            return;
        }

        let html = '';

        // "Hepsi" butonu ekle
        html += `
            <button type="button"
                    class="px-6 py-3 text-lg font-medium transition-all duration-200 bg-white text-blue-600 shadow-md rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    data-category-id="0"
                    onclick="window.priceManagement.filterByCategory(0)">
                ${window.translations?.frontend?.all_categories || 'Hepsi'}
            </button>
        `;

        categories.forEach((category, index) => {
            html += `
                <button type="button"
                        class="px-6 py-3 text-lg font-medium transition-all duration-200 text-gray-600 hover:text-blue-600 hover:bg-white/50 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        data-category-id="${category.id}"
                        onclick="window.priceManagement.filterByCategory(${category.id})">
                    ${category.name}
                </button>
            `;
        });

        categoriesContainer.innerHTML = html;
    }

    filterByCategory(categoryId) {
        // Kategori butonlarının aktif durumunu güncelle
        const categoryButtons = document.querySelectorAll('#vehicle-categories button');
        categoryButtons.forEach(button => {
            button.classList.remove('bg-white', 'text-blue-600', 'shadow-md');
            button.classList.add('text-gray-600');
            if (button.dataset.categoryId == categoryId) {
                button.classList.remove('text-gray-600');
                button.classList.add('bg-white', 'text-blue-600', 'shadow-md');
            }
        });

        // Araçları kategoriye göre filtrele
        if (categoryId === 0) {
            // Tüm kategoriler - tüm araçları göster
            this.renderVehicleCards();
        } else {
            // Belirli kategori - sadece o kategorideki araçları göster
            const filteredPrices = this.prices.filter(price => price.category_id === categoryId);
            this.renderFilteredVehicleCards(filteredPrices);
        }
    }

    renderFilteredVehicleCards(filteredPrices) {
        const vehicleGrid = document.getElementById('vehicle-grid');
        if (!vehicleGrid) return;

        if (filteredPrices.length === 0) {
            vehicleGrid.innerHTML = `
                <div class="col-span-full text-center py-8">
                    <div class="text-gray-500 mb-2">
                        <i class="fa-solid fa-car text-2xl"></i>
                    </div>
                    <p class="text-gray-500">${window.translations?.frontend?.no_vehicles_in_category || 'Bu kategoride araç bulunamadı'}</p>
                </div>
            `;
            return;
        }

        let html = '';
        filteredPrices.forEach((item, index) => {
            const vehicle = item;
            const price = (typeof item.price === 'number') ? item.price : parseFloat(item.price || 0);
            const currency = item.currency || 'EUR';
            const isSelected = this.selectedVehicle === vehicle.id;
            const sym = this.currencySymbol(currency);

            html += `
                <div class="col-span-1">
                    <div class="vehicle-card bg-white rounded-xl shadow-sm border border-gray-100 p-6 cursor-pointer transition-all duration-300 ${isSelected ? 'ring-2 ring-blue-500 bg-blue-50 shadow-lg scale-105' : 'hover:shadow-lg hover:scale-105'}"
                         data-vehicle-id="${vehicle.id}"
                         onclick="window.priceManagement.selectVehicle(${vehicle.id})">

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-1">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="${vehicle.icon}" alt="${vehicle.name}" class="w-14 h-14 sm:w-16 sm:h-16 object-cover rounded-full flex-shrink-0"/>
                                <h3 class="font-bold text-base sm:text-lg text-gray-900 truncate">${vehicle.name}</h3>
                            </div>
                            <div class="flex items-center text-xs sm:text-sm text-gray-500 bg-gray-100 px-2 sm:px-3 py-1 rounded-full self-start sm:self-auto">
                                <i class="fa-solid fa-users mr-1"></i>
                                ${vehicle.passenger_capacity || 4}
                            </div>
                        </div>

                        <p class="text-sm text-gray-600 mb-1 line-clamp-2">${vehicle.description || ''}</p>

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-1">
                            <div class="text-2xl font-bold text-blue-600">
                                ${price ? `${sym}${Number(price).toFixed(2)} ${currency}` : (window.translations?.frontend?.price_not_available || 'Fiyat belirtilmemiş')}
                            </div>
                            ${isSelected ? '<div class="w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center"><i class="fa-solid fa-check text-white text-sm"></i></div>' : ''}
                        </div>

                        ${item.is_round_trip ? `
                            <div class="mt-3 text-xs text-orange-600 bg-orange-50 px-3 py-1 rounded-full inline-flex items-center">
                                <i class="fa-solid fa-exchange-alt mr-1"></i>
                                ${window.translations?.frontend?.round_trip || 'Gidiş-Dönüş'}
                            </div>
                        ` : ''}
                    </div>
                </div>
            `;
        });
        vehicleGrid.innerHTML = html;
    }

    async loadPrices() {
        console.log('loadPrices called');

        let fromLat = parseFloat(document.getElementById('from-lat')?.value);
        let fromLng = parseFloat(document.getElementById('from-lng')?.value);
        let toLat = parseFloat(document.getElementById('to-lat')?.value);
        let toLng = parseFloat(document.getElementById('to-lng')?.value);

        const dateInput = document.getElementById('datepicker-format');
        const passengerInput = document.getElementById('passenger-input');
        const fromText = document.getElementById('from-input')?.value?.trim();
        const toText = document.getElementById('to-input')?.value?.trim();

        console.log('Form values:', {
            fromLat, fromLng, toLat, toLng,
            dateValue: dateInput?.value,
            passengerValue: passengerInput?.value
        });

        if ([fromLat, fromLng, toLat, toLng].some(v => isNaN(v)) || !dateInput || !passengerInput) {
            // Fallback: try to geocode typed addresses to coordinates
            if (typeof google !== 'undefined' && google.maps && fromText && toText) {
                try {
                    console.warn('Coordinates missing — attempting geocode fallback');
                    const geocoder = new google.maps.Geocoder();
                    const geo = (q) => new Promise((resolve, reject) => {
                        geocoder.geocode({ address: q }, (results, status) => {
                            if (status === 'OK' && results && results[0]) {
                                const loc = results[0].geometry.location;
                                resolve({ lat: loc.lat(), lng: loc.lng(), place_id: results[0].place_id });
                            } else {
                                reject(status);
                            }
                        });
                    });
                    const [gFrom, gTo] = await Promise.all([geo(fromText), geo(toText)]);
                    // Set hidden inputs so subsequent reads succeed
                    const hid = (id, val) => { const el = document.getElementById(id); if (el) { el.value = val; el.dispatchEvent(new Event('input')); } };
                    hid('from-place-id', gFrom.place_id || '');
                    hid('from-lat', gFrom.lat);
                    hid('from-lng', gFrom.lng);
                    hid('to-place-id', gTo.place_id || '');
                    hid('to-lat', gTo.lat);
                    hid('to-lng', gTo.lng);
                    fromLat = gFrom.lat; fromLng = gFrom.lng; toLat = gTo.lat; toLng = gTo.lng;
                } catch (e) {
                    console.error('Geocode fallback failed', e);
                    console.error('Required inputs not found or invalid');
                    return;
                }
            } else {
                console.error('Required inputs not found or invalid');
                return;
            }
        }

        const dateValue = dateInput.value.trim();
        const passengerCount = passengerInput.value.trim();

        if (!dateValue || !passengerCount) {
            console.log('Not all required fields are filled');
            return;
        }

        // Convert date from DD-MM-YYYY to YYYY-MM-DD and add time (12:00:00)
        const dateParts = dateValue.split('-');
        if (dateParts.length !== 3) {
            console.error('Invalid date format');
            return;
        }
        const formattedDate = `${dateParts[2]}-${dateParts[1]}-${dateParts[0]}T12:00:00+03:00`;

        // Loading state
        this.showLoadingState();

        try {
            const roundTripEl = document.getElementById('default-checkbox');
            const isRoundTrip = !!(roundTripEl && roundTripEl.checked);

            console.log('Sending request to /api/quotes with data:', {
                start_lat: fromLat,
                start_lon: fromLng,
                end_lat: toLat,
                end_lon: toLng,
                datetime: formattedDate,
                passengers: parseInt(passengerCount),
                is_round_trip: isRoundTrip
            });

            const response = await fetch('/api/quotes', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    start_lat: fromLat,
                    start_lon: fromLng,
                    end_lat: toLat,
                    end_lon: toLng,
                    datetime: formattedDate,
                    passengers: parseInt(passengerCount),
                    is_round_trip: isRoundTrip,
                    // pass selected display currency explicitly; API is stateless
                    display_currency: (window.appCurrency && window.appCurrency.code) ? window.appCurrency.code : 'EUR'
                })
            });

            console.log('Response status:', response.status);
            const result = await response.json();
            console.log('Response data:', result);

            if (result.ok) {
                // Transform the quotes data to match our expected format
                this.prices = result.quotes.map(quote => ({
                    id: quote.vehicle_type.id,
                    name: quote.vehicle_type.name,
                    description: '',
                    icon: quote.vehicle_type.icon || null,
                    passenger_capacity: quote.vehicle_type.passenger_capacity,
                    luggage_capacity: quote.vehicle_type.luggage_capacity || quote.vehicle_type.baggage_capacity || null,
                    price: (quote.display && typeof quote.display.price === 'number') ? quote.display.price : quote.effective.price,
                    price_eur: quote.effective.price,
                    currency: (quote.display && quote.display.currency) ? quote.display.currency : quote.effective.currency,
                    is_round_trip: quote.base.is_round_trip,
                    category_id: quote.vehicle_type.category_id || null
                }));

                this.renderVehicleCards();
                this.updateBookingSummary();
                this.populateStep2Fields();
                this.savePricesToStorage();

                // Fiyatlar yüklendikten sonra kategorileri yükle
                this.loadVehicleCategories();
            } else {
                this.showErrorState(result.error || 'Fiyat bilgileri yüklenemedi');
            }
        } catch (error) {
            console.error('Error loading prices:', error);
            this.showErrorState('Fiyat bilgileri yüklenirken hata oluştu');
        }
    }

    showLoadingState() {
        const vehicleGrid = document.getElementById('vehicle-grid');
        if (vehicleGrid) {
            vehicleGrid.innerHTML = `
                <div class="col-span-full text-center py-12">
                    <div class="flex flex-col items-center justify-center">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mb-4"></div>
                        <p class="text-gray-600 font-medium">${window.translations?.frontend?.loading_vehicles || 'Araçlar yükleniyor...'}</p>
                        <p class="text-gray-400 text-sm mt-2">Lütfen bekleyin</p>
                    </div>
                </div>
            `;
        }
    }

    showErrorState(message) {
        const vehicleGrid = document.getElementById('vehicle-grid');
        if (vehicleGrid) {
            vehicleGrid.innerHTML = `
                <div class="col-span-full text-center py-12">
                    <div class="flex flex-col items-center justify-center">
                        <div class="text-red-500 mb-4">
                            <i class="fa-solid fa-exclamation-triangle text-4xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Rota Bulunamadı</h3>
                        <p class="text-gray-600 mb-6 max-w-md">${message}</p>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <button type="button"
                                    class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 font-medium"
                                    onclick="window.priceManagement.loadPrices()">
                                <i class="fa-solid fa-refresh mr-2"></i>
                                ${window.translations?.frontend?.try_again || 'Tekrar Dene'}
                            </button>

                            <button type="button"
                                    class="px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors duration-200 font-medium"
                                    onclick="window.priceManagement.closeModalAndReset()">
                                <i class="fa-solid fa-times mr-2"></i>
                                Modal'ı Kapat
                            </button>
                        </div>

                        <div class="mt-6 p-4 bg-blue-50 rounded-lg max-w-md">
                            <h4 class="font-medium text-blue-800 mb-2">💡 Öneriler:</h4>
                            <ul class="text-sm text-blue-700 space-y-1">
                                <li>• Farklı konumlar deneyin</li>
                                <li>• Şehir merkezi noktaları seçin</li>
                                <li>• Havaalanı, otel veya popüler yerler</li>
                                <li>• Koordinatları manuel girin</li>
                            </ul>
                        </div>
                    </div>
                </div>
            `;
        }
    }

    renderVehicleCards() {
        const vehicleGrid = document.getElementById('vehicle-grid');
        if (!vehicleGrid) return;

        if (this.prices.length === 0) {
            vehicleGrid.innerHTML = `
                <div class="col-span-full text-center py-12">
                    <div class="flex flex-col items-center justify-center">
                        <div class="text-gray-400 mb-4">
                            <i class="fa-solid fa-car text-4xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Araç bulunamadı</h3>
                        <p class="text-gray-600 mb-4 max-w-md">Bu rota için uygun araç bulunmuyor. Lütfen farklı bir rota deneyin.</p>
                        <button type="button"
                                class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 font-medium"
                                onclick="window.priceManagement.loadPrices()">
                            <i class="fa-solid fa-refresh mr-2"></i>
                            Tekrar Dene
                        </button>
                    </div>
                </div>
            `;
            return;
        }

        let html = '';
        this.prices.forEach((item, index) => {
            const vehicle = item;
            const price = item.price;
            const currency = item.currency || 'EUR';
            const isSelected = this.selectedVehicle === vehicle.id;

            html += `
                <div class="col-span-1">
                    <div class="vehicle-card bg-white rounded-xl shadow-sm border border-gray-100 p-6 cursor-pointer transition-all duration-300 ${isSelected ? 'ring-2 ring-blue-500 bg-blue-50 shadow-lg scale-105' : 'hover:shadow-lg hover:scale-105'}"
                         data-vehicle-id="${vehicle.id}"
                         onclick="window.priceManagement.selectVehicle(${vehicle.id})">

                        ${vehicle.icon ? `
                        <div class="w-full h-32 mb-4 flex items-center justify-center bg-gray-50 rounded-md overflow-hidden">
                            <img src="${vehicle.icon}" alt="${vehicle.name}" class="max-h-28 object-contain"/>
                        </div>` : ''}

                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-lg text-gray-900">${vehicle.name}</h3>
                            <div class="flex items-center text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                                <i class="fa-solid fa-users mr-1"></i>
                                ${vehicle.passenger_capacity || 4}
                            </div>
                        </div>

                        <p class="text-sm text-gray-600 mb-4 line-clamp-2">${vehicle.description || ''}</p>

                        <div class="flex items-center justify-between mb-3">
                            <div class="text-2xl font-bold text-blue-600">
                                ${price ? `${this.currencySymbol(currency)}${Number(price).toFixed(2)} ${currency}` : (window.translations?.frontend?.price_not_available || 'Fiyat belirtilmemiş')}
                            </div>
                            ${isSelected ? '<div class="w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center"><i class="fa-solid fa-check text-white text-sm"></i></div>' : ''}
                        </div>

                        ${item.is_round_trip ? `
                            <div class="mt-3 text-xs text-orange-600 bg-orange-50 px-3 py-1 rounded-full inline-flex items-center">
                                <i class="fa-solid fa-exchange-alt mr-1"></i>
                                ${window.translations?.frontend?.round_trip || 'Gidiş-Dönüş'}
                            </div>
                        ` : ''}
                    </div>
                </div>
            `;
        });
        vehicleGrid.innerHTML = html;
    }

    selectVehicle(vehicleId) {
        this.selectedVehicle = vehicleId;
        this.saveSelectedVehicleToStorage();
        this.updateBookingSummary();
        this.populateStep2Fields();
        this.renderVehicleCards(); // Seçimi güncellemek için yeniden render et

        // Step 1 continue buttonunu aktif et
        this.enableStep1ContinueButton();

        // Dispatch selection event for Livewire bridge
        try {
            const selected = this.prices.find(item => item.id === vehicleId);
            const detail = selected ? {
                id: selected.id,
                name: selected.name,
                price: selected.price,
                currency: selected.currency,
                passenger_capacity: selected.passenger_capacity || null,
                luggage_capacity: selected.luggage_capacity || null,
                category_id: selected.category_id || null
            } : { id: vehicleId };
            window.dispatchEvent(new CustomEvent('pm-vehicle-selected', { detail }));
        } catch (e) { console.error('Dispatch pm-vehicle-selected failed', e); }
    }

    enableStep1ContinueButton() {
        const continueBtn = document.querySelector('#step-1 button[onclick="showStep(1.5)"]')
            || document.querySelector('#step-1 button[data-next-step="1.5"]')
            || document.querySelector('#step-1 button');
        if (continueBtn) {
            continueBtn.disabled = false;
            continueBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            // Ensure click handler exists and points to the right step
            continueBtn.setAttribute('onclick', 'showStep(1.5)');
            continueBtn.addEventListener('click', function onClickOnce(e) {
                console.log('Step 1 Continue button clicked');
                // in case inline handler is ignored by browser policies
                if (typeof window.showStep === 'function') {
                    window.showStep(1.5);
                } else {
                    console.error('window.showStep not found');
                }

                // Hard fallback: directly toggle DOM visibility
                try {
                    const step1 = document.getElementById('step-1');
                    const step15 = document.getElementById('step-1-5');
                    if (step1 && step15) {
                        step1.classList.add('hidden');
                        step15.classList.remove('hidden');
                        console.log('Fallback DOM toggle executed to step-1-5');
                        if (window.reservationForm) {
                            window.reservationForm.currentStep = 1.5;
                        }
                    } else {
                        console.warn('Fallback toggle: step containers not found', {
                            hasStep1: !!step1,
                            hasStep15: !!step15
                        });
                    }
                } catch (err) {
                    console.error('Fallback DOM toggle error', err);
                }
            }, { once: false });
        } else {
            console.warn('Step 1 Continue button not found in DOM');
        }
    }

    updateBookingSummary() {
        // Ana form verilerini al
        const fromInput = document.getElementById('from-input');
        const toInput = document.getElementById('to-input');
        const dateInput = document.getElementById('datepicker-format');
        const timeInput = document.getElementById('time');
        const passengerInput = document.getElementById('passenger-input');
        const roundTrip = document.getElementById('default-checkbox');

        if (fromInput && toInput && dateInput && passengerInput) {
            // Booking summary'yi güncelle
            const fromElements = document.querySelectorAll('.booking-summary-from');
            const toElements = document.querySelectorAll('.booking-summary-to');
            const dateElements = document.querySelectorAll('.booking-summary-date');
            const timeElements = document.querySelectorAll('.booking-summary-time');
            const passengerElements = document.querySelectorAll('.booking-summary-passengers');

            fromElements.forEach(element => { element.textContent = fromInput.value || '-'; });
            toElements.forEach(element => { element.textContent = toInput.value || '-'; });
            dateElements.forEach(element => { element.textContent = dateInput.value || '-'; });
            // time from step-2 time input if exists
            const timeInput2 = document.getElementById('time');
            timeElements.forEach(element => { element.textContent = timeInput2?.value || '-'; });
            passengerElements.forEach(element => { element.textContent = passengerInput.value || '-'; });
        }

        // Seçili araç bilgilerini güncelle
        let selectedPrice = null;
        if (this.selectedVehicle) {
            selectedPrice = this.prices.find(item => item.id === this.selectedVehicle) || null;
            if (selectedPrice) {
                const basePrice = Number(selectedPrice.price || 0);
                const productTotal = (window.reservationForm ? window.reservationForm.getCartTotal() : 0);
                const combined = basePrice + productTotal;
                const doubled = (roundTrip && roundTrip.checked) ? combined * 2 : combined;
                const sym = this.currencySymbol(selectedPrice.currency);
                const summaryElements = document.querySelectorAll('.booking-summary-price');
                summaryElements.forEach(element => { element.textContent = `${sym}${doubled.toFixed(2)} ${selectedPrice.currency}`; });

                const summaryElements2 = document.querySelectorAll('.booking-summary-vehicle');
                summaryElements2.forEach(element => { element.textContent = selectedPrice.name; });

                const luggageEls = document.querySelectorAll('.booking-summary-luggage');
                luggageEls.forEach(el => { el.textContent = (selectedPrice.luggage_capacity != null ? selectedPrice.luggage_capacity : '2'); });

                const vehicleImg = document.querySelector('.vehicle-image');
                if (vehicleImg && selectedPrice.icon) vehicleImg.src = selectedPrice.icon;
            }
        }

        // Step 4 Order Summary
        const ofrom = document.querySelector('.order-from');
        const oto = document.querySelector('.order-to');
        const odt = document.querySelector('.order-datetime');
        const opax = document.querySelector('.order-passengers');
        const oveh = document.querySelector('.order-vehicle');
        const obase = document.querySelector('.order-base');
        const otax = document.querySelector('.order-tax');
        const ofee = document.querySelector('.order-fee');
        const ototal = document.querySelector('.order-total');

        if (ofrom) ofrom.textContent = fromInput?.value || '-';
        if (oto) oto.textContent = toInput?.value || '-';
        if (odt) odt.textContent = `${dateInput?.value || '-'}${timeInput?.value ? (', ' + timeInput.value) : ''}`;
        if (opax) opax.textContent = `${passengerInput?.value || '-'} ${window.translations?.frontend?.passengers || 'Passengers'}`;
        if (oveh && selectedPrice) oveh.textContent = selectedPrice.name;

        // simple breakdown (tax included in prices)
        if (selectedPrice) {
            const rt = (roundTrip && roundTrip.checked) ? 2 : 1;
            const vehicle = Number(selectedPrice.price || 0);
            const products = (window.reservationForm ? window.reservationForm.getCartTotal() : 0);
            const base = (vehicle + products) * rt;
            const total = base;
            const sym2 = this.currencySymbol(selectedPrice.currency);
            if (obase) obase.textContent = `${sym2}${base.toFixed(2)} ${selectedPrice.currency}`;
            if (otax) otax.textContent = '';
            if (ototal) ototal.textContent = `${sym2}${total.toFixed(2)} ${selectedPrice.currency}`;
        }

        // Passenger info for step-3 from step-2 inputs
        try {
            const nameEl = document.getElementById('passenger_name');
            const emailEl = document.getElementById('passenger_email');
            const phoneEl = document.getElementById('passenger_phone');
            document.querySelectorAll('.booking-summary-name').forEach(el => el.textContent = (nameEl?.value || '-'));
            document.querySelectorAll('.booking-summary-email').forEach(el => el.textContent = (emailEl?.value || '-'));
            document.querySelectorAll('.booking-summary-phone').forEach(el => el.textContent = (phoneEl?.value || '-'));
        } catch (_) {}

        // Payment button visibility for guest flow
        const userTypeGuest = document.getElementById('guest-user');
        const paymentForm = document.getElementById('payment-form');
        const completeBtn = document.getElementById('complete-payment-btn');
        const readyForPayment = !!(selectedPrice && ofrom && oto && odt && opax);
        if (userTypeGuest && userTypeGuest.checked) {
            if (paymentForm && paymentForm.classList.contains('hidden')) {
                // keep hidden until user fills card
            }
            if (completeBtn) {
                completeBtn.classList.toggle('hidden', !readyForPayment);
            }
        }
    }

    populateStep2Fields() {
        // Copy from step-1 inputs to step-2 readonly inputs
        const pickupEl = document.getElementById('pickup_location');
        const destEl = document.getElementById('destination_address');
        const date2El = document.getElementById('default-datepicker');
        const paxEl = document.getElementById('passenger_total');

        const fromInput = document.getElementById('from-input');
        const toInput = document.getElementById('to-input');
        const dateInput = document.getElementById('datepicker-format');
        const passengerInput = document.getElementById('passenger-input');

        // First try live DOM fields
        if (pickupEl && fromInput && fromInput.value) pickupEl.value = fromInput.value;
        if (destEl && toInput && toInput.value) destEl.value = toInput.value;
        if (date2El && dateInput && dateInput.value) date2El.value = dateInput.value;
        if (paxEl && passengerInput && passengerInput.value) paxEl.value = passengerInput.value;

        // Fallback to sessionStorage (server ortamında kimi zaman DOM değerleri boş kalabiliyor)
        try {
            const st = JSON.parse(sessionStorage.getItem('reservation_form_state') || '{}');
            if (pickupEl && !pickupEl.value && st.fromText) pickupEl.value = st.fromText;
            if (destEl && !destEl.value && st.toText) destEl.value = st.toText;
            if (date2El && !date2El.value && st.date) date2El.value = st.date;
            if (paxEl && !paxEl.value && st.passengers) paxEl.value = st.passengers;
        } catch (_) {}

        // Step 2 continue validation
        this.initializeStep2Validation();
    }

    initializeStep2Validation() {
        const nextBtn = document.querySelector('#step-2 button.btn-colored-main');
        const nameEl = document.getElementById('passenger_name');
        const emailEl = document.getElementById('passenger_email');
        const phoneEl = document.getElementById('passenger_phone');
        const timeEl = document.getElementById('time');

        const validate = () => {
            const ok = (nameEl?.value?.trim() || '').length >= 2
                && /@/.test(emailEl?.value || '')
                && (phoneEl?.value?.trim() || '').length >= 7
                && (timeEl?.value || '').length >= 4;
            if (nextBtn) {
                nextBtn.disabled = !ok;
                nextBtn.classList.toggle('opacity-50', !ok);
                nextBtn.classList.toggle('cursor-not-allowed', !ok);
            }
        };

        [nameEl, emailEl, phoneEl, timeEl].forEach(el => {
            if (el) {
                el.addEventListener('input', validate);
                el.addEventListener('change', validate);
            }
        });

        // initial run
        validate();

        // Step 4 payment button validation
        const cardNumber = document.getElementById('card_number');
        const expiry = document.getElementById('expiry_date');
        const cvv = document.getElementById('cvv');
        const holder = document.getElementById('cardholder_name');
        const completeBtn = document.getElementById('complete-payment-btn');
        const paymentForm = document.getElementById('payment-form');
        const guestRadio = document.getElementById('guest-user');

        const validatePayment = () => {
            const numOk = (cardNumber?.value || '').replace(/\s+/g,'').length >= 13;
            const expOk = /^\d{2}\/\d{2}$/.test(expiry?.value || '');
            const cvvOk = /^\d{3,4}$/.test(cvv?.value || '');
            const holderOk = (holder?.value?.trim() || '').length >= 2;
            const ready = !!(numOk && expOk && cvvOk && holderOk);
            if (guestRadio && guestRadio.checked && completeBtn) {
                completeBtn.classList.toggle('hidden', !ready);
                completeBtn.disabled = !ready;
            }
        };

        [cardNumber, expiry, cvv, holder].forEach(el => {
            if (el) {
                el.addEventListener('input', validatePayment);
                el.addEventListener('change', validatePayment);
            }
        });

        // show/hide payment form by user type
        const registered = document.getElementById('registered-user');
        const registerBox = document.getElementById('register-account');
        const toggleUserTypeUI = () => {
            if (guestRadio && guestRadio.checked) {
                if (paymentForm) paymentForm.classList.remove('hidden');
                if (registerBox) registerBox.classList.add('hidden');
            } else if (registered && registered.checked) {
                if (paymentForm) paymentForm.classList.add('hidden');
                if (registerBox) registerBox.classList.remove('hidden');
            }
            validatePayment();
        };
        if (guestRadio) guestRadio.addEventListener('change', toggleUserTypeUI);
        if (registered) registered.addEventListener('change', toggleUserTypeUI);
        toggleUserTypeUI();
    }

    savePricesToStorage() {
        if (this.prices.length > 0) {
            sessionStorage.setItem('reservation_prices', JSON.stringify(this.prices));
        }
    }

    saveSelectedVehicleToStorage() {
        if (this.selectedVehicle) {
            sessionStorage.setItem('reservation_prices', JSON.stringify(this.prices));
        }
    }

    loadFromStorage() {
        // Fiyatları cookie'den yükle
        const pricesData = sessionStorage.getItem('reservation_prices');
        if (pricesData) {
            try {
                this.prices = JSON.parse(pricesData);
                this.renderVehicleCards();
            } catch (e) {
                console.error('Error parsing prices storage:', e);
            }
        }

        // Seçili aracı sessionStorage'dan yükle
        const selectedVehicle = sessionStorage.getItem('reservation_selected_vehicle');
        if (selectedVehicle) {
            this.selectedVehicle = parseInt(selectedVehicle);
        }
    }

    getSelectedVehicle() {
        return this.selectedVehicle;
    }

    closeModalAndReset() {
        // Modal'ı kapat
        const modal = document.getElementById('reservation-modal');
        if (modal) {
            // Flowbite modal kapatma
            const modalInstance = window.Modal?.getInstance ? window.Modal.getInstance(modal) : null;
            if (modalInstance && modalInstance.hide) {
                modalInstance.hide();
            } else {
                // Fallback: class'ları kaldır
                modal.classList.remove('show');
                modal.classList.add('hidden');
            }
        }

        // Form'u temizle
        this.resetForm();

        console.log('Modal closed and form reset');
    }

    resetForm() {
        // Ana form inputlarını temizle
        const fromInput = document.getElementById('from-input');
        const toInput = document.getElementById('to-input');
        const dateInput = document.getElementById('datepicker-format');
        const passengerInput = document.getElementById('passenger-input');

        if (fromInput) fromInput.value = '';
        if (toInput) toInput.value = '';
        if (dateInput) dateInput.value = '';
        if (passengerInput) passengerInput.value = '1';

        // Hidden inputları temizle
        const fromLat = document.getElementById('from-lat');
        const fromLng = document.getElementById('from-lng');
        const toLat = document.getElementById('to-lat');
        const toLng = document.getElementById('to-lng');

        if (fromLat) fromLat.value = '';
        if (fromLng) fromLng.value = '';
        if (toLat) toLat.value = '';
        if (toLng) toLng.value = '';

        // Continue butonunu pasif yap
        const continueBtn = document.getElementById('continue-btn');
        if (continueBtn) {
            continueBtn.disabled = true;
            continueBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }

        // Cookie'leri temizle
        this.clearStorage();
    }

    clearStorage() {
        sessionStorage.removeItem('reservation_prices');
        sessionStorage.removeItem('reservation_selected_vehicle');
    }

    getSelectedVehicle() {
        return this.selectedVehicle;
    }

    getSelectedVehicleData() {
        if (!this.selectedVehicle) return null;
        return this.prices.find(item => item.id === this.selectedVehicle);
    }
}

// Global instance
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing PriceManagement...');
    window.priceManagement = new PriceManagement();
    window.priceManagement.init();
});

// Global function for vehicle selection
function selectVehicle(vehicleId) {
    if (window.priceManagement) {
        window.priceManagement.selectVehicle(vehicleId);
    }
}
