<?php
session_start();
include 'db.php';
include 'menu_lateral.php';

$mensaje = "";
if ($_POST) {
    $titulo = $conexion->real_escape_string($_POST['titulo']);
    $descripcion = $conexion->real_escape_string($_POST['descripcion']);
    $cliente_id = intval($_POST['cliente_id']);
    $conexion->query("INSERT INTO casos (titulo, descripcion, cliente_id) VALUES ('$titulo', '$descripcion', $cliente_id)");
    $mensaje = "<div class='alerta-exito'>✅ Caso agregado. <a href='casos.php'>Ver casos</a></div>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Caso</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: #f5f7fa; font-family: 'Segoe UI', sans-serif; margin: 0; }
        .contenido { margin-left: 220px; padding: 30px; }
        form {
            background: white; padding: 30px; border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); max-width: 500px;
        }
        input, textarea, select {
            width: 100%; padding: 12px; margin-bottom: 15px;
            border: 1px solid #ccc; border-radius: 8px; outline: none;
        }
        button {
            background: #4ca1af; color: white; padding: 12px;
            border: none; border-radius: 8px; font-weight: bold;
            cursor: pointer; transition: background 0.3s;
        }
        button:hover { background: #3a8b98; }
        .alerta-exito {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="contenido">
    <h3><i class="fa-solid fa-briefcase"></i> Agregar Caso Jurídico</h3>

    <?= $mensaje ?>

    <form method="POST">
        <input type="text" name="titulo" placeholder="Título del caso" required>
        <textarea name="descripcion" placeholder="Descripción del caso" rows="4" required></textarea>
        <select name="cliente_id" required>
            <option value="">Seleccionar cliente</option>
            <?php
            $clientes = $conexion->query("SELECT id, nombre FROM clientes");
            while ($c = $clientes->fetch_assoc()) {
                echo "<option value='{$c['id']}'>" . htmlspecialchars($c['nombre']) . "</option>";
            }
            ?>
        </select>
        <button type="submit"><i class="fa fa-save"></i> Guardar Caso</button>
    </form>
</div>
</body>
</html>
