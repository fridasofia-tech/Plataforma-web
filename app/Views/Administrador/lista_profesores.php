<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Profesores</title>
    <link rel="stylesheet" href="public/CSS/administrador/lista_profesores.css">
</head>
<body>
    <h2>Gestión de Profesores</h2>

      <div class="volver">
        <a href="index.php?controller=administrador&action=index">
            <button class="btn-volver">⬅ Volver al Dashboard</button>
        </a>
    </div> <br> <br>
      <div class="registrar">
        <a href="index.php?controller=administrador&action=registrarProfesor">
            <button class="btn-registrar">Registrar Profesor</button>
        </a>
    </div> <br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Clave</th>
                <th>Nombre</th>
                <th>Apellido Paterno</th>
                <th>Apellido Materno</th>
                <th>Género</th>
                <th>Especialidad</th>
                <th>Correo</th>
                <th>Username</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $Profesor->fetch_assoc()) { ?>
                <tr>
                    <td data-label="ID"><?= $row['id']; ?></td>
                    <td data-label="Clave"><?= $row['clave']; ?></td>
                    <td data-label="Nombre"><?= $row['nombre']; ?></td>
                    <td data-label="Apellido Paterno"><?= $row['apellidop']; ?></td>
                    <td data-label="Apellido Materno"><?= $row['apellidom']; ?></td>
                    <td data-label="Género"><?= $row['genero']; ?></td>
                    <td data-label="Especialidad"><?= $row['especialidad']; ?></td>
                    <td data-label="Correo"><?= $row['correo']; ?></td>
                    <td data-label="Username"><?= $row['username']; ?></td>
                    <td data-label="Acciones">
                        <a href="index.php?controller=administrador&action=editarProfesor&id=<?= $row['id'] ?>">
                            <button class="btn-editar">Editar</button>
                        </a>
                        <a href="index.php?controller=administrador&action=eliminarProfesor&id=<?= $row['id'] ?>" onclick="return confirm('¿Seguro que deseas eliminar este profesor?')">
                            <button class="btn-eliminar">Eliminar</button>
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>


</body>
</html>
