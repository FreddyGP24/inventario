<?php

require_once __DIR__ . '/src/observabilidad.php';
require_once __DIR__ . '/src/validaciones.php';

$solicitud = iniciarSolicitud();

header('X-Request-ID: ' . $solicitud['id']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

registrarEtapa($solicitud, 'recepcion');

$nombre = $_POST['nombre'] ?? '';
$cantidad = $_POST['cantidad'] ?? '';
$precio = $_POST['precio'] ?? '';

if (
    !is_string($nombre)
    || !is_string($cantidad)
    || !is_string($precio)
) {
    registrarEvento(
        $solicitud,
        'WARNING',
        'Registro rechazado: Estos tipos de datos no son válidos'
    );

    header('Location: index.php?estado=incompleto');
    exit;
}

$nombre = trim($nombre);
$cantidad = trim($cantidad);
$precio = trim($precio);

if ($nombre === '' || $cantidad === '' || $precio === '') {
    registrarEvento(
        $solicitud,
        'WARNING',
        'Registro rechazado: Los campos estan incompletos'
    );

    header('Location: index.php?estado=incompleto');
    exit;
}

if (!validarNombreProducto($nombre)) {
    registrarEvento(
        $solicitud,
        'WARNING',
        'Registro rechazado: nombre invalido'
    );

    header('Location: index.php?estado=nombre_invalido');
    exit;
}

if (!validarCantidadProducto($cantidad)) {
    registrarEvento(
        $solicitud,
        'WARNING',
        'Registro rechazado: cantidad invalida'
    );

    header('Location: index.php?estado=cantidad_invalida');
    exit;
}

if (!validarPrecioProducto($precio)) {
    registrarEvento(
        $solicitud,
        'WARNING',
        'Registro rechazado: precio invalido'
    );

    header('Location: index.php?estado=precio_invalido');
    exit;
}

registrarEtapa($solicitud, 'validacion_correcta');

try {
    require_once __DIR__ . '/config/conexion.php';

    $sentencia = $conexion->prepare(
        'INSERT INTO productos (nombre, cantidad, precio)
         VALUES (:nombre, :cantidad, :precio)'
    );

    registrarEtapa($solicitud, 'inicio_insercion');

    $sentencia->execute([
        'nombre' => $nombre,
        'cantidad' => (int) $cantidad,
        'precio' => $precio
    ]);

    registrarEtapa($solicitud, 'fin_insercion');

    registrarEvento(
        $solicitud,
        'INFO',
        'Producto registrado correctamente'
    );
} catch (Throwable $error) {
    registrarEvento(
        $solicitud,
        'ERROR',
        'No fue posible guardar el producto'
    );

    http_response_code(500);

    echo 'No fue posible guardar el producto. Referencia: '
        . $solicitud['id'];

    exit;
}

registrarEtapa($solicitud, 'envio_redireccion');

header('Location: index.php?estado=guardado');
exit;