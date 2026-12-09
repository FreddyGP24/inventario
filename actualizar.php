<?php

require_once __DIR__ . '/src/validaciones.php';
require_once __DIR__ . '/src/observabilidad.php';

$solicitud = iniciarSolicitud();

header('X-Request-ID: ' . $solicitud['id']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

registrarEtapa($solicitud, 'recepcion_actualizacion');

$id = $_POST['id'] ?? '';

if (
    !is_string($id)
    || filter_var(
        $id,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    ) === false
) {
    registrarEvento(
        $solicitud,
        'WARNING',
        'Actualizacion rechazada: identificador invalido'
    );

    header('Location: index.php');
    exit;
}

$id = (int) $id;

function rechazarActualizacion(
    array $solicitud,
    int $id,
    string $error,
    string $mensaje
): void {
    registrarEvento($solicitud, 'WARNING', $mensaje);

    header(
        'Location: editar.php?id='
        . $id
        . '&error='
        . rawurlencode($error)
    );

    exit;
}

$nombre = $_POST['nombre'] ?? '';
$cantidad = $_POST['cantidad'] ?? '';
$precio = $_POST['precio'] ?? '';

if (
    !is_string($nombre)
    || !is_string($cantidad)
    || !is_string($precio)
) {
    rechazarActualizacion(
        $solicitud,
        $id,
        'incompleto',
        'Actualizacion rechazada: tipo de datos invalido'
    );
}

$nombre = trim($nombre);
$cantidad = trim($cantidad);
$precio = trim($precio);

if ($nombre === '' || $cantidad === '' || $precio === '') {
    rechazarActualizacion(
        $solicitud,
        $id,
        'incompleto',
        'Actualizacion rechazada: campos incompletos'
    );
}

if (!validarNombreProducto($nombre)) {
    rechazarActualizacion(
        $solicitud,
        $id,
        'nombre',
        'Actualizacion rechazada: nombre invalido'
    );
}

if (!validarCantidadProducto($cantidad)) {
    rechazarActualizacion(
        $solicitud,
        $id,
        'cantidad',
        'Actualizacion rechazada: cantidad invalida'
    );
}

if (!validarPrecioProducto($precio)) {
    rechazarActualizacion(
        $solicitud,
        $id,
        'precio',
        'Actualizacion rechazada: precio invalido'
    );
}

registrarEtapa(
    $solicitud,
    'validacion_actualizacion_correcta'
);

$conexion = null;

try {
    require __DIR__ . '/config/conexion.php';

    $conexion->beginTransaction();

    // Comprueba que el producto siga existiendo.
    $buscar = $conexion->prepare(
        'SELECT id
         FROM productos
         WHERE id = :id
         FOR UPDATE'
    );

    $buscar->execute(['id' => $id]);

    if ($buscar->fetchColumn() === false) {
        $conexion->rollBack();

        registrarEvento(
            $solicitud,
            'WARNING',
            'Actualizacion rechazada: producto inexistente'
        );

        header('Location: index.php');
        exit;
    }

    $consulta = $conexion->prepare(
        'UPDATE productos
         SET nombre = :nombre,
             cantidad = :cantidad,
             precio = :precio
         WHERE id = :id'
    );

    registrarEtapa($solicitud, 'inicio_actualizacion');

    $consulta->execute([
        'nombre' => $nombre,
        'cantidad' => (int) $cantidad,
        'precio' => $precio,
        'id' => $id
    ]);

    $conexion->commit();

    registrarEtapa($solicitud, 'fin_actualizacion');

    registrarEvento(
        $solicitud,
        'INFO',
        'Producto actualizado correctamente'
    );
} catch (Throwable $error) {
    if (
        $conexion instanceof PDO
        && $conexion->inTransaction()
    ) {
        $conexion->rollBack();
    }

    registrarEvento(
        $solicitud,
        'ERROR',
        'No fue posible actualizar el producto'
    );

    header(
        'Location: editar.php?id='
        . $id
        . '&error=guardar'
    );

    exit;
}

registrarEtapa(
    $solicitud,
    'envio_redireccion_actualizacion'
);

header('Location: index.php?estado=actualizado');
exit;