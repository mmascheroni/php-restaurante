<?php
//SI NO HAY UNA SESION
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
//SI NO ESTAS AUTENTIFICADO, REDIRIGE AL LOGIN
if (empty($_SESSION['authenticated'])) {
    header('Location: /index.php');
}
else{
    //SI QUERES INGRESAR A PAGINAS DE CLIENTE SIENDO ADMIN, REDIRIGE AL INDEX ADMIN
    if ($_SESSION["tipo"] !== "admin") 
        header('Location: /cliente/index.php');
}