<?php
if (!isset($usuario)) {
    echo "No hay información disponible.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Información - Profesor</title>
    <link rel="stylesheet" href="public/CSS/editar_alumno.css">

<body>

<div class="perfil-container">
    <div class="perfil-header">
       <h2>Editar Alumno</h2>
        <?php if(isset($_GET['msg'])): ?>
            <div class="mensaje-alerta <?= $_GET['msg'] == 'success' ? 'alert-success' : 'alert-error' ?>">
                <?= $_GET['msg'] == 'success' 
                    ? 'Información actualizada correctamente' 
                    : 'Error al actualizar la información' ?>
            </div>
        <?php endif; ?>
    </div>
    <div class="form-box">
    <form method="POST" action="index.php?controller=alumno&action=actualizarMiUsuario">
        <input type="hidden" name="id" value="<?= $usuario['id'] ?>">

        <div class="form-group">
           <label>Matrícula:</label>
           <input type="text" class="form-control" value="<?= htmlspecialchars($usuario['matricula']) ?>" readonly>
        </div>

        <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
        </div>

        <div class="form-group">
            <label>Apellido Paterno:</label>
            <input type="text" name="apellidop" class="form-control" value="<?= htmlspecialchars($usuario['apellidop']) ?>" required>
        </div>

        <div class="form-group">
            <label>Apellido Materno:</label>
            <input type="text" name="apellidom" class="form-control" value="<?= htmlspecialchars($usuario['apellidom']) ?>" required>
        </div>

        <div class="form-group">
            <label>Correo:</label>
            <input type="email" name="correo" class="form-control" value="<?= htmlspecialchars($usuario['correo']) ?>" required>
        </div>

        <div class="form-group">
           <label>Género</label>
           <input type="text" class="form-control" value="<?= htmlspecialchars($usuario['genero']) ?>" readonly>
        </div>

        <div class="form-group">
            <label>Programa Educativo:</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($usuario['programaE']) ?>" readonly>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        </div>

        <div class="form-actions">
           <a href="index.php?controller=alumno&action=index" class="btn btn-secondary btn-back">Volver al Dashboard</a>
        </div>
    </form>
</div>
</div>

</body>
</html>
