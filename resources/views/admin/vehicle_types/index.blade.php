<x-layouts.dashboard :title="__('dashboard.vehicle_types')">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">{{ __('dashboard.vehicle_types') }}</h1>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.vehicle-type-categories.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">{{ __('vehicles.Categories') }}</a>
            <a href="{{ route('admin.vehicle-types.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('dashboard.create') }}</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-4 dark:bg-gray-900 dark:border dark:border-gray-700">
        <table class="min-w-full text-left">
            <thead>
            <tr>
                <th class="py-2 px-3 w-10"></th>
                <th class="py-2 px-3">#</th>
                <th class="py-2 px-3">{{ __('products.Name') }}</th>
                <th class="py-2 px-3">{{ __('products.Category') }}</th>
                <th class="py-2 px-3">{{ __('vehicles.Passenger Capacity') }}</th>
                <th class="py-2 px-3">{{ __('users.status.active') }}</th>
                <th class="py-2 px-3"></th>
            </tr>
            </thead>
            <tbody id="vehicle-types-tbody">
            @foreach($types as $type)
                <tr class="border-t hover:bg-gray-50 dark:hover:bg-gray-800/40" data-id="{{ $type->id }}">
                    <td class="py-2 px-3 align-top">
                        <button type="button" class="vt-expander inline-flex h-8 w-8 items-center justify-center rounded-md border border-gray-200 bg-white text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                            <svg class="icon-down h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                            <svg class="icon-up h-4 w-4 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m6 15 6-6 6 6"/></svg>
                        </button>
                    </td>
                    <td class="py-2 px-3 align-top">{{ $type->id }}</td>
                    <td class="py-2 px-3 align-top">
                        <div class="flex items-center gap-3">
                            @if($type->icon)
                                <img src="/{{ $type->icon }}" class="h-10 w-10 rounded object-cover" alt="">
                            @else
                                <div class="h-10 w-10 rounded bg-gray-100"></div>
                            @endif
                            <div>
                                <div class="font-medium">{{ $type->getTranslation('name', app()->getLocale()) }}</div>
                                <div class="text-xs text-gray-500">ID: {{ $type->id }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="py-2 px-3 align-top">{{ $type->category?->getTranslation('name', app()->getLocale()) }}</td>
                    <td class="py-2 px-3 align-top">{{ $type->passenger_capacity }}</td>
                    <td class="py-2 px-3 align-top">{{ $type->is_active ? __('users.status.yes') : __('users.status.no') }}</td>
                    <td class="py-2 px-3 text-right space-x-2 align-top">
                        <a href="{{ route('admin.vehicle-types.edit', $type->id) }}" class="text-blue-600">{{ __('dashboard.edit') }}</a>
                        <a href="{{ route('admin.vehicle-types.photos', $type->id) }}" class="text-indigo-600">{{ __('vehicles.Photos') }}</a>
                        <form action="{{ route('admin.vehicle-types.destroy', $type->id) }}" method="post" class="inline" onsubmit="return confirm('Delete?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600">{{ __('dashboard.delete') }}</button>
                        </form>
                    </td>
                </tr>
                <tr class="vt-expand-row hidden bg-gray-50 dark:bg-gray-800/30">
                    <td colspan="7" class="px-3 py-3">
                        <div class="vt-details" data-loaded="0"></div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $types->links() }}
        </div>
    </div>

    @push('scripts')
        <script>
            (function(){
                const tbody = document.getElementById('vehicle-types-tbody');
                if (!tbody) return;
                tbody.addEventListener('click', async function(ev){
                    const btn = ev.target.closest('.vt-expander');
                    if (!btn) return;
                    const tr = btn.closest('tr');
                    const next = tr.nextElementSibling;
                    const down = btn.querySelector('.icon-down');
                    const up = btn.querySelector('.icon-up');
                    if (next && next.classList.contains('vt-expand-row')) {
                        const isHidden = next.classList.contains('hidden');
                        next.classList.toggle('hidden');
                        if (down && up) { if (isHidden) { down.classList.add('hidden'); up.classList.remove('hidden'); } else { up.classList.add('hidden'); down.classList.remove('hidden'); } }
                        if (isHidden) {
                            const holder = next.querySelector('.vt-details');
                            if (holder && holder.getAttribute('data-loaded') !== '1') {
                                holder.innerHTML = '<div class="text-sm text-gray-500">Loading...</div>';
                                try {
                                    const id = tr.getAttribute('data-id');
                                    const res = await fetch(`{{ url('/admin/vehicle-types') }}/${id}/details`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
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


