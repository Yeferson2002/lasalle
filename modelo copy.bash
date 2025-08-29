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
│   │   ├── 
│
│   ├── models/                        # Acceso a datos / entidades
│   │   ├── 
│
│   ├── views/                         # Archivos de vista (HTML+PHP con Tailwind)
|   |   |layout.php
│   │   ├── components/                # Partes reutilizables: header, navbar, footer, etc.
│   │   │   ├── header.php
│   │   │   ├── footer.php
│   │   │   ├── navbar_docente.php
│   │   │   └── navbar_alumno.php  
│   │   └── paginas/                   # Páginas completas por sección o rol
│   │       ├── datos.php
│   │       ├── panel_central.php
│
│   ├── core/                          # Clases base del sistema
│   │   ├──              # Funciones como `requireRole()`, validaciones, etc.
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
