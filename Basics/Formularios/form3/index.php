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
                <div class="radio-group">
                    <div class="radio-item">
                        <label for="tipoEstudioPrimarios">Estudios primarios</label>
                        <input type="radio" name="txtTipoEstudio" value="Estudios primarios" id="tipoEstudioPrimarios" class="custom-radio">
                    </div>
                    <div class="radio-item">
                        <label for="tipoEstudioSecundarios">Estudios secundarios</label>
                        <input type="radio" name="txtTipoEstudio" value="Estudios secundarios" id="tipoEstudioSecundarios" class="custom-radio">
                    </div>
                    <div class="radio-item">
                        <label for="tipoEstudioPosgrado">Posgrado</label>
                        <input type="radio" name="txtTipoEstudio" value="Posgrado" id="tipoEstudioPosgrado" class="custom-radio">
                    </div>
                    <div class="radio-item">
                        <label for="tipoEstudioNo">No tiene estudios</label>
                        <input type="radio" name="txtTipoEstudio" value="No tiene estudios" id="tipoEstudioNo" class="custom-radio">
                    </div>
                </div>
            </div>
            <button type="submit">Enviar</button>
        </form>
    </main>
</body>
</html>
