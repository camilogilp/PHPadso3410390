<?php
session_start();
require_once __DIR__ . '/Clases/Persona.php';

function h($valor) { return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); }
$mensajeSesion = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion_sesion'])) {
    switch ($_POST['accion_sesion']) {
        case 'guardar':
            $_SESSION['usuario'] = trim($_POST['usuario'] ?? '');
            $_SESSION['clave'] = (string) ($_POST['clave'] ?? '');
            $mensajeSesion = 'Se almacenaron los datos en la sesión.';
            break;
        case 'eliminar_usuario':
            unset($_SESSION['usuario']);
            $mensajeSesion = 'Se eliminó el usuario de la sesión.';
            break;
        case 'limpiar':
            session_unset();
            $mensajeSesion = 'Se limpiaron los valores de la sesión.';
            break;
        case 'destruir':
            $_SESSION = [];
            session_destroy();
            $mensajeSesion = 'La sesión fue destruida.';
            break;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Guía PHP - POO</title>
</head>
<body>
    <h1>Programación Orientada a Objetos en PHP</h1>

    <section>
        <h2>1. Clase, objeto, propiedades y métodos</h2>
        <?php
        $persona = new Persona('Fernando', 'Gaitan', 26);
        echo '<p>Nombre: ' . h($persona->nombre) . '<br>Apellido: ' . h($persona->apellido)
            . '<br>Edad: ' . h($persona->edad) . '</p>';
        echo '<p>' . h($persona->saludar()) . '</p>';
        unset($persona);
        ?>
    </section>

    <section>
        <h2>2. Encapsulación, getters y setters </h2>
        <?php
        $producto = new Producto(111, 'Pendrive 8', 'Pendrive Kingston de 8 GB', 150);
        echo '<p>Antes del cambio:<br>Id: ' . h($producto->get_id()) . '<br>Nombre: ' . h($producto->get_nombre())
            . '<br>Descripción: ' . h($producto->get_descripcion()) . '<br>Precio: $' . h($producto->get_precio()) . '</p>';
        $producto->set_nombre('Pendrive 16');
        $producto->set_descripcion('Pendrive Kingston de 16 GB');
        $producto->set_precio(300);
        echo '<p>Después de los setters:<br>Id: ' . h($producto->get_id()) . '<br>Nombre: ' . h($producto->get_nombre())
            . '<br>Descripción: ' . h($producto->get_descripcion()) . '<br>Precio: $' . h($producto->get_precio()) . '</p>';
        ?>
    </section>

    <section>
        <h2>3. Herencia: vehículos, auto y moto</h2>
        <?php
        $auto = new Auto(4, 4, 'Ford');
        $auto->encenderMotor();
        echo '<p>Auto: ' . ($auto->arrancar() ? 'El auto está andando.' : 'No se puede arrancar el auto si el motor no está encendido.') . '</p>';
        $moto = new Moto(2, 'Yamaha');
        $moto->encenderMotor();
        echo '<p>Moto: ' . ($moto->arrancar() ? 'La moto está andando.' : 'No se puede arrancar la moto si el motor no está encendido.') . '</p>';
        ?>
    </section>

    <section>
        <h2>4. Sesiones </h2>
        <?php if ($mensajeSesion !== ''): ?><p><?= h($mensajeSesion) ?></p><?php endif; ?>
        <form method="post">
            <label>Nombre de usuario: <input type="text" name="usuario"></label><br>
            <label>Clave: <input type="password" name="clave"></label><br>
            <button type="submit" name="accion_sesion" value="guardar">Guardar en sesión</button>
        </form>
        <?php if (isset($_SESSION['usuario'])): ?>
            <p>Usuario guardado: <?= h($_SESSION['usuario']) ?></p>
            <p>Clave guardada: <?= isset($_SESSION['clave']) ? str_repeat('•', strlen((string) $_SESSION['clave'])) : '' ?></p>
        <?php else: ?>
            <p>No hay usuario guardado en esta sesión.</p>
        <?php endif; ?>
        <form method="post">
            <button type="submit" name="accion_sesion" value="eliminar_usuario">Eliminar usuario (unset)</button>
            <button type="submit" name="accion_sesion" value="limpiar">Limpiar valores (session_unset)</button>
            <button type="submit" name="accion_sesion" value="destruir">Cerrar sesión (session_destroy)</button>
        </form>
    </section>

    <section>
        <h2>5. Ejercicio empleado </h2>
        <form method="post">
            <label>Nombre: <input type="text" name="nombre" required value="<?= h($_POST['nombre'] ?? '') ?>"></label><br>
            <label>Sueldo: <input type="number" name="sueldo" min="0" step="any" required value="<?= h($_POST['sueldo'] ?? '') ?>"></label><br>
            <label>Email: <input type="email" name="email" required value="<?= h($_POST['email'] ?? '') ?>"></label><br>
            <label>Fecha de nacimiento: <input type="date" name="fecha_nacimiento" required value="<?= h($_POST['fecha_nacimiento'] ?? '') ?>"></label><br>
            <label>Peso (kg): <input type="number" name="peso" min="0" step="any" required value="<?= h($_POST['peso'] ?? '') ?>"></label><br>
            <label>Altura (m): <input type="number" name="altura" min="0" step="any" required value="<?= h($_POST['altura'] ?? '') ?>"></label><br>
            <button type="submit" name="accion_empleado" value="procesar">Procesar empleado</button>
        </form>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion_empleado'] ?? '') === 'procesar') {
            $campos = ['nombre', 'sueldo', 'email', 'fecha_nacimiento', 'peso', 'altura'];
            $validos = true;
            foreach ($campos as $campo) {
                if (!isset($_POST[$campo]) || trim((string) $_POST[$campo]) === '') { $validos = false; break; }
            }
            if ($validos && filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                $empleado = new Empleado();
                $empleado->inicializar($_POST['nombre'], $_POST['sueldo'], $_POST['email'], $_POST['fecha_nacimiento'], $_POST['peso'], $_POST['altura']);
                $empleado->imprimir();
            } else {
                echo '<p>Completa todos los campos con datos válidos.</p>';
            }
        }
        ?>
    </section>
</body>
</html>
