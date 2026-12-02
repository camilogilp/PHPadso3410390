<?php
require_once __DIR__ . '/Cuenta.class.php';
session_start();
if (!isset($_SESSION['cuentas']) || !is_array($_SESSION['cuentas'])) {
    $_SESSION['cuentas'] = [];
}
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$mensaje = $_SESSION['mensaje'] ?? '';
unset($_SESSION['mensaje']);
function e($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actividad 3 - Banco con sesiones</title>
    <link rel="stylesheet" href="actividad3_style.css">
</head>

<body>
    <main class="page">
        <div class="card">
            <header class="card-header">
                <h1>Sistema bancario</h1>
                <p>Las cuentas y sus saldos se conservan durante la sesión.</p>
            </header>
            <div class="card-body">
                <?php if ($mensaje !== ''): ?><div class="alert"><?= e($mensaje) ?></div><?php endif; ?>
                <h2 class="section-title">Crear cuenta</h2>
                <form id="form-crear-cuenta" action="actividad3_guardar_cuenta.php" method="post" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                    <div class="form-grid">
                        <div class="field"><label for="numeroCuenta">Número de cuenta</label><input type="text" id="numeroCuenta" name="numeroCuenta" maxlength="40" required placeholder="Ej. 001-0001"></div>
                        <div class="field"><label for="nombreTitular">Nombre del titular</label><input type="text" id="nombreTitular" name="nombreTitular" maxlength="100" required placeholder="Ej. Ana Gómez"></div>
                        <div class="field"><label for="saldo">Saldo inicial (COP)</label><input type="number" id="saldo" name="saldo" step="0.01" min="0" required placeholder="Ej.$1'000.000"></div>
                        <div class="field"><label for="tipoCuenta">Tipo de cuenta</label><select id="tipoCuenta" name="tipoCuenta" required>
                                <option value="Ahorros">Ahorros</option>
                                <option value="Corriente">Corriente</option>
                            </select></div>
                    </div>
                    <div class="actions"><button type="submit" class="btn">Crear cuenta</button></div>
                </form>
                <hr class="section-divider">
                <h2 class="section-title">Cuentas registradas (<?= count($_SESSION['cuentas']) ?>)</h2>
                <?php if (empty($_SESSION['cuentas'])): ?><div class="empty-state">Aún no hay cuentas registradas. Cree una para empezar.</div><?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Número</th>
                                <th>Titular</th>
                                <th>Tipo</th>
                                <th>Saldo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['cuentas'] as $numero => $cuenta): ?>
                                <tr>
                                    <td><?= e($cuenta->getNumeroCuenta()) ?></td>
                                    <td><?= e($cuenta->getNombreTitular()) ?></td>
                                    <td><?= e($cuenta->getTipoCuenta()) ?></td>
                                    <td>$<?= number_format($cuenta->getSaldo(), 2, ',', '.') ?></td>
                                    <td><a class="btn btn-sm" href="actividad3_operaciones.php?cuenta=<?= urlencode((string) $numero) ?>">Operar</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table><?php endif; ?>
                <form action="actividad3_reiniciar.php" method="post" class="actions" onsubmit="return confirm('¿Vaciar las cuentas registradas en esta sesión?');"><input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>"><button type="submit" class="btn btn-danger">Vaciar cuentas de la sesión</button></form>
            </div>
        </div>
    </main>
    <script src="actividad3_app.js" defer></script>
</body>

</html>