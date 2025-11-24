<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


    <?php
if (isset($_SESSION['redireccion']) && $_SESSION['redireccion'] === true) {
    echo "<div style='color:green; margin:10px 0;'>".$_SESSION['mensaje']."</div>";
    unset($_SESSION['mensaje']);
    unset($_SESSION['redireccion']);
}
?>

    <div class="encuesta-wrapper">
    <link rel="stylesheet" href="public/CSS/encuestas/encuesta.css">



    <h1>Encuestas</h1>
      <!-- BOTÓN REGRESAR -->
     <footer>
    <a href="index.php?controller=profesor&action=index">
        <button style="
            background-color: #23775eff;
            color: #fff;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;">
            Volver al Dashboard
        </button>
    </a>
</footer>

    
    <!-- ==== TABLA DE ENCUESTAS ==== -->
    <div class="tabla-encuestas">
        <table border="1" cellpadding="5">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Encuesta</th>
                    <th>Pregunta</th>
                    <th>Profesor</th>
                    <th>Actividad</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php if($encuestas && $encuestas->num_rows > 0): ?>
                    <?php while($row = $encuestas->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id_encuesta'] ?></td>
                            <td><?= htmlspecialchars($row['encuesta']) ?></td>
                            <td><?= htmlspecialchars($row['pregunta']) ?></td>
                            <td><?= htmlspecialchars($row['profesor']) ?></td>
                            <td><?= htmlspecialchars($row['actividad']) ?></td>
                            <td>
                                <a href="index.php?controller=encuesta&action=verPreguntas&id_encuesta=<?= $row['id_encuesta'] ?>">Preguntas</a> |
                                <a href="index.php?controller=encuesta&action=asignar&id_encuesta=<?= $row['id_encuesta'] ?>&id_actividad=<?= $row['id_actividad'] ?>">Asignar</a> |
                                <a href="index.php?controller=encuesta&action=eliminar&id_encuesta=<?= $row['id_encuesta'] ?>">Eliminar</a>


                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No hay encuestas registradas</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- ==== FORMULARIO ==== -->
    <div class="form-encuestas">
        <form action="index.php?controller=encuesta&action=guardar" method="POST">

            <h2>Agregar nueva encuesta</h2>

            <input type="text" name="encuesta" placeholder="Nombre de la encuesta" required>

            <input type="text" name="pregunta" placeholder="Tema principal o pregunta" required>

            <label for="id_actividad">Actividad:</label>
            <select name="id_actividad" required>
                <option value="">Selecciona una actividad</option>
                <?php
                if($actividades && $actividades->num_rows > 0):
                    while($act = $actividades->fetch_assoc()):
                ?>
                    <option value="<?= $act['id'] ?>"><?= htmlspecialchars($act['titulo']) ?></option>
                <?php
                    endwhile;
                else:
                ?>
                    <option value="">No tienes actividades asignadas</option>
                <?php endif; ?>
            </select>

            <button type="submit">Guardar Encuesta</button>

        </form>
    </div>

</div>

</body>
</html>