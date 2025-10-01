<div class="step-1" id="step-1">
    <div class="flex gap-2 items-center justify-between">
        <x-frontend.reservation.reservation-detail-header
            head="{{ __('frontend.choose_the_vehicle_class') }}"
            desc="{{ __('frontend.choose_the_vehicle_class_text') }}"
        />
        <x-frontend.reservation.reservation-stepper :step="1"/>
    </div>
    <div class="flex flex-col gap-4 items-start justify-start my-4">
        <!-- Booking summary -->
        <x-frontend.reservation.booking-summary/>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" id="vehicle-grid">
        <!-- Vehicle cards will be loaded dynamically -->
        <div class="col-span-full text-center py-8">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
            <p class="mt-2 text-gray-500">{{ __('frontend.loading_vehicles') }}</p>
        </div>
    </div>
    <div class="flex gap-4 items-center justify-center w-full">
        <x-frontend.reservation.vehicle-class-types/>
    </div>
    

    
    <div class="flex justify-end mt-6">
        <button type="button" class="px-6 py-3 btn-colored-main rounded-full opacity-50 cursor-not-allowed" onclick="showStep(1.5)" disabled>
            {{ __('frontend.continue') }}
        </button>
    </div>
</div>
