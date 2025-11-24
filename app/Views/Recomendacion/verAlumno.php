<!DOCTYPE html> 
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Recomendaciones</title>
   <link rel="stylesheet" href="public/css/recomendaciones/alumno.css">

</head>
<body class="p-4 bg-light">
    <div class="container">
        <h2 class="mb-4 text-primary">Recomendaciones para ti</h2>

        <?php if ($recomendaciones && $recomendaciones->num_rows > 0): ?>
    <div class="list-group">

        <?php while ($r = $recomendaciones->fetch_assoc()): ?>
            <div class="list-group-item mb-2 shadow-sm">
                
                <p class="mb-1">
                    <?= htmlspecialchars($r['recomendacion']) ?>
                </p>

                <?php if (!empty($r['fecha'])): ?>
                    <small class="d-block text-muted">
                        Fecha: <?= htmlspecialchars($r['fecha']) ?>
                    </small>
                <?php endif; ?>

                <?php if (!empty($r['profesor_nombre'])): ?>
                    <small class="text-muted">
                        Profesor: <?= htmlspecialchars($r['profesor_nombre']) ?>
                    </small>
                <?php endif; ?>

            </div>
        <?php endwhile; ?>

    </div>
<?php else: ?>
    <div class="alert alert-info">
        No tienes recomendaciones publicadas por tus profesores.
    </div>
<?php endif; ?>


        <a href="index.php?controller=alumno&action=index" class="btn-dashboard">
            ⬅ Volver al Dashboard
        </a>
    </div>
</body>
</html>
