<div class="w-full bg-white rounded-xl p-8">
    <h3 class="text-2xl text-colored-secondary font-bold mb-4">{{ __('frontend.booking_summary') }}</h3>
    <div class="flex flex-col md:flex-row md:justify-between md:items-center w-full gap-3">
        <div class="flex flex-wrap gap-x-4 gap-y-2 items-center justify-start flex-1 min-w-0">
            <div class="pr-2 sm:pr-4 flex items-center gap-2 min-w-0">
                <i class="fa-solid fa-location-dot text-colored-main"></i> <span
                    class="text-base text-colored-secondary booking-summary-from truncate">-</span>
            </div>
            <div class="px-2 sm:px-4">
                <i class="fa-solid fa-arrow-right text-colored-main"></i>
            </div>
            <div class="px-2 sm:px-4 flex items-center gap-2 min-w-0">
                <i class="fa-solid fa-location-dot text-colored-main"></i> <span
                    class="text-base text-colored-secondary booking-summary-to truncate">-</span>
            </div>
            <div class="px-2 sm:px-4 text-colored-main">
                |
            </div>
            <div class="px-2 sm:px-4 flex items-center gap-2 min-w-0">
                <i class="fa-solid fa-calendar-days text-colored-main"></i> <span
                    class="text-base text-colored-secondary booking-summary-date truncate">-</span>
            </div>
            <div class="px-2 sm:px-4 text-colored-main">
                |
            </div>
            <div class="px-2 sm:px-4 text-colored-main flex items-center gap-2">
                <i class="fa-solid fa-user text-colored-main"></i> <span
                    class="text-base text-colored-secondary booking-summary-passengers">- {{ __('frontend.person') }}</span>
            </div>
        </div>
        <div class="mt-3 md:mt-0">
            <button class="rounded-full bg-colored-main text-white px-5 py-3 md:px-6 md:py-4" type="button" onclick="showStep(1)">
                {{ __('frontend.edit_details') }}
            </button>
        </div>
    </div>
</div>
