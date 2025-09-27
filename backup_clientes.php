<?php
session_start();
include 'db.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=clientes_backup.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Nombre']);

$resultado = $conexion->query("SELECT id, nombre FROM clientes");
while ($fila = $resultado->fetch_assoc()) {
    fputcsv($output, [$fila['id'], $fila['nombre']]);
}

fclose($output);
exit;
?>
