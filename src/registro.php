<?php 
require_once("procesar-registro.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"> <!-- bootstrap css -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"> <!-- bootstrap iconos -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> <!-- bootstrap js -->
    <link rel="icon" href="/img/favicon.png" type="image/png"> <!-- favicon -->
    <title>Todo menos hambre - Registro</title>

</head>
<body class="bg-dark">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card p-4 shadow" style="min-width: 320px; max-width: 400px; width: 100%;">  
            <h4 class="text-center mb-4">Registro</h4>
            <?php if (!empty($errores)): ?>
                <div class="alert alert-danger">

                    <ul class="mb-0">

                        <?php foreach ($errores as $error): ?>

                            <li><?= htmlspecialchars($error) ?></li>

                        <?php endforeach; ?>

                    </ul>

                </div>
            <?php endif; ?>
            <form class="m-0" method="POST" action="">
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="Ingresa tu correo electrónico" required>
                </div>
                <div class="mb-3">
                    <label for="usuario" class="form-label">Usuario</label>
                    <input type="text" class="form-control" name="usuario" id="usuario" placeholder="Ingresa tu usuario" required>
                </div>
                <div class="d-flex gap-3 pb-2">
                    <div>
                        <label for="usuario" class="form-label">Nombre</label>
                        <input type="text" class="form-control px-3" name="nombre" id="nombre" placeholder="Ingresa tu nombre" required>
                    </div>
                    <div>
                        <label for="usuario" class="form-label">Apellido</label>
                        <input type="text" class="form-control" name="apellido" id="apellido" placeholder="Ingresa tu apellido  " required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" name="telefono" id="telefono" placeholder="Ingresa tu teléfono" required>
                </div>
                <div class="mb-3">
                    <label for="genero" class="form-label">Género</label>
                    <select class="form-select" name="genero" id="genero" required>
                        <option value="" disabled selected>Selecciona tu género</option>
                        <option value="Masculino">Masculino</option>
                        <option value="Femenino">Femenino</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="confirmar_password" class="form-label">
                        Contraseña
                    </label>

                    <div class="input-group">
                        <input
                            type="password"
                            class="form-control"
                            name="contrasenia"
                            id="contrasenia"
                            placeholder="Ingresa tu contraseña"
                            required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="confirmar_password" class="form-label">
                        Confirmar contraseña
                    </label>

                    <div class="input-group">
                        <input
                            type="password"
                            class="form-control"
                            name="confirmar_contrasenia"
                            id="confirmar_contrasenia"
                            placeholder="Repite tu contraseña"
                            required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-dark w-100">
                    Registrarse
                </button>
            </form>
        </div>
    </div>
</body>
</html>