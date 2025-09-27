<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

$usuario = 'root';
$contrasena = ''; // si usas contraseña en MySQL, ponla aquí
$basedatos = 'crm_despacho';
$fecha = date('Y-m-d_H-i-s');
$archivo = "backup_{$basedatos}_{$fecha}.sql";

// Ruta al ejecutable mysqldump de Laragon (ajústala si tu versión es distinta)
$mysqldump = '"C:/laragon/bin/mysql/mysql-8.0.30-winx64/bin/mysqldump.exe"'; // <-- AJUSTA AQUÍ SI ES NECESARIO

$comando = "$mysqldump -u $usuario $basedatos";

// Encabezados para descargar archivo
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=\"$archivo\"");
passthru($comando);
exit;
?>
