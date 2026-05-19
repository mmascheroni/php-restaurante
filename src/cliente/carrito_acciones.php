<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$accion = $_REQUEST['accion'] ?? '';
$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

switch ($accion) {

    case 'sumar':
        if (isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id]['cantidad']++;
        }
        break;

    case 'restar':
        if (isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id]['cantidad']--;
            if ($_SESSION['carrito'][$id]['cantidad'] <= 0) {
                unset($_SESSION['carrito'][$id]);
            }
        }
        break;

    case 'eliminar':
        unset($_SESSION['carrito'][$id]);
        break;

    case 'vaciar':
        unset($_SESSION['carrito']);
        break;
}

header("Location: carrito.php");
exit;
