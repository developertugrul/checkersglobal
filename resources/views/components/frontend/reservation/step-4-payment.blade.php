<div class="step-4 hidden" id="step-4">
    <div class="flex gap-2 items-center justify-between">
        <x-frontend.reservation.reservation-detail-header
            head="{{ __('frontend.payment_information') }}"
            desc="{{ __('frontend.complete_your_payment') }}"
        />
        <x-frontend.reservation.reservation-stepper :step="4"/>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 py-8">
        <!-- Payment Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <!-- User Type Selection -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('frontend.continue_as') }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="relative">
                            <input type="radio" id="guest-user" name="user_type" value="guest" class="sr-only" @guest checked @endguest @auth disabled @endauth>
                            <label for="guest-user" class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500 transition-colors user-type-option">
                                <div class="flex-shrink-0">
                                    <div class="w-6 h-6 border-2 border-gray-300 rounded-full flex items-center justify-center">
                                        <div class="w-3 h-3 bg-blue-600 rounded-full @guest hidden @endguest"></div>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900">{{ __('frontend.continue_as_guest') }}</div>
                                    <div class="text-sm text-gray-500">{{ __('frontend.quick_checkout') }}</div>
                                </div>
                            </label>
                        </div>
                        <div class="relative">
                            <input type="radio" id="registered-user" name="user_type" value="registered" class="sr-only" @auth checked @endauth>
                            <label for="registered-user" class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500 transition-colors user-type-option">
                                <div class="flex-shrink-0">
                                    <div class="w-6 h-6 border-2 border-gray-300 rounded-full flex items-center justify-center">
                                        <div class="w-3 h-3 bg-blue-600 rounded-full @auth '' @else hidden @endauth"></div>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900">{{ __('frontend.create_account') }}</div>
                                    <div class="text-sm text-gray-500">{{ __('frontend.save_for_future') }}</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Payment Form (initially hidden for guest users) -->
                <div id="payment-form" class="hidden">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">{{ __('frontend.payment_details') }}</h3>

                    <!-- Credit Card Form -->
                    <div class="space-y-6">
                        <!-- Card Number -->
                        <div>
                            <label for="card_number" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ __('frontend.card_number') }}
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-credit-card text-gray-400"></i>
                                </div>
                                <input type="text"
                                       id="card_number"
                                       name="card_number"
                                       class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-lg tracking-wider"
                                       placeholder="1234 5678 9012 3456"
                                       maxlength="19"
                                       oninput="formatCardNumber(this)">
                            </div>
                        </div>

                        <!-- Card Details Row -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Expiry Date -->
                            <div>
                                <label for="expiry_date" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('frontend.expiry_date') }}
                                </label>
                                <input type="text"
                                       id="expiry_date"
                                       name="expiry_date"
                                       class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="MM/YY"
                                       maxlength="5"
                                       oninput="formatExpiryDate(this)">
                            </div>

                            <!-- CVV -->
                            <div>
                                <label for="cvv" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('frontend.cvv') }}
                                </label>
                                <input type="text"
                                       id="cvv"
                                       name="cvv"
                                       class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="123"
                                       maxlength="4"
                                       oninput="formatCVV(this)">
                            </div>

                            <!-- Card Type -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('frontend.card_type') }}
                                </label>
                                <div class="flex space-x-2">
                                    <div class="w-10 h-6 bg-blue-600 rounded flex items-center justify-center">
                                        <span class="text-white text-xs font-bold">VISA</span>
                                    </div>
                                    <div class="w-10 h-6 bg-orange-500 rounded flex items-center justify-center">
                                        <span class="text-white text-xs font-bold">MC</span>
                                    </div>
                                    <div class="w-10 h-6 bg-green-600 rounded flex items-center justify-center">
                                        <span class="text-white text-xs font-bold">AMEX</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Cardholder Name -->
                        <div>
                            <label for="cardholder_name" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ __('frontend.cardholder_name') }}
                            </label>
                            <input type="text"
                                   id="cardholder_name"
                                   name="cardholder_name"
                                   class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="{{ __('frontend.full_name_on_card') }}">
                        </div>

                        <!-- Additional Notes -->
                        <div>
                            <label for="additional_notes" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ __('frontend.additional_notes') }}
                            </label>
                            <textarea id="additional_notes"
                                      name="additional_notes"
                                      rows="4"
                                      class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                                      placeholder="{{ __('frontend.special_requests_notes') }}"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Inline Register Account Form -->
                <div id="register-account" class="hidden">
                    <div class="py-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ __('frontend.create_account_to_continue') }}</h3>
                        <p class="text-gray-600 mb-4">{{ __('frontend.create_account_benefits') }}</p>
                        <form id="inline-register-form" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.full_name') }}</label>
                                    <input type="text" name="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.username') }}</label>
                                    <input type="text" name="username" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.email_address') }}</label>
                                    <input type="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.password') }}</label>
                                    <input type="password" name="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.confirm_password') }}</label>
                                    <input type="password" name="password_confirmation" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                                </div>
                                <div class="hidden">
                                    <input type="hidden" name="user_type" value="customer">
                                </div>
                            </div>
                            <div class="flex items-center justify-between">
                                <button type="button" id="inline-register-submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">{{ __('frontend.create_account') }}</button>
                                <div id="inline-register-status" class="text-sm"></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm p-6 sticky top-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('frontend.order_summary') }}</h3>

                <!-- Trip Details -->
                <div class="space-y-4 mb-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fa-solid fa-location-dot text-blue-600 text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <div class="text-sm font-medium text-gray-900 order-from">-</div>
                            <div class="text-xs text-gray-500">{{ __('reservation.pickup_location') }}</div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fa-solid fa-location-dot text-green-600 text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <div class="text-sm font-medium text-gray-900 order-to">-</div>
                            <div class="text-xs text-gray-500">{{ __('reservation.destination_address') }}</div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fa-solid fa-calendar text-purple-600 text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <div class="text-sm font-medium text-gray-900 order-datetime">-</div>
                            <div class="text-xs text-gray-500">{{ __('reservation.date_of_transfer') }} & {{ __('reservation.time_of_transfer') }}</div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
                            <i class="fa-solid fa-users text-orange-600 text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <div class="text-sm font-medium text-gray-900 order-passengers">-</div>
                            <div class="text-xs text-gray-500 order-vehicle">-</div>
                        </div>
                    </div>
                </div>

                <!-- Price Breakdown -->
                <div class="border-t pt-4 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">{{ __('frontend.base_price') }}</span>
                        <span class="font-medium order-base">€0.00</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">{{ __('frontend.tax') }}</span>
                        <span class="font-medium order-tax">€0.00</span>
                    </div>
                    <div class="border-t pt-3">
                        <div class="flex justify-between text-lg font-semibold">
                            <span>{{ __('frontend.total') }}</span>
                            <span class="text-blue-600 order-total">€0.00</span>
                        </div>
                    </div>
                </div>

                <!-- Payment Security -->
                <div class="mt-6 pt-4 border-t">
                    <div class="flex items-center justify-center space-x-2 text-sm text-gray-500">
                        <i class="fa-solid fa-lock"></i>
                        <span>{{ __('frontend.secure_payment') }}</span>
                    </div>
                    <div class="flex items-center justify-center space-x-4 mt-2">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/visa/visa-original.svg" alt="Visa" class="h-6">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mastercard/mastercard-original.svg" alt="Mastercard" class="h-6">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/paypal/paypal-original.svg" alt="PayPal" class="h-6">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Buttons -->
    <div class="flex justify-between mt-6">
        <button type="button" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors" onclick="showStep(3)">
            <i class="fa-solid fa-arrow-left mr-2"></i>
            {{ __('frontend.back') }}
        </button>
        <button type="button" id="complete-payment-btn" class="px-8 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors hidden" onclick="processPayment()">
            <i class="fa-solid fa-lock mr-2"></i>
            {{ __('frontend.complete_payment') }}
        </button>
    </div>
</div>
