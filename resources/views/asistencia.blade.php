<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Asistencia Docente</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://kit.fontawesome.com/your-kit-id.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

</head>

<body class="flex bg-white min-h-screen">

  <aside class="w-72 bg-white shadow-lg p-4 rounded-lg">
    <div class="flex items-center gap-4 mb-6">
      <img src="https://yt3.ggpht.com/a/AATXAJwdjjeZpwQGMp3PqNS_0QyzymogbfzmcgYVNpmq=s900-c-k-c0xffffffff-no-rj-mo" alt="Logo UNI EARPFIM" class="w-12 h-12 object-contain" />
      <div>
        <h2 class="text-lg font-bold dark:text-black leading-tight">UNI EARPFIM</h2>
        <p class="text-sm dark:text-black">DOCENTE</p>
      </div>
    </div>

    <button onclick="toggleMenu()" class="w-full flex items-center justify-between p-2 rounded hover:bg-gray-100 font-bold text-left">
      <span class="flex items-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 w-5 h-5" fill="black" viewBox="0 0 24 24">
          <path d="M10 2h4a2 2 0 0 1 2 2v2h4a2 2 0 0 1 2 2v3H2V8a2 2 0 0 1 2-2h4V4a2 2 0 0 1 2-2Zm4 4V4h-4v2h4ZM2 11h20v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-9Z" />
        </svg>
        General
      </span>

      <svg id="arrowIcon" class="w-4 h-4 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
      </svg>
    </button>

    <div id="menuGeneral" class="hidden w-64 bg-gray-200 p-5 rounded-md shadow-md text-sm text-gray-800 space-y-1">
      <a href="#" class="flex items-center p-2 rounded hover:bg-gray-300 font-medium">
        <i class="fas fa-chalkboard mr-2 w-5"></i> Aula virtual FIM
      </a>

      <a href="{{ url('/informacion') }}" class="flex items-center p-2 rounded hover:bg-gray-300 font-medium">
        <i class="fas fa-user mr-2 w-5"></i> Información Docente
      </a>

      <a href="{{ route('dashboard') }}" class="flex items-center p-2 rounded hover:bg-gray-300 font-medium">
        <i class="fas fa-clock mr-2 w-5"></i> Mi Horario de Clases
      </a>


      <a href="#" class="flex items-center p-2 rounded hover:bg-gray-300 font-medium">
        <i class="fas fa-book-open mr-2 w-5"></i> Mis Cursos Asignados
      </a>

      <a href="#" class="flex items-center p-2 rounded hover:bg-gray-300 font-medium">
        <i class="fas fa-users mr-2 w-5"></i> Tutoria Alumnos
      </a>

      <a href="#" class="flex items-center p-2 rounded bg-indigo-200 text-indigo-700 font-bold">
        <i class="fas fa-check-circle mr-2 w-5"></i> Asistencia
      </a>

      <a href="#" class="flex items-center p-2 rounded hover:bg-gray-300 font-medium">
        <i class="fas fa-upload mr-2 w-5"></i> Cargar Notas ORCE
      </a>

      <a href="#" class="flex items-center p-2 rounded hover:bg-gray-300 font-medium">
        <i class="fas fa-book mr-2 w-5"></i> Biblioteca Virtual
      </a>

      <a href="#" class="flex items-center p-2 rounded hover:bg-gray-300 font-medium relative">
        <i class="fas fa-calendar mr-2 w-5"></i> Mi Disponibilidad
      </a>

      <a href="#" class="flex items-center p-2 rounded hover:bg-gray-300 font-medium">
        <i class="fas fa-comment-dots mr-2 w-5"></i> Reclamo del Docente
      </a>

      <a href="#" class="flex items-center p-2 rounded hover:bg-gray-300 font-medium">
        <i class="fas fa-edit mr-2 w-5"></i> Correccion de Notas
      </a>

      <a href="#" class="flex items-center p-2 rounded hover:bg-gray-300 font-medium">
        <i class="fas fa-question-circle mr-2 w-5"></i> Ayuda en Aula
      </a>

      <a href="#" class="flex items-center p-2 rounded hover:bg-gray-300 font-medium">
        <i class="fas fa-graduation-cap mr-2 w-5"></i> Aula Virtual Titulacion
      </a>
    </div>

    <div class="mt-2 space-y-2">
      <button class="w-full flex items-center justify-between p-2 rounded hover:bg-gray-100 font-bold text-left">
        <span class="flex items-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 w-5 h-5" fill="black" viewBox="0 0 24 24">
            <path d="M10 2h4a2 2 0 0 1 2 2v2h4a2 2 0 0 1 2 2v3H2V8a2 2 0 0 1 2-2h4V4a2 2 0 0 1 2-2Zm4 4V4h-4v2h4ZM2 11h20v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-9Z" />
          </svg>
          Administracion
        </span>
        <svg id="arrowIcon" class="w-4 h-4 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
      </button>

      <button class="w-full flex items-center justify-between p-2 rounded hover:bg-gray-100 font-bold text-left">
        <span class="flex items-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 w-5 h-5" fill="black" viewBox="0 0 24 24">
            <path d="M10 2h4a2 2 0 0 1 2 2v2h4a2 2 0 0 1 2 2v3H2V8a2 2 0 0 1 2-2h4V4a2 2 0 0 1 2-2Zm4 4V4h-4v2h4ZM2 11h20v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-9Z" />
          </svg>
          Acreditacion FIM
        </span>
        <svg id="arrowIcon" class="w-4 h-4 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
      </button>

      <button class="w-full flex items-center justify-between p-2 rounded hover:bg-gray-100 font-bold text-left">
        <span class="flex items-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 w-5 h-5" fill="black" viewBox="0 0 24 24">
            <path d="M10 2h4a2 2 0 0 1 2 2v2h4a2 2 0 0 1 2 2v3H2V8a2 2 0 0 1 2-2h4V4a2 2 0 0 1 2-2Zm4 4V4h-4v2h4ZM2 11h20v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-9Z" />
          </svg>
          Virtual
        </span>
        <svg id="arrowIcon" class="w-4 h-4 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
      </button>

      <button class="w-full flex items-center justify-between p-2 rounded hover:bg-gray-100 font-bold text-left">
        <span class="flex items-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 w-5 h-5" fill="black" viewBox="0 0 24 24">
            <path d="M10 2h4a2 2 0 0 1 2 2v2h4a2 2 0 0 1 2 2v3H2V8a2 2 0 0 1 2-2h4V4a2 2 0 0 1 2-2Zm4 4V4h-4v2h4ZM2 11h20v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-9Z" />
          </svg>
          Documentos Academicos
        </span>
        <svg id="arrowIcon" class="w-4 h-4 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
      </button>

      <button class="w-full flex items-center justify-between p-2 rounded hover:bg-gray-100 font-bold text-left">
        <span class="flex items-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 w-5 h-5" fill="black" viewBox="0 0 24 24">
            <path d="M10 2h4a2 2 0 0 1 2 2v2h4a2 2 0 0 1 2 2v3H2V8a2 2 0 0 1 2-2h4V4a2 2 0 0 1 2-2Zm4 4V4h-4v2h4ZM2 11h20v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-9Z" />
          </svg>
          Supervision
        </span>
        <svg id="arrowIcon" class="w-4 h-4 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
      </button>
    </div>
  </aside>

  <main class="flex-1">
    <div class="flex items-center justify-between bg-blue-900 text-white px-6 py-4 shadow-md">
      <div class="flex items-center gap-6">
        <span class="text-2xl font-bold">☰</span>
        <h1 class="text-lg font-semibold">OBREGON RAMOS, MAXIMO</h1>
      </div>
      <span class="text-2xl font-bold">⋮</span>
    </div>

    <div class="max-w-7xl mx-auto p-6">
      <!-- Encabezado -->
      <h1 class="text-2xl font-semibold text-[#007bff] mb-2">Asistencia Docente</h1>
      <p class="text-gray-600 text-sm mb-4">
        Asistencia de clases por día, semana y mes
      </p>

      <!-- Barra de estados -->
      <div class="flex flex-wrap gap-3 mb-6">
        <span class="px-2 py-1 text-sm flex items-center gap-1">Programas
          <span class="w-5 h-5 flex items-center justify-center bg-gray-600 text-white rounded-full text-xs">2</span>
        </span>
        <span class="px-2 py-1 text-sm flex items-center gap-1">Puntuales
          <span class="w-5 h-5 flex items-center justify-center bg-green-400 text-white rounded-full text-xs">53</span>
        </span>
        <span class="px-2 py-1 text-sm flex items-center gap-1">Tardanzas
          <span class="w-5 h-5 flex items-center justify-center bg-yellow-300 text-white rounded-full text-xs">2</span>
        </span>
        <span class="px-2 py-1 text-sm flex items-center gap-1">Inasistencias
          <span class="w-5 h-5 flex items-center justify-center bg-red-400 text-white rounded-full text-xs">0</span>
        </span>
        <span class="px-2 py-1 text-sm flex items-center gap-1">No aplica
          <span class="w-5 h-5 flex items-center justify-center bg-purple-600 text-white rounded-full text-xs">11</span>
        </span>
        <span class="px-2 py-1 text-sm flex items-center gap-1">En proceso
          <span class="w-5 h-5 flex items-center justify-center bg-sky-500 text-white rounded-full text-xs">0</span>
        </span>
        <span class="flex items-center gap-1 text-sm font-bold text-sky-500 ml-auto">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 3C5 3 1.73 7.11 1 10c.73 2.89 4 7 9 7s8.27-4.11 9-7c-.73-2.89-4-7-9-7zm0 12a5 5 0 110-10 5 5 0 010 10zm0-8a3 3 0 100 6 3 3 0 000-6z" />
          </svg>
          <span class="mx-1">|</span>
          Mis asistencias
        </span>
      </div>


      <h1 class="text-lg font-semibold text-[#1089C7] mb-2">Cursos de hoy mier. 16 de jul.</h1>

      <!-- Tabla de cursos -->
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-center border-y border-gray-300 mb-6">
          <thead>
            <tr class="bg-[#e9f6fc] text-[#1089C7] border-b border-gray-300">
              <th class="px-4 py-2 font-medium">N°</th>
              <th class="px-4 py-2 font-medium">CURSO</th>
              <th class="px-4 py-2 font-medium">HR. CLASE</th>
              <th class="px-4 py-2 font-medium">HR. MARCACION</th>
              <th class="px-4 py-2 font-medium">ESTADO</th>
              <th class="px-4 py-2 font-medium">ACCIONES</th>
            </tr>
          </thead>
          <tbody>
            <tr class="bg-gray-200 border-t border-gray-300">
              <td colspan="6" class="px-4 py-3 text-gray-700 text-center">
                No se encontraron registros
              </td>
            </tr>
          </tbody>
        </table>

      </div>

      <!-- Calendario -->
      <div class="p-4">

        <!-- Título -->
        <h1 class="flex items-center text-xl font-semibold text-[#c721c9] mb-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#c721c9] font-bold" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
          </svg>
          Mis Solicitudes
        </h1>

        <!-- Barra de navegación superior -->
        <div class="flex items-center justify-between mb-4 text-sm">

          <!-- IZQUIERDA: < > y Hoy -->
          <div class="flex items-center">
            <!-- Botones < y > -->
            <div class="inline-flex border border-gray-400 rounded shadow-inner overflow-hidden">
              <button class="px-3 py-1 bg-gradient-to-b from-white to-gray-200 border-r-2 border-r-gray-400 text-gray-700 hover:from-gray-100 rounded-l">
                &lt;
              </button>
              <button class="px-3 py-1 bg-gradient-to-b from-white to-gray-200 text-gray-700 hover:from-gray-100 rounded-r">
                &gt;
              </button>
            </div>

            <!-- Hoy separado -->
            <button class="ml-2 px-4 py-1 border border-gray-400 rounded shadow-inner bg-gradient-to-b from-white to-gray-200 text-gray-700 hover:from-gray-100">
              Hoy
            </button>
          </div>

          <!-- CENTRO: Fecha -->
          <div class="text-[#1089C7] font-semibold text-2xl text-center">
            23 – 29 de jun. de 2025
          </div>

          <!-- DERECHA: Mes | Semana | Día -->
          <div class="inline-flex border border-gray-400 rounded shadow-inner overflow-hidden">
            <button class="px-4 py-1 bg-gradient-to-b from-white to-gray-200 text-gray-700 hover:from-gray-100 rounded-l">
              Mes
            </button>
            <button class="px-4 py-1 bg-gradient-to-b from-gray-400 to-gray-300 text-gray-800 font-normal border-l border-r border-l-gray-400 border-r-gray-400">
              Semana
            </button>
            <button class="px-4 py-1 bg-gradient-to-b from-white to-gray-200 text-gray-700 hover:from-gray-100 rounded-r">
              Día
            </button>
          </div>

        </div>

        <!-- Calendario -->
        <table class="w-full text-sm text-center">

          <thead class="bg-gray-100 text-gray-900">
            <tr>
              <th class="border border-gray-300 px-4 py-2"></th>
              <th class="border border-gray-300 px-4 py-2">LUNES 23/6</th>
              <th class="border border-gray-300 px-4 py-2">MARTES 24/6</th>
              <th class="border border-gray-300 px-4 py-2">MIÉRCOLES 25/6</th>
              <th class="border border-gray-300 px-4 py-2">JUEVES 26/6</th>
              <th class="border border-gray-300 px-4 py-2">VIERNES 27/6</th>
              <th class="border border-gray-300 px-4 py-2">SÁBADO 28/6</th>
              <th class="border border-gray-300 px-4 py-2">DOMINGO 29/6</th>
            </tr>
          </thead>
          <tbody>
            <!-- Fila 1 -->
            <tr>
              <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">08</td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td rowspan="14" class="relative border border-gray-300">
                <div class="absolute inset-0 mr-1 border-2 border-[#db9090] bg-[#f6e4e4] text-left text-[#fd2b2b] whitespace-nowrap px-2 py-1 shadow-sm flex items-center justify-center">
                  <div class="flex flex-col items-center text-xs font-medium leading-tight">
                    <span>0:00 - 23:59</span>
                    <span>San Pedro y San Pablo</span>
                  </div>
                </div>
              </td>
            </tr>

            <!-- Fila 2 -->
            <tr>
              <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">09</td>
              <td class="border border-gray-300"></td>

              <td rowspan="3" class="relative border border-gray-300">
                <div class="absolute inset-0 mr-1 border-2 border-[#9ddc86] bg-[#b3e4a1] text-white whitespace-nowrap px-2 py-1 shadow-sm flex flex-col items-center justify-center">
                  <!-- Texto centrado -->
                  <div class="flex flex-col items-center text-xs font-medium leading-tight">
                    <span>9:00 - 12:00</span>
                    <span>MB545-C-(P)</span>
                    <span>CCLAB-1D</span>
                  </div>

                  <!-- Icono de ojo con evento -->
                  <svg onclick="openModal()" xmlns="http://www.w3.org/2000/svg"
                    fill="currentColor" viewBox="0 0 24 24"
                    class="w-5 h-5 mt-2 cursor-pointer hover:text-gray-200">
                    <path d="M12 5c-7.633 0-11 7-11 7s3.367 7 11 7 11-7 11-7-3.367-7-11-7zm0 11a4 4 0 1 1 .001-8.001A4 4 0 0 1 12 16z" />
                    <circle cx="12" cy="12" r="2.5" />
                  </svg>
                </div>
              </td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
            </tr>
            <!-- Fila 3 -->
            <tr>
              <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">10</td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td rowspan="3" class="relative border border-gray-300">
                <div class="absolute inset-0 mr-1 border-2 border-[#9ddc86] bg-[#b3e4a1] text-white whitespace-nowrap px-2 py-1 shadow-sm flex flex-col items-center justify-center">
                  <!-- Texto centrado -->
                  <div class="flex flex-col items-center text-xs font-medium leading-tight">
                    <span>10:00 - 13:00</span>
                    <span>MB545-D-(P)</span>
                    <span>CCLAB-1E</span>
                  </div>

                  <!-- Icono de ojo -->
                  <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-5 h-5 mt-2">
                    <path d="M12 5c-7.633 0-11 7-11 7s3.367 7 11 7 11-7 11-7-3.367-7-11-7zm0 11a4 4 0 1 1 .001-8.001A4 4 0 0 1 12 16z" />
                    <circle cx="12" cy="12" r="2.5" />
                  </svg>
                </div>
              </td>
              <td class="border border-gray-300"></td>
            </tr>

            <!-- Fila 4 -->
            <tr>
              <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">11</td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
            </tr>

            <!-- Fila 5 -->
            <tr>
              <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">12</td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
            </tr>

            <!-- Fila 6 -->
            <tr>
              <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">13</td>
              <td class="border border-gray-300"></td>
              <td rowspan="3" class="relative border border-gray-300">
                <div class="absolute inset-0 mr-1 border-2 border-[#9ddc86] bg-[#b3e4a1] text-white whitespace-nowrap px-2 py-1 shadow-sm flex flex-col items-center justify-center">
                  <!-- Texto centrado -->
                  <div class="flex flex-col items-center text-xs font-medium leading-tight">
                    <span>13:00 - 16:00</span>
                    <span>MB545-F-(P)</span>
                    <span>CCLAB-2A</span>
                  </div>

                  <!-- Icono de ojo -->
                  <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-5 h-5 mt-2">
                    <path d="M12 5c-7.633 0-11 7-11 7s3.367 7 11 7 11-7 11-7-3.367-7-11-7zm0 11a4 4 0 1 1 .001-8.001A4 4 0 0 1 12 16z" />
                    <circle cx="12" cy="12" r="2.5" />
                  </svg>
                </div>
              </td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
            </tr>

            <!-- Fila 7 -->
            <tr>
              <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">14</td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
            </tr>

            <!-- Fila 8 -->
            <tr>
              <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">15</td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
            </tr>

            <!-- Fila 9 -->
            <tr>
              <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">16</td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
            </tr>

            <!-- Fila 10 -->
            <tr>
              <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">17</td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
            </tr>

            <!-- Fila 11 -->
            <tr>
              <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">18</td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
            </tr>

            <!-- Fila 12 -->
            <tr>
              <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">19</td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>

              <td rowspan="3" class="relative border border-gray-300">
                <div class="absolute inset-0 mr-1 border-2 border-[#9ddc86] bg-[#b3e4a1] text-white whitespace-nowrap px-2 py-1 shadow-sm flex flex-col items-center justify-center">
                  <!-- Texto centrado -->
                  <div class="flex flex-col items-center text-xs font-medium leading-tight">
                    <span>19:00 - 22:00</span>
                    <span>MB545-I-(P)</span>
                    <span>CCLAB-2A</span>
                  </div>

                  <!-- Icono de ojo -->
                  <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-5 h-5 mt-2">
                    <path d="M12 5c-7.633 0-11 7-11 7s3.367 7 11 7 11-7 11-7-3.367-7-11-7zm0 11a4 4 0 1 1 .001-8.001A4 4 0 0 1 12 16z" />
                    <circle cx="12" cy="12" r="2.5" />
                  </svg>
                </div>
              </td>

              <td rowspan="3" class="relative border border-gray-300">
                <div class="absolute inset-0 mr-1 border-2 border-[#9ddc86] bg-[#b3e4a1] text-white whitespace-nowrap px-2 py-1 shadow-sm flex flex-col items-center justify-center">
                  <!-- Texto centrado -->
                  <div class="flex flex-col items-center text-xs font-medium leading-tight">
                    <span>19:00 - 22:00</span>
                    <span>MB545-C-(P)</span>
                    <span>CCLAB-2A</span>
                  </div>

                  <!-- Icono de ojo -->
                  <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-5 h-5 mt-2">
                    <path d="M12 5c-7.633 0-11 7-11 7s3.367 7 11 7 11-7 11-7-3.367-7-11-7zm0 11a4 4 0 1 1 .001-8.001A4 4 0 0 1 12 16z" />
                    <circle cx="12" cy="12" r="2.5" />
                  </svg>
                </div>
              </td>

              <td rowspan="3" class="relative border border-gray-300">
                <div class="absolute inset-0 mr-1 border-2 border-[#a079ff] bg-[#c5adff] text-white whitespace-nowrap px-2 py-1 shadow-sm flex flex-col items-center justify-center">

                  <!-- Texto centrado -->
                  <div class="flex flex-col items-center text-xs font-medium leading-tight">
                    <span>19:00 - 22:00</span>
                    <span>MB545-I-(P)</span>
                    <span>CCLAB-2A</span>
                  </div>

                  <!-- Iconos alineados en fila -->
                  <div class="flex items-center justify-center gap-1 mt-2">
                    <!-- Ojo -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-5 h-5">
                      <path d="M12 5c-7.633 0-11 7-11 7s3.367 7 11 7 11-7 11-7-3.367-7-11-7zm0 11a4 4 0 1 1 .001-8.001A4 4 0 0 1 12 16z" />
                      <circle cx="12" cy="12" r="2.5" />
                    </svg>
                    <!-- Profesor -->
                    <i class="fas fa-chalkboard-teacher text-base"></i>
                  </div>

                </div>
              </td>

            </tr>

            <!-- Fila 13 -->
            <tr>
              <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">20</td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
            </tr>

            <!-- Fila 14 -->
            <tr>
              <td class="border border-gray-300 px-4 py-2 whitespace-nowrap">21</td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
              <td class="border border-gray-300"></td>
            </tr>

          </tbody>
        </table>
      </div>

      <!-- Modal oculto -->
      <div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
        <div class="max-w-4xl w-full mx-4 bg-white border rounded-xl shadow-lg relative">
          <!-- boton cerrar (x) -->
          <button onclick="closeModal()" aria-label="Cerrar" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600"> <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M10 8.586L16.95 1.636a1 1 0 111.414 1.414L11.414 10l6.95 6.95a1 1 0 01-1.414 1.414L10 11.414l-6.95 6.95A1 1 0 011.636 17.95L8.586 11 1.636 4.05A1 1 0 013.05 2.636L10 9.586z" clip-rule="evenodd" />
            </svg>
          </button>

          <!-- Cabecera -->
          <div class="px-6 pt-6 pb-4 border-b">
            <h3 class="text-sky-600 font-semibold text-lg">Información de asistencia</h3>
          </div>

          <!-- Contenido -->
          <div class="px-6 pb-6">

            <!-- SESION y datos -->
            <div class="grid grid-cols-12 gap-4 py-4">
              <div class="col-span-8">
                <div class="text-base text-gray-600">
                  <div class="flex items-baseline gap-4"> 
                    <span class="font-semibold text-blue-800">SESION N° 2510017672</span> 
                </div>
                  <div class="mt-3 grid grid-cols-1 gap-y-2 text-xs">
                    <div class="flex items-center gap-2 text-xs"> 
                      <span class="text-gray-700 uppercase font-semibold">Docente:</span> 
                      <span class="text-gray-500">RAMIREZ TENORIO, JULIAN</span> 
                  </div>
                    <div class="flex justify-between items-center gap-4 text-xs">
                      <div class="flex items-center gap-2"> 
                        <span class="text-gray-700 uppercase font-semibold">Día:</span> 
                        <span class="text-gray-500">martes, 24 de junio de 2025</span> 
                      </div>
                      <div class="flex items-center gap-2"> 
                        <span class="text-gray-700 uppercase font-semibold">Hora:</span> 
                        <span class="text-gray-500">09-12</span> 
                      </div>
                    </div>
                    <div class="flex items-center gap-2 text-xs"> 
                      <span class="text-gray-700 uppercase font-semibold">Curso:</span> 
                      <span class="text-gray-500">MB545 - C (P) PROGRAMACION ORIENTADA A OBJETOS</span> 
                    </div>
                  </div>

                  <div class="flex items-center justify-between text-xs w-full mt-2 gap-6"> 
                    
                    <!-- H. entrada -->
                    <div class="flex items-center gap-2"> 
                      <span class="text-gray-700 uppercase font-semibold">H. entrada:</span> 
                      <span class="text-gray-500">09:08</span> 
                    </div> 

                    <!-- H. salida -->
                    <div class="flex items-center gap-2"> 
                      <span class="text-gray-700 uppercase font-semibold">H. salida:</span> 
                      <span class="text-gray-500">:00</span> 
                    </div> 

                      <!-- Asistencias tomadas -->
                    <div class="flex items-center gap-2"> 
                      <span class="text-gray-700 uppercase font-semibold">Asistencias tomadas:</span> 
                      <a href="#" class="text-sky-500 font-bold">1</a> 
                    </div>

                  </div>
                </div>
              </div>
              <div class="col-span-4"></div>
            </div>

            <!-- TEMA -->
            <div class="mt-2">
              <div class="text-lg font-semibold text-[#17a2b8] mb-2">
                TEMA
              </div>
              <div class="bg-[#bee5eb] rounded px-3 py-2 pl-6 text-sm text-gray-700"> 
                1. Aplicaciones con Menús, como un sistema de opciones 
              </div>
            </div>

            <!-- fila de botones -->
            <div class="mt-5 flex items-center space-x-24"> 
              <button class="flex items-center gap-2 bg-sky-600 text-white px-4 py-2 rounded shadow-sm hover:bg-sky-700 text-sm"> 
                <i class="fa-solid fa-graduation-cap"></i> 
                Asistencia alumnos 
              </button> 
              
              <button class="flex items-center gap-2 text-gray-700 text-sm"> 
                <i class="fa-solid fa-square-poll-vertical"></i>
                Solicitudes 
              </button> 
              
              <button class="flex items-center gap-2 text-gray-700 text-sm"> 
                <i class="fa-solid fa-box-archive"></i> 
                Acta física 
              </button> 

              <button class="flex items-center gap-2 text-gray-700 text-sm"> 
                <i class="fa-solid fa-database"></i>
                Control de cambios 
              </button> 
            </div>

            <!-- Cuadro azul con PDF más pequeño -->
            <div class="mt-4 flex justify-end">
              <div class="w-10 h-10 bg-sky-600 flex items-center justify-center rounded-md shadow cursor-pointer hover:bg-sky-700 transition">
                <!-- Icono de archivo PDF en blanco -->
                <i class="fa-solid fa-file-pdf text-white text-xl"></i>
              </div>
            </div>

            <!-- TABLA DE ALUMNOS -->
            <div class="mt-6 table-head-border">
              <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-gray-700 border-t border-b border-gray-300">
                  <thead class="bg-[#ebfaff] border-b border-gray-300">
                    <tr class="text-xs text-sky-600 uppercase">
                      <th class="px-3 py-3 text-left w-10 border-b border-gray-300">N°</th>
                      <th class="px-3 py-3 text-left w-24 border-b border-gray-300">COD.</th>
                      <th class="px-3 py-3 text-left border-b border-gray-300">APELLIDOS Y NOMBRES</th>
                      <th class="px-3 py-3 text-left w-14 border-b border-gray-300">SEC.</th>
                      <th class="px-3 py-3 text-left w-48 border-b border-gray-300">ULT. RESPONSABLE</th>
                      <th class="px-3 py-3 text-center w-20 border-b border-gray-300">ACT. FIS.</th>
                      <th class="px-3 py-3 text-center w-28 border-b border-gray-300">ACT. VIR.</th>
                    </tr>
                  </thead>
                  <tbody>

                    <!-- fila 1 -->
                    <tr class="border-b border-gray-300 hover:bg-gray-50">
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">1</td>
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">0001</td>
                      <td class="px-2 py-1 text-gray-700 name-cell truncate">Juan Pérez</td>
                      <td class="px-2 py-1 text-center text-gray-600 text-sm">C</td>
                      <td class="px-2 py-1 text-gray-500">No establecido</td>
                      <td class="px-2 py-1 text-center text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="inline-block w-4 h-4 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-10.293a1 1 0 00-1.414-1.414L9 9.586 7.707 8.293a1 1 0 00-1.414 1.414L9 12.414l4.707-4.707z" clip-rule="evenodd" />
                        </svg>
                      </td>
                      <td class="px-2 py-1 text-center">
                        <div class="inline-flex items-center">
                          <input id="v5" type="checkbox" class="peer sr-only" />
                          <div class="w-10 h-5 rounded-full bg-white border-2 border-gray-400 peer-checked:bg-sky-600 transition-colors p-0.5 flex items-center">
                            <div class="w-4 h-4 bg-gray-400 rounded-full shadow transform transition peer-checked:translate-x-5"></div>
                          </div>
                        </div>
                      </td>
                    </tr>

                    <!-- fila 2 -->
                    <tr class="border-b border-gray-300 hover:bg-gray-50">
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">2</td>
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">0002</td>
                      <td class="px-2 py-1 text-gray-700 name-cell truncate">María López</td>
                      <td class="px-2 py-1 text-center text-gray-600 text-sm">C</td>
                      <td class="px-2 py-1 text-gray-500">No establecido</td>
                      <td class="px-2 py-1 text-center text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="inline-block w-4 h-4 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm2.293-10.707a1 1 0 00-1.414-1.414L10 8.586 8.121 6.707a1 1 0 00-1.414 1.414L8.586 10l-1.879 1.879a1 1 0 101.414 1.414L10 11.414l1.879 1.879a1 1 0 001.414-1.414L11.414 10l1.879-1.879z" clip-rule="evenodd" />
                        </svg>
                      </td>
                      <td class="px-2 py-1 text-center">
                        <div class="inline-flex items-center">
                          <input id="v5" type="checkbox" class="peer sr-only" />
                          <div class="w-10 h-5 rounded-full bg-white border-2 border-gray-400 peer-checked:bg-sky-600 transition-colors p-0.5 flex items-center">
                            <div class="w-4 h-4 bg-gray-400 rounded-full shadow transform transition peer-checked:translate-x-5"></div>
                          </div>
                        </div>
                      </td>
                    </tr>

                    <!-- fila 3 -->
                    <tr class="border-b border-gray-300 hover:bg-gray-50">
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">3</td>
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">0003</td>
                      <td class="px-2 py-1 text-gray-700 name-cell truncate">Carlos Gómez</td>
                      <td class="px-2 py-1 text-center text-gray-600 text-sm">C</td>
                      <td class="px-2 py-1 text-gray-500">No establecido</td>
                      <td class="px-2 py-1 text-center text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="inline-block w-4 h-4 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-10.293a1 1 0 00-1.414-1.414L9 9.586 7.707 8.293a1 1 0 00-1.414 1.414L9 12.414l4.707-4.707z" clip-rule="evenodd" />
                        </svg>
                      </td>
                      <td class="px-2 py-1 text-center">
                        <div class="inline-flex items-center">
                          <input id="v5" type="checkbox" class="peer sr-only" />
                          <div class="w-10 h-5 rounded-full bg-white border-2 border-gray-400 peer-checked:bg-sky-600 transition-colors p-0.5 flex items-center">
                            <div class="w-4 h-4 bg-gray-400 rounded-full shadow transform transition peer-checked:translate-x-5"></div>
                          </div>
                        </div>
                      </td>
                    </tr>

                    <!-- fila 4 -->
                    <tr class="border-b border-gray-300 hover:bg-gray-50">
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">4</td>
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">0004</td>
                      <td class="px-2 py-1 text-gray-700 name-cell truncate">Ana Ramírez</td>
                      <td class="px-2 py-1 text-center text-gray-600 text-sm ">C</td>
                      <td class="px-2 py-1 text-gray-500">No establecido</td>
                      <td class="px-2 py-1 text-center text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="inline-block w-4 h-4 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm2.293-10.707a1 1 0 00-1.414-1.414L10 8.586 8.121 6.707a1 1 0 00-1.414 1.414L8.586 10l-1.879 1.879a1 1 0 101.414 1.414L10 11.414l1.879 1.879a1 1 0 001.414-1.414L11.414 10l1.879-1.879z" clip-rule="evenodd" />
                        </svg>
                      </td>
                      <td class="px-2 py-1 text-center">
                        <div class="inline-flex items-center">
                          <input id="v5" type="checkbox" class="peer sr-only" />
                          <div class="w-10 h-5 rounded-full bg-white border-2 border-gray-400 peer-checked:bg-sky-600 transition-colors p-0.5 flex items-center">
                            <div class="w-4 h-4 bg-gray-400 rounded-full shadow transform transition peer-checked:translate-x-5"></div>
                          </div>
                        </div>
                      </td>
                    </tr>

                    <!-- fila 5 -->
                    <tr class="border-b border-gray-300 hover:bg-gray-50">
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">5</td>
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">0005</td>
                      <td class="px-2 py-1 text-gray-700 name-cell truncate text-sm">Luis Torres</td>
                      <td class="px-2 py-1 text-center text-gray-600 text-sm">C</td>
                      <td class="px-2 py-1 text-gray-500 text-sm">No establecido</td>
                      <td class="px-2 py-1 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="inline-block w-4 h-4 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm2.293-10.707a1 1 0 00-1.414-1.414L10 8.586 8.121 6.707a1 1 0 00-1.414 1.414L8.586 10l-1.879 1.879a1 1 0 101.414 1.414L10 11.414l1.879 1.879a1 1 0 001.414-1.414L11.414 10l1.879-1.879z" clip-rule="evenodd" />
                        </svg>
                      </td>
                      <td class="px-2 py-1 text-center">
                        <div class="inline-flex items-center">
                          <input id="v5" type="checkbox" class="peer sr-only" />
                          <div class="w-10 h-5 rounded-full bg-white border-2 border-gray-400 peer-checked:bg-sky-600 transition-colors p-0.5 flex items-center">
                            <div class="w-4 h-4 bg-gray-400 rounded-full shadow transform transition peer-checked:translate-x-5"></div>
                          </div>
                        </div>
                      </td>
                    </tr>

                    <!-- fila 6 -->
                    <tr class="border-b border-gray-300 hover:bg-gray-50">
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">6</td>
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">0006</td>
                      <td class="px-2 py-1 text-gray-700 name-cell truncate text-sm">Ana Sánchez</td>
                      <td class="px-2 py-1 text-center text-gray-600 text-sm">C</td>
                      <td class="px-2 py-1 text-gray-500 text-sm">No establecido</td>
                      <td class="px-2 py-1 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="inline-block w-4 h-4 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-10.293a1 1 0 00-1.414-1.414L9 9.586 7.707 8.293a1 1 0 00-1.414 1.414L9 12.414l4.707-4.707z" clip-rule="evenodd" />
                        </svg>
                      </td>
                      <td class="px-2 py-1 text-center">
                        <div class="inline-flex items-center">
                          <input id="v6" type="checkbox" class="peer sr-only" />
                          <div class="w-10 h-5 rounded-full bg-white border-2 border-gray-400 peer-checked:bg-sky-600 transition-colors p-0.5 flex items-center">
                            <div class="w-4 h-4 bg-gray-400 rounded-full shadow transform transition peer-checked:translate-x-5"></div>
                          </div>
                        </div>
                      </td>
                    </tr>

                    <!-- fila 7 -->
                    <tr class="border-b border-gray-300 hover:bg-gray-50">
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">7</td>
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">0007</td>
                      <td class="px-2 py-1 text-gray-700 name-cell truncate text-sm">Carlos Martínez</td>
                      <td class="px-2 py-1 text-center text-gray-600 text-sm">C</td>
                      <td class="px-2 py-1 text-gray-500 text-sm">No establecido</td>
                      <td class="px-2 py-1 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="inline-block w-4 h-4 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm2.293-10.707a1 1 0 00-1.414-1.414L10 8.586 8.121 6.707a1 1 0 00-1.414 1.414L8.586 10l-1.879 1.879a1 1 0 101.414 1.414L10 11.414l1.879 1.879a1 1 0 001.414-1.414L11.414 10l1.879-1.879z" clip-rule="evenodd" />
                        </svg>
                      </td>
                      <td class="px-2 py-1 text-center">
                        <div class="inline-flex items-center">
                          <input id="v7" type="checkbox" class="peer sr-only" />
                          <div class="w-10 h-5 rounded-full bg-white border-2 border-gray-400 peer-checked:bg-sky-600 transition-colors p-0.5 flex items-center">
                            <div class="w-4 h-4 bg-gray-400 rounded-full shadow transform transition peer-checked:translate-x-5"></div>
                          </div>
                        </div>
                      </td>
                    </tr>

                    <!-- fila 8 -->
                    <tr class="border-b border-gray-300 hover:bg-gray-50">
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">8</td>
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">0008</td>
                      <td class="px-2 py-1 text-gray-700 name-cell truncate text-sm">María Fernández</td>
                      <td class="px-2 py-1 text-center text-gray-600 text-sm">C</td>
                      <td class="px-2 py-1 text-gray-500 text-sm">No establecido</td>
                      <td class="px-2 py-1 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="inline-block w-4 h-4 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm2.293-10.707a1 1 0 00-1.414-1.414L10 8.586 8.121 6.707a1 1 0 00-1.414 1.414L8.586 10l-1.879 1.879a1 1 0 101.414 1.414L10 11.414l1.879 1.879a1 1 0 001.414-1.414L11.414 10l1.879-1.879z" clip-rule="evenodd" />
                        </svg>
                      </td>
                      <td class="px-2 py-1 text-center">
                        <div class="inline-flex items-center">
                          <input id="v8" type="checkbox" class="peer sr-only" />
                          <div class="w-10 h-5 rounded-full bg-white border-2 border-gray-400 peer-checked:bg-sky-600 transition-colors p-0.5 flex items-center">
                            <div class="w-4 h-4 bg-gray-400 rounded-full shadow transform transition peer-checked:translate-x-5"></div>
                          </div>
                        </div>
                      </td>
                    </tr>

                    <!-- fila 9 -->
                    <tr class="border-b border-gray-300 hover:bg-gray-50">
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">9</td>
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">0009</td>
                      <td class="px-2 py-1 text-gray-700 name-cell truncate text-sm">Jorge Ramírez</td>
                      <td class="px-2 py-1 text-center text-gray-600 text-sm">C</td>
                      <td class="px-2 py-1 text-gray-500 text-sm">No establecido</td>
                      <td class="px-2 py-1 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="inline-block w-4 h-4 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm2.293-10.707a1 1 0 00-1.414-1.414L10 8.586 8.121 6.707a1 1 0 00-1.414 1.414L8.586 10l-1.879 1.879a1 1 0 101.414 1.414L10 11.414l1.879 1.879a1 1 0 001.414-1.414L11.414 10l1.879-1.879z" clip-rule="evenodd" />
                        </svg>
                      </td>
                      <td class="px-2 py-1 text-center">
                        <div class="inline-flex items-center">
                          <input id="v9" type="checkbox" class="peer sr-only" />
                          <div class="w-10 h-5 rounded-full bg-white border-2 border-gray-400 peer-checked:bg-sky-600 transition-colors p-0.5 flex items-center">
                            <div class="w-4 h-4 bg-gray-400 rounded-full shadow transform transition peer-checked:translate-x-5"></div>
                          </div>
                        </div>
                      </td>
                    </tr>

                    <!-- fila 10 -->
                    <tr class="border-b border-gray-300 hover:bg-gray-50">
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">10</td>
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">0010</td>
                      <td class="px-2 py-1 text-gray-700 name-cell truncate text-sm">Laura Gómez</td>
                      <td class="px-2 py-1 text-center text-gray-600 text-sm">C</td>
                      <td class="px-2 py-1 text-gray-500 text-sm">No establecido</td>
                      <td class="px-2 py-1 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="inline-block w-4 h-4 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm2.293-10.707a1 1 0 00-1.414-1.414L10 8.586 8.121 6.707a1 1 0 00-1.414 1.414L8.586 10l-1.879 1.879a1 1 0 101.414 1.414L10 11.414l1.879 1.879a1 1 0 001.414-1.414L11.414 10l1.879-1.879z" clip-rule="evenodd" />
                        </svg>
                      </td>
                      <td class="px-2 py-1 text-center">
                        <div class="inline-flex items-center">
                          <input id="v10" type="checkbox" class="peer sr-only" />
                          <div class="w-10 h-5 rounded-full bg-white border-2 border-gray-400 peer-checked:bg-sky-600 transition-colors p-0.5 flex items-center">
                            <div class="w-4 h-4 bg-gray-400 rounded-full shadow transform transition peer-checked:translate-x-5"></div>
                          </div>
                        </div>
                      </td>
                    </tr>

                    <!-- fila 11 -->
                    <tr class="border-b border-gray-300 hover:bg-gray-50">
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">11</td>
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">0011</td>
                      <td class="px-2 py-1 text-gray-700 name-cell truncate text-sm">Fernando Ruiz</td>
                      <td class="px-2 py-1 text-center text-gray-600 text-sm">C</td>
                      <td class="px-2 py-1 text-gray-500 text-sm">No establecido</td>
                      <td class="px-2 py-1 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="inline-block w-4 h-4 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-10.293a1 1 0 00-1.414-1.414L9 9.586 7.707 8.293a1 1 0 00-1.414 1.414L9 12.414l4.707-4.707z" clip-rule="evenodd" />
                        </svg>
                      </td>
                      <td class="px-2 py-1 text-center">
                        <div class="inline-flex items-center">
                          <input id="v11" type="checkbox" class="peer sr-only" />
                          <div class="w-10 h-5 rounded-full bg-white border-2 border-gray-400 peer-checked:bg-sky-600 transition-colors p-0.5 flex items-center">
                            <div class="w-4 h-4 bg-gray-400 rounded-full shadow transform transition peer-checked:translate-x-5"></div>
                          </div>
                        </div>
                      </td>
                    </tr>

                    <!-- fila 12 -->
                    <tr class="border-b border-gray-300 hover:bg-gray-50">
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">12</td>
                      <td class="px-2 py-1 text-gray-600 text-sm text-center">0012</td>
                      <td class="px-2 py-1 text-gray-700 name-cell truncate text-sm">Sofía Mendoza</td>
                      <td class="px-2 py-1 text-center text-gray-600 text-sm">C</td>
                      <td class="px-2 py-1 text-gray-500 text-sm">No establecido</td>
                      <td class="px-2 py-1 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="inline-block w-4 h-4 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-10.293a1 1 0 00-1.414-1.414L9 9.586 7.707 8.293a1 1 0 00-1.414 1.414L9 12.414l4.707-4.707z" clip-rule="evenodd" />
                        </svg>
                      </td>
                      <td class="px-2 py-1 text-center">
                        <div class="inline-flex items-center">
                          <input id="v12" type="checkbox" class="peer sr-only" />
                          <div class="w-10 h-5 rounded-full bg-white border-2 border-gray-400 peer-checked:bg-sky-600 transition-colors p-0.5 flex items-center">
                            <div class="w-4 h-4 bg-gray-400 rounded-full shadow transform transition peer-checked:translate-x-5"></div>
                          </div>
                        </div>
                      </td>

                    </tr>

                  </tbody>
                </table>
              </div>
            </div>

            <!-- botones inferiores -->
            <div class="flex justify-end gap-3 mt-6"> <button onclick="closeModal()" class="px-4 py-2 border rounded text-gray-600 hover:bg-gray-50">Cerrar</button> <button class="px-4 py-2 bg-sky-600 text-white rounded hover:bg-sky-700">Guardar</button> </div>
          </div>
        </div>
      </div>

      <script>
        function toggleMenu() {
          const menu = document.getElementById('menuGeneral');
          const arrow = document.getElementById('arrowIcon');

          menu.classList.toggle('hidden');
          arrow.classList.toggle('rotate-180');
        }
      </script>

      <script>
        function openModal() {
          document.getElementById("modal").classList.remove("hidden");
        }

        function closeModal() {
          document.getElementById("modal").classList.add("hidden");
        }
      </script>
  </main>
</body>

</html>