<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
</head>
<body>

    <h1>Iniciar sesión</h1>

    <form method="POST" action="index.php?accion=validarLogin">

        <div>
            <label>Correo:</label>
            <input type="email" name="correo" required>
        </div>

        <br>

        <div>
            <label>Contraseña:</label>
            <input type="password" name="password" required>
        </div>

        <br>

        <button type="submit">
            Iniciar sesión
        </button>

    </form>

</body>
</html>