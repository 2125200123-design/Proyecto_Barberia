@extends('Plantilla.plantilla')

@section('content')

<div class="max-w-5xl mx-auto">

    <div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-10">

        <h2 class="text-4xl font-bold text-amber-400 mb-2">
            Agendar Cita
        </h2>

        <p class="text-zinc-400 mb-10">
            Completa la siguiente información para reservar una cita.
        </p>

        <form action="#" method="POST">

            @csrf

            <div class="grid md:grid-cols-2 gap-6">

                <!-- Nombre -->
                <div>
                    <label class="block mb-2 text-zinc-300">
                        Nombre del cliente
                    </label>

                    <input type="text"
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                        placeholder="Ingrese el nombre">
                </div>

                <!-- Teléfono -->
                <div>
                    <label class="block mb-2 text-zinc-300">
                        Teléfono
                    </label>

                    <input type="text"
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                        placeholder="Número telefónico">
                </div>

                <!-- Fecha -->
                <div>
                    <label class="block mb-2 text-zinc-300">
                        Fecha
                    </label>

                    <input type="date"
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none">
                </div>

                <!-- Hora -->
                <div>
                    <label class="block mb-2 text-zinc-300">
                        Hora
                    </label>

                    <input type="time"
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none">
                </div>

                <!-- Barbero -->
                <div>
                    <label class="block mb-2 text-zinc-300">
                        Barbero
                    </label>

                    <select
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none">
                        <option>Seleccione un barbero</option>
                        <option>Carlos</option>
                        <option>Fernando</option>
                        <option>Ricardo</option>
                        <option>Miguel</option>
                    </select>
                </div>

                <!-- Corte -->
                <div>
                    <label class="block mb-2 text-zinc-300">
                        Tipo de corte
                    </label>

                    <select
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none">
                        <option>Seleccione un corte</option>
                        <option>Mid Fade</option>
                        <option>Low Fade</option>
                        <option>French Crop</option>
                        <option>Taper Fade</option>
                        <option>Pompadour</option>
                        <option>Buzz Cut</option>
                    </select>
                </div>

            </div>

            <!-- Observaciones -->
            <div class="mt-6">
                <label class="block mb-2 text-zinc-300">
                    Observaciones
                </label>

                <textarea rows="4"
                    class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white resize-none focus:border-amber-400 focus:outline-none"
                    placeholder="Alguna indicación para el barbero..."></textarea>
            </div>

            <!-- Botones -->
            <div class="flex justify-end gap-4 mt-10">

                <button type="reset"
                    class="px-8 py-3 rounded-xl border border-zinc-700 text-zinc-300 hover:bg-zinc-800 transition">
                    Limpiar
                </button>

                <button type="submit"
                    class="px-8 py-3 rounded-xl bg-amber-500 text-black font-semibold hover:bg-amber-400 transition">
                    Agendar cita
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
