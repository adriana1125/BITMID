<x-layouts.auth titulo="Datos de la Empresa">
    <x-slot:head>
        <style>
            .login-card {
                width: 500px;
            }

            .subtitulo {
                text-align: center;
                color: #666;
                margin-bottom: 25px;
            }

            .campo {
                margin-bottom: 20px;
            }

            .campo label {
                display: block;
                margin-bottom: 8px;
                color: #172033;
                font-weight: bold;
            }

            .campo select,
            .campo input {
                width: 100%;
                padding: 14px;
                border: 1px solid #ddd;
                border-radius: 8px;
                font-size: 15px;
            }

            .campo input:focus,
            .campo select:focus {
                outline: none;
                border-color: #FF991C;
            }

            .oculto {
                display: none;
            }
            .campos-fila {
                display: flex;
                gap: 15px;
                align-items: flex-start;
            }

            .campos-fila .campo {
                flex: 1;
                min-width: 0;
            }

            .campos-fila .campo select {
                width: 100%;
            }

            @media (max-width: 600px) {
                .campos-fila {
                    flex-direction: column;
                    gap: 0;
                }

                .campos-fila .campo {
                    width: 100%;
                }
            }
        </style>
    </x-slot:head>

    <x-auth-card :contenedor="false">

        <h2>Datos de la Empresa</h2>

        <p class="subtitulo">
            Cuéntanos un poco más sobre tu empresa.
        </p>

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

            <button type="submit" id="btn-finalizar" style="display:none;">
                Finalizar Registro
            </button>

        </form>

    </x-auth-card>

    <script>

        document.getElementById('giro').addEventListener('change', function () {
            if (this.value !== '') {
                document.getElementById('campo-empleados').style.display = 'block';
            }
        });

        document.getElementById('empleados').addEventListener('change', function () {
            if (this.value !== '') {
                document.getElementById('campo-nombre').style.display = 'block';
            }
        });

        document.getElementById('empresa').addEventListener('input', function () {
            if (this.value.trim() !== '') {
                document.getElementById('campo-estado').style.display = 'block';
            }
        });

        document.getElementById('estado').addEventListener('change', function () {
            if (this.value !== '') {
                document.getElementById('campo-administracion').style.display = 'block';
            }
        });

        document.getElementById('administracion').addEventListener('change', function () {
            if (this.value !== '') {
                document.getElementById('btn-finalizar').style.display = 'block';
            }
        });

    </script>
</x-layouts.auth>
