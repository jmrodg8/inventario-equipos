<div align="center">

# 🖥️ Inventario de equipos

**CRUD en PHP y MariaDB para llevar el inventario del material informático de una empresa o un centro**

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-11.8-003545?style=for-the-badge&logo=mariadb&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white)

![Último commit](https://img.shields.io/github/last-commit/jmrodg8/inventario-equipos?label=%C3%BAltimo%20commit&color=0D9488)
![Lenguaje principal](https://img.shields.io/github/languages/top/jmrodg8/inventario-equipos?color=777BB4)
![Tamaño](https://img.shields.io/github/repo-size/jmrodg8/inventario-equipos?label=tama%C3%B1o&color=64748B)

[Qué hace](#-qué-hace) · [Tecnologías](#-tecnologías) · [Cómo funciona](#-cómo-funciona) · [Instalación](#-instalación) · [Conexión](#-conexión-con-la-base-de-datos)

<img src="capturas/listado.jpg" alt="Listado de equipos" width="850">

</div>

## 📖 Sobre el proyecto

Aplicación web para gestionar ordenadores, servidores, monitores, impresoras y equipos de red. Es una práctica del módulo **Implantación de Aplicaciones Web**, hecha a partir de la estructura de los ejemplos vistos en clase.

En este proyecto me he apoyado en herramientas de inteligencia artificial, con las que se ha creado el diseño original en Tailwind CSS. Lo que me interesa mostrar aquí es el **backend**: PHP sin frameworks, sesiones, validación en el servidor y consultas preparadas.

## ✨ Qué hace

| | Función | Detalle |
|:---:|---|---|
| 🔐 | **Acceso con usuario** | Sin iniciar sesión no se puede entrar a ninguna página del inventario |
| 📋 | **Listar** | Tabla con todos los equipos, con un color para cada tipo |
| ➕ | **Añadir** | Formulario de alta con validación en el servidor |
| ✏️ | **Editar** | El mismo formulario, con los datos del equipo ya rellenos |
| 🗑️ | **Borrar** | La petición va por POST, no por un enlace |
| 💬 | **Avisos** | Errores debajo de cada campo y mensaje al guardar, editar o borrar |

<div align="center">
<img src="capturas/validacion.jpg" alt="Formulario con los errores de validación" width="700">
</div>

## 🧰 Tecnologías

| Tecnología | Para qué se usa |
|---|---|
| **PHP 8** | Toda la lógica de la aplicación, sin frameworks |
| **mysqli** | Extensión de PHP para conectar con la base de datos y lanzar las consultas |
| **MariaDB** | Guarda los equipos y los usuarios |
| **HTML5 y Tailwind CSS** | Páginas y diseño. Tailwind se carga por CDN, no hay nada que compilar |
| **Font Awesome** | Iconos |
| **SweetAlert2** | Ventana de aviso cuando una operación sale bien |
| **Docker** | Entorno de contenedores: uno de ellos es el de la base de datos |

## ⚙️ Cómo funciona

```mermaid
flowchart LR
    A[login.php] -->|sesión iniciada| B[equipos.php]
    B --> C[crear.php]
    B --> D[editar.php]
    B --> E[borrar.php]
    C --> V{validaciones.php}
    D --> V
    V -->|con errores| F[Se vuelve a mostrar el formulario]
    V -->|datos correctos| G[(MariaDB)]
    E --> G
```

### 🛡️ Seguridad

- **Inyección SQL:** las consultas con datos del usuario son preparadas (`mysqli_prepare` y `mysqli_stmt_bind_param`).
- **XSS:** los textos de los formularios pasan por `htmlspecialchars`.
- **Contraseñas:** se guardan hasheadas y se comprueban con `password_verify`.
- **Sesión:** el identificador se renueva al entrar, con `session_regenerate_id`.

### ✅ Validaciones

| Campo | Regla |
|---|---|
| Nombre | Entre 3 y 100 caracteres, y no puede estar repetido |
| Tipo | Tiene que ser uno de los tipos de `utils/datos.php` |
| Precio | Entre 1 y 9999,99 € |
| Disponible | Solo `SI` o `NO` |

## 📁 Estructura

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

## 🚀 Instalación

Hace falta **PHP 8** con la extensión `mysqli` y un servidor **MariaDB** o MySQL. El proyecto se ha probado en un entorno de contenedores, y con PHP 8.4 y MariaDB 11.8.

1. Clonar el repositorio en la carpeta del servidor web:

   ```bash
   git clone https://github.com/jmrodg8/inventario-equipos.git
   ```

2. Crear la base de datos y el usuario:

   ```sql
   CREATE DATABASE crud4 CHARACTER SET utf8mb4;
   CREATE USER 'usuario4'@'%' IDENTIFIED BY 'secret0';
   GRANT ALL PRIVILEGES ON crud4.* TO 'usuario4'@'%';
   ```

3. Importar `sql/tablas.sql` en la base de datos `crud4`.
4. Revisar la [conexión](#-conexión-con-la-base-de-datos) y abrir `public/login.php` en el navegador.

| Usuario de prueba | Contraseña |
|---|---|
| `admin@ejemplo.com` | `inventario26` |

## 🔌 Conexión con la base de datos

Para cambiar cualquier dato de la conexión solo hay que tocar un archivo: [`bd/conexion.php`](bd/conexion.php).

```php
$llave = mysqli_connect('mariadb_db', 'usuario4', 'secret0', 'crud4', 3306);
```

| Valor | Qué es | Cuándo cambiarlo |
|---|---|---|
| `mariadb_db` | Servidor | Con contenedores, es el nombre del contenedor de MariaDB. En XAMPP sería `localhost` |
| `usuario4` | Usuario | Si se crea otro usuario en el paso 2 |
| `secret0` | Contraseña | Si se pone otra contraseña en el paso 2 |
| `crud4` | Base de datos | Si se le da otro nombre |
| `3306` | Puerto | Si MariaDB escucha en otro puerto |

> [!WARNING]
> Los usuarios y contraseñas de este repositorio son solo para pruebas en local. No deben usarse en un servidor real.

## 👤 Autor

**Rodrigo** · [@jmrodg8](https://github.com/jmrodg8)
