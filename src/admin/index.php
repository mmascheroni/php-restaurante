<?php 
include_once 'templates/header.php';
include_once 'bd.php';
?>

<div class="container py-5">

    <!-- Bienvenida -->
    <div class="text-center mb-5">
        <h1 class="mb-3">Bienvenido al Administrador</h1>
        <p class="text-muted">Gestioná menús, usuarios y más desde este panel.</p>
    </div>

    <!-- Carrusel -->
    <div id="carouselExample" class="carousel slide shadow rounded overflow-hidden" data-bs-ride="carousel">
        <div class="carousel-inner">

            <?php
            $sql = "SELECT imagen FROM menues WHERE imagen IS NOT NULL AND categoria != 'Bebida' ORDER BY id DESC LIMIT 5";
            $stmt = $conexion->query($sql);

            $active = true;

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $imagen = $row['imagen'];
                $ruta = "../../img/" . $imagen;
            ?>
                <div class="carousel-item <?= $active ? 'active' : '' ?>">
                    <img src="<?= $ruta ?>" 
                         class="d-block w-100"
                         style="height: 450px; object-fit: cover;">
                </div>
            <?php
                $active = false;
            }
            ?>

        </div>

        <!-- Controles -->
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

</div>

<?php include_once 'templates/footer.php'; ?>
