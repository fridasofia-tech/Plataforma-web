<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Profesor</title>
    <link rel="stylesheet" href="public/css/administrador/editar_profesor.css">
</head>
<body>
    <div class="container">
        <h2>Editar Profesor</h2>

        <form method="POST" class="formulario">

            <label>Clave:</label>
            <input type="text" name="clave" value="<?= htmlspecialchars($profesor['clave']) ?>" required>

            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($profesor['nombre']) ?>" required>

            <label>Apellido Paterno:</label>
            <input type="text" name="apellidop" value="<?= htmlspecialchars($profesor['apellidop']) ?>" required>

            <label>Apellido Materno:</label>
            <input type="text" name="apellidom" value="<?= htmlspecialchars($profesor['apellidom']) ?>" required>

            <label>Género:</label>
            <input type="text" name="genero" value="<?= htmlspecialchars($profesor['genero']) ?>" readonly class="readonly">

            <label>Especialidad:</label>
            <input type="text" name="especialidad" value="<?= htmlspecialchars($profesor['especialidad']) ?>" required>

            <label>Correo:</label>
            <input type="email" name="correo" value="<?= htmlspecialchars($profesor['correo']) ?>" required>

            <label>Username:</label>
            <input type="text" name="username" value="<?= htmlspecialchars($profesor['username']) ?>" required>

            <div class="botones">
                <button type="submit" name="editar" class="btn-guardar">Guardar Cambios</button>
                <a href="index.php?controller=administrador&action=consultarProfesores" class="btn-cancelar">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
