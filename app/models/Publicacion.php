<?php
class PublicacionModel {

    private $connection;

    public function __construct($connection){
        $this->connection = $connection;
    }

    public function crear($foro_id, $usuario_id, $tipo_usuario, $contenido){
        $fecha = date("Y-m-d H:i:s");

        $sql = "INSERT INTO publicaciones (foro_id, usuario_id, tipo_usuario, contenido, fecha)
                VALUES (?, ?, ?, ?, ?)";

        $query = $this->connection->prepare($sql);
        $query->bind_param("iisss", $foro_id, $usuario_id, $tipo_usuario, $contenido, $fecha);

        return $query->execute();
    }

public function obtenerPublicacionesPorForo($foro_id){
    $sql = "SELECT p.*,
                   IF(p.tipo_usuario='alumno', a.nombre, pr.nombre) AS nombre,
                   IF(p.tipo_usuario='alumno', a.apellidop, pr.apellidop) AS apellidop
            FROM publicaciones p
            LEFT JOIN alumno a ON p.usuario_id = a.id AND p.tipo_usuario='alumno'
            LEFT JOIN profesor pr ON p.usuario_id = pr.id AND p.tipo_usuario='profesor'
            WHERE p.foro_id = ?
            ORDER BY p.fecha DESC";

    $query = $this->connection->prepare($sql);
    $query->bind_param("i", $foro_id);
    $query->execute();

    return $query->get_result();
}
public function obtenerPorId($id){
    $sql = "SELECT * FROM publicaciones WHERE id = ?";
    $stmt = $this->connection->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

    // Editar publicación
  public function editar($id, $usuario_id, $tipo_usuario, $nuevo_contenido){
    $sql = "UPDATE publicaciones SET contenido = ? WHERE id = ? AND usuario_id = ? AND tipo_usuario = ?";
    $stmt = $this->connection->prepare($sql);
    $stmt->bind_param("siis", $nuevo_contenido, $id, $usuario_id, $tipo_usuario);
    return $stmt->execute(); // Esto devuelve TRUE o FALSE, pero no lo hacemos echo en el controlador
}



    // Eliminar publicación
public function eliminar($id, $usuario_id, $tipo_usuario){
    if($tipo_usuario === 'alumno'){
        // Primero borramos los comentarios de la publicación, solo si el alumno es dueño
        $sqlComentarios = "DELETE c FROM comentarios c
                           INNER JOIN publicaciones p 
                           ON c.publicacion_id = p.id
                           WHERE p.id = ? AND p.usuario_id = ? AND p.tipo_usuario = 'alumno'";
        $stmt = $this->connection->prepare($sqlComentarios);
        $stmt->bind_param("ii", $id, $usuario_id);
        $stmt->execute();

        // Luego borramos la publicación
        $sqlPublicacion = "DELETE FROM publicaciones WHERE id = ? AND usuario_id = ? AND tipo_usuario = 'alumno'";
        $stmt2 = $this->connection->prepare($sqlPublicacion);
        $stmt2->bind_param("ii", $id, $usuario_id);
        return $stmt2->execute();
    }

    // Para profesor: borra sin restricciones
    if($tipo_usuario === 'profesor'){
        // Primero borrar comentarios
        $sqlComentarios = "DELETE FROM comentarios WHERE publicacion_id = ?";
        $stmt = $this->connection->prepare($sqlComentarios);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        // Luego borrar publicación
        $sqlPublicacion = "DELETE FROM publicaciones WHERE id = ?";
        $stmt2 = $this->connection->prepare($sqlPublicacion);
        $stmt2->bind_param("i", $id);
        return $stmt2->execute();
    }

    return false;
}




}

