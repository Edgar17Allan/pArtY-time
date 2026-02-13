<?php
require 'conexion.php'; // tu archivo de conexión
// require 'correo.php'; // comentar por ahora si no quieres correo

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $email = htmlspecialchars(trim($_POST['email']));
    $telefono = htmlspecialchars(trim($_POST['telefono']));
    $fecha_evento = $_POST['fecha_evento'];
    $servicio = htmlspecialchars(trim($_POST['servicio']));
    $invitados = (int)$_POST['invitados'];
    $detalles = htmlspecialchars(trim($_POST['detalles']));

    // Validación básica
    if (empty($nombre) || empty($email) || empty($telefono) || empty($fecha_evento) || empty($servicio) || $invitados <= 0) {
        echo "Faltan datos requeridos o inválidos.";
        exit;
    }

    $sql = "INSERT INTO cotizaciones (nombre, email, telefono, fecha_evento, servicio, invitados, detalles)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sssssis", $nombre, $email, $telefono, $fecha_evento, $servicio, $invitados, $detalles);

    if ($stmt->execute()) {

        // Si quieres enviar correo, descomenta estas líneas
        // $envio = enviarCorreo($nombre, $email, $telefono, $fecha_evento, $servicio, $invitados, $detalles);
        // if ($envio === true) echo "Cotización guardada y correo enviado.";
        // else echo "Cotización guardada, pero no se pudo enviar el correo.";

        echo "Cotización guardada correctamente.";

    } else {
        echo "Error al guardar la cotización.";
    }

    $stmt->close();
}

$conexion->close();
?>
