<?php

   include_once "app/models/Profesor.php";
   include_once "config/db_connection.php";

   class ProfesorController{

    private $model;

    public function __construct($connection){
      $this -> model = new Profesor($connection);
    }

    public function insertarProfesor(){
      if(isset($_POST['enviar'])){
        $clave = trim ($_POST['clave']);
        $nombre = trim ($_POST['nombre']);
        $apellidop = trim ($_POST['apellidop']); 
        $apellidom = trim ($_POST['apellidom']);
        $genero = $_POST['genero'];
        $especialidad = trim ($_POST['especialidad']);
        $correo = trim ($_POST['correo']);
        $username = trim ($_POST['username']);
        $password = password_hash ($_POST['password'], PASSWORD_BCRYPT);
        $insert = $this -> model -> insertarUsuario( $clave,$nombre, $apellidop, $apellidom, $genero, $especialidad, $correo, $username, $password);

        if($insert){
          $mensaje = "Registro exitoso";
        }else{
          $mensaje = "Error al registrar";
        }
      }
      include_once "app/Views/Profesor/form_insertProfesor.php";
    }

    public function consultarUsuarios(){
      $usuarios = $this -> model -> consultarUsuarios();

      include_once  "app/Views/Profesor/Consulta.php";
    }

    public function actualizar(){
      if(isset($_GET['id'])&& is_numeric($_GET['id'])){

        $id_browser = (int) $_GET['id'];

        if (isset($_POST['editar'])) {
        $clave = $_POST['clave'];
        $nombre = $_POST['nombre'];
        $apellidop = $_POST['apellidop'];
        $apellidom = $_POST['apellidom'];
        $genero = $_POST['genero'];
        $especialidad = $_POST['especialidad'];
        $correo = $_POST['correo'];
        $username = $_POST['username'];
            
        if ($this->model->actualizar($id_browser, $clave, $nombre, $apellidop, $apellidom, $genero, $especialidad, $correo, $username)) {
            header("Location: index.php?action=consult");
            exit();
          } else {
            echo "Error al actualizar el registro.";
          }
        }
        $row = $this -> model -> consultarPorID($id_browser);  
        include_once  "app/Views/Profesor/Editar.php";
        return;
      }
    }

    public function eliminar() {
      if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $id = (int) $_GET['id'];

        $resultado = $this->model->eliminar($id);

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

    public function eliminarMiUsuario() {
      if(!isset($_SESSION['username'])){
        header("Location: index.php?controller=login&action=mostrarLogin");
        exit();
      }
      if(isset($_GET['id']) && is_numeric($_GET['id'])){
        $id = (int) $_GET['id'];
        $resultado = $this->model->eliminar($id);
        if($resultado){
          session_destroy();
          echo "<script>
            alert('Cuenta eliminada correctamente'); window.location='index.php?controller=login&action=mostrarLogin';
            </script>";
          exit();
        } else {
          echo "<script>
          alert('Error al eliminar la cuenta'); window.location='index.php?controller=profesor&action=consultarMiUsuario';
          </script>";
        }
      }
    }

    public function index(){
      include_once "app/Views/Profesor/index.php";
    }
       
    public function consultarMiUsuario(){
      $username = $_SESSION['username'] ?? '';

      if(!$username){
        header("Location: index.php?controller=login&action=mostrarLogin");
        exit();
      }
      $usuario = $this->model->consultarPorUsername($username);
      include_once "app/Views/Profesor/miInfo.php";
    }

       
    public function actualizarMiUsuario(){
      if(!isset($_SESSION['username'])){
        header("Location: index.php?controller=login&action=mostrarLogin");
        exit();
      }
      if(isset($_POST['id'])){
        $id = (int)$_POST['id'];
        $clave = $_POST['clave'];  
        $nombre = $_POST['nombre'];
        $apellidop = $_POST['apellidop'];
        $apellidom = $_POST['apellidom'];
        $genero    = $_POST['genero'];
        $correo = $_POST['correo'];
        $especialidad = $_POST['especialidad'];
        $username = $_SESSION['username']; 

        $update = $this->model->actualizarUsuario($id, $clave, $nombre, $apellidop, $apellidom, $genero, $especialidad, $correo, $username);

        if ($update) {
          header("Location: index.php?controller=profesor&action=consultarMiUsuario&msg=success");
          exit();
        } else {
          header("Location: index.php?controller=profesor&action=consultarMiUsuario&msg=error");
          exit();
        }
      }
    }  

  public function consultarRegistroPublico() {
    // Obtener username de la URL
    $username = $_GET['user'] ?? null;

    if (!$username) {
      $error = "No se proporcionó un usuario para consultar.";
      include_once "app/Views/Profesor/consulta_publica.php";
      return;
    }
    // Buscar registro público
    $usuario = $this->model->consultarPorUsername($username);

    if (!$usuario) {
      $error = "No se encontró el usuario que intentas consultar.";
    }
    // Mostrar vista pública
    include_once "app/Views/Profesor/consulta_publica.php";
  }

  public function registroPublico() {

    if (isset($_POST['enviar'])) {

      $clave = trim($_POST['clave']);
      $nombre = trim($_POST['nombre']);
      $apellidop = trim($_POST['apellidop']);
      $apellidom = trim($_POST['apellidom']);
      $genero = $_POST['genero'];
      $especialidad = trim($_POST['especialidad']);
      $correo = trim($_POST['correo']);
      $username = trim($_POST['username']);
      $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);

      // Insertar profesor
      $insert = $this->model->insertarUsuario(
      $clave, $nombre, $apellidop, $apellidom, $genero,
      $especialidad, $correo, $username, $pass);

      if ($insert) {
        header("Location: index.php?controller=profesor&action=consultarRegistroPublico&user=" . urlencode($username));
        exit();
      } else {
        $mensaje = "Error al registrar usuario";
      }
      }
      include_once "app/Views/Profesor/form_insertProfesor.php";
    }

}