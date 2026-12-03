(function () {
    'use strict';

    const campos = Array.from(document.querySelectorAll('input[data-recaptcha-action]'));
    if (campos.length === 0) return;

    const claveSitio = campos[0].dataset.sitekey;
    const esperaMaxima = 15000;
    let cargaApi = null;

    function conTiempoLimite(promesa) {
        let temporizador;
        return Promise.race([
            promesa,
            new Promise(function (_, rechazar) {
                temporizador = setTimeout(function () {
                    rechazar(new Error('Tiempo de espera de reCAPTCHA agotado.'));
                }, esperaMaxima);
            })
        ]).finally(function () {
            clearTimeout(temporizador);
        });
    }

    // Cargar Google una sola vez y permitir reintentar si falla la conexión.
    function cargarApi() {
        if (!claveSitio) return Promise.reject(new Error('Falta la clave del sitio.'));
        if (cargaApi) return cargaApi;

        let script;
        cargaApi = conTiempoLimite(new Promise(function (resolver, rechazar) {
            function esperarApi() {
                const api = window.grecaptcha;
                if (!api || typeof api.ready !== 'function') {
                    rechazar(new Error('API de reCAPTCHA no disponible.'));
                    return;
                }
                api.ready(function () {
                    if (typeof api.execute === 'function') resolver(api);
                    else rechazar(new Error('API de reCAPTCHA incompleta.'));
                });
            }

            if (window.grecaptcha && typeof window.grecaptcha.execute === 'function') {
                esperarApi();
                return;
            }

            script = document.createElement('script');
            script.src = 'https://www.google.com/recaptcha/api.js?render=' + encodeURIComponent(claveSitio);
            script.async = true;
            script.onload = esperarApi;
            script.onerror = function () { rechazar(new Error('No se pudo cargar reCAPTCHA.')); };
            document.head.appendChild(script);
        })).catch(function (error) {
            if (script) {
                script.onload = null;
                script.onerror = null;
                script.remove();
            }
            cargaApi = null;
            throw error;
        });

        return cargaApi;
    }

    campos.forEach(function (campo) {
        const formulario = campo.closest('form');
        if (!formulario) return;

        const botones = Array.from(formulario.querySelectorAll('.captcha-submit'));
        const mensaje = formulario.querySelector('[data-captcha-status]');
        let ocupado = false;
        let permitirEnvio = false;

        function bloquear(bloqueado) {
            botones.forEach(function (boton) {
                boton.disabled = bloqueado;
                if (bloqueado) boton.setAttribute('aria-disabled', 'true');
                else boton.removeAttribute('aria-disabled');
            });
        }

        function mostrarEstado(texto, tipo) {
            if (!mensaje) return;
            mensaje.textContent = texto;
            mensaje.dataset.state = tipo;
        }

        function reiniciar() {
            campo.value = '';
            ocupado = false;
            permitirEnvio = false;
            bloquear(!claveSitio);
            formulario.removeAttribute('aria-busy');
        }

        reiniciar();
        if (!claveSitio) {
            mostrarEstado('La verificación de seguridad no está configurada.', 'error');
        }

        formulario.addEventListener('submit', async function (evento) {
            // El segundo submit lo produce requestSubmit después de obtener el token.
            if (permitirEnvio) {
                permitirEnvio = false;
                return;
            }

            evento.preventDefault();
            if (ocupado || !claveSitio) return;

            const botonOriginal = evento.submitter;
            ocupado = true;
            campo.value = '';
            bloquear(true);
            formulario.setAttribute('aria-busy', 'true');
            mostrarEstado('Verificando seguridad…', 'pending');

            try {
                const api = await cargarApi();
                // Obtener un token nuevo justo antes de cada envío, nunca al cargar la página.
                const token = await conTiempoLimite(api.execute(claveSitio, {
                    action: campo.dataset.recaptchaAction
                }));
                if (typeof token !== 'string' || token.trim() === '') throw new Error('Token vacío.');

                // El usuario pudo editar los campos mientras esperaba a Google.
                bloquear(false);
                if (!formulario.reportValidity()) {
                    reiniciar();
                    mostrarEstado('', '');
                    return;
                }

                campo.value = token;
                permitirEnvio = true;
                mostrarEstado('Enviando…', 'pending');
                if (botonOriginal && botonOriginal.form === formulario) {
                    formulario.requestSubmit(botonOriginal);
                } else {
                    formulario.requestSubmit();
                }
                if (permitirEnvio) {
                    // La validación nativa impidió el segundo envío.
                    reiniciar();
                    mostrarEstado('', '');
                } else {
                    bloquear(true);
                }
            } catch (error) {
                reiniciar();
                mostrarEstado('No se pudo verificar la seguridad. Revisa tu conexión e inténtalo nuevamente.', 'error');
            }
        });

        // Restaurar el botón y borrar tokens si se vuelve con el historial del navegador.
        window.addEventListener('pageshow', function (evento) {
            if (evento.persisted) {
                reiniciar();
                mostrarEstado('', '');
            }
        });
    });

    // Precargar la biblioteca; el token se solicita solamente al enviar.
    if (claveSitio) cargarApi().catch(function () {});
})();
