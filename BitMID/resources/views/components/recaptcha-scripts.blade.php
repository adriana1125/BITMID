<link rel="stylesheet" href="{{ asset('css/recaptcha.css') }}">

<script>
    // Google reCAPTCHA llama esta función cuando su API termina de cargar.
    window.initBitmidRecaptchas = function () {
        const inicializar = function () {
            const contenedores = document.querySelectorAll('.g-recaptcha');
            const estados = new Map();

            contenedores.forEach(function (contenedor) {
                const formulario = contenedor.closest('form');

                if (!formulario) {
                    return;
                }

                if (!estados.has(formulario)) {
                    const botones = Array.from(formulario.querySelectorAll(
                        'button[type="submit"], input[type="submit"]'
                    ));

                    const estado = {
                        botones: botones,
                        widgets: [],
                        resueltos: new Set(),
                        mensaje: formulario.querySelector('[data-captcha-status]')
                    };

                    if (!estado.mensaje) {
                        estado.mensaje = document.createElement('p');
                        estado.mensaje.className = 'captcha-status';
                        estado.mensaje.setAttribute('data-captcha-status', '');
                        estado.mensaje.setAttribute('role', 'status');
                        estado.mensaje.setAttribute('aria-live', 'polite');
                        contenedor.insertAdjacentElement('afterend', estado.mensaje);
                    }

                    estado.botones.forEach(function (boton) {
                        boton.disabled = true;
                        boton.classList.add('captcha-submit');
                        boton.setAttribute('aria-disabled', 'true');
                    });

                    estado.mostrarEstado = function (resuelto, mensaje, tipo) {
                        const todosResueltos = estado.widgets.length > 0 &&
                            estado.widgets.every(function (widget) {
                                return widget.id !== null && estado.resueltos.has(widget.contenedor);
                            });

                        estado.botones.forEach(function (boton) {
                            boton.disabled = !todosResueltos;
                            boton.setAttribute('aria-disabled', String(!todosResueltos));
                        });

                        estado.mensaje.textContent = mensaje || (todosResueltos
                            ? 'Verificación completada. Ya puedes continuar.'
                            : 'Completa la verificación para habilitar el botón.');
                        estado.mensaje.dataset.state = tipo || (todosResueltos ? 'success' : 'pending');
                    };

                    formulario.addEventListener('submit', function (evento) {
                        const todosResueltos = estado.widgets.length > 0 &&
                            estado.widgets.every(function (widget) {
                                return widget.id !== null &&
                                    estado.resueltos.has(widget.contenedor) &&
                                    window.grecaptcha &&
                                    window.grecaptcha.getResponse(widget.id).length > 0;
                            });

                        if (!todosResueltos) {
                            evento.preventDefault();
                            estado.mostrarEstado(false,
                                'Debes completar el CAPTCHA antes de enviar este formulario.',
                                'error'
                            );
                        }
                    });

                    estados.set(formulario, estado);
                }

                const estado = estados.get(formulario);
                const claveSitio = contenedor.dataset.sitekey;
                const widget = { contenedor: contenedor, id: null };
                estado.widgets.push(widget);

                if (!claveSitio) {
                    estado.mostrarEstado(false,
                        'Falta configurar RECAPTCHA_SITE_KEY en el archivo .env.',
                        'error'
                    );
                    return;
                }

                try {
                    widget.id = window.grecaptcha.render(contenedor, {
                        sitekey: claveSitio,
                        callback: function () {
                            estado.resueltos.add(contenedor);
                            estado.mostrarEstado(true);
                        },
                        'expired-callback': function () {
                            estado.resueltos.delete(contenedor);
                            estado.mostrarEstado(false,
                                'La verificación venció. Complétala nuevamente.',
                                'error'
                            );
                        },
                        'error-callback': function () {
                            estado.resueltos.delete(contenedor);
                            estado.mostrarEstado(false,
                                'No se pudo validar el CAPTCHA. Revisa tu conexión e inténtalo de nuevo.',
                                'error'
                            );
                        }
                    });
                } catch (error) {
                    estado.mostrarEstado(false,
                        'No se pudo cargar el CAPTCHA. Verifica la clave de sitio configurada.',
                        'error'
                    );
                }
            });
        };

        // La API puede cargarse antes de que el navegador termine de crear el formulario.
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', inicializar, { once: true });
        } else {
            inicializar();
        }
    };
</script>

<script
    src="https://www.google.com/recaptcha/api.js?onload=initBitmidRecaptchas&render=explicit"
    async
    defer
></script>
