<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avisos Alumnos</title>
    <link rel="stylesheet" href="public/CSS/Avisos/avisoalum.css">
</head>

<body>

    <h2>Avisos</h2>

    <?php if ($avisos && $avisos->num_rows > 0): ?>
        <?php while ($a = $avisos->fetch_assoc()): ?>
            <div class="aviso">
                <h4><?= htmlspecialchars($a['titulo']) ?></h4>
                <p><?= htmlspecialchars($a['descripcion']) ?></p>
                <small>
                    Profesor: <?= htmlspecialchars($a['profesor_nombre']) ?>
                    &nbsp; | &nbsp;
                    Fecha: <?= $a['fecha_creacion'] ?>
                </small>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center; color:#555; font-size:18px;">
            No hay avisos disponibles.
        </p>
    <?php endif; ?>

    <a href="index.php?controller=alumno&action=index" class="btn-regresar">← Regresar</a>

</body>
</html>
