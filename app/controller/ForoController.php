<?php  

include_once "app/models/Publicacion.php";  
include_once "app/models/Comentario.php";  
include_once "config/db_connection.php";  

class ForoController {  

    private $publicacion;  
    private $comentario;  

    public function __construct($connection){  
        $this->publicacion = new PublicacionModel($connection);  
        $this->comentario = new ComentarioModel($connection);  
    }  

    /* ============================  
       FORO GENERAL - ALUMNO  
    ============================ */  
    public function verForoAlumno(){  
        if(!isset($_SESSION['alumno_id'])){  
            echo "Debes iniciar sesión como alumno";  
            return;  
        }  

        $foro_id = 1; // Foro general  
        $foro = [  
            'id' => $foro_id,  
            'titulo' => 'Foro General',  
            'descripcion' => 'Este es el foro general donde todos pueden publicar'  
        ];  

        $publicaciones = $this->publicacion->obtenerPublicacionesPorForo($foro_id);  

        $comentarios = [];  
        foreach($publicaciones as $p){  
            $comentarios[$p['id']] = $this->comentario->obtenerPorPublicacion($p['id']);  
        }  

        include "app/views/foro/alumnoForos.php";  
    }  

    /* ============================  
       FORO GENERAL - PROFESOR  
    ============================ */  
    public function verForoProfe(){  
        if(!isset($_SESSION['profesor_id'])){  
            echo "Debes iniciar sesión como profesor";  
            return;  
        }  

        $foro_id = 1; // Foro general  
        $foro = [  
            'id' => $foro_id,  
            'titulo' => 'Foro General',  
            'descripcion' => 'Este es el foro general donde todos pueden publicar'  
        ];  

        $publicaciones = $this->publicacion->obtenerPublicacionesPorForo($foro_id);  

        $comentarios = [];  
        foreach($publicaciones as $p){  
            $comentarios[$p['id']] = $this->comentario->obtenerPorPublicacion($p['id']);  
        }  

        include "app/views/foro/profeForos.php";  
    }  

    /* ============================  
       CREAR PUBLICACIÓN  
    ============================ */  
// Crear publicación como alumno
public function crearPublicacionAlumno() {
    if(!isset($_SESSION['alumno_id'])){
        echo "Debes iniciar sesión como alumno";
        return;
    }

    $foro_id = 1;
    $contenido = $_POST['contenido'] ?? '';
    if(!$contenido){
        echo "El contenido no puede estar vacío";
        return;
    }

    $usuario_id = $_SESSION['alumno_id'];
    $tipo_usuario = 'alumno';

    if($this->publicacion->crear($foro_id, $usuario_id, $tipo_usuario, $contenido)){
        header("Location: index.php?controller=foro&action=verForoAlumno");
        exit;
    }
}

// Crear publicación como profesor
public function crearPublicacionProfe() {
    if(!isset($_SESSION['profesor_id'])){
        echo "Debes iniciar sesión como profesor";
        return;
    }

    $foro_id = 1;
    $contenido = $_POST['contenido'] ?? '';
    if(!$contenido){
        echo "El contenido no puede estar vacío";
        return;
    }

    $usuario_id = $_SESSION['profesor_id'];
    $tipo_usuario = 'profesor';

    if($this->publicacion->crear($foro_id, $usuario_id, $tipo_usuario, $contenido)){
        header("Location: index.php?controller=foro&action=verForoProfe");
        exit;
    }
}


    /* ============================  
       COMENTAR PUBLICACIÓN  
    ============================ */  
// Comentar como alumno
public function comentarAlumno(){
    if(!isset($_SESSION['alumno_id'])){
        echo "Debes iniciar sesión como alumno.";
        return;
    }

    $publicacion_id = $_POST['publicacion_id'] ?? null;
    $mensaje = $_POST['mensaje'] ?? '';

    if(!$publicacion_id || !$mensaje){
        echo "Faltan datos para comentar";
        return;
    }

    $usuario_id = $_SESSION['alumno_id'];
    $tipo_usuario = 'alumno';

    $this->comentario->agregar($publicacion_id, $usuario_id, $tipo_usuario, $mensaje);

    header("Location: index.php?controller=foro&action=verForoAlumno");
    exit;
}

// Comentar como profesor
public function comentarProfe(){
    if(!isset($_SESSION['profesor_id'])){
        echo "Debes iniciar sesión como profesor.";
        return;
    }

    $publicacion_id = $_POST['publicacion_id'] ?? null;
    $mensaje = $_POST['mensaje'] ?? '';

    if(!$publicacion_id || !$mensaje){
        echo "Faltan datos para comentar";
        return;
    }

    $usuario_id = $_SESSION['profesor_id'];
    $tipo_usuario = 'profesor';

    $this->comentario->agregar($publicacion_id, $usuario_id, $tipo_usuario, $mensaje);

    header("Location: index.php?controller=foro&action=verForoProfe");
    exit;
}

/* ============================
   EDITAR PUBLICACIÓN
============================ */
public function editarPublicacionAlumno($id = null){
    if(!isset($_SESSION['alumno_id'])){
        echo "Debes iniciar sesión como alumno";
        return;
    }

    if(!$id){
        $id = $_GET['id'] ?? null;
    }

    if(!$id){
        echo "ID de publicación faltante";
        return;
    }

    $publicacion = $this->publicacion->obtenerPorId($id);

    if(!$publicacion){
        echo "Publicación no encontrada";
        return;
    }

    include "app/views/foro/editarPublicacionAlumno.php";
}




public function editarPublicacionProfe($id = null){
    if(!isset($_SESSION['profesor_id'])){
        echo "Debes iniciar sesión como profesor";
        return;
    }
    // Si no se pasó por parámetro, intentar obtenerlo de $_GET
    if(!$id){
        $id = $_GET['id'] ?? null;
    }
    if(!$id){
        echo "ID de publicación faltante";
        return;
    }
    $publicacion = $this->publicacion->obtenerPorId($id);
    if(!$publicacion){
        echo "Publicación no encontrada";
        return;
    }

    include "app/views/foro/editarPublicacionProfe.php";
}



/* ============================
   ELIMINAR PUBLICACIÓN
============================ */
public function eliminarPublicacionAlumno(){
    if(!isset($_SESSION['alumno_id'])){
        echo "Debes iniciar sesión como alumno";
        return;
    }

    // Recoger el id desde POST
    $publicacion_id = $_POST['publicacion_id'] ?? null;

    if(!$publicacion_id){
        echo "Falta el ID de la publicación";
        return;
    }

    $usuario_id = $_SESSION['alumno_id'];
    $tipo_usuario = 'alumno';

    if($this->publicacion->eliminar($publicacion_id, $usuario_id, $tipo_usuario)){
        header("Location: index.php?controller=foro&action=verForoAlumno");
        exit;
    } else {
        echo "No se pudo eliminar la publicación.";
    }
}

public function eliminarPublicacionProfe(){
    if(!isset($_SESSION['profesor_id'])){
        echo "Debes iniciar sesión como profesor";
        return;
    }

    // Recoger el id desde POST
    $publicacion_id = $_POST['publicacion_id'] ?? null;

    if(!$publicacion_id){
        echo "Falta el ID de la publicación";
        return;
    }

    $usuario_id = $_SESSION['profesor_id'];
    $tipo_usuario = 'profesor';

    if($this->publicacion->eliminar($publicacion_id, $usuario_id, $tipo_usuario)){
        header("Location: index.php?controller=foro&action=verForoProfe");
        exit;
    } else {
        echo "No se pudo eliminar la publicación.";
    }
}

/* ============================  
       Edición de Publicación 
    ============================ */

    /* ============================
   EDITAR PUBLICACIÓN PROFESOR
============================ */


/* ============================
   GUARDAR EDICIÓN PROFESOR
============================ */
public function guardarEdicionProfe(){
    $id = $_POST['publicacion_id'] ?? null;
    $contenido = $_POST['contenido'] ?? '';

    if(!$id || !$contenido){
        echo "Faltan datos para editar";
        return;
    }

   $usuario_id = $_SESSION['profesor_id'];
$tipo_usuario = 'profesor';

if($this->publicacion->editar($id, $usuario_id, $tipo_usuario, $contenido)){
    header("Location: index.php?controller=foro&action=verForoProfe");
    exit;
} else {
    echo "No puedes editar esta publicación.";
}

}






/* ============================
   ELIMINAR COMENTARIOS
============================ */

/* 
   ALUMNO — solo puede borrar sus propios comentarios
*/
public function eliminarComentarioAlumno(){
    if(!isset($_SESSION['alumno_id'])){
        echo "Debes iniciar sesión como alumno";
        return;
    }

    $comentario_id = $_POST['comentario_id'] ?? null;
    if(!$comentario_id){
        echo "Falta el ID del comentario";
        return;
    }

    $usuario_id = $_SESSION['alumno_id'];

    // Obtener el comentario
    $comentario = $this->comentario->obtenerPorId($comentario_id);
    if(!$comentario){
        echo "Comentario no encontrado";
        return;
    }

    // Obtener la publicación a la que pertenece
    $publicacion = $this->publicacion->obtenerPorId($comentario['publicacion_id']);
    if(!$publicacion){
        echo "Publicación no encontrada";
        return;
    }

    // Solo permite borrar comentarios que estén en publicaciones del alumno
    if($publicacion['usuario_id'] == $usuario_id && $publicacion['tipo_usuario'] == 'alumno'){
        if($this->comentario->eliminar($comentario_id, $usuario_id, 'alumno')){
            header("Location: index.php?controller=foro&action=verForoAlumno");
            exit;
        } else {
            echo "No se pudo eliminar el comentario.";
        }
    } else {
        echo "No puedes eliminar este comentario.";
    }
}




/* 
   PROFESOR — puede borrar cualquier comentario
*/
public function eliminarComentarioProfe(){
    if(!isset($_SESSION['profesor_id'])){
        echo "Debes iniciar sesión como profesor";
        return;
    }

    $comentario_id = $_POST['comentario_id'] ?? null;

    if(!$comentario_id){
        echo "Falta el ID del comentario";
        return;
    }

    // El profesor borra sin validación de dueño
    if($this->comentario->eliminarForce($comentario_id)){
        header("Location: index.php?controller=foro&action=verForoProfe");
        exit;
    } else {
        echo "No se pudo eliminar el comentario.";
    }
}


public function guardarEdicionAlumno(){
    if(!isset($_SESSION['alumno_id'])){
        echo "Debes iniciar sesión como alumno";
        return;
    }

    $id = $_POST['publicacion_id'] ?? null;
    $contenido = $_POST['contenido'] ?? '';

    if(!$id || !$contenido){
        echo "Faltan datos para editar";
        return;
    }

    $usuario_id = $_SESSION['alumno_id'];
    $tipo_usuario = 'alumno';

    // Llamamos a editar y NO hacemos echo del resultado
    $this->publicacion->editar($id, $usuario_id, $tipo_usuario, $contenido);

    // Redirigimos sin mostrar el resultado de la función
    header("Location: index.php?controller=foro&action=verForoAlumno");
    exit;
}




 
} 


?>  
