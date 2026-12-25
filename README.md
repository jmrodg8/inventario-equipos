<div align="center">

# Inventario de equipos

Aplicación web en PHP y MariaDB para gestionar el material informático de una empresa o un centro.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-003545?style=flat-square&logo=mariadb&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat-square&logo=html5&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-0891B2?style=flat-square&logo=tailwindcss&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=flat-square&logo=docker&logoColor=white)
[![Licencia MIT](https://img.shields.io/badge/Licencia-MIT-0D9488?style=flat-square)](LICENSE)

[Funciones](#funciones) · [Tecnologías](#tecnologías) · [Instalación](#instalación) · [Conexión](#conexión-con-la-base-de-datos) · [Cómo funciona](#cómo-funciona) · [Licencia](#licencia)

<br>

<img src="capturas/listado.png" alt="Listado de equipos con su tipo, precio y disponibilidad" width="820">

</div>

## Sobre el proyecto

Es un CRUD para llevar el control de ordenadores, servidores, monitores, impresoras y equipos de red. Lo he hecho como práctica del módulo **Implantación de Aplicaciones Web**, a partir de la estructura y las funciones de los ejemplos vistos en clase.

En este proyecto me he apoyado en herramientas de inteligencia artificial, con las que se ha creado el diseño original en Tailwind CSS. Lo que me interesa mostrar aquí es el **backend**: PHP sin frameworks, sesiones, validación en el servidor y consultas preparadas.

## Funciones

- 🔐 **Acceso con usuario y contraseña.** Sin iniciar sesión no se puede entrar al inventario.
- 📋 **Listado** de todos los equipos, con un color para cada tipo.
- ➕ **Alta y edición** con validación en el servidor y los errores debajo de cada campo.
- 🗑️ **Borrado** con confirmación previa.
- 💬 **Avisos** al guardar, editar o borrar un equipo.

<div align="center">
<br>
<img src="capturas/validacion.png" alt="Formulario de alta con un error debajo de cada campo" width="640">
<br><br>
</div>

## Tecnologías

| Parte | Tecnología | Para qué se usa |
|---|---|---|
| **Backend** | PHP 8 | Lógica de la aplicación, sesiones y validaciones |
| | mysqli | Conexión y consultas preparadas |
| **Base de datos** | MariaDB y SQL | Tablas de equipos y de usuarios |
| **Frontend** | HTML5 y Tailwind CSS | Páginas y diseño |
| | Font Awesome y SweetAlert2 | Iconos y ventanas de aviso |
| **Entorno** | Docker | Contenedores para ejecutar la aplicación |

Tailwind, Font Awesome y SweetAlert2 se cargan por CDN, así que no hay nada que compilar.

## Instalación

**Requisitos:** PHP 8 con la extensión `mysqli` y un servidor MariaDB o MySQL.

**1. Clona el repositorio** en la carpeta del servidor web:

```bash
git clone https://github.com/jmrodg8/inventario-equipos.git
```

**2. Crea la base de datos y el usuario:**

```sql
CREATE DATABASE crud4 CHARACTER SET utf8mb4;
CREATE USER 'usuario4'@'%' IDENTIFIED BY 'secret0';
GRANT ALL PRIVILEGES ON crud4.* TO 'usuario4'@'%';
```

**3. Importa** [`sql/tablas.sql`](sql/tablas.sql) en la base de datos `crud4`. Incluye 12 equipos de ejemplo.

**4. Abre** `public/login.php` en el navegador y entra con el usuario de prueba:

| Correo | Contraseña |
|---|---|
| `admin@ejemplo.com` | `inventario26` |

El proyecto se ha probado en un entorno de contenedores, y con PHP 8.4 y MariaDB 11.8.

## Conexión con la base de datos

Para cambiar cualquier dato de la conexión solo hay que tocar un archivo, [`bd/conexion.php`](bd/conexion.php):

```php
$llave = mysqli_connect('mariadb_db', 'usuario4', 'secret0', 'crud4', 3306);
```

| Valor | Qué es |
|---|---|
| `mariadb_db` | Servidor. Con contenedores es el nombre del contenedor de MariaDB; en XAMPP sería `localhost` |
| `usuario4` | Usuario de la base de datos |
| `secret0` | Contraseña de ese usuario |
| `crud4` | Nombre de la base de datos |
| `3306` | Puerto |

> ⚠️ **Importante:** los usuarios y contraseñas de este repositorio son solo para pruebas en local. No los uses en un servidor real.

## Cómo funciona

<div align="center">
<img src="capturas/funcionamiento.svg" alt="Tras iniciar sesión se llega al listado. Desde ahí se puede añadir, editar o borrar. Al añadir y editar, los datos se validan antes de guardarse en MariaDB" width="760">
</div>

**Seguridad**

- **Inyección SQL:** las consultas con datos del usuario son preparadas, con `mysqli_prepare`.
- **XSS:** los textos de los formularios pasan por `htmlspecialchars`.
- **Contraseñas:** se guardan hasheadas y se comprueban con `password_verify`.
- **Sesión:** el identificador se renueva al entrar, con `session_regenerate_id`.
- **Borrado:** la petición va por POST, no por un enlace.

<details>
<summary><b>Reglas de validación</b></summary>
<br>

| Campo | Regla |
|---|---|
| Nombre | Entre 3 y 100 caracteres, y no puede estar repetido |
| Tipo | Ordenador, Servidor, Monitor, Impresora o Red |
| Precio | Entre 1 y 9999,99 € |
| Disponible | `SI` o `NO` |

</details>

<details>
<summary><b>Estructura de carpetas</b></summary>
<br>

```text
inventario-equipos/
├── bd/
│   └── conexion.php          Conexión con la base de datos
├── public/
│   ├── login.php             Inicio de sesión
│   ├── cerrar.php            Cierre de sesión
│   ├── equipos.php           Listado
│   ├── crear.php             Alta
│   ├── editar.php            Modificación
│   └── borrar.php            Borrado
├── sql/
│   └── tablas.sql            Tablas y datos de ejemplo
├── utils/
│   ├── datos.php             Tipos de equipo y sus colores
│   ├── navegacion.php        Barra superior
│   └── validaciones.php      Funciones de validación
└── capturas/                 Imágenes de este README
```

</details>

## Licencia

Publicado con licencia [MIT](LICENSE).

Hecho por **Rodrigo** · [@jmrodg8](https://github.com/jmrodg8)
