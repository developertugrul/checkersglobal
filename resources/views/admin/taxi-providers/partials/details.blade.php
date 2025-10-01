<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="rounded border border-gray-200 p-3 dark:border-gray-700">
        <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('General') }}</h4>
        <ul class="text-sm text-gray-600 dark:text-gray-300 space-y-1">
            <li>{{ __('Name') }}: {{ $prov->name }}</li>
            <li>{{ __('Owner') }}: {{ $prov->owner?->name }}</li>
            <li>{{ __('Referrer Code') }}: {{ $prov->unique_referrer_code }}</li>
            <li>{{ __('Status') }}: {{ $prov->is_active ? __('users.status.active') : __('users.status.inactive') }}</li>
            <li>{{ __('Approval') }}: {{ $prov->is_approved ? __('Approved') : __('Pending') }}</li>
        </ul>
    </div>
    <div class="rounded border border-gray-200 p-3 dark:border-gray-700 md:col-span-2">
        <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('Relations') }}</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm text-gray-600 dark:text-gray-300">
            <div>
                <div class="font-semibold mb-1">{{ __('Vehicles') }}</div>
                @if($prov->vehicles->isNotEmpty())
                    <ul class="space-y-1">
                        @foreach($prov->vehicles as $v)
                            <li>#{{ $v->id }} — {{ $v->getSummary() }}</li>
                        @endforeach
                    </ul>
                @else
                    <div>{{ __('No data') }}</div>
                @endif
            </div>
            <div>
                <div class="font-semibold mb-1">{{ __('Reservations') }}</div>
                @if($prov->reservations->isNotEmpty())
                    <ul class="space-y-1">
                        @foreach($prov->reservations as $r)
                            <li>#{{ $r->id }} — {{ $r->status ?? '-' }}</li>
                        @endforeach
                    </ul>
                @else
                    <div>{{ __('No data') }}</div>
                @endif
            </div>
        </div>
    </div>
</div>

