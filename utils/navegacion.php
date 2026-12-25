<?php
function pintarBarra()
{
    echo <<< TXT
    <nav class="bg-slate-900 text-white shadow-lg mb-8">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-4">

            <!-- Título -->
            <a href="equipos.php" class="flex items-center gap-3">
                <i class="fa-solid fa-computer text-2xl text-teal-400"></i>
                <span class="text-xl font-bold tracking-wide">Inventario de equipos</span>
            </a>

            <!-- Usuario y salir -->
            <div class="flex items-center gap-5">
                <div class="flex items-center gap-2 text-slate-300">
                    <i class="fa-solid fa-circle-user text-xl"></i>
                    <span class="text-sm font-medium">{$_SESSION['email']}</span>
                </div>
                <a href="cerrar.php"
                    class="flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Salir
                </a>
            </div>

        </div>
    </nav>
    TXT;
}
