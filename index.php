<?php
session_start();
date_default_timezone_set('America/Lima');
require_once 'config/db.php';
require_once 'controllers/LoginController.php';
require_once 'controllers/DebugController.php';
require_once 'controllers/DashboardController.php';
require_once 'controllers/BautismoController.php';
require_once 'controllers/ConfirmacionController.php';

$action = $_GET['action'] ?? 'login';

$loginController = new LoginController($pdo);
$debugController = new DebugController($pdo);
$dashboardController = new DashboardController($pdo);

switch ($action) {
    case 'login':
        $loginController->showLogin();
        break;
    case 'authenticate':
        $loginController->login();
        break;
    case 'logout':
        $loginController->logout(); // o llamar a dashboardController->cerrarSesion()
        break;
    case 'debug':
        $debugController->showDebug();
        break;
    case 'debug_create_cargo':
        $debugController->createCargo();
        break;
    case 'debug_create_usuario':
        $debugController->createUsuario();
        break;
    case 'dashboard':
        $dashboardController->index();
        break;
    case 'bautismo_listar':
        $bautismoController = new BautismoController($pdo);
        $bautismoController->listar();
        break;
    case 'bautismo_crear':
        $bautismoController = new BautismoController($pdo);
        $bautismoController->crear();
        break;
    case 'bautismo_guardar':
        $bautismoController = new BautismoController($pdo);
        $bautismoController->store();
        break;
    case 'bautismo_editar':
        $bautismoController = new BautismoController($pdo);
        $bautismoController->editar();
        break;
    case 'bautismo_actualizar':
        $bautismoController = new BautismoController($pdo);
        $bautismoController->actualizar();
        break;
    case 'bautismo_eliminar':
        $bautismoController = new BautismoController($pdo);
        $bautismoController->eliminar();
        break;
    case 'bautismo_formato1':
        $bautismoController = new BautismoController($pdo);
        $bautismoController->formato1();
        break;
    case 'bautismo_formato2':
        $bautismoController = new BautismoController($pdo);
        $bautismoController->formato2();
        break;
    case 'bautismo_buscar':
        $bautismoController = new BautismoController($pdo);
        $bautismoController->buscar();
        break;
    case 'bautismo_preimpresion':
        $bautismoController = new BautismoController($pdo);
        $bautismoController->preimpresion();
        break;
    case 'confirmacion_listar':
        $controller = new ConfirmacionController($pdo);
        $controller->listar();
        break;
    case 'confirmacion_crear':
        $controller = new ConfirmacionController($pdo);
        $controller->crear();
        break;
    case 'confirmacion_guardar':
        $controller = new ConfirmacionController($pdo);
        $controller->store();
        break;
    case 'confirmacion_editar':
        $controller = new ConfirmacionController($pdo);
        $controller->editar();
        break;
    case 'confirmacion_actualizar':
        $controller = new ConfirmacionController($pdo);
        $controller->actualizar();
        break;
    case 'confirmacion_eliminar':
        $controller = new ConfirmacionController($pdo);
        $controller->eliminar();
        break;
    case 'confirmacion_buscar':
        $controller = new ConfirmacionController($pdo);
        $controller->buscar();
        break;
    case 'confirmacion_formato1':
        $controller = new ConfirmacionController($pdo);
        $controller->formato1();
        break;
    case 'confirmacion_formato2':
        $controller = new ConfirmacionController($pdo);
        $controller->formato2();
        break;
    case 'confirmacion_preimpresion':
        $controller = new ConfirmacionController($pdo);
        $controller->preimpresion();
        break;
    default:
        $loginController->showLogin();
        break;
}
?>
