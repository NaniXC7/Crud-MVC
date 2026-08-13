<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de usuarios</title>
</head>
<body>

    <p>
        Bienvenido, <?php echo $_SESSION["usuario_nombre"]; ?>
    </p>

    <a href="index.php?accion=logout">
        Cerrar sesión
    </a>

    <h1>Usuarios registrados</h1>

    <a href="index.php?accion=crear">Crear nuevo usuario</a>
    
    <br>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            <?php if (isset($usuarios) && !empty($usuarios)): ?>
                <?php foreach ($usuarios as $usuario): ?>

                    <tr>
                        <td><?php echo $usuario["idusuarios"]; ?></td>
                        <td><?php echo $usuario["nombre"]; ?></td>
                        <td><?php echo $usuario["correo"]; ?></td>
                        <td>
                            <a href="index.php?accion=editar&id=<?php echo $usuario["idusuarios"]; ?>">
                                Editar
                            </a>

                            <a href="index.php?accion=eliminar&id=<?php echo $usuario["idusuarios"]; ?>"
                            onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">
                                Eliminar
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3">No hay usuarios registrados</td>
                </tr>
            <?php endif; ?>

        </tbody>
    </table>

</body>
</html>