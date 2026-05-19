<?php
include_once '../../bd.php';
include_once '../../sesion-admin.php';

$ids_a_borrar = [];

// Caso A: Viene de la eliminación múltiple (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ids'])) {
    $ids_a_borrar = $_POST['ids'];
} 
// Caso B: Viene del botón individual (GET)
elseif (isset($_GET['id'])) {
    $ids_a_borrar[] = $_GET['id']; // Lo metemos en un array para usar el mismo foreach
}

// Si hay algo para borrar, procedemos
if (!empty($ids_a_borrar)) {
    foreach ($ids_a_borrar as $id) {
        // 1. Buscamos la imagen para borrarla físicamente
        $sentencia = $conexion->prepare("SELECT imagen FROM menues WHERE id = :id");
        $sentencia->bindParam(':id', $id);
        $sentencia->execute();
        $registro = $sentencia->fetch(PDO::FETCH_ASSOC);

        if (!empty($registro['imagen'])) {
            $ruta = "/src/img/" . $registro['imagen'];
            if (file_exists($ruta)) {
                unlink($ruta);
            }
        }

        // 2. Borramos de la base de datos
        $stmt = $conexion->prepare("DELETE FROM menues WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }
    header("Location: index.php?mensaje=eliminado_exitoso");
    exit;
} else {
    header("Location: index.php");
    exit;
}