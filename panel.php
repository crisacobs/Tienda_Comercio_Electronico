
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel principal - Tienda</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 30px;
        }

        .contenedor {
            max-width: 1100px;
            margin: auto;
        }

        .encabezado {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .encabezado h1 {
            margin-top: 0;
            color: #111;
        }

        .encabezado p {
            color: #666;
        }

        .modulos {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
        }

        .tarjeta {
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .icono {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .tarjeta h2 {
            color: #222;
            font-size: 21px;
        }

        .tarjeta p {
            color: #666;
            min-height: 40px;
        }

        .boton {
            display: block;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 6px;
            margin-top: 15px;
            transition: background 0.2s;
        }

        .boton:hover {
            background: #1d4ed8;
        }

        .ventas {
            background: #16a34a;
        }

        .ventas:hover {
            background: #15803d;
        }

        .pie {
            text-align: center;
            color: #777;
            margin-top: 30px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="contenedor">
    
    <?php include_once "menu.php"; ?>

    <header class="encabezado">
        <h1>Panel de administración</h1>
        <p>Bienvenido al sistema de gestión de la tienda.</p>
        <p>Selecciona el módulo que deseas administrar.</p>
    </header>

    <main class="modulos">

        <section class="tarjeta">
            <div class="icono">📦</div>
            <h2>Productos</h2>
            <p>Registrar y consultar los productos disponibles.</p>
            <a href="productos.php" class="boton">
                Ir a productos
            </a>
        </section>

        <section class="tarjeta">
            <div class="icono">👥</div>
            <h2>Clientes</h2>
            <p>Registrar y consultar la información de los clientes.</p>
            <a href="clientes.php" class="boton">
                Ir a clientes
            </a>
        </section>

        <section class="tarjeta">
            <div class="icono">🛒</div>
            <h2>Compras</h2>
            <p>Registrar nuevas compras y consultar sus detalles.</p>
            <a href="compras.php" class="boton">
                Ir a compras
            </a>
        </section>

        <section class="tarjeta">
            <div class="icono">📊</div>
            <h2>Panel de ventas</h2>
            <p>Consultar estadísticas y resultados de las ventas.</p>
            <a href="ventas.php" class="boton ventas">
                Ver estadísticas
            </a>
        </section>

    </main>

    <footer class="pie">
        <p>Sistema de gestión de tienda | Programación Web II</p>
    </footer>

</div>

</body>
</html>
