<?php

require_once __DIR__ . '/../src/observabilidad.php';

$directorio = sys_get_temp_dir() . '/inventario-test-' . bin2hex(random_bytes(6));
putenv('INVENTARIO_LOG_DIR=' . $directorio);
try {
    $primera = iniciarSolicitud();
    $segunda = iniciarSolicitud();
    if ($primera['id'] === $segunda['id']) {
        throw new RuntimeException('Los identificadores deben ser diferentes.');
    }
    registrarEtapa($primera, 'recepcion');
    registrarEvento($primera, 'INFO', 'Producto registrado correctamente');
    registrarEvento($segunda, 'WARNING', "Registro rechazado: cantidad invalida\nlinea inyectada");
    $lineas = file($directorio . '/eventos.log', FILE_IGNORE_NEW_LINES);
    if (count($lineas) !== 3
        || !str_contains($lineas[0], 'solicitud=' . $primera['id'])
        || !preg_match('/transcurrido_ms=\d+(\.\d+)?/', $lineas[0])
        || !str_contains($lineas[1], 'INFO')
        || !str_contains($lineas[2], 'WARNING | solicitud=' . $segunda['id'])) {
        throw new RuntimeException('El registro no conserva eventos, tiempos e identificadores.');
    }
    echo 'CORRECTO: etapas, tiempos, correlación y protección de líneas.' . PHP_EOL;
} finally {
    if (is_file($directorio . '/eventos.log')) {
        unlink($directorio . '/eventos.log');
    }
    if (is_dir($directorio)) {
        rmdir($directorio);
    }
    putenv('INVENTARIO_LOG_DIR');
}
