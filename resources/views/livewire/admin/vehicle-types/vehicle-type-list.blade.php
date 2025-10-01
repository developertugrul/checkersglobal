<div class="p-6">
    <h1 class="text-xl font-semibold mb-4">{{ __('Vehicle Types') }}</h1>
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Name') }}</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Category') }}</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Capacity') }}</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Active') }}</th>
            </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
            @forelse($types as $type)
                <tr>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $type['id'] }}</td>
                    <td class="px-4 py-3 text-sm text-gray-900">{{ $type['name'] }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $type['category'] ?? '-' }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $type['passenger_capacity'] }}</td>
                    <td class="px-4 py-3 text-sm">
                        @if($type['is_active'])
                            <span class="px-2 py-1 text-green-700 bg-green-100 rounded">{{ __('users.status.yes') }}</span>
                        @else
                            <span class="px-2 py-1 text-gray-700 bg-gray-100 rounded">{{ __('users.status.no') }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">{{ __('No vehicle types found.') }}</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

