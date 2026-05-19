<?php 
include_once '../../templates/header.php'; 
include_once '../../bd.php'; 

$sentencia = $conexion->prepare("SELECT id, nombre, email FROM usuarios");
$sentencia->execute();
$lista_usuarios = $sentencia->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-5">
    <div class="text-center">
        <h1 class="mb-4">Usuarios</h1>

        <form action="eliminar.php" method="POST">

        <div class="d-flex justify-content-end mb-3 gap-2">
            <a href="crear.php" class="btn btn-success">+ Agregar usuario</a>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <table class="table table-hover align-middle mb-0" id="tablaUsuarios">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th class="no-sort">
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" id="checkTodo" class="form-check-input" onclick="seleccionarTodo(this.checked)"> 
                                    
                                    <button type="submit" id="btnEliminar" class="btn btn-outline-danger btn-sm" disabled onclick="return confirm('¿Eliminar seleccionados?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lista_usuarios as $usuario): ?>
                            <tr>
                                <td><?= $usuario['id'] ?></td>
                                <td><?= $usuario['nombre'] ?></td>
                                <td><?= $usuario['email'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="editar.php?id=<?= $usuario['id'] ?>" class="btn btn-light btn-sm border"><i class="bi bi-pencil"></i></a>
                                        <a href="eliminar.php?id=<?= $usuario['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Eliminar?')"><i class="bi bi-trash"></i></a>
                                        <input type="checkbox" name="ids[]" value="<?= $usuario['id'] ?>" class="form-check-input check-item" onclick="verificarSeleccion()">
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include_once '../../templates/footer.php'; ?>