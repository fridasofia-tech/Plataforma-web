<?php
class Aviso {
    private $connection;

    public function __construct($connection) {
        $this->connection = $connection;
    }

    // Crear aviso
    public function crear($titulo, $descripcion, $fecha_publicacion, $id_profesor, $id_alumno){
        $stmt = $this->connection->prepare(
            "INSERT INTO avisos (titulo, descripcion, fecha_publicacion, id_profesor, id_alumno) 
            VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssii", $titulo, $descripcion, $fecha_publicacion, $id_profesor, $id_alumno);
        return $stmt->execute();
    }


    // Obtener todos los avisos de un profesor
    public function obtenerPorProfesor($id_profesor){
        $stmt = $this->connection->prepare("SELECT * FROM avisos WHERE id_profesor = ?");
        $stmt->bind_param("i", $id_profesor);
        $stmt->execute();
        return $stmt->get_result();
    }

    // Obtener aviso por ID
    public function obtenerPorId($id){
        $stmt = $this->connection->prepare("SELECT * FROM avisos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Actualizar aviso
    public function actualizar($id, $titulo, $descripcion, $fecha_publicacion){
        $stmt = $this->connection->prepare(
            "UPDATE avisos SET titulo=?, descripcion=?, fecha_publicacion=? WHERE id=?"
        );
        $stmt->bind_param("sssi", $titulo, $descripcion, $fecha_publicacion, $id);
        return $stmt->execute();
    }

    // Eliminar aviso
    public function eliminar($id){
        $stmt = $this->connection->prepare("DELETE FROM avisos WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Obtener avisos activos para alumnos
    public function obtenerParaAlumnos(){
        $stmt = $this->connection->prepare(
            "SELECT a.*, p.nombre AS profesor_nombre FROM avisos a 
             INNER JOIN profesor p ON a.id_profesor = p.id
             WHERE a.fecha_publicacion <= CURDATE() 
             ORDER BY a.fecha_creacion DESC"
        );
        $stmt->execute();
        return $stmt->get_result();
    }
}
