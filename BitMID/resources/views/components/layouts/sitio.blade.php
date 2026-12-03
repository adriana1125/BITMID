@props(['titulo' => 'Empresa TI', 'pageCss' => 'css/estilos.css'])

<x-layouts.base :titulo="$titulo" :page-css="$pageCss" font-awesome="6.5.2" :recaptcha="true">
    <x-slot:head>{{ $head ?? '' }}</x-slot:head>

    <x-header />
    {{ $slot }}
</x-layouts.base>
