<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Alumno</title>
    <link rel="stylesheet" href="public/css/administrador/editar_alumno.css">
</head>
<body>
    <div class="container">
        <h2>Editar Alumno</h2>

        <form method="POST" class="formulario">

            <label>Matrícula:</label>
            <input type="text" name="matricula" value="<?= htmlspecialchars($alumno['matricula']) ?>" required>

            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($alumno['nombre']) ?>" required>

            <label>Apellido Paterno:</label>
            <input type="text" name="apellidop" value="<?= htmlspecialchars($alumno['apellidop']) ?>" required>

            <label>Apellido Materno:</label>
            <input type="text" name="apellidom" value="<?= htmlspecialchars($alumno['apellidom']) ?>" required>

            <label>Género:</label>
            <input type="text" name="genero" value="<?= htmlspecialchars($alumno['genero']) ?>" readonly class="readonly">

            <label>Programa Educativo:</label>
            <input type="text" name="programaE" value="<?= htmlspecialchars($alumno['programaE']) ?>" required>

            <label>Correo:</label>
            <input type="email" name="correo" value="<?= htmlspecialchars($alumno['correo']) ?>" required>

            <label>Username:</label>
            <input type="text" name="username" value="<?= htmlspecialchars($alumno['username']) ?>" required>

            <div class="botones">
                <button type="submit" name="editar" class="btn-guardar">Guardar Cambios</button>
                <a href="index.php?controller=administrador&action=consultarAlumnos" class="btn-cancelar">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
