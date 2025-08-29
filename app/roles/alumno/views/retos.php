<main class="grid grid-cols-1  mt-5 ">
    <!-- Right Panel - Content -->
    <div id="content-section" class="col-span-2">
        <!-- Datos Personales Content -->
        <div id="datos-personales-content" class="content-section">
            <!-- Content Header -->
            <div class="bg-teal-500 text-white p-4 rounded-t-lg">
                <h2 class="text-lg font-semibold">MIS RETOS</h2>
            </div>

            <!-- Content Body -->
            <div class="bg-white border border-gray-200 rounded-b-lg p-6">

                <!-- Contenido de retos -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6 lg:gap-8">
                    <!-- Left Column -->
                    <div class="w-full max-w-sm mx-auto">
                        <div class="bg-teal-500 text-white p-4 rounded-t-lg">
                            <h2 class="text-lg font-semibold">TEST DE MATEMÁTICA</h2>
                        </div>
                        <div class="p-3 md:p-4">
                            <img src="../../public/assets/img/banner-matematicas.png" alt="Descripción de la imagen" class="w-full h-auto rounded-lg">
                        </div>
                    </div>

                    <div class="w-full max-w-sm mx-auto">
                        <div class="bg-teal-500 text-white p-4 rounded-t-lg">
                            <h2 class="text-lg font-semibold">TEST DE COMUNICACIÓN</h2>
                        </div>
                        <div class="p-3 md:p-4">
                            <img src="../../public/assets/img/banner - comunicacion.avif" alt="Descripción de la imagen" class="w-full h-auto rounded-lg">
                        </div>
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



    </div>

</main>