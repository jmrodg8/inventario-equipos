# Inventario de equipos

CRUD en PHP y MariaDB para llevar el inventario del material informático de una empresa o un centro: ordenadores, servidores, monitores, impresoras y equipos de red.

Es una práctica del módulo Implantación de Aplicaciones Web, hecha a partir de la estructura de los ejemplos vistos en clase. Usa PHP sin frameworks, la extensión `mysqli` y Tailwind CSS para el diseño.

![Listado de equipos](capturas/listado.jpg)

## Qué hace

- Inicio y cierre de sesión. Sin sesión iniciada no se puede entrar a ninguna página.
- Listar, añadir, editar y borrar equipos.
- Validación en el servidor: longitud del nombre, nombre no repetido, tipo, precio y disponibilidad.
- Mensajes de error debajo de cada campo y aviso cuando se guarda, edita o borra.

![Formulario con los errores de validación](capturas/validacion.jpg)

## Cómo está hecho

- Las consultas con datos del usuario son preparadas (`mysqli_prepare`), para evitar inyección SQL.
- Los textos de los formularios pasan por `htmlspecialchars`, para evitar XSS.
- Las contraseñas están hasheadas y se comprueban con `password_verify`.
- El borrado va por POST, no por un enlace.

## Estructura

```
bd/conexion.php          Conexión con la base de datos
public/login.php         Inicio de sesión
public/cerrar.php        Cierre de sesión
public/equipos.php       Listado
public/crear.php         Alta
public/editar.php        Modificación
public/borrar.php        Borrado
capturas/                Imágenes de este README
sql/tablas.sql           Tablas y datos de ejemplo
utils/datos.php          Tipos de equipo y sus colores
utils/navegacion.php     Barra superior
utils/validaciones.php   Funciones de validación
```

## Instalación

Hace falta PHP 8 con `mysqli` y un servidor MariaDB o MySQL. Está probado con PHP 8.4 y MariaDB 11.8.

1. Crear la base de datos y el usuario:

   ```sql
   CREATE DATABASE crud4 CHARACTER SET utf8mb4;
   CREATE USER 'usuario4'@'%' IDENTIFIED BY 'secret0';
   GRANT ALL PRIVILEGES ON crud4.* TO 'usuario4'@'%';
   ```

2. Importar `sql/tablas.sql` en la base de datos `crud4`.
3. Revisar los datos de `bd/conexion.php`. El servidor es `mariadb_db`, el nombre del contenedor de Docker. En XAMPP sería `localhost`.
4. Copiar el proyecto en la carpeta del servidor web y abrir `public/login.php`.

Usuario de prueba: `admin@ejemplo.com`, contraseña `inventario26`.

Los usuarios y contraseñas de este repositorio son solo para pruebas en local.
