<?php 
if(session_status() === PHP_SESSION_NONE) session_start(); 
$hoy = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Recomendación</title>
<link rel="stylesheet" href="public/CSS/recomendaciones/editar.css">
</head>
<body>

<h2>Editar Recomendación</h2>

<form action="index.php?controller=recomendacion&action=actualizar" method="POST">

    <input type="hidden" name="id" value="<?= $recomendacion['id'] ?>">

    <label>Alumno:</label>
    <input type="text" 
           value="<?php 
                while($a = $alumnos->fetch_assoc()){ 
                    if($a['id'] == $recomendacion['id_alumno']) {
                        echo htmlspecialchars($a['nombre'].' '.$a['apellidop']);
                        break;
                    }
                } 
            ?>" 
           disabled>

    <input type="hidden" name="id_alumno" value="<?= $recomendacion['id_alumno'] ?>">

    <label>Actividad:</label>
    <input type="text" 
           value="<?php 
                while($ac = $actividades->fetch_assoc()){ 
                    if($ac['id'] == $recomendacion['id_actividad']) {
                        echo htmlspecialchars($ac['titulo']);
                        break;
                    }
                } 
            ?>" 
           disabled>

    <input type="hidden" name="id_actividad" value="<?= $recomendacion['id_actividad'] ?>">

    <label>Título:</label>
    <input type="text" value="<?= htmlspecialchars($recomendacion['titulo']) ?>" disabled>

    <input type="hidden" name="titulo" value="<?= htmlspecialchars($recomendacion['titulo']) ?>">

    <label>Fecha publicación:</label>
    <input type="date" name="fecha_publicacion" 
           value="<?= $recomendacion['fecha_publicacion'] ?>" 
           min="<?= $hoy ?>">

    <label>Descripción:</label>
    <textarea name="descripcion" required><?= 
        htmlspecialchars($recomendacion['descripcion']) 
    ?></textarea>

    <button type="submit">Actualizar</button>
    <a href="index.php?controller=recomendacion&action=listar" class="btn-cancelar">Cancelar</a>

</form>

</body>
</html>
