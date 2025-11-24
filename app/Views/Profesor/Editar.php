<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Profesor</title>
    <link rel="stylesheet" href="../public/css/editar.css">
</head>
<body>
    <div class="container">
        <h1>Editar Profesor: <?php echo $row['nombre']; ?></h1>
        <hr>

        <div class="form-container">
            <form action="" method="POST">
                <div class="form-group">
                    <label for="clave"><b>Clave:</b></label>
                    <input type="text" name="clave" required>
                </div>

                <div class="form-group">
                    <label for="nombre"><b>Nombre:</b></label>
                    <input type="text" name="nombre" required>
                </div>

                <div class="form-group">
                    <label for="apellidop"><b>Apellido Paterno:</b></label>
                    <input type="text" name="apellidop" required>
                </div>

                <div class="form-group">
                    <label for="apellidom"><b>Apellido Materno:</b></label>
                    <input type="text" name="apellidom" required>
                </div>

                <div class="form-group">
                    <label for="genero"><b>Género:</b></label>
                    <select id="genero" name="genero" required>
                        <option value="">-- Selecciona tu género --</option>
                        <option value="Femenino">Femenino</option>
                        <option value="Masculino">Masculino</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="especialidad"><b>Especialidad:</b></label>
                    <input type="text" name="especialidad" required>
                </div>

                <div class="form-group">
                    <label for="correo"><b>Correo:</b></label>
                    <input type="text" name="correo" required>
                </div>

                <div class="form-group">
                    <label for="username"><b>Username:</b></label>
                    <input type="text" name="username" required>
                </div>

                <div class="button-group">
                    <input type="submit" name="editar" value="Actualizar">
                </div>
            </form>
        </div>

        <div class="back-button">
            <a href="index.php?action=consult">
                <button>Ir a las Listas</button>
            </a>
        </div>
    </div>
</body>
</html>
