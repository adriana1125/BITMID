@props(['accion', 'mostrarExito' => false])

<input
    type="hidden"
    name="g-recaptcha-response"
    value=""
    data-recaptcha-action="{{ $accion }}"
    data-sitekey="{{ config('services.recaptcha.site_key') }}"
    autocomplete="off"
>

@if($mostrarExito && session('success'))
    <p class="captcha-status" data-state="success" role="status">{{ session('success') }}</p>
@endif

@error('captcha')
    <p class="captcha-status" data-state="error" role="alert">{{ $message }}</p>
@enderror

<p class="captcha-status" data-captcha-status role="status" aria-live="polite"></p>
<noscript>
    <p class="captcha-status" data-state="error">Activa JavaScript para realizar la verificación de seguridad.</p>
</noscript>

<button type="submit" class="captcha-submit" disabled aria-disabled="true">
    {{ $slot }}
</button>
