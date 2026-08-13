<?php

class Usuario
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    public function obtenerTodos()
    {
        $sql = "SELECT * FROM usuarios";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($idusuarios)
    {
        $sql = "SELECT * FROM usuarios
                WHERE idusuarios = :idusuarios";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            ":idusuarios" => $idusuarios
        ]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function guardar($nombre, $correo, $password, $id_municipios)
    {
        $sql = "INSERT INTO usuarios 
                (nombre, correo, password, municipios_id_municipios)
                VALUES 
                (:nombre, :correo, :password, :municipios_id_municipios)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ":nombre" => $nombre,
            ":correo" => $correo,
            ":password" => $password,
            ":municipios_id_municipios" => $id_municipios
        ]);
    }

    public function actualizar($idusuarios, $nombre, $correo)
    {
        $sql = "UPDATE usuarios
                SET nombre = :nombre,
                    correo = :correo
                WHERE idusuarios = :idusuarios";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ":nombre" => $nombre,
            ":correo" => $correo,
            ":idusuarios" => $idusuarios
        ]);
    }

    public function eliminar($idusuarios)
    {
        $sql = "DELETE FROM usuarios
                WHERE idusuarios = :idusuarios";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ":idusuarios" => $idusuarios
        ]);
    }

    public function obtenerPorCorreo($correo)
    {
        $sql = "SELECT * FROM usuarios
                WHERE correo = :correo";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            ":correo" => $correo
        ]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function existeCorreo($correo)
    {
        $sql = "SELECT idusuarios
                FROM usuarios
                WHERE correo = :correo";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            ":correo" => $correo
        ]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

}