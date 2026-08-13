<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar usuario</title>
</head>
<body>

    <h1>Editar usuario</h1>

    <a href="index.php">Volver a la lista de usuarios</a>

    <form method="POST" action="index.php?accion=actualizar">

        <input
            type="hidden"
            name="idusuarios"
            value="<?php echo isset($usuario["idusuarios"]) ? $usuario["idusuarios"] : ""; ?>"
        >

        <div>
            <label>Nombre:</label>

            <input
                type="text"
                name="nombre"
                value="<?php echo isset($usuario["nombre"]) ? $usuario["nombre"] : ""; ?>"
                required
            >
        </div>

        <br>

        <div>
            <label>Correo:</label>

            <input
                type="email"
                name="correo"
                value="<?php echo isset($usuario["correo"]) ? $usuario["correo"] : ""; ?>"
                required
            >
        </div>

        <br>

        <button type="submit">
            Guardar cambios
        </button>

    </form>

</body>
</html>