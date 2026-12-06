
<?php
require_once "conexion.php";

$mensaje = "";

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_cliente = filter_var($_POST["id_cliente"], FILTER_VALIDATE_INT);
    $id_producto = filter_var($_POST["id_producto"], FILTER_VALIDATE_INT);
    $cantidad = filter_var($_POST["cantidad"], FILTER_VALIDATE_INT);

    // Validaciones PHP
    if ($id_cliente === false || $id_cliente <= 0) {
        $mensaje = "Error: selecciona un cliente válido.";

    } elseif ($id_producto === false || $id_producto <= 0) {
        $mensaje = "Error: selecciona un producto válido.";

    } elseif ($cantidad === false || $cantidad <= 0) {
        $mensaje = "Error: ingresa una cantidad válida mayor que cero.";

    } else {
        try {

            // Iniciar transacción
            $conexion->begin_transaction();

            // Consultar precio y stock del producto
            $sqlProducto = "SELECT precio, stock
                            FROM PRODUCTO
                            WHERE id_producto = ?
                            FOR UPDATE";

            $stmtProducto = $conexion->prepare($sqlProducto);
            $stmtProducto->bind_param("i", $id_producto);
            $stmtProducto->execute();

            $producto = $stmtProducto->get_result()->fetch_assoc();
            $stmtProducto->close();

            if (!$producto) {
                throw new Exception("El producto seleccionado no existe.");
            }

            // Verificar stock disponible
            if ($cantidad > $producto["stock"]) {
                throw new Exception("No hay suficiente stock disponible.");
            }

            // Calcular total de la compra
            $total = $producto["precio"] * $cantidad;

            // Registrar compra
            $sqlCompra = "INSERT INTO COMPRA
                          (cantidad, total, id_producto, id_cliente)
                          VALUES (?, ?, ?, ?)";

            $stmtCompra = $conexion->prepare($sqlCompra);

            $stmtCompra->bind_param(
                "idii",
                $cantidad,
                $total,
                $id_producto,
                $id_cliente
            );

            if (!$stmtCompra->execute()) {
                throw new Exception("Error al registrar la compra.");
            }

            $stmtCompra->close();

            // Descontar unidades del stock
            $sqlStock = "UPDATE PRODUCTO
                         SET stock = stock - ?
                         WHERE id_producto = ?";

            $stmtStock = $conexion->prepare($sqlStock);
            $stmtStock->bind_param("ii", $cantidad, $id_producto);

            if (!$stmtStock->execute()) {
                throw new Exception("Error al actualizar el stock.");
            }

            $stmtStock->close();

            // Confirmar operaciones
            $conexion->commit();

            header("Location: compras.php?registro=ok");
            exit;

        } catch (Exception $e) {

            // Revertir operaciones si ocurre un error
            $conexion->rollback();

            $mensaje = $e->getMessage();
        }
    }
}

// Mensaje de registro exitoso
if (isset($_GET["registro"]) && $_GET["registro"] == "ok") {
    $mensaje = "Compra registrada correctamente.";
}

// Consultar clientes
$clientes = $conexion->query(
    "SELECT id_cliente, nombre
     FROM CLIENTE
     ORDER BY nombre ASC"
);

// Consultar productos
$productos = $conexion->query(
    "SELECT id_producto, nombre, precio, stock
     FROM PRODUCTO
     ORDER BY nombre ASC"
);

// Consultar compras registradas
$resultado = $conexion->query(
    "SELECT C.id_compra, C.cantidad, C.total, C.fecha,
            CL.nombre AS cliente,
            P.nombre AS producto
     FROM COMPRA C
     INNER JOIN CLIENTE CL
        ON C.id_cliente = CL.id_cliente
     INNER JOIN PRODUCTO P
        ON C.id_producto = P.id_producto
     ORDER BY C.id_compra DESC"
);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registro de compras</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 30px;
        }

        .contenedor {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1, h2 {
            color: #111;
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #2563eb;
            color: white;
        }

        .mensaje {
            background: #e0f2fe;
            padding: 12px;
            margin-bottom: 15px;
        }

        .error {
            background: #fee2e2;
        }
    </style>
</head>

<body>

<?php include_once "menu.php"; ?>

<div class="contenedor">

    <h1>Registro de compras</h1>

    <?php if ($mensaje != ""): ?>
        <div class="mensaje <?= strpos($mensaje, "Error") === 0 || strpos($mensaje, "No hay") === 0 ? "error" : "" ?>">
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Cliente:</label>
        <select name="id_cliente">
            <option value="">Seleccionar cliente</option>

            <?php while ($cliente = $clientes->fetch_assoc()): ?>
                <option value="<?= $cliente["id_cliente"] ?>">
                    <?= htmlspecialchars($cliente["nombre"]) ?>
                </option>
            <?php endwhile; ?>

        </select>

        <label>Producto:</label>
        <select name="id_producto">
            <option value="">Seleccionar producto</option>

            <?php while ($producto = $productos->fetch_assoc()): ?>
                <option value="<?= $producto["id_producto"] ?>">
                    <?= htmlspecialchars($producto["nombre"]) ?>
                    - $<?= number_format($producto["precio"], 0, ",", ".") ?>
                    (Stock: <?= $producto["stock"] ?>)
                </option>
            <?php endwhile; ?>

        </select>

        <label>Cantidad:</label>
        <input
            type="number"
            name="cantidad"
            
        >

        <button type="submit">Registrar compra</button>

    </form>

    <h2>Compras registradas</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Total</th>
            <th>Fecha</th>
        </tr>

        <?php while ($compra = $resultado->fetch_assoc()): ?>

            <tr>
                <td><?= $compra["id_compra"] ?></td>
                <td><?= htmlspecialchars($compra["cliente"]) ?></td>
                <td><?= htmlspecialchars($compra["producto"]) ?></td>
                <td><?= $compra["cantidad"] ?></td>
                <td>$<?= number_format($compra["total"], 0, ",", ".") ?></td>
                <td><?= htmlspecialchars($compra["fecha"]) ?></td>
            </tr>

        <?php endwhile; ?>

    </table>

</div>

</body>
</html>
