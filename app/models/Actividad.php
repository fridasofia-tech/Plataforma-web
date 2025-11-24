<?php
class Actividad {
    
    private $connection;

    public function __construct($connection){
        $this->connection = $connection;
    }

    public function insertar($titulo, $descripcion, $profesor_id){
        $stmt = $this->connection->prepare("INSERT INTO actividad (titulo, descripcion, profesor_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $titulo, $descripcion, $profesor_id);
        return $stmt->execute();
    }
 
    public function consultarPorProfesor($profesor_id){
        $stmt = $this->connection->prepare(
            "SELECT * FROM actividad WHERE profesor_id = ?"
        );
        $stmt->bind_param("i", $profesor_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function consultarPorID($id){
        $stmt = $this->connection->prepare(
            "SELECT * FROM actividad WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function actualizar($id, $titulo, $descripcion){
        $stmt = $this->connection->prepare(
            "UPDATE actividad SET titulo=?, descripcion=? WHERE id=?"
        );
        $stmt->bind_param("ssi", $titulo, $descripcion, $id);
        return $stmt->execute();
    }

    public function eliminar($id){
        $check = $this->connection->prepare(
            "SELECT COUNT(*) FROM calificacion WHERE id_actividad = ?"
        );
        $check->bind_param("i", $id);
        $check->execute();
        $check->bind_result($count);
        $check->fetch();
        $check->close();

        if ($count > 0) {

            return false;
        }
        $stmt = $this->connection->prepare(
            "DELETE FROM actividad WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        return true;
    }

    public function asignar($id_actividad, $id_profesor, $id_alumno, $fecha_limite) {
       $fecha_asignacion = date('Y-m-d'); 

        $stmt = $this->connection->prepare("INSERT INTO asignacion (id_actividad, id_profesor, id_alumno, fecha_asignacion, fecha_limite) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iiiss", $id_actividad, $id_profesor, $id_alumno, $fecha_asignacion, $fecha_limite);
        return $stmt->execute();
    }

    public function obtenerAlumnos(){
        $result = $this->connection->query("SELECT * FROM alumno");
        return $result;
    }

     public function obtenerProfesores(){
        $sql = "SELECT id, nombre, apellidop FROM profesor";
        $result = $this->connection->query($sql);
        return $result;
    }

    public function obtenerActividadesPorAlumno($id_alumno){
       $sql = "
           SELECT 
                a.id,
                a.titulo,
                a.descripcion,
                ap.fecha_asignacion,
                ap.fecha_limite,
                ap.completada,
                ap.vencida,
                p.nombre AS profesor_nombre,
                p.apellidop AS profesor_apellidop
            FROM asignacion ap
            INNER JOIN actividad a ON ap.id_actividad = a.id
            INNER JOIN profesor p ON ap.id_profesor = p.id
            WHERE ap.id_alumno = ?
            ORDER BY ap.fecha_asignacion DESC";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id_alumno);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function marcarComoCompletada($id_actividad, $id_alumno) {
        $stmt = $this->connection->prepare("UPDATE asignacion SET completada = 1 WHERE id_actividad = ? AND id_alumno = ?");
        $stmt->bind_param("ii", $id_actividad, $id_alumno);
        return $stmt->execute();
    }

    public function marcarVencidas() {
       $hoy = date("Y-m-d");

        $stmt = $this->connection->prepare("UPDATE asignacion SET vencida = 1 WHERE fecha_limite < ? AND completada = 0");
        $stmt->bind_param("s", $hoy);
        return $stmt->execute();
    }

    public function calificarActividad($id_actividad, $id_alumno, $puntuacion) {
       $stmt = $this->connection->prepare("INSERT INTO calificacion (id_actividad, id_alumno, puntuacion, nombre_actividad) VALUES (?, ?, ?, ?)" );

       $actividad = $this->consultarPorID($id_actividad);
       $nombre_actividad = $actividad['titulo'] ?? '';

       $stmt->bind_param("iiis", $id_actividad, $id_alumno, $puntuacion, $nombre_actividad);
       return $stmt->execute();
    }

   public function obtenerCalificaciones($id_actividad) {
        $stmt = $this->connection->prepare(
        "SELECT c.puntuacion, c.comentario, a.nombre AS alumno FROM calificacion c INNER JOIN alumno a ON c.id_alumno = a.id WHERE c.id_actividad = ?");
        $stmt->bind_param("i", $id_actividad);
        $stmt->execute();
        return $stmt->get_result();
    }
}
