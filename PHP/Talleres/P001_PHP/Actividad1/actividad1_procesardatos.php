<?php
require_once __DIR__ . '/Empleado.class.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

function e($valor) { return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); }
$errores = [];
$nombre = trim((string) ($_POST['nombre'] ?? ''));
$sueldo = $_POST['sueldo'] ?? '';
$email = trim((string) ($_POST['email'] ?? ''));
$fechaNacimiento = (string) ($_POST['fechaNacimiento'] ?? '');
$peso = $_POST['peso'] ?? '';
$altura = $_POST['altura'] ?? '';

if (mb_strlen($nombre) < 3 || mb_strlen($nombre) > 100) { $errores[] = 'El nombre debe tener entre 3 y 100 caracteres.'; }
if (!is_numeric($sueldo) || (float) $sueldo < 0) { $errores[] = 'El sueldo debe ser un número igual o mayor que cero.'; }
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) { $errores[] = 'Ingresa un correo electrónico válido.'; }
if (!is_numeric($peso) || (float) $peso < 0.1 || (float) $peso > 500) { $errores[] = 'El peso debe estar entre 0,1 y 500 kg.'; }
if (!is_numeric($altura) || (float) $altura < 0.3 || (float) $altura > 3) { $errores[] = 'La altura debe estar entre 0,3 y 3 metros.'; }
$fecha = DateTime::createFromFormat('!Y-m-d', $fechaNacimiento);
$fechaErrores = DateTime::getLastErrors();
if (!$fecha || ($fechaErrores !== false && ($fechaErrores['warning_count'] > 0 || $fechaErrores['error_count'] > 0)) || $fecha > new DateTime('today')) {
    $errores[] = 'La fecha de nacimiento debe ser válida y no futura.';
}

if ($errores) {
    http_response_code(422);
    ?>
    <!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Revisa los datos</title><link rel="stylesheet" href="actividad1_style.css"></head><body><main class="page"><div class="card"><header class="card-header"><h1>No se pudo registrar</h1><p>Revisa los datos ingresados.</p></header><div class="card-body"><ul><?php foreach ($errores as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul><div class="actions"><a href="index.php" class="btn btn-secondary">Volver al formulario</a></div></div></div></main></body></html>
    <?php
    exit;
}

$empleado = new Empleado();
$empleado->inicializar($nombre, $sueldo, $email, $fechaNacimiento, $peso, $altura);
$edad = $empleado->calcularEdad();
$pagaImpuestos = $empleado->pagaImpuestos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actividad 1 - Resultado</title>
    <link rel="stylesheet" href="actividad1_style.css">
</head>
<body>
    <main class="page">
        <div class="card">
            <header class="card-header"><h1>Registro exitoso</h1><p>Resumen del empleado registrado.</p></header>
            <div class="card-body">
                <div class="result-list">
                    <div class="result-item"><div class="k">Nombre</div><div class="v"><?= e($empleado->getNombre()) ?></div></div>
                    <div class="result-item"><div class="k">Correo</div><div class="v"><?= e($empleado->getEmail()) ?></div></div>
                    <div class="result-item"><div class="k">Sueldo</div><div class="v">$<?= number_format($empleado->getSueldo(), 0, ',', '.') ?></div></div>
                    <div class="result-item"><div class="k">Fecha de nacimiento</div><div class="v"><?= e($empleado->getFechaNacimiento()) ?></div></div>
                    <div class="result-item"><div class="k">Peso</div><div class="v"><?= e(number_format($empleado->getPeso(), 1, ',', '.')) ?> kg</div></div>
                    <div class="result-item"><div class="k">Altura</div><div class="v"><?= e(number_format($empleado->getAltura(), 2, ',', '.')) ?> m</div></div>
                </div>
                <div class="result-section">
                    <h3>Obligaciones tributarias</h3>
                    <div class="result-message"><?= e($empleado->imprimir()) ?></div>
                    <span class="badge <?= $pagaImpuestos ? 'badge-error' : 'badge-success' ?>"><?= $pagaImpuestos ? 'Paga impuestos' : 'No paga impuestos' ?></span>
                </div>
                <div class="result-section">
                    <h3>Elegibilidad de voto</h3>
                    <div class="result-message">Edad: <?= e($edad) ?> años. <?= $edad >= 18 ? 'Puede votar.' : 'No puede votar.' ?></div>
                    <span class="badge <?= $edad >= 18 ? 'badge-success' : 'badge-error' ?>"><?= $edad >= 18 ? 'Puede votar' : 'No puede votar' ?></span>
                </div>
                <div class="actions"><a href="index.php" class="btn btn-secondary">Volver al formulario</a></div>
            </div>
        </div>
    </main>
</body>
</html>
