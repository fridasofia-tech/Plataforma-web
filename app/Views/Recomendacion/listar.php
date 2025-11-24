<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/CSS/recomendaciones/lista.css">
    <title>Lista Recomendaciones</title>
</head>
<body>

<h2>Mis recomendaciones</h2>

<a href="index.php?controller=recomendacion&action=crear" class="btn btn-primary">+ Nueva Recomendación</a>

<table border="1">
    <tr>
        <th>Alumno</th>
        <th>Actividad</th>
        <th>Título</th>
        <th>Descripción</th>
        <th>Publicación</th>
        <th>Acciones</th>
    </tr>

    <?php while ($r = $recomendaciones->fetch_assoc()) { ?>
        <tr>
            <td><?= $r["alumno_nombre"] ?></td>
            <td><?= $r["actividad_nombre"] ?></td>
            <td><?= $r["titulo"] ?></td>
            <td><?= $r["descripcion"] ?></td>
            <td><?= $r["fecha_publicacion"] ?: "-" ?></td>

            <td>
                <a href="index.php?controller=recomendacion&action=editar&id=<?= $r['id'] ?>">Editar</a> |
                <a href="index.php?controller=recomendacion&action=eliminar&id=<?= $r['id'] ?>">Eliminar</a>
            </td>
        </tr>
    <?php } ?>
</table>

<a href="index.php?controller=profesor&action=index" class="btn-dashboard">← Dashboard</a>

</body>
</html>
