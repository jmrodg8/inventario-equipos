<?php
// Necesita que antes se haya cargado datos.php, que es donde está $tipos
$misTipos = array_keys($tipos);

function sanearCampos(string $cad): string
{
    return htmlspecialchars(trim($cad));
}

function longitudCadenaValida(string $nombreCampo, string $valor, int $min, int $max): bool
{
    if (strlen($valor) < $min || strlen($valor) > $max) {
        $_SESSION["err_$nombreCampo"] = "*** Error, se esperaban entre $min y $max caracteres";
        return false;
    }
    return true;
}

function tipoValido(string $tipo): bool
{
    global $misTipos;
    if (!in_array($tipo, $misTipos)) {
        $_SESSION['err_tipo'] = "*** Error, tipo no seleccionado o inválido";
        return false;
    }
    return true;
}

function precioValido(float $precio): bool
{
    if ($precio < 1 || $precio > 9999.99) {
        $_SESSION['err_precio'] = "*** Error, se esperaba una cantidad entre 1 y 9999.99";
        return false;
    }
    return true;
}

function disponibleValido(string $disponible): bool
{
    if (!in_array($disponible, ['SI', 'NO'])) {
        $_SESSION['err_disponible'] = "*** Error, disponible no seleccionado o inválido";
        return false;
    }
    return true;
}

// Al crear se llama sin $id. Al editar se pasa el $id para no contar el propio equipo
function existeNombre(mysqli $llave, string $nombre, $id = null): bool
{
    $q = ($id == null) ? "select id from equipos where nombre=?" :
        "select id from equipos where nombre=? AND id != ?";
    $stmt = mysqli_prepare($llave, $q);
    if ($stmt) {
        ($id == null) ? mysqli_stmt_bind_param($stmt, 's', $nombre) :
            mysqli_stmt_bind_param($stmt, 'si', $nombre, $id);
        mysqli_stmt_execute($stmt);
        // para poder contar las filas hay que guardar antes el resultado
        mysqli_stmt_store_result($stmt);
        $filas = mysqli_stmt_num_rows($stmt); // será 1 o 0
        mysqli_stmt_close($stmt);
        if ($filas == 1) {
            $_SESSION['err_nombre'] = "*** Error, $nombre ya está registrado";
            return true;
        }
    }
    return false;
}

function loginValido(mysqli $llave, string $email, string $password): bool
{
    $q = "select password from usuarios where email=?";
    $stmt = mysqli_prepare($llave, $q);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $passwordHasheada);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        // si el email no existe, $passwordHasheada viene vacía
        if ($passwordHasheada && password_verify($password, $passwordHasheada)) {
            return true;
        }
    }
    // el mismo mensaje en los dos casos, para no dar pistas de qué ha fallado
    $_SESSION['err_login'] = "*** Error, email o contraseña incorrectos";
    return false;
}

function pintarError(string $nombreError)
{
    if (isset($_SESSION[$nombreError])) {
        echo "<p class='italic text-sm text-red-600'>{$_SESSION[$nombreError]}</p>";
        unset($_SESSION[$nombreError]);
    }
}
