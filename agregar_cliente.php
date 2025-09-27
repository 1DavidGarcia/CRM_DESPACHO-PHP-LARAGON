<?php
session_start();
include 'db.php';
include 'menu_lateral.php'; // Incluye el menú lateral

$mensaje = "";
if ($_POST) {
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    if ($conexion->query("INSERT INTO clientes (nombre) VALUES ('$nombre')")) {
        $mensaje = "<div class='alerta-exito'>✅ Cliente agregado correctamente. <a href='clientes.php'>Ver lista</a></div>";
    } else {
        $mensaje = "<div class='alerta-error'>❌ Error al agregar cliente.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Agregar Cliente - CRM Legal</title>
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
            margin-bottom: 20px;
        }
        form {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 400px;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-bottom: 20px;
            outline: none;
            transition: 0.3s;
        }
        input[type="text"]:focus {
            border-color: #4ca1af;
            box-shadow: 0 0 4px #4ca1af;
        }
        button {
            background: #4ca1af;
            border: none;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #3a8b98;
        }
        .alerta-exito, .alerta-error {
            margin-bottom: 20px;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
        }
        .alerta-exito {
            background: #d4edda;
            color: #155724;
        }
        .alerta-error {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
<div class="contenido">
    <h3><i class="fa fa-user-plus"></i> Agregar Cliente</h3>

    <?= $mensaje ?>

    <form method="POST">
        <input type="text" name="nombre" placeholder="Nombre del cliente" required>
        <button type="submit"><i class="fa fa-save"></i> Guardar</button>
    </form>
</div>
</body>
</html>
