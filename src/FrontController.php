<?php
/* Patrón Front Controller: todas las peticiones llegan a index.php (gracias a .htaccess)
   y esta clase decide qué vista o controlador atiende cada ruta. */
class FrontController{
    private $prefix;

    public function __construct(){
        //carpeta del proyecto dentro de Apache (se calcula sola, no importa cómo se llame)
        $this->prefix = base_url();
    }
    //función para obtener la ruta y rutear a la vista que corresponda
    public function getRoute(){
        //captura la ruta actual ej. /promociones, /noticias, sin prefijo ni query string
        $path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH) ?: "/";
        $route = $this->prefix !== "" && str_starts_with($path, $this->prefix)
            ? substr($path, strlen($this->prefix))
            : $path;
        $route = "/" . trim($route, "/");

        switch($route){
            /* Rutas públicas estáticas */
            case "/metricas":
                require_once(BASE_PATH . "/view/metricas.php");
                break;
            case "/promociones":
                require_once(BASE_PATH . "/view/promociones.php");
                break;
            case "/noticias":
                require_once(BASE_PATH . "/view/noticias.php");
                break;

            /* Rutas habitaciones/Room (lectura pública; alta, edición y baja requieren sesión) */
            case "/habitaciones/main":
                ControllerRoom::getInstance()->main();
                break;
            case "/habitaciones/new":
                ControllerRoom::getInstance()->new();
                break;
            case "/habitaciones/edit":
                ControllerRoom::getInstance()->edit();
                break;
            case "/habitaciones/delete":
                ControllerRoom::getInstance()->delete();
                break;

            /* Rutas reservaciones/Reservation (sección protegida: requiere sesión) */
            case "/reservaciones/main":
                ControllerReservation::getInstance()->main();
                break;
            case "/reservaciones/new":
                ControllerReservation::getInstance()->new();
                break;
            case "/reservaciones/edit":
                ControllerReservation::getInstance()->edit();
                break;
            case "/reservaciones/delete":
                ControllerReservation::getInstance()->delete();
                break;

            /* Rutas servicios/Service (lectura pública; alta, edición y baja requieren sesión) */
            case "/servicios/main":
                ControllerService::getInstance()->main();
                break;
            case "/servicios/new":
                ControllerService::getInstance()->new();
                break;
            case "/servicios/edit":
                ControllerService::getInstance()->edit();
                break;
            case "/servicios/delete":
                ControllerService::getInstance()->delete();
                break;

            /* Rutas empleados/Employee (sección protegida: requiere sesión) */
            case "/empleados/main":
                ControllerEmployee::getInstance()->main();
                break;
            case "/empleados/new":
                ControllerEmployee::getInstance()->new();
                break;
            case "/empleados/edit":
                ControllerEmployee::getInstance()->edit();
                break;
            case "/empleados/delete":
                ControllerEmployee::getInstance()->delete();
                break;

            /* Rutas usuarios/User (sección protegida salvo login/logout) */
            case "/user/main":
                ControllerUser::getInstance()->main();
                break;
            case "/user/new":
                ControllerUser::getInstance()->new();
                break;
            case "/user/edit":
                ControllerUser::getInstance()->edit();
                break;
            case "/user/delete":
                ControllerUser::getInstance()->delete();
                break;
            case "/user/login":
                ControllerUser::getInstance()->login();
                break;
            case "/user/logout":
                ControllerUser::getInstance()->logout();
                break;
            default:
                require_once(BASE_PATH . "/view/inicio.php");
        }
    }
}
?>
