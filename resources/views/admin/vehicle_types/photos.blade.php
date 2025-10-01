<x-layouts.dashboard :title="__('vehicles.Photos')">
    <h1 class="text-2xl font-semibold mb-6 text-gray-900 dark:text-white">{{ __('vehicles.Photos') }}</h1>

    <div class="bg-white rounded-lg shadow p-6 space-y-6 dark:bg-gray-900 dark:border dark:border-gray-700">
        <div class="flex items-start gap-6">
            <div>
                <div class="text-sm text-gray-600 dark:text-gray-300 mb-2">{{ __('products.Image') }}</div>
                @if(!empty($type->icon))
                    <div class="w-40 h-40 bg-gray-50 border rounded-lg flex items-center justify-center overflow-hidden dark:bg-gray-800 dark:border-gray-700">
                        <img src="/{{ $type->icon }}" alt="" class="max-h-40 object-contain" onerror="this.style.display='none'">
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-2 break-all">/{{ $type->icon }}</div>
                @else
                    <div class="w-40 h-40 bg-gray-50 border rounded-lg flex items-center justify-center text-gray-400 dark:bg-gray-800 dark:border-gray-700">{{ __('No image') }}</div>
                @endif
            </div>

            <div class="flex-1">
                <form action="{{ route('admin.vehicle-types.photos.store', $type->id) }}" method="post" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('Upload New Icon') }}</label>
                        <input type="file" name="icon" accept="image/*" class="border rounded p-2 w-full dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">PNG/JPG/WEBP • max 4MB</p>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ __('dashboard.save') }}</button>
                    </div>
                </form>

                @if(!empty($type->icon))
                    <form action="{{ route('admin.vehicle-types.photos.delete', [$type->id, 0]) }}" method="post" class="mt-4" onsubmit="return confirm('Remove current icon?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg">{{ __('Remove Icon') }}</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="border-t pt-6">
            <div x-data="{ tab: 'gallery' }">
                <div class="border-b mb-4">
                    <nav class="flex gap-4">
                        <button class="py-2 px-3 text-sm text-gray-700 dark:text-gray-300" :class="{ 'border-b-2 border-blue-600 font-semibold': tab==='gallery' }" @click="tab='gallery'">{{ __('vehicles.Photos') }}</button>
                        <button class="py-2 px-3 text-sm text-gray-700 dark:text-gray-300" :class="{ 'border-b-2 border-blue-600 font-semibold': tab==='pricelists' }" @click="tab='pricelists'">{{ __('Price Lists') }}</button>
                        <button class="py-2 px-3 text-sm text-gray-700 dark:text-gray-300" :class="{ 'border-b-2 border-blue-600 font-semibold': tab==='vehicles-used' }" @click="tab='vehicles-used'">{{ __('Vehicles Used in Reservations') }}</button>
                        <button class="py-2 px-3 text-sm text-gray-700 dark:text-gray-300" :class="{ 'border-b-2 border-blue-600 font-semibold': tab==='vehicles-available' }" @click="tab='vehicles-available'">{{ __('Available Vehicles') }}</button>
                    </nav>
                </div>

                <div x-show="tab==='gallery'" x-transition>
                    <form action="{{ route('admin.vehicle-types.gallery.store', $type->id) }}" method="post" enctype="multipart/form-data" class="mb-4">
                        @csrf
                        <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('Upload Gallery Images') }}</label>
                        <input type="file" name="gallery[]" accept="image/*" multiple class="border rounded p-2 w-full dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">PNG/JPG/WEBP • max 6MB each • multiple</p>
                        <div class="mt-3">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">{{ __('Upload') }}</button>
                        </div>
                    </form>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                        @foreach($type->photos as $vphoto)
                            <div class="rounded overflow-hidden border dark:border-gray-700">
                                <img src="/{{ $vphoto->photoGallery?->thumbnail ?? $vphoto->photoGallery?->image }}" class="h-32 w-full object-cover" alt="">
                                <div class="p-2 flex justify-between items-center text-xs">
                                    <span class="text-gray-600 dark:text-gray-300">#{{ $vphoto->id }}</span>
                                    <form action="{{ route('admin.vehicle-types.gallery.delete', [$type->id, $vphoto->photo_gallery_id]) }}" method="post" onsubmit="return confirm('Delete this photo?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600">{{ __('Delete') }}</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                        @if($type->photos->isEmpty())
                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('No image') }}</div>
                        @endif
                    </div>
                </div>

                <div x-show="tab==='pricelists'" x-transition class="overflow-x-auto">
                    <table class="min-w-full text-left">
                        <thead>
                        <tr>
                            <th class="py-2 px-3">#</th>
                            <th class="py-2 px-3">{{ __('From') }}</th>
                            <th class="py-2 px-3">{{ __('To') }}</th>
                            <th class="py-2 px-3">{{ __('Currency') }}</th>
                            <th class="py-2 px-3">{{ __('Price') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($priceLists as $pl)
                            <tr class="border-t">
                                <td class="py-2 px-3">{{ $pl->id }}</td>
                                <td class="py-2 px-3">{{ $pl->fromLocation?->getTranslation('name', app()->getLocale()) }}</td>
                                <td class="py-2 px-3">{{ $pl->toLocation?->getTranslation('name', app()->getLocale()) }}</td>
                                <td class="py-2 px-3">{{ $pl->currency }}</td>
                                <td class="py-2 px-3">{{ $pl->price ?? '-' }}</td>
                            </tr>
                        @endforeach
                        @if($priceLists->isEmpty())
                            <tr><td colspan="5" class="py-4 px-3 text-sm text-gray-500 dark:text-gray-400">{{ __('No data') }}</td></tr>
                        @endif
                        </tbody>
                    </table>
                </div>

                <div x-show="tab==='vehicles-used'" x-transition class="overflow-x-auto">
                    <table class="min-w-full text-left">
                        <thead>
                        <tr>
                            <th class="py-2 px-3">#</th>
                            <th class="py-2 px-3">{{ __('vehicles.Vehicle') }}</th>
                            <th class="py-2 px-3">{{ __('Taxi Provider') }}</th>
                            <th class="py-2 px-3">{{ __('Status') }}</th>
                            <th class="py-2 px-3"></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($vehiclesUsed as $v)
                            <tr class="border-t">
                                <td class="py-2 px-3">{{ $v->id }}</td>
                                <td class="py-2 px-3">{{ $v->getSummary() }}</td>
                                <td class="py-2 px-3">{{ $v->taxiProvider?->name }}</td>
                                <td class="py-2 px-3">
                                    @php($avail = $v->is_available ? \App\Enums\Vehicles\VehicleAvailabilityEnum::AVAILABLE : \App\Enums\Vehicles\VehicleAvailabilityEnum::UNAVAILABLE)
                                    <span class="inline-flex items-center rounded px-2 py-0.5 text-xs font-medium {{ $avail->color() }}">{{ $avail->label() }}</span>
                                </td>
                                <td class="py-2 px-3">
                                    <form action="{{ route('admin.vehicle-types.vehicle.toggle', $v->id) }}" method="post">
                                        @csrf
                                        <button class="px-3 py-1 rounded bg-indigo-600 text-white text-xs">{{ __('vehicles.Toggle Status') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        @if($vehiclesUsed->isEmpty())
                            <tr><td colspan="5" class="py-4 px-3 text-sm text-gray-500 dark:text-gray-400">{{ __('No data') }}</td></tr>
                        @endif
                        </tbody>
                    </table>
                </div>

                <div x-show="tab==='vehicles-available'" x-transition class="overflow-x-auto">
                    <table class="min-w-full text-left">
                        <thead>
                        <tr>
                            <th class="py-2 px-3">#</th>
                            <th class="py-2 px-3">{{ __('vehicles.Vehicle') }}</th>
                            <th class="py-2 px-3">{{ __('Taxi Provider') }}</th>
                            <th class="py-2 px-3">{{ __('Status') }}</th>
                            <th class="py-2 px-3"></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($vehiclesAvailable as $v)
                            <tr class="border-t">
                                <td class="py-2 px-3">{{ $v->id }}</td>
                                <td class="py-2 px-3">{{ $v->getSummary() }}</td>
                                <td class="py-2 px-3">{{ $v->taxiProvider?->name }}</td>
                                <td class="py-2 px-3">
                                    @php($avail = $v->is_available ? \App\Enums\Vehicles\VehicleAvailabilityEnum::AVAILABLE : \App\Enums\Vehicles\VehicleAvailabilityEnum::UNAVAILABLE)
                                    <span class="inline-flex items-center rounded px-2 py-0.5 text-xs font-medium {{ $avail->color() }}">{{ $avail->label() }}</span>
                                </td>
                                <td class="py-2 px-3">
                                    <form action="{{ route('admin.vehicle-types.vehicle.toggle', $v->id) }}" method="post">
                                        @csrf
                                        <button class="px-3 py-1 rounded bg-indigo-600 text-white text-xs">{{ __('vehicles.Toggle Status') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        @if($vehiclesAvailable->isEmpty())
                            <tr><td colspan="5" class="py-4 px-3 text-sm text-gray-500 dark:text-gray-400">{{ __('No data') }}</td></tr>
                        @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <a href="{{ route('admin.vehicle-types.index') }}" class="text-blue-600">&larr; {{ __('Back to list') }}</a>
        </div>
    </div>
</x-layouts.dashboard>


