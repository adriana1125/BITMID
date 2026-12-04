@props(['empresa' => null])

<x-perfil.seccion
    titulo="Información general"
    form-id="form-general"
    :accion="route('perfil.actualizar.general')"
    :validar-cancelar="true"
>
    <!-- CORREO ELECTRÓNICO -->

    <x-campo-form
        label="Correo electrónico"
        type="email"
        name="correo"
        :value="old('correo', $empresa->correo ?? '')"
        clase-campo="edit-field"
        :marca-requerido="true"
    />

    <!-- NOMBRE DE LA EMPRESA -->

    <x-campo-form
        label="Nombre de la empresa"
        type="text"
        name="nombre"
        :value="old('nombre', $empresa->nombre ?? '')"
        clase-campo="edit-field"
        :marca-requerido="true"
    />

    <!-- GIRO EMPRESARIAL -->

    <x-campo-form
        label="Giro empresarial"
        type="select"
        name="giro"
        clase-campo="edit-field"
        :marca-requerido="true"
    >
        <option value="">Seleccione una opción</option>

        <option
            value="servicios"
            {{ old('giro', $empresa->giro ?? '') === 'servicios' ? 'selected' : '' }}
        >
            Servicios
        </option>

        <option
            value="comercio"
            {{ old('giro', $empresa->giro ?? '') === 'comercio' ? 'selected' : '' }}
        >
            Comercio
        </option>

        <option
            value="industrial"
            {{ old('giro', $empresa->giro ?? '') === 'industrial' ? 'selected' : '' }}
        >
            Manufactura
        </option>
    </x-campo-form>

    <!-- NÚMERO DE EMPLEADOS -->

    <x-campo-form
        label="Número de empleados"
        type="text"
        name="empleados"
        :value="old('empleados', $empresa->empleados ?? '')"
        clase-campo="edit-field"
        :marca-requerido="true"
    />

    <!-- ESTADO -->

    <x-campo-form
        label="Estado"
        type="text"
        name="estado"
        :value="old('estado', $empresa->estado ?? '')"
        clase-campo="edit-field"
        :marca-requerido="true"
    />

    <x-slot:tarjetas>
        <x-perfil.tarjeta
            icono="✉"
            titulo="Correo electrónico"
            :valor="$empresa->correo ?? 'No disponible'"
        />

        <x-perfil.tarjeta
            icono="🏢"
            titulo="Nombre de la empresa"
            :valor="$empresa->nombre ?? 'No disponible'"
        />

        <x-perfil.tarjeta
            icono="📊"
            titulo="Giro empresarial"
            :valor="$empresa->giro ?? 'No disponible'"
        />

        <x-perfil.tarjeta
            icono="👥"
            titulo="Número de empleados"
            :valor="$empresa->empleados ?? 'No disponible'"
        />

        <x-perfil.tarjeta
            icono="📍"
            titulo="Estado"
            :valor="$empresa->estado ?? 'No disponible'"
        />
    </x-slot:tarjetas>
</x-perfil.seccion>