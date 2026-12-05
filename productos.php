
<?php
require_once "conexion.php";

$mensaje = "";

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $descripcion = trim($_POST["descripcion"]);
    $precio = $_POST["precio"];
    $stock = $_POST["stock"];


    // Validaciones PHP
    $precioValido = filter_var($precio, FILTER_VALIDATE_FLOAT);
    $stockValido = filter_var($stock, FILTER_VALIDATE_INT);

    if (
        $nombre === "" ||
        $precioValido === false ||
        $precioValido <= 0 ||
        $stockValido === false ||
        $stockValido < 0
    ) {
        $mensaje = "Error: revisa los datos ingresados.";
    } else {

        $precio = (float) $precioValido;
        $stock = (int) $stockValido;

        $sql = "INSERT INTO PRODUCTO
                (nombre, descripcion, precio, stock)
                VALUES (?, ?, ?, ?)";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param(
            "ssdi",
            $nombre,
            $descripcion,
            $precio,
            $stock
        );

       if ($stmt->execute()) {
            header("Location: productos.php?registro=ok");
            exit;
        } else {
            $mensaje = "Error al registrar el producto.";
        }

        $stmt->close();
    }
}

// Consultar productos
$resultado = $conexion->query(
    "SELECT * FROM PRODUCTO ORDER BY id_producto DESC"
);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de productos</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 30px;
        }

        .contenedor {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        input, textarea, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            box-sizing: border-box;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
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
            padding: 10px;
            background: #e0f2fe;
            margin: 10px 0;
        }
    </style>
</head>

<body>

<?php include_once "menu.php"; ?>

<div class="contenedor">

    <h1>Registro de productos</h1>

    <?php if ($mensaje != ""): ?>
        <p class="mensaje">
            <?= htmlspecialchars($mensaje) ?>
        </p>
    <?php endif; ?>

    <form method="POST" onsubmit="return validarFormulario()">

        <label>Nombre del producto:</label>
        <input type="text" id="nombre" name="nombre" required>

        <label>Descripción:</label>
        <textarea id="descripcion" name="descripcion"></textarea>

        <label>Precio:</label>
        <input type="number" id="precio" name="precio"
               min="0.01" step="0.01" required>

        <label>Stock:</label>
        <input type="number" id="stock" name="stock"
               min="0" step="1" required>

        <button type="submit">Registrar producto</button>

    </form>

    <h2>Productos registrados</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
        </tr>

        <?php while ($producto = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= $producto["id_producto"] ?></td>
            <td><?= htmlspecialchars($producto["nombre"]) ?></td>
            <td>$<?= number_format($producto["precio"], 0, ",", ".") ?></td>
            <td><?= $producto["stock"] ?></td>
        </tr>
        <?php endwhile; ?>

    </table>

</div>

<script>
function validarFormulario() {

    const nombre = document.getElementById("nombre").value.trim();
    const precio = parseFloat(document.getElementById("precio").value);
    const stock = document.getElementById("stock").value;

    if (nombre === "") {
        alert("Debes ingresar el nombre del producto.");
        return false;
    }

    if (!Number.isFinite(precio) || precio <= 0) {
        alert("El precio debe ser mayor que cero.");
        return false;
    }

    if (stock === "" || !Number.isInteger(Number(stock)) || Number(stock) < 0) {
        alert("El stock debe ser un número entero igual o mayor que cero.");
        return false;
    }

    return true;
}
</script>

</body>
</html>
