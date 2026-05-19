<?php

require_once("admin/bd.php");

$errores = [];
$exito = false;

// SOLO ACEPTO PETICIONES POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // RECIBO LOS DATOS
    $usuario = trim($_POST["usuario"] ?? "");
    $nombre = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellido"] ?? "");
    $correo = trim($_POST["email"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $genero = trim($_POST["genero"] ?? "");

    $pass = trim($_POST["contrasenia"] ?? "");
    $confirmarPass = trim($_POST["confirmar_contrasenia"] ?? "");

    // VALIDACIONES

    // Usuario
    if (empty($usuario)) {
        $errores[] = "El usuario es obligatorio.";
    } elseif (strlen($usuario) < 3) {
        $errores[] = "El usuario debe tener al menos 3 caracteres.";
    }

    // Nombre
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio.";
    }

    // Apellido
    if (empty($apellido)) {
        $errores[] = "El apellido es obligatorio.";
    }

    // Teléfono
    if (empty($telefono)) {
        $errores[] = "El teléfono es obligatorio.";
    }

    // Género
    if (empty($genero)) {
        $errores[] = "El género es obligatorio.";
    }

    // Email
    if (empty($correo)) {

        $errores[] = "El correo electrónico es obligatorio.";

    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        $errores[] = "El correo electrónico no es válido.";
    }

    // Contraseña
    if (empty($pass)) {

        $errores[] = "La contraseña es obligatoria.";

    } else {

        if (strlen($pass) < 8) {
            $errores[] = "La contraseña debe tener al menos 8 caracteres.";
        }
    }

    // Confirmar contraseña
    if ($pass !== $confirmarPass) {
        $errores[] = "Las contraseñas no coinciden.";
    }

    // VERIFICAR EXISTENCIA
    if (empty($errores)) {

        $consultaExistencia = $conexion->prepare("
            SELECT email, usuario 
            FROM usuarios 
            WHERE email = :email 
               OR usuario = :usuario
        ");

        $consultaExistencia->execute([
            ":email" => $correo,
            ":usuario" => $usuario
        ]);

        $filasEncontradas = $consultaExistencia->fetchAll(PDO::FETCH_ASSOC);

        foreach ($filasEncontradas as $fila) {

            if ($fila["email"] === $correo) {
                $errores[] = "Ya existe una cuenta con ese correo.";
            }

            if ($fila["usuario"] === $usuario) {
                $errores[] = "Ese nombre de usuario ya está en uso.";
            }
        }
    }

    // INSERTAR USUARIO
    if (empty($errores)) {

        try {
            $consulta = $conexion->prepare("
                INSERT INTO usuarios(
                    usuario,
                    nombre,
                    apellido,
                    telefono,
                    genero,
                    contrasenia,
                    email,
                    tipo
                ) 
                VALUES (
                    :usuario,
                    :nombre,
                    :apellido,
                    :telefono,
                    :genero,
                    :contrasenia,
                    :email,
                    'cliente'
                )
            ");

            $consulta->execute([
                ":usuario" => $usuario,
                ":nombre" => $nombre,
                ":apellido" => $apellido,
                ":telefono" => $telefono,
                ":genero" => $genero,
                ":contrasenia" => $pass,
                ":email" => $correo
            ]);

            $exito = true;

            // Login automático
            require_once("./admin/auth.php");

            exit();

        } catch (PDOException $e) {

            // En producción conviene loguear el error
            $errores[] = "Ocurrió un error al registrar el usuario.";
        }
    }
}
?>