@props(['mostrarExito' => false])

<div
    class="g-recaptcha campo"
    data-sitekey="{{ config('services.recaptcha.site_key') }}"
    data-callback="habilitarBotonCaptcha"
></div>

@if($mostrarExito && session('success'))
    <p class="captcha-status" data-state="success" role="status">{{ session('success') }}</p>
@endif

@error('captcha')
    <span class="text-danger" style="color: red; font-size: 0.9em;">{{ $message }}</span>
@enderror

<button type="submit" class="captcha-submit" disabled aria-disabled="true">
    {{ $slot }}
</button>

<script>
    function habilitarBotonCaptcha() {
        const boton = document.querySelector('.captcha-submit');
        if (boton) {
            boton.disabled = false;
            boton.removeAttribute('aria-disabled');
        }
    }
</script>