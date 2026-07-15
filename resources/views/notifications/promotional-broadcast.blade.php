<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $headline }}</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;color:#0f172a;font-family:Arial,Helvetica,sans-serif;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="width:100%;background:#f1f5f9;">
    <tr>
        <td align="center" style="padding:24px 12px;">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;overflow:hidden;border:1px solid #e2e8f0;border-radius:20px;background:#ffffff;box-shadow:0 12px 30px rgba(15,23,42,.08);">
                @if(! empty($headerImageCid))
                    <tr>
                        <td data-broadcast-section="header-image" style="padding:0;line-height:0;">
                            <img src="cid:{{ $headerImageCid }}" alt="{{ $appName }} promotion" width="600" style="display:block;width:100%;max-width:600px;height:auto;border:0;">
                        </td>
                    </tr>
                @endif

                <tr>
                    <td data-broadcast-section="brand-logo" align="center" style="padding:28px 32px 20px;">
                        <x-email-brand />
                    </td>
                </tr>

                <tr>
                    <td data-broadcast-section="content" style="padding:8px 40px 32px;">
                        <p style="margin:0 0 12px;font-size:15px;line-height:1.6;color:#475569;">Hello {{ $customerName }},</p>
                        <h1 style="margin:0 0 18px;font-size:28px;line-height:1.25;color:#0f172a;">{{ $headline }}</h1>
                        <div style="font-size:15px;line-height:1.75;color:#334155;">{!! nl2br(e($content)) !!}</div>

                        @if(! empty($buttonText) && ! empty($buttonUrl))
                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin:26px auto;">
                                <tr>
                                    <td data-broadcast-section="button" align="center" style="border-radius:12px;background:#0284c7;">
                                        <a href="{{ $buttonUrl }}" style="display:inline-block;padding:13px 24px;color:#ffffff;font-size:15px;font-weight:700;text-decoration:none;">{{ $buttonText }}</a>
                                    </td>
                                </tr>
                            </table>
                        @endif

                        <p style="margin:24px 0 0;font-size:14px;line-height:1.6;color:#475569;"><strong>Thanks Team,</strong><br>{{ $appName }}</p>
                        <p style="margin:24px 0 0;border-top:1px solid #e2e8f0;padding-top:18px;text-align:center;font-size:12px;line-height:1.6;color:#64748b;">Do not want promotional emails? <a href="{{ $unsubscribeUrl }}" style="color:#0369a1;">Unsubscribe</a>. Essential order and security messages will continue.</p>
                    </td>
                </tr>

                @if(! empty($footerImageCid))
                    <tr>
                        <td data-broadcast-section="footer-image" style="padding:0;line-height:0;">
                            <img src="cid:{{ $footerImageCid }}" alt="{{ $appName }} promotion footer" width="600" style="display:block;width:100%;max-width:600px;height:auto;border:0;">
                        </td>
                    </tr>
                @endif
            </table>
        </td>
    </tr>
</table>
</body>
</html>
