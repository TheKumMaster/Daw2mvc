const viewController = new ViewController(".vista", "admin-nav");
let productos = [];

function cargarProductos() {
    fetch("http://localhost:8000/?controller=producto&action=api&funcion=todos")
        .then(response => response.json())
        .then(data => {
            productos = data;
            pintarProductos(data);
        })
        .catch(error => console.log(error));
}

function pintarProductos(data) {
    const contenedor = document.getElementById("contenedor-productos");

    contenedor.innerHTML = `
        <table class="table table-dark table-hover align-middle rounded-3 overflow-hidden">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Categoría</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                ${data.map(p => `
                    <tr>
                        <td>${p.id}</td>
                        <td class="fw-bold">${p.nombre}</td>
                        <td class="text-warning fw-bold">${parseFloat(p.precio).toFixed(2)} €</td>
                        <td>${p.categoria_id}</td>
                        <td>
                            <button class="btn btn-sm btn-yeahger rounded-pill px-3 me-1" onclick="editarProducto(${p.id})">Editar</button>
                            <button class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="eliminarProducto(${p.id})">Eliminar</button>
                        </td>
                    </tr>
                `).join("")}
            </tbody>
        </table>
    `;
}

function editarProducto(id) {
    const prod = productos.find(p => p.id == id);
    if (!prod) return;

    document.getElementById("form-producto-titulo").textContent = "Editar Producto #" + prod.id;
    document.getElementById("prod-id").value = prod.id;
    document.getElementById("prod-nombre").value = prod.nombre;
    document.getElementById("prod-precio").value = prod.precio;
    document.getElementById("prod-categoria").value = prod.categoria_id;
    document.getElementById("prod-descripcion").value = prod.descripcion || "";
    document.getElementById("prod-imagen").value = prod.imagen || "default.png";
    document.getElementById("prod-activo").checked = prod.activo == 1;

    viewController.mostrarVista("vista-producto-form");
}

function eliminarProducto(id) {
    if (!confirm("¿Seguro que quieres eliminar este producto?")) return;

    fetch("http://localhost:8000/?controller=producto&action=api&funcion=eliminar", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id: id })
    })
        .then(response => response.json())
        .then(data => {
            console.log(data);
            cargarProductos();
        })
        .catch(error => console.log(error));
}

document.getElementById("btn-nuevo-producto").addEventListener("click", () => {
    document.getElementById("form-producto-titulo").textContent = "Nuevo Producto";
    document.getElementById("form-producto").reset();
    document.getElementById("prod-id").value = "";
    document.getElementById("prod-activo").checked = true;
    viewController.mostrarVista("vista-producto-form");
});

document.getElementById("btn-cancelar-producto").addEventListener("click", () => {
    viewController.mostrarVista("vista-productos");
});

document.getElementById("form-producto").addEventListener("submit", (e) => {
    e.preventDefault();

    const id = document.getElementById("prod-id").value;
    const funcion = id ? "editar" : "crear";

    const producto = {
        id: id,
        nombre: document.getElementById("prod-nombre").value,
        precio: document.getElementById("prod-precio").value,
        categoria_id: document.getElementById("prod-categoria").value,
        descripcion: document.getElementById("prod-descripcion").value,
        imagen: document.getElementById("prod-imagen").value,
        activo: document.getElementById("prod-activo").checked ? 1 : 0
    };

    fetch("http://localhost:8000/?controller=producto&action=api&funcion=" + funcion, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(producto)
    })
        .then(response => response.json())
        .then(data => {
            console.log(data);
            viewController.mostrarVista("vista-productos");
            cargarProductos();
        })
        .catch(error => console.log(error));
});

document.querySelectorAll("#admin-nav button[data-vista]").forEach(btn => {
    btn.addEventListener("click", () => {
        const vista = btn.getAttribute("data-vista");
        viewController.mostrarVista(vista);
        if (vista === "vista-productos") {
            cargarProductos();
        }
    });
});

document.getElementById("btn-logout").addEventListener("click", () => {
    sessionStorage.removeItem("admin_sesion");
    viewController.mostrarVista("vista-login");
});

document.getElementById("form-login").addEventListener("submit", (e) => {
    e.preventDefault();
    sessionStorage.setItem("admin_sesion", "activo");
    viewController.mostrarVista("vista-productos");
    cargarProductos();
});

if (sessionStorage.getItem("admin_sesion")) {
    viewController.mostrarVista("vista-productos");
    cargarProductos();
} else {
    viewController.mostrarVista("vista-login");
}