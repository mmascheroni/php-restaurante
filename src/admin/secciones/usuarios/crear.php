<?php 
include_once '../../bd.php';

$errores = [];

// PROCESAR EL FORMULARIO CUANDO SE ENVÍA (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = trim($_POST['usuario'] ?? '');
    $nombre   = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $genero   = $_POST['genero'] ?? '';
    $password = $_POST['password'] ?? '';
    $tipo = $_POST['tipo'] ?? '';

    // 1. VALIDAR QUE EL EMAIL NO EXISTA YA EN LA BD
    $check_email = $conexion->prepare("SELECT id FROM usuarios WHERE email = :email");
    $check_email->bindParam(':email', $email);
    $check_email->execute();
    
    if ($check_email->fetch()) {
        $errores[] = "Ya existe un usuario registrado con el correo electrónico ingresado.";
    }

    // 2. SI NO HAY ERRORES, PROCEDEMOS A INSERTAR
    if (empty($errores)) {
        try {
        
            // Consulta SQL adaptada EXACTAMENTE a las columnas reales de tu BD
            $sql = "INSERT INTO usuarios (usuario, nombre, apellido, email, contrasenia, genero, telefono, tipo) 
                    VALUES (:usuario, :nombre, :apellido, :email, :contrasenia, :genero, :telefono, :tipo)";
            
            $stmt = $conexion->prepare($sql);
            $stmt->bindParam(':usuario', $usuario);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':apellido', $apellido);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':contrasenia', $password);
            $stmt->bindParam(':genero', $genero);
            $stmt->bindParam(':telefono', $telefono);
            $stmt->bindParam(':tipo', $tipo);
            
            if ($stmt->execute()) {
                // Redirecciona al index con un mensaje de éxito
                header("Location: index.php?mensaje=usuario_creado");
                exit;
            }
        } catch (PDOException $e) {
            $errores[] = "Error al guardar en la base de datos: " . $e->getMessage();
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

    <h1 class="mb-4 text-center">Crear Usuario</h1>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger shadow-sm alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                <?php foreach ($errores as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow">
        <div class="card-body">

            <form action="" method="POST">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Usuario</label>
                        <input type="text" name="usuario"
                        class="form-control"
                        placeholder="Ingrese el usuario"
                        value="<?= htmlspecialchars($usuario ?? '') ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password"
                        class="form-control"
                        placeholder="Ingrese la contraseña"
                        value="<?= htmlspecialchars($password ?? '') ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre"
                        class="form-control"
                        placeholder="Ingrese el nombre"
                        value="<?= htmlspecialchars($nombre ?? '') ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Apellido</label>
                        <input
                            type="text"
                            name="apellido"
                            class="form-control"
                            placeholder="Ingrese el apellido"
                            value="<?= htmlspecialchars($apellido ?? '') ?>"
                            required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                        name="email"
                        class="form-control"
                        placeholder="Ingrese el email"
                        value="<?= htmlspecialchars($email ?? '') ?>" required autocomplete="off">
                    </div>

                
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Teléfono</label>
                        <input
                            type="text"
                            name="telefono"
                            class="form-control"
                            placeholder="Ingrese el teléfono"
                            value="<?= htmlspecialchars($telefono ?? '') ?>"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Género</label>
                        <select name="genero" class="form-select" required>
                            <option value="">Seleccione un género</option>
                            <option value="Masculino" <?= (isset($genero) && $genero === 'Masculino') ? 'selected' : '' ?>>Masculino</option>
                            <option value="Femenino" <?= (isset($genero) && $genero === 'Femenino') ? 'selected' : '' ?>>Femenino</option>
                            <option value="Otro" <?= (isset($genero) && $genero === 'Otro') ? 'selected' : '' ?>>Otro</option>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tipo</label>
                        <select name="tipo" class="form-select" required>
                            <option value="">Seleccione un género</option>
                            <option value="cliente" <?= (isset($tipo) && $tipo === 'Cliente') ? 'selected' : '' ?>>Cliente</option>
                            <option value="admin" <?= (isset($tipo) && $tipo === 'Administrador') ? 'selected' : '' ?>>Administrador</option>
                        </select>
                    </div>                    
                </div>


                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-dark">Guardar Usuario</button>
                </div>

            </form>

        </div>
    </div>

</div>

<?php include_once '../../templates/footer.php'; ?>