<x-mail::message>
<x-slot:header>
<x-mail::header :url="config('app.url')">
<x-email-brand />
</x-mail::header>
</x-slot:header>

@if (! empty($greeting))
# {{ $greeting }}
@elseif ($level === 'error')
# Something went wrong
@else
# Hello!
@endif

@foreach ($introLines as $line)
{{ $line }}

@endforeach

@isset($actionText)
<x-mail::button :url="$actionUrl" :color="$level === 'error' ? 'error' : ($level === 'success' ? 'success' : 'primary')">
{{ $actionText }}
</x-mail::button>
@endisset

@foreach ($outroLines as $line)
{{ $line }}

@endforeach

@if (! empty($salutation))
{{ $salutation }}
@else
Regards,<br>
{{ config('app.name') }}
@endif

@isset($actionText)
<x-slot:subcopy>
If the "{{ $actionText }}" button does not work, copy and paste this URL into your browser:

<span class="break-all">[{{ $displayableActionUrl }}]({{ $actionUrl }})</span>
</x-slot:subcopy>
@endisset

<x-slot:footer>
<x-mail::footer>
&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
</x-mail::footer>
</x-slot:footer>
</x-mail::message>
