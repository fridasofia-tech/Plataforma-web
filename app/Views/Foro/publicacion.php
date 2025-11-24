<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Foro General</title>
    <link rel="stylesheet" href="public/css/foros.css">
</head>
<body>

<h2>Foro General</h2>

<!-- FORMULARIO DE PUBLICACIÓN -->
<?php if(isset($_SESSION['profesor_id']) || isset($_SESSION['alumno_id'])): ?>
<form action="index.php?controller=foro&action=crearPublicacion" method="POST">
    <textarea name="contenido" placeholder="Escribe tu publicación..." required></textarea>
    <button type="submit">Publicar</button>
</form>

<?php else: ?>
<p>Debes iniciar sesión para publicar en este foro.</p>
<?php endif; ?>

<hr>

<h3>Publicaciones</h3>

<?php if(!empty($publicaciones)): ?>
    <?php foreach($publicaciones as $p): ?>
        <div class="publicacion">
            <strong><?= htmlspecialchars($p['nombre'] . " " . $p['apellidop'] . " (" . $p['tipo_usuario'] . ")") ?></strong>
            <span><?= $p['fecha'] ?></span>
            <p><?= htmlspecialchars($p['contenido']) ?></p>

            <h4>Comentarios</h4>
            <?php if(!empty($comentarios[$p['id']])): ?>
                <?php foreach($comentarios[$p['id']] as $c): ?>
                    <div class="comentario">
                        <strong><?= htmlspecialchars($c['nombre'] . " " . $c['apellidop'] . " (" . $c['tipo_usuario'] . ")") ?></strong>: 
                        <?= htmlspecialchars($c['comentario']) ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No hay comentarios aún.</p>
            <?php endif; ?>

            <!-- FORMULARIO PARA COMENTAR -->
           <?php if(isset($_SESSION['profesor_id'])): ?>
<form action="index.php?controller=foro&action=comentarProfe" method="POST">
<?php elseif(isset($_SESSION['alumno_id'])): ?>
<form action="index.php?controller=foro&action=comentarAlumno" method="POST">
<?php endif; ?>
    <input type="hidden" name="publicacion_id" value="<?= $p['id'] ?>">
    <textarea name="mensaje" placeholder="Escribe un comentario..." required></textarea>
    <button type="submit">Comentar</button>
</form>


        </div>
        <hr>
    <?php endforeach; ?>
<?php else: ?>
    <p>No hay publicaciones todavía.</p>
<?php endif; ?>

</body>
</html>
