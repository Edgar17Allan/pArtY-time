<?php
$conexion = new mysqli("localhost", "root", "", "cotizaciones_db");

if ($conexion->connect_error) {
    die("Fallo conexión");
}

echo "Conectado correctamente";
