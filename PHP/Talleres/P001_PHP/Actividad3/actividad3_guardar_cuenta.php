<?php
require_once __DIR__ . '/Cuenta.class.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''))) {
    $_SESSION['mensaje'] = 'La solicitud expiró. Vuelve a intentarlo.';
    header('Location: index.php'); exit;
}
$numero = trim((string) ($_POST['numeroCuenta'] ?? ''));
$titular = trim((string) ($_POST['nombreTitular'] ?? ''));
$saldo = $_POST['saldo'] ?? '';
$tipo = (string) ($_POST['tipoCuenta'] ?? '');
if ($numero === '' || strlen($numero) > 40 || mb_strlen($titular) < 3 || mb_strlen($titular) > 100 || !is_numeric($saldo) || (float) $saldo < 0 || !in_array($tipo, ['Ahorros', 'Corriente'], true)) {
    $_SESSION['mensaje'] = 'Revisa los datos de la cuenta e inténtalo de nuevo.';
} elseif (isset($_SESSION['cuentas'][$numero])) {
    $_SESSION['mensaje'] = 'Ya existe una cuenta con ese número.';
} else {
    $_SESSION['cuentas'][$numero] = new Cuenta($numero, $titular, $saldo, $tipo);
    $_SESSION['mensaje'] = 'Cuenta creada y guardada en la sesión.';
    session_regenerate_id(true);
}
header('Location: index.php'); exit;
