<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Actividad</title>
    <link rel="stylesheet" href="public/css/actividades/editar_actividad.css">
</head>
<body>
    <div class="editar-container">
        <h2>Editar Actividad</h2>

        <form method="POST" action="index.php?controller=actividad&action=actualizar" class="form-editar">
            <input type="hidden" name="id" value="<?= $actividad['id'] ?>">

            <div class="form-group">
                <label for="titulo">Título</label>
                <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($actividad['titulo']) ?>" required>
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="5" required><?= htmlspecialchars($actividad['descripcion']) ?></textarea>
            </div>

            <div class="boton-group">
                <button type="submit" class="boton-actualizar">Actualizar</button>
                <a href="index.php?controller=actividad&action=consultar" class="boton-cancelar">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
