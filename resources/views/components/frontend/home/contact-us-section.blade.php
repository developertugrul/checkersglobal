@props(['page' => null])
<section class="container mx-auto py-16">
    <div class="flex items-center justify-between gap-2">
        <h1 class="text-[#808D99] text-4xl font-semibold mb-12">{{ __('frontend.contact_us') }}</h1>
        <span class="bg-[#D9ECFF] text-[#0080FF] text-xs font-medium me-2 px-3 py-1 rounded-full">
            <i class="fa-solid fa-location-crosshairs text-[#0080FF]"></i> <span class="text-base text-[#0080FF] font-semibold">{{ __('frontend.we_are_available_24_7') }}</span>
        </span>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        @php($support = optional($page?->details)->firstWhere('section_key','contact_support'))
        @php($corp = optional($page?->details)->firstWhere('section_key','contact_corporate'))
        <div class="col-span-1">
            <h2 class="text-colored-main text-2xl">
                {{ __('frontend.customer_support') }}
            </h2>

            <ul class="space-y-4 text-left text-gray-500 dark:text-gray-400 mt-8">
                @php($supportVals = explode('|', (string)($support?->getTranslation('content', app()->getLocale()) ?? '')))
                @if(!empty($supportVals[0]))
                <li class="flex items-center space-x-3 rtl:space-x-reverse">
                    <i class="fa-solid fa-envelope text-colored-main"></i>
                    <a href="mailto:{{ $supportVals[0] }}" class="text-lg text-[#808D99]">{{ $supportVals[0] }}</a>
                </li>
                @endif
                @if(!empty($supportVals[1]))
                <li class="flex items-center space-x-3 rtl:space-x-reverse">
                    <i class="fa-solid fa-phone text-colored-main"></i>
                    <a href="tel:{{ $supportVals[1] }}" class="text-lg text-[#808D99]">{{ $supportVals[1] }}</a>
                </li>
                @endif
                <li class="flex items-center space-x-3 rtl:space-x-reverse">
                    <i class="fa-solid fa-location text-colored-main"></i>
                    <a href="#" class="text-lg text-[#808D99]">63/1 Frunze St., Novosibirsk, Russia, 630112</a>
                </li>
            </ul>

        </div>
        <div class="col-span-1">
            <h2 class="text-colored-main text-2xl">
                {{ __('frontend.corporate_clients_and_partners') }}
            </h2>

            <ul class="space-y-4 text-left text-gray-500 dark:text-gray-400 mt-8">
                @php($corpVals = explode('|', (string)($corp?->getTranslation('content', app()->getLocale()) ?? '')))
                @if(!empty($corpVals[0]))
                <li class="flex items-center space-x-3 rtl:space-x-reverse">
                    <i class="fa-solid fa-envelope text-colored-main"></i>
                    <a href="mailto:{{ $corpVals[0] }}" class="text-lg text-[#808D99]">{{ $corpVals[0] }}</a>
                </li>
                @endif
                @if(!empty($corpVals[1]))
                <li class="flex items-center space-x-3 rtl:space-x-reverse">
                    <i class="fa-solid fa-phone text-colored-main"></i>
                    <a href="tel:{{ $corpVals[1] }}" class="text-lg text-[#808D99]">{{ $corpVals[1] }}</a>
                </li>
                @endif
            </ul>
        </div>
    </div>
</section>
