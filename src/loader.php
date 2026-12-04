<?php
/*
Este archivo tiene como finalidad realizar la carga de todas las clases necesarias para
ejecutar el proyecto.
*/
/* Funciones auxiliares (base_url, e, is_logged) */
require_once(__DIR__ . "/utils/helpers.php");
/* Cargamos el controlador de vistas (Front Controller) */
require_once(__DIR__ . "/FrontController.php");
/* Cargar utilidades */
require_once(__DIR__ . "/utils/SimpleLogger.php");
/* Cargando persistencia */
require_once(__DIR__ . "/persistence/MyConnection.php");

/* Cargando entidades */
require_once(__DIR__ . "/persistence/entity/Room.php");
require_once(__DIR__ . "/persistence/entity/Reservation.php");
require_once(__DIR__ . "/persistence/entity/User.php");
require_once(__DIR__ . "/persistence/entity/Service.php");
require_once(__DIR__ . "/persistence/entity/Employee.php");

/* Cargando repositorios */
require_once(__DIR__ . "/persistence/repository/Repository.php");
require_once(__DIR__ . "/persistence/repository/RepositoryRoom.php");
require_once(__DIR__ . "/persistence/repository/RepositoryReservation.php");
require_once(__DIR__ . "/persistence/repository/RepositoryUser.php");
require_once(__DIR__ . "/persistence/repository/RepositoryService.php");
require_once(__DIR__ . "/persistence/repository/RepositoryEmployee.php");

/* Cargando controladores */
require_once(__DIR__ . "/controller/Controller.php");
require_once(__DIR__ . "/controller/ControllerRoom.php");
require_once(__DIR__ . "/controller/ControllerReservation.php");
require_once(__DIR__ . "/controller/ControllerUser.php");
require_once(__DIR__ . "/controller/ControllerService.php");
require_once(__DIR__ . "/controller/ControllerEmployee.php");

/*
El segundo objetivo de este archivo es crear las instancias de las clases que vamos a
estar ocupando
*/
$frontController = new FrontController();

/* Cargar instancia de utilerías */
SimpleLogger::getInstance()->info("Se ha creado el logger con exito", []);

/* Cargar la instancia de persistencia */
MyConnection::getInstance()->connect();
SimpleLogger::getInstance()->info("Se ha probado la conexión con exito", []);
?>
