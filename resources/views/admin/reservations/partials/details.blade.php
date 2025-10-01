<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="rounded border border-gray-200 p-3 dark:border-gray-700">
        <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('reservation.details.details') }}</h4>
        <ul class="text-sm text-gray-600 dark:text-gray-300 space-y-1">
            <li>{{ __('reservation.table.code') }}: {{ $res->unique_id }}</li>
            <li>{{ __('reservation.table.route') }}: {{ $res->pickup_address }} → {{ $res->dropoff_address }}</li>
            <li>{{ __('reservation.labels.date') }}: {{ optional($res->date_of_arrival)->format('Y-m-d') }} {{ $res->time_of_arrival }}</li>
            <li>{{ __('reservation.labels.price') }}: {{ $res->total_price }} {{ $res->currency }}</li>
            <li>{{ __('reservation.table.payment') }}: {{ $res->payment_status }}</li>
            <li>{{ __('reservation.labels.status') }}: {{ $res->status }}</li>
            <li>{{ __('reservation.labels.passengers') }}: {{ $res->passenger_count }}</li>
        </ul>
    </div>
    <div class="rounded border border-gray-200 p-3 dark:border-gray-700">
        <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('reservation.details.assignments') }}</h4>
        <ul class="text-sm text-gray-600 dark:text-gray-300 space-y-1">
            <li>{{ __('reservation.labels.taxi_provider') }}: {{ $res->taxiProvider?->name ?? '—' }}</li>
            <li>{{ __('reservation.labels.vehicle') }}: {{ $res->vehicle?->getSummary() ?? '—' }}</li>
            <li>{{ __('reservation.table.driver') }}: {{ $res->driver?->name ?? '—' }}</li>
            <li>{{ __('reservation.labels.agency') }}: {{ $res->agency?->name ?? '—' }}</li>
            <li>{{ __('reservation.labels.customer') }}: {{ $res->user?->name ?? '—' }}</li>
        </ul>
    </div>
    <div class="rounded border border-gray-200 p-3 dark:border-gray-700 md:col-span-1">
        <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('reservation.details.products') }}</h4>
        @if($res->orderedProducts->isNotEmpty())
            <ul class="text-sm text-gray-600 dark:text-gray-300 space-y-1">
                @foreach($res->orderedProducts as $op)
                    <li>#{{ $op->id }} — {{ $op->product?->getTranslation('name', app()->getLocale()) }} ({{ $op->quantity }})</li>
                @endforeach
            </ul>
        @else
            <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('reservation.labels.no_data') }}</div>
        @endif
    </div>
</div>

<div class="mt-4 grid grid-cols-1 gap-4">
    <div class="rounded border border-gray-200 p-3 dark:border-gray-700">
        <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('reservation.details.customer') }}</h4>
        @php($cd = $res->customerDetails->first())
        @if($cd)
            <ul class="text-sm text-gray-600 dark:text-gray-300 space-y-1">
                <li>{{ $cd->first_name }} {{ $cd->last_name }}</li>
                <li>{{ $cd->email }}</li>
                <li>{{ $cd->phone }}</li>
                @if($cd->phone2)<li>{{ $cd->phone2 }}</li>@endif
                <li>WhatsApp: {{ $cd->whatsapp ? '✓' : '—' }}, Telegram: {{ $cd->telegram ? '✓' : '—' }}, Viber: {{ $cd->viber ? '✓' : '—' }}</li>
            </ul>
        @else
            <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('reservation.labels.no_data') }}</div>
        @endif
    </div>

    @if($res->flightDetails)
        <div class="rounded border border-gray-200 p-3 dark:border-gray-700">
            <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('reservation.details.flight') }}</h4>
            <ul class="text-sm text-gray-600 dark:text-gray-300 space-y-1">
                <li>{{ __('reservation.labels.flight_code') }}: {{ $res->flightDetails->flight_number ?? $res->flight_number ?? '—' }}</li>
                <li>{{ __('reservation.labels.airline') }}: {{ $res->flightDetails->airline ?? '—' }}</li>
                <li>{{ __('reservation.labels.arrival') }}: {{ optional($res->flightDetails->arrival_date)->format('Y-m-d') }} {{ $res->flightDetails->arrival_time }}</li>
                @if($res->flightDetails->departure_flight_number)
                    <li>{{ __('reservation.labels.departure') }}: {{ $res->flightDetails->departure_flight_number }} ({{ $res->flightDetails->departure_airline }}) {{ optional($res->flightDetails->departure_date)->format('Y-m-d') }} {{ $res->flightDetails->departure_time }}</li>
                @endif
                @if($res->flightDetails->terminal)<li>{{ __('reservation.labels.terminal') }}: {{ $res->flightDetails->terminal }}</li>@endif
                @if($res->flightDetails->gate)<li>{{ __('reservation.labels.gate') }}: {{ $res->flightDetails->gate }}</li>@endif
                @if($res->flightDetails->notes)<li>{{ __('reservation.labels.notes') }}: {{ $res->flightDetails->notes }}</li>@endif
            </ul>
        </div>
    @endif

    @if($res->petDetails)
        <div class="rounded border border-gray-200 p-3 dark:border-gray-700">
            <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('reservation.details.pet') }}</h4>
            <ul class="text-sm text-gray-600 dark:text-gray-300 space-y-1">
                <li>{{ __('reservation.labels.has_pet') }}: {{ $res->petDetails->has_pet ? '✓' : '—' }}</li>
                @if($res->petDetails->has_pet)
                    <li>{{ __('reservation.labels.pet_type') }}: {{ $res->petDetails->pet_type }} / {{ $res->petDetails->pet_breed }}</li>
                    <li>{{ __('reservation.labels.pet_name') }}: {{ $res->petDetails->pet_name }}</li>
                    <li>{{ __('reservation.labels.pet_count') }}: {{ $res->petDetails->pet_count }}</li>
                    <li>{{ __('reservation.labels.pet_weight') }}: {{ $res->petDetails->pet_weight }}</li>
                    <li>{{ __('reservation.labels.pet_crate') }}: {{ $res->petDetails->pet_crate_required ? '✓' : '—' }}</li>
                    @if($res->petDetails->pet_notes)<li>{{ __('reservation.labels.notes') }}: {{ $res->petDetails->pet_notes }}</li>@endif
                    @if($res->petDetails->pet_special_requirements)<li>{{ __('reservation.labels.special_requirements') }}: {{ $res->petDetails->pet_special_requirements }}</li>@endif
                @endif
            </ul>
        </div>
    @endif

    @if(!empty($res->notes))
        <div class="rounded border border-gray-200 p-3 dark:border-gray-700">
            <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('reservation.details.notes') }}</h4>
            <pre class="whitespace-pre-wrap text-sm text-gray-700 dark:text-gray-300">{{ is_array($res->notes) ? json_encode($res->notes, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) : (string)$res->notes }}</pre>
        </div>
    @endif
    <div class="rounded border border-gray-200 p-3 dark:border-gray-700">
        <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('reservation.details.map_route') }}</h4>
        <div id="res-map-{{ $res->id }}" class="h-72 w-full rounded" data-pick-lat="{{ (float)$res->pickup_latitude }}" data-pick-lng="{{ (float)$res->pickup_longitude }}" data-drop-lat="{{ (float)$res->dropoff_latitude }}" data-drop-lng="{{ (float)$res->dropoff_longitude }}" data-polyline="{{ $route['polyline']['encodedPolyline'] ?? '' }}"></div>
        <div class="text-xs text-gray-500 dark:text-gray-400 mt-2" id="res-route-{{ $res->id }}">
            @if(!empty($route))
                {{ __('reservation.labels.distance') }}: {{ number_format(($route['distanceMeters'] ?? 0)/1000, 2) }} km — {{ __('reservation.labels.duration') }}: {{ $route['duration'] ?? '-' }}
            @endif
        </div>
    </div>

    @if($res->payment_status === 'paid')
        <div class="rounded border border-gray-200 p-3 dark:border-gray-700">
            <h4 class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('reservation.table.payment') }} — {{ __('dashboard.edit') }}</h4>
            <form method="POST" action="{{ route('admin.reservations.refund', $res->id) }}" class="flex items-center gap-2">
                @csrf
                <input type="number" step="0.01" name="amount" class="w-40 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900" placeholder="{{ __('reservation.labels.total_price') }}" />
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-white hover:bg-red-700">{{ __('reservation.labels.cancelled') }} / Refund</button>
                <span class="text-xs text-gray-500">{{ __('reservation.labels.paid') }}: {{ $res->paymentDetails?->amount }} {{ $res->paymentDetails?->currency }}</span>
            </form>
            <p class="mt-1 text-xs text-gray-500">Leave amount empty to refund full amount.</p>
        </div>
    @endif
</div>

