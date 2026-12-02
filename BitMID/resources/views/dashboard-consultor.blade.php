<x-dashboard.layout>
    <x-dashboard.topbar titulo="Resumen" periodo="Noviembre 2026" />

    <div class="estadisticas">

        <x-dashboard.estadistica titulo="Clientes activos" valor="12" descripcion="+3 este mes" />

        <x-dashboard.estadistica titulo="Proyectos en curso" valor="8" descripcion="2 prioritarios" />

        <x-dashboard.estadistica titulo="Tareas completadas" valor="91%" descripcion="Último trimestre" />

        <x-dashboard.estadistica titulo="Ingresos estimados" valor="$128K" descripcion="+18%" />

    </div>

    <div class="secciones">

        <x-dashboard.seccion clase="proyectos" titulo="Proyectos recientes">

            <x-dashboard.proyecto cliente="Grupo Maya" nombre="Sistema ERP" estado="Activo" />

            <x-dashboard.proyecto cliente="TecnoRetail" nombre="E-commerce" estado="En revisión" />

            <x-dashboard.proyecto cliente="Hotel Yucatán" nombre="Portal web" estado="Pendiente" />

        </x-dashboard.seccion>

        <x-dashboard.seccion clase="mensajes" titulo="Mensajes recientes">

            <p>Grupo Maya solicitó una reunión.</p>

            <p>TecnoRetail aprobó la propuesta.</p>

            <p>Hotel Yucatán envió documentación.</p>

        </x-dashboard.seccion>

    </div>
</x-dashboard.layout>
