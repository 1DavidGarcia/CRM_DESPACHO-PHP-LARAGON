# ⚖️ CRM_DESPACHO - Sistema Jurídico en PHP con Laragon

**CRM_DESPACHO** es una plataforma de gestión jurídica desarrollada en PHP puro, diseñada para despachos legales que necesitan registrar, consultar y administrar casos de forma eficiente. Este sistema corre sobre **Laragon**, aprovechando Apache, PHP 8.1 y MySQL 8 para un entorno local rápido y confiable.

---

## 🎥 Demostración en video

Mira el sistema en acción:  
[📺 Ver funcionamiento en YouTube](https://youtu.be/rJ531WBMHsk)

---

## 🚀 Características principales

- **📋 Registro de casos jurídicos**  
  Formulario intuitivo para agregar título, descripción e ID del cliente.

- **🔍 Consulta de casos**  
  Listado dinámico con búsqueda y visualización de casos registrados.

- **🧠 Validación de acceso**  
  Login con verificación desde base de datos y credenciales alternativas para desarrolladores.

- **📁 Estructura modular**  
  Separación clara entre frontend (`index.php`, `menu.php`, etc.) y backend (`conexion.php`, lógica de inserción).

- **🖥️ Interfaz limpia y funcional**  
  HTML y CSS integrados para una experiencia clara y profesional.

---

## 📂 Estructura del proyecto

CRM_DESPACHO/ ├── css/ ├── js/ ├── agregar_caso.php ├── ver_casos.php ├── registro.php ├── login.php ├── menu.php ├── conexion.php └── index.php

Código

---

## 🛠️ Requisitos

- Laragon Full 6.0 (Apache 2.4.54, PHP 8.1.10, MySQL 8.0.30)
- Navegador moderno
- Editor como Visual Studio Code (opcional)

---

## ⚙️ Instalación

1. Clona el repositorio:
   ```bash
   git clone https://github.com/1DavidGarcia/CRM_DESPACHO-PHP-LARAGON.git
Coloca la carpeta en C:/laragon/www/.

Crea la base de datos crm_despacho en MySQL y agrega la tabla casos:

sql
CREATE TABLE casos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255),
    descripcion TEXT,
    cliente_id VARCHAR(50)
);
Asegúrate de que conexion.php tenga los datos correctos:

php
$conexion = new mysqli('localhost', 'root', '', 'crm_despacho');
Accede desde tu navegador:

Código
http://localhost/CRM_DESPACHO/index.php
👨‍💻 Autor
David García Desarrollador enfocado en soluciones reales, con experiencia en PHP, Laravel, Django y sistemas modulares. Apasionado por el clean code, la documentación clara y la integración de IA en entornos productivos.

📬 Contacto
¿Te interesa colaborar, escalar o adaptar este CRM para tu despacho? Abre un issue o contáctame directamente vía GitHub.