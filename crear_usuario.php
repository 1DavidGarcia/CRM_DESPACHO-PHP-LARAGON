<?php
include 'db.php';

// Generar el hash de la contraseña
$usuario = 'admin'; // Cambia por otro nombre si lo prefieres
// Cambia por otro nombre si lo prefieres IMPORTANTE
$clave_plano = 'contraseña123'; // Cambia por la contraseña deseada
// Cambia por otro nombre si IMPORTANTEEEE
$hash_clave = password_hash($clave_plano, PASSWORD_DEFAULT);

// Insertar el usuario en la base de datos
$stmt = $conexion->prepare("INSERT INTO usuarios (usuario, clave) VALUES (?, ?)");
$stmt->bind_param("ss", $usuario, $hash_clave);

if ($stmt->execute()) {
    echo "Usuario creado con éxito.";
} else {
    echo "Error al crear usuario: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>

