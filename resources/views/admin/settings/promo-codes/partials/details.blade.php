<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="rounded border border-gray-200 p-3 dark:border-gray-700">
        <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('Details') }}</h4>
        <ul class="text-sm text-gray-600 dark:text-gray-300 space-y-1">
            <li>{{ __('Code') }}: {{ $promo->code }}</li>
            <li>{{ __('Discount') }}: @if($promo->discount_amount) {{ $promo->discount_amount }} @elseif($promo->discount_percentage) {{ $promo->discount_percentage }}% @else - @endif</li>
            <li>{{ __('Usage') }}: {{ $promo->total_used }} @if($promo->usage_limit)/{{ $promo->usage_limit }}@endif</li>
            <li>{{ __('Validity') }}: {{ optional($promo->valid_from)->format('Y-m-d') }} - {{ optional($promo->valid_until)->format('Y-m-d') }}</li>
            <li>{{ __('Status') }}: {{ $promo->is_active ? __('users.status.active') : __('users.status.inactive') }}</li>
        </ul>
    </div>
    <div class="rounded border border-gray-200 p-3 dark:border-gray-700 md:col-span-2">
        <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('Reservations') }}</h4>
        <div class="text-sm text-gray-600 dark:text-gray-300">
            @if($promo->reservations->isEmpty())
                <div>{{ __('No data') }}</div>
            @else
                <ul class="space-y-1">
                    @foreach($promo->reservations as $res)
                        <li>#{{ $res->id }} — {{ $res->status ?? '-' }} — {{ optional($res->created_at)->format('Y-m-d H:i') }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>

