<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body{font-family:DejaVu Sans, sans-serif;font-size:12px;color:#111}
        .header{padding:12px 0;border-bottom:1px solid #ddd;margin-bottom:16px}
        .row{display:flex;justify-content:space-between}
        .box{padding:8px 0}
        .muted{color:#666}
        table{width:100%;border-collapse:collapse}
        th,td{padding:8px;border-bottom:1px solid #eee;text-align:left}
    </style>
    <title>Reservation Voucher</title>
    </head>
<body>
<div class="header">
    <div class="row">
        <div>
            <h2>Reservation Voucher</h2>
            <div class="muted">{{ $reservation->unique_id ?? ('#'.$reservation->id) }}</div>
        </div>
        <div>
            <strong>Checkers Global</strong><br>
            info@checkersglobal.com
        </div>
    </div>
 </div>

 <div class="box">
     <strong>Customer</strong><br>
     {{ optional($reservation->customerDetails()->first())->name }}<br>
     {{ optional($reservation->customerDetails()->first())->email }}
 </div>

 <div class="row">
     <div class="box">
         <strong>Pickup</strong><br>
         {{ $reservation->pickup_location ?? '-' }}
     </div>
     <div class="box">
         <strong>Destination</strong><br>
         {{ $reservation->destination_address ?? '-' }}
     </div>
     <div class="box">
         <strong>Date & Time</strong><br>
         {{ optional($reservation->transfer_date)->format('d.m.Y') }} {{ $reservation->transfer_time }}
     </div>
 </div>

 <div class="box">
     <strong>Vehicle</strong><br>
     {{ optional($reservation->vehicleType)->name }} ({{ optional($reservation->vehicleType)->passenger_capacity }} pax)
 </div>

 <div class="box">
     <strong>Products</strong>
     <table>
         <thead><tr><th>Product</th><th>Qty</th><th>Price</th></tr></thead>
         <tbody>
         @forelse($reservation->orderedProducts as $p)
             <tr>
                 <td>{{ $p->name }}</td>
                 <td>{{ $p->pivot->quantity ?? $p->quantity ?? 1 }}</td>
                 <td>{{ number_format($p->pivot->price ?? $p->price ?? 0, 2) }}</td>
             </tr>
         @empty
             <tr><td colspan="3" class="muted">No products</td></tr>
         @endforelse
         </tbody>
     </table>
 </div>

 <div class="row">
     <div class="box">
         <strong>Payment</strong><br>
         Status: {{ $reservation->payment_status }}<br>
         Method: {{ $reservation->payment_method ?? 'card' }}
     </div>
     <div class="box">
         <strong>Total</strong><br>
         {{ number_format(optional($reservation->paymentDetails()->first())->amount ?? 0, 2) }} {{ optional($reservation->paymentDetails()->first())->currency ?? 'EUR' }}
     </div>
 </div>

</body>
</html>


