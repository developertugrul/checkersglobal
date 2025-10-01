@props(['page' => null])
<section class="container py-16 mx-auto">
    <h1 class="text-[#808D99] text-4xl font-semibold mb-12">{{ __('frontend.for_agents_and_drivers_who_value_clarity') }}</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        @php($agency = optional($page?->details)->firstWhere('section_key','partner_agency'))
        @php($driver = optional($page?->details)->firstWhere('section_key','partner_driver'))
        <div class="col-span-1">
            @php($agencyImg = $agency?->getTranslation('media', app()->getLocale()))
            <div class="bg-partner relative" style="background: url('{{ $agencyImg ? asset($agencyImg) : asset('images/agency-partner.jpg') }}')">
                <div class="gradient-shadow p-8 flex flex-col justify-between items-start">
                    <span class="bg-[#2B2F33] text-white text-sm font-medium me-2 px-2.5 py-0.5 rounded-sm ">
                        {{ __('frontend.for_agents_and_business_travelers') }}
                    </span>
                    <div class="">
                        <h2 class="text-2xl text-white ">{{ $agency?->getTranslation('title', app()->getLocale()) ?? __('frontend.stop_losing_clients_at_the_curb') }}</h2>
                        <p class="text-[#CED4D9] text-lg">{{ $agency?->getTranslation('content', app()->getLocale()) ?? __('frontend.stop_losing_clients_at_the_curb_text') }}</p>
                    </div>
                    <div class="flex items-end justify-end w-full">
                        <a href="#" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-full text-sm px-5 py-2.5 me-2 mb-2 ">
                            {{ __('frontend.become_a_partner') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-span-1 ">
            @php($driverImg = $driver?->getTranslation('media', app()->getLocale()))
            <div class="bg-partner closer relative" style="background: url('{{ $driverImg ? asset($driverImg) : asset('images/taxi-partner.jpg') }}')">
                <div class="gradient-shadow p-8 flex flex-col justify-between items-start">
                    <span class="bg-[#2B2F33] text-white text-sm font-medium me-2 px-2.5 py-0.5 rounded-sm ">
                        {{ __('frontend.for_drivers') }}
                    </span>
                    <div class="">
                        <h2 class="text-2xl text-white ">{{ $driver?->getTranslation('title', app()->getLocale()) ?? __('frontend.no_more_empty_miles_or_chasing_payments') }}</h2>
                        <p class="text-[#CED4D9] text-lg">{{ $driver?->getTranslation('content', app()->getLocale()) ?? __('frontend.no_more_empty_miles_or_chasing_payments_text') }}</p>
                    </div>
                    <div class="flex items-end justify-end w-full">
                        <a href="#" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-full text-sm px-5 py-2.5 me-2 mb-2 ">
                            {{ __('frontend.become_a_partner') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
