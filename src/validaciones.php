<?php

function validarNombreProducto(string $nombre): bool
{
    $nombre = trim($nombre);

    return mb_strlen($nombre, 'UTF-8') >= 3
        && mb_strlen($nombre, 'UTF-8') <= 50;
}

function validarCantidadProducto($cantidad): bool
{
    if (!is_int($cantidad) && !is_string($cantidad)) {
        return false;
    }

    return filter_var(
        $cantidad,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0]]
    ) !== false;
}

function validarPrecioProducto($precio): bool
{
    if (!is_string($precio)) {
        return false;
    }


    return preg_match(
        '/\A(?:0|[1-9][0-9]{0,7})(?:\.[0-9]{1,2})?\z/',
        $precio
    ) === 1;
}