<?php

require_once __DIR__ . '/config/conexion.php';

$id = $_GET['id'] ?? '';

if (
    !is_string($id)
    || filter_var(
        $id,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    ) === false
) {
    header('Location: index.php');
    exit;
}

$consulta = $conexion->prepare(
    'SELECT id, nombre, cantidad, precio, fecharegistro
     FROM productos
     WHERE id = :id'
);

$consulta->execute(['id' => (int) $id]);

$producto = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    header('Location: index.php');
    exit;
}

$error = $_GET['error'] ?? '';

if (!is_string($error)) {
    $error = '';
}

$mensajes = [
    'incompleto' => 'Complete todos los campos.',
    'nombre' => 'El nombre debe tener entre 3 y 50 caracteres.',
    'cantidad' => 'La cantidad debe ser un entero mayor o igual a cero.',
    'precio' => 'El precio debe estar entre 0 y 99999999.99, con máximo dos decimales.',
    'guardar' => 'No fue posible guardar los cambios. Inténtelo nuevamente.'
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

    <title>Editar producto - Inventario</title>

    <link
        rel="stylesheet"
        href="css/estilos.css?v=<?php echo $versionCss; ?>">
</head>

<body>
    <header class="encabezado">
        <div class="contenido-encabezado">
            <p class="etiqueta">GPDS</p>
            <h1>Editar producto</h1>

            <p>
                Actualice el nombre, las existencias
                y el precio unitario.
            </p>
        </div>
    </header>

    <main class="contenedor contenedor-edicion">
        <section class="tarjeta formulario">
            <a class="enlace-volver" href="index.php">
                &larr; Volver al inventario
            </a>

            <h2>Información del producto</h2>

            <p class="descripcion">
                Revise los datos antes de guardar los cambios.
            </p>

            <?php if (isset($mensajes[$error])): ?>
                <div class="mensaje error" role="alert">
                    <?php echo escapar($mensajes[$error]); ?>
                </div>
            <?php endif; ?>

            <form action="actualizar.php" method="POST">
                <input
                    type="hidden"
                    name="id"
                    value="<?php echo escapar($producto['id']); ?>">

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
                        value="<?php
                            echo escapar($producto['nombre']);
                        ?>"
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
                        value="<?php
                            echo escapar($producto['cantidad']);
                        ?>"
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
                        value="<?php
                            echo escapar($producto['precio']);
                        ?>"
                        aria-describedby="ayuda-precio"
                        required>

                    <small id="ayuda-precio" class="ayuda">
                        Utilice como máximo dos decimales.
                    </small>
                </div>

                <div class="acciones-formulario">
                    <button
                        type="submit"
                        class="btn btn-principal">
                        Guardar cambios
                    </button>

                    <a
                        class="btn-secundario"
                        href="index.php">
                        Cancelar
                    </a>
                </div>
            </form>
        </section>

        <aside class="tarjeta resumen">
            <p class="etiqueta-resumen">
                Producto #<?php echo escapar($producto['id']); ?>
            </p>

            <h2>
                <?php echo escapar($producto['nombre']); ?>
            </h2>

            <p class="descripcion">
                Información actualmente guardada.
            </p>

            <dl class="detalle-producto">
                <div>
                    <dt>Precio unitario</dt>

                    <dd class="precio-destacado">
                        $<?php echo escapar($producto['precio']); ?>
                    </dd>
                </div>

                <div>
                    <dt>Existencias</dt>

                    <dd>
                        <?php echo escapar($producto['cantidad']); ?>
                        unidades
                    </dd>
                </div>

                <div>
                    <dt>Estado</dt>

                    <dd>
                        <?php if ((int) $producto['cantidad'] > 0): ?>
                            <span class="estado disponible">
                                Disponible
                            </span>
                        <?php else: ?>
                            <span class="estado agotado">
                                Sin existencia
                            </span>
                        <?php endif; ?>
                    </dd>
                </div>

                <div>
                    <dt>Fecha de registro</dt>

                    <dd>
                        <?php
                        echo escapar($producto['fecharegistro']);
                        ?>
                    </dd>
                </div>
            </dl>

            <p class="nota">
                Los cambios se aplicarán cuando pulse
                “Guardar cambios”.
            </p>
        </aside>
    </main>

    <footer>
        GPDS - Sistema de inventario
    </footer>
</body>
</html>     