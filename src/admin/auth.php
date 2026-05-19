<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/bd.php';

$usuario  = trim($_POST['usuario'] ?? '');
$password = $_POST['contrasenia'] ?? '';

if ($usuario === '' || $password === '') {
    header('Location: /index.php?error=1'); //credenciales vacias
    exit;
}
$stmt = $conexion->prepare("SELECT id, usuario, nombre, apellido, contrasenia, tipo FROM usuarios WHERE usuario = :usuario");
$stmt->execute([":usuario" =>$usuario]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

//if ($user && password_verify($password, $user['contrasenia'])) {
if ($user && $password == $user['contrasenia']) {
    session_regenerate_id(true);
    $_SESSION['authenticated'] = true;
    $_SESSION['id']   = $user['id'];
    $_SESSION['usuario'] = $user['usuario'];
    $_SESSION['nombre'] = $user['nombre'];
    $_SESSION['apellido'] = $user['apellido'];
    $_SESSION['tipo'] = $user['tipo'];
    $_SESSION['token']     = bin2hex(random_bytes(32));

    if ($_SESSION['tipo'] == "admin"){
        header('Location: /admin/index.php');
        exit;
    }
    else{
        header('Location: /cliente/index.php');
        exit;
    }
}
header('Location: /index.php?error=1'); //Credenciales incorrectas
exit;
?>