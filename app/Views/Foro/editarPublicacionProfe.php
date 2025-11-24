<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Publicación - Profesor</title>
    <link rel="stylesheet" href="public/css/foro/editar_publicacion.css">
</head>
<body>

<div class="edit-container">
    <h2 class="edit-title">Editar Publicación</h2>
    <form class="edit-form" action="index.php?controller=foro&action=guardarEdicionProfe" method="POST">
        <input type="hidden" name="publicacion_id" value="<?php echo $publicacion['id']; ?>">

        <div class="form-group">
            <label for="contenido" class="edit-label">Contenido</label>
            <textarea id="contenido" name="contenido" class="edit-textarea" required><?php echo htmlspecialchars($publicacion['contenido']); ?></textarea>
        </div>

        <div class="buttons">
            <button type="submit" class="btn-save">Guardar cambios</button>

            <button type="button" class="btn-cancel"
                onclick="window.location.href='index.php?controller=foro&action=verForoProfe'">
                Regresar
            </button>
        </div>
    </form>
</div>
</body>
</html>

