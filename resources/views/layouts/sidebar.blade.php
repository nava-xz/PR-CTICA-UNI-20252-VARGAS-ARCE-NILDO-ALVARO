<!-- resources/views/layouts/sidebar.blade.php -->

<aside class="w-72 bg-white shadow-lg p-4 rounded-lg">
  <div class="flex items-center gap-4 mb-6">    
    <img src="https://yt3.ggpht.com/a/AATXAJwdjjeZpwQGMp3PqNS_0QyzymogbfzmcgYVNpmq=s900-c-k-c0xffffffff-no-rj-mo" 
         alt="Logo UNI EARPFIM" 
         class="w-12 h-12 object-contain" />
    <div>
      <h2 class="text-lg font-bold text-black leading-tight">UNI EARPFIM</h2>
      <p class="text-sm font-bold text-black">DOCENTE</p>
    </div>
  </div>

  <div class="space-y-2 text-sm">
    <!-- Sección General -->
    <details open class="group">
      <summary class="flex items-center justify-between cursor-pointer font-semibold p-2 bg-white hover:bg-gray-100 border rounded">
        <span><i class="fa-solid fa-briefcase mr-2"></i>General</span>
        <i class="fa-solid fa-chevron-down group-open:rotate-180 transition-transform duration-200"></i>
      </summary>

      <nav class="mt-2 ml-4 space-y-1 text-gray-700">
        <a href="#" class="flex items-center p-2 hover:bg-gray-200 rounded"><i class="fa-solid fa-desktop mr-2"></i>Aula virtual FIM</a>
        <a href="{{ route('info') }}" class="flex items-center p-2 hover:bg-gray-200 rounded"><i class="fa-solid fa-circle-info mr-2"></i>Información Docente</a>
        <a href="{{ route('dashboard') }}" class="flex items-center p-2 hover:bg-gray-200 rounded"><i class="fa-solid fa-calendar-days mr-2"></i>Mi Horario de Clases</a>
        <a href="#" class="flex items-center p-2 hover:bg-gray-200 rounded"><i class="fa-solid fa-book mr-2"></i>Mis Cursos Asignados</a>
        <a href="#" class="flex items-center p-2 hover:bg-gray-200 rounded"><i class="fa-solid fa-users mr-2"></i>Tutoria Alumnos</a>
        <a href="{{ route('asistencia') }}" class="flex items-center p-2 hover:bg-gray-200 rounded"><i class="fa-solid fa-book-open mr-2"></i>Asistencia</a>
        <a href="#" class="flex items-center p-2 hover:bg-gray-200 rounded"><i class="fa-solid fa-file-alt mr-2"></i>Mis Syllabus</a>
        <a href="#" class="flex items-center p-2 hover:bg-gray-200 rounded"><i class="fa-solid fa-link mr-2"></i>Cargar Notas DIRCE</a>
        <a href="#" class="flex items-center p-2 hover:bg-gray-200 rounded"><i class="fa-solid fa-book-open-reader mr-2"></i>Biblioteca Virtual</a>
        <a href="#" class="flex items-center p-2 hover:bg-gray-200 rounded"><i class="fa-solid fa-clock mr-2"></i>Mi Disponibilidad</a>
        <a href="#" class="flex items-center p-2 hover:bg-gray-200 rounded"><i class="fa-solid fa-comment-dots mr-2"></i>Reclamo del reclamo <small class="ml-1">docente</small></a>
        <a href="#" class="flex items-center p-2 hover:bg-gray-200 rounded"><i class="fa-solid fa-circle-question mr-2"></i>Ayuda en Aula</a>
        <a href="#" class="flex items-center p-2 hover:bg-gray-200 rounded"><i class="fa-solid fa-laptop mr-2"></i>Aula virtual Titulación</a>
      </nav>
    </details>

    <!-- Sección Administrador -->
    <details class="group">
      <summary class="flex items-center justify-between cursor-pointer font-semibold p-2 bg-white hover:bg-gray-100 border rounded">
        <span><i class="fa-solid fa-user-shield mr-2"></i>Administrador</span>
        <i class="fa-solid fa-chevron-down group-open:rotate-180 transition-transform duration-200"></i>
      </summary>
      <nav class="mt-2 ml-4 space-y-1 text-gray-700">
        <a href="#" class="block p-2 hover:bg-gray-200 rounded">Usuarios</a>
        <a href="#" class="block p-2 hover:bg-gray-200 rounded">Permisos</a>
      </nav>
    </details>

    <!-- Sección Acreditación -->
    <details class="group">
      <summary class="flex items-center justify-between cursor-pointer font-semibold p-2 bg-white hover:bg-gray-100 border rounded">
        <span><i class="fa-solid fa-award mr-2"></i>Acreditación FIM</span>
        <i class="fa-solid fa-chevron-down group-open:rotate-180 transition-transform duration-200"></i>
      </summary>
      <nav class="mt-2 ml-4 space-y-1 text-gray-700">
        <a href="#" class="block p-2 hover:bg-gray-200 rounded">Evaluaciones</a>
      </nav>  
    </details>
  </div>
</aside>

<script>
    const links = document.querySelectorAll('aside nav a');
    links.forEach(link => {
      link.addEventListener('click', function () {
        links.forEach(l => l.classList.remove('bg-blue-200', 'text-blue-900', 'font-semibold'));
        this.classList.add('bg-blue-200', 'text-blue-900', 'font-semibold');
      });
    });
  </script>
  