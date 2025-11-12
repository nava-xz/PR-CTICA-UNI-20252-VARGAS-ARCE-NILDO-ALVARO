<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Iniciar Sesión | UNI</title>
  @vite('resources/css/app.css')
</head>
<body class="min-h-screen    flex items-center justify-center relative">

  <!-- Fondo con imagen -->
  <div class="absolute inset-0 -z-10">
    <img src="{{ asset('img/fondo-uni.png') }}" alt="Fondo" class="w-full h-full object-cover opacity-40" />
    <div class="absolute inset-0 bg-blue-900/60"></div>
  </div>

  <!-- Contenedor de login con color sólido y sin transparencia -->
  <div class="relative z-10 bg-blue-300 rounded-xl shadow-2xl p-6  border">
    <!-- Encabezado -->
    <div class="text-center mb-8">
      <img src="{{ asset('img/logo1.png') }}" alt="Logo UNI" class="mx-auto mb-2" style="max-width: 90px; height: auto;" />
      <h1 class="text-sm font-bold text-blue-900 leading-tight">
        UNIVERSIDAD NACIONAL DE INGENIERÍA
      </h1>
      <p class="text-xs text-blue-800">Facultad de Ingeniería Mecánica</p>
      <p class="text-[11px] text-blue-700 mt-1 leading-snug">
        Sistema de Planificación de Recursos Académicos y Empresariales
      </p>
    </div>

    <!-- Formulario -->
    <form method="POST" action="{{ route('login') }}" class="space-y-3">
      @csrf

      <!-- Usuario -->
      <div>
        <input
          type="text"
          name="email"
          placeholder="Usuario"
          value="{{ old('email') }}"
          required
          class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-800 placeholder-gray-500 focus:ring-2 focus:ring-blue-400 outline-none"
        />
        @error('email')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      <!-- Contraseña -->
      <div>
        <input
          type="password"
          name="password"
          placeholder="Contraseña"
          required
          class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-800 placeholder-gray-500 focus:ring-2 focus:ring-blue-400 outline-none"
        />
        @error('password')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      <!-- Botón -->
      <button
        type="submit"
        class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2 rounded-md text-sm transition hover:scale-105 shadow-md"
      >
         Iniciar Sesión
      </button>

      <!-- Enlaces -->
      <div class="text-center text-[11px] text-blue-800 mt-2 space-y-1">
        @if (Route::has('password.request'))
        <a href="{{ route('password.request') }}" class="underline hover:text-blue-900">
          ¿Olvidó su contraseña?
        </a><br />
        @endif
        <a href="#" class="hover:text-blue-900"> Ver Comunicados</a>
      </div>
    </form>
  </div>

</body>
</html>
