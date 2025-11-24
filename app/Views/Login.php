<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="public/CSS/login.css">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-box">
            <h3 class="login-title">Iniciar Sesión</h3>

            <form method="POST" action="index.php?controller=login&action=autenticar">
                <div class="input-group">
                    <label>Usuario</label>
                    <input type="text" name="username" placeholder="Ingresa tu usuario" required>
                </div>

                <div class="input-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" placeholder="Ingresa tu contraseña" required>
                </div>

                <button class="btn-login" type="submit">Entrar</button>

                <div class="links">
                    <p>¿Aún no tienes una cuenta?</p>
                    <a href="index.php?controller=alumno&action=insertarUsuario">Registrarme como Alumno</a>
                    <br>
                    <a href="index.php?controller=profesor&action=insertarProfesor">Registrarme como Profesor</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
