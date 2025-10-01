<div class="step-2 hidden" id="step-2">
    <div class="flex gap-2 items-center justify-between">
        <x-frontend.reservation.reservation-detail-header
            head="{{ __('frontend.complete_booking') }}"
            desc="{{ __('frontend.complete_booking_text') }}"
        />
        <x-frontend.reservation.reservation-stepper :step="2"/>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 py-8">
        <div class="col-span-1 lg:col-span-2 grid grid-cols-1 lg:grid-cols-2 gap-4 bg-white rounded-lg shadow-sm p-6">
            <div class="col-span-1">
                <label for="pickup_location" class="block mb-2 text-sm font-medium text-gray-900">{{ __('reservation.pickup_location') }}</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                        <i class="fa-solid fa-location-dot text-colored-main"></i>
                    </div>
                    <input type="text" id="pickup_location" name="pickup_location" readonly class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" placeholder="">
                </div>
            </div>
            <div class="col-span-1">
                <label for="destination_address" class="block mb-2 text-sm font-medium text-gray-900">{{ __('reservation.destination_address') }}</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                        <i class="fa-solid fa-location-dot text-colored-main"></i>
                    </div>
                    <input type="text" id="destination_address" name="destination_address" readonly class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" placeholder="">
                </div>
            </div>
            <div class="col-span-1">
                <label for="default-datepicker" class="block mb-2 text-sm font-medium text-gray-900">{{ __('reservation.date_of_transfer') }}</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                        <i class="fa-solid fa-calendar text-colored-main"></i>
                    </div>
                    <input datepicker type="text" id="default-datepicker" readonly class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" required>
                </div>
            </div>
            <div class="col-span-1">
                <label for="time" class="block mb-2 text-sm font-medium text-gray-900">{{ __('reservation.time_of_transfer') }}</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                        <i class="fa-solid fa-calendar text-colored-main"></i>
                    </div>
                    <input type="time" id="time" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" min="00:00" max="23:59" value="" required>
                </div>
            </div>
            <div class="col-span-1">
                <div class="relative flex items-center gap-2">
                    <input id="default-checkbox" type="checkbox" value="" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-blue-500 focus:ring-2">
                    <label for="default-checkbox" class="text-sm font-medium text-gray-900">{{ __('reservation.is_round_trip') }}</label>
                </div>
            </div>
            <div id="return-fields" class="col-span-1 lg:col-span-2 grid grid-cols-1 lg:grid-cols-2 gap-4 hidden">
                <div class="col-span-1">
                    <label for="return_date" class="block mb-2 text-sm font-medium text-gray-900">{{ __('reservation.date_of_transfer') }} ({{ __('price_lists.labels.round_trip') }})</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                            <i class="fa-solid fa-calendar text-colored-main"></i>
                        </div>
                        <input datepicker type="text" id="return_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5">
                    </div>
                </div>
                <div class="col-span-1">
                    <label for="return_time" class="block mb-2 text-sm font-medium text-gray-900">{{ __('reservation.time_of_transfer') }} ({{ __('price_lists.labels.round_trip') }})</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                            <i class="fa-solid fa-clock text-colored-main"></i>
                        </div>
                        <input type="time" id="return_time" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" min="00:00" max="23:59" value="">
                    </div>
                </div>
            </div>
            <div class="col-span-1 md:col-span-2 py-8">
                <hr>
            </div>
            <div class="col-span-1 md:col-span-2 mb-2">
                <h3 class="text-xl lg:text-2xl mb-2 text-colored-secondary font-bold">{{__('reservation.passenger_information')}}</h3>
            </div>
            <div class="col-span-1">
                <label for="passenger_name" class="block mb-2 text-sm font-medium text-gray-900">{{ __('reservation.name_and_surname') }}</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                        <i class="fa-solid fa-user text-colored-main"></i>
                    </div>
                    <input type="text" id="passenger_name" name="passenger_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" placeholder="{{ __('reservation.name_and_surname') }}" required>
                </div>
            </div>
            <div class="col-span-1">
                <label for="flight_code" class="block mb-2 text-sm font-medium text-gray-900">{{ __('reservation.filters.flight_info') }}</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                        <i class="fa-solid fa-plane text-colored-main"></i>
                    </div>
                    <input type="text" id="flight_code" name="flight_code" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" placeholder="TK1234">
                </div>
            </div>
            <div class="col-span-1">
                <label for="passenger_total" class="block mb-2 text-sm font-medium text-gray-900">{{ __('reservation.passenger_including_children') }}</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                        <i class="fa-solid fa-users text-colored-main"></i>
                    </div>
                    <input type="number" id="passenger_total" readonly class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" placeholder="{{ __('reservation.passenger_including_children') }}">
                </div>
            </div>
            <div class="col-span-1">
                <label for="passenger_email" class="block mb-2 text-sm font-medium text-gray-900">{{ __('reservation.email') }}</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                        <i class="fa-solid fa-envelope text-colored-main"></i>
                    </div>
                    <input type="email" id="passenger_email" name="passenger_email" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" placeholder="{{ __('reservation.email') }}" required>
                </div>
            </div>
            <div class="col-span-1">
                <label for="passenger_phone" class="block mb-2 text-sm font-medium text-gray-900">{{ __('reservation.phone') }}</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                        <i class="fa-solid fa-phone text-colored-main"></i>
                    </div>
                    <input type="tel" id="passenger_phone" name="passenger_phone" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" placeholder="{{ __('reservation.phone') }}" required>
                </div>
            </div>
        </div>
        <div class="col-span-1 bg-white rounded-lg shadow-sm p-6 flex flex-col gap-2 items-start justify-start text-colored-secondary">
            <img src="{{ asset('images/vehicles/vehicle.png') }}" alt="" class="w-full h-auto object-cover rounded-lg shadow shadow-gray-300 vehicle-image">
            <div class="flex items-center justify-between w-full">
                <span class="text-base font-semibold booking-summary-vehicle">-</span>
                <span class="flex items-center justify-end text-end gap-2">
                    <i class="fa-solid fa-user"></i> <span class="booking-summary-passengers">-</span>
                    <i class="fa-solid fa-suitcase"></i> <span class="booking-summary-luggage">-</span>
                </span>
            </div>
            <div class="w-full py-4">
                <hr>
            </div>
            <div class="w-full">
                <span class="text-xl lg:text-2xl">{{ __('frontend.booking_summary') }}</span>
            </div>
            <div class="flex items-center justify-between w-full gap-2 my-4">
                <div class="flex-1">
                    <div><i class="fa-solid fa-location-dot"></i> <span class="text-base booking-summary-from">-</span></div>
                    <div><i class="fa-solid fa-location-dot"></i> <span class="text-base booking-summary-to">-</span></div>
                </div>
                <div>
                    <i class="fa-solid fa-up-down text-colored-main text-4xl font-bold"></i>
                </div>
            </div>
            <div class="w-full gap-2 my-4">
                <div class="flex items-center justify-between w-full">
                    <span><i class="fa-solid fa-calendar-days"></i> <span class="booking-summary-date">-</span></span>
                    <span class="booking-summary-price">-</span>
                </div>
            </div>
            <div class="w-full gap-2">
                <div class="flex items-center justify-between w-full">
                    <span><i class="fa-solid fa-calendar-days"></i> Total:</span>
                    <span class="booking-summary-price">-</span>
                </div>
            </div>
        </div>
    </div>
    <div class="flex justify-between mt-6">
        <button type="button" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-full hover:bg-gray-50" onclick="showStep(1)">
            {{ __('frontend.back') }}
        </button>
        <button type="button" class="px-6 py-3 btn-colored-main rounded-full opacity-50 cursor-not-allowed" onclick="showStep(3)" disabled>
            {{ __('frontend.continue') }}
        </button>
    </div>
</div>
