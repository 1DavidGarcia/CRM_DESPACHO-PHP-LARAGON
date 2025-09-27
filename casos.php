<?php
session_start();
include 'db.php';
include 'menu_lateral.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Casos Jurídicos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: #f5f7fa; font-family: 'Segoe UI', sans-serif; margin: 0; }
        .contenido { margin-left: 220px; padding: 30px; }
        .cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px; }
        .card {
            background: white; padding: 20px; border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); transition: 0.3s;
        }
        .card:hover { transform: translateY(-5px); }
        .card h4 { margin: 0 0 10px; }
        .card p { font-size: 14px; color: #444; }
        .estado { font-weight: bold; font-size: 13px; margin-top: 10px; color: green; }
    </style>
</head>
<body>
<div class="contenido">
    <h3><i class="fa-solid fa-briefcase"></i> Casos Jurídicos</h3>
    <a href="agregar_caso.php" style="display:inline-block;margin-bottom:20px;background:#4ca1af;color:white;padding:10px 15px;border-radius:8px;text-decoration:none;">+ Nuevo Caso</a>

    <div class="cards">
        <?php
        $res = $conexion->query("SELECT c.*, cl.nombre AS cliente FROM casos c LEFT JOIN clientes cl ON c.cliente_id = cl.id ORDER BY c.id DESC");
        while ($caso = $res->fetch_assoc()) {
            echo "<div class='card'>";
            echo "<h4><i class='fa-solid fa-scale-balanced'></i> " . htmlspecialchars($caso['titulo']) . "</h4>";
            echo "<p><strong>Cliente:</strong> " . htmlspecialchars($caso['cliente']) . "</p>";
            echo "<p><strong>Inicio:</strong> " . $caso['fecha_inicio'] . "</p>";
            echo "<p>" . nl2br(htmlspecialchars($caso['descripcion'])) . "</p>";
            echo "<div class='estado'>Estado: " . htmlspecialchars($caso['estado']) . "</div>";
            echo "</div>";
        }
        ?>
    </div>
</div>
</body>
</html>
