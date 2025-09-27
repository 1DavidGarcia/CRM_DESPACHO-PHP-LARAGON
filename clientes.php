<?php
session_start();
include 'db.php';
include 'menu_lateral.php'; // Incluye el menú lateral
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes - CRM Legal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
        }
        .contenido {
            margin-left: 220px;
            padding: 30px;
        }
        h3 {
            color: #2c3e50;
            font-size: 24px;
        }
        .boton-agregar {
            display: inline-block;
            background: #2c3e50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
            transition: 0.3s;
        }
        .boton-agregar:hover {
            background: #4ca1af;
        }
        .lista-clientes {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        .card-cliente {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: transform 0.2s;
        }
        .card-cliente:hover {
            transform: scale(1.03);
        }
        .card-cliente i {
            font-size: 30px;
            color: #4ca1af;
            margin-bottom: 10px;
        }
        .nombre-cliente {
            font-weight: bold;
            font-size: 18px;
            color: #2c3e50;
        }
    </style>
</head>
<body>
<div class="contenido">
    <h3><i class="fa-solid fa-briefcase"></i> Lista de Clientes</h3>
    <a href="agregar_cliente.php" class="boton-agregar"><i class="fa fa-user-plus"></i> Agregar nuevo cliente</a>
    <div class="lista-clientes">
        <?php
        $resultado = $conexion->query("SELECT * FROM clientes");

        while ($cliente = $resultado->fetch_assoc()) {
            echo '<div class="card-cliente">';
            echo '<i class="fa fa-user-tie"></i>';
            echo '<div class="nombre-cliente">' . htmlspecialchars($cliente['nombre']) . '</div>';
            echo '<a href="eliminar_cliente.php?id=' . $cliente['id'] . '" onclick="return confirm(\'¿Eliminar este cliente?\')" style="color:red; font-size: 14px; text-decoration:none; margin-top:10px; display:inline-block;">🗑️ Eliminar</a>';
            echo '</div>';

        }
        ?>
    </div>
</div>
</body>
</html>
