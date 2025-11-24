<?php
$actividad = $this->model->consultarPorID($_GET['id']);
$alumnos = $this->model->obtenerAlumnos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asignar Actividad</title>
    <link rel="stylesheet" href="public/css/actividades/asignar_actividad.css">
</head>
<body>
<div class="container">
     <h2>Asignar Actividad</h2>

    <div class="card">
        <h3 class="actividad-titulo">Actividad: <?= htmlspecialchars($actividad['titulo']) ?></h3>

        <form method="POST" action="index.php?controller=actividad&action=asignarGuardar" class="formulario">

            <input type="hidden" name="id_actividad" value="<?= htmlspecialchars($actividad['id']) ?>">

            <label for="id_alumno">Seleccione un Alumno:</label>
            <select name="id_alumno" id="id_alumno" required>
                <option value="">-- Seleccione --</option>
                <?php while ($al = $alumnos->fetch_assoc()): ?>
                    <option value="<?= $al['id'] ?>">
                    <?= $al['nombre'] . ' ' . $al['apellidop'] ?>
                </option>
                    <?php endwhile; ?>
                </select>

            <p><strong>Profesor asigna:</strong> <?= $_SESSION['username']?></p>
            <input type="hidden" name="id_profesor" value="<?= $_SESSION['profesor_id'] ?>">

            <label for="fecha_limite">Fecha límite para realizar la actividad:</label>
            <input type="date" id="fecha_limite" name="fecha_limite" required  required min="<?= date('Y-m-d') ?>">

            <div class="botones">
               <button type="submit" class="btn-guardar">Asignar</button>
               <a href="index.php?controller=actividad&action=consultar" class="btn-cancelar">Cancelar</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
