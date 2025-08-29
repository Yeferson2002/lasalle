<!-- PANEL CENTRAL -->
<main class="grid grid-cols-1 lg:grid-cols-3 mt-5 ">
    <!-- Left Panel - Profile -->
    <div class="col-span-1 bg-white border-r border-gray-200">
        <!-- Profile Header -->
        <div class="bg-slate-700 p-6 text-white text-center">
            <div class="w-24 h-24 bg-white rounded-full mx-auto mb-4 flex items-center justify-center">
                <i class="fas fa-user text-slate-700 text-4xl"></i>
            </div>
            <h2 class="text-xl font-bold">YEFERSON YOMER ESTRADA</h2>
            <h3 class="text-lg">HUERTA</h3>
        </div>

        <!-- Profile Navigation -->
        <div class="p-4">
            <ul class="space-y-2">
                <li>
                    <button class="profile-nav-item w-full flex items-center px-4 py-3 rounded-lg text-sm transition-colors bg-gray-200 text-gray-900" data-profile="datos-personales">
                        <i class="fas fa-user mr-3"></i>
                        <span class="flex-1 text-left">Datos personales</span>
                    </button>
                </li>
                <li>
                    <button class="profile-nav-item w-full flex items-center px-4 py-3 rounded-lg text-sm transition-colors text-gray-600 hover:bg-gray-100" data-profile="nacimiento">
                        <i class="fas fa-calendar mr-3"></i>
                        <span class="flex-1 text-left">Nacimiento</span>
                    </button>
                </li>
                <li>
                    <button class="profile-nav-item w-full flex items-center px-4 py-3 rounded-lg text-sm transition-colors text-gray-600 hover:bg-gray-100" data-profile="colegio">
                        <i class="fas fa-school mr-3"></i>
                        <span class="flex-1 text-left">Colegio</span>
                    </button>
                </li>

                <li>
                    <button class="profile-nav-item w-full flex items-center px-4 py-3 rounded-lg text-sm transition-colors text-gray-600 hover:bg-gray-100" data-profile="domicilio">
                        <i class="fas fa-home mr-3"></i>
                        <span class="flex-1 text-left">Domicilio</span>
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <!-- Right Panel - Content -->
    <!-- Content Section -->
    <div id="content-section" class="col-span-2">
        <!-- Datos Personales Content -->
        <div id="datos-personales-content" class="content-section">
            <!-- Content Header -->
            <div class="bg-teal-500 text-white p-4 rounded-t-lg">
                <h2 class="text-lg font-semibold">DATOS PERSONALES</h2>
            </div>

            <!-- Content Body -->
            <div class="bg-white border border-gray-200 rounded-b-lg p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 ">
                    <!-- Left Column -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">D.N.I.</label>
                        <p class="text-orange-500 font-semibold">71743139</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">GÉNERO</label>
                        <p class="text-orange-500">MASCULINO</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1 ">ESTADO CIVIL</label>
                        <p class="text-orange-500">NO ESPECIFICADO</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">LENGUA MATERNA ORIGINARIA</label>
                        <p class="text-orange-500">No registrado</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">CELULAR</label>
                        <p class="text-orange-500">917458125</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">CORREO ELECTRÓNICO</label>
                        <p class="text-orange-500">yomerestrada5@gmail.com</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">CORREO INSTITUCIONAL</label>
                        <p class="text-orange-500">2021110130@unheval.pe</p>
                    </div>
                </div>

                <!-- WiFi Section -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">ACCESO A LA RED WI-FI</h3>
                    <div class="grid  grid-cols-1 sm:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">USUARIO WI-FI</label>
                            <p class="text-orange-500">2021110130</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">CONTRASEÑA WI-FI</label>
                            <div class="flex items-center space-x-2">
                                <p class="text-orange-500">
                                    <span id="wifi-password">••••••••••</span>
                                </p>
                                <button id="toggle-password" class="text-gray-500 hover:text-gray-700">
                                    <i id="password-icon" class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-8 flex flex-col md:flex-row md:justify-end gap-4">
                    <button class="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                        Actualizar
                    </button>
                    <button class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                        Cambiar Contraseña
                    </button>
                </div>
            </div>
        </div>

        <!-- Placeholder for other sections -->
        <div id="nacimiento-sections" class="content-section hidden">
            <div class="bg-teal-500 text-white p-4 rounded-t-lg">
                <h2 class="text-lg font-semibold">NACIMIENTO</h2>
            </div>
            <!-- Content Body -->
            <div class="bg-white border border-gray-200 rounded-b-lg p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <!-- Left Column -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">DEPARTAMENTO</label>
                        <p class="text-orange-500 ">HUÁNUCO</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">PROVINCIA</label>
                        <p class="text-orange-500">LAURICOCHA</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">DISTRITO</label>
                        <p class="text-orange-500">SAN MIGUEL DE CAURI</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">FECHA DE NACIMIENTO</label>
                        <p class="text-orange-500">26/05/2002</p>
                    </div>


                </div>

            </div>
        </div>

        <!-- Placeholder for other sections -->
        <div id="colegio-sections" class="content-section hidden">
            <div class="bg-teal-500 text-white p-4 rounded-t-lg">
                <h2 class="text-lg font-semibold">COLEGIO</h2>
            </div>

            <!-- Content Body -->
            <div class="bg-white border border-gray-200 rounded-b-lg p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <!-- Left Column -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">DEPARTAMENTO</label>
                        <p class="text-orange-500 ">HUÁNUCO</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">PROVINCIA</label>
                        <p class="text-orange-500">HUÁNUCO</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">DISTRITO</label>
                        <p class="text-orange-500">HUÁNUCO</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">COLEGIO</label>
                        <p class="text-orange-500">LEONCIO PRADO</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">AÑO DE EGRESO</label>
                        <p class="text-orange-500">2018</p>
                    </div>

                </div>

            </div>

        </div>

        <!-- Placeholder for other sections -->
        <div id="domicilio-sections" class="content-section hidden">
            <div class="bg-teal-500 text-white p-4 rounded-t-lg">
                <h2 class="text-lg font-semibold">DOMICILIO</h2>
            </div>

            <!-- Content Body -->
            <div class="bg-white border border-gray-200 rounded-b-lg p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <!-- Left Column -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">PROVINCIA</label>
                        <p class="text-orange-500 ">LAURICOCHA</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">DISTRITO</label>
                        <p class="text-orange-500">SAN MIGUEL DE CAURI</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">DIRECCIÓN</label>
                        <p class="text-orange-500">JIRON JOSE CARLOS MARIATEGUI</p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</main>