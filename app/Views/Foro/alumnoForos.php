<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Foro General - Alumno</title>
    <link rel="stylesheet" href="public/css/foro/foro.css">
</head>
<body>

<h2><?= htmlspecialchars($foro['titulo']) ?></h2>
<p><?= htmlspecialchars($foro['descripcion']) ?></p>
<hr>

<!-- FORMULARIO PARA CREAR UNA NUEVA PUBLICACIÓN -->
<?php if(isset($_SESSION['alumno_id'])): ?>
<form action="index.php?controller=foro&action=crearPublicacionAlumno" method="POST">
    <textarea name="contenido" placeholder="Escribe tu publicación..." required></textarea>
    <button type="submit">Publicar</button>
</form>
<hr>
<?php endif; ?>

<h3>Publicaciones</h3>

<?php if(!empty($publicaciones)): ?>
    <?php foreach($publicaciones as $p): ?>
        <div class="publicacion">
            <strong><?= htmlspecialchars($p['nombre'] . " (" . $p['tipo_usuario'] . ")") ?></strong>
            <span><?= $p['fecha'] ?></span>
            <p><?= htmlspecialchars($p['contenido']) ?></p>

            <!-- Botones de editar/eliminar para la propia publicación -->
            <?php if(isset($_SESSION['alumno_id']) && $p['usuario_id'] == $_SESSION['alumno_id'] && $p['tipo_usuario'] == 'alumno'): ?>
                <a href="index.php?controller=foro&action=editarPublicacionAlumno&id=<?= $p['id'] ?>">Editar</a> |
                <form action="index.php?controller=foro&action=eliminarPublicacionAlumno" method="POST" style="display:inline;">
                    <input type="hidden" name="publicacion_id" value="<?= $p['id'] ?>">
                    <button type="submit">Eliminar</button>
                </form>
            <?php endif; ?>

            <h4>Comentarios</h4>

            <?php if(!empty($comentarios[$p['id']])): ?>
                <?php foreach($comentarios[$p['id']] as $c): ?>
                    <div class="comentario">
                        <strong><?= htmlspecialchars($c['nombre'] . " (" . $c['tipo_usuario'] . ")") ?></strong>:
                        <?= htmlspecialchars($c['comentario']) ?>

                        <!-- Mostrar botón de eliminar solo si es comentario en la propia publicación -->
                        <?php if(isset($_SESSION['alumno_id']) && $p['usuario_id'] == $_SESSION['alumno_id']): ?>
                            <form action="index.php?controller=foro&action=eliminarComentarioAlumno" method="POST" style="display:inline;">
                                <input type="hidden" name="comentario_id" value="<?= $c['id'] ?>">
                                <button type="submit">Eliminar</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <!-- Formulario para comentar -->
            <form action="index.php?controller=foro&action=comentarAlumno" method="POST">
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
