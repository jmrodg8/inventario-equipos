<?php
session_start();
require __DIR__ . "/../utils/datos.php";
require __DIR__ . "/../utils/validaciones.php";
require __DIR__ . "/../bd/conexion.php";

$email = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanearCampos($_POST['email'] ?? "");
    // la contraseña no se sanea: ni se pinta ni se guarda, solo se compara con el hash
    $password = $_POST['password'] ?? "";
    if (loginValido($llave, $email, $password)) {
        session_regenerate_id(true);
        $_SESSION['email'] = $email;
        header("Location:equipos.php");
        exit;
    }
}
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
    <title>Acceso</title>
</head>

<body class="min-h-screen flex items-center justify-center bg-slate-900 p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">

        <!-- Cabecera -->
        <div class="text-center mb-8">
            <i class="fa-solid fa-computer text-4xl text-teal-600 mb-4"></i>
            <h1 class="text-2xl font-bold text-gray-800">Inventario de equipos</h1>
            <p class="text-gray-500 mt-2">Inicia sesión en tu cuenta</p>
        </div>

        <!-- Formulario -->
        <form action="login.php" method="POST" class="space-y-6">
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Correo electrónico</label>
                <input type="email" id="email" name="email" value="<?= $email ?>" placeholder="nombre@ejemplo.com"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
            </div>
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="Introduce tu contraseña"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
            </div>
            <?php pintarError('err_login'); ?>
            <button type="submit"
                class="w-full bg-teal-600 hover:bg-teal-700 text-white font-semibold py-3 rounded-lg transition">
                <i class="fa-solid fa-right-to-bracket"></i>
                Iniciar sesión
            </button>
        </form>

    </div>
</body>

</html>
