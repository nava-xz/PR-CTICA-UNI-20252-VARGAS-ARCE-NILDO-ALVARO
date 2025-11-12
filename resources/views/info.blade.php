<!DOCTYPE html>
  <html lang="es">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informacion Docente</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://use.fontawesome.com/releases/v6.0.0/css/all.css" rel="stylesheet">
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

        <a href="#" class="flex items-center p-2 rounded bg-indigo-200 text-indigo-700 font-bold">
          <i class="fas fa-user mr-2 w-5"></i> Información Docente
        </a>

        <a href="{{ url('/dashboard') }}" class="flex items-center p-2 rounded hover:bg-gray-300 font-medium">
          <i class="fas fa-clock mr-2 w-5"></i> Mi Horario de Clases
        </a>

        <a href="#" class="flex items-center p-2 rounded hover:bg-gray-300 font-medium">
          <i class="fas fa-book-open mr-2 w-5"></i> Mis Cursos Asignados
        </a>

        <a href="#" class="flex items-center p-2 rounded hover:bg-gray-300 font-medium">
          <i class="fas fa-users mr-2 w-5"></i> Tutoria Alumnos
        </a>

        <a href="{{ url('/asistencia') }}" class="flex items-center p-2 rounded hover:bg-gray-300 font-medium">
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
          <span class="absolute right-2 text-xs bg-red-600 text-white px-2 rounded-full">1</span>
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
      </div>
    </aside>

    <main class="flex-1">
      <div class="flex items-center justify-between bg-blue-900 text-white px-6 py-4 shadow-md">
        <div class="flex items-center gap-6">
          <span class="text-2xl font-bold">☰</span>
          <h1 class="text-lg font-semibold">OBREGON RAMOS, MAXIMO</h1>
        </div>
        <div class="relative inline-block text-left">
          <!-- Botón ⋮ -->
          <button id="menuButton" class="p-2 rounded hover:bg-gray-200">
            <span class="text-2xl font-bold">⋮</span>
          </button>

          <!-- Menú desplegable (inicialmente oculto) -->
          <div id="menu" class="hidden absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-lg shadow-lg">
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit"
                class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-red-100 hover:text-red-600">
                Cerrar sesión
              </button>
            </form>
          </div>
        </div>
      </div>

      <div class="max-w-6xl mx-auto border border-gray-300 p-6 rounded-md shadow-sm mt-8 mb-8">
        <div class="flex flex-row gap-4 items-start">
          <img src="img/profe.jpg" alt="Foto perfil" class="rounded w-24 h-30 object-cover border">
          <div class="flex-1">
            <h1 class="text-gray-800 text-lg font-semibold">OBREGON RAMOS, MAXIMO</h1>
            <p class="text-blue-600 text-sm leading-tight font-semibold">08161078</p>
            <div class="flex space-x-4 mt-2">
              <span class="text-gray-500 cursor-pointer hover:underline">Actualizar</span>
              <span class="text-gray-500 cursor-pointer hover:underline">Historial</span>
            </div>
            <div class="flex space-x-2 mt-3 gap-5 ml-[0.5rem]">
              <button class="border p-3 rounded hover:bg-gray-100">
                <i class="fa-solid fa-cloud-arrow-up"></i>
              </button>
              <button class="border p-2  rounded hover:bg-gray-100">
                <img width="24" height="24" src="https://img.icons8.com/material/24/block-chain.png" alt="block-chain" />
              </button>
            </div>
            <div class="mt-4 flex items-center space-x-2 -ml-[7rem] mb-4">
              <button class="border border-cyan-500 rounded p-2">
                <i class="fas fa-sync text-cyan-500"></i>
              </button>
              <button class="border border-red-400 text-red-500 font-semibold py-2 px-3 rounded-md hover:bg-red-50">Generar PDF</button>
            </div>
          </div>
        </div>

        <div class="relative">
          <div class="flex space-x-1 border-b border-gray-300">
            <button id="btn1" onclick="showTab(1)"
              class="px-4 py-2 border-t border-l border-r border-gray-300 bg-white rounded-t-md text-black font-semibold z-10 -mb-px relative">
              1er
            </button>
            <button id="btn2" onclick="showTab(2)"
              class="px-4 py-2 text-blue-500 hover:text-blue-600 transition">
              2do
            </button>
            <button id="btn3" onclick="showTab(3)"
              class="px-4 py-2 text-blue-500 hover:text-blue-600 transition">
              3er
            </button>
            <button id="btn4" onclick="showTab(4)"
              class="px-4 py-2 text-blue-500 hover:text-blue-600 transition">
              4to
            </button>
          </div>
        </div>

        <div class="border border-t-0 border-gray-300 bg-white p-4 rounded-b-md">

          <!-- TAB 1 -->
          <div id="tab1" class="rounded-b-md p-4 mt-px bg-white relative">
            <div class="absolute top-4 right-4 flex gap-4 items-end text-right">
              <div class="flex flex-col items-end">
                <button class="border border-gray-300 py-2 px-4 rounded hover:bg-gray-100 transition">
                  <i class="fa-solid fa-cloud-arrow-up text-gray-700"></i>
                </button>
              </div>
              <div class="flex flex-col items-end">
                <button class="border border-gray-300 py-2 px-4 rounded hover:bg-gray-100 transition">
                  <i class="fa-solid fa-eye"></i>
                </button>
              </div>
              <div class="flex flex-col items-end">
                <button class="border border-gray-300 py-2 px-4 rounded hover:bg-gray-100 transition">
                  <i class="fa-solid fa-trash text-gray-700"></i>
                </button>
              </div>
            </div>

            <h2 class="text-xl font-normal text-blue-800">1.- DATOS PERSONALES</h2>

            <div class="mt-4 flex flex-wrap items-start gap-x-6">
              <div class="text-left">
                <label for="sexo" class="text-sm font-normal block mb-1">Sexo</label>
                <select id="sexo" name="sexo" class="border border-gray-300 rounded px-2 py-1 min-w-[18rem] max-w-[20rem] w-full text-gray-700">
                  <option value="">Seleccione</option>
                  <option value="masculino">Masculino</option>
                  <option value="femenino">Femenino</option>
                  <option value="otro">Otro</option>
                </select>
              </div>

              <div class="text-left">
                <label class="text-sm font-normal block mb-1">Fecha Nacimiento</label>
                <input type="date" value="1975-02-16"
                  class="border-b focus:outline-none px-1 py-1 min-w-[14rem] max-w-[16rem] w-full">
              </div>

              <div class="text-left mt-0.5 translate-x-12">
                <label class="text-sm font-normal">DNI
                  <i class="fa-regular fa-circle-check text-green-500"></i>
                </label>
                <input type="text" value="08161078"
                  class="border-b focus:outline-none px-3 py-1 min-w-[10rem] max-w-[16rem] w-full mt-1">
              </div>
            </div>

            <div class="flex gap-x-8 mt-4">
              <!-- Teléfono Fijo -->
              <div>
                <label class="text-sm font-normal block">Teléfono Fijo
                  <i class="fa-solid fa-pencil text-blue-600 translate-x-1"></i>
                </label>
                <input
                  type="text"
                  value="5316292 | 5456454 | 5310303"
                  class="border-b px-4 py-2 w-[33.5rem] focus:outline-none" />
              </div>

              <!-- Celular -->
              <div class="translate-x-10">
                <label class="text-sm font-normal block">Celular
                  <i class="fa-solid fa-pencil text-blue-600 translate-x-1"></i>
                </label>
                <input
                  type="text"
                  value="987654321 | 912345678"
                  class="border-b px-4 py-2 w-[26.6rem] focus:outline-none" />
              </div>
            </div>

            <div class="flex gap-x-8 mt-4">
              <div>
                <label class="text-sm font-normal block">RUC</label>
                <input
                  type="text"
                  value=""
                  class="border-b px-4 py-2 w-[33.5rem] focus:outline-none" />
              </div>

              <div class="translate-x-10">
                <label class="text-sm font-normal block">Lib Militar</label>
                <input
                  type="text"
                  value=""
                  class="border-b px-4 py-2 w-[26.6rem] focus:outline-none" />
              </div>
            </div>

            <div class="flex gap-x-8 mt-4">
              <div>
                <label class="text-sm font-normal block">Brevete y Categoria</label>
                <input
                  type="text"
                  value=""
                  class="border-b px-4 py-2 w-[33.5rem] focus:outline-none" />
              </div>

              <div class="translate-x-10">
                <label class="text-sm font-normal block">Si cuenta con vehiculo, indicar modelo, placa, año, color</label>
                <input
                  type="text"
                  value=""
                  class="border-b px-4 py-2 w-[26.6rem] focus:outline-none" />
              </div>
            </div>

            <div class="mt-4 flex flex-wrap items-start gap-x-6">
              <div class="text-left">
                <label for="estado-civil" class="text-sm font-normal block mb-1">Estado Civil</label>
                <select id="estado-civil" name="estado-civil" class="border border-gray-300 rounded px-2 py-1 min-w-[18rem] max-w-[20rem] w-full text-gray-700">
                  <option value="">Seleccione</option>
                  <option value="soltero">Soltero/a</option>
                  <option value="casado">Casado/a</option>
                  <option value="divorciado">Divorciado/a</option>
                </select>
              </div>

              <div class="text-left">
                <label class="text-sm font-normal block mb-1">Fecha Matrimonio</label>
                <input type="date" value="2005-04-01"
                  class="border-b focus:outline-none px-1 py-1 min-w-[14rem] max-w-[16rem] w-full">
              </div>

              <div class="translate-x-12">
                <label class="text-sm font-normal block">Grupo Sanguineo</label>
                <input
                  type="text"
                  value="-"
                  class="border-b px-4 py-2 w-[26.6rem] focus:outline-none" />
              </div>
            </div>

            <div class="flex flex-col mt-4">
              <label class="text-sm font-normal block mb-1">
                E-mail (S)
                <i class="fa-solid fa-pencil text-blue-600 translate-x-1"></i>
              </label>

              <div class="flex gap-x-4">
                <input
                  type="text"
                  value="maximo@uni.edu.pe"
                  class="border-b px-3 py-2 w-[10rem] focus:outline-none" />

                <input
                  type="text"
                  value="maxogregon@gmail.com"
                  class="border-b px-3 py-2 w-[12rem] focus:outline-none" />
              </div>
            </div>

            <h3 class="text-xl font-normal text-blue-800 mt-6">Lugar de Nacimiento</h3>

            <div class="mt-4 flex flex-wrap items-start gap-x-10">
              <div class="text-left">
                <label for="pais" class="text-sm font-normal block mb-1">País</label>
                <select id="pais" name="pais" class="border border-gray-300 rounded px-2 py-1 min-w-[31rem] max-w-[31rem] w-full text-gray-700">
                  <option value="">Seleccione</option>
                  <option value="peru">Perú</option>
                  <option value="argentina">Argentina</option>
                  <option value="chile">Chile</option>
                  <option value="mexico">México</option>
                  <option value="colombia">Colombia</option>
                  <option value="espania">España</option>
                  <option value="estados-unidos">Estados Unidos</option>
                  <option value="canada">Canadá</option>
                  <option value="alemania">Alemania</option>
                  <option value="japon">Japón</option>
                </select>
              </div>

              <div class="text-left">
                <label for="departamento" class="text-sm font-normal block mb-1">Departamento</label>
                <select id="departamento" name="departamento" class="border border-gray-300 rounded px-2 py-1 min-w-[31rem] max-w-[31rem] w-full text-gray-700">
                  <option value="">Seleccione</option>
                  <option value="amazonas">01. Amazonas</option>
                  <option value="ancash">02. Áncash</option>
                  <option value="apurimac">03. Apurímac</option>
                  <option value="arequipa">04. Arequipa</option>
                  <option value="ayacucho">05. Ayacucho</option>
                  <option value="cajamarca">06. Cajamarca</option>
                  <option value="callao">07. Callao</option>
                  <option value="cusco">08. Cusco</option>
                  <option value="huancavelica">09. Huancavelica</option>
                  <option value="huanuco">10. Huánuco</option>
                  <option value="ica">11. Ica</option>
                  <option value="junin">12. Junín</option>
                  <option value="la-libertad">13. La Libertad</option>
                  <option value="lambayeque">14. Lambayeque</option>
                  <option value="lima">15. Lima</option>
                  <option value="loreto">16. Loreto</option>
                  <option value="madre-de-dios">17. Madre de Dios</option>
                  <option value="moquegua">18. Moquegua</option>
                  <option value="pasco">19. Pasco</option>
                  <option value="piura">20. Piura</option>
                  <option value="puno">21. Puno</option>
                  <option value="san-martin">22. San Martín</option>
                  <option value="tacna">23. Tacna</option>
                  <option value="tumbes">24. Tumbes</option>
                  <option value="ucayali">25. Ucayali</option>
                </select>
              </div>
            </div>

            <div class="mt-4 flex flex-wrap items-start gap-x-10">
              <div class="text-left">
                <label for="provincia" class="text-sm font-normal block mb-1">Provincia</label>
                <select id="provincia" name="provincia" class="border border-gray-300 rounded px-2 py-1 min-w-[31rem] max-w-[31rem] w-full text-gray-700">
                  <option value="">Seleccione</option>
                  <option value="lima">01. Lima</option>
                  <option value="huaral">02. Huaral</option>
                  <option value="barranca">03. Barranca</option>
                  <option value="huacho">04. Huaura</option>
                  <option value="cajatambo">05. Cajatambo</option>
                  <option value="oyon">06. Oyón</option>
                  <option value="yauyos">07. Yauyos</option>
                  <option value="canete">08. Cañete</option>
                  <option value="huaura">09. Huarochirí</option>
                  <option value="canta">10. Canta</option>
                  <option value="hualmay">11. Hualmay</option>
                  <option value="barranco">12. Barranco</option>
                  <option value="chaclacayo">13. Chaclacayo</option>
                  <option value="surco">14. Santiago de Surco</option>
                  <option value="miraflores">15. Miraflores</option>
                </select>
              </div>

              <div class="text-left">
                <label for="distrito" class="text-sm font-normal block mb-1">Distrito</label>
                <select id="distrito" name="distrito" class="border border-gray-300 rounded px-2 py-1 min-w-[31rem] max-w-[31rem] w-full text-gray-700">
                  <option value="">Seleccione</option>
                  <option value="ancón">01. Ancón</option>
                  <option value="ate">02. Ate</option>
                  <option value="barranco">03. Barranco</option>
                  <option value="breña">04. Breña</option>
                  <option value="carabayllo">05. Carabayllo</option>
                  <option value="cercado">06. Cercado de Lima</option>
                  <option value="chaclacayo">07. Chaclacayo</option>
                  <option value="chorrillos">08. Chorrillos</option>
                  <option value="cieneguilla">09. Cieneguilla</option>
                  <option value="comas">10. Comas</option>
                  <option value="el-agustino">11. El Agustino</option>
                  <option value="independencia">12. Independencia</option>
                  <option value="jesus-maria">13. Jesús María</option>
                  <option value="la-molina">14. La Molina</option>
                  <option value="la-victoria">15. La Victoria</option>
                  <option value="lince">16. Lince</option>
                  <option value="los-olivos">17. Los Olivos</option>
                  <option value="lurigancho">18. Lurigancho</option>
                  <option value="lurín">19. Lurín</option>
                  <option value="magdalena">20. Magdalena del Mar</option>
                  <option value="miraflores">21. Miraflores</option>
                  <option value="pachacamac">22. Pachacámac</option>
                  <option value="pucusana">23. Pucusana</option>
                  <option value="pueblo-libre">24. Pueblo Libre</option>
                  <option value="puente-piedra">25. Puente Piedra</option>
                  <option value="punta-hermosa">26. Punta Hermosa</option>
                  <option value="punta-negra">27. Punta Negra</option>
                  <option value="rimac">28. Rímac</option>
                  <option value="san-borja">29. San Borja</option>
                  <option value="san-isidro">30. San Isidro</option>
                  <option value="san-juan-de-lurigancho">31. San Juan de Lurigancho</option>
                  <option value="san-juan-de-miraflores">32. San Juan de Miraflores</option>
                  <option value="san-luis">33. San Luis</option>
                  <option value="san-miguel">34. San Miguel</option>
                  <option value="san-martin-de-porres">35. San Martín de Porres</option>
                </select>
              </div>
            </div>

            <h4 class="text-xl font-normal text-blue-800 mt-6">Domicilio</h4>

            <!-- Botón -->
            <button onclick="toggleModal(true)" class="bg-blue-800 text-white px-4 py-2 rounded mb-4 mt-4">
              AÑADIR REGISTRO
            </button>

            <!-- Tabla -->
            <div class="overflow-x-auto mt-2">
              <table class="table-auto w-full bg-white border border-gray-300 text-sm text-left">
                <thead class="bg-gray-100 font-semibold text-sm">
                  <tr>
                    <th class="border px-2 py-2 whitespace-nowrap min-w-[80px] text-center">Orden</th>
                    <th class="border px-2 py-2 whitespace-nowrap min-w-[100px] text-center">País</th>
                    <th class="border px-2 py-2 whitespace-nowrap min-w-[120px] text-center">Departamento</th>
                    <th class="border px-2 py-2 whitespace-nowrap min-w-[120px] text-center">Provincia</th>
                    <th class="border px-2 py-2 whitespace-nowrap min-w-[200px] text-center">Distrito</th>
                    <th class="border px-2 py-2 whitespace-nowrap min-w-[100px] text-center">Tipo de Vía</th>
                    <th class="border px-2 py-2 whitespace-nowrap min-w-[160px] text-center">Nombre de la Vía</th>
                    <th class="border px-2 py-2 whitespace-nowrap min-w-[120px] text-center">Tipo</th>
                    <th class="border px-2 py-2 whitespace-nowrap min-w-[150px] text-center">Número de Inmueble</th>
                    <th class="border px-2 py-2 whitespace-nowrap min-w-[140px] text-center">Tipo de Zona</th>
                    <th class="border px-2 py-2 whitespace-nowrap min-w-[160px] text-center">Nombre de la Zona</th>
                  </tr>
                </thead>
                <tbody id="tabla-registros">
                  <!-- Aquí se agregan los datos -->
                </tbody>
              </table>
            </div>

            <div id="modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
              <div class="bg-white w-[800px] rounded shadow-lg p-6 relative">
                <h2 class="text-lg font-semibold mb-4">Agregar domicilio</h2>
                <div class="grid grid-cols-2 gap-4">
                  <!-- País -->
                  <div>
                    <label class="block text-sm font-medium mb-1">País</label>
                    <select id="modal-pais" class="w-full border border-gray-300 rounded p-2">
                      <option value="">Seleccione</option>
                      <option value="peru">Perú</option>
                      <option value="argentina">Argentina</option>
                      <option value="chile">Chile</option>
                      <option value="mexico">México</option>
                      <option value="colombia">Colombia</option>
                      <option value="ecuador">Ecuador</option>
                    </select>
                  </div>

                  <!-- Departamento -->
                  <div>
                    <label class="block text-sm font-medium mb-1">Departamento</label>
                    <select id="modal-departamento" class="w-full border border-gray-300 rounded p-2">
                      <option value="">Seleccione</option>
                      <option value="01">01 Amazonas</option>
                      <option value="02">02 Áncash</option>
                      <option value="03">03 Apurímac</option>
                      <option value="04">04 Arequipa</option>
                      <option value="05">05 Ayacucho</option>
                      <option value="06">06 Cajamarca</option>
                      <option value="07">07 Callao</option>
                      <option value="08">08 Cusco</option>
                      <option value="09">09 Huancavelica</option>
                      <option value="10">10 Huánuco</option>
                      <option value="11">11 Ica</option>
                      <option value="12">12 Junín</option>
                      <option value="13">13 La Libertad</option>
                      <option value="14">14 Lambayeque</option>
                      <option value="15">15 Lima</option>
                      <option value="16">16 Loreto</option>
                      <option value="17">17 Madre de Dios</option>
                      <option value="18">18 Moquegua</option>
                      <option value="19">19 Pasco</option>
                      <option value="20">20 Piura</option>
                      <option value="21">21 Puno</option>
                      <option value="22">22 San Martín</option>
                      <option value="23">23 Tacna</option>
                      <option value="24">24 Tumbes</option>
                      <option value="25">25 Ucayali</option>
                    </select>
                  </div>

                  <!-- Provincia -->
                  <div>
                    <label class="block text-sm font-medium mb-1">Provincia</label>
                    <select id="modal-provincia" class="w-full border border-gray-300 rounded p-2">
                      <option value="">Seleccione</option>
                      <option value="01">01 Lima</option>
                      <option value="02">02 Barranca</option>
                      <option value="03">03 Cajatambo</option>
                      <option value="04">04 Canta</option>
                      <option value="05">05 Cañete</option>
                      <option value="06">06 Huaral</option>
                      <option value="07">07 Huarochirí</option>
                      <option value="08">08 Huaura</option>
                      <option value="09">09 Oyón</option>
                      <option value="10">10 Yauyos</option>
                    </select>
                  </div>

                  <!-- Distrito -->
                  <div>
                    <label class="block text-sm font-medium mb-1">Distrito</label>
                    <select id="modal-distrito" class="w-full border border-gray-300 rounded p-2">
                      <option value="">Seleccione</option>
                      <option value="01">01 Ancón</option>
                      <option value="02">02 Ate</option>
                      <option value="03">03 Barranco</option>
                      <option value="04">04 Breña</option>
                      <option value="05">05 Carabayllo</option>
                      <option value="06">06 Chaclacayo</option>
                      <option value="07">07 Chorrillos</option>
                      <option value="08">08 Cieneguilla</option>
                      <option value="09">09 Comas</option>
                      <option value="10">10 El Agustino</option>
                      <option value="11">11 Independencia</option>
                      <option value="12">12 Jesús María</option>
                      <option value="13">13 La Molina</option>
                      <option value="14">14 La Victoria</option>
                      <option value="15">15 Lima</option>
                      <option value="16">16 Lince</option>
                      <option value="17">17 Los Olivos</option>
                      <option value="18">18 Lurigancho</option>
                      <option value="19">19 Lurín</option>
                      <option value="20">20 Magdalena del Mar</option>
                      <option value="21">21 Miraflores</option>
                      <option value="22">22 Pachacamac</option>
                      <option value="23">23 Pucusana</option>
                      <option value="24">24 Pueblo Libre</option>
                      <option value="25">25 Puente Piedra</option>
                      <option value="26">26 Punta Hermosa</option>
                      <option value="27">27 Punta Negra</option>
                      <option value="28">28 Rímac</option>
                      <option value="29">29 San Bartolo</option>
                      <option value="30">30 San Borja</option>
                      <option value="31">31 San Isidro</option>
                      <option value="32">32 San Juan de Lurigancho</option>
                      <option value="33">33 San Juan de Miraflores</option>
                      <option value="34">34 San Luis</option>
                      <option value="35">35 San Martín de Porres</option>
                      <option value="36">36 San Miguel</option>
                      <option value="37">37 Santa Anita</option>
                      <option value="38">38 Santa María del Mar</option>
                      <option value="39">39 Santa Rosa</option>
                      <option value="40">40 Santiago de Surco</option>
                      <option value="41">41 Surquillo</option>
                      <option value="42">42 Villa El Salvador</option>
                      <option value="43">43 Villa María del Triunfo</option>
                    </select>
                  </div>

                  <!-- Tipo de Vía -->
                  <div>
                    <label class="block text-sm font-medium mb-1">Tipo de Vía</label>
                    <select id="tipoVia" class="w-full border border-gray-300 rounded p-2">
                      <option value="">Seleccione</option>
                      <option value="Avenida">Avenida</option>
                      <option value="Jirón">Jirón</option>
                      <option value="Calle">Calle</option>
                      <option value="Pasaje">Pasaje</option>
                      <option value="Carretera">Carretera</option>
                      <option value="Camino">Camino</option>
                    </select>
                  </div>

                  <!-- Nombre de la Vía -->
                  <div>
                    <label class="block text-sm font-medium mb-1">Nombre de la Vía</label>
                    <input id="nombreVia" class="border-b border-gray-300 p-2 w-[23rem] outline-none" />
                  </div>

                  <!-- Tipo -->
                  <div>
                    <label class="block text-sm font-medium mb-1">Tipo</label>
                    <select id="tipo" class="w-full border border-gray-300 rounded p-2">
                      <option value="">Seleccione</option>
                      <option value="Mz">Mz</option>
                      <option value="Lt">Lt</option>
                      <option value="Departamento">Departamento</option>
                      <option value="Oficina">Oficina</option>
                    </select>
                  </div>

                  <!-- Número de Inmueble -->
                  <div>
                    <label class="block text-sm font-medium mb-1">Número de Inmueble</label>
                    <input id="numeroInmueble" class="border-b border-gray-300 p-2 w-[23rem] outline-none" />
                  </div>

                  <!-- Tipo de Zona -->
                  <div>
                    <label class="block text-sm font-medium mb-1">Tipo de Zona</label>
                    <select id="TipoZona" class="w-full border border-gray-300 rounded p-2">
                      <option value="">Seleccione</option>
                      <option value="Urbanización">Urbanización</option>
                      <option value="Residencial">Residencial</option>
                      <option value="Condominio">Condominio</option>
                      <option value="Zona Industrial">Zona Industrial</option>
                      <option value="Parque">Parque</option>
                    </select>
                  </div>

                  <!-- Nombre de la Zona -->
                  <div>
                    <label class="block text-sm font-medium mb-1">Nombre de la Zona</label>
                    <input id="NombreZona" class="border-b border-gray-300 p-2 w-[23rem] outline-none" />
                  </div>
                </div>

                <div class="flex justify-end gap-4 mt-6">
                  <button onclick="guardarRegistro()" class="text-blue-700 font-semibold">GUARDAR</button>
                  <button onclick="toggleModal(false)" class="text-gray-700">CANCELAR</button>
                </div>
              </div>
            </div>

            <h5 class="text-xl font-normal text-blue-800 mt-6">Familiar</h5>

            <button
              onclick="abrirModalFamiliarRegistro(true)"
              class="bg-blue-800 text-white px-4 py-2 rounded mb-4 mt-4">
              AÑADIR REGISTRO
            </button>

            <div class="overflow-x-auto border border-gray-300 rounded">
              <table class="w-full border-collapse border border-gray-300 text-sm text-left">
                <thead class="bg-gray-100">
                  <tr>
                    <th class="border px-2 py-2 min-w-[80px] text-center">Orden</th>
                    <th class="border px-2 py-2 min-w-[180px] text-center">Apellidos y Nombres</th>
                    <th class="border px-2 py-2 min-w-[120px] text-center">Parentesco</th>
                    <th class="border px-2 py-2 min-w-[180px] text-center">Fecha de Nacimiento</th>
                    <th class="border px-2 py-2 min-w-[160px] text-center">Estado Civil</th>
                    <th class="border px-2 py-2 min-w-[200px] text-center">Nivel de Estudios</th>
                    <th class="border px-2 py-2 min-w-[140px] text-center">Ocupación</th>
                    <th class="border px-2 py-2 min-w-[200px] text-center">
                      ¿Depende económicamente de Ud.?
                    </th>
                  </tr>
                </thead>
                <tbody id="tabla-registros-familiar">
                  <!-- Aquí se insertarán las filas -->
                </tbody>
              </table>
            </div>


            <!-- Modal de familiar -->
            <div id="ventana-familiar" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
              <div class="bg-white w-[800px] rounded shadow-lg p-6 relative">
                <h2 class="text-lg font-semibold mb-4">Agregar familiar</h2>

                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium mb-1">Apellidos y Nombres</label>
                    <input id="campo-nombre-familiar" type="text" class="w-full border-b border-gray-300 p-2">
                  </div>

                  <div>
                    <label class="block text-sm font-medium mb-1">Parentesco</label>
                    <select id="campo-parentesco-familiar" class="w-full border border-gray-300 rounded p-2">
                      <option value="">Seleccione</option>
                      <option value="padre">Padre</option>
                      <option value="madre">Madre</option>
                      <option value="hermano">Hermano(a)</option>
                      <option value="hijo">Hijo(a)</option>
                      <option value="conyuge">Cónyuge</option>
                      <option value="otro">Otro</option>
                    </select>
                  </div>

                  <div>
                    <label class="block text-sm font-medium mb-1">Fecha de Nacimiento</label>
                    <input id="campo-fecha-familiar" type="date" class="w-full border-b border-gray-300 p-2">
                  </div>

                  <div>
                    <label class="block text-sm font-medium mb-1">Estado Civil</label>
                    <select id="campo-estado-familiar" class="w-full border border-gray-300 rounded p-2">
                      <option value="">Seleccione</option>
                      <option value="soltero">Soltero(a)</option>
                      <option value="casado">Casado(a)</option>
                      <option value="viudo">Viudo(a)</option>
                      <option value="divorciado">Divorciado(a)</option>
                      <option value="conviviente">Conviviente</option>
                    </select>
                  </div>

                  <div>
                    <label class="block text-sm font-medium mb-1">Nivel de Estudios</label>
                    <select id="campo-estudios-familiar" class="w-full border border-gray-300 rounded p-2">
                      <option value="">Seleccione</option>
                      <option value="primaria-incompleta">Primaria incompleta</option>
                      <option value="primaria-completa">Primaria completa</option>
                      <option value="secundaria-incompleta">Secundaria incompleta</option>
                      <option value="secundaria-completa">Secundaria completa</option>
                      <option value="tecnico">Técnico</option>
                      <option value="universitario">Universitario</option>
                      <option value="postgrado">Postgrado</option>
                    </select>
                  </div>


                  <div>
                    <label class="block text-sm font-medium mb-1">Ocupación</label>
                    <input id="campo-ocupacion-familiar" type="text" class="w-full border-b border-gray-300 p-2">
                  </div>

                  <div>
                    <label class="block text-sm font-medium mb-1">¿Depende económicamente?</label>
                    <div class="flex items-center gap-4">
                      <label class="flex items-center gap-2">
                        <input type="radio" name="campo-depende-familiar" value="Sí" class="text-blue-600">
                        Sí
                      </label>
                      <label class="flex items-center gap-2">
                        <input type="radio" name="campo-depende-familiar" value="No" class="text-blue-600">
                        No
                      </label>
                    </div>
                  </div>

                </div>

                <div class="flex justify-end gap-4 mt-6">
                  <button onclick="guardarFamiliarEnTabla()" class="text-blue-700 font-semibold">GUARDAR</button>
                  <button onclick="abrirModalFamiliarRegistro(false)" class=" text-gray-700">CANCELAR</button>
                </div>
              </div>
            </div>

            <h3 class="text-xl font-normal text-blue-800 mt-6">1.1.-PERSONAS A COMUNICAR EN CASO DE EMERGENCIA:</h3>

            <div class="mt-6">
              <h2 class="text-base font-normal mb-2 text-blue-800 ">Contacto 3 <span class="text-blue-800">(*)</span></h2>
              <div class="flex flex-wrap items-start gap-x-6 gap-y-4">
                <!-- Apellidos y Nombres -->
                <div class="text-left mr-2">
                  <label for="campo-nombre-familiar" class="text-sm font-normal block mb-1">
                    Apellidos y Nombres
                  </label>
                  <input id="campo-nombre-familiar" name="nombre-familiar" type="text"
                    class="border-b focus:outline-none px-1 py-1 min-w-[29rem] max-w-[29rem] w-full">
                </div>

                <!-- Parentesco -->
                <div class="text-left mr-1">
                  <label for="campo-parentesco-familiar" class="text-sm font-normal block mb-1">
                    Parentesco
                  </label>
                  <input id="campo-parentesco-familiar" name="parentesco-familiar" type="text"
                    class="border-b  focus:outline-none px-1 py-1 min-w-[16rem] max-w-[16rem] w-full">
                </div>

                <!-- Celular -->
                <div class="text-left">
                  <label for="campo-celular-familiar" class="text-sm font-normal block mb-1">
                    Celular
                  </label>
                  <input id="campo-celular-familiar" name="celular-familiar" type="text"
                    class="border-b focus:outline-none px-3 py-1 min-w-[16rem] max-w-[16rem] w-full">
                </div>
              </div>
            </div>

            <div class="mt-6">
              <h2 class="text-base font-normal mb-2 text-blue-800 ">Contacto 3 <span class="text-blue-800">(*)</span></h2>
              <div class="flex flex-wrap items-start gap-x-6 gap-y-4">
                <!-- Apellidos y Nombres -->
                <div class="text-left mr-2">
                  <label for="campo-nombre-familiar" class="text-sm font-normal block mb-1">
                    Apellidos y Nombres
                  </label>
                  <input id="campo-nombre-familiar" name="nombre-familiar" type="text"
                    class="border-b focus:outline-none px-1 py-1 min-w-[29rem] max-w-[29rem] w-full">
                </div>

                <!-- Parentesco -->
                <div class="text-left mr-1">
                  <label for="campo-parentesco-familiar" class="text-sm font-normal block mb-1">
                    Parentesco
                  </label>
                  <input id="campo-parentesco-familiar" name="parentesco-familiar" type="text"
                    class="border-b  focus:outline-none px-1 py-1 min-w-[16rem] max-w-[16rem] w-full">
                </div>

                <!-- Celular -->
                <div class="text-left">
                  <label for="campo-celular-familiar" class="text-sm font-normal block mb-1">
                    Celular
                  </label>
                  <input id="campo-celular-familiar" name="celular-familiar" type="text"
                    class="border-b focus:outline-none px-3 py-1 min-w-[16rem] max-w-[16rem] w-full">
                </div>
              </div>
            </div>

            <div class="mt-6">
              <h2 class="text-base font-normal mb-2 text-blue-800 ">Contacto 3 <span class="text-blue-800">(*)</span></h2>
              <div class="flex flex-wrap items-start gap-x-6 gap-y-4">
                <!-- Apellidos y Nombres -->
                <div class="text-left mr-2">
                  <label for="campo-nombre-familiar" class="text-sm font-normal block mb-1">
                    Apellidos y Nombres
                  </label>
                  <input id="campo-nombre-familiar" name="nombre-familiar" type="text"
                    class="border-b focus:outline-none px-1 py-1 min-w-[29rem] max-w-[29rem] w-full">
                </div>

                <!-- Parentesco -->
                <div class="text-left mr-1">
                  <label for="campo-parentesco-familiar" class="text-sm font-normal block mb-1">
                    Parentesco
                  </label>
                  <input id="campo-parentesco-familiar" name="parentesco-familiar" type="text"
                    class="border-b  focus:outline-none px-1 py-1 min-w-[16rem] max-w-[16rem] w-full">
                </div>

                <!-- Celular -->
                <div class="text-left">
                  <label for="campo-celular-familiar" class="text-sm font-normal block mb-1">
                    Celular
                  </label>
                  <input id="campo-celular-familiar" name="celular-familiar" type="text"
                    class="border-b focus:outline-none px-3 py-1 min-w-[16rem] max-w-[16rem] w-full">
                </div>
              </div>
            </div>

            <h4 class="mt-6 text-xl font-normal text-blue-800">2.-DATOS LABORALES</h4>

            <div class="mt-4 flex flex-wrap items-start gap-x-6">
              <div class="text-left">
                <label for="condicion" class="text-sm font-normal block mb-1">Condicion (C/N)</label>
                <select id="condicion" class="border border-gray-300 rounded p-2 w-56">
                  <option value="">Seleccione</option>
                  <option value="Contratado">Contratado</option>
                  <option value="Nombrado">Nombrado</option>
                  <option value="Independiente">Independiente</option>
                  <option value="Practicante">Practicante</option>
                  <option value="Temporal">Temporal</option>
                  <option value="Voluntario">Voluntario</option>
                </select>
              </div>

              <div class="text-left ml-4">
                <label for="Categoria" class="text-sm font-normal block mb-1">Categoria</label>
                <select id="Categoria" class="border border-gray-300 rounded p-2 w-56">
                  <option value="">Seleccione</option>
                  <option value="Planilla">Planilla</option>
                  <option value="Locación de servicios">Locación de servicios</option>
                  <option value="Honorarios">Honorarios</option>
                  <option value="Por obra">Por obra</option>
                  <option value="Comisión">Comisión</option>
                </select>
              </div>

              <div class="text-left ml-4">
                <label for="Dedicacion" class="text-sm font-normal block mb-1">Dedicacion</label>
                <select id="Dedicacion" class="border border-gray-300 rounded p-2 w-56  ">
                  <option value="">Seleccione</option>
                  <option value="B1">B1</option>
                  <option value="B2">B2</option>
                  <option value="B3">B3</option>
                  <option value="Tiempo completo">Tiempo completo</option>
                  <option value="Medio tiempo">Medio tiempo</option>
                  <option value="Parcial">Parcial</option>
                  <option value="Por horas">Por horas</option>
                </select>
              </div>

              <div class="text-left ml-4">
                <label for="horas" class="text-sm font-normal block mb-1">
                  Horas
                </label>
                <input id="horas"
                  name="horas"
                  type="number" value="32"
                  class="border-b bg-gray-100 focus:outline-none px-2 py-2 min-w-[14rem] max-w-[14rem] w-full">
              </div>

              <div class="text-left mt-4">
                <label for="horas lectivas" class="text-sm font-normal block mb-1">
                  Horas lectivas
                </label>
                <input id="horas lectivas"
                  name="horas lectivas"
                  type="number" value="16"
                  class="border-b bg-gray-100 focus:outline-none px-2 py-2 min-w-[14rem] max-w-[14rem] w-full">
              </div>

              <div class="text-left mt-4 ml-4">
                <label for="Dependencia donde labora (Actual)" class="text-sm font-normal block mb-1">
                  Dependencia donde labora (Actual)
                </label>
                <input id="Dependencia donde labora (Actual)"
                  name="Dependencia donde labora (Actual)"
                  type="text"
                  class="border-b focus:outline-none px-2 py-2 min-w-[30rem] max-w-[30rem] w-full">
              </div>

              <div class="invisible w-56"></div>

              <div class="text-left mt-4">
                <label class="text-sm font-normal block mb-2.5">Fecha Ingreso FIM</label>
                <input type="date" value="1975-02-16"
                  class="border-b focus:outline-none px-1 py-1 min-w-[14rem] max-w-[16rem] w-full">
              </div>

              <div class="text-left mt-4 ml-4">
                <label class="text-sm font-normal block mb-2.5">Fecha. Nombramiento</label>
                <input type="date" value="1975-02-16"
                  class="border-b focus:outline-none px-1 py-1 min-w-[14rem] max-w-[16rem] w-full">
              </div>

              <div class="text-left mt-4 ml-4">
                <label for="RegimenPensionario" class="text-sm font-normal block mb-1">Régimen Pensionario</label>
                <select id="RegimenPensionario" class="border border-gray-300 rounded p-2 w-56">
                  <option value="">Seleccione</option>
                  <option value="AFP">AFP</option>
                  <option value="ONP">ONP</option>
                  <option value="Sin regimen">Sin régimen</option>
                  <option value="Privado">Privado</option>
                  <option value="Exonerado">Exonerado</option>
                </select>
              </div>

              <div class="invisible w-56"></div>

              <div class="text-left mt-4">
                <label for="AFP (Nombre)" class="text-sm font-normal block mb-1">
                  AFP (Nombre)
                </label>
                <input id="AFP (Nombre)"
                  name="AFP (Nombre)"
                  type="text"
                  class="border-b focus:outline-none px-2 py-2 min-w-[14rem] max-w-[14rem] w-full">
              </div>

              <div class="text-left mt-4 ml-4">
                <label for="Cod.AFP" class="text-sm font-normal block mb-1">
                  Cod.AFP
                </label>
                <input id="Cod.AFP"
                  name="Cod.AFP"
                  type="text"
                  class="border-b focus:outline-none px-2 py-2 min-w-[14rem] max-w-[14rem] w-full">
              </div>

              <div class="text-left mt-4 ml-4">
                <label for="Cod.EsSalud" class="text-sm font-normal block mb-1">
                  Cod.EsSalud
                </label>
                <input id="Cod.EsSalud"
                  name="Cod.EsSalud"
                  type="text"
                  class="border-b focus:outline-none px-2 py-2 min-w-[14rem] max-w-[14rem] w-full">
              </div>

              <div class="text-left mt-4 ml-4">
                <label for="Otro Tipo de Seguro" class="text-sm font-normal block mb-1">
                  Otro Tipo de Seguro
                </label>
                <input id="Otro Tipo de Seguro"
                  name="Otro Tipo de Seguro"
                  type="text" value="-"
                  class="border-b focus:outline-none px-2 py-2 min-w-[14rem] max-w-[14rem] w-full">
              </div>

            </div>

          </div>

          <!-- TAB 2 -->
          <div id="tab2" class="hidden rounded-b-md p-4 mt-px bg-white relative">
            <h2 class="text-lg font-normal text-blue-800">3.-DATOS DE FORMACION PROFESIONAL:
              Indicar Grados y Titulos obtenidos, señalando Fechas de Revalidacion, para el caso de Titulos y Grados
              otorgados en el Extranjero</h2>

            <button id="btnAbrirModal" class="bg-blue-800 text-white px-4 py-2 rounded mb-4 mt-4">
              AÑADIR REGISTRO
            </button>

            <div class="overflow-x-auto border border-gray-300 rounded">
              <table class="w-full border-collapse border border-gray-300 text-sm text-left">
                <thead class="bg-gray-100">
                  <tr>
                    <th class="border px-2 py-2 min-w-[80px] text-center">Orden</th>
                    <th class="border px-2 py-2 min-w-[180px] text-center">Formacion Profesional</th>
                    <th class="border px-2 py-2 min-w-[120px] text-center">Pais</th>
                    <th class="border px-2 py-2 min-w-[180px] text-center">Universidad</th>
                    <th class="border px-2 py-2 min-w-[160px] text-center">Especialidad</th>
                    <th class="border px-2 py-2 min-w-[200px] text-center">Fecha Inicio</th>
                    <th class="border px-2 py-2 min-w-[140px] text-center">Fecha Final</th>
                    <th class="border px-2 py-2 min-w-[200px] text-center">Grado Obtenido</th>
                    <th class="border px-2 py-2 min-w-[200px] text-center">Documentos Sustentatorio</th>
                    <th class="border px-2 py-2 min-w-[200px] text-center">Observacion</th>
                    <th class="border px-2 py-2 min-w-[200px] text-center">Opciones</th>
                  </tr>
                </thead>
                <tbody id="tablaFormacion"></tbody>
                <!-- Aquí se insertarán las filas -->
                </tbody>
              </table>
            </div>

            <!-- Modal -->
            <div id="modalFormacion"
              class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
              <div class="bg-white w-[900px] rounded shadow-lg p-6 relative mt-32">
                <h2 class="text-lg font-semibold mb-4">Agregar formación profesional</h2>

                <div class="grid grid-cols-2 gap-4">
                  <!-- Formación -->
                  <div>
                    <label class="block text-sm font-medium mb-1">Formación profesional</label>
                    <select id="inpFormacion" class="w-full border border-gray-300 rounded p-2">
                      <option value="pregrado">Pregrado</option>
                      <option value="maestria">Maestría</option>
                      <option value="doctorado">Doctorado</option>
                      <option value="titulo profesional">Título Profesional</option>

                    </select>
                  </div>

                  <!-- País -->
                  <div>
                    <label class="block text-sm font-medium mb-1">País</label>
                    <select id="inpPais" class="w-full border border-gray-300 rounded p-2">
                      <option value="peru">Perú</option>
                      <option value="chile">Chile</option>
                      <option value="argentina">Argentina</option>
                      <option value="eeuu">EE.UU.</option>
                    </select>
                  </div>

                  <!-- Universidad -->
                  <div>
                    <label class="block text-sm font-medium mb-1">Universidad</label>
                    <input id="inpUniversidad" type="text" class="w-full border-b border-gray-300 p-2">
                  </div>

                  <!-- Especialidad -->
                  <div>
                    <label class="block text-sm font-medium mb-1">Especialidad</label>
                    <input id="inpEspecialidad" type="text" class="w-full border-b border-gray-300 p-2">
                  </div>

                  <!-- Fechas -->
                  <div>
                    <label class="text-sm font-normal block mb-1">Fecha Inicio</label>
                    <input id="inpInicio" type="date"
                      class="border-b focus:outline-none px-1 py-1 min-w-[14rem] w-full">
                  </div>

                  <div>
                    <label class="text-sm font-normal block mb-1">Fecha Final</label>
                    <input id="inpFinal" type="date"
                      class="border-b focus:outline-none px-1 py-1 min-w-[14rem] w-full">
                  </div>

                  <!-- Grado Obtenido -->
                  <div>
                    <label class="block text-sm font-medium mb-1">Grado Obtenido</label>
                    <input id="inpGrado" type="text" class="w-full border-b border-gray-300 p-2">
                  </div>

                  <!-- Documento Sustentatorio con ícono -->
                  <div>
                    <label class="block text-sm font-medium mb-1">Documento Sustentatorio</label>
                    <div class="flex flex-col items-end">
                      <input id="inpDocumento" type="file" class="hidden">
                      <button type="button" id="btnUpload"
                        class="border border-gray-300 py-2 px-4 rounded hover:bg-gray-100 transition">
                        <i class="fa-solid fa-cloud-arrow-up text-gray-700"></i>
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Observación -->
                <div class="mt-4">
                  <label class="block text-sm font-medium mb-1">Observación</label>
                  <textarea id="inpObservacion" rows="3"
                    class="w-full border border-gray-300 rounded p-2"></textarea>
                </div>

                <div class="flex justify-end gap-4 mt-6">
                  <button id="btnGuardar" class="text-blue-700 font-semibold">GUARDAR</button>
                  <button id="btnCancelar" class="text-gray-700">CANCELAR</button>
                </div>
              </div>
            </div>
          </div>

          <!-- TAB 3 -->
          <div id="tab3" class="hidden rounded-b-md p-4 mt-px bg-white relative">
            <h2 class="text-xl font-semibold text-blue-700">3. Tercera parte</h2>
            <p class="mt-2">Contenido de la tercera pestaña.</p>
          </div>

          <!-- TAB 4 -->
          <div id="tab4" class="hidden rounded-b-md p-4 mt-px bg-white relative">
            <h2 class="text-xl font-semibold text-blue-700">4. Cuarta parte</h2>
            <p class="mt-2">Contenido de la cuarta pestaña.</p>
          </div>
        </div>
      </div>

      <script>
        function showTab(tabNumber) {
          for (let i = 1; i <= 4; i++) {
            document.getElementById(`tab${i}`).classList.add('hidden');
            document.getElementById(`btn${i}`).className =
              'px-4 py-2 text-blue-500 hover:text-blue-600 transition';
          }
          document.getElementById(`tab${tabNumber}`).classList.remove('hidden');
          document.getElementById(`btn${tabNumber}`).className =
            'px-4 py-2 border-t border-l border-r border-gray-300 bg-white rounded-t-md text-black font-semibold z-10 -mb-px relative';
        }
      </script>

      <script>
        let orden = 1;

        function toggleModal(show) {
          document.getElementById('modal').classList.toggle('hidden', !show);
        }

        function guardarRegistro() {
          // Lista de campos obligatorios (cambia las IDs según tu formulario)
          const camposObligatorios = [
            'modal-pais',
            'modal-departamento',
            'modal-provincia',
            'modal-distrito',
            'tipoVia',
            'nombreVia',
            'tipo',
            'numeroInmueble',
            'TipoZona',
            'NombreZona'
          ];

          // Verificar si hay campos vacíos
          let faltanDatos = camposObligatorios.some(id => {
            const el = document.getElementById(id);
            return !el.value || el.value.trim() === '';
          });

          if (faltanDatos) {
            alert("⚠️ Por favor, complete todos los campos obligatorios antes de guardar.");
            return; // Detiene el guardado
          }

          const tabla = document.getElementById('tabla-registros');
          const fila = document.createElement('tr');

          const getText = id => document.getElementById(id).options?.[document.getElementById(id).selectedIndex]?.text || '';
          const getVal = id => document.getElementById(id).value;

          fila.innerHTML = `
        <td class="border px-4 py-2">${orden++}</td>
        <td class="border px-4 py-2">${getText('modal-pais')}</td>
        <td class="border px-4 py-2">${getText('modal-departamento')}</td>
        <td class="border px-4 py-2">${getText('modal-provincia')}</td>
        <td class="border px-4 py-2">${getText('modal-distrito')}</td>
        <td class="border px-4 py-2">${getVal('tipoVia')}</td>
        <td class="border px-4 py-2">${getVal('nombreVia')}</td>
        <td class="border px-4 py-2">${getVal('tipo')}</td>
        <td class="border px-4 py-2">${getVal('numeroInmueble')}</td>
        <td class="border px-4 py-2">${getVal('TipoZona')}</td>
        <td class="border px-4 py-2">${getVal('NombreZona')}</td>
      `;

          tabla.appendChild(fila);
          toggleModal(false);
        }
      </script>


      <script>
        function abrirModalFamiliarRegistro(mostrar) {
          const modal = document.getElementById('ventana-familiar');
          modal.classList.toggle('hidden', !mostrar);
        }

        function guardarFamiliarEnTabla() {
          const nombre = document.getElementById('campo-nombre-familiar').value;
          const parentesco = document.getElementById('campo-parentesco-familiar').value;
          const fecha = document.getElementById('campo-fecha-familiar').value;
          const estado = document.getElementById('campo-estado-familiar').value;
          const estudios = document.getElementById('campo-estudios-familiar').value;
          const ocupacion = document.getElementById('campo-ocupacion-familiar').value;
          const depende = document.querySelector('input[name="campo-depende-familiar"]:checked')?.value || '';

          if (!nombre || !parentesco || !fecha) {
            alert('⚠️ Por favor,Complete los campos obligatorios.');
            return;
          }

          // Reemplazar guiones por espacios
          const parentescoLimpio = parentesco.replace(/-/g, " ");
          const estadoLimpio = estado.replace(/-/g, " ");
          const estudiosLimpio = estudios.replace(/-/g, " ");
          const ocupacionLimpio = ocupacion.replace(/-/g, " ");
          const dependeLimpio = depende.replace(/-/g, " ");

          // Cambiar formato de fecha a dd/mm/yyyy
          const fechaFormato = fecha.split("-").reverse().join("/");

          const tabla = document.getElementById('tabla-registros-familiar');
          const fila = document.createElement('tr');

          fila.innerHTML = `
      <td class="border px-2 py-2 text-center">${tabla.rows.length + 1}</td>
      <td class="border px-2 py-2">${nombre}</td>
      <td class="border px-2 py-2">${parentescoLimpio}</td>
      <td class="border px-2 py-2">${fechaFormato}</td>
      <td class="border px-2 py-2">${estadoLimpio}</td>
      <td class="border px-2 py-2">${estudiosLimpio}</td>
      <td class="border px-2 py-2">${ocupacionLimpio}</td>
      <td class="border px-2 py-2">${dependeLimpio}</td>
      `;

          tabla.appendChild(fila);
          abrirModalFamiliarRegistro(false);
        }
      </script>

      <script>
        const btnAbrirModal = document.getElementById("btnAbrirModal");
        const modalFormacion = document.getElementById("modalFormacion");
        const btnCancelar = document.getElementById("btnCancelar");
        const btnGuardar = document.getElementById("btnGuardar");
        const tablaFormacion = document.getElementById("tablaFormacion");

        let contador = 1;

        // Abrir modal
        btnAbrirModal.addEventListener("click", () => {
          modalFormacion.classList.remove("hidden");
        });

        // Cerrar modal
        btnCancelar.addEventListener("click", () => {
          modalFormacion.classList.add("hidden");
        });

        // Guardar registro
        btnGuardar.addEventListener("click", () => {
          const formacion = document.getElementById("inpFormacion").value.trim();
          const pais = document.getElementById("inpPais").value.trim();
          const universidad = document.getElementById("inpUniversidad").value.trim();
          const especialidad = document.getElementById("inpEspecialidad").value.trim();
          const inicio = document.getElementById("inpInicio").value.trim();
          const final = document.getElementById("inpFinal").value.trim();
          const grado = document.getElementById("inpGrado").value.trim();
          const documento = document.getElementById("inpDocumento").value.split("\\").pop() || "N/A";
          const observacion = document.getElementById("inpObservacion").value.trim();

          // Validación de campos obligatorios
          if (!formacion || !pais || !universidad || !especialidad || !inicio || !final || !grado) {
            alert("⚠️ Por favor completa todos los campos obligatorios.");
            return; // No continúa si falta algo
          }

          const newRow = document.createElement("tr");
          newRow.innerHTML = `
      <td class="border px-2 py-2 text-center">${contador++}</td>
      <td class="border px-2 py-2">${formacion}</td>
      <td class="border px-2 py-2">${pais}</td>
      <td class="border px-2 py-2">${universidad}</td>
      <td class="border px-2 py-2">${especialidad}</td>
      <td class="border px-2 py-2">${inicio}</td>
      <td class="border px-2 py-2">${final}</td>
      <td class="border px-2 py-2">${grado}</td>
      <td class="border px-2 py-2">${documento}</td>
      <td class="border px-2 py-2">${observacion}</td>
      <td class="border px-2 py-2 text-center space-x-2">
        <button class="bg-blue-800 text-white p-2 rounded">
          <i class="fa-solid fa-pencil"></i>
        </button>
        <button class="bg-blue-800 text-white p-2 rounded">
          <i class="fa-solid fa-minus"></i>
        </button>
      </td>
    `;
          tablaFormacion.appendChild(newRow);

          // Cerrar modal después de guardar
          modalFormacion.classList.add("hidden");

          // (Opcional) limpiar campos del modal
          document.getElementById("inpUniversidad").value = "";
          document.getElementById("inpEspecialidad").value = "";
          document.getElementById("inpInicio").value = "";
          document.getElementById("inpFinal").value = "";
          document.getElementById("inpGrado").value = "";
          document.getElementById("inpDocumento").value = "";
          document.getElementById("inpObservacion").value = "";
        });
      </script>

      <script>
        function toggleMenu() {
          const menu = document.getElementById('menuGeneral');
          const arrow = document.getElementById('arrowIcon');

          menu.classList.toggle('hidden');
          arrow.classList.toggle('rotate-180');
        }
      </script>

      <script>
        // Mostrar/ocultar menú al hacer clic en los tres puntitos
        const menuButton = document.getElementById('menuButton');
        const menu = document.getElementById('menu');

        menuButton.addEventListener('click', () => {
          menu.classList.toggle('hidden');
        });

        // Cerrar el menú si haces clic fuera
        window.addEventListener('click', (e) => {
          if (!menu.contains(e.target) && !menuButton.contains(e.target)) {
            menu.classList.add('hidden');
          }
        });
      </script>

  </body>

  </html>
