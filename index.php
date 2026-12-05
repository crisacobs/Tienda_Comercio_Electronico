
<?php

// FUNCION PARA REGISTRAR RESEÑAS
function registrarResena($producto, $calificacion, $comentario) {

    if (empty($producto) || empty($comentario)) {
        return "Debes completar todos los campos.";
    }

    if ($calificacion < 1 || $calificacion > 5) {
        return "La calificacion debe estar entre 1 y 5.";
    }

    $resena = [
        "producto" => $producto,
        "calificacion" => $calificacion,
        "comentario" => $comentario
    ];

    $_SESSION['resenas'][] = $resena;

    return "¡Reseña registrada correctamente!";
}


// CLASE PARA GESTIONAR PEDIDOS
class Pedido {

    private $descripcion;
    private $tipoPedido;
    private $producto;
    private $unidades;
    private $observaciones;

    // Constructor
    public function __construct($descripcion, $tipoPedido, $producto, $unidades, $observaciones) {

        $this->descripcion = $descripcion;
        $this->tipoPedido = $tipoPedido;
        $this->producto = $producto;
        $this->unidades = $unidades;
        $this->observaciones = $observaciones;
    }

    // Obtener informacion del pedido
    public function mostrarPedido() {

        return [
            "descripcion" => $this->descripcion,
            "tipoPedido" => $this->tipoPedido,
            "producto" => $this->producto,
            "unidades" => $this->unidades,
            "observaciones" => $this->observaciones
        ];
    }

    // Buscar pedidos por producto
    public function buscarPedido($busqueda) {

        return stripos($this->producto, $busqueda) !== false;
    }
}


// INICIAR SESION DESPUES DE DECLARAR LA CLASE
session_start();


// INICIALIZAR ALMACENAMIENTO DE RESEÑAS
if (!isset($_SESSION['resenas'])) {
    $_SESSION['resenas'] = [];
}


// INICIALIZAR ALMACENAMIENTO DE PEDIDOS
if (!isset($_SESSION['pedidos'])) {
    $_SESSION['pedidos'] = [];
}


// PROCESAR FORMULARIO DE RESEÑAS
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["enviar_resena"])) {

    $producto = trim($_POST["producto"] ?? "");
    $calificacion = (int) ($_POST["calificacion"] ?? 0);
    $comentario = trim($_POST["comentario"] ?? "");

    $mensajeResena = registrarResena(
        $producto,
        $calificacion,
        $comentario
    );

    $_SESSION['mensaje_resena'] = $mensajeResena;

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}


// RECUPERAR MENSAJE DE RESEÑAS
$mensajeResena = $_SESSION['mensaje_resena'] ?? "";
unset($_SESSION['mensaje_resena']);


// RECUPERAR MENSAJE DE PEDIDOS
$mensajePedido = $_SESSION['mensaje_pedido'] ?? "";
unset($_SESSION['mensaje_pedido']);


// PROCESAR FORMULARIO DE PEDIDOS
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["registrar_pedido"])) {

    // Recuperar datos mediante POST
    $descripcion = trim($_POST["descripcion"] ?? "");
    $tipoPedido = trim($_POST["tipoPedido"] ?? "");
    $producto = trim($_POST["productoPedido"] ?? "");
    $unidades = (int) ($_POST["unidades"] ?? 0);
    $observaciones = trim($_POST["observaciones"] ?? "");

    // Validar los datos
    if (
        $descripcion === "" ||
        $tipoPedido === "" ||
        $producto === "" ||
        $unidades < 1
    ) {

        $_SESSION['mensaje_pedido'] = "Debes completar correctamente los campos obligatorios.";

    } else {

        // Crear objeto de la clase Pedido
        $nuevoPedido = new Pedido(
            $descripcion,
            $tipoPedido,
            $producto,
            $unidades,
            $observaciones
        );

        // Guardar objeto en la sesion
        $_SESSION['pedidos'][] = $nuevoPedido;

        $_SESSION['mensaje_pedido'] = "¡Pedido registrado correctamente!";
    }

    // Evitar duplicacion al recargar
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tienda Online</title>

    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <header class="encabezado">
        <h1>Mi Tienda Online</h1>
        <p>Encuentra los mejores productos al mejor precio</p>
    </header>

    <main class="contenedor">

        <!-- SECCION DE BUSQUEDA Y FILTRADO -->
        <section class="busqueda">
            <h2>Buscar productos</h2>

            <input
                type="text"
                id="product-search"
                placeholder="Escribe el nombre del producto..."
            >

            <select id="category-filter">
                <option value="">Todas las categorías</option>
                <option value="Tecnología">Tecnología</option>
                <option value="Hogar">Hogar</option>
                <option value="Deportes">Deportes</option>
            </select>
        </section>


        <!-- RESULTADOS DE PRODUCTOS -->
        <section class="productos">
            <h2>Nuestros productos</h2>

            <div id="results-container" class="productos-grid">
                <!-- Los productos se cargarán mediante JavaScript -->
            </div>
        </section>


        <!-- SISTEMA DE CALIFICACIONES Y RESEÑAS -->
        <section class="resenas">

            <h2>Califica nuestros productos</h2>

            <form method="POST" action="">

                <label for="producto">Selecciona un producto:</label>

                <select name="producto" id="producto" required>
                    <option value="">Seleccionar producto</option>
                    <option value="Notebook HP">Notebook HP</option>
                    <option value="Mouse Gamer">Mouse Gamer</option>
                    <option value="Silla de Oficina">Silla de Oficina</option>
                    <option value="Balon de Futbol">Balon de Futbol</option>
                    <option value="Audifonos Bluetooth">Audifonos Bluetooth</option>
                    <option value="Licuadora">Licuadora</option>
                </select>

                <label for="calificacion">Calificación:</label>

                <select name="calificacion" id="calificacion" required>
                    <option value="">Seleccionar puntuación</option>
                    <option value="5">5 estrellas</option>
                    <option value="4">4 estrellas</option>
                    <option value="3">3 estrellas</option>
                    <option value="2">2 estrellas</option>
                    <option value="1">1 estrella</option>
                </select>

                <label for="comentario">Escribe tu reseña:</label>

                <textarea
                    name="comentario"
                    id="comentario"
                    rows="4"
                    required
                ></textarea>

                <button type="submit" name="enviar_resena">
                    Enviar reseña
                </button>

            </form>

            <?php if (!empty($mensajeResena)): ?>
                <p>
                    <?php echo htmlspecialchars($mensajeResena, ENT_QUOTES, 'UTF-8'); ?>
                </p>
            <?php endif; ?>

            <?php foreach ($_SESSION['resenas'] as $resena): ?>

                <div class="resena-registrada">

                    <h3>
                        <?php echo htmlspecialchars($resena['producto'], ENT_QUOTES, 'UTF-8'); ?>
                    </h3>

                    <p>
                        Calificación: <?php echo (int) $resena['calificacion']; ?>/5
                    </p>

                    <p>
                        <?php echo htmlspecialchars($resena['comentario'], ENT_QUOTES, 'UTF-8'); ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </section>


        <!-- FORMULARIO DE REGISTRO DE PEDIDOS -->
        <section class="registro-pedidos">

            <h2>Registrar un pedido</h2>

            <form method="POST" action="">

                <label for="descripcion">Descripción del pedido:</label>

                <input
                    type="text"
                    name="descripcion"
                    id="descripcion"
                    required
                >

                <label for="tipoPedido">Tipo de pedido:</label>

                <select name="tipoPedido" id="tipoPedido" required>
                    <option value="">Seleccionar tipo</option>
                    <option value="Despacho a domicilio">Despacho a domicilio</option>
                    <option value="Retiro en tienda">Retiro en tienda</option>
                </select>

                <label for="productoPedido">Producto:</label>

                <select name="productoPedido" id="productoPedido" required>
                    <option value="">Seleccionar producto</option>
                    <option value="Notebook HP">Notebook HP</option>
                    <option value="Mouse Gamer">Mouse Gamer</option>
                    <option value="Silla de Oficina">Silla de Oficina</option>
                    <option value="Balon de Futbol">Balon de Futbol</option>
                    <option value="Audifonos Bluetooth">Audifonos Bluetooth</option>
                    <option value="Licuadora">Licuadora</option>
                </select>

                <label for="unidades">Unidades:</label>

                <input
                    type="number"
                    name="unidades"
                    id="unidades"
                    min="1"
                    required
                >

                <label for="observaciones">Observaciones:</label>

                <textarea
                    name="observaciones"
                    id="observaciones"
                    rows="4"
                ></textarea>

                <button type="submit" name="registrar_pedido">
                    Registrar pedido
                </button>

            </form>

            <?php if (!empty($mensajePedido)): ?>
                <p>
                    <?php echo htmlspecialchars($mensajePedido, ENT_QUOTES, 'UTF-8'); ?>
                </p>
            <?php endif; ?>

        </section>


        <!-- LISTADO Y BUSQUEDA DE PEDIDOS -->
        <section class="lista-pedidos">

            <h2>Pedidos registrados</h2>

            <form method="GET" action="">

                <label for="buscar_pedido">Buscar por producto:</label>

                <input
                    type="text"
                    name="buscar_pedido"
                    id="buscar_pedido"
                    placeholder="Ejemplo: Notebook"
                    value="<?php echo htmlspecialchars($_GET['buscar_pedido'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                >

                <button type="submit">Buscar pedido</button>

            </form>

            <?php

            $busquedaPedido = trim($_GET['buscar_pedido'] ?? "");
            $hayResultados = false;

            foreach ($_SESSION['pedidos'] as $pedido):

                if (
                    $busquedaPedido === "" ||
                    $pedido->buscarPedido($busquedaPedido)
                ):

                    $datosPedido = $pedido->mostrarPedido();
                    $hayResultados = true;

            ?>

                <div class="pedido-registrado">

                    <h3>
                        <?php echo htmlspecialchars($datosPedido['descripcion'], ENT_QUOTES, 'UTF-8'); ?>
                    </h3>

                    <p>
                        Tipo de pedido:
                        <?php echo htmlspecialchars($datosPedido['tipoPedido'], ENT_QUOTES, 'UTF-8'); ?>
                    </p>

                    <p>
                        Producto:
                        <?php echo htmlspecialchars($datosPedido['producto'], ENT_QUOTES, 'UTF-8'); ?>
                    </p>

                    <p>
                        Unidades:
                        <?php echo (int) $datosPedido['unidades']; ?>
                    </p>

                    <p>
                        Observaciones:
                        <?php echo htmlspecialchars($datosPedido['observaciones'], ENT_QUOTES, 'UTF-8'); ?>
                    </p>

                </div>

            <?php

                endif;

            endforeach;

            if (!$hayResultados):

            ?>

                <p>No se encontraron pedidos registrados.</p>

            <?php endif; ?>

        </section>


        <!-- CARRITO DE COMPRAS -->
        <section class="carrito">

            <h2>Carrito de compras</h2>

            <div id="cart-container">
                <p>Tu carrito está vacío.</p>
            </div>

            <div class="total-carrito">
                <strong>Total: $<span id="cart-total">0</span></strong>
            </div>

            <button id="checkout-button">
                Finalizar compra
            </button>

        </section>


        <!-- PROMOCIONES -->
        <section class="promociones">

            <h2>Promociones especiales</h2>

            <p>
                Revisa nuestras ofertas y descuentos disponibles.
            </p>

            <button id="promotion-button">
                Ver promociones
            </button>

        </section>


        <!-- NOTIFICACIONES -->
        <div id="notification" class="notificacion"></div>


        <!-- SEGUIMIENTO DE PEDIDOS -->
        <section class="seguimiento">

            <h2>Seguimiento de pedidos</h2>

            <input
                type="text"
                id="order-number"
                placeholder="Ingresa tu número de pedido"
            >

            <button id="tracking-button">
                Consultar pedido
            </button>

            <p id="tracking-result"></p>

        </section>

    </main>


    <footer>
        <p>Mi Tienda Online - Proyecto Programación Web II</p>
    </footer>

    <script src="script.js"></script>

</body>
</html>
