<x-layouts.dashboard :title="__('vehicles.Photos')">
    <h1 class="text-2xl font-semibold mb-6 text-gray-900 dark:text-white">{{ __('vehicles.Photos') }}</h1>

    <div class="bg-white rounded-lg shadow p-6 space-y-6 dark:bg-gray-900 dark:border dark:border-gray-700">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <div class="text-sm text-gray-600 dark:text-gray-300 mb-2">{{ __('vehicles.Vehicle') }}</div>
                <div class="rounded border dark:border-gray-700 p-3 text-sm text-gray-700 dark:text-gray-300">
                    {{ $vehicle->getSummary() }}
                </div>
                <div class="mt-4 grid grid-cols-4 gap-3">
                    @foreach(['image','image2','image3','image4'] as $slot)
                        <div class="border rounded-lg overflow-hidden dark:border-gray-700">
                            @if(!empty($vehicle->{$slot}))
                                <img src="/{{ $vehicle->{$slot} }}" class="h-28 w-full object-cover" alt="">
                                <div class="p-2 text-right">
                                    <form action="{{ route('admin.vehicles.photos.delete', [$vehicle->id, $slot]) }}" method="post" onsubmit="return confirm('Delete this photo?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 text-xs">{{ __('Delete') }}</button>
                                    </form>
                                </div>
                            @else
                                <div class="h-28 w-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center text-gray-400">{{ strtoupper($slot) }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            <div>
                <form action="{{ route('admin.vehicles.photos.store', $vehicle->id) }}" method="post" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">{{ __('Upload Gallery Images') }}</label>
                        <input type="file" name="gallery[]" accept="image/*" multiple class="border rounded p-2 w-full dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">PNG/JPG/WEBP • max 6MB each • multiple</p>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">{{ __('Upload') }}</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-6">
            <a href="{{ route('admin.vehicles.index') }}" class="text-blue-600">&larr; {{ __('Back to list') }}</a>
        </div>
    </div>
</x-layouts.dashboard>


