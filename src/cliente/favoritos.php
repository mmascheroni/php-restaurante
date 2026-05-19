<?php 
// 1. FUNDAMENTAL: Iniciar sesión para saber quién es el usuario
session_start();
require_once("templates/header.php");
include_once '../admin/bd.php';

// Obtenemos el ID del usuario actual
$idUsuario = $_SESSION['idUsuario'] ?? 0;
?>
<main class="container py-5">
    <h2 class="text-center mb-5">Mis Favoritos</h2>

    <div class="row g-4">
        <?php
        // 2. Solo consultamos si hay un usuario logueado
        if ($idUsuario != 0):
            // 3. Ajustamos el JOIN a los nombres de tabla que armamos antes (usuarios_favoritos)
            $sql = "SELECT m.* FROM usuarios_favoritos f 
                    JOIN menues m ON f.idMenu = m.id 
                    WHERE f.idUsuario = :usuario_id";
            
            // 4. USAMOS PREPARE Y EXECUTE para pasar la variable de forma segura
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':usuario_id' => $idUsuario]);

            if ($stmt->rowCount() > 0):
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):

                    $id = $row['id'];
                    $nombre = $row['nombre'];
                    $categoria = $row['categoria'];
                    $descripcion = $row['descripcion'];
                    $precio = $row['precio'];
                    $imagen = $row['imagen'];

                    if (!empty($imagen)) {
                        $ruta_imagen = "/src/img/" . $imagen;
                    } else { //Imagen por defecto
                        $ruta_imagen = "/assets/img/no-image.png";
                    }
            ?>

                <div class="col-md-4" id="card-menu-<?= $id ?>">
                    <div class="card shadow h-100">

                        <img src="<?= $ruta_imagen ?>" 
                             class="card-img-top" 
                             style="height: 200px; object-fit: cover;"
                             onerror="this.src='/img/no-image.png'">

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($nombre) ?></h5>
                            <p class="card-text text-muted mb-1">
                                <?= htmlspecialchars($categoria) ?>
                            </p>
                            <p class="card-text small">
                                <?= htmlspecialchars($descripcion) ?>
                            </p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <span class="fw-bold">
                                    $<?= number_format($precio, 2) ?>
                                </span>
                                
                                <!-- 5. Usamos el botón con JS, que ya arranca relleno porque ESTÁ en favoritos -->
                                <button class="btn btn-sm btn-danger btn-favorito" 
                                        data-idmenu="<?= $id ?>" 
                                        data-idusuario="<?= $idUsuario ?>">
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            <?php
                endwhile;
            else:
            ?>
                <div class="col-12 text-center">
                    <p class="text-muted">Aún no agregaste ningún plato a tus favoritos.</p>
                </div>
            <?php 
            endif;
        else: // Si $idUsuario es 0 (no está logueado)
        ?>
            <div class="col-12 text-center">
                <p class="text-muted">Debes iniciar sesión para ver tus favoritos.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once("templates/footer.php"); ?>