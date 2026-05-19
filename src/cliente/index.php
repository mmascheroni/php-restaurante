<?php
require_once("templates/header.php");
require_once("../admin/bd.php");
$id = $_SESSION["id"];
$sentencia = $conexion->prepare("SELECT m.*, (uf.idMenu IS NOT NULL) AS fav
                                FROM menues m LEFT JOIN usuario_favoritos uf 
                                ON uf.idMenu=m.id AND uf.idUsuario = :idUsuario
                                ORDER BY fav DESC");
$sentencia->execute([":idUsuario" => $id]);
$lista_menues = $sentencia->fetchAll(PDO::FETCH_ASSOC);
?>

<script>
    function toggleFavorito(boton) {
    const idMenu = boton.dataset.id;

    fetch('../cliente/fav_acciones.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, //aviso al servidor que es en formato form
        body: 'id_menu=' + encodeURIComponent(idMenu)
    })
    .then(res => res.text())
    .then(respuesta => {
        if (respuesta === 'error') {
            alert('No se pudo actualizar el favorito');
            return;
        }

        const icono = boton.querySelector('i');
        if (respuesta === '1') {
            boton.classList.add('activo');
            icono.classList.remove('bi-heart');
            icono.classList.add('bi-heart-fill');
            boton.setAttribute('title', 'Quitar de favoritos');
        } else {
            boton.classList.remove('activo');
            icono.classList.remove('bi-heart-fill');
            icono.classList.add('bi-heart');
            boton.setAttribute('title', 'Agregar a favoritos');
        }
        ordenarMenu();
    })
    .catch(() => alert('Error de conexión'));
}

function ordenarMenu() {
    const grid = document.getElementById('grid-menu');
    const items = Array.from(grid.children);
    const criterio = document.getElementById('orden').value;

    items.sort((a, b) => {
        // 1) Favoritos primero
        const aFav = a.querySelector('.btn-favorito.activo') ? 1 : 0;
        const bFav = b.querySelector('.btn-favorito.activo') ? 1 : 0;
        if (aFav !== bFav) return bFav - aFav;

        // 2) Criterio del select
        switch (criterio) {
            case 'nombre-asc':
                return a.dataset.nombre.localeCompare(b.dataset.nombre);
            case 'nombre-desc':
                return b.dataset.nombre.localeCompare(a.dataset.nombre);
            case 'precio-asc':
                return parseFloat(a.dataset.precio) - parseFloat(b.dataset.precio);
            case 'precio-desc':
                return parseFloat(b.dataset.precio) - parseFloat(a.dataset.precio);
            default:
                return 0;
        }
    });

    items.forEach(item => grid.appendChild(item));
}
</script>

<main class="container py-5">
<?php
    $idUsuario = $_SESSION['id'];
    $nombreUsuario = $_SESSION['usuario'];

    // 🔍 Auxilio por si el género no se subió a la sesión en el login
    if (!isset($_SESSION['genero'])) {
        // Traemos el campo 'genero' directo de tu tabla de usuarios
        $sqlGen = "SELECT genero FROM usuarios WHERE id = :id LIMIT 1";
        $stmtGen = $conexion->prepare($sqlGen);
        $stmtGen->execute([':id' => $idUsuario]);
        $userGen = $stmtGen->fetch(PDO::FETCH_ASSOC);
        
        // Guardamos en la sesión lo que venga de la BD (y si no encuentra nada, 'Otro')
        $_SESSION['genero'] = $userGen['genero'] ?? 'Otro';
    }

    // 🎭 Evaluamos el género exacto que tiene el usuario
    $generoActual = $_SESSION['genero'];

    if ($generoActual === 'Masculino') {
        $pronombre = 'Bienvenido';
    } elseif ($generoActual === 'Femenino') {
        $pronombre = 'Bienvenida';
    } else {
        // Para 'Otro' podés usar la opción inclusiva o el clásico 'Bienvenido/a'
        $pronombre = 'Bienvenide'; 
    }
    ?>

    <h2 class="text-center mb-5 text-zinc-800 font-sans text-2xl md:text-3xl font-semibold tracking-tight">
        ¡<?php echo $pronombre; ?>, <span class="text-amber-500"><?php echo htmlspecialchars($nombreUsuario); ?></span>! <i class="bi bi-emoji-smile-fill text-amber-500"></i>
    </h2>
    <div class="container pb-5">

    <!-- Filtro -->
        <div class="d-flex justify-content-end mb-3">
            <select id="orden" class="form-select w-auto" onchange="ordenarMenu(this)">
                <option value="default">Ordenar por...</option>
                <option value="nombre-asc">Nombre (A-Z)</option>
                <option value="nombre-desc">Nombre (Z-A)</option>
                <option value="precio-asc">Precio (menor a mayor)</option>
                <option value="precio-desc">Precio (mayor a menor)</option>
            </select>
        </div>

        <div id="grid-menu" class="row g-4">
            <?php foreach ($lista_menues as $menu): ?>

                <div class="col-12 col-sm-6 col-lg-4 menu-item" data-nombre="<?= htmlspecialchars(strtolower($menu['nombre'])) ?>" data-precio="<?= (float)$menu['precio'] ?>">
                    <div class="card shadow-sm">
                        <div class="img-wrapper">
                            <?php if ($menu['imagen']): ?>
                                <img src="../../../img/<?= $menu['imagen'] ?>" class="card-img-top">
                            <?php else: ?>
                                <img src="../../../img/no-image.png" class="card-img-top">
                            <?php endif; ?>
                            <button type="button"
                                class="btn-favorito <?= $menu['fav'] ? 'activo' : '' ?>"
                                data-id="<?= $menu['id'] ?>"
                                title="<?= $menu['fav'] ? 'Quitar de favoritos' : 'Agregar a favoritos' ?>"
                                aria-label="Agregar a favoritos"
                                onclick="toggleFavorito(this)">
                                <i class="bi <?= $menu['fav'] ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                            </button>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= $menu['nombre'] ?></h5>
                            <p class="card-text text-muted"><?= $menu['descripcion'] ?></p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <span class="precio">$<?= $menu['precio'] ?></span>
                                <a href="agregar_carrito.php?id=<?= $menu["id"] ?>" class="btn btn-dark"><i class="bi bi-cart4"></i> Agregar al carrito</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <!-- SCRIPT PARA EL BOTON FAV -->
    <!-- Lo siguiente es lo otro del index -->
</main>
<?php require_once("templates/footer.php"); ?>

</body>

</html>