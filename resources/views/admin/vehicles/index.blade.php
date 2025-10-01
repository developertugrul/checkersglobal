<x-layouts.dashboard :title="__('vehicles.Vehicles')">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('vehicles.Vehicles') }}</h1>
        <a href="{{ route('admin.vehicles.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('vehicles.Create Vehicle') }}</a>
    </div>

    <div class="bg-white rounded-lg shadow p-4 dark:bg-gray-900 dark:border dark:border-gray-700">
        <table class="min-w-full text-left">
            <thead>
            <tr>
                <th class="py-2 px-3 w-10"></th>
                <th class="py-2 px-3">#</th>
                <th class="py-2 px-3">{{ __('vehicles.Vehicle') }}</th>
                <th class="py-2 px-3">{{ __('vehicles.Vehicle Type') }}</th>
                <th class="py-2 px-3">{{ __('Taxi Provider') }}</th>
                <th class="py-2 px-3">{{ __('Status') }}</th>
                <th class="py-2 px-3"></th>
            </tr>
            </thead>
            <tbody id="vehicles-tbody">
            @foreach($vehicles as $v)
                <tr class="border-t hover:bg-gray-50 dark:hover:bg-gray-800/40" data-id="{{ $v->id }}">
                    <td class="py-2 px-3 align-top">
                        <button type="button" class="v-expander inline-flex h-8 w-8 items-center justify-center rounded-md border border-gray-200 bg-white text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                            <svg class="icon-down h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                            <svg class="icon-up h-4 w-4 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 15 6-6 6 6"/></svg>
                        </button>
                    </td>
                    <td class="py-2 px-3 align-top">{{ $v->id }}</td>
                    <td class="py-2 px-3 align-top">
                        <div class="font-medium text-gray-900 dark:text-gray-100">{{ $v->getSummary() }}</div>
                        <div class="text-xs text-gray-500">{{ $v->getCapacitySummary() }}</div>
                    </td>
                    <td class="py-2 px-3 align-top">{{ $v->vehicleType?->getTranslation('name', app()->getLocale()) }}</td>
                    <td class="py-2 px-3 align-top">{{ $v->taxiProvider?->name }}</td>
                    <td class="py-2 px-3 align-top">
                        @php($avail = $v->is_available ? \App\Enums\Vehicles\VehicleAvailabilityEnum::AVAILABLE : \App\Enums\Vehicles\VehicleAvailabilityEnum::UNAVAILABLE)
                        <span class="inline-flex items-center rounded px-2 py-0.5 text-xs font-medium {{ $avail->color() }}">{{ $avail->label() }}</span>
                    </td>
                    <td class="py-2 px-3 text-right space-x-2 align-top">
                        <a href="{{ route('admin.vehicles.photos', $v->id) }}" class="text-indigo-600">{{ __('vehicles.Photos') }}</a>
                        <form action="{{ route('admin.vehicles.toggle', $v->id) }}" method="post" class="inline">
                            @csrf
                            <button class="text-blue-600">{{ __('vehicles.Toggle Status') }}</button>
                        </form>
                    </td>
                </tr>
                <tr class="v-expand-row hidden bg-gray-50 dark:bg-gray-800/30">
                    <td colspan="7" class="px-3 py-3">
                        <div class="v-details" data-loaded="0"></div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $vehicles->links() }}
        </div>
    </div>

    @push('scripts')
        <script>
            (function(){
                const tbody = document.getElementById('vehicles-tbody');
                if (!tbody) return;
                tbody.addEventListener('click', async function(ev){
                    const btn = ev.target.closest('.v-expander');
                    if (!btn) return;
                    const tr = btn.closest('tr');
                    const next = tr.nextElementSibling;
                    const down = btn.querySelector('.icon-down');
                    const up = btn.querySelector('.icon-up');
                    if (next && next.classList.contains('v-expand-row')) {
                        const isHidden = next.classList.contains('hidden');
                        next.classList.toggle('hidden');
                        if (down && up) { if (isHidden) { down.classList.add('hidden'); up.classList.remove('hidden'); } else { up.classList.add('hidden'); down.classList.remove('hidden'); } }
                        if (isHidden) {
                            const holder = next.querySelector('.v-details');
                            if (holder && holder.getAttribute('data-loaded') !== '1') {
                                holder.innerHTML = '<div class="text-sm text-gray-500">Loading...</div>';
                                try {
                                    const id = tr.getAttribute('data-id');
                                    const res = await fetch(`{{ url('/admin/vehicles') }}/${id}/details`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                                    const html = await res.text();
                                    holder.innerHTML = html;
                                    holder.setAttribute('data-loaded', '1');
                                } catch (e) {
                                    holder.innerHTML = '<div class="text-sm text-red-600">Failed to load.</div>';
                                }
                            }
                        }
                    }
                });
            })();
        </script>
    @endpush
</x-layouts.dashboard>


