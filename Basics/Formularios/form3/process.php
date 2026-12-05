<?php
date_default_timezone_set('America/Bogota');

// Si se entra directamente a process.php sin enviar el formulario, volver al formulario.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

function limpiar($valor) {
    return htmlspecialchars(trim($valor), ENT_QUOTES, 'UTF-8');
}

$nombre = limpiar($_POST["txtNombre"] ?? "");
if ($nombre === "") {
    $nombre = "No ingresado";
}

$tipoEstudio = limpiar($_POST["txtTipoEstudio"] ?? "");
if ($tipoEstudio === "") {
    $tipoEstudio = "No seleccionado";
}

$deportes = [];
$mapaDeportes = [
    "txtBaloncesto" => "Baloncesto",
    "txtFutbol"     => "Futbol",
    "txtTenis"      => "Tenis",
    "txtVoleibol"   => "Voleibol",
];
foreach ($mapaDeportes as $campo => $etiqueta) {
    if (!empty($_POST[$campo])) {
        $deportes[] = $etiqueta;
    }
}
$deportesTexto = count($deportes) > 0 ? implode(", ", $deportes) : "Ninguno";

$observaciones = limpiar($_POST["txtObservaciones"] ?? "");
if ($observaciones === "") {
    $observaciones = "Sin observaciones";
}

$fecha = date("d/m/Y");
$hora = date("H:i:s");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Información Registrada</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="container">
        <h2>Información registrada</h2>

        <div class="resumen">
            <div class="resumen-fila">
                <span class="resumen-etiqueta">Nombre</span>
                <span class="resumen-valor"><?= $nombre ?></span>
            </div>
            <div class="resumen-fila">
                <span class="resumen-etiqueta">Tipo de estudio</span>
                <span class="resumen-valor"><?= $tipoEstudio ?></span>
            </div>
            <div class="resumen-fila">
                <span class="resumen-etiqueta">Deportes que practica</span>
                <span class="resumen-valor"><?= $deportesTexto ?></span>
            </div>
            <div class="resumen-fila">
                <span class="resumen-etiqueta">Observaciones de salud</span>
                <span class="resumen-valor"><?= $observaciones ?></span>
            </div>
            <div class="resumen-fila">
                <span class="resumen-etiqueta">Fecha</span>
                <span class="resumen-valor"><?= $fecha ?></span>
            </div>
            <div class="resumen-fila">
                <span class="resumen-etiqueta">Hora</span>
                <span class="resumen-valor"><?= $hora ?></span>
            </div>
        </div>

        <p class="resultado exito">✅ Formulario enviado correctamente.</p>

        <a class="btn-volver" href="index.php">← Volver al formulario</a>
    </main>
</body>
</html>
