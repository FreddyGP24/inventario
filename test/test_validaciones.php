<?php

require_once __DIR__ . '/../src/validaciones.php';

$casos = [
    [
        'Nombre válido',
        'validarNombreProducto',
        'Teclado',
        true
    ],
    [
        'Nombre vacío',
        'validarNombreProducto',
        '',
        false
    ],
    [
        'Nombre con espacios',
        'validarNombreProducto',
        '   ',
        false
    ],
    [
        'Nombre demasiado largo',
        'validarNombreProducto',
        str_repeat('a', 51),
        false
    ],
    [
        'Cantidad positiva',
        'validarCantidadProducto',
        '5',
        true
    ],
    [
        'Cantidad cero',
        'validarCantidadProducto',
        '0',
        true
    ],
    [
        'Cantidad negativa',
        'validarCantidadProducto',
        '-1',
        false
    ],
    [
        'Cantidad con decimales',
        'validarCantidadProducto',
        '1.5',
        false
    ],
    [
        'Precio con dos decimales',
        'validarPrecioProducto',
        '19.90',
        true
    ],
    [
        'Precio cero',
        'validarPrecioProducto',
        '0',
        true
    ],
    [
        'Precio máximo permitido',
        'validarPrecioProducto',
        '99999999.99',
        true
    ],
    [
        'Precio negativo',
        'validarPrecioProducto',
        '-1',
        false
    ],
    [
        'Precio con tres decimales',
        'validarPrecioProducto',
        '12.345',
        false
    ],
    [
        'Precio con letras',
        'validarPrecioProducto',
        'abc',
        false
    ],
    [
        'Precio vacío',
        'validarPrecioProducto',
        '',
        false
    ],
    [
        'Precio fuera de rango',
        'validarPrecioProducto',
        '100000000.00',
        false
    ]
];

$correctas = 0;
$fallidas = 0;

foreach ($casos as [$descripcion, $funcion, $entrada, $esperado]) {
    $obtenido = $funcion($entrada);

    if ($obtenido === $esperado) {
        echo "OK: $descripcion" . PHP_EOL;
        $correctas++;
    } else {
        echo "FAIL: $descripcion" . PHP_EOL;

        echo 'Esperado: '
            . var_export($esperado, true)
            . PHP_EOL;

        echo 'Obtenido: '
            . var_export($obtenido, true)
            . PHP_EOL;

        $fallidas++;
    }
}

echo PHP_EOL;
echo 'Total: ' . count($casos) . PHP_EOL;
echo "Correctas: $correctas" . PHP_EOL;
echo "Fallidas: $fallidas" . PHP_EOL;

exit($fallidas > 0 ? 1 : 0);