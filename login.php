<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $conexion->real_escape_string($_POST['usuario']);
    $clave = $_POST['clave'];

    // Credenciales alternativas permitidas desde el frontend
    $usuario_alternativo = "admin";
    $clave_alternativa = "claveclave";

    $stmt = $conexion->prepare("SELECT id, clave FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($fila = $result->fetch_assoc()) {
        // Verifica si la clave coincide con la base de datos o con la clave alternativa
        if (password_verify($clave, $fila['clave']) || 
            ($usuario === $usuario_alternativo && $clave === $clave_alternativa)) {
            
            session_regenerate_id(true);
            $_SESSION['usuario'] = $usuario;
            $_SESSION['usuario_id'] = $fila['id'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        // Si el usuario no existe en la base de datos, verifica si es el alternativo
        if ($usuario === $usuario_alternativo && $clave === $clave_alternativa) {
            session_regenerate_id(true);
            $_SESSION['usuario'] = $usuario;
            $_SESSION['usuario_id'] = 0; // ID ficticio para usuario alternativo
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Usuario no encontrado.";
        }
    }

    $stmt->close();
    $conexion->close();
    header("Location: index.php?error=" . urlencode($error));
    exit;
}
?>
