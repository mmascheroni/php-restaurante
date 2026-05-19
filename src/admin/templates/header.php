<?php
require_once __DIR__ . '/../sesion-admin.php';
$baseUrl = 'http://localhost:8000/';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador - Sitio Todo menos hambre</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="icon" href="/img/favicon.png" type="image/png"> <!-- favicon -->

    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            // Configuración de idioma español
            const lenguajeEspanol = {
                "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
            };

            // Inicializar tabla Usuarios (5 columnas)
            if ($('#tablaUsuarios').length) {
                $('#tablaUsuarios').DataTable({
                    "language": lenguajeEspanol,
                    "columnDefs": [{
                        "orderable": false,
                        "targets": [3]
                    }]
                });
            }

            // Configuración Tabla Menú
            if ($('#tablaMenu').length) {
                $('#tablaMenu').DataTable({
                    "language": lenguajeEspanol,
                    "columnDefs": [{
                        "orderable": false,
                        "targets": [4, 5]
                    }] // Imagen (4) y Acciones (5)
                });
            }
        });

        function seleccionarTodo(estado) {
            const checkboxes = document.querySelectorAll('.check-item');
            checkboxes.forEach((cb) => {
                cb.checked = estado;
            });
            verificarSeleccion(); // Actualizar el botón
        }

        function verificarSeleccion() {
            const checkboxes = document.querySelectorAll('.check-item');
            const btnEliminar = document.getElementById('btnEliminar');
            const checkTodo = document.getElementById('checkTodo');

            // Contamos cuántos están marcados
            const seleccionados = Array.from(checkboxes).filter(cb => cb.checked).length;

            // Si hay al menos uno, desbloqueamos el botón
            if (seleccionados > 0) {
                btnEliminar.disabled = false;
            } else {
                btnEliminar.disabled = true;
            }

            // Opcional: Si marcamos todos manualmente, que se marque el de arriba solo
            if (checkTodo) {
                checkTodo.checked = (seleccionados === checkboxes.length && checkboxes.length > 0);
            }
        }
    </script>
</head>

<body class="d-flex flex-column min-vh-100">
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="<?php echo $baseUrl; ?>">Administrador</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarAdmin">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>admin/secciones/menus/index.php">Menús</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>admin/secciones/usuarios/index.php">Usuarios</a></li>
                    </ul>
                    <div class="d-flex">
                        <a class="btn btn-outline-light" href="<?php echo $baseUrl; ?>logout.php">Cerrar sesión</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>