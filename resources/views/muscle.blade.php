@extends('layouts.app')

@section('title', 'Muscle')

@section('content')

<div class="max-w-6xl mx-auto">
    <!-- Grid de contenido -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8 lg:gap-10">

        <!-- Tarjeta 1 -->
        <div class="flex flex-col gap-4 md:gap-6">
            <div class="bg-neutral-700 rounded-lg p-6 md:p-8">
                <p class="text-base md:text-lg lg:text-xl font-['Inika'] text-white leading-relaxed">
                    <span class="font-bold text-purple-300">Ford vs Ferrari (1960)</span>
                    <br/><br/>
                    Después de que Enzo Ferrari rechazara una oferta de compra de Ford, Henry Ford II juró venganza y
                    ordenó construir un auto capaz de vencer a Ferrari en Le Mans. Así nació el Ford GT40,
                    que ganó 4 veces seguidas (1966–1969).
                </p>
            </div>
            <img class="w-full h-48 md:h-56 lg:h-64 object-cover rounded-lg" src="{{ asset('images/fvf.jpg') }}">
        </div>

        <!-- Tarjeta 2 -->
        <div class="flex flex-col gap-4 md:gap-6">
            <img class="w-full h-48 md:h-56 lg:h-64 object-cover rounded-lg" src="{{ asset('images/Muscle.jpg') }}">
            <div class="bg-neutral-700 rounded-lg p-6 md:p-8">
                <p class="text-base md:text-lg lg:text-xl font-['Inika'] text-white leading-relaxed">
                    <span class="font-bold text-purple-300">El fenómeno del Muscle Car (Finales de los 60s)</span>
                    <br/><br/>
                    La guerra de potencia en EE.UU. dio vida a leyendas como:
                    <br/><br/>
                    Ford Mustang<br/>
                    Dodge Charger<br/>
                    Chevrolet Camaro<br/>
                    Plymouth Barracuda<br/>
                    <br/>
                    Autos potentes, baratos y con alma de rebeldía.
                </p>
            </div>
        </div>

        <!-- Tarjeta 3 -->
        <div class="flex flex-col gap-4 md:gap-6">
            <div class="bg-neutral-700 rounded-lg p-6 md:p-8">
                <p class="text-base md:text-lg lg:text-xl font-['Inika'] text-white leading-relaxed">
                    <span class="font-bold text-purple-300">Shelby Cobra</span>
                    <br/><br/>
                    En los 60, Carroll Shelby tomó un AC británico y le metió un motor Ford V8 enorme. Así nació el Shelby Cobra, un auto tan brutal que dominó las pistas y se volvió símbolo del poder estadounidense en el automovilismo.
                </p>
            </div>
            <img class="w-full h-48 md:h-56 lg:h-64 object-cover rounded-lg" src="{{ asset('images/shelby.webp') }}">
        </div>

        <!-- Tarjeta 4 -->
        <div class="flex flex-col gap-4 md:gap-6">
            <img class="w-full h-48 md:h-56 lg:h-64 object-cover rounded-lg" src="{{ asset('images/Challenger.webp') }}">
            <div class="bg-neutral-700 rounded-lg p-6 md:p-8">
                <p class="text-base md:text-lg lg:text-xl font-['Inika'] text-white leading-relaxed">
                    <span class="font-bold text-purple-300">Dodge Challenger</span>
                    <br/><br/>
                    El Dodge Challenger nació en 1970 como respuesta a la guerra de los muscle cars. Con motores enormes como el Hemi 426, se convirtió en símbolo de poder, rebeldía y velocidad en la era dorada del músculo americano.
                </p>
            </div>
        </div>

        <!-- Tarjeta 5 -->
        <div class="flex flex-col gap-4 md:gap-6">
            <div class="bg-neutral-700 rounded-lg p-6 md:p-8">
                <p class="text-base md:text-lg lg:text-xl font-['Inika'] text-white leading-relaxed">
                    <span class="font-bold text-purple-300">Chevrolet Corvette</span>
                    <br/><br/>
                    Desde 1953, el Corvette es el deportivo americano por excelencia. Ligero, potente y elegante, ha evolucionado desde los V8 clásicos hasta el C8 de motor central, manteniendo su espíritu: un auto nacido para desafiar a Europa.
                </p>
            </div>
            <img class="w-full h-48 md:h-56 lg:h-64 object-cover rounded-lg" src="{{ asset('images/corvette.webp') }}">
        </div>

    </div>
</div>

@endsection
