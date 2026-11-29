<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="container">
        <form action="process.php" method="post">
            <h2>Registro Usuario</h2>
            <div class="campo">
                <label for="txtNombre">Nombre</label>
                <input type="text" name="txtNombre" id="txtNombre">
            </div>
            <div class="campo">
                <label for="txtTipoEstudio">Tipo de estudio</label>
                <input type="radio" name="txtTipoEstudio" value="Estudios primarios" class="custom-radio">Estudios primarios
                <input type="radio" name="txtTipoEstudio" value="Estudios secundarios"class="custom-radio">Estudios secundarios
                <input type="radio" name="txtTipoEstudio" value="Posgrado" class="custom-radio">Posgrado
                <input type="radio" name="txtTipoEstudio" value="No tinee estudios" class="custom-radio">No tiene estudios

            </div>
            <button type="submit">Enviar</button>
        </form>
    </main>
</body>
</html>
