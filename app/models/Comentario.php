<?php
class ComentarioModel {

    private $connection;

    public function __construct($connection){
        $this->connection= $connection;
    }

    public function agregar($publicacion_id, $usuario_id, $tipo_usuario, $comentario){
        $fecha = date("Y-m-d H:i:s");
        $sql = "INSERT INTO comentarios (publicacion_id, usuario_id, tipo_usuario, comentario, fecha)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("iisss", $publicacion_id, $usuario_id, $tipo_usuario, $comentario, $fecha);
        return $stmt->execute();
    }

    public function obtenerPorPublicacion($publicacion_id){
        $sql = "SELECT c.*, 
                       IF(c.tipo_usuario='alumno', a.nombre, p.nombre) AS nombre,
                       IF(c.tipo_usuario='alumno', a.apellidop, p.apellidop) AS apellidop
                FROM comentarios c
                LEFT JOIN alumno a ON c.usuario_id = a.id AND c.tipo_usuario='alumno'
                LEFT JOIN profesor p ON c.usuario_id = p.id AND c.tipo_usuario='profesor'
                WHERE c.publicacion_id = ?
                ORDER BY c.fecha ASC";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $publicacion_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
// Alumno — valida dueño
public function eliminar($id, $usuario_id, $tipo_usuario){
    $sql = "DELETE FROM comentarios WHERE id = ? AND usuario_id = ? AND tipo_usuario = ?";
    $stmt = $this->connection->prepare($sql);
    $stmt->bind_param("iis", $id, $usuario_id, $tipo_usuario);
    return $stmt->execute();
}

// Profesor — borra cualquier comentario
public function eliminarForce($id){
    $sql = "DELETE FROM comentarios WHERE id = ?";
    $stmt = $this->connection->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
// ComentarioModel.php
public function obtenerPorId($comentario_id){
    $sql = "SELECT * FROM comentarios WHERE id = ?";
    $stmt = $this->connection->prepare($sql);
    $stmt->bind_param("i", $comentario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc(); // Devuelve un solo comentario
}

}
?>
