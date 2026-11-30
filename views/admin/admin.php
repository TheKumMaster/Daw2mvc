<div class="container my-5 text-white">
    <nav id="admin-nav" class="oculto d-flex flex-wrap gap-2 mb-4">
        <button class="btn btn-yeahger rounded-pill px-4 fw-bold" data-vista="vista-productos">Productos</button>
        <button id="btn-logout" class="btn btn-outline-light rounded-pill px-4 ms-auto">Cerrar sesión</button>
    </nav>

    <section id="vista-login" class="vista">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card product-card border-0 text-white rounded-4 p-4">
                    <h2 class="fw-bold text-uppercase mb-4 text-center">Admin Login</h2>
                    <form id="form-login" class="d-grid gap-3">
                        <input type="email" id="login-email" class="form-control" placeholder="Email" required>
                        <input type="password" id="login-password" class="form-control" placeholder="Contraseña" required>
                        <button type="submit" class="btn btn-yeahger rounded-pill fw-bold py-2">Entrar</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section id="vista-productos" class="vista oculto">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-uppercase mb-0">Gestión de Productos</h2>
            <button id="btn-nuevo-producto" class="btn btn-yeahger rounded-pill px-4 fw-bold">+ Nuevo Producto</button>
        </div>
        <div id="contenedor-productos" class="table-responsive"></div>
    </section>

    <section id="vista-producto-form" class="vista oculto">
        <div class="card product-card border-0 text-white rounded-4 p-4">
            <h2 id="form-producto-titulo" class="fw-bold text-uppercase mb-4">Nuevo Producto</h2>
            <form id="form-producto" class="row g-3">
                <input type="hidden" id="prod-id">

                <div class="col-12 col-md-6">
                    <label class="form-label">Nombre</label>
                    <input type="text" id="prod-nombre" class="form-control" required>
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label">Precio (€)</label>
                    <input type="number" step="0.01" id="prod-precio" class="form-control" required>
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label">ID Categoría</label>
                    <input type="number" id="prod-categoria" class="form-control" value="1" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Descripción</label>
                    <textarea id="prod-descripcion" class="form-control" rows="3"></textarea>
                </div>

                <div class="col-12 col-md-8">
                    <label class="form-label">Imagen (ej: walter.png)</label>
                    <input type="text" id="prod-imagen" class="form-control" value="default.png">
                </div>

                <div class="col-12 col-md-4 d-flex align-items-end">
                    <div class="form-check">
                        <input type="checkbox" id="prod-activo" class="form-check-input" checked>
                        <label class="form-check-label" for="prod-activo">Activo</label>
                    </div>
                </div>

                <div class="col-12 d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-yeahger rounded-pill px-4 fw-bold">Guardar</button>
                    <button type="button" id="btn-cancelar-producto" class="btn btn-outline-light rounded-pill px-4">Cancelar</button>
                </div>
            </form>
        </div>
    </section>
</div>

<style>
    .oculto { display: none !important; }
</style>

<script src="<?= url ?>views/admin/ViewController.js"></script>
<script src="<?= url ?>views/admin/main.js"></script>