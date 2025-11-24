<?php

include_once "app/models/Recomendacion.php";
include_once "app/models/Alumno.php";
include_once "app/models/Actividad.php";

class RecomendacionController {

    private $model;
    private $connection;

    public function __construct($connection){
        $this->connection = $connection;
        $this->model = new Recomendacion($connection);
    }

    public function listar(){
        $profesor_id = $_SESSION["profesor_id"];
        $recomendaciones = $this->model->listarPorProfesor($profesor_id);

        include_once "app/Views/Recomendacion/listar.php";
    }

    public function crear(){
        $profesor_id = $_SESSION["profesor_id"];

        $alumnoModel = new Alumno($this->connection);
        $actividadModel = new Actividad($this->connection);

        $alumnos = $alumnoModel->obtenerTodos(); // Devuelve mysqli_result
        $actividades = $actividadModel->consultarPorProfesor($profesor_id);

        include_once "app/Views/Recomendacion/crear.php";
     }

    public function guardar(){
    $id_profesor = $_SESSION["profesor_id"];
    $id_alumno = $_POST["id_alumno"];
    $id_actividad = $_POST["id_actividad"];
    $titulo = $_POST["titulo"];
    $descripcion = $_POST["descripcion"];
    $fecha_publicacion = $_POST["fecha_publicacion"];

    $this->model->crear(
        $id_profesor,
        $id_alumno,
        $id_actividad,
        $titulo,
        $descripcion,
        $fecha_publicacion
    );

    header("Location: index.php?controller=recomendacion&action=listar");
}

    public function editar(){
    $id = $_GET["id"];
    $recomendacion = $this->model->buscarPorId($id);

    $alumnoModel = new Alumno($this->connection);
    $actividadModel = new Actividad($this->connection);

    $alumnos = $alumnoModel->obtenerTodos();
    $actividades = $actividadModel->consultarPorProfesor($_SESSION["profesor_id"]);

    include_once "app/Views/Recomendacion/editar.php";
}

    public function actualizar(){
    $hoy = date("Y-m-d");

    $id = $_POST["id"];
    $id_alumno = $_POST["id_alumno"];
    $id_actividad = $_POST["id_actividad"];
    $titulo = $_POST["titulo"];
    $descripcion = $_POST["descripcion"];
    $fecha_publicacion = $_POST["fecha_publicacion"];

    $this->model->actualizar(
        $id,
        $id_alumno,
        $id_actividad,
        $titulo,
        $descripcion,
        $fecha_publicacion
    );

    header("Location: index.php?controller=recomendacion&action=listar");
}

    public function eliminar(){
        $id = $_GET["id"];
        $this->model->eliminar($id);

        header("Location: index.php?controller=recomendacion&action=listar");
    }

    public function verRecomendacionesAlumno() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'alumno') {
            header("Location: index.php?controller=login&action=mostrarLogin");
            exit();
        }

        $id_alumno = $_SESSION['alumno_id'];

        include_once "app/models/Recomendacion.php";
        $model = new Recomendacion($this->connection);
        $recomendaciones = $model->listarParaAlumno($id_alumno);

        include_once "app/Views/Recomendacion/verAlumno.php";
    }
}
