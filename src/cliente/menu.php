<?php 
require_once("templates/header.php");
include_once '../admin/bd.php';
?>

<main class="container py-5">
    <h2 class="text-center mb-5">Menú de Platos</h2>

    <div class="row g-4">
        <?php
        $sql = "SELECT * FROM menues";
        $stmt = $conexion->query($sql);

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
                } else {//Imagen de defecto
                    $ruta_imagen = "/assets/img/no-image.png";
                }
        ?>

            <div class="col-md-4">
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

                        <div class="mt-auto d-flex justify-content-between align-items-center gap-1">
                            <span class="fw-bold">
                                $<?= number_format($precio, 2) ?>
                            </span>

                            <a href="carrito.php?id=<?= $id ?>" class="btn btn-sm btn-dark">
                                <i class="bi bi-cart"></i>
                            </a>

                            <!-- Botón de Favoritos mejorado -->
                            <button class="btn btn-sm btn-outline-danger btn-favorito" 
                                data-idmenu="<?= $id ?>" 
                                data-idusuario="<?= isset($_SESSION['idUsuario']) ? $_SESSION['idUsuario'] : 0 ?>">
                            <i class="bi bi-heart"></i>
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
                <p class="text-muted">No hay platos disponibles</p>
            </div>

        <?php endif; ?>
    </div>
</main>

<?php require_once("templates/footer.php"); ?>