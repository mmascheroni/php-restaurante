<?php
session_start();
if (!empty($_SESSION['authenticated'])) {
    if ($_SESSION['tipo'] == 'admin') {
    header('Location: /admin/index.php');
    exit;
    }
    else{
    header('Location: /cliente/index.php');
    exit;
    }
}
$error = $_GET['error'] ?? null;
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

    <title>Todo menos hambre</title>

</head>
<body class="bg-dark">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="d-flex flex-column align-items-center w-100" style="max-width: 450px;">
            
            <div class="mb-4 text-center">
                <img src="/img/logo.png" alt="Logo" class="img-fluid" style="width: 140px; filter: drop-shadow(0px 4px 10px rgba(0,0,0,0.5));">
            </div>

            <div class="card p-4 shadow w-100">  
                <h4 class="text-center mb-4">Iniciar sesión</h4>
                <form class="m-0" method="POST" action="admin/auth.php">
                    <div class="mb-3">
                        <label for="usuario" class="form-label">Usuario</label>
                        <input type="text" class="form-control" name="usuario" id="usuario" placeholder="Ingresa tu usuario">
                    </div>
                    <div class="mb-3">
                        <label for="contrasenia" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" name="contrasenia" id="contrasenia" placeholder="Ingresa tu contraseña">
                    </div>
                    <button type="submit" class="btn btn-dark w-100">
                        Ingresar
                    </button>
                    <div class="container p-0">
                        <label class="form-label pt-3 mb-0">No tienes usuario?</label>
                        <a href="registro.php">Registrarse</a>
                    </div>
                    
                    <?php if (isset($error) && $error === '1'){ ?>
                        <div id="errorLogin" class="alert alert-danger d-flex align-items-center fade show mt-3" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <p class="mb-0">Usuario o contraseña incorrectos</p>
                        </div>
                        <script>
                            setTimeout(() => {
                                bootstrap.Alert.getOrCreateInstance('#errorLogin').close();
                            }, 4000);
                        </script>
                    <?php } ?>
                </form>
            </div>

        </div>
    </div>
</body>
</html>