<?php
// 1) Tomamos la vista desde la URL ?view=...
$view = $_GET['view'] ?? 'datos'; // por defecto 'datos'

// 2) Lista blanca para evitar includes raros
$allowed = ['datos', 'retos', 'datosuser']; // agrega más: 'avance', 'inscripciones', etc.
if (!in_array($view, $allowed, true)) {
  $view = 'datos';
}

// títulos para cada vista
$titles = [
  'datos' => 'Datos Personales',
  'historial' => 'Mis Retos'
];
?>


<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <title><?php echo $titles[$view] ?? 'Portal Estudiantil'; ?></title>

  <script src="https://kit.fontawesome.com/e359896d6c.js" crossorigin="anonymous"></script>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const menuBtn = document.getElementById("menuBtn");
    const sidebar = document.getElementById("sidebar");
    const mainContent = document.getElementById("mainContent");

    if (menuBtn && sidebar && mainContent) {
      menuBtn.addEventListener("click", function(e) {
        e.stopPropagation();
        sidebar.classList.toggle("-translate-x-full");
      });

      mainContent.addEventListener("click", function() {
        if (window.innerWidth < 768) {
          sidebar.classList.add("-translate-x-full");
        }
      });
    }
  });
</script>


<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Navigation functionality
    const navItems = document.querySelectorAll('.nav-item');
    const contentSections = document.querySelectorAll('.content-section');

    navItems.forEach(function(item) {
      item.addEventListener('click', function() {
        // Remove active class from all nav items
        navItems.forEach(function(nav) {
          nav.classList.remove('bg-slate-700', 'text-white');
          nav.classList.add('text-slate-300');
        });

        // Add active class to clicked item
        this.classList.add('bg-slate-700', 'text-white');
        this.classList.remove('text-slate-300');


      });
    });

    // Profile navigation functionality
    const profileNavItems = document.querySelectorAll('.profile-nav-item');

    profileNavItems.forEach(function(item) {
      item.addEventListener('click', function() {
        // Remove active class from all profile nav items
        profileNavItems.forEach(function(nav) {
          nav.classList.remove('bg-gray-200', 'text-gray-900');
          nav.classList.add('text-gray-600');
        });

        // Add active class to clicked item
        this.classList.add('bg-gray-200', 'text-gray-900');
        this.classList.remove('text-gray-600');

        // Get selected section
        const section = this.getAttribute('data-profile');

        // Hide all sections
        contentSections.forEach(function(content) {
          content.classList.add('hidden');
        });

        // Show the correct section or a placeholder
        const implementedSection = document.getElementById(`${section}-content`);
        const placeholderSection = document.getElementById(`${section}-sections`);

        if (implementedSection) {
          implementedSection.classList.remove('hidden');
        } else if (placeholderSection) {
          placeholderSection.classList.remove('hidden');
        } else {
          // Fallback if section not found, show generic placeholder
          document.getElementById('nacimiento-sections').classList.remove('hidden');
        }
      });
    });

    // Password toggle functionality
    const togglePassword = document.getElementById('toggle-password');
    const passwordField = document.getElementById('wifi-password');
    const passwordIcon = document.getElementById('password-icon');
    let isPasswordVisible = false;

    togglePassword.addEventListener('click', function() {
      if (isPasswordVisible) {
        passwordField.textContent = '••••••••••';
        passwordIcon.classList.remove('fa-eye-slash');
        passwordIcon.classList.add('fa-eye');
        isPasswordVisible = false;
      } else {
        passwordField.textContent = '2021110130';
        passwordIcon.classList.remove('fa-eye');
        passwordIcon.classList.add('fa-eye-slash');
        isPasswordVisible = true;
      }
    });
  });
</script>


<body class="h-screen flex">

  <!-- SIDEBAR por rol -->
  <?php include "components/navbar_alumno.php"; ?>

  <!-- CONTENIDO PRINCIPAL -->
  <div id="mainContent" class="flex-1 flex flex-col md:ml-64 h-screen p-4">
    <?php include "components/header.php"; ?>

    <?php
    if ($view === 'datos') {
      include "paginas/panel_central.php";   // Datos personales
    } elseif ($view === 'retos') {
      include "../roles/alumno/views/retos.php";       // Historial de notas
    } elseif ($view === 'datosuser') {
      include "paginas/datos.php";           // Datos
    }
    ?>
  </div>


  <script src="/assets/js/scripts.js"></script>
</body>

</html>