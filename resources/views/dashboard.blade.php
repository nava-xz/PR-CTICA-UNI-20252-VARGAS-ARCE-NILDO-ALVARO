<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dash</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-100 min-h-screen flex">

  @include('layouts.sidebar')

  <!-- Sección Horario de Clase -->
  <main class="flex-1 p-6">
    <!-- Header -->
    <header class="bg-blue-700 text-white px-6 py-3 flex items-center justify-between rounded-md mb-6">
      <h1 class="font-semibold">OBREGON RAMOS, MAXIMO</h1>

      
      <button id="menuButton" class="p-2 rounded-md hover:bg-blue-800">
        <span class="text-2xl font-bold"></span>
        <i class="fa-solid fa-bars"></i>
      </button>
    </header>

    <!-- Título y nota -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
      <div>
        <h2 class="text-2xl font-semibold">Horario de clase</h2>
        <p class="text-sm text-red-500">Nota: Presione en los cuadros de colores para listar alumnos</p>
      </div>
      <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded mt-2 md:mt-0">📄 Descargar PDF</button>
    </div>

    <!-- Selector y estado -->
    <div class="flex items-center justify-between mb-4">
      <select class="border rounded px-2 py-1">
        <option>20222</option>
      </select>
      <span class="font-semibold text-blue-700">DEFINITIVO</span>
    </div>

    <!-- Carga horaria -->
    <div class="text-right mb-4">
      <span class="font-semibold">CARGA HORARIA: 16 HRS</span>
    </div>

    <!-- Tabla -->
    <div class="overflow-x-auto">
      <table class="table-fixed border-collapse border border-gray-300 w-full text-sm text-center">
        <thead class="bg-gray-100">
          <tr>
            <th class="border border-gray-300 px-2 py-1">HORA</th>
            <th class="border border-gray-300 px-2 py-1">LUNES</th>
            <th class="border border-gray-300 px-2 py-1">MARTES</th>
            <th class="border border-gray-300 px-2 py-1">MIERCOLES</th>
            <th class="border border-gray-300 px-2 py-1">JUEVES</th>
            <th class="border border-gray-300 px-2 py-1">VIERNES</th>
            <th class="border border-gray-300 px-2 py-1">SABADO</th>
            <th class="border border-gray-300 px-2 py-1">DOMINGO</th>
          </tr>
        </thead>
        <tbody>
          <!-- 07:30 -->
          <tr>
            <td class="border border-gray-300 px-2 py-2">07:30</td>
            <td class="border border-gray-300"></td>
            <td rowspan="2" class="border border-gray-300 bg-blue-200 align-middle"> 
              (9) MSC10-C/D<br>(Virtual-TP)
            </td>
            <td rowspan="2" class="border border-gray-300 bg-blue-200 align-middle">
              (12) MSC10-E<br>(Virtual-TP)
            </td>
            <td class="border border-gray-300"></td>
            <td rowspan="2" class="border border-gray-300 bg-blue-200 align-middle">
              (29) BIO14-F<br>(Virtual-TP)
            </td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
          </tr>
          <!-- 08:09 -->
          <tr>
            <td class="border border-gray-300 px-2 py-2">08:09</td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
          </tr>
          <!-- 10:11 -->
          <tr>
            <td class="border border-gray-300 px-2 py-2">10:11</td>
            <td class="border border-gray-300"></td>
            <td rowspan="2" class="border border-gray-300 bg-blue-200 align-middle">
              (12) MSC10-C<br>(Virtual-TP)
            </td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
            <td rowspan="2" class="border border-gray-300 bg-blue-200 align-middle">
              (29) BIO14-F<br>(Virtual-TP)
            </td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
          </tr>
          <!-- 11:12 -->
          <tr>
            <td class="border border-gray-300 px-2 py-2">11:12</td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
          </tr>
          <!-- 15:17 -->
          <tr>
            <td class="border border-gray-300 px-2 py-2">15:17</td>
            <td class="border border-gray-300"></td>
            <td rowspan="2" class="border border-gray-300 bg-blue-200 align-middle">
              (15) MB154-C<br>(Virtual-TP)
            </td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
          </tr>
          <!-- 16:19 -->
          <tr>
            <td class="border border-gray-300 px-2 py-2">16:19</td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
            <td rowspan="2" class="border border-gray-300 bg-blue-200 align-middle">
              (15) MB154-C<br>(Virtual-TP)
            </td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
          </tr>
          <!-- 18:20 -->
          <tr>
            <td class="border border-gray-300 px-2 py-2">18:20</td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
            <td class="border border-gray-300"></td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>

<div class="relative inline-block text-left">
        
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
