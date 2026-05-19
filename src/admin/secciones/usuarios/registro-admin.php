<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once("../../bd.php");
$errores = [];

//SOLO ACEPTO PETICIONES POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
//RECIBO LOS DATOS
    $usuario = trim($_POST["usuario"] ?? "");
    $nombre = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellido"] ?? "");    
    $pass = ($_POST["password"] ?? "");
    $correo = trim($_POST["email"] ?? "");
    $tipo = ($_POST["tipo"] ?? "");

    //CONSULTA PARA CHEQUEAR SI EXISTE UNA FILA CON EMAIL O USUARIO
    $filas = $conexion->prepare("SELECT email, usuario FROM usuarios WHERE email = :email OR usuario = :usuario"
    );
    $filas->execute([":email" => $correo, ":usuario" => $usuario]);
    $filasEncontradas = $filas->fetchAll(PDO::FETCH_ASSOC);
    foreach ($filasEncontradas as $fila) {
        if ($fila["email"] === $correo) {
            $errores[] = "Ya existe un usuario con ese correo";
        }
        if ($fila["usuario"] === $usuario) {
            $errores[] = "Ya existe un usuario con ese nombre";
        }
    }
    if (empty($errores)){
        try{
            $consulta = $conexion->prepare("INSERT INTO usuarios(usuario, nombre, apellido, contrasenia, email, tipo) VALUES (:usuario, :nombre, :apellido, :pass, :email, :tipo);");
            $consulta->execute([
                ":usuario"=> $usuario,
                ":nombre"=> $nombre,
                ":apellido"=> $apellido,
                ":email"=> $correo,
                ":pass"=> $pass,
                ":tipo"=> $tipo
                ]);
            $_SESSION["exito"] = true;
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        }catch(PDOException $e){
            $errores[] = $e->getMessage();
        }
    }
    
    $_SESSION['errores'] = $errores;
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if (!empty($_SESSION['errores'])) {
    $errores = $_SESSION['errores'];
    unset($_SESSION['errores']);
}
if (!empty($_SESSION['exito'])) {
    $exito = $_SESSION['exito'];
    unset($_SESSION['exito']);
}
?>