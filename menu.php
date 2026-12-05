
<style>
    .menu-principal {
        background: #172554;
        padding: 18px 25px;
        border-radius: 10px;
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .menu-principal .logo {
        color: white;
        font-size: 22px;
        font-weight: bold;
        text-decoration: none;
    }

    .menu-principal .enlaces {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }

    .menu-principal .enlaces a {
        color: #bfdbfe;
        text-decoration: none;
        font-weight: bold;
    }

    .menu-principal .enlaces a:hover {
        color: white;
    }
</style>

<nav class="menu-principal">

    <a href="panel.php" class="logo">TIENDA</a>

    <div class="enlaces">
        <a href="panel.php">Inicio</a>
        <a href="productos.php">Productos</a>
        <a href="clientes.php">Clientes</a>
        <a href="compras.php">Compras</a>
        <a href="ventas.php">Ventas</a>
    </div>

</nav>
