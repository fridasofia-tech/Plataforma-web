<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avisos</title>
    <link rel="stylesheet" href="public/CSS/Avisos/crear.css">
</head>
<body>
    <h2>Nuevo Aviso</h2>

    <form action="index.php?controller=aviso&action=guardar" method="POST">

      <label>Título:</label>
      <input type="text" name="titulo" required>

      <label>Descripción:</label>
      <textarea name="descripcion" required></textarea>

      <label>Fecha publicación:</label>
      <input type="date" name="fecha_publicacion" min="<?= date('Y-m-d') ?>">

      <label>Asignar a alumno:</label>
      <select name="id_alumno" required>
        <option value="">Selecciona un alumno</option>
        <?php while ($al = $alumnos->fetch_assoc()) { ?>
            <option value="<?= $al['id'] ?>">
                <?= $al['nombre'] . " " . $al['apellidop'] . " " . $al['apellidom'] ?>
            </option>
        <?php } ?>
      </select>

      <button type="submit">Guardar</button>
      <a href="index.php?controller=aviso&action=lista" class="btn-regresar">← Regresar</a>

    </form>

</body>
</html>
