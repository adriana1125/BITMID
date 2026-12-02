<x-layouts.sitio titulo="Mi perfil | BitMID">
    <x-slot:head>
        <x-perfil.estilos />
    </x-slot:head>

    <main class="container">
        <x-perfil.alertas />
        <x-perfil.bienvenida />
        <x-perfil.empresa :empresa="$empresa ?? null" />
        <x-perfil.general :empresa="$empresa ?? null" />
        <x-perfil.complementaria :empresa="$empresa ?? null" />
    </main>

    <x-footer :simple="true" />
    <x-perfil.scripts />
</x-layouts.sitio>
