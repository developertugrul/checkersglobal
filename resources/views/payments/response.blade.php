<x-layout.frontend.landing-layout>
    <div class="container mx-auto max-w-3xl px-4 py-16">
        <div class="bg-white rounded-xl shadow p-8 text-center">
            @if($success)
                <div class="text-green-600 text-4xl mb-3">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <h1 class="text-2xl font-semibold mb-2">Payment Successful</h1>
                <p class="text-gray-600 mb-6">Your reservation has been confirmed.</p>
            @else
                <div class="text-red-600 text-4xl mb-3">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>
                <h1 class="text-2xl font-semibold mb-2">Payment Failed</h1>
                <p class="text-gray-600 mb-6">{{ $message ?? 'We could not complete your payment.' }}</p>
            @endif

            @if($reservation)
                <div class="text-left bg-gray-50 rounded-lg p-4 mb-6">
                    <div class="flex items-center justify-between">
                        <div class="font-medium text-gray-800">Reservation #{{ $reservation->unique_id ?? $reservation->id }}</div>
                        <div class="text-gray-600">{{ strtoupper($reservation->payment_status) }}</div>
                    </div>
                    <div class="mt-3 grid grid-cols-2 gap-2 text-sm text-gray-700">
                        <div><strong>From:</strong> {{ $reservation->pickup_address }}</div>
                        <div><strong>To:</strong> {{ $reservation->dropoff_address }}</div>
                        <div><strong>Date:</strong> {{ $reservation->date_of_arrival }}</div>
                        <div><strong>Time:</strong> {{ $reservation->time_of_arrival }}</div>
                        <div><strong>Passengers:</strong> {{ $reservation->passenger_count }}</div>
                        <div><strong>Total:</strong> {{ number_format((float)$reservation->total_price,2) }} {{ $reservation->currency }}</div>
                    </div>
                </div>
            @endif

            <div class="flex items-center justify-center gap-3">
                <a href="{{ route('home') }}" class="px-5 py-3 rounded-lg bg-colored-main text-white">Back to Home</a>
            </div>
        </div>
    </div>
</x-layout.frontend.landing-layout>

