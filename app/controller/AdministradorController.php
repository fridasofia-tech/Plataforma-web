<?php

class AdministradorController {

    private $modelAlumno;
    private $modelProfesor;

    public function __construct($connection){
        $this->modelAlumno = new Alumno($connection);
        $this->modelProfesor = new Profesor($connection);
    }

    public function registrarAlumno() {
         $mensaje = '';
        if (isset($_POST['registrar'])) {
            $matricula  = $_POST['matricula'];
            $nombre     = $_POST['nombre'];
            $apellidop  = $_POST['apellidop'];
            $apellidom  = $_POST['apellidom'];
            $genero     = $_POST['genero'];
            $programaE  = $_POST['programaE'];
            $correo     = $_POST['correo'];
            $username   = $_POST['username'];
            $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);

            if ($this->modelAlumno->insertarUsuario($matricula, $nombre, $apellidop, $apellidom, $genero, $programaE, $correo, $username, $password)) {
                $mensaje = "Registro exitoso del alumno.";
            } else {
            $mensaje = "Error al registrar el alumno.";
            }
        }
        include_once "app/Views/Administrador/registrar_alumno.php";     
    }

    public function registrarProfesor() {
        $mensaje = '';
        if (isset($_POST['registrar'])) {
            $clave      = $_POST['clave'];
            $nombre     = $_POST['nombre'];
            $apellidop  = $_POST['apellidop'];
            $apellidom  = $_POST['apellidom'];
            $genero     = $_POST['genero'];
            $especialidad = $_POST['especialidad'];
            $correo     = $_POST['correo'];
            $username   = $_POST['username'];
            $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $this->modelProfesor->insertarUsuario($clave, $nombre, $apellidop, $apellidom, $genero, $especialidad, $correo, $username, $password);
           $mensaje = "Registro exitoso del profesor.";
            } else {
            $mensaje = "Error al registrar el profesor.";
            }
            include_once  "app/Views/Administrador/registrar_profesor.php";   
        }

    public function consultarAlumnos() {
        $alumnos = $this->modelAlumno->consultarUsuarios();
        include "app/Views/Administrador/lista_alumnos.php";
    }

    public function consultarProfesores() {
        $Profesor = $this->modelProfesor->consultarUsuarios();
        include "app/Views/Administrador/lista_profesores.php";
    }

    public function editarAlumno() {

        if (!isset($_GET['id'])) {
            die("ID inválido");
        }

        $id = (int) $_GET['id'];

        if(isset($_POST['editar'])){
            $matricula = $_POST['matricula'];
            $nombre = $_POST['nombre'];
            $apellidop = $_POST['apellidop'];
            $apellidom = $_POST['apellidom'];
            $genero = $_POST['genero'];
            $programaE = $_POST['programaE'];
            $correo = $_POST['correo'];
            $username = $_POST['username'];

            $this->modelAlumno->actualizarUsuario($id, $matricula, $nombre, $apellidop, $apellidom, $genero, $programaE, $correo, $username);

            header("Location: index.php?controller=administrador&action=consultarAlumnos&msg=editado");
            exit();
        }
        $alumno = $this->modelAlumno->consultarPorID($id);
        include "app/Views/Administrador/editar_alumno.php";
    }

    public function editarProfesor() {
        if (!isset($_GET['id'])) {
            die("ID inválido");
        }
        $id = (int) $_GET['id'];
        if (isset($_POST['editar'])) {
            $clave = $_POST['clave'];
            $nombre = $_POST['nombre'];
            $apellidop = $_POST['apellidop'];
            $apellidom = $_POST['apellidom'];
            $genero = $_POST['genero'];
            $especialidad = $_POST['especialidad'];
            $correo = $_POST['correo'];
            $username = $_POST['username'];

            $this->modelProfesor->actualizar($id, $clave, $nombre, $apellidop, $apellidom, $genero, $especialidad, $correo, $username);

            header("Location: index.php?controller=administrador&action=consultarProfesores&msg=editado");
            exit();
        } 
        $profesor = $this->modelProfesor->consultarPorID($id);

        include "app/Views/Administrador/editar_profesor.php";
    }

    public function eliminarProfesor() {
        if (!isset($_GET['id'])) {
            die("ID inválido");
        }
        $id = (int) $_GET['id'];
        $this->modelProfesor->eliminar($id);
        header("Location: index.php?controller=administrador&action=consultarProfesores&msg=eliminado");
        exit();
    }

    public function registroGeneral() {
      include "app/Views/Administrador/registro_general.php";
    }   

    public function eliminarAlumno() {

        if (!isset($_GET['id'])) {
            die("ID inválido");
        }
        $id = (int) $_GET['id'];
        $this->modelAlumno->eliminarAlumno($id);
        header("Location: index.php?controller=administrador&action=consultarAlumnos&msg=eliminado");
        exit();
    }

    public function index(){
        include "app/Views/Administrador/index.php";
    }
}


