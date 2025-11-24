<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="encuestas-alumno-wrapper">
    <link rel="stylesheet" href="public/CSS/encuestas/ver_encuestas.css">

    <h2>Encuestas Asignadas</h2>
    <p>Selecciona una encuesta para responderla.</p>

    <?php if (empty($encuestas)): ?>
        <p class="no-encuestas">No tienes encuestas asignadas.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Encuesta</th>
                <th>Pregunta</th>
                <th>Acciones</th>
            </tr>

            <?php foreach ($encuestas as $enc): ?>
                <tr>
                    <td><?= htmlspecialchars($enc['encuesta']); ?></td>
                    <td><?= htmlspecialchars($enc['pregunta']); ?></td>
                    <td>
                        <a href="index.php?controller=alumno&action=responderEncuesta&id=<?= $enc['id_encuesta']; ?>">
                            Responder
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

        </table>
    <?php endif; ?>

</div>

</body>
</html>