<?php
session_start();
if (isset($_SESSION['usuario'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - CRM Legal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #2c3e50, #4ca1af);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-box {
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
            width: 350px;
        }
        .login-box h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #2c3e50;
        }
        .input-container {
            position: relative;
            margin-bottom: 20px;
        }
        .input-container input {
            width: 75%;
            padding: 12px 40px 12px 40px;
            border: 1px solid #ccc;
            border-radius: 30px;
            outline: none;
            transition: 0.3s;
        }
        .input-container input:focus {
            border-color: #4ca1af;
            box-shadow: 0 0 5px #4ca1af;
        }
        .input-container .fa {
            position: absolute;
            left: 15px;
            top: 12px;
            color: #888;
        }
        .login-box button {
            width: 100%;
            padding: 12px;
            background-color: #4ca1af;
            color: white;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .login-box button:hover {
            background-color: #3a8b98;
        }
        .mensaje-error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <form class="login-box" method="POST" action="login.php">
        <h2><i class="fa-solid fa-scale-balanced"></i> CRM Legal</h2>

        <?php
        if (isset($_GET['error'])) {
            echo '<div class="mensaje-error">Usuario o contraseña incorrecta</div>';
        }
        ?>

        <div class="input-container">
            <i class="fa fa-user"></i>
            <input type="text" name="usuario" placeholder="Usuario" required>
        </div>
        <div class="input-container">
            <i class="fa fa-lock"></i>
            <input type="password" name="clave" placeholder="Contraseña" required>
        </div>
        <button type="submit">Iniciar sesión</button>
    </form>
</body>
</html>
