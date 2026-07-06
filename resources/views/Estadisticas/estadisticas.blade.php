@extends('Plantilla.plantilla')

@section('content')
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">

        <div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-6">
            <p class="text-zinc-400">Citas de hoy</p>
            <h2 class="text-5xl font-bold text-amber-400 mt-2">28</h2>
            <p class="text-green-400 mt-3">▲ +12% respecto a ayer</p>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-6">
            <p class="text-zinc-400">Clientes atendidos</p>
            <h2 class="text-5xl font-bold text-amber-400 mt-2">185</h2>
            <p class="text-zinc-500 mt-3">Este mes</p>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-6">
            <p class="text-zinc-400">Barbero destacado</p>
            <h2 class="text-3xl font-bold text-white mt-2">Carlos</h2>
            <p class="text-amber-400 mt-3">★★★★★ 4.9</p>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-6">
            <p class="text-zinc-400">Ingresos del día</p>
            <h2 class="text-5xl font-bold text-amber-400 mt-2">$4,250</h2>
            <p class="text-green-400 mt-3">▲ +8%</p>
        </div>

    </div>

    <div class="grid lg:grid-cols-2 gap-8">
        <div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-8">

            <h3 class="text-2xl font-bold text-white mb-6">
                Barberos con más citas
            </h3>

            <div class="space-y-6">

                <div>
                    <div class="flex justify-between mb-2">
                        <span>Carlos</span>
                        <span>95%</span>
                    </div>

                    <div class="w-full bg-zinc-800 rounded-full h-3">
                        <div class="bg-amber-400 h-3 rounded-full w-[95%]"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between mb-2">
                        <span>Fernando</span>
                        <span>82%</span>
                    </div>

                    <div class="w-full bg-zinc-800 rounded-full h-3">
                        <div class="bg-amber-400 h-3 rounded-full w-[82%]"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between mb-2">
                        <span>Ricardo</span>
                        <span>75%</span>
                    </div>

                    <div class="w-full bg-zinc-800 rounded-full h-3">
                        <div class="bg-amber-400 h-3 rounded-full w-[75%]"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between mb-2">
                        <span>Miguel</span>
                        <span>63%</span>
                    </div>

                    <div class="w-full bg-zinc-800 rounded-full h-3">
                        <div class="bg-amber-400 h-3 rounded-full w-[63%]"></div>
                    </div>
                </div>

            </div>

        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-8">

            <h3 class="text-2xl font-bold text-white mb-6">
                Mejor valorados
            </h3>

            <table class="w-full">

                <thead class="text-zinc-400 border-b border-zinc-700">
                    <tr>
                        <th class="text-left py-3">Barbero</th>
                        <th class="text-center">⭐</th>
                        <th class="text-right">Opiniones</th>
                    </tr>
                </thead>

                <tbody>

                    <tr class="border-b border-zinc-800">
                        <td class="py-4">Carlos</td>
                        <td class="text-center text-amber-400">4.9</td>
                        <td class="text-right">325</td>
                    </tr>

                    <tr class="border-b border-zinc-800">
                        <td class="py-4">Fernando</td>
                        <td class="text-center text-amber-400">4.8</td>
                        <td class="text-right">281</td>
                    </tr>

                    <tr class="border-b border-zinc-800">
                        <td class="py-4">Ricardo</td>
                        <td class="text-center text-amber-400">4.7</td>
                        <td class="text-right">243</td>
                    </tr>

                    <tr>
                        <td class="py-4">Miguel</td>
                        <td class="text-center text-amber-400">4.6</td>
                        <td class="text-right">210</td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>
@endsection
