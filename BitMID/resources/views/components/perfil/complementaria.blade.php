@props(['empresa' => null])

<x-perfil.seccion titulo="Información complementaria" form-id="form-complementaria" :accion="route('perfil.actualizar.complementaria')">
    <x-campo-form
        label="Teléfono de contacto"
        type="tel"
        name="telefono"
        :value="old('telefono', session('empresa_complementaria.telefono', $empresa->telefono ?? '999 123 4567'))"
        clase-campo="edit-field"
    />

    <x-campo-form
        label="Sitio web"
        type="text"
        name="sitio_web"
        :value="old('sitio_web', session('empresa_complementaria.sitio_web', $empresa->sitio_web ?? 'www.empresa.com'))"
        :required="false"
        clase-campo="edit-field"
    />

    <x-campo-form
        label="Descripción de la empresa"
        type="textarea"
        name="descripcion"
        :value="old('descripcion', session('empresa_complementaria.descripcion', $empresa->descripcion ?? 'Empresa dedicada a ofrecer soluciones tecnológicas.'))"
        :required="false"
        clase-campo="edit-field"
        estilo-campo="grid-column: 1 / -1;"
    />

    <x-slot:tarjetas>
        <x-perfil.tarjeta
            icono="📞"
            titulo="Teléfono de contacto"
            :valor="session('empresa_complementaria.telefono', $empresa->telefono ?? '999 123 4567')"
        />

        <x-perfil.tarjeta
            icono="🌐"
            titulo="Sitio web"
            :valor="session('empresa_complementaria.sitio_web', $empresa->sitio_web ?? 'www.empresa.com')"
        />

        <x-perfil.tarjeta
            icono="📅"
            titulo="Fecha de registro"
            :valor="isset($empresa->created_at) ? $empresa->created_at->format('d/m/Y') : '20/11/2026'"
        />

        <x-perfil.tarjeta
            icono="📝"
            titulo="Descripción de la empresa"
            :valor="session('empresa_complementaria.descripcion', $empresa->descripcion ?? 'Empresa dedicada a ofrecer soluciones tecnológicas.')"
        />
    </x-slot:tarjetas>
</x-perfil.seccion>
