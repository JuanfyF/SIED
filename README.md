# SIED — Sistema de Inventario

**Prototipo funcional** desarrollado para el **GAD Cantonal Guaranda**. Sistema web de gestión de insumos de oficina que permite registrar, consultar, editar y eliminar inventario, con control de acceso por usuarios y exportación de reportes a PDF.

> Este es un prototipo funcional. No es un sistema en producción.

## Stack Tecnológico

| Capa | Tecnología |
|------|------------|
| Backend | PHP 8.2 |
| Base de datos | MySQL / MariaDB |
| Frontend | Bootstrap 5, HTML, CSS, JavaScript |
| Tipografía | Playfair Display, Source Sans Pro, JetBrains Mono |

## Funcionalidades

- Inicio de sesión con autenticación
- Registro, edición y eliminación de insumos
- Búsqueda avanzada de insumos
- Gestión de usuarios (solo administradores)
- Exportación de reportes a PDF
- Respaldos de base de datos
- Interfaz responsiva con diseño personalizado

## Estructura del Proyecto

```
├── config/
│   └── database.php       # Conexión DB, CSRF, validación, logs
├── includes/
│   ├── auth.php           # Verificación de sesión
│   ├── header.php         # HTML head + navbar
│   ├── sidebar.php        # Navegación lateral
│   └── footer.php         # Scripts + cierre
├── respaldos/
│   ├── Crespaldo.php      # Crear respaldo
│   └── Grespaldo.php      # Generar respaldo
├── css/
│   ├── styles.css         # Bootstrap + SB Admin
│   └── sied-design.css    # Diseño personalizado SIED
├── index.php              # Login
├── principal.php          # Dashboard
├── insumos.php            # Gestión de insumos
├── users.php              # Gestión de usuarios
├── reportes.php           # Reportes
├── buscarIn.php           # Búsqueda avanzada
├── register.php           # Registro de datos
├── update.php             # Actualización de datos
├── delete.php             # Eliminación de datos
├── impri.php              # Exportación PDF
├── respaldos.php          # Respaldos
├── logout.php             # Cierre de sesión
├── .env                   # Variables de entorno
└── .htaccess              # Headers de seguridad
```

## Instalación

### Requisitos

- PHP 8.2+
- MySQL / MariaDB
- Servidor web (Apache o PHP built-in server)

### Pasos

1. Clonar el repositorio
   ```bash
   git clone https://github.com/tu-usuario/sied.git
   ```

2. Configurar variables de entorno
   ```bash
   cp .env.example .env
   # Editar .env con tus credenciales de base de datos
   ```

3. Crear las tablas en la base de datos
   ```sql
   CREATE TABLE direccion (id INT AUTO_INCREMENT PRIMARY KEY, nombre_direc VARCHAR(100));
   CREATE TABLE departamento (id INT AUTO_INCREMENT PRIMARY KEY, nombre_direc VARCHAR(100), nombre_depar VARCHAR(100));
   CREATE TABLE oficina (id INT AUTO_INCREMENT PRIMARY KEY, nombre_ofic VARCHAR(100), nombre_depar VARCHAR(100));
   CREATE TABLE usuarios (id INT AUTO_INCREMENT PRIMARY KEY, usuario VARCHAR(50) UNIQUE, password VARCHAR(255), nombre VARCHAR(100), tipo_usuario INT DEFAULT 1);
   CREATE TABLE insumo (id INT AUTO_INCREMENT PRIMARY KEY, cod VARCHAR(50), nombre_insu VARCHAR(100), marca VARCHAR(100), modelo VARCHAR(100), cantidad INT, encargado VARCHAR(100), detalle TEXT, nombre_direc VARCHAR(100), nombre_depar VARCHAR(100), nombre_ofic VARCHAR(100), observacion TEXT, fecha DATETIME DEFAULT CURRENT_TIMESTAMP);
   ```

4. Crear usuario administrador
   ```php
   <?php
   $hash = password_hash('tu contraseña', PASSWORD_DEFAULT);
   // INSERT INTO usuarios (usuario, password, nombre, tipo_usuario) VALUES ('admin', '$hash', 'Administrador', 1);
   ```

5. Ejecutar
   ```bash
   php -S localhost:8080
   ```

6. Abrir en el navegador
   ```
   http://localhost:8080
   ```

## Seguridad

- Prepared statements en consultas SQL
- Contraseñas con bcrypt
- Protección CSRF en formularios
- Headers de seguridad (.htaccess)
- Validación de inputs
- Variables de entorno en .env

## Licencia

MIT — Ver archivo `LICENSE`

## Contacto

Desarrollado para el **GAD Cantonal Guaranda**.
