@extends('Plantilla.plantilla')

@section('content')
    <div class="mb-10 rounded-3xl overflow-hidden border border-zinc-800 relative">

        <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=1600&q=80"
            class="w-full h-[450px] object-cover">

        <div class="absolute inset-0 bg-black/60 flex items-center">

            <div class="max-w-xl ml-10">

                <p class="uppercase tracking-[8px] text-amber-400 text-sm mb-4">
                    BARBERÍA PREMIUM
                </p>

                <h2 class="text-6xl font-bold text-white mb-5">
                    Cortes Modernos
                </h2>

                <div class="w-24 h-1 bg-amber-400 mb-6 rounded-full"></div>

                <p class="text-xl text-zinc-300">
                    Descubre los estilos más solicitados y encuentra el corte perfecto para ti.
                </p>

            </div>

        </div>

    </div>

    <h2 class="text-3xl font-bold text-amber-400 mb-2">
        Cortes Populares
    </h2>

    <p class="text-zinc-400 mb-8">
        Inspírate con algunos de nuestros trabajos más destacados.
    </p>

    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6">

        <div
            class="bg-zinc-900 rounded-3xl overflow-hidden border border-zinc-800 hover:border-amber-500 transition duration-300">

            <img src="{{ asset('img/Mid Fade.png') }}" class="w-full h-[300px] object-cover">

            <div class="p-5">

                <h3 class="text-2xl font-bold text-white">
                    Mid Fade
                </h3>

                <p class="text-zinc-400 mt-3">
                    Degradado medio con acabado limpio y un estilo moderno.
                </p>

            </div>

        </div>

        <div
            class="bg-zinc-900 rounded-3xl overflow-hidden border border-zinc-800 hover:border-amber-500 transition duration-300">

            <img src="{{ asset('img/French Crop.png') }}" class="w-full h-[300px] object-cover">

            <div class="p-5">

                <h3 class="text-2xl font-bold text-white">
                    French Crop
                </h3>

                <p class="text-zinc-400 mt-3">
                    Flequillo corto con textura y laterales degradados.
                </p>

            </div>

        </div>

        <div
            class="bg-zinc-900 rounded-3xl overflow-hidden border border-zinc-800 hover:border-amber-500 transition duration-300">

            <img src="{{ asset('img/Taper Fade.png') }}" class="w-full h-[300px] object-cover">

            <div class="p-5">

                <h3 class="text-2xl font-bold text-white">
                    Taper Fade
                </h3>

                <p class="text-zinc-400 mt-3">
                    Transición suave que mantiene un aspecto elegante.
                </p>

            </div>

        </div>

        <div
            class="bg-zinc-900 rounded-3xl overflow-hidden border border-zinc-800 hover:border-amber-500 transition duration-300">

            <img src="{{ asset('img/Undercut.png') }}" class="w-full h-[300px] object-cover">

            <div class="p-5">

                <h3 class="text-2xl font-bold text-white">
                    Undercut
                </h3>

                <p class="text-zinc-400 mt-3">
                    Laterales cortos y volumen superior para un estilo juvenil.
                </p>

            </div>

        </div>

    </div>
@endsection
