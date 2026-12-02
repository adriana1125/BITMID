<x-layouts.base titulo="Dashboard Consultor" page-css="css/dashboard.css" font-awesome="6.5.1">
    <div class="dashboard">
        <x-dashboard.sidebar />
        <main class="contenido">
            {{ $slot }}
        </main>
    </div>
</x-layouts.base>
