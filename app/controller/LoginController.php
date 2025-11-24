<?php
include_once "app/models/Login.php";
include_once  "config/db_connection.php";

class LoginController {

    private $model;

    public function __construct($connection){
        $this->model = new Login($connection);
    }

    public function mostrarLogin(){
        include_once "app/Views/Login.php";
    }

    public function autenticar(){
        session_start();
        $username = $_POST['username'];
        $password = $_POST['password'];

        $alumno = $this->model->loginAlumno($username, $password);
        if($alumno){
            $_SESSION["id"] = $alumno['id'];
            $_SESSION["username"] = $alumno['username'];
            $_SESSION["user_role"] = "alumno";
            $_SESSION["alumno_id"] = $alumno['id']; 
            header("Location: index.php?controller=alumno&action=index");
            exit();
        }
        $profesor = $this->model->loginProfesor($username, $password);
        if($profesor){
            $_SESSION["username"] = $profesor['username'];
            $_SESSION["user_role"] = "profesor";
            $_SESSION["profesor_id"] = $profesor['id'];
            header("Location: index.php?controller=profesor&action=index");
            exit();
        }

        $admin = $this->model->loginAdministrador($username, $password);
        if($admin){
            $_SESSION["username"] = $admin['username'];
             $_SESSION["user_role"] = "administrador";
            header("Location: index.php?controller=administrador&action=index");
            exit();
        }
        echo "<script>alert('Usuario o contraseña incorrectos'); window.location='index.php?controller=login&action=mostrarLogin';</script>";
    }

    public function logout(){
        session_start();
        session_destroy();
        header("Location: index.php?controller=login&action=mostrarLogin");
    }
}


