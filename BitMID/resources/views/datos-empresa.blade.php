<x-layouts.auth titulo="Datos de la Empresa">
    <x-slot:head>
        <x-registro.estilos />
    </x-slot:head>

    <x-auth-card :contenedor="false">

        <x-auth.titulo>
            Datos de la Empresa
        </x-auth.titulo>

        <x-auth.descripcion class="subtitulo">
            Cuéntanos un poco más sobre tu empresa.
        </x-auth.descripcion>

        <form action="{{ route('sesion.demo') }}" method="POST">
            @csrf
            <input type="hidden" name="flow" value="registro">

            <div class="campos-fila">

                <x-campo-form label="Giro de la empresa" type="select" name="giro" id="giro">
                    <option value="">Seleccione una opción</option>
                    <option value="comercio">Comercio</option>
                    <option value="servicios">Servicios</option>
                    <option value="industrial">Manufactura</option>
                </x-campo-form>

                <x-campo-form label="Número de empleados" type="select" name="empleados" id="empleados" clase-campo="campo oculto" id-campo="campo-empleados">
                    <option value="">Seleccione una opción</option>
                    <option value="1-10">1 a 10</option>
                    <option value="11-50">11 a 50</option>
                    <option value="51-250">51 a 250</option>
                    <option value="251+">Más de 250</option>
                </x-campo-form>

            </div>

            <x-campo-form
                label="Nombre de la empresa"
                type="text"
                name="empresa"
                id="empresa"
                placeholder="Ejemplo: Panadería La Esperanza"
                clase-campo="campo oculto"
                id-campo="campo-nombre"
                maxlength="200"
            />

            <x-campo-form label="Estado" type="select" name="estado" id="estado" clase-campo="campo oculto" id-campo="campo-estado">
                <option value="">Seleccione un estado</option>
                <option>Aguascalientes</option>
                <option>Baja California</option>
                <option>Baja California Sur</option>
                <option>Campeche</option>
                <option>Chiapas</option>
                <option>Chihuahua</option>
                <option>Ciudad de México</option>
                <option>Coahuila</option>
                <option>Colima</option>
                <option>Durango</option>
                <option>Estado de México</option>
                <option>Guanajuato</option>
                <option>Guerrero</option>
                <option>Hidalgo</option>
                <option>Jalisco</option>
                <option>Michoacán</option>
                <option>Morelos</option>
                <option>Nayarit</option>
                <option>Nuevo León</option>
                <option>Oaxaca</option>
                <option>Puebla</option>
                <option>Querétaro</option>
                <option>Quintana Roo</option>
                <option>San Luis Potosí</option>
                <option>Sinaloa</option>
                <option>Sonora</option>
                <option>Tabasco</option>
                <option>Tamaulipas</option>
                <option>Tlaxcala</option>
                <option>Veracruz</option>
                <option>Yucatán</option>
                <option>Zacatecas</option>
            </x-campo-form>

            <x-campo-form label="¿Cómo administras actualmente tu negocio?" type="select" name="administracion" id="administracion" clase-campo="campo oculto" id-campo="campo-administracion">
                <option value="">Seleccione una opción</option>
                <option value="excel">Excel</option>
                <option value="whatsapp">WhatsApp</option>
                <option value="papel">Cuadernos o papel</option>
                <option value="software">Software administrativo</option>
                <option value="sistema-propio">Sistema propio</option>
                <option value="otro">Otro</option>
            </x-campo-form>

            <x-auth.boton
                type="submit"
                id="btn-finalizar"
                style="display:none;"
            >
                Finalizar Registro
            </x-auth.boton>
        </form>

    </x-auth-card>
    
    <x-registro.scripts />
    
</x-layouts.auth>
