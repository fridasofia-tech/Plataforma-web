<?php
$id_actividad = $_GET['id'] ?? null;
$actividad = $this->model->consultarPorID($id_actividad); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calificar Actividad</title>
    <link rel="stylesheet" href="public/css/actividades/calificar_actividad.css">
</head>
<body>

<div class="container-calificacion">
    <h2 class="titulo">Calificar Actividad</h2>

    <p class="nombre-actividad"><strong>Actividad:</strong> <?= htmlspecialchars($actividad['titulo']) ?></p>

    <form action="index.php?controller=actividad&action=calificarGuardar" method="POST" class="form-calificacion">
        <input type="hidden" name="id_actividad" value="<?= htmlspecialchars($id_actividad) ?>">

        <div class="form-group">
            <label for="puntuacion">Puntuación (1-5):</label>
            <select name="puntuacion" id="puntuacion" required>
                <option value="">Selecciona</option>
                <option value="1">1 - Muy mala</option>
                <option value="2">2 - Mala</option>
                <option value="3">3 - Regular</option>
                <option value="4">4 - Buena</option>
                <option value="5">5 - Excelente</option>
            </select>
        </div>
        <div class="form-group boton-group">
            <button type="submit" class="boton-enviar">Enviar Calificación</button>
            <a href="index.php?controller=actividad&action=verMisActividades" class="boton-volver">Cancelar / Volver</a>
        </div>
    </form>
</div>

</body>
</html>
