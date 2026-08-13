<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear usuario</title>
</head>
<body>

    <h1>Crear usuario</h1>

    <?php if (isset($_SESSION["error"])): ?>

        <p>
            <?php echo $_SESSION["error"]; ?>
        </p>

        <?php unset($_SESSION["error"]); ?>

    <?php endif; ?>

    <a href="index.php">Volver a la lista de usuarios</a>
    <br>

    <form method="POST" action="index.php?accion=guardar">

        <div>
            <label>Nombre:</label>
            <input type="text" name="nombre" required>
        </div>

        <br>

        <div>
            <label>Correo:</label>
            <input type="email" name="correo" required>
        </div>

        <br>

        <div>
            <label>Departamento:</label>

            <select name="id_departamento" id="departamento" required>

            <option value="">Seleccione un departamento</option>

                <?php if (isset($departamentos) && is_array($departamentos)): ?>
                    <?php foreach ($departamentos as $departamento): ?>

                        <option value="<?php echo $departamento["id_departamentos"]; ?>">
                            <?php echo $departamento["departamento"]; ?>
                        </option>

                    <?php endforeach; ?>
                <?php else: ?>
                    <option value="">No hay departamentos disponibles</option>
                <?php endif; ?>

            </select>
        </div>

    <br>

        <div>
            <label>Contraseña:</label>
            <input type="password" name="password" required>
        </div>

        <br>

        <div>
            <label>Municipio:</label>

            <select name="id_municipio" id="municipio" required>
                <option value="">Seleccione un municipio</option>
            </select>
        </div>

        <br>

        <button type="submit">Guardar usuario</button>

    </form>

    <script>
        const departamento = document.getElementById("departamento");
        const municipio = document.getElementById("municipio");

        departamento.addEventListener("change", function () {

            const idDepartamento = this.value;

            municipio.innerHTML = '<option value="">Cargando municipios...</option>';

            fetch("index.php?accion=municipios&id_departamento=" + idDepartamento)
                .then(respuesta => respuesta.json())
                .then(datos => {

                    municipio.innerHTML = '<option value="">Seleccione un municipio</option>';

                    datos.forEach(function (muni) {
                         
                        municipio.innerHTML += `
                            <option value="${muni.id_municipios}">
                                ${muni.municipio}
                            </option>
                        `;

                    });

                });
        });
    </script>

</body>
</html>