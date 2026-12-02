@props(['titulo', 'recaptcha' => false])

<x-layouts.base :titulo="$titulo" page-css="css/login.css" :recaptcha="$recaptcha">
    <x-slot:head>{{ $head ?? '' }}</x-slot:head>

    {{ $slot }}
</x-layouts.base>
