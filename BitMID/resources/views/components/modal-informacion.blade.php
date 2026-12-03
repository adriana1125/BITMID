@props(['id', 'tituloId', 'descripcionId', 'selector', 'mensaje'])

<div id="{{ $id }}" class="modal-proceso" data-selector="{{ $selector }}" hidden>
    <div class="modal-contenido" role="dialog" aria-modal="true" aria-labelledby="{{ $tituloId }}">
        <button type="button" class="modal-cerrar" aria-label="Cerrar ventana">&times;</button>
        <h2 id="{{ $tituloId }}"></h2>
        <p id="{{ $descripcionId }}"></p>
        <p class="modal-mensaje">{{ $mensaje }}</p>
        <a href="{{ route('login') }}" class="modal-login">Iniciar sesión</a>
    </div>
</div>

@once
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.modal-proceso[data-selector]').forEach(function (modal) {
            const titulo = modal.querySelector('h2');
            const descripcion = modal.querySelector('p');
            const cerrar = modal.querySelector('.modal-cerrar');

            if (!titulo || !descripcion || !cerrar) return;

            document.querySelectorAll(modal.dataset.selector).forEach(function (boton) {
                boton.addEventListener('click', function () {
                    titulo.textContent = boton.dataset.titulo;
                    descripcion.textContent = boton.dataset.descripcion;
                    modal.hidden = false;
                });
            });

            cerrar.addEventListener('click', function () { modal.hidden = true; });
            modal.addEventListener('click', function (event) {
                if (event.target === modal) modal.hidden = true;
            });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') modal.hidden = true;
            });
        });
    });
    </script>
@endonce
