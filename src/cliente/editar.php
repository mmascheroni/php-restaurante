<?php
require_once("templates/header.php");
require_once("../admin/bd.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit;
}

$idUsuario = $_SESSION['id'];
$errores = [];
$mensaje = "";

/* =========================
   PROCESAR FORMULARIO
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $genero = trim($_POST['genero'] ?? '');

    $passwordNueva = trim($_POST['contrasenia'] ?? '');
    $confirmarPassword = trim($_POST['confirmar_password'] ?? '');

    // Validaciones
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio.";
    }

    if (empty($apellido)) {
        $errores[] = "El apellido es obligatorio.";
    }

    if (empty($telefono)) {
        $errores[] = "El teléfono es obligatorio.";
    }

    if (empty($genero)) {
        $errores[] = "Debes seleccionar un género.";
    }

    // Validar contraseña
    if (!empty($passwordNueva)) {

        if (strlen($passwordNueva) < 8) {
            $errores[] = "La contraseña debe tener al menos 8 caracteres.";
        }

        if ($passwordNueva !== $confirmarPassword) {
            $errores[] = "Las contraseñas no coinciden.";
        }
    }

    // Si no hay errores -> actualizar
    if (empty($errores)) {

        // Si el usuario escribió nueva contraseña
        if (!empty($passwordNueva)) {

            $passwordHash = password_hash($passwordNueva, PASSWORD_DEFAULT);

            $sql = "UPDATE usuarios 
                    SET nombre = :nombre,
                        apellido = :apellido,
                        telefono = :telefono,
                        genero = :genero,
                        contrasenia = :contrasenia
                    WHERE id = :id";

            $stmt = $conexion->prepare($sql);

            $stmt->execute([
                ':nombre' => $nombre,
                ':apellido' => $apellido,
                ':telefono' => $telefono,
                ':genero' => $genero,
                ':contrasenia' => $passwordHash,
                ':id' => $idUsuario
            ]);

        } else {

            // Sin cambiar contraseña
            $sql = "UPDATE usuarios 
                    SET nombre = :nombre,
                        apellido = :apellido,
                        telefono = :telefono,
                        genero = :genero
                    WHERE id = :id";

            $stmt = $conexion->prepare($sql);

            $stmt->execute([
                ':nombre' => $nombre,
                ':apellido' => $apellido,
                ':telefono' => $telefono,
                ':genero' => $genero,
                ':id' => $idUsuario
            ]);
        }

        // Actualizamos sesión
        $_SESSION['usuario'] = $nombre;

        $mensaje = "Perfil actualizado correctamente.";
    }
}

/* =========================
   OBTENER DATOS ACTUALIZADOS
========================= */
$sentencia = $conexion->prepare("SELECT * FROM usuarios WHERE id = :id");
$sentencia->bindParam(':id', $idUsuario);
$sentencia->execute();

$usuario = $sentencia->fetch(PDO::FETCH_ASSOC);
?>

<div class="container py-5">

    <div class="mb-3">
        <a href="index.php" class="btn btn-secondary">
            ← Volver
        </a>
    </div>

    <h1 class="mb-4 text-center">Editar Perfil</h1>

    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-success shadow-sm">
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                <?php foreach ($errores as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($usuario): ?>

        <div class="card shadow border-0">
            <div class="card-body p-4">

                <form action="" method="POST">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre</label>

                            <input
                                type="text"
                                name="nombre"
                                class="form-control"
                                value="<?= htmlspecialchars($usuario['nombre'] ?? '') ?>"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Apellido</label>

                            <input
                                type="text"
                                name="apellido"
                                class="form-control"
                                value="<?= htmlspecialchars($usuario['apellido'] ?? '') ?>"
                                required>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono</label>

                            <input
                                type="text"
                                name="telefono"
                                class="form-control"
                                value="<?= htmlspecialchars($usuario['telefono'] ?? '') ?>"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Género</label>

                            <select name="genero" class="form-select" required>

                                <option value="">Selecciona un género</option>

                                <option value="Masculino"
                                    <?= (($usuario['genero'] ?? '') === 'Masculino') ? 'selected' : '' ?>>
                                    Masculino
                                </option>

                                <option value="Femenino"
                                    <?= (($usuario['genero'] ?? '') === 'Femenino') ? 'selected' : '' ?>>
                                    Femenino
                                </option>

                                <option value="Otro"
                                    <?= (($usuario['genero'] ?? '') === 'Otro') ? 'selected' : '' ?>>
                                    Otro
                                </option>

                            </select>
                        </div>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Email</label>

                        <input
                            type="email"
                            class="form-control bg-light"
                            value="<?= htmlspecialchars($usuario['email'] ?? '') ?>"
                            disabled>

                        <small class="text-muted">
                            El correo electrónico no se puede modificar.
                        </small>

                    </div>

                    <!-- NUEVA CONTRASEÑA -->
                    <div class="mb-3">

                        <label class="form-label">
                            Nueva contraseña
                        </label>

                        <div class="input-group">

                            <input
                                type="password"
                                name="contrasenia"
                                id="contrasenia"
                                class="form-control"
                                placeholder="Dejar vacío para no cambiarla">
                        </div>

                    </div>

                    <!-- CONFIRMAR CONTRASEÑA -->
                    <div class="mb-4">

                        <label class="form-label">
                            Confirmar contraseña
                        </label>

                        <div class="input-group">

                            <input
                                type="password"
                                name="confirmar_password"
                                id="confirmar_password"
                                class="form-control"
                                placeholder="Repite la nueva contraseña">
                        </div>

                        <small class="text-muted">
                            Ambas contraseñas deben coincidir.
                        </small>

                    </div>

                    <div class="d-flex justify-content-between">

                        <a href="index.php" class="btn btn-secondary">
                            Cancelar
                        </a>

                        <button type="submit" class="btn btn-dark">
                            Guardar Cambios
                        </button>

                    </div>

                </form>

            </div>
        </div>

    <?php else: ?>

        <div class="alert alert-warning text-center shadow-sm">
            <p class="mb-0 fw-bold">
                Usuario no encontrado o ID no válido.
            </p>
        </div>

    <?php endif; ?>

</div>

<?php include_once 'templates/footer.php'; ?>