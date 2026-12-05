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
        <form action="process.php" method="post" autocomplete="off">
            <h2>Registro Usuario</h2>
            <div class="campo">
                <label for="txtNombre">Nombre</label>
                <input type="text" name="txtNombre" id="txtNombre" placeholder="Tu nombre completo">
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
                        <label for="tipoEstudioPregrado">Pregrado</label>
                        <input type="radio" name="txtTipoEstudio" value="Pregrado" id="tipoEstudioPregrado" class="custom-radio">
                    </div>
                    <div class="radio-item">
                        <label for="tipoEstudioPosgrado">Posgrado</label>
                        <input type="radio" name="txtTipoEstudio" value="Posgrado" id="tipoEstudioPosgrado" class="custom-radio">
                    </div>
                </div>
            </div>
            <div class="campo">
                <label>Deportes que practica</label>
                <div class="check-container">
                    <div class="check-group">
                        <input type="checkbox" name="txtBaloncesto" id="txtBaloncesto">
                        <label for="txtBaloncesto">Baloncesto</label>
                    </div>
                    <div class="check-group">
                        <input type="checkbox" name="txtFutbol" id="txtFutbol">
                        <label for="txtFutbol">Futbol</label>
                    </div>
                    <div class="check-group">
                        <input type="checkbox" name="txtTenis" id="txtTenis">
                        <label for="txtTenis">Tenis</label>
                    </div>
                    <div class="check-group">
                        <input type="checkbox" name="txtVoleibol" id="txtVoleibol">
                        <label for="txtVoleibol">Voleibol</label>
                    </div>
                </div>
            </div>
            <div class="campo">
                <label for="txtObservaciones">Observaciones de salud</label>
                <textarea name="txtObservaciones" id="txtObservaciones" rows="5" placeholder="Ingrese sus observaciones de salud"></textarea>
            </div>
            <button type="submit">Enviar</button>
        </form>
    </main>
</body>
</html>
