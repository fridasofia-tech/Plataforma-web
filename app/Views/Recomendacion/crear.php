<?php if(session_status() === PHP_SESSION_NONE) session_start(); 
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
<h2>Crear Recomendación</h2>

<form action="index.php?controller=recomendacion&action=guardar" method="POST">

    <label>Alumno</label>
    <select name="id_alumno" required>
        <option value="">Seleccione un alumno</option>
        <?php foreach ($alumnos as $a): ?>
            <option value="<?= $a['id'] ?>"><?= $a['nombre'] ?></option>
        <?php endforeach; ?>
    </select>

    <label>Actividad</label>
    <select name="id_actividad" required>
        <option value="">Seleccione una actividad</option>
        <?php foreach ($actividades as $actividad): ?>
            <option value="<?= $actividad['id'] ?>">
                <?= $actividad['titulo'] ?>
            </option>
        <?php endforeach; ?>
    </select>


    <label>Título</label>
    <input type="text" name="titulo" required>

    <label>Descripción</label>
    <textarea name="descripcion" required></textarea>

    <label>Fecha de publicación</label>
    <input type="date" name="fecha_publicacion" min="<?= date('Y-m-d') ?>" required>

    <button type="submit">Guardar</button>
    <a href="index.php?controller=recomendacion&action=listar" class="btn-cancelar">Cancelar</a>


</form>
</body>
</html>




