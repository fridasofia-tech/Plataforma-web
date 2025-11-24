<?php
class ForoModel {

    private $connection;

    public function __construct($connection){
        $this->connection= $connection;
    }

    public function crearForo($titulo, $descripcion, $profesor_id){
        $fecha = date("Y-m-d H:i:s");
        $sql = "INSERT INTO foros (titulo, descripcion, profesor_id, fecha)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ssis", $titulo, $descripcion, $profesor_id, $fecha);
        return $stmt->execute();
    }

    public function obtenerForosProfesor($profesor_id){
        $sql = "SELECT * FROM foros WHERE profesor_id = ? ORDER BY fecha DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $profesor_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function obtenerForo($id){
        $sql = "SELECT * FROM foros WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
public function obtenerPorId($id){
    $sql = "SELECT * FROM publicaciones WHERE id = ?";
    $query = $this->connection->prepare($sql);
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();
    return $result->fetch_assoc();
}


}
?>
