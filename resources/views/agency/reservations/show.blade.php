<x-layouts.dashboard :title="[__('reservation.details.details'), $reservation->unique_id]">
    <div class="grid gap-4">
        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-sm text-gray-500">{{ __('reservation.table.route') }}</div>
                    <div class="text-base font-semibold">{{ $reservation->pickup_address }} → {{ $reservation->dropoff_address }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm text-gray-500">{{ __('reservation.labels.total_price') }}</div>
                    <div class="text-base font-semibold">{{ $reservation->total_price }} {{ $reservation->currency }}</div>
                </div>
            </div>
            <div class="mt-3 flex items-center justify-between">
                <span class="inline-flex items-center rounded px-2 py-1 text-xs {{ $reservation->payment_status === 'paid' ? 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-200' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-200' }}">
                    {{ $reservation->payment_status === 'paid' ? __('reservation.labels.paid') : __('reservation.labels.pending_payment') }}
                </span>
                @if($reservation->payment_status !== 'paid')
                    <button type="button" class="inline-flex items-center rounded-lg bg-blue-600 px-3 py-1.5 text-sm text-white hover:bg-blue-700" data-res-id="{{ $reservation->id }}" onclick="openAgencyPaymentModal(this)">{{ __('frontend.pay') }}</button>
                @endif
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <h3 class="mb-2 text-base font-semibold">{{ __('reservation.details.products') }}</h3>
            <div class="text-sm text-gray-500">@if($reservation->orderedProducts && $reservation->orderedProducts->count())
                <ul class="list-disc pl-5">
                    @foreach($reservation->orderedProducts as $p)
                        <li>{{ $p->product_id }} × {{ $p->quantity }} — {{ $p->price }}</li>
                    @endforeach
                </ul>
            @else
                {{ __('reservation.labels.no_data') }}
            @endif</div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <h3 class="mb-2 text-base font-semibold">{{ __('reservation.details.map_route') }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <div class="text-xs text-gray-500 mb-1">{{ __('reservation.labels.pickup_location') }}</div>
                    <div id="from-{{ $reservation->id }}" class="rounded border border-gray-200 bg-gray-50 p-2 text-sm dark:border-gray-700 dark:bg-gray-800"></div>
                </div>
                <div>
                    <div class="text-xs text-gray-500 mb-1">{{ __('reservation.labels.destination_address') }}</div>
                    <div id="to-{{ $reservation->id }}" class="rounded border border-gray-200 bg-gray-50 p-2 text-sm dark:border-gray-700 dark:bg-gray-800"></div>
                </div>
            </div>
        </div>
    </div>

    @include('agency.reservations.partials.payment-modal')

    <script>
        (async function(){
            async function fetchPlaceText(lat, lng){
                try {
                    const resp = await fetch(`/api/geo/resolve?lat=${lat}&lon=${lng}`);
                    if (!resp.ok) return null;
                    const j = await resp.json();
                    return j?.result?.address || j?.result?.display_name || null;
                } catch (e) { return null; }
            }
            const fromEl = document.getElementById('from-{{ $reservation->id }}');
            const toEl = document.getElementById('to-{{ $reservation->id }}');
            const fromLat = {{ json_encode($reservation->pickup_latitude) }};
            const fromLng = {{ json_encode($reservation->pickup_longitude) }};
            const toLat = {{ json_encode($reservation->dropoff_latitude) }};
            const toLng = {{ json_encode($reservation->dropoff_longitude) }};
            if (fromEl && fromLat && fromLng) fromEl.textContent = (await fetchPlaceText(fromLat, fromLng)) || `${fromLat}, ${fromLng}`;
            if (toEl && toLat && toLng) toEl.textContent = (await fetchPlaceText(toLat, toLng)) || `${toLat}, ${toLng}`;
        })();
    </script>
</x-layouts.dashboard>


