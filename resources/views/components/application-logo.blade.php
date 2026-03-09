@php
$logoPath = file_exists(public_path('images/adooks-logo.png'))
    ? asset('images/adooks-logo.png')
    : asset('images/adooks-logo.svg');
@endphp
<img {{ $attributes->merge(['class' => 'block h-20 w-auto']) }} src="{{ $logoPath }}" alt="adooks logo">
