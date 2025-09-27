<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validación básica de datos recibidos
    $usuario = $conexion->real_escape_string(trim($_POST['usuario']));
    $clave_plano = trim($_POST['clave']);

    if (!empty($usuario) && !empty($clave_plano)) {
        // Hashear la contraseña antes de almacenarla
        $clave = password_hash($clave_plano, PASSWORD_DEFAULT);

        // Consulta preparada para evitar inyección SQL
        $stmt = $conexion->prepare("INSERT INTO usuarios (usuario, clave) VALUES (?, ?)");
        $stmt->bind_param("ss", $usuario, $clave);

        if ($stmt->execute()) {
            echo "Usuario registrado correctamente.";
        } else {
            echo "Error al registrar usuario: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Por favor, completa todos los campos.";
    }

    $conexion->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Registro</title>
</head>
<body>
    <h3>Registrar Usuario</h3>
    <form method="POST">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="password" name="clave" placeholder="Contraseña" required>
        <button type="submit">Registrar</button>
    </form>
</body>
</html>
