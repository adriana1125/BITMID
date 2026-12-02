@props(['logo' => true, 'contenedor' => true])

@if($contenedor)
    <div class="login-container">
@endif

<div class="login-card">
    @if($logo)
        <img src="{{ asset('images/BITMID2.png') }}" alt="BitMID" class="logo">
    @endif

    {{ $slot }}
</div>

@if($contenedor)
    </div>
@endif
