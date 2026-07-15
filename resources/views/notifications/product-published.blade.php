<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->product_name }}</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;color:#0f172a;font-family:Arial,Helvetica,sans-serif;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="width:100%;background:#f1f5f9;">
    <tr>
        <td align="center" style="padding:24px 12px;">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;overflow:hidden;border:1px solid #e2e8f0;border-radius:20px;background:#ffffff;box-shadow:0 12px 30px rgba(15,23,42,.08);">
                <tr>
                    <td align="center" style="padding:26px 32px 20px;">
                        <x-email-brand />
                    </td>
                </tr>

                @if(! empty($imageCids))
                    <tr>
                        <td style="padding:0;line-height:0;">
                            <img src="cid:{{ $imageCids[0] }}" alt="{{ $product->product_name }}" width="600" style="display:block;width:100%;max-width:600px;max-height:430px;height:auto;object-fit:contain;border:0;background:#f8fafc;">
                        </td>
                    </tr>
                    @if(count($imageCids) > 1)
                        <tr>
                            <td style="padding:18px 24px 6px;background:#f8fafc;">
                                <p style="margin:0 0 10px;font-size:11px;font-weight:700;letter-spacing:1.4px;text-transform:uppercase;color:#64748b;">More product views</p>
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="width:100%;table-layout:fixed;">
                                    @foreach(collect(array_slice($imageCids, 1))->chunk(2) as $imageRow)
                                        <tr>
                                            @foreach($imageRow as $galleryCid)
                                                <td width="50%" valign="top" style="width:50%;padding:4px;">
                                                    <img src="cid:{{ $galleryCid }}" alt="{{ $product->product_name }} product view" width="260" style="display:block;width:100%;height:180px;object-fit:contain;border:1px solid #e2e8f0;border-radius:12px;background:#ffffff;">
                                                </td>
                                            @endforeach
                                            @if($imageRow->count() === 1)<td width="50%" style="width:50%;padding:4px;"></td>@endif
                                        </tr>
                                    @endforeach
                                </table>
                                @if(($productImageCount ?? 0) > count($imageCids))
                                    <p style="margin:8px 0 0;text-align:center;font-size:12px;color:#64748b;">View all {{ $productImageCount }} photos on the product page.</p>
                                @endif
                            </td>
                        </tr>
                    @endif
                @endif

                <tr>
                    <td style="padding:32px 40px 36px;">
                        <p style="margin:0 0 10px;font-size:15px;line-height:1.6;color:#475569;">Hello {{ $customerName }},</p>
                        <p style="margin:0 0 8px;font-size:12px;font-weight:700;letter-spacing:1.8px;text-transform:uppercase;color:#0284c7;">{{ $eyebrow ?? 'Just added' }}</p>
                        <h1 style="margin:0 0 12px;font-size:30px;line-height:1.25;color:#0f172a;">{{ $product->product_name }}</h1>
                        @php($displayPrice = $currentPrice ?? (float) $product->price)
                        <p style="margin:0 0 24px;font-size:24px;font-weight:800;color:#0369a1;">₹{{ number_format($displayPrice, 2) }}</p>

                        @if(! empty($lead))
                            <p style="margin:0 0 24px;border-left:4px solid #0284c7;padding:12px 16px;background:#f0f9ff;font-size:14px;line-height:1.7;color:#0f172a;">{{ $lead }}</p>
                        @endif

                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="width:100%;margin:0 0 24px;border-collapse:collapse;border:1px solid #e2e8f0;">
                            <tr>
                                <td style="width:38%;border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;font-weight:700;color:#64748b;">SKU</td>
                                <td style="border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;color:#0f172a;">{{ $product->sku }}</td>
                            </tr>
                            <tr>
                                <td style="width:38%;border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;font-weight:700;color:#64748b;">Category</td>
                                <td style="border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;color:#0f172a;">{{ $product->category?->name ?? 'Uncategorized' }}</td>
                            </tr>
                            @isset($previousPrice)
                                <tr>
                                    <td style="width:38%;border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;font-weight:700;color:#64748b;">Previous price</td>
                                    <td style="border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;color:#64748b;text-decoration:line-through;">₹{{ number_format($previousPrice, 2) }}</td>
                                </tr>
                                <tr>
                                    <td style="width:38%;border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;font-weight:700;color:#64748b;">New price</td>
                                    <td style="border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;font-weight:800;color:#047857;">₹{{ number_format($currentPrice, 2) }}</td>
                                </tr>
                                <tr>
                                    <td style="width:38%;border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;font-weight:700;color:#64748b;">You save</td>
                                    <td style="border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;font-weight:800;color:#047857;">₹{{ number_format($savings, 2) }} ({{ $discountPercentage }}%)</td>
                                </tr>
                            @endisset
                            @isset($previousQuantity)
                                <tr>
                                    <td style="width:38%;border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;font-weight:700;color:#64748b;">Previous stock</td>
                                    <td style="border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;color:#0f172a;">{{ number_format($previousQuantity) }}</td>
                                </tr>
                                <tr>
                                    <td style="width:38%;border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;font-weight:700;color:#64748b;">Current stock</td>
                                    <td style="border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;color:#0f172a;">{{ number_format($currentQuantity) }}</td>
                                </tr>
                                <tr>
                                    <td style="width:38%;border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;font-weight:700;color:#64748b;">Stock change</td>
                                    <td style="border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;font-weight:700;color:#0f172a;">{{ $stockDifference }}</td>
                                </tr>
                            @else
                                <tr>
                                    <td style="width:38%;border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;font-weight:700;color:#64748b;">Available stock</td>
                                    <td style="border-bottom:1px solid #e2e8f0;padding:11px 14px;font-size:13px;color:#0f172a;">{{ number_format((int) $product->quantity) }}</td>
                                </tr>
                            @endisset
                            <tr>
                                <td style="width:38%;padding:11px 14px;font-size:13px;font-weight:700;color:#64748b;">Availability</td>
                                @php($displayQuantity = $currentQuantity ?? (int) $product->quantity)
                                <td style="padding:11px 14px;font-size:13px;font-weight:700;color:{{ $displayQuantity > 0 ? '#047857' : '#be123c' }};">{{ $displayQuantity > 0 ? 'In stock' : 'Out of stock' }}</td>
                            </tr>
                        </table>

                        <h2 style="margin:0 0 10px;font-size:17px;color:#0f172a;">Product details</h2>
                        <div style="font-size:14px;line-height:1.75;color:#475569;">{!! nl2br(e($product->description)) !!}</div>

                        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:28px auto 0;">
                            <tr>
                                <td align="center" style="border-radius:12px;background:#0284c7;">
                                    <a href="{{ $productUrl }}" style="display:inline-block;padding:14px 26px;color:#ffffff;font-size:15px;font-weight:700;text-decoration:none;">{{ $buttonText ?? 'View product' }}</a>
                                </td>
                            </tr>
                        </table>

                        <p style="margin:28px 0 0;border-top:1px solid #e2e8f0;padding-top:20px;text-align:center;font-size:12px;line-height:1.6;color:#64748b;">{{ $footerMessage ?? 'You received this email because a new product was published by '.$appName.'.' }} <a href="{{ $unsubscribeUrl }}" style="color:#0369a1;">Unsubscribe from product updates</a>.</p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
