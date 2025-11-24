<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="public/CSS/estilos_registro.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Profesor</title>
<body>

    <div class="contenedor-form">
        <h2 class="text-center mb-4">Registro de Profesores</h2>

        <?php if (!empty($mensaje)): ?>
            <div class="alert <?= strpos($mensaje, 'exitoso') !== false ? 'alert-success' : 'alert-danger' ?> text-center">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>
        <form method="POST" class="row g-3">

            <div class="col-md-6">
                <label>Clave</label>
                <input type="text" class="form-control" name="clave" required>
            </div>

            <div class="col-md-6">
                <label>Nombre</label>
                <input type="text" class="form-control" name="nombre" required>
            </div>

            <div class="col-md-6">
                <label>Apellido Paterno</label>
                <input type="text" class="form-control" name="apellidop" required>
            </div>

            <div class="col-md-6">
                <label>Apellido Materno</label>
                <input type="text" class="form-control" name="apellidom" required>
            </div>

            <div class="col-md-6">
                <label>Género</label>
                <select class="form-select" name="genero" required>
                    <option value="">-- Selecciona --</option>
                    <option value="Femenino">Femenino</option>
                    <option value="Masculino">Masculino</option>
                </select>
            </div>

            <div class="col-md-6">
                <label>Especialidad</label>
                <input type="text" class="form-control" name="especialidad" required>
            </div>

            <div class="col-md-6">
                <label>Correo</label>
                <input type="email" class="form-control" name="correo" required>
            </div>

            <div class="col-md-6">
                <label>Usuario</label>
                <input type="text" class="form-control" name="username" required>
            </div>

            <div class="col-12">
                <label>Contraseña</label>
                <input type="password" class="form-control" name="password" required>
            </div>
            <br>

            <div class="col-12">
                <button type="submit" name="enviar" class="btn-principal">Registrar Profesor</button>
            </div>
            <br><br>

        </form>

        <div class="d-flex justify-content-between mt-4">
            <a href="index.php?controller=profesor&action=consultarRegistroPublico&user=<?= urlencode($_POST['username'] ?? '') ?>" class="btn-sec">Consultar</a>
            <a href="index.php?controller=login&action=mostrarlogin" class="btn-sec">Iniciar Sesión</a>
        </div>
    </div>
</body>
</html>