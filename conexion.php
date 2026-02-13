<?php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "cotizaciones_db";

$conexion = new mysqli($servidor, $usuario, $contrasena, $base_datos);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Opcional: asegurar caracteres UTF-8
$conexion->set_charset("utf8");
?>
