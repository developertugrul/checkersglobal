@props(['page' => null])
<div class="container mx-auto grid grid-cols-1 min-h-64 xl:min-h-96 px-4 md:px-0">
    <div class="col-span-1 flex flex-col gap-1 md:gap-4 items-start justify-center relative">
        <div class="flex gap-1 md:gap-2 items-start justify-start">
            @php($badges = optional($page?->details->firstWhere('section_key','hero_badges'))?->getTranslation('content', app()->getLocale()) ?? [])
            @foreach((array) $badges as $badge)
            <span class="bg-blue-100 text-blue-800 text-xs font-medium me-0 md:me-2 px-2.5 py-0.5 rounded-full dark:bg-blue-900 dark:text-blue-300">
                {{ $badge }}
            </span>
            @endforeach
        </div>
        <h1 class="text-colored-main text-3xl md:text-5xl font-bold mt-4 mb-2">
            {{ $page?->getTranslation('title', app()->getLocale()) ?? __('frontend.unmatched_travel_experience') }}
        </h1>
        <p class="text-gray-600 text-md md:text-md">
            {{ $page?->getTranslation('excerpt', app()->getLocale()) ?? __('frontend.intro_section_description') }}
        </p>
    </div>
</div>
