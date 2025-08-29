proyecto-trans-i/
│
├── public/                            # Punto de entrada accesible por navegador (document root)
│   ├── index.php                      # Front controller: maneja todas las peticiones
│   ├── .htaccess                      # Reescritura de URLs limpias (Apache)
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css              # Tailwind compilado (opcional si no usás CDN)
│   │   ├── js/
│   │   │   └── scripts.js             # JS opcional para interactividad
│   │   └── img/
│   │       └── ...                    # Íconos, imágenes, etc.
│
├── app/                               # Toda la lógica y estructura del backend
│   ├── controllers/                   # Lógica de cada sección
│   │   ├── LoginController.php
│   │   ├── DashboardController.php
│   │   └── DiagnosticoController.php
│
│   ├── models/                        # Acceso a datos / entidades
│   │   ├── Usuario.php
│   │   └── Diagnostico.php
│
│   ├── views/                         # Archivos de vista (HTML+PHP con Tailwind)
│   │   ├── components/                # Partes reutilizables: header, navbar, footer, etc.
│   │   │   ├── header.php
│   │   │   ├── footer.php
│   │   │   └── navbar.php
│   │   └── paginas/                   # Páginas completas por sección o rol
│   │       ├── login.php
│   │       ├── no-autorizado.php
│   │       ├── dashboard-alumno.php
│   │       ├── dashboard-docente.php
│   │       ├── dashboard-apoderado.php
│   │       ├── dashboard-psico.php
│   │       └── dashboard-admin.php
│
│   ├── core/                          # Clases base del sistema
│   │   ├── Router.php                 # Enrutador simple
│   │   ├── Controller.php             # Clase base opcional para herencia
│   │   └── helpers.php                # Funciones como `requireRole()`, validaciones, etc.
│
│   └── routes.php                     # Todas las rutas del sistema
│
├── database/
│   ├── conexion.php                   # Conexión PDO (MySQL)
│   ├── schema.sql                     # Diseño de base de datos
│   └── seeds.sql                      # Datos de prueba
│
├── storage/                           # Archivos subidos, reportes generados, etc.
│
├── .env                               # Configuración (DB, puertos, etc.)
├── tailwind.config.js (opcional)     # Si usás Tailwind local
├── package.json (opcional)           # Si usás npm para compilar Tailwind
└── README.md
