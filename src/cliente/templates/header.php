<?php
require_once __DIR__ . '/../sesion-cliente.php';
$baseUrl = 'http://localhost:8000/';
$cantidadCarrito = 0;
if (!empty($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $it) {
        $cantidadCarrito += (int)$it['cantidad'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cliente - Sitio Todo Menos Hambre</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Lilita+One&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"> <!-- bootstrap css -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"> <!-- bootstrap iconos -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> <!-- bootstrap js -->
    <link rel="icon" href="/img/favicon.png" type="image/png"> <!-- favicon -->
    <link rel="stylesheet" href="/css/styles.css">
    <script src="/js/functions.js"></script>
</head>

<body class="d-flex flex-column min-vh-100">
    <header class="bg-dark text-white py-3">
        <div class="container d-flex justify-content-between align-items-center">
            <a style="text-decoration: none; color: white;" href="../index.php">
                <h1 class="m-0 font-['Lilita_One'] flex flex-col sm:flex-row items-center gap-2 sm:gap-4 tracking-wider leading-none">
                    <img src="/img/headerLogo.png" alt="Logo" width="50" height="50">
                    <span class="display-6 drop-shadow-[0_2px_2px_rgba(0,0,0,0.8)]">
                        Todo Menos Hambre
                    </span>
                </h1>
            </a>

            <nav>
                <a href="carrito.php" class="btn btn-outline-light mx-3">
                    <i class="bi bi-cart"></i> Carrito (<?= $cantidadCarrito ?>)
                </a>
                <a href="historial.php" class="btn btn-outline-light mx-3">
                    <i class="bi bi-clock-history"></i> Historial
                </a>
                <a href="editar.php" class="btn btn-outline-light mx-3">
                    <i class="bi bi-person"></i> Editar perfil
                </a>
                <a class="btn btn-danger p-2" href="<?php echo $baseUrl; ?>logout.php">Cerrar sesión</a>
            </nav>
        </div>
    </header>