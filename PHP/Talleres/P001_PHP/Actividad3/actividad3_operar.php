<?php
require_once __DIR__ . '/Cuenta.class.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''))) {
    $_SESSION['mensaje'] = 'La solicitud expiró. Vuelve a intentarlo.';
    header('Location: index.php'); exit;
}
$numero = (string) ($_POST['cuenta'] ?? '');
if (!isset($_SESSION['cuentas'][$numero])) { $_SESSION['mensaje'] = 'No se encontró la cuenta origen.'; header('Location: index.php'); exit; }
$cuenta = $_SESSION['cuentas'][$numero];
$operacion = (string) ($_POST['operacion'] ?? '');
$monto = $_POST['monto'] ?? '';
try {
    switch ($operacion) {
        case 'ingresar': $mensaje = $cuenta->ingresar($monto); break;
        case 'retirar': $mensaje = $cuenta->retirar($monto); break;
        case 'pagar': $mensaje = $cuenta->pagarFactura($monto, $_POST['concepto'] ?? ''); break;
        case 'transferir':
            $destinoNumero = (string) ($_POST['cuentaDestino'] ?? '');
            if (!isset($_SESSION['cuentas'][$destinoNumero])) { throw new DomainException('Selecciona una cuenta destino existente.'); }
            $mensaje = $cuenta->transferir($monto, $_SESSION['cuentas'][$destinoNumero]);
            $_SESSION['cuentas'][$destinoNumero] = $_SESSION['cuentas'][$destinoNumero];
            break;
        default: throw new InvalidArgumentException('Selecciona una operación válida.');
    }
    $_SESSION['cuentas'][$numero] = $cuenta;
    $_SESSION['mensaje'] = $mensaje . ' Nuevo saldo: $' . number_format($cuenta->getSaldo(), 2, ',', '.') . '.';
} catch (Throwable $error) {
    $_SESSION['mensaje'] = $error->getMessage();
}
header('Location: index.php'); exit;
