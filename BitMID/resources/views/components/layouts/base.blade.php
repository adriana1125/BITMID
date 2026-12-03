@props([
    'titulo' => 'Empresa TI',
    'pageCss' => null,
    'fontAwesome' => null,
    'recaptcha' => false,
])

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $titulo }}</title>

    @if($fontAwesome)
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/{{ $fontAwesome }}/css/all.min.css">
    @endif

    @if($pageCss)
        <link rel="stylesheet" href="{{ asset($pageCss) }}">
    @endif

    @if($recaptcha)
        <x-recaptcha-scripts />
    @endif

    {{ $head ?? '' }}
</head>
<body>
    {{ $slot }}
</body>
</html>
