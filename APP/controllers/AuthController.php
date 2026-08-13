<?php

require_once "../app/models/Usuario.php";

class AuthController
{
    private $modelo;

    public function __construct($conexion)
    {
        $this->modelo = new Usuario($conexion);
    }

    public function login()
    {
        require_once "../app/views/auth/login.php";
    }

    public function validarLogin()
    {
        $correo = $_POST["correo"];
        $password = $_POST["password"];

        $usuario = $this->modelo->obtenerPorCorreo($correo);

        if ($usuario && password_verify($password, $usuario["password"])) {

            $_SESSION["usuario_id"] = $usuario["idusuarios"];
            $_SESSION["usuario_nombre"] = $usuario["nombre"];

            header("Location: index.php");
            exit;

        } else {

            echo "Correo o contraseña incorrectos";
        }
    }

    public function logout()
    {
        session_destroy();

        header("Location: index.php?accion=login");
        exit;
    }
}