<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Actividades</title>
    <link rel="stylesheet" href="public/css/actividades/mis_actividades.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Mis Actividades</h1>
        </header>

        <main>
            <?php if($actividades->num_rows > 0): ?>
                <div class="actividades-lista">
                    <?php while($act = $actividades->fetch_assoc()): ?>
                        <div class="actividad-card">
                            <h2><?= htmlspecialchars($act['titulo']) ?></h2>
                            <p><strong>Profesor:</strong> <?= htmlspecialchars($act['profesor_nombre'] . ' ' . $act['profesor_apellidop']) ?></p>
                            <p><strong>Fecha asignación:</strong> <?= htmlspecialchars($act['fecha_asignacion']) ?></p>
                            <p><strong>Fecha límite:</strong> <?= date("d/m/Y", strtotime($act['fecha_limite'])) ?></p>
                                <?php if ($act['vencida'] == 1 && $act['completada'] == 0): ?>
                               <p style="color: red; font-weight: bold;">
                                VENCIDA
                                 </p>
                                        <?php endif; ?>
                            <p><strong>Descripción:</strong> <?= htmlspecialchars($act['descripcion']) ?></p>

                            <?php if(($act['completada'] == 0) && ($act['vencida'] == 0)): ?>
                                <a href="index.php?controller=actividad&action=completarActividad&id=<?= $act['id'] ?>" class="boton-completar">Marcar como completada</a>
                           <?php elseif($act['vencida'] == 1): ?>
                            <p style="color: red;">No puedes entregar esta actividad porque está vencida.</p>
                            <?php else: ?>
                            <a href="index.php?controller=actividad&action=calificar&id=<?= $act['id'] ?>" class="boton-calificar">Calificar</a>
                            <?php endif; ?>

                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p class="sin-actividades">No tienes actividades asignadas.</p>
            <?php endif; ?>
        </main>
        <footer>
            <a href="index.php?controller=alumno&action=index" class="boton-volver">Volver al Dashboard</a>
        </footer>
    </div>
</body>
</html>

