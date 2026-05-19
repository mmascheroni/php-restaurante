<?php
//SI NO HAY SESION, CREA UNA
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//SI NO ESTAS AUTENTIFICADO, REDIRIGE AL LOGIN
if (empty($_SESSION['authenticated'])) {
    header('Location: /index.php');
}
else{
    //SI QUERES INGRESAR A PAGINAS DE ADMIN SIENDO CLIENTE, REDIRIGE AL INDEX CLIENTE
    if ($_SESSION["tipo"] !== "cliente") {
        header('Location: /admin/index.php');
        exit;
    }
}

if (!isset($_SESSION['idUsuario'])) {
    $_SESSION['idUsuario'] = 0;
}