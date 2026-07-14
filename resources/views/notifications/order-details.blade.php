<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $headline }}</title>
</head>
<body style="margin:0;background:#f1f5f9;color:#0f172a;font-family:Arial,Helvetica,sans-serif;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:28px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:680px;background:#ffffff;border:1px solid #e2e8f0;border-radius:24px;overflow:hidden;">
                <tr>
                    <td align="center" style="padding:24px;background:#ffffff;border-bottom:1px solid #e2e8f0;">
                        <x-email-brand />
                    </td>
                </tr>
                <tr>
                    <td style="padding:30px 28px 12px;">
                        <p style="margin:0 0 8px;color:#0284c7;font-size:12px;font-weight:700;letter-spacing:2px;text-transform:uppercase;">Order update</p>
                        <h1 style="margin:0;color:#0f172a;font-size:28px;line-height:1.25;">{{ $headline }}</h1>
                        <p style="margin:14px 0 0;color:#475569;font-size:15px;line-height:1.7;">Hello {{ $customer->name ?: 'Customer' }}, here are the latest details for order <strong>{{ $order->order_number }}</strong>.</p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:16px 28px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eff6ff;border:1px solid #bae6fd;border-radius:16px;">
                            <tr>
                                @if($previousStatus)
                                    <td width="33%" style="padding:16px;border-right:1px solid #bae6fd;"><span style="display:block;color:#64748b;font-size:11px;text-transform:uppercase;">Previous</span><strong style="display:block;margin-top:5px;text-transform:capitalize;">{{ $previousStatus }}</strong></td>
                                @endif
                                <td width="{{ $previousStatus ? '33%' : '50%' }}" style="padding:16px;border-right:1px solid #bae6fd;"><span style="display:block;color:#64748b;font-size:11px;text-transform:uppercase;">Current status</span><strong style="display:block;margin-top:5px;color:#0369a1;text-transform:capitalize;">{{ $currentStatus }}</strong></td>
                                <td width="{{ $previousStatus ? '34%' : '50%' }}" style="padding:16px;"><span style="display:block;color:#64748b;font-size:11px;text-transform:uppercase;">Updated</span><strong style="display:block;margin-top:5px;">{{ $updatedAt->format('d M Y, h:i A') }}</strong></td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding:12px 28px;">
                        <h2 style="margin:0 0 12px;font-size:18px;">Products</h2>
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;">
                            @foreach($products as $product)
                                <tr>
                                    <td width="82" style="padding:14px;border-bottom:1px solid #e2e8f0;vertical-align:top;">
                                        @if($product['image_cid'])
                                            <img src="cid:{{ $product['image_cid'] }}" alt="{{ $product['name'] }}" width="68" height="68" style="display:block;width:68px;height:68px;border-radius:12px;object-fit:cover;">
                                        @else
                                            <div style="display:table-cell;width:68px;height:68px;border-radius:12px;background:#e0f2fe;color:#0369a1;font-size:24px;font-weight:700;text-align:center;vertical-align:middle;">{{ strtoupper(substr($product['name'], 0, 1)) }}</div>
                                        @endif
                                    </td>
                                    <td style="padding:14px;border-bottom:1px solid #e2e8f0;vertical-align:top;">
                                        <strong style="display:block;font-size:15px;">{{ $product['name'] }}</strong>
                                        <span style="display:block;margin-top:5px;color:#64748b;font-size:12px;">SKU: {{ $product['sku'] }}</span>
                                        <span style="display:block;margin-top:7px;color:#334155;font-size:13px;">Quantity: <strong>{{ $product['quantity'] }}</strong> &nbsp; | &nbsp; Unit price: <strong>&#8377;{{ number_format($product['unit_price'], 2) }}</strong></span>
                                    </td>
                                    <td width="110" align="right" style="padding:14px;border-bottom:1px solid #e2e8f0;vertical-align:middle;font-size:14px;font-weight:700;">&#8377;{{ number_format($product['line_total'], 2) }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding:16px 28px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                            <tr><td style="padding:5px 0;color:#64748b;font-size:14px;">Subtotal</td><td align="right" style="padding:5px 0;font-size:14px;">&#8377;{{ number_format((float) $order->subtotal, 2) }}</td></tr>
                            <tr><td style="padding:5px 0;color:#64748b;font-size:14px;">Shipping</td><td align="right" style="padding:5px 0;font-size:14px;">&#8377;{{ number_format((float) $order->shipping_charges, 2) }}</td></tr>
                            <tr><td style="padding:5px 0;color:#64748b;font-size:14px;">Tax</td><td align="right" style="padding:5px 0;font-size:14px;">&#8377;{{ number_format((float) $order->tax_amount, 2) }}</td></tr>
                            <tr><td style="padding:12px 0 5px;border-top:1px solid #e2e8f0;font-size:17px;font-weight:700;">Total</td><td align="right" style="padding:12px 0 5px;border-top:1px solid #e2e8f0;font-size:17px;font-weight:700;">&#8377;{{ number_format((float) $order->total_amount, 2) }}</td></tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding:4px 28px 18px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;border-radius:16px;">
                            <tr>
                                <td width="50%" style="padding:16px;vertical-align:top;">
                                    <strong style="display:block;font-size:13px;">Payment</strong>
                                    <span style="display:block;margin-top:7px;color:#64748b;font-size:13px;text-transform:uppercase;">{{ $order->payment_method }} / {{ $order->payment_status }}</span>
                                </td>
                                <td width="50%" style="padding:16px;vertical-align:top;">
                                    <strong style="display:block;font-size:13px;">Delivery address</strong>
                                    <span style="display:block;margin-top:7px;color:#64748b;font-size:13px;line-height:1.6;">{{ $order->address?->name }}<br>{{ $order->address?->full_address }}<br>Phone: {{ $order->address?->phone_number }}@if($order->address?->secondary_phone_number)<br>Secondary: {{ $order->address->secondary_phone_number }}@endif</span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                @if($order->cancellation_reason)
                    <tr><td style="padding:0 28px 18px;"><div style="border:1px solid #fecaca;border-radius:14px;background:#fff1f2;padding:14px;color:#9f1239;font-size:13px;"><strong>Cancellation reason:</strong> {{ $order->cancellation_reason }}</div></td></tr>
                @endif
                <tr>
                    <td align="center" style="padding:8px 28px 30px;">
                        <a href="{{ route('orders.show', $order) }}" style="display:inline-block;border-radius:12px;background:#0284c7;padding:13px 24px;color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;">View order details</a>
                    </td>
                </tr>
                <tr>
                    <td align="center" style="padding:20px;background:#0f172a;color:#94a3b8;font-size:12px;">This email was sent by {{ config('app.name') }}.</td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
