<?php

require_once "../app/models/Usuario.php";
require_once "../app/models/Departamento.php";
require_once "../app/models/Municipio.php";

class UsuarioController
{
    private $modelo;
    private $conexion;

    public function __construct($conexion)
    {
        $this->modelo = new Usuario($conexion);
        $this->conexion = $conexion;
    }

    public function index()
    {
        $usuarios = $this->modelo->obtenerTodos();

        require_once "../app/views/usuarios/index.php";
    }

    public function crear()
    {
        $modeloDepartamento = new Departamento($this->conexion);

        $departamentos = $modeloDepartamento->obtenerTodos();

        require_once "../app/views/usuarios/crear.php";
    }

    public function guardar()
    {
        $nombre = $_POST["nombre"];
        $correo = $_POST["correo"];
        $password = $_POST["password"];
        $id_municipios = $_POST["id_municipio"];

        $usuarioExistente = $this->modelo->existeCorreo($correo);

        if ($usuarioExistente) {

            $_SESSION["error"] = "Ya existe un usuario registrado con ese correo.";

            header("Location: index.php?accion=crear");
            exit;
        }

        $passwordSeguro = password_hash($password, PASSWORD_DEFAULT);

        $this->modelo->guardar(
            $nombre,
            $correo,
            $passwordSeguro,
            $id_municipios
        );

        header("Location: index.php");
        exit;
    }

    public function municipiosPorDepartamento()
    {
        $id_departamento = $_GET["id_departamento"];

        $modeloMunicipio = new Municipio($this->conexion);

        $municipios = $modeloMunicipio->obtenerPorDepartamento($id_departamento);

        header("Content-Type: application/json");

        echo json_encode($municipios);
    }

    public function editar()
    {
        $id_usuario = $_GET["id"];

        $usuario = $this->modelo->obtenerPorId($id_usuario);

        require_once "../app/views/usuarios/editar.php";
    }

    public function actualizar()
    {
        $idusuarios = $_POST["idusuarios"];
        $nombre = $_POST["nombre"];
        $correo = $_POST["correo"];

        $this->modelo->actualizar(
            $idusuarios,
            $nombre,
            $correo
        );

        header("Location: index.php");
        exit;
    }

    public function eliminar()
    {
        $idusuarios = $_GET["id"];

        $this->modelo->eliminar($idusuarios);

        header("Location: index.php");
        exit;
    }

}