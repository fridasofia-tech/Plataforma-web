<?php

session_start();

include_once "config/db_connection.php";
include_once "app/controller/LoginController.php";
include_once "app/controller/AlumnoController.php";
include_once "app/controller/ProfesorController.php";
include_once "app/controller/AdministradorController.php";
include_once "app/controller/ActividadController.php";
include_once "app/controller/RespaldoController.php";
include_once "app/controller/RecomendacionController.php";
include_once "app/controller/EncuestaController.php";
include_once "app/controller/AvisoController.php";
include_once "app/controller/ReportController.php";
include_once "app/controller/ForoController.php";
include_once "app/controller/ReportController.php";



$controller = isset($_GET['controller']) ? $_GET['controller'] : 'login';
$action = isset($_GET['action']) ? $_GET['action'] : 'mostrarLogin';

switch($controller){
    case 'login':
        $controllerInstance = new LoginController($connection);
        break;
    case 'alumno':
        include_once "app/controller/AlumnoController.php";
        $controllerInstance = new AlumnoController($connection);
        break;
    case 'profesor':
        include_once "app/controller/ProfesorController.php";
        $controllerInstance = new ProfesorController($connection);
        break;
    case 'administrador':
        include_once "app/controller/AdministradorController.php";
        $controllerInstance = new AdministradorController($connection);
        break;
    case 'actividad':
        $controllerInstance = new ActividadController($connection);
        break;
    case 'Respaldo':
        $controllerInstance = new RespaldoController($connection);
        break; 
    case 'recomendacion':
    $controllerInstance = new RecomendacionController($connection);
    break;
     case 'encuesta':
        $controllerInstance = new EncuestaController($connection);
        break;
    case 'aviso':
        $controllerInstance = new AvisoController($connection);
        break;
    case 'foro':
        $controllerInstance = new ForoController($connection);
    break;
    case 'report':
    $controllerInstance = new ReportController($connection);
    break;




    default:
        die("ERROR: Controlador '$controller' no encontrado.");
}

if(!method_exists($controllerInstance, $action)){
    die("ERROR: El método '$action' no existe en el controlador '$controller'.");
}

$controllerInstance->$action();

