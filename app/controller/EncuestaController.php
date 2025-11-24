<?php
include_once "app/models/Encuesta.php";
include_once "config/db_connection.php";

class EncuestaController {

    private $model;

    public function __construct() {
        global $connection;
        $this->model = new Encuesta($connection);

    }

    public function index() {
        $id_profesor = $_SESSION['profesor_id'] ?? null;

        if (!$id_profesor) {
            echo "Error: no hay profesor en sesión.";
            exit;
        }

        $encuestas = $this->model->obtenerEncuestas();
        $actividades = $this->model->obtenerActividadesPorProfesor($id_profesor);

        include_once "app/Views/Encuestas/index.php";
    }

    // ============================
    // GUARDAR ENCUESTA
    // ============================
    public function guardar() {
        $id_profesor = $_SESSION['profesor_id'] ?? null;

        if (!$id_profesor) {
            echo "Error: no hay profesor en sesión.";
            exit;
        }

        $encuesta = $_POST['encuesta'];
        $pregunta = $_POST['pregunta'];
        $id_actividad = $_POST['id_actividad'];

        $this->model->insertarEncuesta($encuesta, $pregunta, $id_profesor, $id_actividad);

        header("Location: index.php?controller=encuesta&action=index");
    }

    // ============================
    // ELIMINAR ENCUESTA
    // ============================
  public function eliminar() {
    $id_encuesta = $_GET['id_encuesta'];

    $resultado = $this->model->eliminarEncuesta($id_encuesta);

    // Guardamos mensaje en la sesión
    if ($resultado === "tiene_respuestas") {
        $_SESSION['mensaje'] = "No se puede eliminar la encuesta porque tiene respuestas.";
    } elseif ($resultado === "eliminado") {
        $_SESSION['mensaje'] = "Encuesta eliminada correctamente.";
    } else {
        $_SESSION['mensaje'] = "Error al eliminar la encuesta.";
    }

    // Marcamos redirección para que index.php muestre mensaje
    $_SESSION['redireccion'] = true;

    // En tu proyecto MVC, NO usamos header si ya salió HTML
    // Simplemente volvemos al index usando el ruteador
    $this->index(); // vuelve a cargar la página de encuestas
}





    // ============================
    // VER PREGUNTAS
    // ============================
    public function verPreguntas() {
        $id_profesor = $_SESSION['profesor_id'] ?? null;

        if (!$id_profesor) {
            echo "Error: no hay profesor en sesión.";
            exit;
        }

        $id_encuesta = $_GET['id_encuesta'] ?? null;

        if (!$id_encuesta) {
            echo "Error: encuesta no especificada.";
            exit;
        }

        $preguntas = $this->model->obtenerPreguntasPorEncuesta($id_encuesta);

        include_once "app/Views/Encuestas/ver_preguntas.php";
    }

    // ============================
    // GUARDAR PREGUNTAS
    // ============================
    public function guardarPreguntas() {
        $id_encuesta = $_POST['id_encuesta'];
        $preguntas = $_POST['preguntas'];

        foreach ($preguntas as $texto) {
            if (trim($texto) != "") {
                $this->model->insertarPregunta($id_encuesta, $texto);
            }
        }

        header("Location: index.php?controller=encuesta&action=verPreguntas&id_encuesta=" . $id_encuesta);
    }

    // ============================
    // ELIMINAR PREGUNTA
    // ============================
    public function eliminarPregunta() {
        $id = $_GET['id'];
        $id_encuesta = $_GET['id_encuesta'];

        $this->model->eliminarPregunta($id);

        header("Location: index.php?controller=encuesta&action=verPreguntas&id_encuesta=" . $id_encuesta);
    }





    // Mostrar alumnos asignados y no asignados
public function asignar() {
    $id_encuesta = $_GET['id_encuesta'];

    $asignados = $this->model->obtenerAlumnosAsignados($id_encuesta);
    $noAsignados = $this->model->obtenerAlumnosNoAsignados($id_encuesta);

    include "app/Views/Encuestas/asignar_alumnos.php";
}

// Guardar asignaciones
public function guardarAsignacion() {
    $id_encuesta = $_POST['id_encuesta'];

    if (!empty($_POST['alumnos'])) {
        foreach ($_POST['alumnos'] as $id_alumno) {
            $this->model->asignarEncuestaAlumno($id_encuesta, $id_alumno);
        }
    }

    header("Location: index.php?controller=encuesta&action=asignar&id_encuesta=" . $id_encuesta);
}

// Quitar alumno de la encuesta
public function eliminarAsignacion() {
    $id_encuesta = $_GET['id_encuesta'];
    $id_alumno = $_GET['id_alumno'];

    $this->model->eliminarAsignacion($id_encuesta, $id_alumno);

    header("Location: index.php?controller=encuesta&action=asignar&id_encuesta=" . $id_encuesta);
}

}

