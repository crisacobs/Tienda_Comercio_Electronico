
<?php
require_once "conexion.php";

$mensaje = "";

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $email = trim($_POST["email"]);
    $direccion = trim($_POST["direccion"]);

    // Validaciones PHP
    if (
        $nombre === "" ||
        $email === "" ||
        $direccion === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        $mensaje = "Error: revisa los datos ingresados.";
    } else {

        $sql = "INSERT INTO CLIENTE (nombre, email, direccion)
                VALUES (?, ?, ?)";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param(
            "sss",
            $nombre,
            $email,
            $direccion
        );

        if ($stmt->execute()) {
            header("Location: clientes.php?registro=ok");
            exit;
        } else {
            $mensaje = "Error al registrar el cliente.";
        }

        $stmt->close();
    }
}

// Mensaje de registro exitoso
if (isset($_GET["registro"]) && $_GET["registro"] == "ok") {
    $mensaje = "Cliente registrado correctamente.";
}

// Consultar clientes
$resultado = $conexion->query(
    "SELECT * FROM CLIENTE ORDER BY id_cliente DESC"
);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registro de clientes</title>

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

        h1, h2 {
            color: #111;
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input {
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
    </style>
</head>

<body>

<?php include_once "menu.php"; ?>

<div class="contenedor">

    <h1>Registro de clientes</h1>

    <?php if ($mensaje != ""): ?>
        <div class="mensaje">
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <form method="POST" onsubmit="return validarFormulario()">

        <label>Nombre del cliente:</label>
        <input type="text" id="nombre" name="nombre">

        <label>Correo electrónico:</label>
        <input type="email" id="email" name="email">

        <label>Dirección:</label>
        <input type="text" id="direccion" name="direccion">

        <button type="submit">Registrar cliente</button>

    </form>

    <h2>Clientes registrados</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Dirección</th>
        </tr>

        <?php while ($cliente = $resultado->fetch_assoc()): ?>

            <tr>
                <td><?= $cliente["id_cliente"] ?></td>
                <td><?= htmlspecialchars($cliente["nombre"]) ?></td>
                <td><?= htmlspecialchars($cliente["email"]) ?></td>
                <td><?= htmlspecialchars($cliente["direccion"]) ?></td>
            </tr>

        <?php endwhile; ?>

    </table>

</div>

<script>
function validarFormulario() {

    const nombre = document.getElementById("nombre").value.trim();
    const email = document.getElementById("email").value.trim();
    const direccion = document.getElementById("direccion").value.trim();

    if (nombre === "" || email === "" || direccion === "") {
        alert("Todos los campos son obligatorios.");
        return false;
    }

    if (!email.includes("@") || !email.includes(".")) {
        alert("Ingresa un correo electrónico válido.");
        return false;
    }

    return true;
}
</script>

</body>
</html>
