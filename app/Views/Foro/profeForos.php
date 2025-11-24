<!DOCTYPE html>  

<html lang="es">  
<head>  
    <meta charset="UTF-8">  
    <title>Foro General - Profesor</title>  
    <link rel="stylesheet" href="public/CSS/foro/foro.css">  
</head>  
<body>  




<h2><?php echo $foro['titulo']; ?></h2>  
<p><?php echo $foro['descripcion']; ?></p>  
<hr>  

<!-- Formulario para publicar -->  
 
   <div class="acciones-superior">
            <a href="index.php?controller=profesor&action=index" class="btn btn-primary">Regresar al dashboard</a>
        </div>
 <br><br>

<?php if(isset($_SESSION['profesor_id'])): ?>


<form action="index.php?controller=foro&action=crearPublicacionProfe" method="POST">
    <textarea name="contenido" placeholder="Escribe tu publicación..." required></textarea>
    <button type="submit">Publicar</button>
</form>


<?php endif; ?>


<hr>  

<h3>Publicaciones</h3>  
<?php if(!empty($publicaciones)): ?>  
    <?php foreach($publicaciones as $p): ?>  
        <div class="publicacion">  
            <strong><?php echo htmlspecialchars($p['nombre'] . " (" . $p['tipo_usuario'] . ")"); ?></strong>  
            <span><?php echo $p['fecha']; ?></span>  
            <p><?php echo htmlspecialchars($p['contenido']); ?></p>  

        <!-- Editar y eliminar solo si es dueño -->  
        <?php if(isset($_SESSION['profesor_id']) && $p['usuario_id'] == $_SESSION['profesor_id'] && $p['tipo_usuario'] == 'profesor'): ?>  
            <a href="index.php?controller=foro&action=editarPublicacionProfe&id=<?php echo $p['id']; ?>">Editar</a> |  
            <form action="index.php?controller=foro&action=eliminarPublicacionProfe" method="POST" style="display:inline;">  
                <input type="hidden" name="publicacion_id" value="<?php echo $p['id']; ?>">  
                <button type="submit" onclick="return confirm('¿Seguro que quieres eliminar esta publicación?');">Eliminar</button>  
            </form>  
        <?php endif; ?>  

        <h4>Comentarios</h4>
<?php if(!empty($comentarios[$p['id']])): ?>
    <?php foreach($comentarios[$p['id']] as $c): ?>
        <div class="comentario">
            <strong><?php echo htmlspecialchars($c['nombre'] . " (" . $c['tipo_usuario'] . ")"); ?></strong>:
            <?php echo htmlspecialchars($c['comentario']); ?>

            <!-- Editar y eliminar comentario solo si es dueño -->
            <?php
                $esDueño = false;
                if(isset($_SESSION['profesor_id']) && $c['usuario_id'] == $_SESSION['profesor_id'] && $c['tipo_usuario'] == 'profesor'){
                    $esDueño = true;
                } elseif(isset($_SESSION['alumno_id']) && $c['usuario_id'] == $_SESSION['alumno_id'] && $c['tipo_usuario'] == 'alumno'){
                    $esDueño = true;
                }
            ?>
            <?php if($esDueño): ?>
                | <form action="index.php?controller=foro&action=eliminarComentarioProfe" method="POST">
                  <input type="hidden" name="comentario_id" value="<?= $c['id'] ?>">
                  <button type="submit">Eliminar</button>
</form>

            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>


        <!-- Formulario para comentar -->  
        <form action="index.php?controller=foro&action=comentarProfe" method="POST">  
            <input type="hidden" name="publicacion_id" value="<?php echo $p['id']; ?>">  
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
