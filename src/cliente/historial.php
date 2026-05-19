<?php
require_once("templates/header.php");
require_once("../admin/bd.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit;
}

$idUsuario = $_SESSION['id'];

/*
    Obtener Pedidos
*/
$sql = "SELECT *
        FROM pedidos
        WHERE idUsuario = :idUsuario
        ORDER BY fecha DESC";

$stmt = $conexion->prepare($sql);

$stmt->execute([
    ':idUsuario' => $idUsuario
]);

$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="container py-5">

    <h2 class="mb-4">
        📦 Historial de compras
    </h2>

    <?php if (empty($pedidos)): ?>

        <div class="alert alert-info">
            Todavía no realizaste compras.
        </div>

    <?php else: ?>

        <?php foreach ($pedidos as $pedido): ?>

            <div class="card shadow mb-4">

                <div class="card-header d-flex justify-content-between">

                    <div>
                        <strong>Pedido #<?= $pedido['id'] ?></strong>
                    </div>

                    <div>
                        <?= $pedido['fecha'] ?>
                    </div>

                </div>

                <div class="card-body">

                    <?php
                    /*
                    Detalle Pedido
                    */
                    $sqlDetalle = "
                        SELECT pd.*, m.nombre
                        FROM pedido_detalle pd
                        INNER JOIN menues m
                        ON m.id = pd.idMenu
                        WHERE pd.idPedido = :idPedido
                    ";

                    $stmtDetalle = $conexion->prepare($sqlDetalle);

                    $stmtDetalle->execute([
                        ':idPedido' => $pedido['id']
                    ]);

                    $detalles = $stmtDetalle->fetchAll(PDO::FETCH_ASSOC);
                    ?>

                    <table class="table">

                        <thead class="table-dark">
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($detalles as $detalle): ?>

                                <tr>
                                    <td><?= $detalle['nombre'] ?></td>
                                    <td><?= $detalle['cantidad'] ?></td>
                                    <td>$<?= $detalle['precioUnitario'] ?></td>
                                    <td>$<?= $detalle['subtotal'] ?></td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                    <div class="text-end">
                        <h5>
                            Total: $<?= $pedido['total'] ?>
                        </h5>
                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</main>

<?php require_once("templates/footer.php"); ?>