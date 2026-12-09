<?php

require_once __DIR__ . '/config/conexion.php';

$consulta = $conexion->query(
    'SELECT id, nombre, cantidad, precio, fecharegistro
     FROM productos
     ORDER BY id ASC'
);

$productos = $consulta->fetchAll(PDO::FETCH_ASSOC);

$estado = $_GET['estado'] ?? '';

if (!is_string($estado)) {
    $estado = '';
}

$mensajes = [
    'guardado' => [
        'correcto',
        'Producto registrado correctamente.'
    ],
    'actualizado' => [
        'correcto',
        'Producto actualizado correctamente.'
    ],
    'eliminado' => [
        'correcto',
        'Producto eliminado correctamente.'
    ],
    'incompleto' => [
        'error',
        'Debe completar todos los campos.'
    ],
    'nombre_invalido' => [
        'error',
        'El nombre debe tener entre 3 y 50 caracteres.'
    ],
    'cantidad_invalida' => [
        'error',
        'La cantidad debe ser un entero mayor o igual a cero.'
    ],
    'precio_invalido' => [
        'error',
        'El precio debe estar entre 0 y 99999999.99, con máximo dos decimales.'
    ],
    'error_eliminar' => [
        'error',
        'No se pudo eliminar el producto.'
    ]
];

function escapar($valor): string
{
    return htmlspecialchars(
        (string) $valor,
        ENT_QUOTES,
        'UTF-8'
    );
}

$versionCss = filemtime(__DIR__ . '/css/estilos.css');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Inventario de productos</title>

    <link
        rel="stylesheet"
        href="css/estilos.css?v=<?php echo $versionCss; ?>">
</head>

<body>
    <header class="encabezado">
        <div class="contenido-encabezado">
            <p class="etiqueta">GPDS</p>
            <h1>Inventario de productos</h1>

            <p>
                Administre sus productos, existencias y precios
                desde un mismo lugar.
            </p>
        </div>
    </header>

    <main class="contenedor">
        <section class="tarjeta formulario">
            <h2>Registrar producto</h2>

            <p class="descripcion">
                Complete los datos para agregar un producto al inventario.
            </p>

            <?php if (isset($mensajes[$estado])): ?>
                <div
                    class="mensaje <?php
                        echo escapar($mensajes[$estado][0]);
                    ?>"
                    role="status">

                    <?php echo escapar($mensajes[$estado][1]); ?>
                </div>
            <?php endif; ?>

            <form action="guardar.php" method="POST">
                <div class="campo">
                    <label for="nombre">
                        Nombre del producto
                    </label>

                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        minlength="3"
                        maxlength="50"
                        placeholder="Ejemplo: Café"
                        required>
                </div>

                <div class="campo">
                    <label for="cantidad">
                        Cantidad disponible
                    </label>

                    <input
                        type="number"
                        id="cantidad"
                        name="cantidad"
                        min="0"
                        step="1"
                        placeholder="Ejemplo: 10"
                        required>
                </div>

                <div class="campo">
                    <label for="precio">
                        Precio unitario ($)
                    </label>

                    <input
                        type="number"
                        id="precio"
                        name="precio"
                        min="0"
                        max="99999999.99"
                        step="0.01"
                        placeholder="Ejemplo: 19.90"
                        aria-describedby="ayuda-precio"
                        required>

                    <small id="ayuda-precio" class="ayuda">
                        Utilice como máximo dos decimales.
                    </small>
                </div>

                <button
                    type="submit"
                    class="btn btn-principal">
                    Registrar producto
                </button>
            </form>
        </section>

        <section class="tarjeta listado">
            <div class="titulo-listado">
                <div>
                    <h2>Productos registrados</h2>

                    <p class="descripcion">
                        Total:
                        <?php echo count($productos); ?>
                        productos
                    </p>
                </div>
            </div>

            <div
                class="tabla-contenedor"
                role="region"
                aria-label="Listado de productos"
                tabindex="0">

                <table>
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Producto</th>
                            <th scope="col" class="numero">
                                Cantidad
                            </th>
                            <th scope="col" class="numero">
                                Precio unitario
                            </th>
                            <th scope="col">Estado</th>
                            <th scope="col">Fecha</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (count($productos) === 0): ?>
                            <tr>
                                <td colspan="7" class="sin-registros">
                                    Todavía no hay productos.
                                    Registre el primero utilizando
                                    el formulario.
                                </td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($productos as $producto): ?>
                            <tr>
                                <td>
                                    <?php echo escapar($producto['id']); ?>
                                </td>

                                <td class="nombre-producto">
                                    <?php
                                    echo escapar($producto['nombre']);
                                    ?>
                                </td>

                                <td class="numero">
                                    <?php
                                    echo escapar($producto['cantidad']);
                                    ?>
                                </td>

                                <td class="numero precio">
                                    $<?php
                                    echo escapar($producto['precio']);
                                    ?>
                                </td>

                                <td>
                                    <?php if ((int) $producto['cantidad'] > 0): ?>
                                        <span class="estado disponible">
                                            Disponible
                                        </span>
                                    <?php else: ?>
                                        <span class="estado agotado">
                                            Sin existencia
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php
                                    echo escapar($producto['fecharegistro']);
                                    ?>
                                </td>

                                <td>
                                    <div class="acciones-tabla">
                                        <a
                                            class="btn-editar"
                                            href="editar.php?id=<?php
                                                echo escapar($producto['id']);
                                            ?>">
                                            Editar
                                        </a>

                                        <form
                                            action="eliminar.php"
                                            method="POST"
                                            onsubmit="return confirm('¿Seguro que deseas eliminar este producto?');">

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?php
                                                    echo escapar($producto['id']);
                                                ?>">

                                            <button
                                                type="submit"
                                                class="btn-eliminar">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer>
        GPDS - Sistema de inventario
    </footer>
</body>
</html>