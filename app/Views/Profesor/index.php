<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'profesor') {
    header('Location: index.php?controller=login&action=mostrarLogin');
    exit();
}

$nombre_usuario = $_SESSION['username'] ?? 'Profesor';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Profesor</title>
    <link rel="stylesheet" href="public/css/Profesor/dashboard_profesor.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="sidebar">
        <h2>Mindfulness</h2>
        <ul>
            <li><a href="#" class="active">Profesor</a></li>
            <a href="index.php?controller=profesor&action=consultarMiUsuario">Mi Información</a>
            <li><a href="index.php?controller=login&action=logout" class="cerrar">Cerrar sesión</a></li>
        </ul>
    </div>

    <div class="content">
        <header>
            <h1>Gestión de Profesor</h1>
            <span class="usuario">Bienvenido, <?= htmlspecialchars($nombre_usuario) ?>!</span>
        </header>
        

        <main>
            <section class="acciones">
                <a href="index.php?controller=actividad&action=consultar" class="btn-accion">Gestionar Actividades Mindfulness</a>
                <a href="index.php?controller=recomendacion&action=listar" class="btn-accion">Gestionar Recomendaciones</a>
                <a href="index.php?controller=encuesta&action=index" class="btn-accion">Encuestas</a>
                <a href="index.php?controller=aviso&action=lista" class="btn-accion">Generación de Avisos</a>
                <a href="index.php?controller=foro&action=index.php?controller=foro&action=verForoProfe" class="btn-accion">Foro</a>
                <a href="index.php?controller=report&action=topActividadesPDF" class="btn-accion">Top 3 Actividades</a>
                <a href="index.php?controller=report&action=generoActividadesPDF" class="btn-accion">Gráfico de Género</a>


            </section>
        </main>
    </div>
</body>
</html>
