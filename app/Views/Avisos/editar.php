<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="public/CSS/Avisos/editar.css">
    <title>Editar Aviso</title>
</head>
<body>
    <h2>Editar Aviso</h2>
    <?php if (!empty($resultado)): ?>
        <div class="alert <?= strpos($resultado, 'exitosa') !== false ? 'alert-success' : 'alert-danger' ?> text-center">
            <?= htmlspecialchars($resultado) ?>
        </div>
    <?php endif; ?>

    <form action="index.php?controller=aviso&action=actualizar" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($aviso['id'] ?? '') ?>">

        <input type="hidden" name="id_profesor" value="<?= htmlspecialchars($aviso['id_profesor'] ?? $_SESSION['user_id'] ?? '') ?>">

        <label for="titulo">Título:</label>
        <input 
            type="text" 
            id="titulo" 
            name="titulo" 
            required 
            value="<?= htmlspecialchars($aviso['titulo'] ?? '') ?>">

        <label for="descripcion">Descripción:</label>
        <textarea id="descripcion" name="descripcion" required><?= htmlspecialchars($aviso['descripcion'] ?? '') ?></textarea>

        <label for="fecha_publicacion">Fecha publicación:</label>
        <input 
            type="date" 
            id="fecha_publicacion" 
            name="fecha_publicacion" 
            value="<?= !empty($aviso['fecha_publicacion']) ? htmlspecialchars($aviso['fecha_publicacion']) : '' ?>"
            min="<?= date('Y-m-d') ?>">
            <br><br>
        <div style="display:flex; gap:10px; align-items:center;">
            <button type="submit" class="btn-accion">Actualizar</button>
            <br>
            <a href="index.php?controller=aviso&action=lista" class="btn-secundario">Regresar a Lista de Avisos</a>
        </div>
    </form>
</body>
</html>