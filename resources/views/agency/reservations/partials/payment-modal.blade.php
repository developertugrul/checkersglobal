<div id="agency-payment-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeAgencyPaymentModal()"></div>
    <div class="relative mx-auto mt-20 w-full max-w-md rounded-xl border border-gray-200 bg-white p-4 shadow dark:border-gray-700 dark:bg-gray-900">
        <div class="mb-3 flex items-center justify-between">
            <h3 class="text-base font-semibold">{{ __('frontend.pay') }}</h3>
            <button class="rounded p-1 hover:bg-gray-100 dark:hover:bg-gray-800" onclick="closeAgencyPaymentModal()">✕</button>
        </div>
        <form id="agency-payment-form" onsubmit="return submitAgencyPayment(event)">
            <input type="hidden" id="agency-payment-reservation-id" value="{{ $reservation->id ?? '' }}" />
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
    function openAgencyPaymentModal(btn){
        try {
            const id = btn?.getAttribute?.('data-res-id');
            if (id) document.getElementById('agency-payment-reservation-id').value = id;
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
            amount: 0,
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


