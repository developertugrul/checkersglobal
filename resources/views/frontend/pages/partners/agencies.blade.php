<x-layout.frontend.landing-layout>
@php($settings = \App\Helpers\Settings::get())
<div class="bg-[#F7FBFF] py-16">
	<div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
		<div>
			<h1 class="text-3xl md:text-5xl font-bold text-colored-main mb-4">{{ $page->getTranslation('title', app()->getLocale()) }}</h1>
			<p class="text-gray-600 text-lg">{{ $page->getTranslation('excerpt', app()->getLocale()) }}</p>
			<div class="mt-6 flex gap-3">
				<a href="mailto:{{ $settings->support_email ?? $settings->primary_email }}" class="bg-colored-main text-white rounded-full px-5 py-2 text-sm">{{ __('frontend.become_a_partner') }}</a>
				<a href="{{ route('page.show','contact') }}" class="border border-colored-main text-colored-main rounded-full px-5 py-2 text-sm">{{ __('frontend.contact_us') }}</a>
			</div>
		</div>
		<div>
			@php($img = $page->meta_image ?: 'images/agency-partner.jpg')
			<img src="{{ asset($img) }}" alt="Agencies" class="rounded-2xl shadow-md">
		</div>
	</div>
</div>

<div class="container mx-auto px-4 py-16">
	@php($features = optional(($page->details ?? collect())->firstWhere('section_key','features')))
	@if($features && $features->is_active)
		<h2 class="text-2xl font-semibold text-[#2B2F33] mb-6">{{ $features->getTranslation('title', app()->getLocale()) }}</h2>
		@php($items = (array) ($features->getTranslation('media', app()->getLocale()) ?? []))
		<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
			@foreach($items as $item)
				<div class="p-6 rounded-2xl border border-[#D9ECFF] bg-white shadow-sm hover:shadow-md transition">
					<div class="flex items-start gap-3">
						<div class="h-10 w-10 rounded-lg bg-blue-50 flex items-center justify-center">
							@if(!empty($item['icon']))
								<img src="{{ asset($item['icon']) }}" alt="icon" class="h-5 w-5">
							@else
								<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-colored-main" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h10m-7 4h7"/></svg>
							@endif
						</div>
						<div>
							@if(!empty($item['title']))<h3 class="text-colored-main text-lg font-semibold">{{ $item['title'] }}</h3>@endif
							@if(!empty($item['desc']))<p class="text-[#808D99]">{{ $item['desc'] }}</p>@endif
						</div>
					</div>
				</div>
			@endforeach
		</div>
	@endif

	@php($commission = optional(($page->details ?? collect())->firstWhere('section_key','commission')))
	@if($commission && $commission->is_active)
		<div class="mt-12 p-6 rounded-2xl bg-gradient-to-r from-[#E9F4FF] to-[#F7FBFF] border border-[#D9ECFF]">
			<h2 class="text-2xl font-semibold text-colored-main mb-3">{{ $commission->getTranslation('title', app()->getLocale()) }}</h2>
			@php($lines = preg_split('/\r?\n/', (string) $commission->getTranslation('content', app()->getLocale())))
			<div class="grid grid-cols-1 md:grid-cols-3 gap-3">
				@foreach($lines as $ln)
					@if(trim($ln) !== '')
						<div class="flex items-center gap-2 bg-white rounded-xl px-4 py-3 border border-[#E5F0FF]">
							<span class="h-6 w-6 rounded-full bg-blue-100 text-colored-main flex items-center justify-center text-xs">✓</span>
							<span class="text-sm text-[#2B2F33]">{{ trim($ln) }}</span>
						</div>
					@endif
				@endforeach
			</div>
		</div>
	@endif

	@php($faqs = optional(($page->details ?? collect())->firstWhere('section_key','faqs')))
	@if($faqs && $faqs->is_active)
		<h2 class="text-2xl font-semibold text-[#2B2F33] mt-12 mb-4">{{ $faqs->getTranslation('title', app()->getLocale()) }}</h2>
		@php($faqItems = (array) ($faqs->getTranslation('media', app()->getLocale()) ?? []))
		<div id="accordion-faq" data-accordion="collapse" class="border border-gray-200 rounded-xl overflow-hidden">
			@foreach($faqItems as $idx => $qa)
				<div class="border-b border-gray-200">
					<h3 id="faq-heading-{{ $idx }}">
						<button type="button" class="flex items-center justify-between w-full p-4 text-left text-[#2B2F33]" data-accordion-target="#faq-body-{{ $idx }}" aria-expanded="false" aria-controls="faq-body-{{ $idx }}">
							<span class="font-medium">{{ $qa['q'] ?? '' }}</span>
							<svg data-accordion-icon class="w-4 h-4 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/></svg>
						</button>
					</h3>
					<div id="faq-body-{{ $idx }}" class="hidden" aria-labelledby="faq-heading-{{ $idx }}">
						<div class="p-4 text-[#808D99]">{{ $qa['a'] ?? '' }}</div>
					</div>
				</div>
			@endforeach
		</div>
	@endif

	@php($testimonials = optional(($page->details ?? collect())->firstWhere('section_key','testimonials')))
	@if($testimonials && $testimonials->is_active)
		<h2 class="text-2xl font-semibold text-[#2B2F33] mt-12 mb-4">{{ $testimonials->getTranslation('title', app()->getLocale()) }}</h2>
		@php($items = (array) ($testimonials->getTranslation('media', app()->getLocale()) ?? []))
		<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
			@foreach($items as $t)
				<div class="p-6 rounded-2xl border border-[#D9ECFF] bg-white shadow-sm">
					<div class="flex items-center gap-3 mb-3">
						@if(!empty($t['avatar']))<img src="{{ asset($t['avatar']) }}" class="h-10 w-10 rounded-full" alt="avatar">@endif
						<div>
							<div class="text-sm font-semibold text-colored-main">{{ $t['name'] ?? '—' }}</div>
							<div class="text-xs text-[#808D99]">{{ $t['role'] ?? '' }}</div>
						</div>
					</div>
					<div class="text-[#2B2F33]">“{{ $t['quote'] ?? '' }}”</div>
				</div>
			@endforeach
		</div>
	@endif

	@php($logos = optional(($page->details ?? collect())->firstWhere('section_key','logos')))
	@if($logos && $logos->is_active)
		<h2 class="text-2xl font-semibold text-[#2B2F33] mt-12 mb-6">{{ $logos->getTranslation('title', app()->getLocale()) }}</h2>
		@php($items = (array) ($logos->getTranslation('media', app()->getLocale()) ?? []))
		<div class="grid grid-cols-2 md:grid-cols-6 gap-6 items-center">
			@foreach($items as $lg)
				<a class="flex items-center justify-center" @if(!empty($lg['url'])) href="{{ $lg['url'] }}" target="_blank" @endif>
					@if(!empty($lg['logo']))<img src="{{ asset($lg['logo']) }}" alt="logo" class="max-h-10 opacity-80 hover:opacity-100 transition">@endif
				</a>
			@endforeach
		</div>
	@endif
</div>

<div class="bg-[#0A74DA] text-white py-12">
	<div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
		<div>
			<h3 class="text-2xl font-semibold mb-2">{{ __('frontend.become_a_partner') }}</h3>
			<p class="text-blue-100">{{ __('routes.for_agents_and_business_travelers') }} · {{ __('frontend.no_hidden_fees_currency_surprises_or_surge_pricing') }}</p>
		</div>
		<div class="flex md:justify-end gap-3">
			<a href="mailto:{{ $settings->support_email ?? $settings->primary_email }}" class="bg-white text-colored-main rounded-full px-5 py-2 text-sm">{{ __('frontend.contact_us') }}</a>
			<a href="{{ route('page.show','for-drivers') }}" class="border border-white text-white rounded-full px-5 py-2 text-sm">{{ __('routes.for_drivers') }}</a>
		</div>
	</div>
</div>
</x-layout.frontend.landing-layout>
