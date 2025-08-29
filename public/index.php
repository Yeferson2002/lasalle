<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="h-screen flex">
  <!-- Panel izquierdo: login -->
  <div class="w-full md:w-1/3 bg-lasalleBlanco flex flex-col justify-center items-center p-8">
    <div class="w-full max-w-sm">
      <div class="flex flex-col items-center mb-6">
        <img src="img/images.jpg" alt="Logo La Salle" class="w-40 mb-4">
        <h1 class="text-lasalleAzul text-2xl font-bold">INTRANET LA SALLE</h1>
        
      </div>

      <form action="login.php" method="POST" class="space-y-4">
        <div>
          <label for="correo" class="block text-sm font-semibold text-lasalleAzul">Código de Estudiante</label>
          <input type="email" id="correo" name="correo" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-lasallerojo" required>
        </div>

        <div>
            <div class="flex justify-between items-center">
                <label for="contraseña" class="block text-sm font-semibold text-lasalleAzul">Contraseña</label>
                <a href="#" class="text-sm text-blue-700 hover:underline">¿Olvidaste tu contraseña?</a>
            </div>

            <div class="relative mt-1">
                <input type="password" id="contraseña" name="contraseña"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md pr-10 focus:outline-none focus:ring-2 focus:ring-lasallerojo"
                    placeholder="********" required />

                <button type="button" onclick="togglePassword()"
                        class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-lasallerojo focus:outline-none">

                <!-- 👁️ Ojo abierto (contraseña oculta) -->
                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 
                            4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z" />
                </svg>

                <!-- 🚫 Ojo tachado (contraseña visible) -->
                <svg id="eyeOffIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 
                            0-8.27-2.944-9.543-7a9.971 9.971 0 012.527-4.17M6.6 
                            6.6A9.957 9.957 0 0112 5c4.478 0 8.27 2.944 
                            9.543 7a9.972 9.972 0 01-4.135 4.774M15 
                            12a3 3 0 00-3-3m0 0a2.993 2.993 0 00-2.12.879M3 
                            3l18 18" />
                </svg>
                </button>
            </div>
        </div>


        <button type="submit" class="w-full bg-lasallerojo text-white py-2 rounded-md hover:bg-red-700 font-bold transition">
          Iniciar sesión
        </button>
      </form>
    </div>

    
  </div>

  <!-- Panel derecho: imagen -->
  <div class="hidden md:block md:w-2/3 m-2">
    <img src="assets/img/SALLE.jpg" alt="Fondo institucional" class="w-full h-full ">
  </div>

<script>
  function togglePassword() {
    const input = document.getElementById("contraseña");
    const eye = document.getElementById("eyeIcon");
    const eyeOff = document.getElementById("eyeOffIcon");

    const isHidden = input.type === "password";
    input.type = isHidden ? "text" : "password";

    eye.classList.toggle('hidden', isHidden);      // Oculta el abierto si visible
    eyeOff.classList.toggle('hidden', !isHidden);  // Muestra el tachado si visible
  }
</script>
</body>
</html>