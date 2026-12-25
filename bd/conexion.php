<?php
try {
    $llave = mysqli_connect('mariadb_db', 'usuario4', 'secret0', 'crud4', 3306);
} catch (Exception $ex) {
    die("Error en la conexión, el mensaje de error es: " . $ex->getMessage());
}
