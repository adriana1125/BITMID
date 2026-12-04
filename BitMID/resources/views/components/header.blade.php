
@php
    // Recuperar el nombre de la empresa que inició sesión.
    $nombreEmpresaNavbar = null;

    if (session()->has('empresa_id')) {
        $nombreEmpresaNavbar = DB::table('empresas')
            ->where('id', session('empresa_id'))
            ->value('nombre');
    }
@endphp

<!-- BARRA DE NAVEGACIÓN -->
<header>
    <nav class="navbar">

        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('inicio') }}" aria-label="BitMID, ir al inicio">
                <img src="{{ asset('images/BITMID2.png') }}" alt="Logo de BitMID">
                <h2>BitMID</h2>
            </a>
        </div>

        <ul class="menu">
            <li>
                <a href="{{ route('soluciones') }}">Soluciones</a>
            </li>

            <li>
                <a href="{{ route('servicios') }}">Servicios</a>
            </li>

            <li>
                <a href="{{ route('nosotros') }}">Nosotros</a>
            </li>

            <li>
                <a href="{{ route('contacto') }}">Contacto</a>
            </li>
        </ul>

        <div class="boton-login">

            <div class="dropdown-perfil">

                <!-- Botón del icono de perfil y nombre de empresa -->
                <button type="button"
                        class="btn-perfil"
                        id="btnPerfil"
                        aria-label="Menú de usuario"
                        aria-expanded="false">

                    <i class="fa-solid fa-user"></i>

                    @if(session()->has('usuario_demo'))
                        <span class="nombre-empresa-navbar">
                            {{ $nombreEmpresaNavbar }}
                        </span>
                    @endif

                </button>

                <!-- Menú desplegable -->
                <div class="dropdown-menu-perfil" id="menuPerfil">

                    @if(session()->has('usuario_demo'))

                        <!-- Opciones para usuarios con sesión iniciada -->
                        <a href="{{ route('perfil') }}">
                            <i class="fa-regular fa-user"></i>
                            Mi perfil
                        </a>

                        <form action="{{ route('cerrar.sesion') }}" method="POST">
                            @csrf

                            <button type="submit">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                Cerrar sesión
                            </button>
                        </form>

                    @else

                        <!-- Opciones para visitantes -->
                        <a href="{{ route('login') }}">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            Iniciar sesión
                        </a>

                        <a href="{{ route('registro') }}">
                            <i class="fa-solid fa-user-plus"></i>
                            Registrarse
                        </a>

                    @endif

                </div>

            </div>

        </div>

    </nav>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const botonPerfil = document.getElementById('btnPerfil');
    const menuPerfil = document.getElementById('menuPerfil');

    if (botonPerfil && menuPerfil) {

        // Abrir y cerrar el menú
        botonPerfil.addEventListener('click', function () {

            menuPerfil.classList.toggle('activo');

            const abierto = menuPerfil.classList.contains('activo');

            botonPerfil.setAttribute('aria-expanded', abierto);

        });

        // Cerrar al hacer clic fuera del menú
        document.addEventListener('click', function (event) {

            if (!botonPerfil.contains(event.target) &&
                !menuPerfil.contains(event.target)) {

                menuPerfil.classList.remove('activo');
                botonPerfil.setAttribute('aria-expanded', 'false');

            }

        });

        // Cerrar con la tecla Escape
        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape') {
                menuPerfil.classList.remove('activo');
                botonPerfil.setAttribute('aria-expanded', 'false');
            }

        });

    }

});
</script>
