@php($res = $reservation)
<div style="font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Helvetica, Arial, 'Apple Color Emoji', 'Segoe UI Emoji'; background:#f6f7fb; padding:24px;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="max-width:760px; margin:0 auto; background:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 1px 3px rgba(16,24,40,.08), 0 1px 2px rgba(16,24,40,.06);">
        <tr>
            <td style="padding:20px 24px; background:#16a34a; color:#fff;">
                <div style="font-size:18px; font-weight:700;">Reservation Paid</div>
                <div style="opacity:.9; font-size:13px;">#{{ $res->unique_id ?? $res->id }} · {{ $res->payment_date?->format('d.m.Y H:i') }}</div>
            </td>
        </tr>

        <tr>
            <td style="padding:16px 24px;">
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px;">
                    <div>
                        <div style="font-weight:700; color:#0f172a; margin-bottom:6px;">General</div>
                        <div style="color:#334155; font-size:14px; line-height:1.6;">
                            <div><strong>ID:</strong> {{ $res->unique_id ?? $res->id }}</div>
                            <div><strong>Status:</strong> {{ $res->status }}</div>
                            <div><strong>Payment:</strong> {{ $res->payment_status }} ({{ $res->payment_method }})</div>
                            <div><strong>Amount:</strong> {{ number_format((float)$res->total_price, 2) }} {{ $res->currency }}</div>
                            <div><strong>Round Trip:</strong> {{ $res->round_trip ? 'Yes' : 'No' }}</div>
                            @if($res->agency)
                                <div><strong>Agency:</strong> {{ $res->agency?->name }} (#{{ $res->agency?->id }})</div>
                            @endif
                            @if($res->taxiProvider)
                                <div><strong>Provider:</strong> {{ $res->taxiProvider?->name }} (#{{ $res->taxiProvider?->id }})</div>
                            @endif
                            @if($res->driver)
                                <div><strong>Driver:</strong> {{ $res->driver?->name }} (#{{ $res->driver?->id }})</div>
                            @endif
                        </div>
                    </div>
                    <div>
                        <div style="font-weight:700; color:#0f172a; margin-bottom:6px;">Passenger</div>
                        <div style="color:#334155; font-size:14px; line-height:1.6;">
                            <div><strong>Name:</strong> {{ $res->customer?->name }}</div>
                            <div><strong>Email:</strong> {{ $res->customer?->email }}</div>
                            <div><strong>Phone:</strong> {{ $res->customer?->phone }}</div>
                            <div><strong>Count:</strong> {{ $res->passenger_count }}</div>
                        </div>
                    </div>
                </div>

                <div style="margin-top:16px; display:grid; grid-template-columns: 1fr 1fr; gap:16px;">
                    <div>
                        <div style="font-weight:700; color:#0f172a; margin-bottom:6px;">Pickup</div>
                        <div style="color:#334155; font-size:14px; line-height:1.6;">
                            <div>{{ $res->pickup_address }}</div>
                            <div>{{ $res->date_of_arrival }} {{ $res->time_of_arrival }}</div>
                            <div>({{ $res->pickup_latitude }}, {{ $res->pickup_longitude }})</div>
                        </div>
                    </div>
                    <div>
                        <div style="font-weight:700; color:#0f172a; margin-bottom:6px;">Dropoff</div>
                        <div style="color:#334155; font-size:14px; line-height:1.6;">
                            <div>{{ $res->dropoff_address }}</div>
                            <div>{{ $res->date_of_departure }} {{ $res->time_of_departure }}</div>
                            <div>({{ $res->dropoff_latitude }}, {{ $res->dropoff_longitude }})</div>
                        </div>
                    </div>
                </div>

                <div style="margin-top:16px;">
                    <div style="font-weight:700; color:#0f172a; margin-bottom:6px;">Vehicle & Route</div>
                    <div style="color:#334155; font-size:14px; line-height:1.6;">
                        <div><strong>Vehicle Type:</strong> {{ $res->vehicleType?->name }}</div>
                        <div><strong>From Destination:</strong> {{ $res->fromDestination?->name }}</div>
                        <div><strong>To Destination:</strong> {{ $res->toDestination?->name }}</div>
                    </div>
                </div>

                @if($res->orderedProducts && $res->orderedProducts->count())
                    <div style="margin-top:16px;">
                        <div style="font-weight:700; color:#0f172a; margin-bottom:6px;">Products</div>
                        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse; font-size:14px;">
                            <thead>
                                <tr>
                                    <th align="left" style="padding:8px; border-bottom:1px solid #e5e7eb;">Product</th>
                                    <th align="right" style="padding:8px; border-bottom:1px solid #e5e7eb;">Qty</th>
                                    <th align="right" style="padding:8px; border-bottom:1px solid #e5e7eb;">Unit</th>
                                    <th align="right" style="padding:8px; border-bottom:1px solid #e5e7eb;">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($res->orderedProducts as $op)
                                    <tr>
                                        <td style="padding:8px; border-bottom:1px solid #f1f5f9;">{{ $op->product_name ?? ('#'.$op->product_id) }}</td>
                                        <td align="right" style="padding:8px; border-bottom:1px solid #f1f5f9;">{{ $op->quantity }}</td>
                                        <td align="right" style="padding:8px; border-bottom:1px solid #f1f5f9;">{{ number_format((float)($op->unit_price ?? 0), 2) }} {{ $res->currency }}</td>
                                        <td align="right" style="padding:8px; border-bottom:1px solid #f1f5f9;">{{ number_format((float)($op->total_price ?? 0), 2) }} {{ $res->currency }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                @if($res->flightDetails)
                    <div style="margin-top:16px; display:grid; grid-template-columns: 1fr 1fr; gap:16px;">
                        <div>
                            <div style="font-weight:700; color:#0f172a; margin-bottom:6px;">Flight</div>
                            <div style="color:#334155; font-size:14px; line-height:1.6;">
                                <div><strong>Airline:</strong> {{ $res->flightDetails?->airline ?? '-' }}</div>
                                <div><strong>Code:</strong> {{ $res->flightDetails?->flight_code ?? '-' }}</div>
                                <div><strong>Date:</strong> {{ $res->flightDetails?->flight_date ?? '-' }}</div>
                                <div><strong>Time:</strong> {{ $res->flightDetails?->flight_time ?? '-' }}</div>
                            </div>
                        </div>
                        <div>
                            <div style="font-weight:700; color:#0f172a; margin-bottom:6px;">Airport</div>
                            <div style="color:#334155; font-size:14px; line-height:1.6;">
                                <div><strong>Terminal:</strong> {{ $res->flightDetails?->terminal ?? '-' }}</div>
                                <div><strong>Note:</strong> {{ $res->flightDetails?->note ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                @endif

                @if($res->petDetails)
                    <div style="margin-top:16px;">
                        <div style="font-weight:700; color:#0f172a; margin-bottom:6px;">Pet</div>
                        <div style="color:#334155; font-size:14px; line-height:1.6;">
                            <div><strong>Type:</strong> {{ $res->petDetails?->type ?? '-' }}</div>
                            <div><strong>Count:</strong> {{ $res->petDetails?->count ?? '-' }}</div>
                            <div><strong>Note:</strong> {{ $res->petDetails?->note ?? '-' }}</div>
                        </div>
                    </div>
                @endif

                @if($res->paymentDetails)
                    <div style="margin-top:16px;">
                        <div style="font-weight:700; color:#0f172a; margin-bottom:6px;">Payment Details</div>
                        <div style="color:#334155; font-size:14px; line-height:1.6;">
                            <div><strong>Gateway:</strong> {{ $res->paymentDetails?->payment_gateway }}</div>
                            <div><strong>Status:</strong> {{ $res->paymentDetails?->payment_status }}</div>
                            <div><strong>Amount:</strong> {{ number_format((float)($res->paymentDetails?->amount ?? 0), 2) }} {{ $res->paymentDetails?->currency ?? $res->currency }}</div>
                            <div><strong>Transaction ID:</strong> {{ $res->paymentDetails?->transaction_id }}</div>
                            <div><strong>Paid At:</strong> {{ optional($res->paymentDetails?->paid_at)->format('d.m.Y H:i') }}</div>
                        </div>
                    </div>
                @endif
            </td>
        </tr>
    </table>
</div>


