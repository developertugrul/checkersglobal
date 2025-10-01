<div class="w-fit min-w-md">
    <ol class="flex items-center w-full mb-4 sm:mb-5">
        <li class="flex w-full items-center {{ $step < 2 ? 'text-colored-main': '' }}  after:content-[''] after:w-full after:h-1 after:border-b after:border-blue-100 after:border-4 after:inline-block ">
            <div
                class="flex items-center justify-center w-10 h-10  rounded-full lg:h-12 lg:w-12 shrink-0 relative">
                <i class="fa-regular fa-circle text-colored-main text-2xl"></i>
                <span
                    class="absolute left-0 -bottom-6 text-base {{ $step < 2 ? 'text-colored-main': '' }}">{{__('frontend.request')}}</span>
            </div>
        </li>
        <li class="flex w-full items-center {{ $step < 3 ? 'text-colored-main': '' }} after:content-[''] after:w-full after:h-1 after:border-b after:border-gray-100 after:border-4 after:inline-block ">
            <div
                class="flex items-center justify-center w-10 h-10  rounded-full lg:h-12 lg:w-12  shrink-0 relative">
                <i class="fa-regular fa-circle text-2xl"></i>
                <span
                    class="absolute left-0 -bottom-6 text-base {{ $step < 3 ? 'text-colored-main': '' }} ">{{__('frontend.checkout')}}</span>
            </div>
        </li>
        <li class="flex items-center w-full">
            <div
                class="flex items-center {{ $step < 4 ? 'text-colored-main': '' }} justify-center w-10 h-10  rounded-full lg:h-12 lg:w-12  shrink-0 relative">
                <i class="fa-regular fa-circle text-2xl"></i>
                <span
                    class="absolute left-0 -bottom-6 text-base {{ $step < 4 ? 'text-colored-main': '' }} ">{{__('frontend.payment')}}</span>
            </div>
        </li>
    </ol>
</div>
