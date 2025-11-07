@extends('layouts.app')

@section('title', 'JDM')

@section('content')

<div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8 lg:gap-10">

  <!-- Tarjeta 1 -->
  <div class="flex flex-col gap-4 md:gap-6">
    <div class="bg-neutral-700 rounded-lg p-6 md:p-8">
      <p class="text-base md:text-lg lg:text-xl font-['Inika'] text-white leading-relaxed">
        <span class="font-bold text-purple-300">El pacto de los 280 HP en Japón</span><br><br>
        Fue un acuerdo voluntario entre los fabricantes japoneses (Toyota, Nissan, Honda, Mitsubishi, Subaru, Mazda, etc.) 
        para limitar la potencia máxima declarada de los autos a 280 caballos de fuerza (unos 276 HP). 
        El objetivo era evitar una "guerra de potencia" y mejorar la seguridad vial en Japón.
      </p>
    </div>
    <img class="w-full h-48 md:h-56 lg:h-64 object-cover rounded-lg" src="{{ asset('images/280.jpg') }}" alt="280 HP">
  </div>

  <!-- Tarjeta 2 -->
  <div class="flex flex-col gap-4 md:gap-6">
    <img class="w-full h-48 md:h-56 lg:h-64 object-cover rounded-lg" src="{{ asset('images/mazda.jpg') }}" alt="Mazda 787B">
    <div class="bg-neutral-700 rounded-lg p-6 md:p-8">
      <p class="text-base md:text-lg lg:text-xl font-['Inika'] text-white leading-relaxed">
        <span class="font-bold text-purple-300">Mazda 787B – Le Mans 1991</span>
        <br/><br/>
        En 1991, el Mazda 787B ganó las 24 Horas de Le Mans, siendo el primer y único auto japonés con motor rotativo 
        en lograrlo. Su triunfo fue tan grande que la FIA prohibió los motores rotativos después de esa victoria, 
        convirtiéndolo en una leyenda del automovilismo.
      </p>
    </div>
  </div>

  <!-- Tarjeta 3 -->
  <div class="flex flex-col gap-4 md:gap-6">
    <div class="bg-neutral-700 rounded-lg p-6 md:p-8">
      <p class="text-base md:text-lg lg:text-xl font-['Inika'] text-white leading-relaxed">
        <span class="font-bold text-purple-300">Smokey Nagata</span>
        <br/><br/>
        Smokey Nagata es un famoso preparador japonés y fundador de Top Secret, conocido por sus autos de altísima velocidad.
        Se hizo leyenda cuando llevó un Toyota Supra modificado a más de 300 km/h en una autopista del Reino Unido, 
        lo que le costó su arresto pero también lo convirtió en ícono del tuning japonés.
      </p>
    </div>
    <img class="w-full h-48 md:h-56 lg:h-64 object-cover rounded-lg" src="{{ asset('images/smokey-nagata.webp') }}" alt="Smokey Nagata">
  </div>

  <!-- Tarjeta 4 -->
  <div class="flex flex-col gap-4 md:gap-6">
    <img class="w-full h-48 md:h-56 lg:h-64 object-cover rounded-lg" src="{{ asset('images/R32.webp') }}" alt="R32">
    <div class="bg-neutral-700 rounded-lg p-6 md:p-8">
      <p class="text-base md:text-lg lg:text-xl font-['Inika'] text-white leading-relaxed">
        <span class="font-bold text-purple-300">R32 “Godzilla”</span>
        <br/><br/>
        El Nissan Skyline GT-R R32 (1989) ganó el apodo “Godzilla” por su dominio total en las pistas, 
        especialmente en el campeonato japonés de turismos (JTCC). Su motor RB26DETT y su tracción total ATTESA E-TS lo hicieron un monstruo 
        tecnológico que aplastaba a todos sus rivales.
      </p>
    </div>
  </div>

  <!-- Tarjeta 5 -->
  <div class="flex flex-col gap-4 md:gap-6">
    <div class="bg-neutral-700 rounded-lg p-6 md:p-8">
      <p class="text-base md:text-lg lg:text-xl font-['Inika'] text-white leading-relaxed">
        <span class="font-bold text-purple-300">Creación del NSX</span>
        <br/><br/>
        El Honda NSX (1990) fue creado para demostrar que un superdeportivo podía ser rápido, 
        confiable y fácil de conducir. Fue desarrollado con ayuda de Ayrton Senna, y su chasis de aluminio marcó 
        un antes y un después en la ingeniería japonesa.
      </p>
    </div>
    <img class="w-full h-48 md:h-56 lg:h-64 object-cover rounded-lg" src="{{ asset('images/nsx.webp') }}" alt="NSX">
  </div>

  <!-- Tarjeta 6 -->
  <div class="flex flex-col gap-4 md:gap-6">
    <img class="w-full h-48 md:h-56 lg:h-64 object-cover rounded-lg" src="{{ asset('images/LFA.webp') }}" alt="Lexus LFA">
    <div class="bg-neutral-700 rounded-lg p-6 md:p-8">
      <p class="text-base md:text-lg lg:text-xl font-['Inika'] text-white leading-relaxed">
        <span class="font-bold text-purple-300">Creación del Lexus LFA</span>
        <br/><br/>
        El Lexus LFA (2010) fue el proyecto secreto de Toyota para crear el superdeportivo perfecto. 
        Tardó casi 10 años en desarrollarse, con un motor V10 de 4.8L que sonaba como un Fórmula 1 y una 
        carrocería de fibra de carbono. Solo se fabricaron 500 unidades, convirtiéndolo en una joya de la ingeniería 
        japonesa.
      </p>
    </div>
  </div>

</div>

@endsection
