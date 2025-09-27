<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

include 'menu_lateral.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - CRM Legal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f4f4;
            margin: 0;
        }

        .contenido {
            margin-left: 220px;
            padding: 30px;
        }

        h2 {
            color: #2c3e50;
        }

        .widgets {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .widget {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 30px 20px;
            text-align: center;
            color: #2c3e50;
            text-decoration: none;
            transition: transform 0.25s ease, background 0.25s ease;
        }

        .widget:hover {
            background: #4ca1af;
            color: white;
            transform: translateY(-5px);
        }

        .widget i {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .widget h4 {
            margin: 0;
            font-size: 18px;
            font-weight: 500;
        }

        .seccion {
            margin-top: 50px;
        }

        .seccion h3 {
            color: #2c3e50;
            font-size: 20px;
            margin-bottom: 15px;
        }

    </style>
</head>
<body>

<div class="contenido">
    <h2><i class="fa-solid fa-scale-balanced"></i> Bienvenido, <?= htmlspecialchars($_SESSION['usuario']) ?></h2>
    <p>Este es tu panel de control. Usa las siguientes opciones para gestionar tu bufete.</p>

    <!-- Sección Principal -->
    <div class="seccion">
        <h3>Opciones del Sistema</h3>
        <div class="widgets">
            <a href="agregar_cliente.php" class="widget">
                <i class="fa fa-user-plus"></i>
                <h4>Agregar Cliente</h4>
            </a>

            <a href="clientes.php" class="widget">
                <i class="fa fa-users"></i>
                <h4>Ver Clientes</h4>
            </a>

            <a href="https://maps.app.goo.gl/WDngPQLSfqfFWdRf9" class="widget" target="_blank">
                <i class="fa fa-map-marker-alt"></i>
                <h4>Ubicación del Bufete</h4>
            </a>

            <a href="casos.php" class="widget">
                <i class="fa fa-briefcase"></i>
                <h4>Ver Casos</h4>
            </a>

            <a href="agregar_caso.php" class="widget">
                <i class="fa fa-plus-circle"></i>
                <h4>Agregar Caso</h4>
            </a>

        </div>
    </div>

    <!-- Sección de Respaldos -->
    <div class="seccion">
        <h3>Respaldos del Sistema</h3>
        <div class="widgets">
            <a href="backup_clientes.php" class="widget">
                <i class="fa fa-file-csv"></i>
                <h4>Backup Clientes (.csv)</h4>
            </a>

            <a href="backup_sql.php" class="widget">
                <i class="fa fa-database"></i>
                <h4>Backup Base de Datos (.sql)</h4>
            </a>
        </div>
    </div>

    <div class="seccion">
        <h3>SALIR</h3>
        <div class="widgets">
        <a href="logout.php" class="widget">
                <i class="fa fa-right-from-bracket"></i>
                <h4>Cerrar sesión</h4>
            </a>
        </div>
    </div>



</div>

</body>
</html>
