<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Avisos</title>
    <link rel="stylesheet" href="public/CSS/avisos/lista.css">
</head>
<body>
    <h2>Mis Avisos</h2>
    <a href="index.php?controller=aviso&action=crear">+ Nuevo Aviso</a>
  
    <table border="1">
        <tr>
            <th>Título</th>
            <th>Descripción</th>
            <th>Fecha Publicación</th>
            <th>Acciones</th>
        </tr>
        <?php while ($a = $avisos->fetch_assoc()): ?>
            <tr>
                <td><?= $a['titulo'] ?></td>
                <td><?= $a['descripcion'] ?></td>
                <td><?= $a['fecha_publicacion'] ?></td>
                <td>
                    <a href="index.php?controller=aviso&action=editar&id=<?= $a['id'] ?>">Editar</a> |
                    <a href="index.php?controller=aviso&action=eliminar&id=<?= $a['id'] ?>">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
    <a href="index.php?controller=profesor&action=index" class="btn-regresar-dashboard">← Regresar al Dashboard</a>


</body>
</html>