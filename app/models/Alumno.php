<?php
   
   class Alumno{

        private $connection;

        public function __construct($connection){
            $this -> connection = $connection;
        }

        public function dashboard(){
            include "app/Views/Alumno/index.php";
        }

        public function insertarUsuario($matricula, $nombre, $apellidop, $apellidom, $genero, $programaE,$correo, $username, $password){

            $sql_statement = "INSERT INTO alumno (matricula,nombre, apellidop, apellidom, genero, programaE, correo, username, pass ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $statement = $this -> connection -> prepare($sql_statement);
            $statement -> bind_param("sssssssss", $matricula,$nombre, $apellidop, $apellidom, $genero, $programaE,$correo, $username, $password);

            return $statement -> execute();
        }
        
        public function consultarUsuarios(){
           $sql_statement = "SELECT * FROM alumno";

           $result = $this -> connection -> query($sql_statement);
           return $result;
        }

        public function consultarPorID($id_browser){
            $sql_statement = "SELECT * FROM alumno WHERE id = ?";

            $statement = $this -> connection -> prepare($sql_statement);
            $statement -> bind_param("i", $id_browser);

            $statement -> execute();

            $result = $statement -> get_result();

            return $result -> fetch_assoc();
        }

        public function consultarPorUsername($username){
            $sql_statement = "SELECT * FROM alumno WHERE username = ? LIMIT 1";

            $statement = $this->connection->prepare($sql_statement);
            $statement->bind_param("s", $username);
            $statement->execute();
            $result = $statement->get_result();
            
            return $result->fetch_assoc(); 
        }

        public function actualizarUsuario($id, $nombre, $apellidop, $apellidom, $correo, $username){
            $statement = $this -> connection -> prepare( "UPDATE alumno SET nombre = ?, apellidop = ?, apellidom = ?, correo = ?, username = ? WHERE id = ?");
            
            $statement->bind_param("sssssi", $nombre, $apellidop, $apellidom, $correo, $username, $id);
            
            return $statement->execute();
        }

        public function eliminarAlumno($id_browser) {
            $statement = $this -> connection -> prepare("DELETE FROM alumno WHERE id = ?");
            $statement->bind_param("i", $id_browser);
            $statement->execute();

            $filas_afectadas = $statement->affected_rows;

            $statement->close();
            return $filas_afectadas > 0;
        }

        public function obtenerTodos() {
            $query = "SELECT id, nombre, apellidop, apellidom FROM alumno";
            $stmt = $this->connection->prepare($query);
            $stmt->execute();
            return $stmt->get_result();
        }

    public function obtenerRecomendacionesPublicadas($idAlumno) {
        $sql = "SELECT r.recomendacion, r.fecha, CONCAT(p.nombre, ' ', p.apellidop) AS profesor_nombre
            FROM recomendacion r INNER JOIN profesor p ON r.idProfesor = p.id
            WHERE r.idAlumno = ? AND r.estado = 'publicado'ORDER BY r.fecha DESC";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $idAlumno);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function obtenerEncuestasAsignadasAlumno($id_alumno) {
        $stmt = $this->connection->prepare(
            "SELECT ea.id_encuesta, e.encuesta, e.id_actividad, ea.fecha_asignacion
            FROM encuesta_alumno ea INNER JOIN encuesta e ON ea.id_encuesta = e.id_encuesta
            WHERE ea.id_alumno = ?");
        $stmt->bind_param("i", $id_alumno);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function obtenerPreguntasPorEncuesta($id_encuesta) {
        $stmt = $this->connection->prepare(
            "SELECT * FROM pregunta WHERE id_encuesta = ?"
        );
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

    public function obtenerAlumnosAsignados($id_encuesta) {
        $stmt = $this->connection->prepare(
            "SELECT a.id AS id_alumno, a.nombre, a.apellidop, a.apellidom, ea.fecha_asignacion FROM alumno a
            INNER JOIN encuesta_alumno ea ON ea.id_alumno = a.id WHERE ea.id_encuesta = ?" );
        $stmt->bind_param("i", $id_encuesta);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function obtenerAlumnosNoAsignados($id_encuesta) {
        $stmt = $this->connection->prepare(
            "SELECT a.id AS id_alumno, a.nombre, a.apellidop, a.apellidom FROM alumno a 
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
}





