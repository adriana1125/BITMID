<script>

        // Mostrar formulario de edición

        function mostrarFormulario(id) {

            document.getElementById(id).style.display = 'block';

        }


        // Ocultar formulario

        function ocultarFormulario(id) {

            document.getElementById(id).style.display = 'none';

        }


        // Validar campos antes de cancelar la edición general

        function validarCancelarFormulario(id) {

            const formulario = document.getElementById(id);

            const camposObligatorios = formulario.querySelectorAll('[required]');

            for (const campo of camposObligatorios) {

                if (!campo.value.trim()) {

                    alert('No puedes abandonar la edición con campos obligatorios vacíos. Por favor, completa la información.');

                    campo.focus();

                    return;

                }

            }

            formulario.style.display = 'none';

        }

    </script>
