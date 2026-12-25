<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location:login.php");
    exit;
}
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location:equipos.php");
    exit;
}
require __DIR__ . "/../utils/navegacion.php";
require __DIR__ . "/../utils/datos.php";
require __DIR__ . "/../utils/validaciones.php";
require __DIR__ . "/../bd/conexion.php";

// Nos traemos los datos del equipo para rellenar el formulario
$q = "select nombre, tipo, precio, disponible from equipos where id=?";
$stmt = mysqli_prepare($llave, $q);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $nombre, $tipo, $precio, $disponible);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    if (!$nombre) {
        // no hay ningún equipo con ese id, volvemos al listado
        mysqli_close($llave);
        header("Location:equipos.php");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1.- Recogemos y limpiamos
    $nombre = sanearCampos($_POST['nombre'] ?? "");
    $tipo = sanearCampos($_POST['tipo'] ?? "");
    $precio = (float) ($_POST['precio'] ?? 0);
    $disponible = sanearCampos($_POST['disponible'] ?? "error");

    // 2.- Validamos
    $errores = false;
    if (!longitudCadenaValida('nombre', $nombre, 3, 100)) {
        $errores = true;
    } else {
        // pasamos el id para que no se compare consigo mismo
        if (existeNombre($llave, $nombre, $id)) {
            $errores = true;
        }
    }
    if (!tipoValido($tipo)) {
        $errores = true;
    }
    if (!precioValido($precio)) {
        $errores = true;
    }
    if (!disponibleValido($disponible)) {
        $errores = true;
    }

    // 3.- Si no hay errores actualizamos
    if (!$errores) {
        $q = "update equipos set nombre=?, tipo=?, precio=?, disponible=? where id=?";
        $stmt = mysqli_prepare($llave, $q);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssdsi', $nombre, $tipo, $precio, $disponible, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            mysqli_close($llave);
            $_SESSION['mensaje'] = "Equipo editado";
            header("Location:equipos.php");
            exit;
        }
    }
}
$ckSi = ($disponible == 'SI') ? "checked" : "";
$ckNo = ($disponible == 'NO') ? "checked" : "";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CDN Tailwind css -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- CDN Iconos de FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <title>Editar equipo</title>
</head>

<body class="bg-gray-100 min-h-screen">
    <?php pintarBarra(); ?>
    <div class="max-w-3xl mx-auto px-6 pb-10">

        <!-- Cabecera -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Editar equipo</h1>
            <p class="text-sm text-gray-500 mt-1">Modifica los datos del equipo.</p>
        </div>

        <!-- Formulario -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <form action="editar.php?id=<?= $id ?>" method="POST" class="space-y-6">

                <!-- Nombre -->
                <div>
                    <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">Nombre</label>
                    <input type="text" name="nombre" id="nombre" value="<?= $nombre ?>"
                        placeholder="Ej. Portátil Lenovo ThinkPad E14"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                    <?php pintarError('err_nombre'); ?>
                </div>

                <!-- Tipo -->
                <div>
                    <label for="tipo" class="block text-sm font-semibold text-gray-700 mb-2">Tipo</label>
                    <select name="tipo" id="tipo"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                        <option value="">Selecciona un tipo</option>
                        <?php foreach ($tipos as $k => $v):
                            $seleccionado = ($k == $tipo) ? "selected" : "";
                        ?>
                            <option <?= $seleccionado ?>><?= $k ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php pintarError('err_tipo'); ?>
                </div>

                <!-- Precio -->
                <div>
                    <label for="precio" class="block text-sm font-semibold text-gray-700 mb-2">Precio (€)</label>
                    <input type="number" step="0.01" name="precio" id="precio" value="<?= $precio ?>"
                        placeholder="Ej. 749.99"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                    <?php pintarError('err_precio'); ?>
                </div>

                <!-- Disponible -->
                <div>
                    <span class="block text-sm font-semibold text-gray-700 mb-3">Disponible</span>
                    <div class="flex items-center gap-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="disponible" value="SI" <?= $ckSi ?> class="w-4 h-4">
                            <span class="text-sm text-gray-700">Sí</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="disponible" value="NO" <?= $ckNo ?> class="w-4 h-4">
                            <span class="text-sm text-gray-700">No</span>
                        </label>
                    </div>
                    <?php pintarError('err_disponible'); ?>
                </div>

                <!-- Botones -->
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="equipos.php"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 font-medium text-sm transition">
                        <i class="fa-solid fa-xmark"></i>
                        Cancelar
                    </a>
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white font-medium text-sm shadow transition">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Guardar
                    </button>
                </div>

            </form>
        </div>

    </div>
</body>

</html>
