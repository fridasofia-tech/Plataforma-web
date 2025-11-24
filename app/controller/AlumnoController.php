<?php
   include_once  "app/models/Alumno.php";
   include_once  "app/models/Encuesta.php";
   include_once "config/db_connection.php";
  
   class AlumnoController{
    private $model;
    private $encuestaModel; // modelo encuesta

    public function __construct($connection){
      $this -> model = new Alumno($connection);
      $this->encuestaModel = new Encuesta($connection); // inicializar modelo encuesta
    }

    public function insertarUsuario(){

      if(isset($_POST['enviar'])){
        $matricula = trim ($_POST['matricula']);
        $nombre = trim ($_POST['nombre']);
        $apellidop = trim ($_POST['apellidop']); 
        $apellidom = trim ($_POST['apellidom']);
        $genero = $_POST['genero'];
        $programaE = trim ($_POST['programaE']);
        $correo = trim ($_POST['correo']);
        $username = trim ($_POST['username']);
        $password = password_hash ($_POST['pass'], PASSWORD_BCRYPT);

        $insert = $this -> model -> insertarUsuario( $matricula,$nombre, $apellidop, $apellidom, $genero, $programaE, $correo, $username, $password);

        if($insert){
          $mensaje ="Registro exitoso";
        }else{
          $mensaje = "Error al registrar";
        }
      }
      include_once "app/Views/Alumno/form_insertAlumno.php";
    }

    public function consultarUsuarios(){
      $usuarios = $this -> model -> consultarUsuarios();

      include_once "app/Views/Alumno/Consulta.php";
    }


    public function actualizarUsuario(){
      if(isset($_GET['id'])&& is_numeric($_GET['id'])){

        $id_browser = (int) $_GET['id'];

        if (isset($_POST['editar'])) {
          $matricula = $_POST['matricula'];
          $nombre = $_POST['nombre'];
          $apellidop = $_POST['apellidop'];
          $apellidom = $_POST['apellidom'];
          $genero = $_POST['genero'];
          $programaE = $_POST['programaE'];
          $correo = $_POST['correo'];
          $username = $_POST['username'];
           
          if ($this->model->actualizarUsuario($id_browser, $matricula, $nombre, $apellidop, $apellidom, $genero, $programaE, $correo, $username)) {
            header("Location: index.php?controller=alumno&action=consultarUsuarios");
            exit();
          } else {
            echo "Error al actualizar el registro.";
          }
        }
        $row = $this -> model -> consultarPorID($id_browser);
        include_once  "app/Views/Alumno/Editar.php";
        return;
      }
    }

    public function index(){
      include_once "app/Views/Alumno/index.php";
    }
       
    public function consultarMiUsuario(){
      $username = $_SESSION['username'] ?? '';

      if(!$username){
        header("Location: index.php?controller=login&action=mostrarLogin");
        exit();
      }
      $usuario = $this->model->consultarPorUsername($username);
      include_once "app/Views/Alumno/miUsuario.php";
    }

      public function actualizarMiUsuario(){
        if(!isset($_SESSION['username'])){
          header("Location: index.php?controller=login&action=mostrarLogin");
          exit();
        }
        if(isset($_POST['id'])){
          $id = (int)$_POST['id'];
          $matricula = $_POST['matricula'];  
          $nombre = $_POST['nombre'];
          $apellidop = $_POST['apellidop'];
          $apellidom = $_POST['apellidom'];
          $genero    = $_POST['genero'];
          $correo = $_POST['correo'];
          $programaE = $_POST['programaE'];
          $username = $_SESSION['username']; 

          $update = $this->model->actualizarUsuario($id, $nombre, $apellidop, $apellidom, $correo, $username);

          if($update){
            header("Location: index.php?controller=alumno&action=consultarMiUsuario&msg=success");
          } else {
            header("Location: index.php?controller=alumno&action=consultarMiUsuario&msg=error");
          }
          exit();
        }
      }

    public function eliminar() {
      if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $id = (int) $_GET['id'];

        $resultado = $this->model->eliminarAlumno($id);

        if ($resultado) {
          header("Location: index.php?action=consultar&msg=eliminado");
          exit();
        } else {
          header("Location: index.php?action=consultar&msg=no_encontrado");
          exit();
        }
      } else {
        header("Location: index.php?action=consultar&msg=error_id");
        exit();
      }
    }

    public function dashboard(){
      session_start();
      $id_alumno = $_SESSION['id']; 

      $actividades = $this->model->obtenerActividadesPorAlumno($id_alumno);

      include "app/Views/Alumno/dashboard.php";
    }

    public function obtenerTodos(){
      return $this->model->obtenerTodos();
    }

    public function misRecomendaciones() {
      $idAlumno = $_SESSION['alumno_id'];

      $recomendaciones = $this->model->obtenerRecomendacionesPublicadas($idAlumno);

      include "app/Views/Alumno/recomendaciones.php";
    }

    public function verEncuestas() {
      $id_alumno = $_SESSION['id'] ?? null;
      if(!$id_alumno) { echo "Error: alumno no en sesión."; exit; }

      $encuestas = $this->encuestaModel->obtenerEncuestasAsignadasAlumno($id_alumno);
      include_once "app/Views/Alumno/encuestas.php";
    }

    public function responderEncuesta() {
      $id_alumno = $_SESSION['id'] ?? null;
      $id_encuesta = $_GET['id_encuesta'] ?? null;

      if(!$id_alumno || !$id_encuesta) {
        echo "Error.";
        exit;
      }
      $preguntas = $this->encuestaModel->obtenerPreguntasPorEncuesta($id_encuesta);
      include_once "app/Views/Alumno/responder_encuesta.php";
    }

    public function guardarRespuestas() {
      $id_alumno = $_SESSION['id'] ?? null;
      $id_encuesta = $_POST['id_encuesta'] ?? null;
      $respuestas = $_POST['respuestas'] ?? [];

      if(!$id_alumno || !$id_encuesta || empty($respuestas)) {
        echo "Error.";
        exit;
      }
      $this->encuestaModel->guardarRespuestasAlumno($id_alumno, $id_encuesta, $respuestas);
      header("Location: index.php?controller=alumno&action=verEncuestas");
    }

    public function consultarRegistroPublico() {
      if (isset($_SESSION['username'])) {
          header("Location: index.php?controller=alumno&action=consultarMiUsuario");
          exit();
      }

      $username = $_GET['user'] ?? null;

      if (!$username) {
          echo "Error: no se puede consultar sin usuario.";
          exit();
      }

      $usuario = $this->model->consultarPorUsername($username);

      if (!$usuario) {
          // Si no encontró nada
          $error = "No se encontró el usuario que intentas consultar.";
      }

      include "app/Views/Alumno/consulta_publica.php";
    }

    public function registroPublico() {

      if (isset($_POST['registrar'])) {

        $matricula = trim($_POST['matricula']);
        $nombre = trim($_POST['nombre']);
        $apellidop = trim($_POST['apellidop']);
        $apellidom = trim($_POST['apellidom']);
        $genero = $_POST['genero'];
        $programaE = trim($_POST['programaE']);
        $correo = trim($_POST['correo']);
        $username = trim($_POST['username']);
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

        $insert = $this->model->insertarUsuario(
          $matricula, $nombre, $apellidop, $apellidom, $genero,
          $programaE, $correo, $username, $password);

        if ($insert) {
          header("Location: index.php?controller=alumno&action=consultarRegistroPublico&user=" . urlencode($username));
          exit();
        } else {
          $mensaje = "Error al registrar usuario";
        }
      }
      include_once "app/Views/Alumno/form_insertAlumno.php";
  }












    
   }