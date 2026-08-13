<?php

session_start();

require_once "../config/database.php";
require_once "../app/controllers/UsuarioController.php";
require_once "../app/controllers/AuthController.php";

$database = new Database();
$conexion = $database->conectar();

$controller = new UsuarioController($conexion);
$authController = new AuthController($conexion);

$accion = $_GET["accion"] ?? "index";

if (
    !isset($_SESSION["usuario_id"]) &&
    $accion != "login" &&
    $accion != "validarLogin"
) {
    header("Location: index.php?accion=login");
    exit;
}

if ($accion == "crear") {

    $controller->crear();

} elseif ($accion == "guardar") {

    $controller->guardar();

}elseif ($accion == "municipios") {

    $controller->municipiosPorDepartamento();

}elseif ($accion == "editar") {

    $controller->editar();

}elseif ($accion == "actualizar") {

    $controller->actualizar();

}elseif ($accion == "eliminar") {

    $controller->eliminar();

} elseif ($accion == "login") {

    $authController->login();

} elseif ($accion == "validarLogin") {

    $authController->validarLogin();

} elseif ($accion == "logout") {

    $authController->logout();
    
} else {

    $controller->index();
}