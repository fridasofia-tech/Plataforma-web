<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'alumno') {
    header('Location: index.php?controller=login&action=mostrarLogin');
    exit();
}

$nombre_usuario = $_SESSION['username'] ?? 'Alumno';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Alumno</title>
    <link rel="stylesheet" href="public/css/dashboard_alumno.css"> 
</head>
<body>
    <aside class="sidebar">
        <h2>Alumno</h2>
        <ul>
            <li><a href="index.php?controller=alumno&action=consultarMiUsuario">Mi Información</a></li>
            <li><a href="index.php?controller=aviso&action=VerAlumnos">Avisos</a></li>
            <li><a href="#" class="active">Dashboard</a></li>
            <li><a href="index.php?controller=login&action=logout" class="cerrar">Cerrar sesión</a></li>
        </ul>
    </aside>

    <div class="content">
        <header>
            <h1>Bienvenido, <?= htmlspecialchars($nombre_usuario) ?>!</h1>
            <span class="usuario">Alumno</span>
        </header>

        <h2>Panel principal</h2>
        <p>Selecciona una opción para continuar:</p>

    <div class="grid">
        <div class="card">
            <h3>Mis Actividades</h3>
            <p>Accede a tus Actividades.</p>
            <a href="index.php?controller=actividad&action=verMisActividades" class="boton">Entrar</a>
        </div>
        
        <div class="card">
            <h3>Encuestas</h3>
            <p>Responde las encuestas de tus actividades realizadas.</p>
            <a href="index.php?controller=alumno&action=verEncuestas" class="boton">Entrar</a>
        </div>

        <div class="card">
            <h3>Recomendaciones</h3>
            <p>Consulta las recomendaciones personalizadas de tus profesores.</p>
            <a href="index.php?controller=recomendacion&action=verRecomendacionesAlumno" class="boton">Ver</a>
        </div>

        <div class="card">
            <h3>Foro</h3>
            <p>Participa en los foros de tus actividades.</p>
            <a href="index.php?controller=foro&action=verForoAlumno" class="boton">Ver</a>
        </div>

    </div>
</body>
</html>
