<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);

    // Solo actualizar si está pendiente
    $sql = "UPDATE cotizaciones SET status = 'Atendido' WHERE id = ? AND status = 'Pendiente'";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ver_cotizaciones.php");
        exit;
    } else {
        die("Error al actualizar el status: " . $conexion->error);
    }
}
?>
