@props(['empresa' => null])

<x-perfil.seccion titulo="Información general" form-id="form-general" :accion="route('perfil.actualizar.general')" :validar-cancelar="true">
    <!-- CORREO ELECTRÓNICO -->

    <x-campo-form
        label="Correo electrónico"
        type="email"
        name="correo"
        :value="old('correo', session('empresa_general.correo', $empresa->correo ?? 'contacto@empresa.com'))"
        clase-campo="edit-field"
        :marca-requerido="true"
    />

    <!-- NOMBRE DE LA EMPRESA -->

    <x-campo-form
        label="Nombre de la empresa"
        type="text"
        name="nombre"
        :value="old('nombre', session('empresa_general.nombre', $empresa->nombre ?? 'Tecnologías del Sureste S.A. de C.V.'))"
        clase-campo="edit-field"
        :marca-requerido="true"
    />

    <!-- GIRO EMPRESARIAL -->

    <x-campo-form label="Giro empresarial" type="select" name="giro" clase-campo="edit-field" :marca-requerido="true">
        @foreach(['Servicios', 'Comercio', 'Manufactura'] as $giro)

            <option value="{{ $giro }}"
                {{ old('giro', session('empresa_general.giro', $empresa->giro ?? 'Servicios')) == $giro ? 'selected' : '' }}>

                {{ $giro }}

            </option>

        @endforeach
    </x-campo-form>

    <!-- NÚMERO DE EMPLEADOS -->

    <x-campo-form
        label="Número de empleados"
        type="text"
        name="empleados"
        :value="old('empleados', session('empresa_general.empleados', $empresa->empleados ?? '15 - 50 empleados'))"
        clase-campo="edit-field"
        :marca-requerido="true"
    />

    <!-- ESTADO -->

    <x-campo-form
        label="Estado"
        type="text"
        name="estado"
        :value="old('estado', session('empresa_general.estado', $empresa->estado ?? 'Yucatán'))"
        clase-campo="edit-field"
        :marca-requerido="true"
    />

    <x-slot:tarjetas>
        <x-perfil.tarjeta
            icono="✉"
            titulo="Correo electrónico"
            :valor="session('empresa_general.correo', $empresa->correo ?? 'contacto@empresa.com')"
        />

        <x-perfil.tarjeta
            icono="🏢"
            titulo="Nombre de la empresa"
            :valor="session('empresa_general.nombre', $empresa->nombre ?? 'Tecnologías del Sureste S.A. de C.V.')"
        />

        <x-perfil.tarjeta
            icono="📊"
            titulo="Giro empresarial"
            :valor="session('empresa_general.giro', $empresa->giro ?? 'Servicios')"
        />

        <x-perfil.tarjeta
            icono="👥"
            titulo="Número de empleados"
            :valor="session('empresa_general.empleados', $empresa->empleados ?? '15 - 50 empleados')"
        />

        <x-perfil.tarjeta
            icono="📍"
            titulo="Estado"
            :valor="session('empresa_general.estado', $empresa->estado ?? 'Yucatán')"
        />
    </x-slot:tarjetas>
</x-perfil.seccion>
