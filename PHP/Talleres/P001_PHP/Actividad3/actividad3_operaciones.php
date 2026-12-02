<?php
require_once __DIR__ . '/Cuenta.class.php';
session_start();
if (!isset($_SESSION['cuentas']) || !is_array($_SESSION['cuentas'])) { $_SESSION['cuentas'] = []; }
if (!isset($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }
function e($valor) { return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); }
$numero = (string) ($_GET['cuenta'] ?? '');
if (!isset($_SESSION['cuentas'][$numero])) {
    $_SESSION['mensaje'] = 'La cuenta solicitada no existe.';
    header('Location: index.php'); exit;
}
$cuenta = $_SESSION['cuentas'][$numero];
$otrasCuentas = $_SESSION['cuentas'];
unset($otrasCuentas[$numero]);
$saldoActual = $cuenta->getSaldo();
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Actividad 3 - Operar cuenta</title><link rel="stylesheet" href="actividad3_style.css"></head>
<body><main class="page"><div class="card">
<header class="card-header"><h1>Operar cuenta <?= e($cuenta->getNumeroCuenta()) ?></h1><p>Titular: <?= e($cuenta->getNombreTitular()) ?> &middot; Saldo actual: <strong>$<?= number_format($saldoActual, 2, ',', '.') ?></strong></p></header>
<div class="card-body">
<form id="form-operacion" action="actividad3_operar.php" method="post" novalidate data-saldo="<?= e($saldoActual) ?>">
<input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>"><input type="hidden" name="cuenta" value="<?= e($numero) ?>">
<div class="form-grid">
<div class="field"><label for="operacion">Operación</label><select id="operacion" name="operacion" required><option value="ingresar">Ingresar dinero</option><option value="retirar">Retirar dinero</option><option value="pagar">Pagar factura</option><?php if (!empty($otrasCuentas)): ?><option value="transferir">Transferir saldo</option><?php endif; ?></select></div>
<div class="field"><label for="monto">Monto (COP)</label><input type="number" id="monto" name="monto" step="0.01" min="0.01" required placeholder="50000"></div>
<div class="field full conditional" id="group-concepto"><label for="concepto">Concepto de la factura</label><input type="text" id="concepto" name="concepto" maxlength="120" placeholder="Ej. Servicios públicos"></div>
</div>
<div id="saldo-preview" class="alert" style="display:none"><span>Saldo resultante</span><strong>$0</strong></div>
<div id="group-destino" class="field conditional"><label for="cuentaDestino">Cuenta destino</label><?php if (!empty($otrasCuentas)): ?><select id="cuentaDestino" name="cuentaDestino"><?php foreach ($otrasCuentas as $otra): ?><option value="<?= e($otra->getNumeroCuenta()) ?>"><?= e($otra->getNumeroCuenta() . ' · ' . $otra->getNombreTitular()) ?> · $<?= number_format($otra->getSaldo(), 2, ',', '.') ?></option><?php endforeach; ?></select><?php else: ?><p>No hay otras cuentas para transferir.</p><?php endif; ?></div>
<div class="actions"><button type="submit" class="btn">Ejecutar</button><a href="index.php" class="btn btn-secondary">Volver al listado</a></div>
</form>
</div></div></main><script src="actividad3_app.js" defer></script></body></html>
