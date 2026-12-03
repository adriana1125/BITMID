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