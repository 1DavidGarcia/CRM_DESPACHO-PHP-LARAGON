<?php
// Asegúrate de iniciar sesión antes de mostrar el menú lateral
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>CRM</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .menu-lateral {
            width: 212px;
            height: 100vh;
            position: fixed;
            background-color: #2c3e50;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 0;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.2);
        }
        .menu-superior, .menu-inferior {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            padding-bottom: 30px;
            padding-left: 1px;

        }
        .menu-lateral a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            margin: 5px 0;
        }

        .menu-lateral a:hover {
            background-color: #34495e;
        }
        .contenido {
            margin-left: 200px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="menu-lateral">
        <div class="menu-superior">
            <h3 style="padding-left: 20px;">CRM Legal</h3>
            <a href="dashboard.php">Dashboard</a>
            <a href="clientes.php">Clientes</a>
            <a href="agregar_cliente.php">Agregar Cliente</a>
            <a href="casos.php">Casos Jurídicos</a>
            <a href="agregar_caso.php">Agregar Caso</a>
            <a href="logout.php">Cerrar sesión</a>

        </div>
        <div class="menu-inferior">
            <a href="https://maps.app.goo.gl/WDngPQLSfqfFWdRf9" target="_blank">📍 Nuestra Ubicación</a>
            <a href="#">Telefono: 7886-6436</a>
        </div>
    </div>
</body>
</html>
