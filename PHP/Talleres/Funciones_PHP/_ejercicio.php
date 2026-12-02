<?php

/**
 * Motor del "Taller Funciones PHP - ADSO 2026".
 * Cada ejercicio se abre desde ejercicio01.php ... ejercicio20.php y se ejecuta aquí.
 */

function h($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function lista(array $items): string
{
    $html = '<ul>';
    foreach ($items as $etiqueta => $valor) {
        if (is_array($valor)) {
            $valor = implode(', ', $valor);
        }
        $html .= '<li><strong>' . h($etiqueta) . ':</strong> ' . h($valor) . '</li>';
    }
    return $html . '</ul>';
}

function formulario(string $campo, string $etiqueta, string $valor, string $boton, string $tipo = 'text'): string
{
    return '<form class="inline-form" method="post">'
        . '<label>' . h($etiqueta) . ' <input type="' . h($tipo) . '" name="' . h($campo)
        . '" value="' . h($valor) . '" required></label>'
        . '<button class="btn" type="submit">' . h($boton) . '</button>'
        . '</form>';
}

$meses = [
    1 => 'enero',
    2 => 'febrero',
    3 => 'marzo',
    4 => 'abril',
    5 => 'mayo',
    6 => 'junio',
    7 => 'julio',
    8 => 'agosto',
    9 => 'septiembre',
    10 => 'octubre',
    11 => 'noviembre',
    12 => 'diciembre'
];

$ejercicios = [
    1 => [
        'titulo' => 'Fecha y hora del sistema',
        'funcion' => 'date()',
        'descripcion' => 'Consulta la fecha y hora del servidor y las muestra en varios formatos.',
        'Contexto' => 'Mostrar la fecha y hora del sistema en diferentes formatos.',
        'codigo' => <<<'PHP'
<?php
echo date('Y-m-d H:i:s');   // 2026-11-29 22:45:10
echo date('d/m/Y');         // 29/11/2026
echo date('H:i:s');         // 22:45:10
echo date('l, d de F de Y');// Sunday, 29 de November de 2026
PHP,
        'uso' => 'Devuelve la fecha/hora actual con el formato indicado.',
        'ejecutar' => function () use ($meses) {
            $dia = (int) date('n');
            return lista([
                'date(\'Y-m-d H:i:s\')' => date('Y-m-d H:i:s'),
                'date(\'d/m/Y\')' => date('d/m/Y'),
                'date(\'H:i:s\')' => date('H:i:s'),
                'Fecha en español' => date('d') . ' de ' . $meses[$dia] . ' de ' . date('Y'),
                'date(\'l\')' => date('l'),
            ]);
        },
    ],
    2 => [
        'titulo' => 'Tipo de dato de las variables',
        'funcion' => 'gettype()',
        'descripcion' => 'Inicializa variables de distintos tipos y determina el tipo de cada una.',
        'Contexto' => 'Inicializar las siguientes variables y, con la ayuda de la función gettype(), mostrar a qué tipo de dato pertenecen.',
        'codigo' => <<<'PHP'
<?php
$a = 5;
$b = 'Hola';
$c = 5.7;
$d = true;

echo gettype($a);   // integer
echo gettype($b);    // string
echo gettype($c);  // double
echo gettype($d); // boolean

PHP,
        'uso' => 'Devuelve el tipo de dato de una variable (integer, double, string, boolean, array, NULL...).',
        'ejecutar' => function () {
            $variables = [
                '$a' => 5,
                '$texto' => 'Hola',
                '$c' => 5.7,
                '$d' => true,
            ];
            $items = [];
            foreach ($variables as $nombre => $valor) {
                $items[$nombre . ' = ' . (is_array($valor) ? '[ADSO, 2026]' : var_export($valor, true))] = gettype($valor);
            }
            return lista($items);
        },
    ],
    3 => [
        'titulo' => 'isset() con la variable definida',
        'funcion' => 'isset()',
        'descripcion' => 'Comprueba si la variable $b existe y no es null.',
        'Contexto' => 'Mostrar el resultado de la función isset() teniendo como parámetro la variable $b.',
        'codigo' => <<<'PHP'
<?php
$b = 'Variable inicializada';

var_dump(isset($b));   // bool(true)
PHP,
        'uso' => 'Determina si una variable está definida y no es null.',
        'ejecutar' => function () {
            $b = 'Variable inicializada';
            return lista([
                '$b' => var_export($b, true),
                'isset($b)' => isset($b) ? 'true' : 'false',
                'var_dump(isset($b))' => 'bool(true)',
            ]);
        },
    ],
    4 => [
        'titulo' => 'isset() luego de unset()',
        'funcion' => 'unset() / isset()',
        'descripcion' => 'Destruye la variable $b y vuelve a comprobar su existencia.',
        'Contexto' => 'Aplicarle a la variable $b la función unset(). Mostrar el resultado de la función isset() teniendo como parámetro la variable $b.',
        'codigo' => <<<'PHP'
<?php
$b = 'Variable inicializada';
echo isset($b) ? 'true' : 'false';  // true

unset($b);
echo isset($b) ? 'true' : 'false';  // false
PHP,
        'uso' => 'unset() destruye una variable; isset() comprueba si sigue definida.',
        'ejecutar' => function () {
            $b = 'Variable inicializada';
            $antes = isset($b) ? 'true' : 'false';
            unset($b);
            $despues = isset($b) ? 'true' : 'false';
            return lista([
                'isset($b) antes de unset()' => $antes,
                'unset($b)' => 'variable destruida',
                'isset($b) después de unset()' => $despues,
            ]);
        },
    ],
    5 => [
        'titulo' => 'La función empty()',
        'funcion' => 'empty()',
        'descripcion' => 'Comprueba si la variable $c está vacía.',
        'Contexto' => 'Mostrar el resultado de la función empty() teniendo como parámetro la variable $c.',
        'codigo' => <<<'PHP'
<?php
$c = '';

var_dump(empty($c));   // bool(true)
PHP,
        'uso' => 'Determina si una variable está vacía: "", 0, "0", null, false o array vacío.',
        'ejecutar' => function () {
            $c = '';
            return lista([
                '$c' => var_export($c, true),
                'empty($c)' => empty($c) ? 'true' : 'false',
                'empty("0")' => empty('0') ? 'true' : 'false',
                'empty(null)' => empty(null) ? 'true' : 'false',
                'empty("Hola")' => empty('Hola') ? 'true' : 'false',
            ]);
        },
    ],
    6 => [
        'titulo' => 'Arreglo escalar: sort() y rsort()',
        'funcion' => 'array() / sort() / rsort()',
        'descripcion' => 'Crea el arreglo de nombres, lo muestra y lo ordena de dos formas.',
        'Contexto' => 'Crear el arreglo escalar (Ana, Juan, Pedro, Maria, Esteban, Luis, Jose, Alejandro). Mostrar el resultado. Aplicar sort() y mostrar el resultado. Aplicar rsort() y mostrar el resultado.',
        'codigo' => <<<'PHP'
<?php
$nombres = ['Ana', 'Juan', 'Pedro', 'Maria',
            'Esteban', 'Luis', 'Jose', 'Alejandro'];

print_r($nombres);
sort($nombres);   // orden ascendente
print_r($nombres);
rsort($nombres);  // orden descendente
print_r($nombres);
PHP,
        'uso' => 'sort() ordena un arreglo de menor a mayor; rsort() de mayor a menor.',
        'ejecutar' => function () {
            $nombres = ['Ana', 'Juan', 'Pedro', 'Maria', 'Esteban', 'Luis', 'Jose', 'Alejandro'];
            $original = $nombres;
            sort($nombres);
            $ascendente = $nombres;
            rsort($nombres);
            $descendente = $nombres;
            return lista([
                'Arreglo original' => $original,
                'Después de sort()' => $ascendente,
                'Después de rsort()' => $descendente,
            ]);
        },
    ],
    7 => [
        'titulo' => 'Arreglo asociativo: ksort() y krsort()',
        'funcion' => 'array() / ksort() / krsort()',
        'descripcion' => 'Crea el arreglo de prendas y ordena por clave, ascendente y descendente.',
        'Contexto' => 'Crear el arreglo asociativo de prendas de vestir y sus valores (Camisa 48, Pantalon 75, Chaqueta 26, Gorra 35, Camiseta 45, Medias 22, Correa 17, Zapatos 15). Mostrar el resultado. Aplicar ksort() y mostrar el resultado. Aplicar krsort() y mostrar el resultado.',
        'codigo' => <<<'PHP'
<?php
$prendas = [
    'Camisa'   => 48, 'Pantalon' => 75,
    'Chaqueta' => 26, 'Gorra'    => 35,
    'Camiseta' => 45, 'Medias'   => 22,
    'Correa'   => 17, 'Zapatos'  => 15,
];

print_r($prendas);
ksort($prendas);   // por clave, ascendente
print_r($prendas);
krsort($prendas);  // por clave, descendente
print_r($prendas);
PHP,
        'uso' => 'ksort() ordena un arreglo por clave en forma ascendente; krsort() en forma descendente.',
        'ejecutar' => function () {
            $prendas = [
                'Camisa' => 48,
                'Pantalon' => 75,
                'Chaqueta' => 26,
                'Gorra' => 35,
                'Camiseta' => 45,
                'Medias' => 22,
                'Correa' => 17,
                'Zapatos' => 15
            ];
            $formatear = static function ($arreglo) {
                $salida = [];
                foreach ($arreglo as $clave => $valor) {
                    $salida[] = $clave . ' => ' . $valor;
                }
                return implode(' | ', $salida);
            };
            $original = $formatear($prendas);
            ksort($prendas);
            $ascendente = $formatear($prendas);
            krsort($prendas);
            $descendente = $formatear($prendas);
            return lista([
                'Arreglo original' => $original,
                'Después de ksort()' => $ascendente,
                'Después de krsort()' => $descendente,
            ]);
        },
    ],
    8 => [
        'titulo' => 'Extraer una subcadena',
        'funcion' => 'substr() / strpos()',
        'descripcion' => 'Localiza una frase dentro del texto y la extrae con substr().',
        'Contexto' => 'Dado $cadena = "Devuelve una parte del string definida por los parametros start y length.", obtener en $subcadena la frase "definida por los parametros".',
        'codigo' => <<<'PHP'
<?php
$cadena = 'Devuelve una parte del string definida por los parametros start y length.';
$frase  = 'definida por los parametros';

$inicio = strpos($cadena, 'definida');
$subcadena = substr($cadena, $inicio, strlen($frase));

echo $subcadena;  // definida por los parametros
PHP,
        'uso' => 'substr() devuelve una parte de un string según posición y longitud.',
        'ejecutar' => function () {
            $cadena = 'Devuelve una parte del string definida por los parametros start y length.';
            $frase = 'definida por los parametros';
            $inicio = strpos($cadena, 'definida');
            $subcadena = substr($cadena, $inicio, strlen($frase));
            return lista([
                '$cadena' => $cadena,
                'strpos($cadena, "definida")' => $inicio,
                'strlen($frase)' => strlen($frase),
                '$subcadena' => $subcadena,
            ]) . '<p class="note">El documento muestra la frase con tilde (“parámetros”); el texto original de la cadena no la tiene, por eso el resultado reproduce la cadena fuente.</p>';
        },
    ],
    9 => [
        'titulo' => 'Cantidad de caracteres de una frase',
        'funcion' => 'strlen()',
        'descripcion' => 'Cuenta los caracteres de la frase del ejercicio.',
        'Contexto' => 'Mostrar la cantidad de caracteres que tiene la frase: "El formulario de inscripción podrá imprimirse descargándose de la página institucional del SENA."',
        'codigo' => <<<'PHP'
<?php
$frase = 'El formulario de inscripción podrá imprimirse descargándose de la página institucional del SENA.';

echo strlen($frase);
PHP,
        'uso' => 'Devuelve la longitud (en bytes) de un string.',
        'ejecutar' => function () {
            $frase = 'El formulario de inscripción podrá imprimirse descargándose de la página institucional del SENA.';
            return lista([
                '$frase' => $frase,
                'strlen($frase)' => strlen($frase) . ' caracteres (bytes)',
                'mb_strlen($frase, "UTF-8")' => mb_strlen($frase, 'UTF-8') . ' caracteres reales',
            ]);
        },
    ],
    10 => [
        'titulo' => 'Convertir un string en arreglo',
        'funcion' => 'explode()',
        'descripcion' => 'Divide la cadena usando el asterisco como separador.',
        'Contexto' => 'Convertir el siguiente string en un arreglo: "Rosa*Juan*Pedro*Jose ". Mostrar el resultado.',
        'codigo' => <<<'PHP'
<?php
$cadena = 'Rosa*Juan*Pedro*Jose ';
$arreglo = explode('*', $cadena);

print_r($arreglo);
PHP,
        'uso' => 'Divide un string en un arreglo usando un delimitador.',
        'ejecutar' => function () {
            $cadena = 'Rosa*Juan*Pedro*Jose ';
            $arreglo = explode('*', $cadena);
            return lista([
                '$cadena' => $cadena,
                'explode("*", $cadena)' => $arreglo,
                'Cantidad de elementos' => count($arreglo),
            ]);
        },
    ],
    11 => [
        'titulo' => 'Vocales minúsculas a mayúsculas',
        'funcion' => 'str_replace()',
        'descripcion' => 'Reemplaza cada vocal minúscula por su versión mayúscula.',
        'Contexto' => 'En la frase "PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.", reemplazar las vocales minúsculas por vocales mayúsculas.',
        'codigo' => <<<'PHP'
<?php
$frase = 'PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.';

$resultado = str_replace(
    ['a', 'e', 'i', 'o', 'u'],
    ['A', 'E', 'I', 'O', 'U'],
    $frase
);

echo $resultado;
PHP,
        'uso' => 'Reemplaza todas las apariciones de un valor por otro.',
        'ejecutar' => function () {
            $frase = 'PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.';
            $resultado = str_replace(['a', 'e', 'i', 'o', 'u'], ['A', 'E', 'I', 'O', 'U'], $frase);
            return lista([
                'Frase original' => $frase,
                'Después de str_replace()' => $resultado,
            ]);
        },
    ],
    12 => [
        'titulo' => 'Nombre con mayúscula inicial',
        'funcion' => 'ucfirst()',
        'descripcion' => 'Convierte el primer carácter del nombre en mayúscula.',
        'Contexto' => 'Mostrar el nombre con mayúscula inicial.',
        'codigo' => <<<'PHP'
<?php
$nombre = $_POST['nombre'] ?? 'ana';

echo ucfirst($nombre);   // Ana
PHP,
        'uso' => 'Convierte el primer carácter de un string en mayúscula.',
        'ejecutar' => function () {
            $nombre = trim((string) ($_POST['nombre'] ?? 'ana'));
            return formulario('nombre', 'Nombre', $nombre, 'Aplicar ucfirst()')
                . lista([
                    'Nombre ingresado' => $nombre,
                    'ucfirst($nombre)' => ucfirst($nombre),
                ]);
        },
    ],
    13 => [
        'titulo' => 'Email en minúscula',
        'funcion' => 'strtolower()',
        'descripcion' => 'Convierte el correo electrónico a minúsculas.',
        'Contexto' => 'Mostrar el email en minúscula.',
        'codigo' => <<<'PHP'
<?php
$email = $_POST['email'] ?? 'ANA.GIL@CORREO.COM';

echo strtolower($email);   // ana.gil@correo.com
PHP,
        'uso' => 'Convierte todas las letras de un string a minúsculas.',
        'ejecutar' => function () {
            $email = trim((string) ($_POST['email'] ?? 'ANA.GIL@CORREO.COM'));
            return formulario('email', 'Email', $email, 'Aplicar strtolower()', 'email')
                . lista([
                    'Email ingresado' => $email,
                    'strtolower($email)' => strtolower($email),
                ]);
        },
    ],
    14 => [
        'titulo' => 'Cantidad de letras del nombre',
        'funcion' => 'strlen()',
        'descripcion' => 'Cuenta los caracteres del nombre ingresado.',
        'Contexto' => 'Mostrar cuántas letras tiene el nombre.',
        'codigo' => <<<'PHP'
<?php
$nombre = $_POST['nombre'] ?? 'Fernando';

echo strlen($nombre);   // 8
PHP,
        'uso' => 'Devuelve la longitud de un string (en bytes).',
        'ejecutar' => function () {
            $nombre = trim((string) ($_POST['nombre'] ?? 'Fernando'));
            return formulario('nombre', 'Nombre', $nombre, 'Contar letras')
                . lista([
                    '$nombre' => $nombre,
                    'strlen($nombre)' => strlen($nombre) . ' letras',
                ]);
        },
    ],
    15 => [
        'titulo' => 'Nombre del correo sin @ ni dominio',
        'funcion' => 'strstr()',
        'descripcion' => 'Obtiene la parte del email que está antes de la arroba.',
        'Contexto' => 'Mostrar solamente el nombre del correo sin @ ni dominio (se puede utilizar la función strstr).',
        'codigo' => <<<'PHP'
<?php
$email = $_POST['email'] ?? 'ana.gil@correo.com';

echo strstr($email, '@', true);   // ana.gil
PHP,
        'uso' => 'Encuentra la primera aparición de un string; con el tercer parámetro en true devuelve la parte anterior.',
        'ejecutar' => function () {
            $email = trim((string) ($_POST['email'] ?? 'ana.gil@correo.com'));
            return formulario('email', 'Email', $email, 'Aplicar strstr()', 'email')
                . lista([
                    '$email' => $email,
                    'strstr($email, "@", true)' => strstr($email, '@', true),
                ]);
        },
    ],
    16 => [
        'titulo' => 'Sustituir letras por símbolos',
        'funcion' => 'strtr()',
        'descripcion' => 'Reemplaza la letra "a" por @, la "e" por 3 y la "i" por 1.',
        'Contexto' => 'Reemplazar la letra "a" por "@", la letra "e" por 3 y la letra "i" por 1.',
        'codigo' => <<<'PHP'
<?php
$texto = $_POST['texto'] ?? 'NASA ADSO ingenieria';

echo strtr($texto, ['a' => '@', 'e' => '3', 'i' => '1']);
PHP,
        'uso' => 'Traduce caracteres o cadenas según un mapa de reemplazos.',
        'ejecutar' => function () {
            $texto = trim((string) ($_POST['texto'] ?? 'NASA ADSO ingenieria'));
            return formulario('texto', 'Texto', $texto, 'Aplicar strtr()')
                . lista([
                    'Texto original' => $texto,
                    'strtr($texto, ...)' => strtr($texto, ['a' => '@', 'e' => '3', 'i' => '1']),
                ]);
        },
    ],
    17 => [
        'titulo' => 'Posición de la @ en el email',
        'funcion' => 'strpos()',
        'descripcion' => 'Indica en qué posición aparece la arroba dentro del correo.',
        'Contexto' => 'Mostrar en qué posición se encuentra la "@" en el email ingresado.',
        'codigo' => <<<'PHP'
<?php
$email = $_POST['email'] ?? 'ana.gil@correo.com';

echo strpos($email, '@');   // 7
PHP,
        'uso' => 'Devuelve la posición de la primera aparición de un string (empezando en 0).',
        'ejecutar' => function () {
            $email = trim((string) ($_POST['email'] ?? 'ana.gil@correo.com'));
            $posicion = strpos($email, '@');
            return formulario('email', 'Email', $email, 'Aplicar strpos()', 'email')
                . lista([
                    '$email' => $email,
                    'strpos($email, "@")' => $posicion === false ? 'no encontrada' : $posicion,
                ]);
        },
    ],
    18 => [
        'titulo' => 'Raíz cuadrada del peso',
        'funcion' => 'sqrt()',
        'descripcion' => 'Calcula la raíz cuadrada del peso ingresado.',
        'Contexto' => 'Mostrar la raíz cuadrada del peso (utilizar la función sqrt).',
        'codigo' => <<<'PHP'
<?php
$peso = (float) ($_POST['peso'] ?? 70.5);

echo sqrt($peso);   // 8.396426...
PHP,
        'uso' => 'Devuelve la raíz cuadrada de un número.',
        'ejecutar' => function () {
            $peso = (float) ($_POST['peso'] ?? 70.5);
            return formulario('peso', 'Peso (kg)', (string) $peso, 'Calcular sqrt()', 'number')
                . lista([
                    '$peso' => $peso,
                    'sqrt($peso)' => number_format(sqrt($peso), 6, '.', ''),
                ]);
        },
    ],
    19 => [
        'titulo' => 'Últimos 4 caracteres del nombre',
        'funcion' => 'substr()',
        'descripcion' => 'Extrae los cuatro caracteres finales del nombre.',
        'Contexto' => 'Mostrar los últimos 4 caracteres del nombre.',
        'codigo' => <<<'PHP'
<?php
$nombre = $_POST['nombre'] ?? 'Alejandro';

echo substr($nombre, -4);   // 'ndro'
PHP,
        'uso' => 'Con un índice negativo, substr() cuenta desde el final del string.',
        'ejecutar' => function () {
            $nombre = trim((string) ($_POST['nombre'] ?? 'Alejandro'));
            return formulario('nombre', 'Nombre', $nombre, 'Aplicar substr()')
                . lista([
                    '$nombre' => $nombre,
                    'substr($nombre, -4)' => substr($nombre, -4),
                ]);
        },
    ],
    20 => [
        'titulo' => '¿Existe el nombre en el vector?',
        'funcion' => 'in_array()',
        'descripcion' => 'Busca el nombre ingresado dentro de un vector de nombres.',
        'Contexto' => 'Definir un vector de nombres y decir si el nombre de la persona ingresado ya existe.',
        'codigo' => <<<'PHP'
<?php
$nombres = ['Ana', 'Juan', 'Pedro', 'Maria', 'Esteban',
            'Luis', 'Jose', 'Alejandro'];
$nombre  = $_POST['nombre'] ?? 'Ana';

echo in_array($nombre, $nombres, true)
    ? 'El nombre ya existe'
    : 'El nombre no existe';
PHP,
        'uso' => 'Comprueba si un valor existe dentro de un arreglo.',
        'ejecutar' => function () {
            $nombres = ['Ana', 'Juan', 'Pedro', 'Maria', 'Esteban', 'Luis', 'Jose', 'Alejandro'];
            $nombre = trim((string) ($_POST['nombre'] ?? 'Ana'));
            $existe = in_array($nombre, $nombres, true);
            return formulario('nombre', 'Nombre a buscar', $nombre, 'Buscar en el vector')
                . lista([
                    'Vector de nombres' => $nombres,
                    'Nombre ingresado' => $nombre,
                    'in_array($nombre, $nombres, true)' => $existe ? 'true' : 'false',
                    'Resultado' => $existe ? 'El nombre ya existe en el vector' : 'El nombre no existe en el vector',
                ]);
        },
    ],
];

$num = (int) ($num ?? 0);
if (!array_key_exists($num, $ejercicios)) {
    http_response_code(404);
    $titulo = 'Ejercicio no encontrado';
    $funcion = '';
    $descripcion = 'El número de ejercicio debe estar entre 1 y 20.';
    $prev = null;
    $next = null;
    include __DIR__ . '/_header.php';
    echo '<div class="card-body"><p class="note">Selecciona un ejercicio válido desde el <a href="index.php">índice del taller</a>.</p>';
    include __DIR__ . '/_footer.php';
    exit;
}

$ejercicio = $ejercicios[$num];
$titulo = $ejercicio['titulo'];
$funcion = $ejercicio['funcion'];
$descripcion = $ejercicio['descripcion'];
$prev = $num > 1 ? sprintf('ejercicio%02d.php', $num - 1) : null;
$next = $num < 20 ? sprintf('ejercicio%02d.php', $num + 1) : null;

include __DIR__ . '/_header.php';
echo '<div class="card-body">';

echo '<section class="section"><h2 class="section-title">Contexto</h2>'
    . '<p>' . h($ejercicio['Contexto']) . '</p></section>';

echo '<section class="section"><h2 class="section-title">Código PHP</h2>'
    . '<pre class="code-block">' . h($ejercicio['codigo']) . '</pre></section>';

echo '<section class="section"><h2 class="section-title">Resultado en el navegador</h2>'
    . '<div class="output-block">' . $ejercicio['ejecutar']() . '</div></section>';

echo '<section class="section"><h2 class="section-title">Función de la tabla</h2>'
    . '<table><thead><tr><th>Función</th><th>Para qué sirve</th><th>Ejercicio</th></tr></thead><tbody>'
    . '<tr><td><code>' . h($funcion) . '</code></td><td>' . h($ejercicio['uso'])
    . '</td><td>' . $num . '</td></tr>'
    . '</tbody></table></section>';

include __DIR__ . '/_footer.php';
