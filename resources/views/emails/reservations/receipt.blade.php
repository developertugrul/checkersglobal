<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reservation Receipt</title>
</head>
<body style="font-family: Arial, sans-serif; color:#111;">
    <h2 style="margin-bottom:4px;">{{ $success ? 'Payment Successful' : 'Payment Failed' }}</h2>
    <p style="margin-top:0;color:#555;">Reservation #{{ $reservation->unique_id ?? $reservation->id }}</p>

    <table cellpadding="6" cellspacing="0" border="0" style="border-collapse: collapse;">
        <tr>
            <td><strong>From</strong></td>
            <td>{{ $reservation->pickup_address }}</td>
        </tr>
        <tr>
            <td><strong>To</strong></td>
            <td>{{ $reservation->dropoff_address }}</td>
        </tr>
        <tr>
            <td><strong>Date</strong></td>
            <td>{{ $reservation->date_of_arrival }}</td>
        </tr>
        <tr>
            <td><strong>Time</strong></td>
            <td>{{ $reservation->time_of_arrival }}</td>
        </tr>
        <tr>
            <td><strong>Passengers</strong></td>
            <td>{{ $reservation->passenger_count }}</td>
        </tr>
        <tr>
            <td><strong>Total</strong></td>
            <td>{{ number_format((float)$reservation->total_price, 2) }} {{ $reservation->currency }}</td>
        </tr>
        <tr>
            <td><strong>Status</strong></td>
            <td>{{ $reservation->payment_status }}</td>
        </tr>
    </table>

    @if(!empty($payment))
        <p style="margin-top:12px;color:#777;">Payment Reference: {{ $payment['transaction_id'] ?? ($payment['id'] ?? '') }}</p>
    @endif

    <p style="margin-top:16px; color:#333;">Thank you for choosing Checkers Global.</p>
</body>
</html>

