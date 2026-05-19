<?php
include_once 'templates/header.php';
include_once '../admin/bd.php';
?>

<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-cart"></i> Carrito</h2>

    <?php if (empty($_SESSION['carrito'])): ?>
        <div class="alert alert-info">
            El carrito está vacío
        </div>
    <?php else: ?>

        <div class="card shadow">
            <div class="card-body">

                <table class="table table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th style="width:180px;">Cantidad</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $total = 0;
                        foreach ($_SESSION['carrito'] as $id => $item):
                            $subtotal = $item['precio'] * $item['cantidad'];
                            $total += $subtotal;
                        ?>
                            <tr>
                                <td><?= $item['nombre'] ?></td>
                                <td>$<?= $item['precio'] ?></td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <form action="carrito_acciones.php" method="POST" class="m-0">
                                            <input type="hidden" name="accion" value="restar">
                                            <input type="hidden" name="id" value="<?= $id ?>">
                                            <button class="btn btn-outline-danger btn-sm">−</button>
                                        </form>

                                        <span><?= $item['cantidad'] ?></span>

                                        <form action="carrito_acciones.php" method="POST" class="m-0">
                                            <input type="hidden" name="accion" value="sumar">
                                            <input type="hidden" name="id" value="<?= $id ?>">
                                            <button class="btn btn-outline-success btn-sm">+</button>
                                        </form>
                                    </div>
                                </td>

                                <td>$<?= $subtotal ?></td>

                                <td>
                                    <button type="button" class="btn btn-danger btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEliminar<?= $id ?>">
                                        🗑
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="text-end mt-3">
                    <h4>Total: $<?= $total ?></h4>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="index.php" class="btn btn-secondary">
                        ← Seguir comprando
                    </a>

                    <div class="d-flex gap-2">
                        <button type="button" 
                                class="btn btn-outline-secondary btn-sm rounded-pill px-3"
                                data-bs-toggle="modal"
                                data-bs-target="#modalVaciar">
                            <i class="bi bi-trash3 me-1"></i> Vaciar carrito
                        </button>

                        <a href="procesar_compra.php" class="btn btn-dark rounded-pill px-4 fw-bold shadow-sm">
                            Finalizar compra <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <?php foreach ($_SESSION['carrito'] as $id => $item): ?>
            <div class="modal fade" id="modalEliminar<?= $id ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Eliminar producto</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            ¿Seguro que querés eliminar <strong><?= $item['nombre'] ?></strong> del carrito?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <a href="carrito_acciones.php?accion=eliminar&id=<?= $id ?>" class="btn btn-danger">
                                Eliminar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="modal fade" id="modalVaciar" tabindex="-1" aria-labelledby="modalVaciarLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content border-0 shadow">
                    <div class="modal-body p-4 text-center">
                        <div class="text-danger mb-3">
                            <i class="bi bi-exclamation-circle-fill display-5"></i>
                        </div>
                        <h5 class="modal-title fw-bold text-dark mb-2" id="modalVaciarLabel">¿Vaciar tu carrito?</h5>
                        <p class="text-muted small mb-4">Vas a perder todos los deliciosos platos que ya habías seleccionado para "Todo Menos Hambre".</p>
                        <div class="d-flex gap-2 justify-content-center">
                            <button type="button" class="btn btn-light w-50 rounded-pill fw-semibold" data-bs-dismiss="modal">
                                Cancelar
                            </button>
                            <a href="carrito_acciones.php?accion=vaciar" class="btn btn-danger w-50 rounded-pill fw-semibold">
                                Sí, vaciar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php endif; ?>
</div>

<?php include_once 'templates/footer.php'; ?>