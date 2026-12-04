# Hotel Villa Primavera - Aplicación Web (PHP 8 + MVC + MariaDB)

Evidencia de Desempeño Unidad 3: Desarrollo de Back-end (Aplicaciones Web).

## Instalación (XAMPP / Apache + MariaDB)
1. Copia la carpeta `proyectoHotel` en `htdocs` (o en el `DocumentRoot` de Apache).
2. Activa `mod_rewrite` y permite `.htaccess` (`AllowOverride All`) para esa carpeta.
3. Importa la base de datos: `mysql -u root < database/hotel.sql` (o desde phpMyAdmin).
4. Si tu MariaDB tiene otro usuario/contraseña, edita `src/persistence/MyConnection.php`.
5. Abre `http://localhost/proyectoHotel/`.

**Usuario inicial:** `admin@hotel.com` / `123456` (cámbialo desde *Usuarios*).

## Antes de entregar
- Edita los datos de la portada en `view/inicio.php` (arreglo `$portada`): integrantes y link del repositorio público de GitHub.
- Llena los nombres en la rúbrica y sube el repositorio a GitHub (ver comandos abajo).

## Estructura
```
proyectoHotel/
├── index.php                  Punto de entrada (Front Controller)
├── .htaccess                  Reescritura de URL hacia index.php
├── database/hotel.sql         Script de la base de datos
├── logs/app.log               Bitácora (SimpleLogger)
├── resources/
│   ├── css/style.css          Estilos propios (sobre Bootstrap 5)
│   ├── js/main.js             JavaScript (DOM, filtros, validaciones)
│   └── imagenes/logo.svg
├── src/
│   ├── loader.php             Carga de clases e instancias
│   ├── FrontController.php    Enrutamiento
│   ├── controller/            Controller (abstracto), ControllerRoom, ControllerReservation, ControllerUser
│   ├── persistence/
│   │   ├── MyConnection.php   Singleton PDO (consultas preparadas)
│   │   ├── entity/            User, Room, Reservation
│   │   └── repository/        Repository (abstracto), RepositoryUser, RepositoryRoom, RepositoryReservation
│   └── utils/                 SimpleLogger (Singleton), helpers.php
└── view/
    ├── static/                header, navigator, footer
    ├── inicio.php, promociones.php, noticias.php, metricas.php
    ├── room/  reservation/  user/
```

## Rutas
| Ruta | Descripción | Acceso |
|---|---|---|
| `/` | Inicio + portada del proyecto | Público |
| `/promociones`, `/noticias` | Secciones informativas | Público |
| `/habitaciones/main` | Catálogo de habitaciones | Público |
| `/habitaciones/new\|edit\|delete` | CRUD de habitaciones | Con sesión |
| `/reservaciones/main\|new\|edit\|delete` | CRUD de reservaciones | Con sesión |
| `/servicios/main` | Catálogo de servicios del hotel | Público |
| `/servicios/new\|edit\|delete` | CRUD de servicios | Con sesión |
| `/empleados/main\|new\|edit\|delete` | CRUD de empleados | Con sesión |
| `/user/main\|new\|edit\|delete` | CRUD de usuarios | Con sesión |
| `/user/login`, `/user/logout` | Autenticación | Público |

## Git / GitHub (commits por componente)
```bash
git init
git branch -M main
git remote add origin https://github.com/TU-USUARIO/TU-REPO.git

git add .htaccess index.php src/loader.php src/FrontController.php src/utils
git commit -m "Configuración inicial, Front Controller y utilidades (logger)"
git push -u origin main

git add database src/persistence
git commit -m "Modelos, repositorios y capa de datos con PDO"

git add src/controller
git commit -m "Controladores y autenticación (login/logout, sesiones)"

git add view resources README.md
git commit -m "Vistas, estilos Bootstrap y JavaScript"
git push
```
