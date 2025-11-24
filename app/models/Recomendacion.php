<?php

class Recomendacion {

    private $connection;

    public function __construct($connection){
        $this->connection = $connection;
    }

    public function listarPorProfesor($id_profesor){
        $sql = "SELECT r.*, a.nombre AS alumno_nombre, ac.titulo AS actividad_nombre 
                FROM recomendacion r
                INNER JOIN alumno a ON r.id_alumno = a.id
                INNER JOIN actividad ac ON r.id_actividad = ac.id 
                WHERE r.id_profesor = ? 
                ORDER BY r.id DESC";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id_profesor);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function crear($id_profesor, $id_alumno, $id_actividad, $titulo, $descripcion, $fecha_publicacion){
        $sql = "INSERT INTO recomendacion 
                (id_profesor, id_alumno, id_actividad, titulo, descripcion, fecha_publicacion) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param(
            "iiisss",
            $id_profesor,
            $id_alumno,
            $id_actividad,
            $titulo,
            $descripcion,
            $fecha_publicacion
        );
        $stmt->execute();
    }

    public function buscarPorId($id){
        $sql = "SELECT * FROM recomendacion WHERE id = ?";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function actualizar($id, $id_alumno, $id_actividad, $titulo, $descripcion, $fecha_publicacion){
        $sql = "UPDATE recomendacion 
                SET id_alumno = ?, id_actividad = ?, titulo = ?, descripcion = ?, fecha_publicacion = ? 
                WHERE id = ?";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param(
            "iisssi",
            $id_alumno,
            $id_actividad,
            $titulo,
            $descripcion,
            $fecha_publicacion,
            $id
        );
        $stmt->execute();
    }

    public function eliminar($id){
        $sql = "DELETE FROM recomendacion WHERE id = ?";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    public function listarParaAlumno($id_alumno){
       $sql = "SELECT
                r.descripcion AS recomendacion,
                r.fecha_publicacion AS fecha,
                CONCAT(p.nombre, ' ', p.apellidop) AS profesor_nombre
            FROM recomendacion r
            INNER JOIN profesor p ON r.id_profesor = p.id
            WHERE r.id_alumno = ?
            ORDER BY r.fecha_publicacion DESC";

    $stmt = $this->connection->prepare($sql);
    $stmt->bind_param("i", $id_alumno);
    $stmt->execute();
    return $stmt->get_result();
    }
}




