<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="preguntas-wrapper">
    <link rel="stylesheet" href="public/CSS/encuestas/preguntas_encuesta.css">

    <h2>Preguntas de la encuesta</h2>

    <div class="volver">
        <a href="index.php?controller=encuesta&action=index">
            <button class="btn-volver">⬅ Volver a Encuestas</button>
        </a>
    <br><br>

    <form action="index.php?controller=encuesta&action=guardarPreguntas" method="POST">
        <input type="hidden" name="id_encuesta" value="<?= $_GET['id_encuesta'] ?>">

        <div id="preguntas-container">
            <input type="text" name="preguntas[]" placeholder="Escribe una pregunta" required>
        </div>

        <button type="button" onclick="agregarPregunta()">+ Agregar otra pregunta</button>
        <button type="submit">Guardar Preguntas</button>
    </form>

    <h3>Preguntas registradas:</h3>
    <ul>
        <?php if($preguntas && $preguntas->num_rows > 0): ?>
            <?php while($p = $preguntas->fetch_assoc()): ?>
                <li>
                    <?= htmlspecialchars($p['texto']) ?> 
                    <a href="index.php?controller=encuesta&action=eliminarPregunta&id=<?= $p['id'] ?>&id_encuesta=<?= $_GET['id_encuesta'] ?>" onclick="return confirm('¿Eliminar pregunta?')">Eliminar</a>
                </li>
            <?php endwhile; ?>
        <?php else: ?>
            <li>No hay preguntas registradas.</li>
        <?php endif; ?>
    </ul>

</div>

<script>
function agregarPregunta(){
    const container = document.getElementById('preguntas-container');
    const input = document.createElement('input');
    input.type = 'text';
    input.name = 'preguntas[]';
    input.placeholder = 'Escribe una pregunta';
    container.appendChild(input);
}
</script>

</body>
</html>