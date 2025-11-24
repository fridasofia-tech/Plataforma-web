<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Actividad</title>
    <link rel="stylesheet" href="public/css/actividades/crear_actividad.css">
</head>
<body>
    <div class="container"> 
        <div class="header-form">
            <h2>Nueva Actividad</h2>
        </div>
        <form method="POST" action="index.php?controller=actividad&action=insertar" class="formulario">
            <label for="titulo">Título:</label>
            <input type="text" id="titulo" name="titulo" required>

            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion" rows="4" required></textarea>

            <div class="botones">
                <button type="submit" class="btn-guardar">Guardar</button>
                <a href="index.php?controller=actividad&action=consultar" class="btn-cancelar">Cancelar</a>
            </div>   
        </form>
    </div>
</body>
</html>

