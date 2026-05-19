<?php
// NADA antes de <?php (ni espacios)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../admin/bd.php';

// Validar ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Inicializar carrito
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Traer producto desde BD (seguridad)
$stmt = $conexion->prepare("SELECT id, nombre, precio FROM menues WHERE id = ?");
$stmt->execute([$id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    header('Location: index.php');
    exit;
}

// Agregar / incrementar
if (isset($_SESSION['carrito'][$id])) {
    $_SESSION['carrito'][$id]['cantidad']++;
} else {
    $_SESSION['carrito'][$id] = [
        'nombre'   => $producto['nombre'],
        'precio'   => (float)$producto['precio'],
        'cantidad' => 1
    ];
}

// PRG: volver al index
header('Location: index.php');
exit;
