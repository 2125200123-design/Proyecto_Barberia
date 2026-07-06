<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#0b0b0b] text-white min-h-screen">

    <header class="border-b border-zinc-800 bg-[#111111]">
        <div class="max-w-7xl mx-auto px-8 py-5 flex items-center justify-between">

            <div class="flex items-center gap-4">

                <div class="w-12 h-12 rounded-xl bg-amber-500 flex items-center justify-center font-bold text-black">
                    DK
                </div>

                <div>
                    <h1 class="tracking-[6px] text-sm text-zinc-300 uppercase">
                        DOS KRANEOS STUDIO
                    </h1>
                </div>

            </div>

            <nav class="flex gap-4">

                <a href="/inicio"
                    class="px-6 py-3 rounded-full bg-zinc-900 border border-zinc-700 hover:bg-amber-500 hover:text-black transition">
                    Inicio
                </a>

                <a href="/estadisticas"
                    class="px-6 py-3 rounded-full bg-zinc-900 border border-zinc-700 hover:bg-amber-500 hover:text-black transition">
                    Estadisticas
                </a>

                <a href="/citas"
                    class="px-6 py-3 rounded-full bg-zinc-900 border border-zinc-700 hover:bg-amber-500 hover:text-black transition">
                    Agendar Citas
                </a>

                <a href="#"
                    class="px-6 py-3 rounded-full bg-zinc-900 border border-zinc-700 hover:bg-amber-500 hover:text-black transition">
                    Productos
                </a>

                <a href="#"
                    class="px-6 py-3 rounded-full bg-zinc-900 border border-zinc-700 hover:bg-amber-500 hover:text-black transition">
                    Gestionar citas
                </a>

                <a href="#"
                    class="px-6 py-3 rounded-full bg-zinc-900 border border-zinc-700 hover:bg-amber-500 hover:text-black transition">
                    Pagos
                </a>


            </nav>

        </div>
    </header>

    <main class="max-w-7xl mx-auto p-8">

        <section class="mt-10 rounded-3xl border border-zinc-800 bg-[#121212] p-8">

            @yield('content')

        </section>

    </main>

</body>

</html>
