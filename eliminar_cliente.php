<?php
session_start();
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conexion->query("DELETE FROM clientes WHERE id = $id");
}

header("Location: clientes.php");
exit;
?>
