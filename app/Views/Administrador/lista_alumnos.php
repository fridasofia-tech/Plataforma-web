<?php if (isset($_GET['msg']) && $_GET['msg'] === 'registrado'): ?>
    <div class="alerta-exito">
        Registro exitoso del alumno.
    </div>
<?php endif; ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Alumnos</title>
    <link rel="stylesheet" href="public/CSS/administrador/lista_alumnos.css">
</head>
<body>
    <h2>Gestión de Alumnos</h2>

      <div class="volver">
        <a href="index.php?controller=administrador&action=index">
            <button class="btn-volver">⬅ Volver al Dashboard</button>
        </a>
    </div> <br> <br>

    <a href="index.php?controller=administrador&action=registrarAlumno" class="btn-registrar">Registrar Alumno</a>


    <table>
        <thead>
            <tr>
                <th>Matrícula</th>
                <th>Nombre</th>
                <th>Apellido Paterno</th>
                <th>Apellido Materno</th>
                <th>Género</th>
                <th>Programa Educativo</th>
                <th>Correo</th>
                <th>Username</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $alumnos->fetch_assoc()) { ?>
                <tr>
                    <td data-label="Matrícula"><?= $row['matricula']; ?></td>
                    <td data-label="Nombre"><?= $row['nombre']; ?></td>
                    <td data-label="Apellido Paterno"><?= $row['apellidop']; ?></td>
                    <td data-label="Apellido Materno"><?= $row['apellidom']; ?></td>
                    <td data-label="Género"><?= $row['genero']; ?></td>
                    <td data-label="Programa Educativo"><?= $row['programaE']; ?></td>
                    <td data-label="Correo"><?= $row['correo']; ?></td>
                    <td data-label="Username"><?= $row['username']; ?></td>
                    <td data-label="Acciones">
                        <a href="index.php?controller=administrador&action=editarAlumno&id=<?= $row['id'] ?>">
                            <button class="btn-editar">Editar</button>
                        </a>
                        <a href="index.php?controller=administrador&action=eliminarAlumno&id=<?= $row['id'] ?>" onclick="return confirm('¿Seguro que deseas eliminar este alumno?')">
                            <button class="btn-eliminar">Eliminar</button>
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    
</body>
</html>

