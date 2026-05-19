<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require '../admin/bd.php';

if (!isset($_SESSION['id'])) {
    echo 'error en ';
    exit;
}

$idusuario = $_SESSION['id'];
$idmenu = filter_input(INPUT_POST, "id_menu", FILTER_VALIDATE_INT);

if (!$idmenu) {
    echo 'error en menu';
    exit;
}

// ¿ya existe?
$check = $conexion->prepare(
    "SELECT 1 FROM usuario_favoritos
     WHERE idUsuario = :u AND idMenu = :m"
);
$check->execute([':u' => $idusuario, ':m' => $idmenu]);

if ($check->fetchColumn()) {
    // existe -> lo quito
    $del = $conexion->prepare(
        "DELETE FROM usuario_favoritos
         WHERE idUsuario = :u AND idMenu = :m"
    );
    $del->execute([':u' => $idusuario, ':m' => $idmenu]);
    echo '0';
} else {
    // no existe -> lo agrego
    $ins = $conexion->prepare(
        "INSERT INTO usuario_favoritos (idUsuario, idMenu)
         VALUES (:u, :m)"
    );
    $ins->execute([':u' => $idusuario, ':m' => $idmenu]);
    echo '1';
}