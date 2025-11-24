<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Responder Encuesta</h1>

<link rel="stylesheet" href="public/CSS/encuestas/responder_encuestas.css">

<a href="index.php?controller=alumno&action=verEncuestas" class="btn-regresar">← Regresar</a>

<form action="index.php?controller=alumno&action=guardarRespuestas" method="POST">
    <input type="hidden" name="id_encuesta" value="<?= $_GET['id_encuesta'] ?>">

    <?php if($preguntas && $preguntas->num_rows > 0): ?>
        <?php while($p = $preguntas->fetch_assoc()): ?>

            <div class="campo">
                <label><?= htmlspecialchars($p['texto']) ?></label>

                <div class="opciones">
                    <label>
                        <input type="radio" name="respuestas[<?= $p['id'] ?>]" value="sí" required>
                        Sí
                    </label>

                    <label>
                        <input type="radio" name="respuestas[<?= $p['id'] ?>]" value="no" required>
                        No
                    </label>
                </div>
            </div>

        <?php endwhile; ?>

        <button type="submit">Enviar Respuestas</button>

    <?php else: ?>
        <p>No hay preguntas para esta encuesta.</p>
    <?php endif; ?>
</form>

</body>
</html>