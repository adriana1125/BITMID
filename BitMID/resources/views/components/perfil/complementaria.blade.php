@props(['empresa' => null])

<x-perfil.seccion
    titulo="Información complementaria"
    form-id="form-complementaria"
    :accion="route('perfil.actualizar.complementaria')"
>
    <!-- TELÉFONO -->

    <x-campo-form
        label="Teléfono de contacto"
        type="tel"
        name="telefono"
        :value="old('telefono', $empresa->telefono ?? '')"
        clase-campo="edit-field"
    />

    <!-- SITIO WEB -->

    <x-campo-form
        label="Sitio web"
        type="text"
        name="sitio_web"
        :value="old('sitio_web', $empresa->sitio_web ?? '')"
        :required="false"
        clase-campo="edit-field"
    />

    <!-- DESCRIPCIÓN -->

    <x-campo-form
        label="Descripción de la empresa"
        type="textarea"
        name="descripcion"
        :value="old('descripcion', $empresa->descripcion ?? '')"
        :required="false"
        clase-campo="edit-field"
        estilo-campo="grid-column: 1 / -1;"
    />

    <x-slot:tarjetas>
        <x-perfil.tarjeta
            icono="📞"
            titulo="Teléfono de contacto"
            :valor="$empresa->telefono ?? 'No disponible'"
        />

        <x-perfil.tarjeta
            icono="🌐"
            titulo="Sitio web"
            :valor="$empresa->sitio_web ?? 'No disponible'"
        />

        <x-perfil.tarjeta
            icono="📅"
            titulo="Fecha de registro"
            :valor="$empresa && $empresa->created_at
                ? \Carbon\Carbon::parse($empresa->created_at)->format('d/m/Y')
                : 'No disponible'"
        />

        <x-perfil.tarjeta
            icono="📝"
            titulo="Descripción de la empresa"
            :valor="$empresa->descripcion ?? 'No disponible'"
        />
    </x-slot:tarjetas>
</x-perfil.seccion>