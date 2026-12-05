

// 1. CREACION DE OBJETOS DE PRODUCTOS

const productos = [
    {
        id: 1,
        nombre: "Notebook HP",
        precio: 450000,
        categoria: "Tecnología",
        descripcion: "Notebook para trabajo y estudio",

        mostrarInformacion: function() {
            return `
                <div class="producto-card">
                    <h3>${this.nombre}</h3>
                    <p>${this.descripcion}</p>
                    <p>Categoria: ${this.categoria}</p>
                    <p class="precio">$${this.precio.toLocaleString("es-CL")}</p>
                    <button onclick="agregarAlCarrito(${this.id})">
                        Agregar al carrito
                    </button>
                </div>
            `;
        }
    },

    {
        id: 2,
        nombre: "Mouse Gamer",
        precio: 25000,
        categoria: "Tecnología",
        descripcion: "Mouse ergonomico para videojuegos",

        mostrarInformacion: function() {
            return `
                <div class="producto-card">
                    <h3>${this.nombre}</h3>
                    <p>${this.descripcion}</p>
                    <p>Categoria: ${this.categoria}</p>
                    <p class="precio">$${this.precio.toLocaleString("es-CL")}</p>
                    <button onclick="agregarAlCarrito(${this.id})">
                        Agregar al carrito
                    </button>
                </div>
            `;
        }
    },

    {
        id: 3,
        nombre: "Silla de Oficina",
        precio: 89990,
        categoria: "Hogar",
        descripcion: "Silla ergonomica y ajustable",

        mostrarInformacion: function() {
            return `
                <div class="producto-card">
                    <h3>${this.nombre}</h3>
                    <p>${this.descripcion}</p>
                    <p>Categoria: ${this.categoria}</p>
                    <p class="precio">$${this.precio.toLocaleString("es-CL")}</p>
                    <button onclick="agregarAlCarrito(${this.id})">
                        Agregar al carrito
                    </button>
                </div>
            `;
        }
    },

    {
        id: 4,
        nombre: "Balon de Futbol",
        precio: 19990,
        categoria: "Deportes",
        descripcion: "Balon para entrenamiento y partidos",

        mostrarInformacion: function() {
            return `
                <div class="producto-card">
                    <h3>${this.nombre}</h3>
                    <p>${this.descripcion}</p>
                    <p>Categoria: ${this.categoria}</p>
                    <p class="precio">$${this.precio.toLocaleString("es-CL")}</p>
                    <button onclick="agregarAlCarrito(${this.id})">
                        Agregar al carrito
                    </button>
                </div>
            `;
        }
    },

    {
        id: 5,
        nombre: "Audifonos Bluetooth",
        precio: 32990,
        categoria: "Tecnología",
        descripcion: "Audifonos inalambricos",

        mostrarInformacion: function() {
            return `
                <div class="producto-card">
                    <h3>${this.nombre}</h3>
                    <p>${this.descripcion}</p>
                    <p>Categoria: ${this.categoria}</p>
                    <p class="precio">$${this.precio.toLocaleString("es-CL")}</p>
                    <button onclick="agregarAlCarrito(${this.id})">
                        Agregar al carrito
                    </button>
                </div>
            `;
        }
    },

    {
        id: 6,
        nombre: "Licuadora",
        precio: 39990,
        categoria: "Hogar",
        descripcion: "Licuadora de uso domestico",

        mostrarInformacion: function() {
            return `
                <div class="producto-card">
                    <h3>${this.nombre}</h3>
                    <p>${this.descripcion}</p>
                    <p>Categoria: ${this.categoria}</p>
                    <p class="precio">$${this.precio.toLocaleString("es-CL")}</p>
                    <button onclick="agregarAlCarrito(${this.id})">
                        Agregar al carrito
                    </button>
                </div>
            `;
        }
    }
];


// 2. MOSTRAR PRODUCTOS EN LA PAGINA

function mostrarProductos(listaProductos) {

    const contenedor = document.getElementById("results-container");

    contenedor.innerHTML = "";

    listaProductos.forEach(function(producto) {
        contenedor.innerHTML += producto.mostrarInformacion();
    });

}


// 3. CARGAR PRODUCTOS AL INICIAR

mostrarProductos(productos);


// 4. BUSQUEDA Y FILTRADO DE PRODUCTOS

const buscador = document.getElementById("product-search");
const filtroCategoria = document.getElementById("category-filter");

// Funcion para buscar y filtrar productos
function buscarYFiltrar() {

    const textoBusqueda = buscador.value.toLowerCase();
    const categoriaSeleccionada = filtroCategoria.value;

    const productosFiltrados = productos.filter(function(producto) {

        const coincideNombre = producto.nombre
            .toLowerCase()
            .includes(textoBusqueda);

        const coincideCategoria =
            categoriaSeleccionada === "" ||
            producto.categoria === categoriaSeleccionada;

        return coincideNombre && coincideCategoria;

    });

    mostrarProductos(productosFiltrados);
}

// Eventos para actualizar los resultados
buscador.addEventListener("input", buscarYFiltrar);

filtroCategoria.addEventListener("change", buscarYFiltrar);


// 5. SISTEMA DE CARRITO DE COMPRAS
// Arreglo que almacenara los productos agregados
let carrito = [];


// Funcion para agregar productos al carrito
function agregarAlCarrito(idProducto) {

    const productoSeleccionado = productos.find(function(producto) {
        return producto.id === idProducto;
    });

    if (productoSeleccionado) {

        carrito.push(productoSeleccionado);

        actualizarCarrito();

        mostrarNotificacion(
            productoSeleccionado.nombre + " agregado al carrito."
        );
    }
}


// Funcion para mostrar el contenido del carrito
function actualizarCarrito() {

    const contenedorCarrito = document.getElementById("cart-container");
    const totalCarrito = document.getElementById("cart-total");

    contenedorCarrito.innerHTML = "";

    let total = 0;

    if (carrito.length === 0) {

        contenedorCarrito.innerHTML = "<p>Tu carrito está vacío.</p>";

    } else {

        carrito.forEach(function(producto, indice) {

            total += producto.precio;

            contenedorCarrito.innerHTML += `
                <div class="item-carrito">
                    <span>${producto.nombre} - $${producto.precio.toLocaleString("es-CL")}</span>

                    <button onclick="eliminarDelCarrito(${indice})">
                        Eliminar
                    </button>
                </div>
            `;

        });

    }

    totalCarrito.textContent = total.toLocaleString("es-CL");

}


// Funcion para eliminar productos del carrito
function eliminarDelCarrito(indice) {

    const productoEliminado = carrito[indice];

    carrito.splice(indice, 1);

    actualizarCarrito();

    mostrarNotificacion(
        productoEliminado.nombre + " eliminado del carrito."
    );

}


// Funcion para mostrar notificaciones
function mostrarNotificacion(mensaje) {

    const notificacion = document.getElementById("notification");

    notificacion.textContent = mensaje;

    notificacion.style.display = "block";

    setTimeout(function() {
        notificacion.style.display = "none";
    }, 3000);

}


// 6. INICIALIZAR EL CARRITO

actualizarCarrito();


// 7. EVENTO DE PROMOCIONES

const botonPromociones = document.getElementById("promotion-button");

botonPromociones.addEventListener("click", function() {

    mostrarNotificacion(
        "¡Oferta especial! Obtén un 10% de descuento en productos de Tecnología."
    );

});


// 8. EVENTO PARA FINALIZAR COMPRA

const botonCompra = document.getElementById("checkout-button");

botonCompra.addEventListener("click", function() {

    if (carrito.length === 0) {

        mostrarNotificacion("Tu carrito está vacío. Agrega productos antes de continuar.");

    } else {

        mostrarNotificacion(
            "¡Compra simulada correctamente! Tu pedido está siendo preparado."
        );

        carrito = [];

        actualizarCarrito();

    }

});


// 9. SEGUIMIENTO DE PEDIDOS

const botonSeguimiento = document.getElementById("tracking-button");

botonSeguimiento.addEventListener("click", function() {

    const numeroPedido = document.getElementById("order-number").value;

    const resultado = document.getElementById("tracking-result");

    if (numeroPedido.trim() === "") {

        resultado.textContent = "Por favor, ingresa un número de pedido.";

    } else if (numeroPedido === "12345") {

        resultado.textContent = "Estado del pedido: En camino.";

    } else {

        resultado.textContent = "No se encontró el pedido ingresado.";

    }

});
