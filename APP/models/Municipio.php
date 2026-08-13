<?php

class Municipio
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    public function obtenerPorDepartamento($id_departamento)
    {
        $sql = "SELECT * FROM municipios
                WHERE departamentos_id_departamentos = :id_departamento";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            ":id_departamento" => $id_departamento
        ]);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
}