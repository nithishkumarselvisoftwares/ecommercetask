@component('mail::message')
@if(! empty($headerImageCid))
<div style="margin:0 0 20px;text-align:center;">
    <img src="cid:{{ $headerImageCid }}" alt="{{ $appName }} promotion" style="display:block;max-width:100%;height:auto;margin:0 auto;border-radius:18px;">
</div>
@endif

# {{ $headline }}

<p style="font-size:15px;line-height:1.7;color:#334155;margin:0 0 16px;">{!! nl2br(e($content)) !!}</p>

@if(! empty($buttonText) && ! empty($buttonUrl))
@component('mail::button', ['url' => $buttonUrl])
{{ $buttonText }}
@endcomponent
@endif

@if(! empty($footerImageCid))
<div style="margin:24px 0 0;text-align:center;">
    <img src="cid:{{ $footerImageCid }}" alt="{{ $appName }} promotion footer" style="display:block;max-width:100%;height:auto;margin:0 auto;border-radius:18px;">
</div>
@endif

<b>Thanks Team,</b>,
{{ $appName }}

<p style="margin-top:24px;font-size:12px;color:#64748b;text-align:center;">Do not want promotional emails? <a href="{{ $unsubscribeUrl }}">Unsubscribe</a>. Essential order and security messages will continue.</p>
@endcomponent
