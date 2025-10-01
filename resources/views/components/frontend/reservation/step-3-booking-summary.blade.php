<div class="step-3 hidden" id="step-3">
    <div class="flex gap-2 items-center justify-between">
        <x-frontend.reservation.reservation-detail-header
            head="{{ __('frontend.your_booking_voucher') }}"
            desc="{{ __('frontend.from') }} september 20 {{ __('frontend.to') }} september 25"
        />
        <x-frontend.reservation.reservation-stepper :step="3"/>
    </div>
    <div class="mt-4 bg-white text-colored-secondary p-8 rounded-lg shadow-sm">
        <h3 class="text-lg lg:text-xl font-semibold">{{ __('frontend.booking_summary') }}</h3>
        <p class="flex items-center justify-start gap-4 my-4">
            <span><i class="fa-solid fa-location-dot text-colored-main"></i> <span class="text-base booking-summary-from">-</span></span>
            <span><i class="fa-solid fa-arrow-right-arrow-left text-colored-main"></i></span>
            <span><i class="fa-solid fa-location-dot text-colored-main"></i> <span class="text-base booking-summary-to">-</span></span>
            <span>|</span>
            <span><i class="fa-solid fa-calendar text-colored-main"></i> <span class="booking-summary-date">-</span></span>
            <span><i class="fa-solid fa-clock text-colored-main"></i> <span class="booking-summary-time">-</span></span>
            <span>|</span>
            <span><i class="fa-solid fa-user text-colored-main"></i> <span class="booking-summary-passengers">-</span></span>
            <span><i class="fa-solid fa-suitcase text-colored-main"></i> <span class="booking-summary-luggage">-</span></span>
        </p>
        <h3 class="text-xl lg:text-2xl font-semibold my-8">{{ __('reservation.extra_information') }}</h3>
        <div class="w-full flex items-center justify-start gap-8">
            <div class="flex flex-col gap-2">
                <span class="text-base">{{__('reservation.vehicle_class')}}</span>
                <span class="text-base booking-summary-vehicle">-</span>
            </div>
            <div>
                <span class="text-base">{{__('reservation.total_price')}}</span>
                <span class="text-base booking-summary-price">-</span>
            </div>
        </div>
        <h3 class="text-xl lg:text-2xl font-semibold my-8">{{ __('reservation.passenger_information') }}</h3>
        <div class="w-full flex items-center justify-start gap-8">
            <div class="flex flex-col gap-2">
                <span class="text-base">{{__('reservation.name_surname')}}</span>
                <span class="text-base booking-summary-name">-</span>
            </div>
            <div>
                <span class="text-base">{{__('reservation.email')}}</span>
                <span class="text-base booking-summary-email">-</span>
            </div>
            <div>
                <span class="text-base">{{__('reservation.phone')}}</span>
                <span class="text-base booking-summary-phone">-</span>
            </div>
            <div>
                <button class="btn-colored-main text-base px-4 py-2 rounded-full">{{ __('reservation.download_pdf') }}</button>
            </div>
        </div>
    </div>
    <div class="flex justify-between mt-6">
        <button type="button" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-full hover:bg-gray-50" onclick="showStep(2)">
            {{ __('frontend.back') }}
        </button>
        <button type="button" class="px-6 py-3 btn-colored-main rounded-full" onclick="showStep(4)">
            {{ __('reservation.continue_to_payment') }}
        </button>
    </div>
</div>
