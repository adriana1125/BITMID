@props(['empresa' => null])

<div class="profile-header">
    <div class="company-info">
        <h2>
            {{ $empresa->nombre ?? 'Nombre de la empresa' }}
        </h2>

        <p>
            {{ $empresa->correo ?? 'Correo no disponible' }}
        </p>

        <span class="company-type">
            {{ $empresa->giro ?? 'Giro no especificado' }}
        </span>
    </div>

    <button class="btn-edit">
        Editar perfil
    </button>
</div>