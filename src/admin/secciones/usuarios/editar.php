<?php 
include_once '../../bd.php';

$errores = [];
$usuario = null;

// 1. CARGAR LOS DATOS DEL USUARIO SELECCIONADO
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sentencia = $conexion->prepare("SELECT * FROM usuarios WHERE id = :id");
    $sentencia->bindParam(":id", $id);
    $sentencia->execute();
    $usuario = $sentencia->fetch(PDO::FETCH_ASSOC);
}

// 2. PROCESAR LA ACTUALIZACIÓN (Al darle al botón Guardar)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $usuario) {
    $id = $_GET['id']; 
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $genero = $_POST['genero'] ?? '';
    $password_input = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // Validamos que las contraseñas coincidan solo si el admin escribió algo para cambiarla
    if (!empty($password_input) && $password_input !== $password_confirm) {
        $errores[] = "Las contraseñas nuevas no coinciden.";
    }

    if (empty($errores)) {
            
            // Consulta SQL adaptada EXACTAMENTE a las columnas de tu BD
            $sql = "UPDATE usuarios 
                    SET nombre = :nombre, apellido = :apellido, password = :password, genero = :genero, telefono = :telefono 
                    WHERE id = :id";
            
            $stmt = $conexion->prepare($sql);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':apellido', $apellido);
            $stmt->bindParam(':password', $password_final); // Apunta a la columna 'password'
            $stmt->bindParam(':genero', $genero);
            $stmt->bindParam(':telefono', $telefono);
            $stmt->bindParam(':id', $id);
            
            if ($stmt->execute()) {
                header("Location: index.php?mensaje=usuario_modificado");
                exit;
            }
    }
}

include_once '../../templates/header.php';
?>

<div class="container py-5">
    
    <div class="mb-3">
        <a href="index.php" class="btn btn-secondary">
            ← Volver a usuarios
        </a>
    </div>
    
    <h1 class="mb-4 text-center">Editar Usuario</h1>
    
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
        <div class="card shadow">
            <div class="card-body">
                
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
                                <option value="Masculino" <?= (($usuario['genero'] ?? '') === 'Masculino') ? 'selected' : '' ?>>Masculino</option>
                                <option value="Femenino" <?= (($usuario['genero'] ?? '') === 'Femenino') ? 'selected' : '' ?>>Femenino</option>
                                <option value="Otro" <?= (($usuario['genero'] ?? '') === 'Otro') ? 'selected' : '' ?>>Otro</option>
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
                        <small class="text-muted">El correo electrónico está enlazado a la cuenta y no se puede cambiar.</small>
                    </div>
                    
                   
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input
                            type="password"
                            class="form-control bg-light"
                            value="<?= htmlspecialchars($usuario['password'] ?? '') ?>">
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-dark">Guardar Cambios</button>
                    </div>
                        
                </form>
                
            </div>
        </div>
        
    <?php else: ?>
        <div class="alert alert-warning text-center shadow-sm">
            <p class="mb-0 fw-bold">Usuario no encontrado o ID no válido.</p>
        </div>
    <?php endif; ?>
            
</div>
        
<?php include_once '../../templates/footer.php'; ?>