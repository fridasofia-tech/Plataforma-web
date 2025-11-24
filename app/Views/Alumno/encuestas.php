<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Mis Encuestas</h1>
<link rel="stylesheet" href="public/CSS/encuestas/mis_encuestas.css">
<a href="index.php?controller=alumno&action=index" class="btn-regresar"> ← Regresar </a>

<?php if($encuestas && $encuestas->num_rows > 0): ?>
    <ul>
        <?php while($e = $encuestas->fetch_assoc()): ?>
            <li>
                <span><?= htmlspecialchars($e['encuesta']) ?></span>
                <small>Asignada: <?= $e['fecha_asignacion'] ?></small>
                <a href="index.php?controller=alumno&action=responderEncuesta&id_encuesta=<?= $e['id_encuesta'] ?>">Responder</a>
            </li>
        <?php endwhile; ?>
    </ul>
<?php else: ?>
    <p>No tienes encuestas asignadas.</p>
<?php endif; ?>

    
</body>
</html>

