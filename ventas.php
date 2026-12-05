
<?php
require_once "conexion.php";

// Resumen general de ventas
$resumen = $conexion->query(
    "SELECT
        COUNT(*) AS total_compras,
        COALESCE(SUM(total), 0) AS ventas_totales,
        COALESCE(SUM(cantidad), 0) AS unidades_vendidas
     FROM COMPRA"
);

$datosResumen = $resumen->fetch_assoc();

// Ventas por cliente
$ventasClientes = $conexion->query(
    "SELECT
        CL.id_cliente,
        CL.nombre,
        COUNT(C.id_compra) AS compras_realizadas,
        COALESCE(SUM(C.total), 0) AS total_gastado
     FROM CLIENTE CL
     INNER JOIN COMPRA C
        ON CL.id_cliente = C.id_cliente
     GROUP BY CL.id_cliente, CL.nombre
     ORDER BY total_gastado DESC"
);

// Clientes con más de dos compras
$clientesMasDeDos = $conexion->query(
    "SELECT
        CL.id_cliente,
        CL.nombre,
        COUNT(C.id_compra) AS compras_realizadas
     FROM CLIENTE CL
     INNER JOIN COMPRA C
        ON CL.id_cliente = C.id_cliente
     GROUP BY CL.id_cliente, CL.nombre
     HAVING COUNT(C.id_compra) > 2
     ORDER BY compras_realizadas DESC"
);

// Ventas por producto
$ventasProductos = $conexion->query(
    "SELECT
        P.id_producto,
        P.nombre,
        SUM(C.cantidad) AS unidades_vendidas,
        SUM(C.total) AS total_generado
     FROM PRODUCTO P
     INNER JOIN COMPRA C
        ON P.id_producto = C.id_producto
     GROUP BY P.id_producto, P.nombre
     ORDER BY unidades_vendidas DESC"
);

// Detalle de todas las compras
$detalleVentas = $conexion->query(
    "SELECT
        C.id_compra,
        CL.nombre AS cliente,
        P.nombre AS producto,
        C.cantidad,
        C.total,
        C.fecha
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

    <title>Panel de ventas</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 30px;
        }

        .contenedor {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1, h2 {
            color: #111;
        }

        .resumen {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 25px 0;
        }

        .tarjeta {
            background: #2563eb;
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }

        .tarjeta h3 {
            margin: 0 0 12px;
            font-size: 16px;
        }

        .tarjeta p {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-bottom: 30px;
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

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        .sin-datos {
            padding: 15px;
            background: #f2f2f2;
            text-align: center;
        }

        @media (max-width: 700px) {
            .resumen {
                grid-template-columns: 1fr;
            }

            .contenedor {
                overflow-x: auto;
            }

            table {
                min-width: 650px;
            }
        }
    </style>
</head>

<body>

<?php include_once "menu.php"; ?>

<div class="contenedor">

    <h1>Panel de ventas</h1>

    <h2>Resumen general</h2>

    <div class="resumen">

        <div class="tarjeta">
            <h3>Ventas totales</h3>
            <p>
                $<?= number_format($datosResumen["ventas_totales"], 0, ",", ".") ?>
            </p>
        </div>

        <div class="tarjeta">
            <h3>Compras realizadas</h3>
            <p>
                <?= $datosResumen["total_compras"] ?>
            </p>
        </div>

        <div class="tarjeta">
            <h3>Unidades vendidas</h3>
            <p>
                <?= $datosResumen["unidades_vendidas"] ?>
            </p>
        </div>

    </div>

    <h2>Ventas por cliente</h2>

    <table>
        <tr>
            <th>ID cliente</th>
            <th>Nombre</th>
            <th>Compras realizadas</th>
            <th>Total gastado</th>
        </tr>

        <?php if ($ventasClientes->num_rows > 0): ?>

            <?php while ($cliente = $ventasClientes->fetch_assoc()): ?>

                <tr>
                    <td><?= $cliente["id_cliente"] ?></td>
                    <td><?= htmlspecialchars($cliente["nombre"]) ?></td>
                    <td><?= $cliente["compras_realizadas"] ?></td>
                    <td>
                        $<?= number_format($cliente["total_gastado"], 0, ",", ".") ?>
                    </td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="4" class="sin-datos">
                    No hay ventas registradas.
                </td>
            </tr>

        <?php endif; ?>

    </table>

    <h2>Clientes con más de dos compras</h2>

    <table>
        <tr>
            <th>ID cliente</th>
            <th>Nombre</th>
            <th>Compras realizadas</th>
        </tr>

        <?php if ($clientesMasDeDos->num_rows > 0): ?>

            <?php while ($cliente = $clientesMasDeDos->fetch_assoc()): ?>

                <tr>
                    <td><?= $cliente["id_cliente"] ?></td>
                    <td><?= htmlspecialchars($cliente["nombre"]) ?></td>
                    <td><?= $cliente["compras_realizadas"] ?></td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="3" class="sin-datos">
                    No hay clientes con más de dos compras.
                </td>
            </tr>

        <?php endif; ?>

    </table>

    <h2>Ventas por producto</h2>

    <table>
        <tr>
            <th>ID producto</th>
            <th>Producto</th>
            <th>Unidades vendidas</th>
            <th>Total generado</th>
        </tr>

        <?php if ($ventasProductos->num_rows > 0): ?>

            <?php while ($producto = $ventasProductos->fetch_assoc()): ?>

                <tr>
                    <td><?= $producto["id_producto"] ?></td>
                    <td><?= htmlspecialchars($producto["nombre"]) ?></td>
                    <td><?= $producto["unidades_vendidas"] ?></td>
                    <td>
                        $<?= number_format($producto["total_generado"], 0, ",", ".") ?>
                    </td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="4" class="sin-datos">
                    No hay productos vendidos.
                </td>
            </tr>

        <?php endif; ?>

    </table>

    <h2>Detalle de compras</h2>

    <table>
        <tr>
            <th>ID compra</th>
            <th>Cliente</th>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Total</th>
            <th>Fecha</th>
        </tr>

        <?php if ($detalleVentas->num_rows > 0): ?>

            <?php while ($compra = $detalleVentas->fetch_assoc()): ?>

                <tr>
                    <td><?= $compra["id_compra"] ?></td>
                    <td><?= htmlspecialchars($compra["cliente"]) ?></td>
                    <td><?= htmlspecialchars($compra["producto"]) ?></td>
                    <td><?= $compra["cantidad"] ?></td>
                    <td>
                        $<?= number_format($compra["total"], 0, ",", ".") ?>
                    </td>
                    <td><?= htmlspecialchars($compra["fecha"]) ?></td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="6" class="sin-datos">
                    No hay compras registradas.
                </td>
            </tr>

        <?php endif; ?>

    </table>

</div>

</body>
</html>
