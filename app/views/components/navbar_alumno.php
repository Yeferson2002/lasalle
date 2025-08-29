<!-- Sidebar -->
<div id="sidebar" class="w-64 h-full bg-slate-800 fixed transition-transform transform -translate-x-full md:translate-x-0 z-40">
    <!-- Logo/Header -->
    <div class="p-4 border-b border-slate-700">
        <div class="w-12 h-12 bg-teal-500 rounded-full flex items-center justify-center mb-2">
            <i class="fas fa-graduation-cap text-white text-xl"></i>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 p-4">
        <ul class="space-y-2">
            <li>
                <a href="?view=datos"
                    class="nav-item w-full flex items-center px-3 py-2 rounded-lg text-sm transition-colors
         <?php echo ($view === 'datos')
                ? 'bg-slate-700 text-white'
                : 'text-slate-300 hover:bg-slate-700 hover:text-white'; ?>">
                    <i class="fas fa-user mr-3"></i>
                    <span class="flex-1 text-left">Inicio</span>
                </a>
            </li>
            <li>
                <a href="?view=retos"
                    class="nav-item w-full flex items-center px-3 py-2 rounded-lg text-sm transition-colors
         <?php echo ($view === 'retos')
                ? 'bg-slate-700 text-white'
                : 'text-slate-300 hover:bg-slate-700 hover:text-white'; ?>">
                    <i class="fas fa-file-alt mr-3"></i>
                    <span class="flex-1 text-left">Mis Retos</span>
                </a>
            </li>
            <li>
                <a href="?view=datosuser"
                    class="nav-item w-full flex items-center px-3 py-2 rounded-lg text-sm transition-colors
         <?php echo ($view === 'datosuser')
                ? 'bg-slate-700 text-white'
                : 'text-slate-300 hover:bg-slate-700 hover:text-white'; ?>">
                    <i class="fas fa-file-alt mr-3"></i>
                    <span class="flex-1 text-left">Mundo de Números</span>
                </a>
            </li>
            <li>
                <button class="nav-item w-full flex items-center px-3 py-2 rounded-lg text-sm transition-colors text-slate-300 hover:bg-slate-700 hover:text-white">
                    <i class="fas fa-calendar mr-3"></i>
                    <span class="flex-1 text-left">Mundo de Palabras</span>
                </button>
            </li>
            <li>
                <button class="nav-item w-full flex items-center px-3 py-2 rounded-lg text-sm transition-colors text-slate-300 hover:bg-slate-700 hover:text-white">
                    <i class="fas fa-sun mr-3"></i>
                    <span class="flex-1 text-left">Mi Progreso</span>
                </button>
            </li>
            <li>
                <button class="nav-item w-full flex items-center px-3 py-2 rounded-lg text-sm transition-colors text-slate-300 hover:bg-slate-700 hover:text-white">
                    <i class="fas fa-edit mr-3"></i>
                    <span class="flex-1 text-left">Datos Personales</span>
                </button>
            </li>
            
          
        </ul>
    </nav>
</div>