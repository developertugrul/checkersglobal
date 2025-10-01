<x-layout.frontend.landing-layout>
    <div class="bg-[#F7FBFF] pb-16 pt-40 md:pb-36 md:pt-12 relative">
        @php($heroMedia = optional($page?->details->firstWhere('section_key','hero'))?->getTranslation('media', app()->getLocale()))
        <img src="{{ $heroMedia ? asset($heroMedia) : asset('images/checkers-global-vip-taxi-2.webp') }}" alt="Checkers Global VIP Taxi" class="absolute top-0 right-0 max-w-sm md:max-w-2xl lg:max-w-2xl xl:max-w-4xl h-auto" loading="lazy">
        <x-frontend.home.intro-section :page="$page"/>
        <x-frontend.reservation.reservation-form :categories="$categories" :products="$products" />
    </div>
    <div class="px-4 lg:px-0">
        <x-frontend.home.what-make-us-section :page="$page"/>
        <x-frontend.home.partner-ship-section :page="$page"/>
        <x-frontend.home.contact-us-section :page="$page"/>
    </div>
</x-layout.frontend.landing-layout>
