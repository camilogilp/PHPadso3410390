<?php
require_once __DIR__ . '/Cuenta.class.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''))) {
    $_SESSION['mensaje'] = 'La solicitud expiró. Vuelve a intentarlo.';
} else {
    $_SESSION['cuentas'] = [];
    $_SESSION['mensaje'] = 'Se vaciaron las cuentas guardadas en esta sesión.';
}
header('Location: index.php'); exit;
