<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location:login.php");
    exit;
}
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location:equipos.php");
    exit;
}
// Todo ha ido bien, borramos
require __DIR__ . "/../bd/conexion.php";
$q = "delete from equipos where id=?";
$stmt = mysqli_prepare($llave, $q);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($llave);
    $_SESSION['mensaje'] = "Equipo eliminado";
    header("Location:equipos.php");
    exit;
}
