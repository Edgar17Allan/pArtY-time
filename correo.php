<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function enviarCorreo($nombre, $email, $telefono, $fecha_evento, $servicio, $invitados, $detalles) {

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'tuemail@gmail.com';
        $mail->Password = 'tu_app_password';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('tuemail@gmail.com', 'Nombre de tu empresa');

        // Enviar también a tu correo interno
        $mail->addAddress('tucorreo@dominio.com', 'Tu Nombre');

        // Enviar al usuario
        $mail->addAddress($email, $nombre);

        $mail->isHTML(true);
        $mail->Subject = 'Gracias por tu solicitud de cotización';
        $mail->Body = "
            <h2>Hola $nombre</h2>
            <p>Gracias por contactarnos. Aquí están los datos de tu solicitud:</p>
            <ul>
                <li><b>Teléfono:</b> $telefono</li>
                <li><b>Fecha del evento:</b> $fecha_evento</li>
                <li><b>Servicio:</b> $servicio</li>
                <li><b>Invitados:</b> $invitados</li>
                <li><b>Detalles:</b> $detalles</li>
            </ul>
            <p>Te responderemos lo antes posible.</p>
        ";

        $mail->send();
        return true;

    } catch (Exception $e) {
        return $mail->ErrorInfo;
    }
}
?>
