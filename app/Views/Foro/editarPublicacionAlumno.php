<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Publicación</title>
    <link rel="stylesheet" href="public/css/foro/editar_publicacion.css">
</head>
<body>

<div class="edit-container">

    <h2 class="edit-title">Editar Publicación</h2>

    <form class="edit-form" action="index.php?controller=foro&action=guardarEdicionAlumno" method="POST">
        <input type="hidden" name="publicacion_id" value="<?= $publicacion['id'] ?>">

        <label for="contenido" class="edit-label">Contenido</label>
        <textarea id="contenido" name="contenido" class="edit-textarea" required><?= htmlspecialchars($publicacion['contenido']) ?></textarea>

        <div class="buttons">
            <button type="submit" class="edit-btn">Guardar</button>

            <button type="submit" formaction="index.php?controller=foro&action=verForoAlumno" class="cancel-btn">Cancelar </button>

        </div>

    </form>

</div>

</body>
</html>
