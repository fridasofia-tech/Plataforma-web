  <?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'administrador') {
    header('Location: index.php?controller=login&action=mostrarLogin');
    exit();
}

$nombre_usuario = $_SESSION['username'] ?? 'Administrador';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Administrador</title>
    <link rel="stylesheet" href="public/CSS/administrador/dashboard_administrador.css">
</head>
<body>
    <aside class="sidebar">
        <h2>Administrador</h2>
        <ul>
            <li><a href="index.php?controller=administrador&action=index" class="active">Inicio</a></li>
            <li><a href="index.php?controller=administrador&action=consultarAlumnos">Gestionar Alumnos</a></li>
            <li><a href="index.php?controller=administrador&action=consultarProfesores">Gestionar Profesores</a></li>
            <li><a href="index.php?controller=login&action=logout" class="cerrar">Cerrar sesión</a></li>
        </ul>
    </aside>

    <div class="content">
        <header>
            <h1>Bienvenido, <?= htmlspecialchars($nombre_usuario) ?>!</h1>
            <span class="usuario">Administrador</span>
        </header>

        <h2>Panel principal</h2>
        <p>Selecciona una acción para gestionar el sistema:</p>

        <div class="grid">
            <div class="card">
                <h3>Gestión de Registros</h3>
                <p>Da de alta nuevos alumnos o profesores en el sistema.</p>
                <a href="index.php?controller=administrador&action=registroGeneral" class="boton">Entrar</a>
            </div>

            <div class="card">
                <h3>Realizar Respaldo</h3>
                <p>Realiza un respaldo de la Base de Datos.</p>
                <a href="index.php?controller=Respaldo&action=realizarRespaldoBD" class="boton">Respaldar Ahora</a>
            </div>

            <div class="card">
                <h3>Realizar Restauración</h3>
                <p>Realizar restauración de la Base de Datos.</p>
                <a href="index.php?controller=Respaldo&action=restaurarBD" class="boton">Restaurar Ahora</a>
            </div>
             
            <?php if(isset($restore)){?>
            <br><br>
            <?php echo $restore; ?>
            <script>
              setTimeout(function (){
                window.location.href = "index.php?controller=administrador&action=index";
            }, 3000);
            </script>
            <?php } ?>
        </div>
</body>
</html>
