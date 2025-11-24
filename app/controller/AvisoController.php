<?php
include_once "app/models/Aviso.php";
include_once "app/models/Alumno.php";

class AvisoController {
    private $model;
    private $connection;

    public function __construct($connection){
        $this->connection = $connection;
        $this->model = new Aviso($connection);
    }

    // Vista para crear aviso
   public function crear(){
        // Cargar alumnos desde el modelo Alumno
        $alumnoModel = new Alumno($this->connection);
        $alumnos = $alumnoModel->obtenerTodos();

        include_once "app/Views/Avisos/crear.php";
   }


    // Guardar aviso
   public function guardar(){
        $titulo = $_POST['titulo'];
        $descripcion = $_POST['descripcion'];
        $fecha_publicacion = $_POST['fecha_publicacion'];
        $id_profesor = $_SESSION['profesor_id'];
        $id_alumno = $_POST['id_alumno']; // NUEVO

        $resultado = $this->model->crear($titulo, $descripcion, $fecha_publicacion, $id_profesor, $id_alumno);
    
        if ($resultado) {
            header("Location: index.php?controller=aviso&action=lista&success=1");
        } else {
            header("Location: index.php?controller=aviso&action=lista&error=1");
        }
        exit();
    }


    // Listar avisos de un profesor
    public function lista(){
        $id_profesor = $_SESSION['profesor_id'];
        $avisos = $this->model->obtenerPorProfesor($id_profesor);
        include_once "app/Views/Avisos/lista.php";
    }

    // Editar aviso
    public function editar(){
        $id = $_GET['id'];
        $aviso = $this->model->obtenerPorId($id);
        include_once "app/Views/Avisos/editar.php";
    }

    // Actualizar aviso
    public function actualizar() {
        $id = $_POST['id'];
        $titulo = $_POST['titulo'];
        $descripcion = $_POST['descripcion'];
        $fecha_publicacion = $_POST['fecha_publicacion'];

        $resultado = $this -> model -> actualizar($id, $titulo, $descripcion, $fecha_publicacion);

        if ($resultado) {
            $resultado = "Actualización exitosa";
        } else {
            $resultado = "Error al actualizar el aviso";
        }
    
        include_once "app/Views/Avisos/editar.php";
    }


    // Eliminar aviso
    public function eliminar(){
        $id = $_GET['id'];
        $this->model->eliminar($id);
        header("Location: index.php?controller=aviso&action=lista");
    }

    // Vista para alumnos
    public function VerAlumnos(){
        $avisos = $this->model->obtenerParaAlumnos();
        include_once "app/Views/Avisos/VerAlumnos.php";
    }
}