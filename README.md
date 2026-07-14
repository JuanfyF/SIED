# Sistema Web de Control de Activos e Inventario TI 💻

Sistema web desarrollado para el **GAD Cantonal Guaranda**, orientado a la gestión, control y auditoría de activos tecnológicos e infraestructura TI de la institución. Incluye un motor de búsqueda avanzada indexado que facilita la localización rápida de equipos y datos durante procesos de auditoría.

## ✨ Características

- 🔐 **Autenticación de usuarios** con sesiones y control de acceso por tipo de usuario (roles).
- 🔎 **Motor de búsqueda avanzada** con índices optimizados para auditorías de infraestructura.
- 📊 **Dashboard con gráficos** (Chart.js) para visualizar el estado del inventario.
- 🗂️ **Gestión de activos e inventario TI** (registro, consulta, actualización).
- 🏗️ **Arquitectura en 3 capas (MVC)** para separar presentación, lógica de negocio y acceso a datos.

## 🛠️ Stack Tecnológico

| Capa | Tecnología |
|---|---|
| Backend | PHP |
| Base de datos | MySQL |
| Servidor | Apache |
| Frontend | Bootstrap, HTML, CSS, JavaScript |
| Gráficos | Chart.js |
| Arquitectura | MVC (3 capas) |

## 📁 Estructura del proyecto

```
├── conexion.php          # Configuración de conexión a la base de datos
├── index.php             # Página de login
├── principal.php         # Panel principal (tras autenticación)
├── css/
│   └── styles.css
├── js/
│   ├── scripts.js
│   └── chart-area-demo.js
├── assets/
│   └── img/
└── ...
```

> Nota: ajusta esta estructura según cómo estén organizadas realmente tus carpetas (modelos, vistas, controladores, etc.) antes de subir el repo.

## ⚙️ Instalación

### Requisitos previos

- Servidor con **Apache** y **PHP** (por ejemplo, XAMPP, WAMP o similar)
- **MySQL** / MariaDB
- Un navegador web moderno

### Pasos

1. **Clona el repositorio**
   ```bash
   git clone https://github.com/tu-usuario/tu-repositorio.git
   ```

2. **Coloca el proyecto en tu servidor local**
   Copia la carpeta del proyecto dentro del directorio raíz de tu servidor (por ejemplo, `htdocs` en XAMPP).

3. **Crea la base de datos manualmente**
   Crea una base de datos en MySQL y al menos la tabla `usuarios`, con la siguiente estructura mínima:

   ```sql
   CREATE DATABASE sied;

   USE sied;

   CREATE TABLE usuarios (
     id INT AUTO_INCREMENT PRIMARY KEY,
     usuario VARCHAR(50) NOT NULL,
     password VARCHAR(255) NOT NULL,
     nombre VARCHAR(100) NOT NULL,
     tipo_usuario VARCHAR(50) NOT NULL
   );
   ```

   Agrega las tablas adicionales que use tu sistema para el inventario y los activos (equipos, categorías, ubicaciones, etc.) según tu modelo de datos.

4. **Configura la conexión a la base de datos**
   Edita el archivo `conexion.php` con tus credenciales:
   ```php
   $conn = new mysqli("localhost", "usuario", "contraseña", "sied");
   ```

5. **Ejecuta el proyecto**
   Abre tu navegador y visita:
   ```
   http://localhost/tu-proyecto/index.php
   ```

## 🔒 Seguridad — pendiente antes de producción

Este proyecto está en desarrollo y aún tiene puntos de seguridad por resolver antes de un despliegue en producción:

- Las consultas SQL del login deben migrarse a **sentencias preparadas (prepared statements)** para evitar inyección SQL.
- Las contraseñas actualmente usan `sha1`, un algoritmo de hash obsoleto para credenciales; se recomienda migrar a `password_hash()` con `bcrypt`.

## 🗺️ Roadmap

- [ ] Módulo completo de gestión de activos
- [ ] Reportes de auditoría exportables (PDF/Excel)
- [ ] Recuperación de contraseña funcional
- [ ] Mejoras de seguridad (prepared statements, hashing moderno)


## 📄 Licencia

Este proyecto está bajo la licencia **MIT**. Consulta el archivo `LICENSE` para más detalles.

## 📬 Contacto

Desarrollado para el **GAD Cantonal Guaranda**. Para dudas o soporte, contacta al equipo de desarrollo.
