<?php

function iniciarSolicitud(): array
{
    return ['id' => bin2hex(random_bytes(8)), 'inicio' => microtime(true)];
}

function registrarEvento(array $solicitud, string $nivel, string $mensaje): void
{
    // Fuera de la carpeta pública; INVENTARIO_LOG_DIR permite elegir otra ruta.
    $directorio = getenv('INVENTARIO_LOG_DIR') ?: sys_get_temp_dir() . '/inventario-logs';
    $linea = date('c') . ' | ' . $nivel . ' | solicitud=' . $solicitud['id']
        . ' | ' . str_replace(["\r", "\n"], ' ', $mensaje) . PHP_EOL;
    if (!is_dir($directorio) && !@mkdir($directorio, 0700, true) && !is_dir($directorio)) {
        error_log('Inventario: no se pudo crear el directorio de registros.');
        return;
    }
    if (@file_put_contents($directorio . '/eventos.log', $linea, FILE_APPEND | LOCK_EX) === false) {
        error_log('Inventario: no se pudo escribir el registro.');
    }
}

function registrarEtapa(array $solicitud, string $etapa): void
{
    $milisegundos = round((microtime(true) - $solicitud['inicio']) * 1000, 2);
    registrarEvento($solicitud, 'TRACE', "etapa=$etapa transcurrido_ms=$milisegundos");
}
