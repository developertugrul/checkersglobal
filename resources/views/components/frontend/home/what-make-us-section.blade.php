@props(['page' => null])
<section class="container mx-auto py-12">
    <h1 class="text-[#808D99] text-4xl font-semibold mb-12">{{ __('frontend.what_makes_us_reliable') }}</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 items-start justify-start gap-4">
        @php($cardKeys = ['card_private','card_meet','card_fixed','card_invoice','card_world','card_delay'])
        @foreach($cardKeys as $idx => $key)
            @php($detail = optional($page?->details)->firstWhere('section_key',$key))
            <div class="col-span-1 {{ in_array($idx, [0,2,4]) ? 'bg-gradient-to-b from-[#0095FF] to-[#007AFF]' : 'relative rounded-2xl border border-[#D9ECFF] overflow-hidden pb-12' }} relative rounded-2xl overflow-hidden pt-12 px-8 h-64 flex flex-col {{ in_array($idx, [1,3,5]) ? 'justify-end' : 'justify-start' }} items-start gap-2.5">
                @php($media = $detail?->getTranslation('media', app()->getLocale()))
                @if($media)
                    <img src="{{ asset($media) }}" class="{{ in_array($idx,[1,3,5]) ? 'absolute -top-10 -right-2 -z-10 w-80' : 'w-48 absolute bottom-0 right-0' }}" alt="card" loading="lazy">
                @endif
                <h2 class="text-2xl {{ in_array($idx,[0,2,4]) ? 'text-white' : 'text-colored-main font-semibold' }}">{{ $detail?->getTranslation('title', app()->getLocale()) }}</h2>
                <p class="{{ in_array($idx,[0,2,4]) ? 'text-[#D9ECFF]' : 'text-[#808D99]' }} text-lg">{{ $detail?->getTranslation('content', app()->getLocale()) }}</p>
            </div>
        @endforeach
    </div>
</section>
