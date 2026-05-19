<?php 
include_once '../../templates/header.php';
include_once '../../bd.php'; 

// 1. Añadimos 'descripcion' a la consulta
$sentencia = $conexion->prepare("SELECT id, nombre, categoria, precio, imagen, descripcion FROM menues");
$sentencia->execute();
$lista_menues = $sentencia->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-5">
    <h1 class="mb-4 text-center">Menú</h1>

    <form action="eliminar.php" method="POST">
        
        <div class="d-flex justify-content-end mb-3 gap-2">
            <a href="crear.php" class="btn btn-success">+ Agregar menú</a>
        </div>

        <div class="card shadow">
            <div class="card-body">
                <table class="table table-striped align-middle" id="tablaMenu">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Plato</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th class="no-sort">Imagen</th>
                            <th class="no-sort">
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" id="checkTodo" class="form-check-input" onclick="seleccionarTodo(this.checked)"> 
                                    <button type="submit" id="btnEliminar" class="btn btn-danger btn-sm" disabled onclick="return confirm('¿Eliminar seleccionados?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lista_menues as $menu): ?>
                            <tr>
                                <td><?= $menu['id'] ?></td>
                                <td><?= $menu['nombre'] ?></td>
                                <td><?= $menu['categoria'] ?></td>
                                <td>$<?= $menu['precio'] ?></td>
                                <td>
                                    <?php if ($menu['imagen']): ?>
                                        <!-- Miniatura que activa el Modal -->
                                        <img src="../../../img/<?= $menu['imagen'] ?>" 
                                             class="img-thumbnail" 
                                             style="max-width: 50px; cursor: pointer;" 
                                             data-bs-toggle="modal" 
                                             data-bs-target="#modalImagen<?= $menu['id'] ?>"
                                             title="Click para ver más">

                                        <!-- MODAL (POP UP) PARA CADA IMAGEN -->
                                        <div class="modal fade" id="modalImagen<?= $menu['id'] ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title"><?= $menu['nombre'] ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body text-center">
                                                        <img src="../../../img/<?= $menu['imagen'] ?>" class="img-fluid rounded mb-3" alt="<?= $menu['nombre'] ?>">
                                                        <div class="p-3 bg-light border-top">
                                                            <h6><strong>Descripción:</strong></h6>
                                                            <p class="mb-0 text-muted">
                                                                <?= $menu['descripcion'] ? $menu['descripcion'] : "Sin descripción disponible." ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- FIN MODAL -->

                                    <?php else: ?>
                                        <span class="text-muted">Sin imagen</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="editar.php?id=<?= $menu['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                        <a href="eliminar.php?id=<?= $menu['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este plato?')"><i class="bi bi-trash"></i></a>
                                        <input type="checkbox" name="ids[]" value="<?= $menu['id'] ?>" class="form-check-input check-item" onclick="verificarSeleccion()">
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</div>

<?php include_once '../../templates/footer.php'; ?>