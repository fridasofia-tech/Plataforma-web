<!DOCTYPE html> 
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Registros</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="public/CSS/Administrador/gestionar_registros.css">
</head>
<body>

<div class="container">
    <div class="header-card">
        <h1>Gestión de Registros</h1>
        <p>Selecciona qué tipo de usuario deseas registrar:</p>
    </div>

    <div class="grid">
        <div class="card">
            <h3>Registrar Alumno</h3>
            <p>Da de alta nuevos alumnos en el sistema.</p>
            <a href="index.php?controller=administrador&action=registrarAlumno" class="boton">Registrar Alumno</a>
        </div>

        <div class="card">
            <h3>Registrar Profesor</h3>
            <p>Da de alta nuevos profesores en el sistema.</p>
            <a href="index.php?controller=administrador&action=registrarProfesor" class="boton">Registrar Profesor</a>
        </div>
    </div>

    <div class="volver">
        <a href="index.php?controller=administrador&action=index">
            <button class="btn-volver">⬅ Volver al Dashboard</button>
        </a>
    </div>
</div>

</body>
</html>
