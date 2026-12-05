<?php

// Configuración del tiempo de duración de la sesión
ini_set('session.gc_maxlifetime', 7200);

// Configuración de las cookies de sesión
session_set_cookie_params([
    'lifetime' => 7200,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);

// Iniciar la sesión
session_start();

// Crear el carrito si todavía no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Registrar la última actividad del usuario
$_SESSION['ultima_actividad'] = time();



// Catálogo de productos disponibles
$productos = [
    1 => [
        'nombre' => 'Notebook HP',
        'precio' => 450000
    ],
    2 => [
        'nombre' => 'Mouse Gamer',
        'precio' => 25000
    ],
    3 => [
        'nombre' => 'Silla de Oficina',
        'precio' => 120000
    ],
    4 => [
        'nombre' => 'Audifonos Bluetooth',
        'precio' => 35000
    ]
];



// Agregar productos al carrito
if (isset($_POST['agregar'])) {

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($id !== false && $id !== null && isset($productos[$id])) {

        if (isset($_SESSION['carrito'][$id])) {

            $_SESSION['carrito'][$id]++;

        } else {

            $_SESSION['carrito'][$id] = 1;

        }
    }

    header("Location: carrito.php");
    exit;
}



// Eliminar productos del carrito
if (isset($_POST['eliminar'])) {

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($id !== false && $id !== null) {

        unset($_SESSION['carrito'][$id]);

    }

    header("Location: carrito.php");
    exit;
}



?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
    <link rel="stylesheet" href="carrito.css">
</head>

<body>

    <header>
        <h1>Tienda de Comercio Electrónico</h1>
        <p>Catálogo de productos</p>
    </header>

    <main>

        <section class="catalogo">

            <h2>Productos disponibles</h2>

            <div class="productos">

                <?php foreach ($productos as $id => $producto): ?>

                    <article class="producto">

                        <h3>
                            <?php echo htmlspecialchars($producto['nombre']); ?>
                        </h3>

                        <p>
                            Precio: $
                            <?php echo number_format($producto['precio'], 0, ',', '.'); ?>
                        </p>

                        <form method="POST" action="carrito.php">

                            <input
                                type="hidden"
                                name="id"
                                value="<?php echo $id; ?>"
                            >

                            <button type="submit" name="agregar">
                                Agregar al carrito
                            </button>

                        </form>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>



        <section class="carrito">

            <h2>Mi carrito de compras</h2>

            <?php if (empty($_SESSION['carrito'])): ?>

                <p>Tu carrito se encuentra vacío.</p>

            <?php else: ?>

                <?php $total = 0; ?>

                <?php foreach ($_SESSION['carrito'] as $id => $cantidad): ?>

                    <?php
                    if (!isset($productos[$id])) {
                        continue;
                    }

                    $producto = $productos[$id];
                    $subtotal = $producto['precio'] * $cantidad;
                    $total += $subtotal;
                    ?>

                    <article class="producto-carrito">

                        <h3>
                            <?php echo htmlspecialchars($producto['nombre']); ?>
                        </h3>

                        <p>
                            Cantidad: <?php echo $cantidad; ?>
                        </p>

                        <p>
                            Precio unitario: $
                            <?php echo number_format($producto['precio'], 0, ',', '.'); ?>
                        </p>

                        <p>
                            Subtotal: $
                            <?php echo number_format($subtotal, 0, ',', '.'); ?>
                        </p>

                        <form method="POST" action="carrito.php">

                            <input
                                type="hidden"
                                name="id"
                                value="<?php echo $id; ?>"
                            >

                            <button type="submit" name="eliminar">
                                Eliminar producto
                            </button>

                        </form>

                    </article>

                <?php endforeach; ?>

                <h3 class="total">
                    Total de la compra: $
                    <?php echo number_format($total, 0, ',', '.'); ?>
                </h3>

            <?php endif; ?>

        </section>

    </main>

</body>
</html>