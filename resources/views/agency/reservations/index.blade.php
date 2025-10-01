<x-layouts.dashboard :title="[__('reservation.title')]">
    <div class="grid gap-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold">{{ __('reservation.title') }}</h2>
            <form method="GET" class="flex items-center gap-2">
                <select name="payment" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900">
                    <option value="">{{ __('reservation.filters.payment_status') ?? __('reservation.labels.payment') }}</option>
                    <option value="unpaid" {{ ($filterPayment ?? '')==='unpaid' ? 'selected' : '' }}>{{ __('reservation.labels.pending_payment') }}</option>
                </select>
                <button class="rounded-lg border border-gray-200 px-3 py-2 text-sm hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800">{{ __('agencies.buttons.apply_filters') ?? __('agencies.buttons.apply_filters') }}</button>
            </form>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="border-b border-gray-200 dark:border-gray-800 px-4">
                <ul class="-mb-px flex flex-wrap text-sm font-medium text-center" id="agency-reservation-tabs" role="tablist">
                    <li class="me-2" role="presentation">
                        <button class="inline-block p-4 border-b-2 rounded-t-lg" id="tab-create" data-tabs-target="#tab-panel-create" type="button" role="tab" aria-controls="tab-panel-create" aria-selected="true">{{ __('frontend.create_reservation') }}</button>
                    </li>
                    <li class="me-2" role="presentation">
                        <button class="inline-block p-4 border-b-2 rounded-t-lg" id="tab-pet" data-tabs-target="#tab-panel-pet" type="button" role="tab" aria-controls="tab-panel-pet" aria-selected="false">{{ __('frontend.pet_info') }}</button>
                    </li>
                    <li class="me-2" role="presentation">
                        <button class="inline-block p-4 border-b-2 rounded-t-lg" id="tab-products" data-tabs-target="#tab-panel-products" type="button" role="tab" aria-controls="tab-panel-products" aria-selected="false">{{ __('reservation.details.products') }}</button>
                    </li>
                    <li class="me-2" role="presentation">
                        <button class="inline-block p-4 border-b-2 rounded-t-lg" id="tab-flight" data-tabs-target="#tab-panel-flight" type="button" role="tab" aria-controls="tab-panel-flight" aria-selected="false">{{ __('reservation.filters.flight_info') }}</button>
                    </li>
                </ul>
            </div>
            <div id="agency-reservation-tabs-content" class="p-4">
                <div class="hidden" id="tab-panel-create" role="tabpanel" aria-labelledby="tab-create">
                    <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-800">
                        <livewire:reservation.wizard />
                    </div>
                    @if(isset($reservations))
                    <div class="mt-6 rounded-lg border border-gray-200 dark:border-gray-800">
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="text-left text-gray-500">
                                <tr>
                                    <th class="py-2 px-3">{{ __('reservation.table.code') }}</th>
                                    <th class="py-2 px-3">{{ __('reservation.table.route') }}</th>
                                    <th class="py-2 px-3">{{ __('reservation.table.total') }}</th>
                                    <th class="py-2 px-3">{{ __('reservation.labels.payment') }}</th>
                                    <th class="py-2 px-3"></th>
                                </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                @foreach($reservations as $res)
                                    <tr class="align-top">
                                        <td class="py-2 px-3">{{ $res->unique_id }}</td>
                                        <td class="py-2 px-3">{{ $res->pickup_address }} → {{ $res->dropoff_address }}</td>
                                        <td class="py-2 px-3">{{ $res->total_price }} {{ $res->currency }}</td>
                                        <td class="py-2 px-3">
                                            <span class="inline-flex items-center rounded px-2 py-1 text-xs {{ $res->payment_status === 'paid' ? 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-200' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-200' }}">
                                                {{ $res->payment_status === 'paid' ? __('reservation.labels.paid') : __('reservation.labels.pending_payment') }}
                                            </span>
                                        </td>
                                        <td class="py-2 px-3 text-right">
                                            <a href="{{ route('agency.reservations.show', $res->id) }}" class="mr-2 inline-flex items-center rounded-lg border border-gray-200 px-3 py-1.5 text-sm hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800">{{ __('reservation.details.details') }}</a>
                                            @if($res->payment_status !== 'paid')
                                                <button type="button" class="inline-flex items-center rounded-lg bg-blue-600 px-3 py-1.5 text-sm text-white hover:bg-blue-700" data-res-id="{{ $res->id }}" data-res-amount="{{ $res->total_price }}" data-res-currency="{{ $res->currency }}" onclick="openAgencyPaymentModal(this)">{{ __('frontend.pay') }}</button>
                                            @endif
                                            <button type="button" class="ml-2 inline-flex items-center rounded-lg border border-gray-200 px-3 py-1.5 text-sm hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800" data-geo="{{ json_encode([$res->pickup_latitude,$res->pickup_longitude,$res->dropoff_latitude,$res->dropoff_longitude]) }}" onclick="toggleRowExpand(this)">{{ __('reservation.details.map_route') }}</button>
                                        </td>
                                    </tr>
                                    <tr class="hidden" data-expand-row>
                                        <td colspan="5" class="px-3 pb-3">
                                            <div class="rounded-lg border border-gray-200 p-3 dark:border-gray-800">
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                                    <div>
                                                        <div class="text-xs text-gray-500 mb-1">{{ __('reservation.labels.pickup_location') }}</div>
                                                        <div id="from-{{ $res->id }}" class="rounded border border-gray-200 bg-gray-50 p-2 text-sm dark:border-gray-700 dark:bg-gray-800"></div>
                                                    </div>
                                                    <div>
                                                        <div class="text-xs text-gray-500 mb-1">{{ __('reservation.labels.destination_address') }}</div>
                                                        <div id="to-{{ $res->id }}" class="rounded border border-gray-200 bg-gray-50 p-2 text-sm dark:border-gray-700 dark:bg-gray-800"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="p-3">{{ $reservations->links() }}</div>
                    </div>
                    @endif
                </div>
                <div class="hidden" id="tab-panel-pet" role="tabpanel" aria-labelledby="tab-pet">
                    <div class="rounded-lg border border-gray-200 p-4 text-sm text-gray-500 dark:border-gray-800 dark:text-gray-400">
                        {{ __('frontend.optional') }}
                    </div>
                </div>
                <div class="hidden" id="tab-panel-products" role="tabpanel" aria-labelledby="tab-products">
                    <div class="rounded-lg border border-gray-200 p-4 text-sm text-gray-500 dark:border-gray-800 dark:text-gray-400">
                        {{ __('frontend.optional') }}
                    </div>
                </div>
                <div class="hidden" id="tab-panel-flight" role="tabpanel" aria-labelledby="tab-flight">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium">{{ __('reservation.labels.flight_info') }}</label>
                            <input type="text" class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 dark:border-gray-700 dark:bg-gray-900" placeholder="{{ __('reservation.labels.flight_info') }}" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div id="agency-payment-modal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/50" onclick="closeAgencyPaymentModal()"></div>
        <div class="relative mx-auto mt-20 w-full max-w-md rounded-xl border border-gray-200 bg-white p-4 shadow dark:border-gray-700 dark:bg-gray-900">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-base font-semibold">{{ __('frontend.pay') }}</h3>
                <button class="rounded p-1 hover:bg-gray-100 dark:hover:bg-gray-800" onclick="closeAgencyPaymentModal()">✕</button>
            </div>
            <form id="agency-payment-form" onsubmit="return submitAgencyPayment(event)">
                <input type="hidden" id="agency-payment-reservation-id" />
                <div class="grid gap-3">
                    <input class="rounded-lg border border-gray-200 px-3 py-2 dark:border-gray-700 dark:bg-gray-900" id="card_name" placeholder="{{ __('frontend.card_holder') }}" />
                    <input class="rounded-lg border border-gray-200 px-3 py-2 dark:border-gray-700 dark:bg-gray-900" id="card_number" placeholder="{{ __('frontend.card_number') }}" />
                    <div class="grid grid-cols-3 gap-3">
                        <input class="rounded-lg border border-gray-200 px-3 py-2 dark:border-gray-700 dark:bg-gray-900" id="card_month" placeholder="MM" />
                        <input class="rounded-lg border border-gray-200 px-3 py-2 dark:border-gray-700 dark:bg-gray-900" id="card_year" placeholder="YYYY" />
                        <input class="rounded-lg border border-gray-200 px-3 py-2 dark:border-gray-700 dark:bg-gray-900" id="card_cvv" placeholder="CVV" />
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-end gap-2">
                    <button type="button" class="rounded-lg border border-gray-200 px-4 py-2 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800" onclick="closeAgencyPaymentModal()">{{ __('frontend.back') }}</button>
                    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">{{ __('frontend.pay') }}</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        async function fetchPlaceText(lat, lng){
            try {
                const resp = await fetch(`/api/geo/resolve?lat=${lat}&lon=${lng}`);
                if (!resp.ok) return null;
                const j = await resp.json();
                return j?.result?.address || j?.result?.display_name || null;
            } catch (e) { return null; }
        }
        async function toggleRowExpand(btn){
            const tr = btn.closest('tr');
            const expand = tr.nextElementSibling;
            if (!expand || !expand.hasAttribute('data-expand-row')) return;
            const geo = btn.getAttribute('data-geo');
            try {
                const [fromLat, fromLng, toLat, toLng] = JSON.parse(geo || '[]');
                if (expand.classList.contains('hidden')){
                    expand.classList.remove('hidden');
                    const idMatch = tr.querySelector('[data-res-id]')?.getAttribute('data-res-id');
                    const fromEl = expand.querySelector(`#from-${idMatch}`) || expand.querySelector('[id^="from-"]');
                    const toEl = expand.querySelector(`#to-${idMatch}`) || expand.querySelector('[id^="to-"]');
                    if (fromEl && fromLat && fromLng) fromEl.textContent = (await fetchPlaceText(fromLat, fromLng)) || `${fromLat}, ${fromLng}`;
                    if (toEl && toLat && toLng) toEl.textContent = (await fetchPlaceText(toLat, toLng)) || `${toLat}, ${toLng}`;
                } else {
                    expand.classList.add('hidden');
                }
            } catch (e) {
                expand.classList.toggle('hidden');
            }
        }
        function openAgencyPaymentModal(btn){
            try {
                document.getElementById('agency-payment-reservation-id').value = btn.getAttribute('data-res-id');
                const modal = document.getElementById('agency-payment-modal');
                modal.classList.remove('hidden');
            } catch (e) { console.error(e); }
        }
        function closeAgencyPaymentModal(){
            try {
                document.getElementById('agency-payment-modal').classList.add('hidden');
            } catch (e) { console.error(e); }
        }
        async function submitAgencyPayment(e){
            e.preventDefault();
            const id = document.getElementById('agency-payment-reservation-id').value;
            const payload = {
                reservation_id: Number(id),
                amount: 0, // backend will compute if needed; fallback to total later if required
                card: {
                    name: document.getElementById('card_name').value,
                    number: document.getElementById('card_number').value,
                    month: document.getElementById('card_month').value,
                    year: document.getElementById('card_year').value,
                    cvv: document.getElementById('card_cvv').value
                },
                installment: 0
            };
            try {
                // Optional: fetch reservation to get total in case API requires amount
                const resDetail = await fetch(`/api/reservations/${id}`);
                if (resDetail.ok) {
                    const j = await resDetail.json();
                    const tot = j?.reservation?.total_price || j?.reservation?.total_amount;
                    if (tot) payload.amount = Number(tot);
                }
            } catch (e) {}

            try {
                const resp = await fetch('/api/payments/process', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ ...payload, context: 'agency' })
                });
                const json = await resp.json();
                if (json?.success && json.model === '3D_SECURE' && json.form) {
                    // build and submit 3D form to popup; handle result via postMessage
                    const action = json.form.gateway || json.form.url;
                    const method = (json.form.method || 'POST').toUpperCase();
                    const inputs = json.form.inputs || {};
                    const targetName = 'garanti3d_window';
                    const w = 520, h = 680;
                    const dualScreenLeft = window.screenLeft !== undefined ? window.screenLeft : window.screenX;
                    const dualScreenTop = window.screenTop !== undefined ? window.screenTop : window.screenY;
                    const width = window.innerWidth || document.documentElement.clientWidth || screen.width;
                    const height = window.innerHeight || document.documentElement.clientHeight || screen.height;
                    const left = ((width - w) / 2) + (dualScreenLeft || 0);
                    const top = ((height - h) / 2) + (dualScreenTop || 0);
                    const popup = window.open('', targetName, `scrollbars=yes,width=${w},height=${h},top=${top},left=${left}`);
                    if (!popup) { alert('Lütfen açılır pencere engelleyiciyi kapatın.'); return false; }

                    const form = document.createElement('form');
                    form.action = action;
                    form.method = method;
                    form.target = targetName;
                    for (const [k,v] of Object.entries(inputs)) {
                        const inp = document.createElement('input');
                        inp.type = 'hidden'; inp.name = String(k); inp.value = String(v);
                        form.appendChild(inp);
                    }
                    document.body.appendChild(form);

                    function on3DMessage(ev){
                        try {
                            const d = ev.data || {};
                            if (d && d.source === 'garanti-3d') {
                                window.removeEventListener('message', on3DMessage);
                                try { popup.close(); } catch(e) {}
                                if (d.success) {
                                    closeAgencyPaymentModal();
                                    window.location.href = '{{ route('agency.reservations.index') }}';
                                } else {
                                    alert(d.message || 'Ödeme başarısız. Lütfen tekrar deneyiniz.');
                                }
                            }
                        } catch (e) {}
                    }
                    window.addEventListener('message', on3DMessage);
                    form.submit();
                    setTimeout(() => { try { form.remove(); } catch(e){} }, 1000);
                    return false;
                }
                if (json?.success && json.model === 'NON_SECURE') {
                    closeAgencyPaymentModal();
                    window.location.reload();
                    return false;
                }
                alert(json?.message || 'Payment failed');
            } catch (e) {
                console.error(e);
                alert('Payment error');
            }
            return false;
        }
    </script>
</x-layouts.dashboard>


