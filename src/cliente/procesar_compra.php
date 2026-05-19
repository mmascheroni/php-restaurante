<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once '../admin/bd.php'; // Conexión a la base de datos

// 1. EL REQUERIMIENTO CORREGIDO (Salimos a la raíz para buscar vendor)
require_once "../vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['carrito'])) {
    header("Location: carrito.php");
    exit;
}

$idUsuario = $_SESSION['id']; // ID del cliente logueado
$nombreUsuario = $_SESSION['usuario']; // Nombre del cliente

// 🔍 SOLUCIÓN AL UNDEFINED KEY: Si no viene en la sesión, lo buscamos en la BD
$emailUsuario = null;

if (!empty($_SESSION['email'])) {
    $emailUsuario = $_SESSION['email'];
} else {
    // Auxilio de base de datos: Traemos el email dinámicamente usando el id del usuario logueado
    $sqlBuscaEmail = "SELECT email FROM usuarios WHERE id = :id LIMIT 1";
    $stmtBusca = $conexion->prepare($sqlBuscaEmail);
    $stmtBusca->execute([':id' => $idUsuario]);
    $usuarioBD = $stmtBusca->fetch(PDO::FETCH_ASSOC);

    if ($usuarioBD && !empty($usuarioBD['email'])) {
        $emailUsuario = $usuarioBD['email'];
        $_SESSION['email'] = $emailUsuario; // Lo dejamos guardado en la sesión para la próxima
    } else {
        // Respaldo final si no hay nada en la BD
        $emailUsuario = 'todomenoshambre-test@yopmail.com';
    }
}

// Calculamos el total de la compra
$total = 0;
foreach ($_SESSION['carrito'] as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

try {
    $conexion->beginTransaction(); // Arranca la transacción

    // INSERT PEDIDO
    $sqlPedido = "INSERT INTO pedidos (idUsuario, total) VALUES (:idUsuario, :total)";
    $stmtPedido = $conexion->prepare($sqlPedido);
    $stmtPedido->execute([
        ':idUsuario' => $idUsuario,
        ':total' => $total
    ]);

    $idPedido = $conexion->lastInsertId();

    // INSERT DETALLE
    $sqlDetalle = "INSERT INTO pedido_detalle (idPedido, idMenu, cantidad, precioUnitario, subtotal)
                   VALUES (:idPedido, :idMenu, :cantidad, :precioUnitario, :subtotal)";
    $stmtDetalle = $conexion->prepare($sqlDetalle);

    $detallesHtml = "";

    foreach ($_SESSION['carrito'] as $idMenu => $item) {
        $subtotal = $item['precio'] * $item['cantidad'];

        $stmtDetalle->execute([
            ':idPedido' => $idPedido,
            ':idMenu' => $idMenu,
            ':cantidad' => $item['cantidad'],
            ':precioUnitario' => $item['precio'],
            ':subtotal' => $subtotal
        ]);

        $detallesHtml .= "
            <tr>
                <td style='padding: 10px; border-bottom: 1px solid #eee;'>{$item['nombre']}</td>
                <td style='padding: 10px; border-bottom: 1px solid #eee; text-align: center;'>{$item['cantidad']}</td>
                <td style='padding: 10px; border-bottom: 1px solid #eee; text-align: right;'>\${$item['precio']}</td>
                <td style='padding: 10px; border-bottom: 1px solid #eee; text-align: right;'>\${$subtotal}</td>
            </tr>
        ";
    }

    $conexion->commit(); // Si la base de datos guardó todo bien, confirmamos

    // -------------------------------------------------------------------------
    // 🚀 ENVÍO DE EMAIL CON PHPMAILER
    // -------------------------------------------------------------------------
    $mail = new PHPMailer(true);

    try {
        $mail->SMTPDebug = 0; //Debug en producción: 0 = OFF, 2 = SOLO ERRORES, 3 = TODO EL PROCESO (Útil para desarrollo)
        $mail->Debugoutput = 'html';

        // Ajustes del Servidor SMTP (Tu Gmail de salida)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'todomenoshambre2026@gmail.com'; // Tu cuenta emisora

        // ⚠️ ACÁ VA TU CLAVE DE APLICACIÓN DE GOOGLE (Las 16 letras amarillas)
        $mail->Password   = 'uhcqsbzkdqhzfamp';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // Cabeceras de envío
        $mail->setFrom('todomenoshambre2026@gmail.com', 'Todo Menos Hambre 🍔');

        // 📬 RECEPTOR: El mail real obtenido dinámicamente
        $mail->addAddress($emailUsuario, $nombreUsuario);

        // Contenido HTML Premium
        $mail->isHTML(true);
        $mail->Subject = "🍔 ¡Confirmamos tu Pedido #$idPedido en Todo Menos Hambre!";

        $mail->Body = "
            <div style='font-family: sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #f0f0f0; border-radius: 8px;'>
                <div style='text-align: center; margin-bottom: 25px;'>
                    <h1 style='color: #212529; margin: 0;'>Todo Menos Hambre</h1>
                    <p style='color: #6c757d; font-size: 14px;'>El bajón premium directo a tu mesa</p>
                </div>
                
                <div style='background-color: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 20px;'>
                    <h3 style='margin: 0 0 10px 0; color: #198754;'>¡Hola, $nombreUsuario!</h3>
                    <p style='margin: 0; font-size: 15px;'>Tu orden ha sido procesada con éxito y ya está marchando en la cocina.</p>
                </div>

                <h4 style='color: #212529; border-bottom: 2px solid #212529; padding-bottom: 5px; margin-bottom: 10px;'>Resumen del Pedido #$idPedido</h4>
                <table style='width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 20px;'>
                    <thead>
                        <tr style='background-color: #f1f1f1;'>
                            <th style='padding: 8px; text-align: left;'>Plato</th>
                            <th style='padding: 8px; text-align: center;'>Cant.</th>
                            <th style='padding: 8px; text-align: right;'>Precio Unit.</th>
                            <th style='padding: 8px; text-align: right;'>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        $detallesHtml
                    </tbody>
                </table>

                <div style='text-align: right; font-size: 18px; font-weight: bold; color: #212529; margin-bottom: 30px;'>
                    Total Abonado: <span style='color: #dc3545;'>\$$total</span>
                </div>

                <hr style='border: 0; border-top: 1px solid #dee2e6;'>
                <p style='font-size: 12px; color: #6c757d; text-align: center; margin-top: 20px;'>
                    Gracias por confiar en nosotros. Si tenés inconvenientes con el delivery, contactanos respondiendo a este mail.
                </p>
            </div>
        ";

        $mail->AltBody = "¡Hola $nombreUsuario! Confirmamos tu pedido #$idPedido por un total de \$$total. ¡Gracias por tu compra!";

        $mail->send();
    } catch (Exception $mailException) {
        // Si hay error en las credenciales de Google, frena y nos lo muestra en pantalla
        echo "<h3>🚨 Error de PHPMailer al intentar enviar el correo:</h3>";
        echo "{$mail->ErrorInfo}";
        exit;
    }

    // VACIAR CARRITO
    unset($_SESSION['carrito']);

    header("Location: compra_exitosa.php?id_pedido=" . $idPedido);
    exit;
} catch (Exception $e) {
    $conexion->rollBack();
    echo "Error al procesar compra: " . $e->getMessage();
}
