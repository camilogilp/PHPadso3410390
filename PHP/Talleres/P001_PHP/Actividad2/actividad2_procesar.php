<?php
require_once __DIR__ . '/Cuenta.class.php';
function e($valor) { return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); }
function dinero($valor) { return '$' . number_format((float) $valor, 2, ',', '.'); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$errores = [];
$numero = trim((string) ($_POST['numeroCuenta'] ?? ''));
$titular = trim((string) ($_POST['nombreTitular'] ?? ''));
$tipo = (string) ($_POST['tipoCuenta'] ?? '');
$saldoInicial = $_POST['saldo'] ?? '';
$operacion = (string) ($_POST['operacion'] ?? '');
$monto = $_POST['monto'] ?? '';
if ($numero === '' || strlen($numero) > 40) { $errores[] = 'Indica un número de cuenta válido.'; }
if (mb_strlen($titular) < 2 || mb_strlen($titular) > 100) { $errores[] = 'El titular debe tener entre 2 y 100 caracteres.'; }
if (!in_array($tipo, ['Ahorros', 'Corriente'], true)) { $errores[] = 'Selecciona un tipo de cuenta válido.'; }
if (!is_numeric($saldoInicial) || (float) $saldoInicial < 0) { $errores[] = 'El saldo debe ser un número igual o mayor que cero.'; }
if (!in_array($operacion, ['ingresar', 'retirar', 'pagar', 'transferir'], true)) { $errores[] = 'Selecciona una operación válida.'; }
if (!is_numeric($monto) || (float) $monto <= 0) { $errores[] = 'El monto debe ser mayor que cero.'; }
if ($operacion === 'pagar' && trim((string) ($_POST['concepto'] ?? '')) === '') { $errores[] = 'Escribe el concepto de la factura.'; }
$destino = null;
if ($operacion === 'transferir') {
    $numDestino = trim((string) ($_POST['numeroDestino'] ?? ''));
    $nomDestino = trim((string) ($_POST['nombreDestino'] ?? ''));
    $saldoDestino = $_POST['saldoDestino'] ?? 0;
    if ($numDestino === '' || $nomDestino === '') { $errores[] = 'Completa el número y el titular de la cuenta destino.'; }
    if ($numDestino === $numero) { $errores[] = 'La cuenta destino debe ser distinta de la cuenta origen.'; }
    if (!is_numeric($saldoDestino) || (float) $saldoDestino < 0) { $errores[] = 'El saldo de la cuenta destino no es válido.'; }
}
$cuentaOrigen = new Cuenta($numero, $titular, is_numeric($saldoInicial) ? $saldoInicial : 0, in_array($tipo, ['Ahorros', 'Corriente'], true) ? $tipo : 'Ahorros');
if ($operacion === 'transferir') {
    $cuentaDestino = new Cuenta($numDestino ?? '', $nomDestino ?? '', is_numeric($saldoDestino ?? null) ? $saldoDestino : 0, 'Destino');
}
$resultado = '';
if (!$errores) {
    try {
        switch ($operacion) {
            case 'ingresar': $resultado = $cuentaOrigen->ingresar($monto); break;
            case 'retirar': $resultado = $cuentaOrigen->retirar($monto); break;
            case 'pagar': $resultado = $cuentaOrigen->pagarFactura($monto, $_POST['concepto'] ?? ''); break;
            case 'transferir': $resultado = $cuentaOrigen->transferir($monto, $cuentaDestino); break;
        }
    } catch (Throwable $ex) { $errores[] = $ex->getMessage(); }
}
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Actividad 2 - Resultado</title><link rel="stylesheet" href="actividad2_style.css"></head>
<body><main class="page"><div class="card">
<header class="card-header"><h1><?= $errores ? 'No se pudo realizar la operación' : 'Resultado de la operación' ?></h1><p>Detalle del movimiento y saldo resultante.</p></header>
<div class="card-body">
<?php if ($errores): ?><div class="result-message is-error"><ul><?php foreach (array_unique($errores) as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php else: ?><div class="result-message is-success"><?= e($resultado) ?></div><?php endif; ?>
<div class="result-section"><h3>Cuenta origen</h3><table><thead><tr><th>Número</th><th>Titular</th><th>Tipo</th><th>Saldo</th></tr></thead><tbody><tr><td><?= e($cuentaOrigen->getNumeroCuenta()) ?></td><td><?= e($cuentaOrigen->getNombreTitular()) ?></td><td><?= e($cuentaOrigen->getTipoCuenta()) ?></td><td><?= e(dinero($cuentaOrigen->getSaldo())) ?></td></tr></tbody></table></div>
<?php if (isset($cuentaDestino)): ?><div class="result-section"><h3>Cuenta destino</h3><table><thead><tr><th>Número</th><th>Titular</th><th>Tipo</th><th>Saldo</th></tr></thead><tbody><tr><td><?= e($cuentaDestino->getNumeroCuenta()) ?></td><td><?= e($cuentaDestino->getNombreTitular()) ?></td><td><?= e($cuentaDestino->getTipoCuenta()) ?></td><td><?= e(dinero($cuentaDestino->getSaldo())) ?></td></tr></tbody></table><p class="field-hint">En esta actividad el estado no se conserva después de cerrar este resultado.</p></div><?php endif; ?>
<div class="actions"><a href="index.php" class="btn btn-secondary">Volver a operar</a></div>
</div></div></main></body></html>
