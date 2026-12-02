<?php
/**
 * Taller Funciones PHP - ADSO 2026
 * Índice secuencial de los 20 ejercicios del documento.
 */

$ejercicios = [
    1  => ['Fecha y hora en diferentes formatos',      'date()'],
    2  => ['Tipo de dato de las variables',            'gettype()'],
    3  => ['isset($b) con la variable definida',       'isset()'],
    4  => ['isset($b) luego de unset($b)',             'unset() / isset()'],
    5  => ['Resultado de empty($c)',                   'empty()'],
    6  => ['Arreglo escalar: sort() y rsort()',        'sort() / rsort()'],
    7  => ['Arreglo asociativo: ksort() y krsort()',   'ksort() / krsort()'],
    8  => ['Extraer una subcadena de un texto',        'substr() / strpos()'],
    9  => ['Contar caracteres de una frase',           'strlen()'],
    10 => ['Convertir un string en arreglo',           'explode()'],
    11 => ['Vocales minúsculas a mayúsculas',          'str_replace()'],
    12 => ['Nombre con mayúscula inicial',             'ucfirst()'],
    13 => ['Email en minúsculas',                      'strtolower()'],
    14 => ['Cantidad de letras del nombre',            'strlen()'],
    15 => ['Nombre del correo sin @ ni dominio',       'strstr()'],
    16 => ['Sustituir letras por símbolos',            'strtr()'],
    17 => ['Posición de la @ en el email',             'strpos()'],
    18 => ['Raíz cuadrada del peso',                   'sqrt()'],
    19 => ['Últimos 4 caracteres del nombre',          'substr()'],
    20 => ['¿Existe el nombre en el vector?',          'in_array()'],
];

/** Funciones de la tabla del principio del documento. */
$funciones = [
    ['date()',        'Devuelve la fecha y hora del sistema con el formato indicado.', 1],
    ['gettype()',     'Devuelve el tipo de dato de una variable.', 2],
    ['isset()',       'Comprueba si una variable está definida y no es null.', '3, 4'],
    ['unset()',       'Destruye una variable.', 4],
    ['empty()',       'Comprueba si una variable está vacía.', 5],
    ['array()',       'Crea un arreglo escalar o asociativo.', '6, 7'],
    ['sort()',        'Ordena un arreglo de menor a mayor.', 6],
    ['rsort()',       'Ordena un arreglo de mayor a menor.', 6],
    ['ksort()',       'Ordena un arreglo asociativo por clave en forma ascendente.', 7],
    ['krsort()',      'Ordena un arreglo asociativo por clave en forma descendente.', 7],
    ['substr()',      'Devuelve una parte de un string según posición y longitud.', '8, 19'],
    ['strlen()',      'Devuelve la longitud de un string.', '8, 9, 14'],
    ['explode()',     'Divide un string en un arreglo usando un delimitador.', 10],
    ['str_replace()', 'Reemplaza todas las apariciones de un valor por otro.', 11],
    ['ucfirst()',     'Convierte el primer carácter de un string en mayúscula.', 12],
    ['strtolower()',  'Convierte todas las letras de un string a minúsculas.', 13],
    ['strstr()',      'Encuentra la primera aparición de un string.', 15],
    ['strtr()',       'Traduce caracteres según un mapa de reemplazos.', 16],
    ['strpos()',      'Devuelve la posición de la primera aparición de un string.', '8, 17'],
    ['sqrt()',        'Devuelve la raíz cuadrada de un número.', 18],
    ['in_array()',    'Comprueba si un valor existe en un arreglo.', 20],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taller Funciones PHP - ADSO 2026</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page">
        <article class="card">
            <header class="card-header">
                <div class="header-meta">
                    <span class="exercise-num">Taller</span>
                    <span class="function-badge">20 ejercicios</span>
                </div>
                <h1>Taller Funciones PHP - ADSO 2026</h1>
                <p class="description">
                    Recorrido secuencial del punto 1 al 20. Cada ejercicio muestra la consigna,
                    el código PHP y el resultado generado en el navegador.
                </p>
            </header>
            <div class="card-body">
                <section class="section">
                    <h2 class="section-title">Ejercicios del 1 al 20</h2>
                    <div class="index-grid">
                        <?php foreach ($ejercicios as $n => [$titulo, $fn]): ?>
                            <a class="index-item" href="ejercicio<?= str_pad((string) $n, 2, '0', STR_PAD_LEFT) ?>.php">
                                <div class="num">Ejercicio <?= $n ?></div>
                                <div class="ttl"><?= htmlspecialchars($titulo) ?></div>
                                <span class="fn"><?= htmlspecialchars($fn) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="section">
                    <h2 class="section-title">Funciones de la tabla del documento</h2>
                    <table>
                        <thead>
                            <tr><th>Función</th><th>Para qué sirve</th><th>Ejercicio</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($funciones as [$funcion, $uso, $ejercicio]): ?>
                                <tr>
                                    <td><code><?= htmlspecialchars($funcion) ?></code></td>
                                    <td><?= htmlspecialchars($uso) ?></td>
                                    <td><?= htmlspecialchars((string) $ejercicio) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p class="note">Las funciones se aplican en el mismo orden en que aparecen en los ejercicios del documento.</p>
                </section>
            </div>
        </article>
    </main>
</body>
</html>
