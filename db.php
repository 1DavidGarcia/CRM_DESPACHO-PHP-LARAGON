<?php
// Configuración de conexión a la base de datos
$conexion = new mysqli('localhost', 'root', '', 'crm_despacho');
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
