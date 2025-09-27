-- Crear la base de datos
CREATE DATABASE crm_despacho;

-- Usar la base de datos
USE crm_despacho;

-- Crear la tabla `usuarios` para manejar el inicio de sesión
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL,
    clave VARCHAR(255) NOT NULL
);

-- Crear la tabla `clientes` para manejar los datos de los clientes
CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS casos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descripcion TEXT,
    cliente_id INT,
    estado VARCHAR(50) DEFAULT 'Activo',
    fecha_inicio DATETIME DEFAULT NOW(),
    FOREIGN KEY (cliente_id) REFERENCES clientes(id)
);
