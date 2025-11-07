<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title')</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white">
  <div class="min-h-screen w-full relative">

    <!-- HEADER (se reutiliza en todas las vistas) -->
    <div class="w-full bg-black py-4 md:py-6 lg:py-8">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between">

        <!-- Logo -->
        <a href="{{ url('/revista') }}" class="mb-4 md:mb-0">
          <img src="{{ asset('images/Logo.png') }}" alt="Logo DriveHub" class="w-40 md:w-48 lg:w-52 h-auto">
        </a>

        <!-- Botones de navegación -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-2 md:gap-3">
          <a href="{{ url('/jdm') }}" class="bg-purple-200 border-2 border-violet-700 rounded-3xl py-0.5 md:py-1 px-2 md:px-3 text-black text-lg md:text-xl lg:text-2xl font-['Impact'] hover:bg-purple-300 transition text-center">
            JDM
            </a>
            <a href="{{ url('/muscle') }}" class="bg-purple-200 border-2 border-violet-700 rounded-3xl py-0.5 md:py-1 px-2 md:px-3 text-black text-lg md:text-xl lg:text-2xl font-['Impact'] hover:bg-purple-300 transition text-center">
            Muscle
            </a>
            <a href="#" class="bg-purple-200 border-2 border-violet-700 rounded-3xl py-0.5 md:py-1 px-2 md:px-3 text-black text-sm md:text-lg lg:text-xl font-['Impact'] hover:bg-purple-300 transition text-center">
            <div>Germany</div>
            <div class="text-[7px] md:text-[9px]">(In Progress)</div>
            </a>
            <a href="#" class="bg-purple-200 border-2 border-violet-700 rounded-3xl py-0.5 md:py-1 px-2 md:px-3 text-black text-sm md:text-lg lg:text-xl font-['Impact'] hover:bg-purple-300 transition text-center">
            <div>Trucks</div>
            <div class="text-[7px] md:text-[9px]">(In Progress)</div>
            </a>
        </div>

      </div>
    </div>

    <!-- AQUI VA EL CONTENIDO DE CADA PÁGINA -->
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 md:py-12 lg:py-16">
      @yield('content')
    </div>

  </div>

  <!-- Estilo rápido pa recompartir botones -->
  <style>
    .nav-btn {
      @apply bg-purple-200 border-2 border-violet-700 rounded-3xl py-0.5 md:py-1 px-2 md:px-3 text-black text-lg md:text-xl lg:text-2xl font-['Impact'] hover:bg-purple-300 transition text-center;
    }
  </style>

</body>
</html>
