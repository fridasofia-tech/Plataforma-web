<?php
include_once "app/models/Actividad.php";

class ActividadController {

    private $model;
    private $connection; 

    public function __construct($connection){
        $this->connection = $connection;
        $this->model = new Actividad($connection);
    }

    public function consultar(){
        $profesor = $_SESSION["username"];
        $profesor_id = $_SESSION["profesor_id"]; 

        $actividades = $this->model->consultarPorProfesor($profesor_id);

        include_once "app/Views/Actividad/lista.php";
    }

    public function crear(){
        include_once "app/Views/Actividad/crear.php";
    }

    public function insertar(){
        $profesor_id = $_SESSION["profesor_id"];

        $titulo = $_POST["titulo"];
        $descripcion = $_POST["descripcion"];

        $this->model->insertar($titulo, $descripcion, $profesor_id);

        header("Location: index.php?controller=actividad&action=consultar");
    }

    public function editar(){
        $id = $_GET["id"];
        $actividad = $this->model->consultarPorID($id);

        include "app/Views/Actividad/editar.php";
    }

    public function actualizar(){
        $id = $_POST["id"];
        $titulo = $_POST["titulo"];
        $descripcion = $_POST["descripcion"];

        $this->model->actualizar($id, $titulo, $descripcion);

        header("Location: index.php?controller=actividad&action=consultar");
    }

    public function eliminar() {
        $id = $_GET['id'];

        if ($this->model->eliminar($id)) {
            header("Location: index.php?controller=actividad&action=consultar&msg=ok");
        } else {
            header("Location: index.php?controller=actividad&action=consultar&msg=error");
        }
        exit;
    }

    public function asignar(){
        $id = $_GET["id"];
        $actividad = $this->model->consultarPorID($id);
        $alumnos = $this->model->obtenerAlumnos();

        include "app/Views/Actividad/asignar.php";
    }

    public function asignarGuardar() {
        $id_actividad = $_POST['id_actividad'] ?? null;
        $id_alumno    = $_POST['id_alumno'] ?? null;
        $fecha_limite = $_POST['fecha_limite'] ?? null;
        $id_profesor  = $_SESSION['profesor_id'] ?? null;

        $hoy = date("Y-m-d");
        if ($fecha_limite < $hoy) {
            echo "<p style='color:red; font-weight:bold;'>La fecha límite no puede ser anterior al día de hoy.</p>";
            echo "<a href='index.php?controller=actividad&action=asignar&id={$id_actividad}'>Volver</a>";
            exit();
        }
        if ($id_actividad && $id_alumno && $id_profesor && $fecha_limite ) {
            
            $this->model->asignar($id_actividad, $id_profesor, $id_alumno, $fecha_limite );

            header("Location: index.php?controller=actividad&action=consultar");
            exit(); 
        } else {
            echo "<p style='color:red; font-weight:bold;'>Error: faltan datos para asignar la actividad. Por favor, completa todos los campos.</p>";
            echo "<a href='index.php?controller=actividad&action=asignar&id={$id_actividad}'>Volver</a>";
        }
    }

    public function verMisActividades() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'alumno') {
            header('Location: index.php?controller=login&action=mostrarLogin');
            exit();
        }

        $id_alumno = $_SESSION['id'] ?? null;
        if (!$id_alumno) {
            header('Location: index.php?controller=login&action=mostrarLogin');
            exit();
        }
        $this->model->marcarVencidas();

        $actividades = $this->model->obtenerActividadesPorAlumno($id_alumno);

        include_once "app/Views/Actividad/mis_actividades.php";
    }

    public function completarActividad() {
        $id_actividad = $_GET['id'] ?? null;
        $id_alumno = $_SESSION['id'] ?? null;

        if ($id_actividad && $id_alumno) {
            $this->model->marcarComoCompletada($id_actividad, $id_alumno);
        }
        header("Location: index.php?controller=actividad&action=verMisActividades");
        exit();
    }

    public function calificarGuardar() {
        $id_actividad = $_POST['id_actividad'] ?? null;
        $id_alumno = $_SESSION['id'] ?? null;
        $puntuacion = $_POST['puntuacion'] ?? null;

        if ($id_actividad && $id_alumno && $puntuacion) {
            $this->model->calificarActividad($id_actividad, $id_alumno, $puntuacion);
        }
        header("Location: index.php?controller=actividad&action=verMisActividades");
        exit();
    }

    public function marcarComoCompletada($id_actividad, $id_alumno) {
        $stmt = $this->connection->prepare(
            "UPDATE asignacion SET completada = 1 WHERE id_actividad = ? AND id_alumno = ?"
        );
        $stmt->bind_param("ii", $id_actividad, $id_alumno);
        return $stmt->execute();
    }

    public function calificar() {
        $id_actividad = $_GET['id'] ?? null;
        if (!$id_actividad) {
            echo "Actividad no encontrada.";
            return;
        }
        include_once "app/Views/Actividad/calificar.php";
    }
}
