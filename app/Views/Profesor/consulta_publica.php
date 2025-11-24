<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/CSS/consulta_publica.css">
    <title>Tu Registro</title>
</head>

<body>

<div class="contenedor-form">
    <h2 class="text-center mb-4">Tu Registro</h2>

    <?php if (isset($error)): ?>
        <p class="alert alert-danger"><?= htmlspecialchars($error) ?></p>

    <?php elseif (!empty($usuario)): ?>

        <table class="tabla-usuario">
            <tr>
                <th>Clave</th>
                <td><?= htmlspecialchars($usuario['clave']) ?></td>
            </tr>

            <tr>
                <th>Nombre</th>
                <td><?= htmlspecialchars($usuario['nombre']) ?></td>
            </tr>

            <tr>
                <th>Apellido Paterno</th>
                <td><?= htmlspecialchars($usuario['apellidop']) ?></td>
            </tr>

            <tr>
                <th>Apellido Materno</th>
                <td><?= htmlspecialchars($usuario['apellidom']) ?></td>
            </tr>
              <tr>
                <th>Especialidad</th>
                <td><?= htmlspecialchars($usuario['especialidad']) ?></td>
            </tr>

            <tr>
                <th>Correo</th>
                <td><?= htmlspecialchars($usuario['correo']) ?></td>
            </tr>
        </table>

        <div class="btn-centro">
            <a class="btn btn-secondary" href="index.php?controller=login&action=mostrarLogin">
                Iniciar Sesión
            </a>
        </div>

    <?php else: ?>

        <p class="alert alert-danger">No se encontró información del usuario.</p>

    <?php endif; ?>

</div>

</body>
</html>
