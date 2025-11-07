@extends('layouts.app')

@section('title', 'DriveHub - Inicio')

@section('content')
    <!-- Imágenes decorativas -->
    <img class="hidden md:block w-24 md:w-32 lg:w-36 h-40 md:h-48 lg:h-56 absolute top-[65%] right-[10%] md:right-[10%] lg:right-[3%] opacity-70" src="{{ asset('images/Gr.webp') }}" />
    <img class="hidden md:block w-24 md:w-28 lg:w-32 h-40 md:h-48 lg:h-56 absolute top-[65%] left-[10%] md:left-[8%] lg:left-[10%] opacity-70" src="{{ asset('images/Lambo.jpg') }}" />
    <img class="hidden lg:block w-40 lg:w-52 h-24 lg:h-36 absolute top-[28%] right-0 lg:right-20 opacity-70" src="{{ asset('images/mclaren.webp') }}" />
    <img class="hidden lg:block w-40 lg:w-60 h-48 lg:h-64 absolute top-[28%] left-0 opacity-70" src="{{ asset('images/MB.jpg') }}" />

    <!-- Contenido principal -->
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 md:py-12 lg:py-16">
        <div class="max-w-4xl mx-auto">
            <!-- Título -->
            <h2 class="text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-['Impact'] text-gray-700 mb-6 md:mb-8">Bienvenido a DriveHub</h2>

            <!-- Descripción -->
            <div class="bg-neutral-700 rounded-lg p-6 md:p-8 lg:p-10">
                <p class="text-base md:text-lg lg:text-xl xl:text-2xl font-['Inika'] text-white leading-relaxed space-y-4">
                    En DriveHub puedes encontrar cualquier dato interesante sobre el automotor en los últimos años o en las últimas décadas.
                    <br/><br/>
                    Ya sean historias interesantes de los autos, compañías o incluso corredores conocidos en el ámbito de las carreras (legales o ilegales).
                    <br/><br/>
                    Podrás disfrutar de bastante contenido en un futuro; por el momento solo será algo simple pero interesante a la vez. Créeme, estarás horas leyendo historias fascinantes sobre este mundo.
                </p>
            </div>
        </div>
    </div>
@endsection
