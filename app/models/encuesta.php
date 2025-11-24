<?php
class Encuesta {

    private $connection;

    public function __construct($connection) {
        $this->connection = $connection;
    }

    public function insertarEncuesta($encuesta, $pregunta, $id_profesor, $id_actividad) {
        $stmt = $this->connection->prepare("INSERT INTO encuesta (encuesta, pregunta, id_profesor, id_actividad) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssii", $encuesta, $pregunta, $id_profesor, $id_actividad);
        return $stmt->execute();
    }

    public function obtenerEncuestas() {
        $query = "SELECT e.id_encuesta, e.encuesta, e.pregunta, p.nombre AS profesor, 
            a.titulo AS actividad, a.id AS id_actividad FROM encuesta e
            LEFT JOIN profesor p ON e.id_profesor = p.id LEFT JOIN actividad a ON e.id_actividad = a.id";
        return $this->connection->query($query);
    }

    public function obtenerActividadesPorProfesor($id_profesor) {
        $stmt = $this->connection->prepare("SELECT id, titulo, descripcion FROM actividad WHERE profesor_id = ?");
        $stmt->bind_param("i", $id_profesor);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function eliminarEncuesta($id_encuesta) {

    if(empty($id_encuesta)){
        return "no_id";
    }

    // Validamos si tiene respuestas
    if($this->tieneRespuestas($id_encuesta)){
        return "tiene_respuestas";
    }

    $sql = "DELETE FROM encuesta WHERE id_encuesta = ?";
    $query = $this->connection->prepare($sql);  // FIX: USAR connection
    $query->bind_param("i", $id_encuesta);

    if($query->execute()){
        return "eliminado";
    } else {
        return "error";
    }
}

    public function insertarPregunta($id_encuesta, $texto) {
        $stmt = $this->connection->prepare("INSERT INTO pregunta (id_encuesta, texto) VALUES (?, ?)" );
        $stmt->bind_param("is", $id_encuesta, $texto);
        return $stmt->execute();
    }

    public function obtenerPreguntasPorEncuesta($id_encuesta) {
        $stmt = $this->connection->prepare("SELECT * FROM pregunta WHERE id_encuesta = ?");
        $stmt->bind_param("i", $id_encuesta);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function eliminarPregunta($id) {
        $stmt = $this->connection->prepare("DELETE FROM pregunta WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function obtenerAlumnosPorActividad($id_actividad) {
        $stmt = $this->connection->prepare("SELECT a.id AS id_alumno, a.nombre, a.apellido FROM alumno a
            INNER JOIN inscripcion i ON i.id_alumno = a.id WHERE i.id_actividad = ?");
        $stmt->bind_param("i", $id_actividad);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function obtenerAlumnosAsignados($id_encuesta) {
        $stmt = $this->connection->prepare("SELECT a.id AS id_alumno, a.nombre, a.apellidop, a.apellidom, ea.fecha_asignacion
            FROM alumno a INNER JOIN encuesta_alumno ea ON ea.id_alumno = a.id WHERE ea.id_encuesta = ?");
        $stmt->bind_param("i", $id_encuesta);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function obtenerAlumnosNoAsignados($id_encuesta) {
        $stmt = $this->connection->prepare("SELECT a.id AS id_alumno, a.nombre, a.apellidop, a.apellidom FROM alumno a
            WHERE a.id NOT IN (SELECT id_alumno FROM encuesta_alumno WHERE id_encuesta = ?)");
        $stmt->bind_param("i", $id_encuesta);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function asignarEncuestaAlumno($id_encuesta, $id_alumno) {
        $stmt = $this->connection->prepare("INSERT INTO encuesta_alumno (id_encuesta, id_alumno, fecha_asignacion) VALUES (?, ?, NOW())");
        $stmt->bind_param("ii", $id_encuesta, $id_alumno);
        return $stmt->execute();
    }

    public function eliminarAsignacion($id_encuesta, $id_alumno) {
        $stmt = $this->connection->prepare("DELETE FROM encuesta_alumno WHERE id_encuesta = ? AND id_alumno = ?");
        $stmt->bind_param("ii", $id_encuesta, $id_alumno);
        return $stmt->execute();
    }

    public function obtenerEncuestasAsignadasAlumno($id_alumno) {
        $stmt = $this->connection->prepare("SELECT ea.id_encuesta, e.encuesta, e.id_actividad, ea.fecha_asignacion
            FROM encuesta_alumno ea INNER JOIN encuesta e ON ea.id_encuesta = e.id_encuesta WHERE ea.id_alumno = ?");
        $stmt->bind_param("i", $id_alumno);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function obtenerPreguntasPorEncuestas($id_encuesta) {
        $stmt = $this->connection->prepare("SELECT * FROM pregunta WHERE id_encuesta = ?");
        $stmt->bind_param("i", $id_encuesta);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function guardarRespuestasAlumno($id_alumno, $id_encuesta, $respuestas) {
        $stmt = $this->connection->prepare("INSERT INTO respuesta (id_encuesta, id_alumno, respuesta) VALUES (?, ?, ?)");
        foreach($respuestas as $pregunta_id => $respuesta) {
            $stmt->bind_param("iis", $id_encuesta, $id_alumno, $respuesta);
            $stmt->execute();
        }
        return true;
    }
    public function tieneRespuestas($id_encuesta){
    $sql = "SELECT COUNT(*) FROM respuesta WHERE id_encuesta = ?";
    $query = $this->connection->prepare($sql);
    $query->bind_param("i", $id_encuesta);
    $query->execute();
    $query->bind_result($total);
    $query->fetch();
    return $total > 0;
}

}
