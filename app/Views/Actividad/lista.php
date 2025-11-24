<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Actividades</title>
    <link rel="stylesheet" href="public/css/actividades/lista_actividades.css">
</head>
<body>
    <div class="container">
        <h2>Mis Actividades</h2>
        <?php if (isset($_GET['msg'])): ?>
    <?php if ($_GET['msg'] === 'ok'): ?>
        <div class="alert alert-success" role="alert">
            Actividad eliminada correctamente.
        </div>
    <?php elseif ($_GET['msg'] === 'error'): ?>
        <div class="alert alert-danger" role="alert">
          No se puede eliminar esta actividad porque ya tiene calificaciones asignadas.
        </div>
    <?php endif; ?>
<?php endif; ?>
        <div class="acciones-superior">
            <a href="index.php?controller=actividad&action=crear" class="btn btn-primary">+ Nueva Actividad</a>
        </div>

         <div class="acciones-superior">
            <a href="index.php?controller=profesor&action=index" class="btn btn-primary">Regresar al dashboard</a>
        </div>

        <table class="tabla">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($a = $actividades->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($a['titulo']) ?></td>
                    <td><?= htmlspecialchars($a['descripcion']) ?></td>
                    <td class="acciones">
                        <a href="index.php?controller=actividad&action=editar&id=<?= $a['id'] ?>" class="btn btn-warning">Editar</a>
                        <a href="index.php?controller=actividad&action=eliminar&id=<?= $a['id'] ?>" class="btn btn-danger" onclick="return confirm('¿Eliminar esta actividad?')">Eliminar</a>
                        <a href="index.php?controller=actividad&action=asignar&id=<?= $a['id'] ?>" class="btn btn-success">Asignar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
