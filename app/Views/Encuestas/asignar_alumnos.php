<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="asignacion-wrapper">
    <link rel="stylesheet" href="public/CSS/encuestas/asignar_encuesta.css">
    <h1>Asignar Encuesta a Alumnos</h1>

    <div class="volver">
        <a href="index.php?controller=encuesta&action=index">
            <button class="btn-volver">⬅ Volver a Encuestas</button>
        </a>

    <h2>Alumnos asignados:</h2>
    <?php if ($asignados && $asignados->num_rows > 0): ?>
        <ul>
            <?php while($a = $asignados->fetch_assoc()): ?>
                <li>
                    <?= htmlspecialchars($a['nombre'] . " " . $a['apellidop'] . " " . $a['apellidom']) ?>
                    (<?= $a['fecha_asignacion'] ?>)
                    <a href="index.php?controller=encuesta&action=eliminarAsignacion&id_encuesta=<?= $_GET['id_encuesta'] ?>&id_alumno=<?= $a['id_alumno'] ?>" onclick="return confirm('¿Quitar alumno de la encuesta?')">
                        Quitar
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>No hay alumnos asignados.</p>
    <?php endif; ?>

    <h2>Asignar un alumno:</h2>
    <form action="index.php?controller=encuesta&action=guardarAsignacion" method="POST">
        <input type="hidden" name="id_encuesta" value="<?= $_GET['id_encuesta'] ?>">

        <?php if ($noAsignados && $noAsignados->num_rows > 0): ?>
            <label for="alumno">Selecciona un alumno:</label>
            <select name="alumnos[]" id="alumno" required>
                <option value="">-- Selecciona un alumno --</option>
                <?php while($n = $noAsignados->fetch_assoc()): ?>
                    <option value="<?= $n['id_alumno'] ?>">
                        <?= htmlspecialchars($n['nombre'] . " " . $n['apellidop'] . " " . $n['apellidom']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit">Asignar</button>
        <?php else: ?>
            <p>Todos los alumnos ya tienen esta encuesta.</p>
        <?php endif; ?>
    </form>

</div>

</body>
</html>