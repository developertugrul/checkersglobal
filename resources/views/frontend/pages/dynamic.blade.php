<x-layout.frontend.landing-layout>
<div class="container mx-auto px-3 py-8">
	<h1 class="text-2xl md:text-3xl font-semibold mb-4">{{ $page->getTranslation('title', app()->getLocale()) }}</h1>
	@if($page->getTranslation('excerpt', app()->getLocale()))
		<p class="text-gray-600 mb-6">{{ $page->getTranslation('excerpt', app()->getLocale()) }}</p>
	@endif
	<div class="prose max-w-none">
		{!! $page->getTranslation('content', app()->getLocale()) !!}
	</div>

	{{-- Render details/sections --}}
	@foreach($page->details->sortBy('position') as $detail)
		@if($detail->is_active)
			<div class="mt-10">
				@if($detail->getTranslation('title', app()->getLocale()))
					<h2 class="text-xl font-semibold mb-2">{{ $detail->getTranslation('title', app()->getLocale()) }}</h2>
				@endif
				@if($detail->getTranslation('content', app()->getLocale()))
					<div class="prose max-w-none">{!! $detail->getTranslation('content', app()->getLocale()) !!}</div>
				@endif
			</div>
		@endif
	@endforeach
</div>
</x-layout.frontend.landing-layout>
