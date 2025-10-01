@php($settings = \App\Helpers\Settings::get())
<div class="bg-colored-main rounded-t-4xl  text-white py-8 mt-12">
    <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 justify-start items-start">
        <div class="col-span-1">
            <h6 class="flex items-center gap-2">
                <img src="{{ $settings->logo_path ? asset($settings->logo_path) : asset('images/checkers-logo.webp') }}" loading="lazy" alt="CheckersGlobal Logo"
                     class="h-8 w-8">
                <span>
                    {{ $settings->site_name ?? 'CheckersGlobal' }}
                </span>
            </h6>
            <a href="https://www.tursab.org.tr/tr/ddsv" class="block" target="_blank" rel="nofollow">
                <img src="{{ asset('images/tursab-dvs-12733.webp') }}" alt="Tursab DVS No" class="w-full h-auto my-4">
            </a>
            <ul class="flex flex-col gap-2 text-sm text-white text-[16px]">
                @if($settings->primary_phone)
                <li>
                    <a href="tel:{{ $settings->primary_phone }}" class="hover:underline">
                        {{ $settings->primary_phone }}
                    </a>
                </li>
                @endif
                @if($settings->primary_email)
                <li>
                    <a href="mailto:{{ $settings->primary_email }}" class="hover:underline">
                        {{ $settings->primary_email }}
                    </a>
                </li>
                @endif
            </ul>
        </div>
        <div class="col-span-1">
            <h6 class="text-[18px] font-semibold text-white mb-6">{{__('frontend.follow_our_socials')}}</h6>
            <ul class="flex flex-col gap-2 text-sm text-white text-[16px]">
                @if($settings->instagram_url)
                <li>
                    <a href="{{ $settings->instagram_url }}">
                        <i class="fa-brands fa-instagram"></i> <span>@instagram</span>
                    </a>
                </li>
                @endif
                @if($settings->youtube_url)
                <li>
                    <a href="{{ $settings->youtube_url }}">
                        <i class="fa-brands fa-youtube"></i> <span>@youtube</span>
                    </a>
                </li>
                @endif
                @if($settings->facebook_url)
                <li>
                    <a href="{{ $settings->facebook_url }}">
                        <i class="fa-brands fa-facebook"></i> <span>Facebook</span>
                    </a>
                </li>
                @endif
            </ul>
        </div>
        <div class="col-span-1">
            <h6 class="text-[18px] font-semibold text-white mb-6">{{__('frontend.partner_programs')}}</h6>
            <ul class="flex flex-col gap-2 text-sm text-white text-[16px]">
                <li>
                    <a href="{{ route('page.show','for-agencies-and-businesses') }}">
                        <span>{{ __('routes.for_agencies_and_businesses') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('page.show','for-drivers') }}">
                        <span>{{ __('routes.for_drivers') }}</span>
                    </a>
                </li>
            </ul>
        </div>
        <div class="col-span-1">
            <h6 class="text-[18px] font-semibold text-white mb-6">{{__('frontend.legal')}}</h6>
            <ul class="flex flex-col gap-2 text-sm text-white text-[16px]">
                <li>
                    <a href="{{ route('page.show','terms-and-conditions') }}">
                        <span>{{ __('routes.terms_and_conditions') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('page.show','privacy-policy') }}">
                        <span>{{ __('routes.privacy_policy') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('page.show','cookie-policy') }}">
                        <span>{{ __('routes.cookie_policy') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('page.show','refund-policy') }}">
                        <span>{{ __('routes.refund_policy') }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <!-- divider -->
    <div class="border-t border-white opacity-20 my-6"></div>
    <div class="container mx-auto px-4 text-center text-sm">
        <span class="text-[#D9ECFF]">
            © {{ date('Y') }} «{{ $settings->site_name ?? 'Checkers' }}». {{ __('routes.all_rights_reserved') }}
        </span>
    </div>
</div>
