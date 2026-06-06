<?php

class AlumnoModelo{

    private $conexion;

    public function __construct($conexion){
        $this->conexion = $conexion;
    }

    public function listar(){

        $aql = "SELECT * FROM alumnos";

        return $this->conexion->query($aql);
    }

    public function guardar($nombre,$carrera){

        $stmt = $this->conexion->prepare(
            "INSERT INTO alumnos(nombre,carera)
            VALUES (?,?)"
        )    ;

        $stmt->bind_param(
            "ss",
            $nombre,
            $carrera
        );
        return $stmt->execute();
    }

    public function eliminar($id){

        $stmt = $this->conexion->prepare(
            "DELETE FROM alumnos WHERE id=?"
        );

        $stmt->bind_param(
            "i",
            $id
        );

        return $stmt->execute();
    }
    
}

