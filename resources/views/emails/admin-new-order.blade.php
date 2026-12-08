@php
$items = is_array($order->items)
? $order->items
: (json_decode($order->items ?? '[]', true) ?: []);

$paymentMap = [
'cod' => 'Cash on Pickup (COD)',
'bank' => 'Bank Transfer / Raast / EasyPaisa',
'voucher' => 'Academic Grant / Clinical Voucher',
];
$rawPayment = strtolower((string) ($order->payment_method ?? 'cod'));
$paymentLabel = $paymentMap[$rawPayment] ?? strtoupper($rawPayment);

$rawNotes = trim((string) ($order->notes ?? ''));
$customerNote = '';
if (str_contains($rawNotes, 'Notes:')) {
$parts = explode('Notes:', $rawNotes, 2);
$customerNote = trim($parts[1] ?? '');
} elseif ($rawNotes !== '' && !str_starts_with($rawNotes, 'Pickup Only')) {
$customerNote = $rawNotes;
}
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>New Order {{ $order->order_number }}</title>
</head>

<body style="margin:0; padding:24px; background-color:#FAF7F2; font-family:'Helvetica Neue', Arial, sans-serif; color:#2A1F1B;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px; margin:0 auto; background-color:#FFFFFF; border:1px solid #E8DDCF; border-radius:18px; overflow:hidden;">
        <!-- Header -->
        <tr>
            <td style="background-color:#3D261E; padding:24px 28px; color:#FAF7F2;">
                <p style="margin:0; font-size:11px; letter-spacing:1.5px; text-transform:uppercase; color:#E49A44; font-weight:bold;">
                    NutriBake • New Pickup Order
                </p>
                <h1 style="margin:6px 0 0; font-size:24px; font-weight:600; font-family:Georgia, serif; color:#FFFFFF;">
                    {{ $order->order_number }}
                </h1>
                <p style="margin:6px 0 0; font-size:12px; color:#FAF7F2; opacity:0.85;">
                    Placed {{ $order->created_at ? $order->created_at->format('d M Y, h:i A') : now()->format('d M Y, h:i A') }} · Status: {{ $order->status }}
                </p>
            </td>
        </tr>

        <!-- Customer Details -->
        <tr>
            <td style="padding:24px 28px 12px;">
                <h2 style="margin:0 0 10px; font-size:12px; text-transform:uppercase; letter-spacing:1px; color:#5E7252;">Customer Details</h2>
                <table role="presentation" width="100%" cellspacing="0" cellpadding="6" style="background-color:#FAF7F2; border:1px solid #E8DDCF; border-radius:12px; font-size:13px;">
                    <tr>
                        <td style="color:#6E5A52; width:120px;"><strong>Name:</strong></td>
                        <td style="color:#3D261E;">{{ $order->recipient_name }}</td>
                    </tr>
                    <tr>
                        <td style="color:#6E5A52;"><strong>Phone:</strong></td>
                        <td style="color:#3D261E;">{{ $order->recipient_phone }}</td>
                    </tr>
                    <tr>
                        <td style="color:#6E5A52;"><strong>Email:</strong></td>
                        <td style="color:#3D261E;">{{ $order->recipient_email }}</td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Ordered Items -->
        <tr>
            <td style="padding:12px 28px;">
                <h2 style="margin:0 0 10px; font-size:12px; text-transform:uppercase; letter-spacing:1px; color:#5E7252;">Ordered Items</h2>
                <table role="presentation" width="100%" cellspacing="0" cellpadding="10" style="border-collapse:collapse; border:1px solid #E8DDCF; font-size:13px;">
                    <thead>
                        <tr style="background-color:#FAF7F2; text-align:left; border-bottom:1px solid #E8DDCF;">
                            <th style="color:#3D261E;">Treat</th>
                            <th style="color:#3D261E; text-align:center;">Qty</th>
                            <th style="color:#3D261E; text-align:right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                        @php
                        $qty = (int) ($item['quantity'] ?? 1);
                        $pieces = (int) ($item['pieces'] ?? ($qty * 6));
                        $lineTotal = (float) ($item['line_total'] ?? (($item['price'] ?? 0) * $qty));
                        @endphp
                        <tr style="border-bottom:1px solid #F0E6DA;">
                            <td style="color:#3D261E; font-weight:500;">{{ $item['name'] ?? 'Bakery Treat' }}</td>
                            <td style="text-align:center; color:#2A1F1B;">{{ $qty }} {{ $qty === 1 ? 'pkt' : 'pkts' }} ({{ $pieces }} pcs)</td>
                            <td style="text-align:right; color:#C97D36; font-weight:bold;">PKR {{ number_format($lineTotal, 0) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" style="color:#6E5A52;">Custom bakery batch</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr style="background-color:#FAF7F2;">
                            <td colspan="2" style="font-weight:bold; color:#3D261E;">Grand Total</td>
                            <td style="text-align:right; font-size:16px; font-weight:bold; color:#3D261E;">
                                PKR {{ number_format((float) $order->total_amount, 0) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </td>
        </tr>

        <!-- Pickup & Payment -->
        <tr>
            <td style="padding:12px 28px 24px;">
                <h2 style="margin:0 0 10px; font-size:12px; text-transform:uppercase; letter-spacing:1px; color:#A96345;">Pickup &amp; Payment</h2>
                <table role="presentation" width="100%" cellspacing="0" cellpadding="6" style="background-color:#FAF7F2; border:1px solid #E8DDCF; border-radius:12px; font-size:13px;">
                    <tr>
                        <td style="color:#6E5A52; width:120px;"><strong>Counter:</strong></td>
                        <td style="color:#3D261E;">{{ $order->pickup_location }}</td>
                    </tr>
                    <tr>
                        <td style="color:#6E5A52;"><strong>Time Slot:</strong></td>
                        <td style="color:#3D261E;">{{ $order->pickup_slot }}</td>
                    </tr>
                    <tr>
                        <td style="color:#6E5A52;"><strong>Payment:</strong></td>
                        <td style="color:#5E7252; font-weight:bold;">{{ $paymentLabel }}</td>
                    </tr>
                    @if($customerNote !== '')
                    <tr>
                        <td style="color:#6E5A52;"><strong>Note:</strong></td>
                        <td style="color:#3D261E;">{{ $customerNote }}</td>
                    </tr>
                    @endif
                </table>

                <div style="margin-top:22px; text-align:center;">
                    <a href="{{ url('/admin?tab=orders') }}" style="display:inline-block; background-color:#3D261E; color:#FFFFFF; text-decoration:none; padding:12px 26px; border-radius:999px; font-size:12px; font-weight:bold;">
                        Manage Order in Admin Portal →
                    </a>
                </div>
            </td>
        </tr>
    </table>
</body>

</html>