@props(['empresa' => null])

<div class="profile-header">

    <div class="company-info">

        <h2>
            {{ $empresa->nombre ?? 'Tecnologías del Sureste S.A. de C.V.' }}
        </h2>

        <p>
            {{ $empresa->correo ?? 'contacto@empresa.com' }}
        </p>

        <span class="company-type">
            {{ $empresa->giro ?? 'Servicios' }}
        </span>

    </div>

    <button class="btn-edit">
        Editar perfil
    </button>

</div>
