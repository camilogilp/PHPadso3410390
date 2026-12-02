<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>formulario 3</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Agrave+Pro:wght@100..700&family=Chelsea+Market&display=swap" rel="stylesheet">
</head>
<body>
    <main class="container">
        <form id="form1" action="process.php" method="post">
            <h2>Usuario </h2>
            <div class="campo">
                <label for="txtnombre">Nombre </label>
                <input type="text" name="txtNombre" id="txtNombre ">
            </div>
            <div class="campo">
                <label for="txtTipoEstudio"><b>Tipo de estudio</b></label>
                <div class="radio-container">
                    <div class="radio-group">
                        <input type="radio" name="txtTipoEstudio" value="Estudios primarios" class="custom-radio">
                        <span>Estudios Primarios</span>
                    </div>
                    <div class="radio-group">
                        <input type="radio" name="txtTipoEstudio" value="Estudios secundarios" class="custom-radio">
                        <span>Estudios secundarios</span>
                    </div>
                    <div class="radio-group">
                        <input type="radio" name="txtTipoEstudio" value="Posgrado" class="custom-radio">
                        <span>Posgrado</span>
                    </div>
                    <div class="radio-group">
                        <input type="radio" name="txtTipoEstudio" value="No tiene estudios" class="custom-radio">
                        <span>No tiene estudios</span>
                    </div>
                </div>
            </div>
            <div class="campo">
                <label for="Deportes"><b>Deportes que practica</b></label>
                <div class="check-container">
                    <div class="check-group">
                        <input type="checkbox" name="txtBaloncesto">
                        <span>Baloncesto</span>
                    </div>
                    <div class="check-group">
                        <input type="checkbox" name="txtFutbol">
                        <span>Futbol</span>
                    </div>
                    <div class="check-group">
                        <input type="checkbox" name="txtTenis">
                        <span>Tenis</span>
                    </div>
                    <div class="check-group">
                        <input type="checkbox" name="txtVoleibol">
                        <span>Voleibol</span>
                    </div>
                </div>
            <div class="campo">
                <div class="campo">
                <label for="txtObservaciones">Observaciones de salud</label>
                <textarea name="txtObservaciones" id="txtObservaciones" rows="5" placeholder="Ingrese sus obsevaciones de salud"></textarea>
            </div>
            </div>
            <button type="submit">Enviar</button>
        </form>
    </main>
</body>
</html>