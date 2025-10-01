// Reservation Form Main JavaScript
class ReservationForm {
    constructor() {
        this.currentStep = 1;
        this.cart = {};
        this.selectedProducts = {};
        this.init();
    }

    init() {
        // If Livewire wizard is present, skip legacy wiring to avoid conflicts
        if (document.getElementById('reservation-wizard')) {
            console.log('Reservation wizard detected, skipping legacy ReservationForm init');
            return;
        }
        this.initializeEventListeners();
        this.showStep(1);
        this.bind3DMessageListener();
        this.initializeUserTypeSelection();
        if (typeof this.initializeCookieManagement === 'function') {
            this.initializeCookieManagement();
        }
        this.initializeProductManagement();
        this.initializeMainFormValidation();
        this.attachStaticStepHandlers();
    }

    initializeEventListeners() {
        // Modal event listeners
        const modal = document.getElementById('reservation-modal');
        if (modal) {
            modal.addEventListener('show.bs.modal', () => {
                this.showStep(1);
                // Modal açıldığında fiyatları yükle
                setTimeout(() => {
                    if (window.priceManagement) {
                        console.log('Modal opened, triggering price load...');
                        window.priceManagement.loadPrices();
                    }
                }, 200);
            });
            modal.addEventListener('show', () => {
                this.showStep(1);
                // Modal açıldığında fiyatları yükle
                setTimeout(() => {
                    if (window.priceManagement) {
                        console.log('Modal opened, triggering price load...');
                        window.priceManagement.loadPrices();
                    }
                }, 200);
            });
        }

        // Continue button from main form
        const continueBtn = document.getElementById('continue-btn');
        if (continueBtn) {
            continueBtn.addEventListener('click', () => {
                setTimeout(() => {
                    this.showStep(1);
                    // Modal açıldığında fiyatları yükle
                    setTimeout(() => {
                        if (window.priceManagement) {
                            console.log('Continue button clicked, triggering price load...');
                            window.priceManagement.loadPrices();
                        }
                    }, 300);
                }, 100);
            });
        }

        // Step 1 internal Continue safety wiring
        const step1Continue = document.querySelector('#step-1 button[onclick*="showStep"]');
        if (step1Continue) {
            // Ensure button is enabled if a vehicle is already selected from storage
            try {
                const selectedFromStorage = sessionStorage.getItem('reservation_selected_vehicle');
                if (selectedFromStorage) {
                    step1Continue.disabled = false;
                    step1Continue.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            } catch (e) {}

            step1Continue.addEventListener('click', (event) => {
                // If still disabled, do nothing
                if (step1Continue.disabled) return;
                const onclickAttr = step1Continue.getAttribute('onclick') || '';
                const match = onclickAttr.match(/showStep\(([^)]+)\)/);
                let next = 1.5;
                if (match && match[1]) {
                    next = parseFloat(String(match[1]).replace(/['"]/g, ''));
                }
                console.log('Step 1 continue clicked → navigating to step', next);
                if (typeof window.showStep === 'function') {
                    window.showStep(next);
                }
            });
        }

        // Main form validation
        this.initializeMainFormValidation();

        // Round trip toggle
        try {
            const rt = document.getElementById('default-checkbox');
            const returnWrap = document.getElementById('return-fields');
            if (rt && returnWrap) {
                const sync = () => { returnWrap.classList.toggle('hidden', !rt.checked); };
                rt.addEventListener('change', sync);
                sync();
            }
        } catch (e) {}

        // Guard return date/time for round trip
        try {
            this.initializeReturnGuards();
        } catch (e) { console.warn('initializeReturnGuards error', e); }
    }

    showStep(stepNumber) {
        // Normalize numeric step values like 1.5 to DOM id pattern step-1-5
        const stepIdSuffix = String(stepNumber).replace('.', '-');
        const targetId = `step-${stepIdSuffix}`;
        console.log('showStep called', { stepNumber, stepIdSuffix, targetId });

        const steps = document.querySelectorAll('[id^="step-"]');
        steps.forEach(step => {
            step.classList.add('hidden');
        });

        const targetStep = document.getElementById(targetId);
        console.log('showStep target', { exists: !!targetStep });
        if (targetStep) {
            targetStep.classList.remove('hidden');
        } else {
            console.warn('showStep: target step not found', targetId);
        }

        this.currentStep = stepNumber;
        this.updateStepper(stepNumber);

        // Step 1'e geçildiğinde fiyatları yükle
        if (stepNumber === 1 && window.priceManagement) {
            console.log('Step 1 shown, loading prices...');
            setTimeout(() => {
                window.priceManagement.loadPrices();
            }, 100);
        }

        // Step 2'ye geçildiğinde Step 1 verilerini readonly alanlara kopyala
        if (stepNumber === 2 && window.priceManagement && typeof window.priceManagement.populateStep2Fields === 'function') {
            setTimeout(() => {
                try { window.priceManagement.populateStep2Fields(); } catch (e) { console.error('populateStep2Fields error', e); }
            }, 50);
        }
    }

    updateStepper(currentStep) {
        const steppers = document.querySelectorAll('.reservation-stepper');
        steppers.forEach(stepper => {
            console.log(`Updating stepper to step ${currentStep}`);
        });
    }

    // Ensure return date/time cannot be earlier than departure
    initializeReturnGuards() {
        const rt = document.getElementById('default-checkbox');
        const depDate = document.getElementById('default-datepicker'); // step-2 date
        const depTime = document.getElementById('time'); // step-2 time
        const retDate = document.getElementById('return_date');
        const retTime = document.getElementById('return_time');
        if (!rt || !depDate || !depTime || !retDate || !retTime) return;

        const parseDate = (val) => {
            // Accept DD-MM-YYYY or YYYY-MM-DD
            if (!val) return null;
            const dmy = val.match(/^(\d{2})[-\/](\d{2})[-\/](\d{4})$/);
            const ymd = val.match(/^(\d{4})[-\/](\d{2})[-\/](\d{2})$/);
            let y, m, d;
            if (dmy) { d = +dmy[1]; m = +dmy[2]-1; y = +dmy[3]; }
            else if (ymd) { y = +ymd[1]; m = +ymd[2]-1; d = +ymd[3]; }
            else return null;
            return new Date(y, m, d);
        };

        const parseTime = (val) => {
            if (!val) return { h: 12, min: 0 };
            const m = val.match(/^(\d{1,2}):(\d{2})/);
            if (!m) return { h: 12, min: 0 };
            return { h: Math.min(23, Math.max(0, +m[1])), min: Math.min(59, Math.max(0, +m[2])) };
        };

        const combine = (dateVal, timeVal) => {
            const d = parseDate(dateVal);
            const t = parseTime(timeVal);
            if (!d) return null;
            d.setHours(t.h, t.min, 0, 0);
            return d;
        };

        const formatLike = (dateVal) => {
            // Keep same format as depDate input
            const isDMY = /^(\d{2})[-\/](\d{2})[-\/](\d{4})$/.test(depDate.value || '');
            const d = parseDate(dateVal);
            if (!d) return dateVal;
            const pad = (n) => (n<10?'0':'')+n;
            if (isDMY) return `${pad(d.getDate())}-${pad(d.getMonth()+1)}-${d.getFullYear()}`;
            return `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
        };

        const enforce = () => {
            if (!rt.checked) return;
            const depDT = combine(depDate.value, depTime.value);
            const retDT = combine(retDate.value, retTime.value);
            if (!depDT) return;
            // if return empty, preset to departure
            if (!retDate.value) retDate.value = formatLike(depDate.value);
            if (!retTime.value) retTime.value = depTime.value || '12:00';
            const retNow = combine(retDate.value, retTime.value);
            if (retNow && retNow < depDT) {
                // Snap to departure + 1 hour by default
                const snap = new Date(depDT.getTime());
                snap.setHours(snap.getHours() + 1);
                const pad = (n) => (n<10?'0':'')+n;
                retDate.value = formatLike(`${pad(snap.getDate())}-${pad(snap.getMonth()+1)}-${snap.getFullYear()}`);
                retTime.value = `${pad(snap.getHours())}:${pad(snap.getMinutes())}`;
                try { this.showMessage && this.showMessage(window.translations?.frontend?.loading || 'Return time adjusted to be after departure'); } catch (_) {}
            }
        };

        ['change','input','blur'].forEach(ev => {
            depDate.addEventListener(ev, enforce);
            depTime.addEventListener(ev, enforce);
            retDate.addEventListener(ev, enforce);
            retTime.addEventListener(ev, enforce);
        });
        if (rt) rt.addEventListener('change', enforce);
        // initial
        setTimeout(enforce, 100);
    }

    validateStepBeforeContinue(currentStep, nextStep) {
        return true;
    }

    initializeMainFormValidation() {
        console.log('Initializing main form validation...');

        const fromInput = document.getElementById('from-input');
        const toInput = document.getElementById('to-input');
        const dateInput = document.getElementById('datepicker-format');
        const passengerInput = document.getElementById('passenger-input');
        const continueBtn = document.getElementById('continue-btn');
        const requiredHints = document.querySelectorAll('.required-hint');

        console.log('Found elements:', {
            fromInput: !!fromInput,
            toInput: !!toInput,
            dateInput: !!dateInput,
            passengerInput: !!passengerInput,
            continueBtn: !!continueBtn
        });

        if (!fromInput || !toInput || !dateInput || !passengerInput || !continueBtn) {
            console.error('Required form elements not found');
            return;
        }

        // Başlangıçta buton pasif
        continueBtn.disabled = true;
        continueBtn.classList.add('opacity-50', 'cursor-not-allowed');

        // Basit validation fonksiyonu
        const checkInputs = () => {
            const fromValue = fromInput.value.trim();
            const toValue = toInput.value.trim();
            const dateValue = dateInput.value.trim();
            const passengerValue = passengerInput.value.trim();
            const passengerInt = parseInt(passengerValue) || 0;

            console.log('Checking inputs:', {
                from: fromValue,
                to: toValue,
                date: dateValue,
                passenger: passengerValue,
                passengerInt: passengerInt,
                passengerRaw: passengerInput.value
            });

            // 4 input alanında da veri varsa buton aktif
            if (fromValue && toValue && dateValue && passengerValue && passengerInt >= 1) {
                console.log('All inputs filled, enabling button');
                continueBtn.disabled = false;
                continueBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                // hide required hints if any
                requiredHints.forEach(h => h.classList.add('hidden'));
                // Persist to sessionStorage for server step-2 fallback
                try {
                    sessionStorage.setItem('reservation_form_state', JSON.stringify({
                        fromText: fromValue,
                        toText: toValue,
                        date: dateValue,
                        passengers: passengerValue,
                        fromLat: document.getElementById('from-lat')?.value || '',
                        fromLng: document.getElementById('from-lng')?.value || '',
                        toLat: document.getElementById('to-lat')?.value || '',
                        toLng: document.getElementById('to-lng')?.value || ''
                    }));
                } catch (_) {}
            } else {
                console.log('Some inputs empty, disabling button');
                continueBtn.disabled = true;
                continueBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
        };

        // Her input değişikliğinde kontrol et
        [fromInput, toInput, dateInput, passengerInput].forEach(input => {
            input.addEventListener('input', checkInputs);
            input.addEventListener('change', checkInputs);
            input.addEventListener('keyup', checkInputs);
            input.addEventListener('blur', checkInputs);
        });

                // Passenger input için özel event listener'lar
        if (passengerInput) {
            // Flowbite input counter event'leri
            passengerInput.addEventListener('input', checkInputs);
            passengerInput.addEventListener('change', checkInputs);
            passengerInput.addEventListener('keyup', checkInputs);
            passengerInput.addEventListener('blur', checkInputs);

            // Flowbite input counter için özel event'ler
            passengerInput.addEventListener('input-counter-update', checkInputs);
            passengerInput.addEventListener('input-counter-increment', checkInputs);
            passengerInput.addEventListener('input-counter-decrement', checkInputs);

            // Increment/decrement butonları için
            const incrementBtn = document.getElementById('increment-button');
            const decrementBtn = document.getElementById('decrement-button');

            if (incrementBtn) {
                incrementBtn.addEventListener('click', () => {
                    setTimeout(checkInputs, 50);
                });
            }

            if (decrementBtn) {
                decrementBtn.addEventListener('click', () => {
                    setTimeout(checkInputs, 50);
                });
            }

            // MutationObserver ile değişiklikleri izle
            const observer = new MutationObserver(() => {
                checkInputs();
            });

            observer.observe(passengerInput, {
                attributes: true,
                childList: true,
                subtree: true
            });
        }

        // Datepicker için özel event listener
        if (dateInput) {
            dateInput.addEventListener('dateChange', checkInputs);
            dateInput.addEventListener('dateSelected', checkInputs);
        }

        // Initial check
        setTimeout(checkInputs, 100);
        setTimeout(checkInputs, 500);
        setTimeout(checkInputs, 1000);
    }

    initializeUserTypeSelection() {
        const userTypeRadios = document.querySelectorAll('input[name="user_type"]');
        const paymentForm = document.getElementById('payment-form');
        const registerAccount = document.getElementById('register-account');
        const completeBtn = document.getElementById('complete-payment-btn');

        userTypeRadios.forEach(radio => {
            radio.addEventListener('change', () => {
                if (radio.value === 'guest') {
                    // Show payment form for guest users
                    if (paymentForm) {
                        paymentForm.classList.remove('hidden');
                    }
                    if (registerAccount) {
                        registerAccount.classList.add('hidden');
                    }
                    if (completeBtn) {
                        completeBtn.classList.remove('hidden');
                    }
                    // update dots
                    this.updateUserTypeDots('guest');
                } else if (radio.value === 'registered') {
                    // If user is authenticated, proceed with account (show payment form)
                    if (window.isAuthenticated) {
                        if (paymentForm) paymentForm.classList.remove('hidden');
                        if (registerAccount) registerAccount.classList.add('hidden');
                        if (completeBtn) completeBtn.classList.remove('hidden');
                    } else {
                        // Guest: show inline register form
                        if (paymentForm) paymentForm.classList.add('hidden');
                        if (registerAccount) registerAccount.classList.remove('hidden');
                        if (completeBtn) completeBtn.classList.add('hidden');
                    }
                    this.updateUserTypeDots('registered');
                }
            });
        });

        // Set default to guest
        const guestRadio = document.getElementById('guest-user');
        const registeredRadio = document.getElementById('registered-user');
        if (guestRadio && guestRadio.disabled && registeredRadio) {
            registeredRadio.checked = true;
            registeredRadio.dispatchEvent(new Event('change'));
        } else if (guestRadio) {
            guestRadio.checked = true;
            guestRadio.dispatchEvent(new Event('change'));
        }

        // Inline register submit
        const inlineSubmit = document.getElementById('inline-register-submit');
        if (inlineSubmit) {
            inlineSubmit.addEventListener('click', () => this.submitInlineRegister());
        }
    }

    updateUserTypeDots(selected) {
        try {
            const guestDot = document.querySelector('label[for="guest-user"] .w-3.h-3');
            const regDot = document.querySelector('label[for="registered-user"] .w-3.h-3');
            if (guestDot) guestDot.classList.toggle('hidden', selected !== 'guest');
            if (regDot) regDot.classList.toggle('hidden', selected !== 'registered');
        } catch (e) {}
    }

    async submitInlineRegister() {
        const form = document.getElementById('inline-register-form');
        const status = document.getElementById('inline-register-status');
        if (!form || !status) return;
        status.textContent = '';
        const data = Object.fromEntries(new FormData(form).entries());
        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const res = await fetch('/register', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token || '' },
                body: new URLSearchParams(data)
            });
            const json = await res.json().catch(() => ({}));
            if (res.ok && json) {
                status.className = 'text-sm text-green-600';
                status.textContent = window.translations?.frontend?.verification_link_sent || 'Verification email sent. Please check your inbox.';
                // After register, allow payment as logged-in guest-equivalent (keep payment form hidden until user switches back)
            } else {
                status.className = 'text-sm text-red-600';
                status.textContent = (json && json.message) ? json.message : 'Registration failed.';
            }
        } catch (e) {
            status.className = 'text-sm text-red-600';
            status.textContent = 'Registration failed.';
        }
    }

    initializeProductManagement() {
        this.setupProductCategoryTabs();
        this.setupProductQuantityControls();
        this.setupAddToCartButtons();
        this.loadCartFromStorage();
    }

    setupProductCategoryTabs() {
        const categoryTabs = document.querySelectorAll('.category-tab');
        categoryTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active class from all tabs
                categoryTabs.forEach(t => {
                    t.classList.remove('active', 'border-blue-500', 'text-blue-600');
                    t.classList.add('border-transparent', 'text-gray-500');
                });

                // Add active class to clicked tab
                tab.classList.add('active', 'border-blue-500', 'text-blue-600');
                tab.classList.remove('border-transparent', 'text-gray-500');

                // Filter products
                const category = tab.dataset.category;
                this.filterProductsByCategory(category);
            });
        });
    }

    filterProductsByCategory(category) {
        const productCards = document.querySelectorAll('.product-card');
        productCards.forEach(card => {
            if (category === 'all' || card.dataset.category === category) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }

    setupProductQuantityControls() {
        // Quantity decrease buttons (prevent double binding)
        document.querySelectorAll('.quantity-btn-decrease').forEach(btn => {
            if (btn.__bound) return; btn.__bound = true;
            btn.addEventListener('click', (e) => {
                if (e && typeof e.preventDefault === 'function') e.preventDefault();
                if (e && typeof e.stopImmediatePropagation === 'function') e.stopImmediatePropagation();
                if (e && typeof e.stopPropagation === 'function') e.stopPropagation();
                const targetBtn = (e.target.closest && e.target.closest('button')) || btn;
                const productId = targetBtn.dataset.productId;
                this.decreaseProductQuantity(productId);
            });
        });

        // Quantity increase buttons (prevent double binding)
        document.querySelectorAll('.quantity-btn-increase').forEach(btn => {
            if (btn.__bound) return; btn.__bound = true;
            btn.addEventListener('click', (e) => {
                if (e && typeof e.preventDefault === 'function') e.preventDefault();
                if (e && typeof e.stopImmediatePropagation === 'function') e.stopImmediatePropagation();
                if (e && typeof e.stopPropagation === 'function') e.stopPropagation();
                const targetBtn = (e.target.closest && e.target.closest('button')) || btn;
                const productId = targetBtn.dataset.productId;
                this.increaseProductQuantity(productId);
            });
        });

        // Quantity input changes (prevent double binding)
        document.querySelectorAll('.quantity-input').forEach(input => {
            if (input.__boundChange) return; input.__boundChange = true;
            input.addEventListener('change', (e) => {
                const productId = e.target.dataset.productId;
                const quantity = parseInt(e.target.value) || 0;
                this.setProductQuantity(productId, quantity);
            });
            // Update on each keystroke for instant feedback
            input.addEventListener('input', (e) => {
                const productId = e.target.dataset.productId;
                const quantity = parseInt(e.target.value) || 0;
                this.setProductQuantity(productId, quantity);
            });
        });
    }

    setupAddToCartButtons() {
        document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
            if (btn.__bound) return; btn.__bound = true;
            btn.addEventListener('click', (e) => {
                if (e && typeof e.preventDefault === 'function') e.preventDefault();
                if (e && typeof e.stopImmediatePropagation === 'function') e.stopImmediatePropagation();
                if (e && typeof e.stopPropagation === 'function') e.stopPropagation();
                const target = e.currentTarget || e.target;
                const productId = target.dataset.productId;
                const productName = target.dataset.productName;
                const productPrice = parseFloat(target.dataset.productPrice);
                const productPriceEur = parseFloat(target.dataset.productPriceEur || target.dataset.productPrice);
                const quantity = parseInt(document.querySelector(`input[data-product-id="${productId}"]`).value) || 0;

                if (quantity > 0) {
                    this.addToCart(productId, productName, productPrice, quantity, productPriceEur);
                }
            });
        });
    }

    decreaseProductQuantity(productId) {
        const input = document.querySelector(`input[data-product-id="${productId}"]`);
        const currentValue = parseInt(input.value) || 0;
        const newValue = Math.max(0, currentValue - 1);
        input.value = newValue;
        try { input.dispatchEvent(new Event('input', { bubbles: true })); } catch (e) {}
        this.updateAddToCartButton(productId, newValue);
    }

    increaseProductQuantity(productId) {
        const input = document.querySelector(`input[data-product-id="${productId}"]`);
        const currentValue = parseInt(input.value) || 0;
        const newValue = Math.min(99, currentValue + 1);
        input.value = newValue;
        try { input.dispatchEvent(new Event('input', { bubbles: true })); } catch (e) {}
        this.updateAddToCartButton(productId, newValue);
    }

    setProductQuantity(productId, quantity) {
        const input = document.querySelector(`input[data-product-id="${productId}"]`);
        input.value = Math.max(0, Math.min(99, quantity));
        try { input.dispatchEvent(new Event('input', { bubbles: true })); } catch (e) {}
        this.updateAddToCartButton(productId, quantity);
    }

    updateAddToCartButton(productId, quantity) {
        // Prefer scoping to the product card to avoid accidental matches
        const input = document.querySelector(`.quantity-input[data-product-id="${productId}"]`);
        const card = input && input.closest ? input.closest('.product-card') : null;
        const btn = (card ? card.querySelector('.add-to-cart-btn') : null) || document.querySelector(`.add-to-cart-btn[data-product-id="${productId}"]`);
        if (btn) {
            if (quantity > 0) {
                btn.disabled = false;
                btn.classList.remove('disabled:bg-gray-300', 'disabled:cursor-not-allowed');
                // Reflect quantity on the button label if base text is present
                const base = (btn.getAttribute('data-base-label') || btn.textContent || 'Add to Cart').replace(/\s*\(\d+\)$/, '');
                btn.setAttribute('data-base-label', base);
                btn.textContent = `${base} (${quantity})`;
            } else {
                btn.disabled = true;
                btn.classList.add('disabled:bg-gray-300', 'disabled:cursor-not-allowed');
                const base = (btn.getAttribute('data-base-label') || btn.textContent || 'Add to Cart').replace(/\s*\(\d+\)$/, '');
                btn.setAttribute('data-base-label', base);
                btn.textContent = base;
            }
        }
    }

    addToCart(productId, productName, productPrice, quantity, productPriceEur) {
        this.selectedProducts[productId] = {
            id: productId,
            name: productName,
            price: productPrice,
            price_eur: isNaN(productPriceEur) ? productPrice : productPriceEur,
            quantity: quantity,
            total: productPrice * quantity,
            total_eur: (isNaN(productPriceEur) ? productPrice : productPriceEur) * quantity
        };

        this.updateCartDisplay();
        this.saveCartToStorage();
        if (window.priceManagement && typeof window.priceManagement.updateBookingSummary === 'function') {
            window.priceManagement.updateBookingSummary();
        }

        // Show success message
        this.showCartMessage(`${productName} added to cart!`, 'success');
    }

    removeFromCart(productId) {
        delete this.selectedProducts[productId];
        this.updateCartDisplay();
        this.saveCartToStorage();
        if (window.priceManagement && typeof window.priceManagement.updateBookingSummary === 'function') {
            window.priceManagement.updateBookingSummary();
        }
    }

    updateCartDisplay() {
        const cartItems = document.getElementById('cart-items');
        const cartTotal = document.getElementById('cart-total');

        if (!cartItems || !cartTotal) return;

        const products = Object.values(this.selectedProducts);

        const code = (window.appCurrency && window.appCurrency.code) ? window.appCurrency.code : 'EUR';
        if (products.length === 0) {
            cartItems.innerHTML = `
                <div class="text-center text-gray-500 py-4">
                    ${window.translations?.frontend?.no_items_in_cart || 'No items in cart'}
                </div>
            `;
            const sym0 = (window.appCurrency && window.appCurrency.symbol) ? window.appCurrency.symbol : '€';
            cartTotal.textContent = sym0 + '0.00 ' + code;
            return;
        }

        let html = '';
        let total = 0;

        products.forEach(product => {
            total += product.total;
            const sym = (window.appCurrency && window.appCurrency.symbol) ? window.appCurrency.symbol : '€';
            html += `
                <div class="flex items-center justify-between py-2 border-b border-gray-100">
                    <div class="flex-1">
                        <div class="font-medium text-gray-900">${product.name}</div>
                        <div class="text-sm text-gray-500">${sym}${product.price.toFixed(2)} ${code} × ${product.quantity}</div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="font-medium text-gray-900">${sym}${product.total.toFixed(2)} ${code}</span>
                        <button type="button"
                                class="text-red-500 hover:text-red-700 text-sm"
                                onclick="window.reservationForm.removeFromCart('${product.id}')">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        });

        cartItems.innerHTML = html;
        const sym2 = (window.appCurrency && window.appCurrency.symbol) ? window.appCurrency.symbol : '€';
        cartTotal.textContent = `${sym2}${total.toFixed(2)} ${code}`;
        if (window.priceManagement && typeof window.priceManagement.updateBookingSummary === 'function') {
            window.priceManagement.updateBookingSummary();
        }
    }

    showCartMessage(message, type = 'info') {
        // Create a temporary message element
        const messageEl = document.createElement('div');
        messageEl.className = `fixed top-4 right-4 px-4 py-2 rounded-lg text-white z-50 ${
            type === 'success' ? 'bg-green-500' : 'bg-blue-500'
        }`;
        messageEl.textContent = message;

        document.body.appendChild(messageEl);

        // Remove after 3 seconds
        setTimeout(() => {
            messageEl.remove();
        }, 3000);
    }

    saveCartToStorage() {
        sessionStorage.setItem('reservation_cart', JSON.stringify(this.selectedProducts));
    }

    loadCartFromStorage() {
        const cartData = sessionStorage.getItem('reservation_cart');
        if (cartData) {
            try {
                this.selectedProducts = JSON.parse(cartData);
                this.updateCartDisplay();
                if (window.priceManagement && typeof window.priceManagement.updateBookingSummary === 'function') {
                    window.priceManagement.updateBookingSummary();
                }
            } catch (e) {
                console.error('Error loading cart from storage:', e);
            }
        }
    }

    getCartTotal() {
        return Object.values(this.selectedProducts).reduce((total, product) => total + product.total, 0);
    }

    getCartTotalEur() {
        return Object.values(this.selectedProducts).reduce((total, product) => total + (product.total_eur || 0), 0);
    }

    getCartItems() {
        return Object.values(this.selectedProducts);
    }

    validateStepBeforeContinue(currentStep, nextStep) {
        switch (currentStep) {
            case 1:
                // Step 1: Vehicle must be selected
                return window.priceManagement && window.priceManagement.getSelectedVehicle() !== null;
            case 1.5:
                // Step 1.5: Products are optional, can always continue
                return true;
            case 2:
                // Step 2: All required fields must be filled
                return this.validateBookingDetails();
            case 3:
                // Step 3: Summary step, can always continue
                return true;
            case 4:
                // Step 4: Payment validation
                return this.validatePaymentDetails();
            default:
                return true;
        }
    }

    validateBookingDetails() {
        const requiredFields = [
            'pickup_location',
            'destination_address',
            'passenger_name',
            'passenger_email',
            'passenger_phone'
        ];

        let isValid = true;

        requiredFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (!field || !field.value.trim()) {
                isValid = false;
                this.showFieldError(fieldId, 'This field is required');
            } else {
                this.clearFieldError(fieldId);
            }
        });

        // Email validation
        const emailField = document.getElementById('passenger_email');
        if (emailField && emailField.value.trim()) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailField.value.trim())) {
                isValid = false;
                this.showFieldError('passenger_email', 'Please enter a valid email address');
            }
        }

        // Phone validation
        const phoneField = document.getElementById('passenger_phone');
        if (phoneField && phoneField.value.trim()) {
            const phoneRegex = /^[\+]?[0-9\s\-\(\)]{10,}$/;
            if (!phoneRegex.test(phoneField.value.trim())) {
                isValid = false;
                this.showFieldError('passenger_phone', 'Please enter a valid phone number');
            }
        }

        return isValid;
    }

    validatePaymentDetails() {
        const userType = document.querySelector('input[name="user_type"]:checked');

        if (!userType) {
            this.showMessage('Please select how you want to continue', 'error');
            return false;
        }

        if (userType.value === 'registered') {
            // For registered users, redirect to registration
            window.location.href = '/register';
            return false;
        }

        // For guest users, payment form should be visible
        const paymentForm = document.getElementById('payment-form');
        if (paymentForm && !paymentForm.classList.contains('hidden')) {
            return this.validateCardDetails();
        }

        return true;
    }

    validateCardDetails() {
        const requiredFields = [
            'card_number',
            'expiry_date',
            'cvv',
            'cardholder_name'
        ];

        let isValid = true;

        requiredFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (!field || !field.value.trim()) {
                isValid = false;
                this.showFieldError(fieldId, 'This field is required');
            } else {
                this.clearFieldError(fieldId);
            }
        });

        // Card number validation
        const cardNumber = document.getElementById('card_number');
        if (cardNumber && cardNumber.value.trim()) {
            const cardNumberClean = cardNumber.value.replace(/\s/g, '');
            if (cardNumberClean.length < 13 || cardNumberClean.length > 19) {
                isValid = false;
                this.showFieldError('card_number', 'Please enter a valid card number');
            }
        }

        // Expiry date validation
        const expiryDate = document.getElementById('expiry_date');
        if (expiryDate && expiryDate.value.trim()) {
            const expiryRegex = /^(0[1-9]|1[0-2])\/\d{2}$/;
            if (!expiryRegex.test(expiryDate.value.trim())) {
                isValid = false;
                this.showFieldError('expiry_date', 'Please enter a valid expiry date (MM/YY)');
            }
        }

        // CVV validation
        const cvv = document.getElementById('cvv');
        if (cvv && cvv.value.trim()) {
            const cvvRegex = /^\d{3,4}$/;
            if (!cvvRegex.test(cvv.value.trim())) {
                isValid = false;
                this.showFieldError('cvv', 'Please enter a valid CVV');
            }
        }

        return isValid;
    }

    showFieldError(fieldId, message) {
        const field = document.getElementById(fieldId);
        if (!field) return;

        // Remove existing error
        this.clearFieldError(fieldId);

        // Add error class
        field.classList.add('border-red-500', 'focus:ring-red-500', 'focus:border-red-500');
        field.classList.remove('border-gray-300', 'focus:ring-blue-500', 'focus:border-blue-500');

        // Create error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error text-red-500 text-sm mt-1';
        errorDiv.textContent = message;
        errorDiv.id = `${fieldId}-error`;

        // Insert after field
        field.parentNode.insertBefore(errorDiv, field.nextSibling);
    }

    clearFieldError(fieldId) {
        const field = document.getElementById(fieldId);
        if (!field) return;

        // Remove error classes
        field.classList.remove('border-red-500', 'focus:ring-red-500', 'focus:border-red-500');
        field.classList.add('border-gray-300', 'focus:ring-blue-500', 'focus:border-blue-500');

        // Remove error message
        const errorDiv = document.getElementById(`${fieldId}-error`);
        if (errorDiv) {
            errorDiv.remove();
        }
    }

    showMessage(message, type = 'info') {
        const messageEl = document.createElement('div');
        messageEl.className = `fixed top-4 right-4 px-4 py-2 rounded-lg text-white z-50 ${
            type === 'error' ? 'bg-red-500' :
            type === 'success' ? 'bg-green-500' : 'bg-blue-500'
        }`;
        messageEl.textContent = message;

        document.body.appendChild(messageEl);

        setTimeout(() => {
            messageEl.remove();
        }, 5000);
    }

    collectBookingData() {
        const selectedVehicle = window.priceManagement ? window.priceManagement.getSelectedVehicleData() : null;
        const cartItems = this.getCartItems();

        return {
            // Vehicle data
            vehicle: selectedVehicle,

            // Product data
            products: cartItems,

            // Booking details
            pickup_location: document.getElementById('pickup_location')?.value || '',
            destination_address: document.getElementById('destination_address')?.value || '',
            transfer_date: document.getElementById('default-datepicker')?.value || '',
            transfer_time: document.getElementById('time')?.value || '',
            is_round_trip: document.getElementById('default-checkbox')?.checked || false,
            return_date: document.getElementById('return_date')?.value || '',
            return_time: document.getElementById('return_time')?.value || '',
            flight_code: document.getElementById('flight_code')?.value || '',

            // Passenger details
            passenger_name: document.getElementById('passenger_name')?.value || '',
            passenger_email: document.getElementById('passenger_email')?.value || '',
            passenger_phone: document.getElementById('passenger_phone')?.value || '',
            passenger_count: document.getElementById('passenger-input')?.value || '1',

            // Original form data
            from_location: document.getElementById('from-input')?.value || '',
            to_location: document.getElementById('to-input')?.value || '',
            from_lat: document.getElementById('from-lat')?.value || '',
            from_lng: document.getElementById('from-lng')?.value || '',
            to_lat: document.getElementById('to-lat')?.value || '',
            to_lng: document.getElementById('to-lng')?.value || '',
            departure_date: document.getElementById('datepicker-format')?.value || '',

            // Payment data
            user_type: document.querySelector('input[name="user_type"]:checked')?.value || 'guest',
            card_data: this.collectCardData()
        };
    }

    collectCardData() {
        const userType = document.querySelector('input[name="user_type"]:checked');
        if (!userType || userType.value === 'registered') {
            return null;
        }

        return {
            card_number: document.getElementById('card_number')?.value || '',
            expiry_date: document.getElementById('expiry_date')?.value || '',
            cvv: document.getElementById('cvv')?.value || '',
            cardholder_name: document.getElementById('cardholder_name')?.value || '',
            additional_notes: document.getElementById('additional_notes')?.value || ''
        };
    }

    async processPayment() {
        try {
            const bookingData = this.collectBookingData();

            // Show loading state
            this.showPaymentLoading(true);

            // Create reservation first
            const reservationResponse = await fetch('/api/reservations', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(bookingData)
            });

            const reservationResult = await reservationResponse.json();

            if (!reservationResult.success) {
                throw new Error(reservationResult.message || 'Failed to create reservation');
            }

            // Process payment via service → may return 3D form
            const paymentData = {
                reservation_id: reservationResult.reservation.id,
                amount: this.calculateTotalAmount(),
                card: this.formatCardDataForPayment(bookingData.card_data),
                installment: 0,
                context: 'public'
            };

            const paymentResponse = await fetch('/api/payments/process', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(paymentData)
            });

            const paymentResult = await paymentResponse.json();

            if (paymentResult && paymentResult.success && paymentResult.model === '3D_SECURE' && paymentResult.form) {
                this.open3DPopupAndSubmit(paymentResult.form);
                return;
            }

            if (paymentResult && paymentResult.success && paymentResult.model === 'NON_SECURE') {
                this.showPaymentSuccess(reservationResult.reservation);
                return;
            }

            throw new Error((paymentResult && paymentResult.message) || 'Payment failed');

        } catch (error) {
            console.error('Payment processing error:', error);
            this.showMessage(error.message || 'Payment processing failed', 'error');
        } finally {
            this.showPaymentLoading(false);
        }
    }

    calculateTotalAmount() {
        const selected = window.priceManagement ? window.priceManagement.getSelectedVehicleData() : null;
        const vehiclePriceEur = selected ? (selected.price_eur || selected.price || 0) : 0;
        const productTotalEur = this.getCartTotalEur();
        let multiplier = 1;
        try {
            const roundTrip = document.getElementById('default-checkbox');
            if (roundTrip && roundTrip.checked) multiplier = 2;
        } catch (e) {}
        const base = (vehiclePriceEur + productTotalEur) * multiplier;
        return +base.toFixed(2);
    }

    formatCardDataForPayment(cardData) {
        if (!cardData) return null;

        const expiryParts = cardData.expiry_date.split('/');
        return {
            number: cardData.card_number.replace(/\s/g, ''),
            month: expiryParts[0],
            year: '20' + expiryParts[1],
            cvv: cardData.cvv,
            name: cardData.cardholder_name
        };
    }

    open3DPopupAndSubmit(formData) {
        const actionUrl = formData.action || formData.gateway || formData.url || '';
        const method = (formData.method || 'POST').toUpperCase();
        const inputs = formData.inputs || {};
        if (!actionUrl) {
            this.showMessage('3D form action is missing, please try again.', 'error');
            return;
        }
        const targetName = 'garanti3d_window_public';
        const w = 520, h = 680;
        const dualScreenLeft = window.screenLeft !== undefined ? window.screenLeft : window.screenX;
        const dualScreenTop = window.screenTop !== undefined ? window.screenTop : window.screenY;
        const width = window.innerWidth || document.documentElement.clientWidth || screen.width;
        const height = window.innerHeight || document.documentElement.clientHeight || screen.height;
        const left = ((width - w) / 2) + (dualScreenLeft || 0);
        const top = ((height - h) / 2) + (dualScreenTop || 0);
        const popup = window.open('', targetName, `scrollbars=yes,width=${w},height=${h},top=${top},left=${left}`);
        if (!popup) { this.showMessage('Please allow popups to continue.', 'error'); return; }

        const form = document.createElement('form');
        form.action = actionUrl;
        form.method = method;
        form.target = targetName;
        form.style.display = 'none';
        Object.keys(inputs).forEach(key => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = inputs[key];
            form.appendChild(input);
        });
        document.body.appendChild(form);

        const onMsg = (ev) => {
            try {
                const d = ev && ev.data;
                if (!d) return;
                // Support both new and legacy payloads
                const isNew = d.source === 'garanti-3d';
                const isLegacy = d.type === 'GARANTI_3D_RESULT';
                if (!isNew && !isLegacy) return;
                window.removeEventListener('message', onMsg);
                try { popup.close(); } catch (e) {}
                const ok = isNew ? !!d.success : !!d.success;
                const rid = isNew ? (d.reservationId || null) : (d.reservationId || null);
                if (ok) {
                    this.showPaymentSuccess({ id: rid });
                } else {
                    this.showMessage(d.message || 'Payment failed. Please try again.', 'error');
                }
            } catch (e) {}
        };
        window.addEventListener('message', onMsg);
        form.submit();
        setTimeout(() => { try { form.remove(); } catch(e){} }, 1000);
    }

    // Listen bank popup result
    bind3DMessageListener() {
        if (this.__bound3d) return;
        this.__bound3d = true;
        window.addEventListener('message', (ev) => {
            const data = ev && ev.data;
            if (!data || data.type !== 'GARANTI_3D_RESULT') return;
            if (data.success) {
                this.showPaymentSuccess({ id: data.reservationId });
            } else {
                this.showMessage('3D authentication failed. Please try another card or method.', 'error');
            }
        });
    }

    showPaymentLoading(show) {
        const completeBtn = document.getElementById('complete-payment-btn');
        if (completeBtn) {
            if (show) {
                completeBtn.disabled = true;
                completeBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>Processing...';
            } else {
                completeBtn.disabled = false;
                completeBtn.innerHTML = '<i class="fa-solid fa-lock mr-2"></i>Complete Payment';
            }
        }
    }

    showPaymentSuccess(reservation) {
        // Clear all form data
        this.clearAllData();

        // Show success message
        this.showMessage('Payment successful! Your reservation has been confirmed.', 'success');

        // Redirect to success page or show confirmation
        setTimeout(() => {
            window.location.href = `/reservations/${reservation.id}/success`;
        }, 2000);
    }

    clearAllData() {
        // Clear session storage
        sessionStorage.removeItem('reservation_prices');
        sessionStorage.removeItem('reservation_selected_vehicle');
        sessionStorage.removeItem('reservation_cart');

        // Clear form data
        const forms = document.querySelectorAll('form');
        forms.forEach(form => form.reset());

        // Reset selected vehicle
        if (window.priceManagement) {
            window.priceManagement.selectedVehicle = null;
        }

        // Reset cart
        this.selectedProducts = {};
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.reservationForm = new ReservationForm();

    // Global handler for all buttons using inline onclick="showStep(x)" (works for Continue and Back)
    document.addEventListener('click', function (event) {
        const btn = event.target && event.target.closest && event.target.closest('button');
        if (!btn) return;
        const attr = btn.getAttribute && btn.getAttribute('onclick');
        if (!attr || attr.indexOf('showStep(') === -1) return;

        // Parse next step
        const m = attr.match(/showStep\(([^)]+)\)/);
        if (!m || !m[1]) return;
        const raw = String(m[1]).replace(/['"]/g, '');
        const next = parseFloat(raw);
        console.log('Global click → showStep', { next, raw });

        if (typeof window.showStep === 'function') {
            window.showStep(next);
        }

        // Fallback DOM toggle in case showStep is overridden or blocked
        try {
            const fromId = 'step-' + String(window.reservationForm?.currentStep ?? '').replace('.', '-');
            const toId = 'step-' + String(next).replace('.', '-');
            const fromEl = document.getElementById(fromId);
            const toEl = document.getElementById(toId);
            if (fromEl && toEl) {
                fromEl.classList.add('hidden');
                toEl.classList.remove('hidden');
                console.log('DOM fallback toggled', { fromId, toId });
            }
            // If user clicks Edit to go back to step 1, close modal so main form is editable
            if (next === 1) {
                if (typeof window.closeReservationModal === 'function') {
                    window.closeReservationModal();
                } else {
                    const modal = document.getElementById('reservation-modal');
                    if (modal) {
                        modal.classList.add('hidden');
                        modal.classList.remove('show');
                    }
                }
                setTimeout(() => {
                    const fi = document.getElementById('from-input');
                    if (fi) fi.focus();
                }, 50);
            }
        } catch (e) {
            console.error('DOM fallback error', e);
        }
    }, true);
});

// Static wiring for step navigation (explicit, non-dynamic)
ReservationForm.prototype.attachStaticStepHandlers = function() {
    const map = [
        { from: '1',   selector: '#step-1 button[onclick*="showStep(1.5)"]', to: '1.5' },
        { from: '1.5', selector: '#step-1-5 button[onclick*="showStep(1)"]',   to: '1'   },
        { from: '1.5', selector: '#step-1-5 button[onclick*="showStep(2)"]',   to: '2'   },
        { from: '2',   selector: '#step-2 button[onclick*="showStep(1.5)"]',   to: '1.5' },
        { from: '2',   selector: '#step-2 button[onclick*="showStep(3)"]',     to: '3'   },
        { from: '3',   selector: '#step-3 button[onclick*="showStep(2)"]',     to: '2'   },
        { from: '3',   selector: '#step-3 button[onclick*="showStep(4)"]',     to: '4'   },
        { from: '4',   selector: '#step-4 button[onclick*="showStep(3)"]',     to: '3'   },
    ];

    const goTo = (fromStep, toStep) => {
        const fromId = 'step-' + String(fromStep).replace('.', '-');
        const toId   = 'step-' + String(toStep).replace('.', '-');
        const fromEl = document.getElementById(fromId);
        const toEl   = document.getElementById(toId);
        if (fromEl && toEl) {
            fromEl.classList.add('hidden');
            toEl.classList.remove('hidden');
            this.currentStep = (toStep === 1.5 ? 1.5 : (toStep === 1 ? 1 : parseFloat(toStep)));
            console.log('Static goTo executed', { fromId, toId });
        } else {
            console.warn('Static goTo elements missing', { fromId, toId, hasFrom: !!fromEl, hasTo: !!toEl });
        }
    };

    map.forEach(rule => {
        const buttons = document.querySelectorAll(rule.selector);
        if (!buttons || buttons.length === 0) return;
        buttons.forEach((btn) => {
            if (btn.__staticBound) return;
            btn.__staticBound = true;
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                goTo(rule.from, rule.to);
            });
        });
    });
};

// Global functions for onclick handlers
function showStep(stepNumber) {
    if (window.reservationForm) {
        const currentStep = window.reservationForm.currentStep;

        // Validate before proceeding
        if (window.reservationForm.validateStepBeforeContinue(currentStep, stepNumber)) {
            window.reservationForm.showStep(stepNumber);
            if (stepNumber === 1) {
                setTimeout(() => {
                    const fi = document.getElementById('from-input');
                    if (fi) fi.focus();
                }, 50);
            }
        } else {
            // Show error message or prevent navigation
            console.log('Validation failed, cannot proceed to step', stepNumber);
        }
    }
}

function processPayment() {
    if (window.reservationForm) {
        window.reservationForm.processPayment();
    }
}
