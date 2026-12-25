<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location:login.php");
    exit;
}
require __DIR__ . "/../utils/navegacion.php";
require __DIR__ . "/../utils/datos.php";
require __DIR__ . "/../bd/conexion.php";

$q = "select * from equipos order by id desc";
$equipos = mysqli_query($llave, $q);
mysqli_close($llave);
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
    <!-- CDN Sweetalert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Equipos</title>
</head>

<body class="bg-gray-100 min-h-screen">
    <?php pintarBarra(); ?>
    <div class="max-w-7xl mx-auto px-6 pb-10">

        <!-- Cabecera -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Gestión de equipos</h1>
                <p class="text-sm text-gray-500 mt-1">Administra el material informático.</p>
            </div>
            <a href="crear.php"
                class="inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700 text-white font-medium px-4 py-2.5 rounded-lg shadow transition">
                <i class="fa-solid fa-plus"></i>
                Añadir equipo
            </a>
        </div>

        <!-- Tabla -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">

                <thead class="text-xs uppercase bg-gray-50 text-gray-700 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Nombre</th>
                        <th class="px-6 py-4">Tipo</th>
                        <th class="px-6 py-4">Precio</th>
                        <th class="px-6 py-4 text-center">Disponible</th>
                        <th class="px-6 py-4 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($equipos as $item):
                        $color = ($item['disponible'] == 'SI') ? "bg-green-100 text-green-700" : "bg-red-100 text-red-700";
                        $icono = ($item['disponible'] == 'SI') ? "fa-circle-check" : "fa-circle-xmark";
                    ?>
                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-6 py-4 font-medium text-gray-900"><?= $item['id'] ?></td>

                            <td class="px-6 py-4 font-semibold text-gray-800"><?= $item['nombre'] ?></td>

                            <td class="px-6 py-4">
                                <span class="<?= "bg-[" . $tipos[$item['tipo']] . "]" ?> text-white px-3 py-1 rounded-full text-xs font-medium">
                                    <?= $item['tipo'] ?>
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap"><?= $item['precio'] ?> €</td>

                            <td class="px-6 py-4 text-center">
                                <span class="<?= $color ?> inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium">
                                    <i class="fa-solid <?= $icono ?>"></i>
                                    <?= $item['disponible'] ?>
                                </span>
                            </td>

                            <!-- Editar va por GET y borrar por POST -->
                            <td class="px-6 py-4">
                                <form action="borrar.php" method="POST" class="flex justify-center items-center gap-3">
                                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                    <a href="editar.php?id=<?= $item['id'] ?>" title="Editar"
                                        class="text-blue-600 hover:text-blue-800 transition">
                                        <i class="fa-solid fa-pen-to-square text-lg"></i>
                                    </a>
                                    <button type="submit" title="Borrar" onclick="return confirm('¿Desea borrar el equipo?')"
                                        class="text-red-500 hover:text-red-700 transition">
                                        <i class="fa-solid fa-trash text-lg"></i>
                                    </button>
                                </form>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
    <?php
    if (isset($_SESSION['mensaje'])) {
        echo <<< TXT
        <script>
            Swal.fire({
                position: "top-end",
                icon: "success",
                title: "{$_SESSION['mensaje']}",
                showConfirmButton: false,
                timer: 1500
            });
        </script>
        TXT;
        unset($_SESSION['mensaje']);
    }
    ?>
</body>

</html>
