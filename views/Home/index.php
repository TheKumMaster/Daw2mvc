<div class="container-fluid px-3 px-lg-4 my-4">
    <div id="heroVideoCarousel" class="carousel slide hero-carousel rounded-4 overflow-hidden shadow-lg" data-bs-interval="false">

        <div class="carousel-inner h-100">

            <div class="carousel-item active h-100">
                <video class="hero-video" autoplay muted playsinline>
                    <source src="<?= url ?>assets/video/video1.mp4" type="video/mp4">
                </video>
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <h1 class="display-4 fw-bold text-uppercase text-white lh-1 mb-3">
                        LA NOCHE EMPIEZA<br>AQUÍ
                    </h1>
                    <p class="text-white-50 fs-6 mb-4">
                        Descubre el sabor legendario de Yeahgermeister. Haz de esta noche un recuerdo.
                    </p>
                    <a href="<?= url ?>?controller=producto&action=index" class="btn btn-light rounded-3 px-4 py-3 fw-bold text-uppercase hero-btn">
                        Ver la Carta
                    </a>
                </div>
            </div>

            <div class="carousel-item h-100">
                <video class="hero-video" muted playsinline>
                    <source src="<?= url ?>assets/video/video2.mp4" type="video/mp4">
                </video>
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <h1 class="display-4 fw-bold text-uppercase text-white lh-1 mb-3">
                        BURGERS SIN<br>LÍMITES
                    </h1>
                    <p class="text-white-50 fs-6 mb-4">
                        Carne a la parrilla, queso fundido y nuestra salsa secreta.
                    </p>
                    <a href="<?= url ?>?controller=producto&action=index" class="btn btn-light rounded-3 px-4 py-3 fw-bold text-uppercase hero-btn">
                        Pedir Ahora
                    </a>
                </div>
            </div>
            <div class="carousel-item h-100">
                <video class="hero-video" muted playsinline>
                    <source src="<?= url ?>assets/video/video3.mp4" type="video/mp4">
                </video>
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <h1 class="display-4 fw-bold text-uppercase text-white lh-1 mb-3">
                        HAZ BUENOS<br>RECUERDOS
                    </h1>
                    <p class="text-white-50 fs-6 mb-4">
                        Con nuestro ambiente y nuestra calidad en bebidas.
                    </p>
                    <a href="<?= url ?>?controller=producto&action=index" class="btn btn-light rounded-3 px-4 py-3 fw-bold text-uppercase hero-btn">
                        Pedir Ahora
                    </a>
                </div>
            </div>
        </div>

        <div class="hero-controls d-flex align-items-center gap-3">
            <button class="hero-arrow" type="button" data-bs-target="#heroVideoCarousel" data-bs-slide="prev" aria-label="Anterior">
                &#8592;
            </button>

            <div class="carousel-indicators position-static m-0 gap-2">
                <button type="button" data-bs-target="#heroVideoCarousel" data-bs-slide-to="0" class="active" aria-current="true"></button>
                <button type="button" data-bs-target="#heroVideoCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroVideoCarousel" data-bs-slide-to="2"></button>
            </div>

            <button class="hero-arrow" type="button" data-bs-target="#heroVideoCarousel" data-bs-slide="next" aria-label="Siguiente">
                &#8594;
            </button>
        </div>

    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const carouselEl = document.getElementById("heroVideoCarousel");
    const carousel = new bootstrap.Carousel(carouselEl, {
        interval: false,
        wrap: true
    });

    const videos = carouselEl.querySelectorAll("video");

    videos.forEach(video => {
        video.addEventListener("ended", () => {
            carousel.next();
        });
    });

    carouselEl.addEventListener("slid.bs.carousel", () => {
        videos.forEach(video => {
            video.pause();
            video.currentTime = 0;
        });

        const activeVideo = carouselEl.querySelector(".carousel-item.active video");
        if (activeVideo) {
            activeVideo.play();
        }
    });
});
</script>
<?php
require_once 'models/ProductoDAO.php';
$destacados = ProductoDAO::getAll();
?>

<section class="container-fluid px-4 px-lg-5 my-5 py-3">
    <div class="d-flex justify-content-between align-items-baseline mb-4">
        <h2 class="text-uppercase fw-bold text-white mb-0">Lo más pedido</h2>
        <a href="<?= url ?>?controller=producto&action=index" class="text-white-50 text-decoration-none fw-semibold small">
            Ver todo &#8594;
        </a>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
        <?php if (isset($destacados) && is_object($destacados) && $destacados->num_rows > 0): ?>
            <?php $contador = 0; ?>
            <?php while ($plato = $destacados->fetch_object()): ?>
                <?php if ($contador >= 4) break; $contador++; ?>
                <div class="col">
                    <a href="<?= url ?>?controller=producto&action=show&id=<?= $plato->id ?>" class="text-decoration-none d-block jager-card">
                        <div class="jager-img-box rounded-4 overflow-hidden position-relative d-flex align-items-center justify-content-center p-4">
                            <?php $img = !empty($plato->imagen) ? $plato->imagen : 'default.png'; ?>
                            <img src="<?= url ?>assets/img/<?= htmlspecialchars($img) ?>"
                                 class="jager-img"
                                 alt="<?= htmlspecialchars($plato->nombre) ?>">

                            <span class="jager-bag-icon d-flex align-items-center justify-content-center rounded-circle">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                    <line x1="3" y1="6" x2="21" y2="6"></line>
                                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                                </svg>
                            </span>
                        </div>

                        <div class="pt-3 text-start">
                            <h6 class="text-uppercase fw-bold text-white mb-1 lh-sm">
                                <?= htmlspecialchars($plato->nombre) ?>
                            </h6>
                            <p class="text-white-50 fw-semibold small mb-0">
                                €<?= number_format($plato->precio, 2, ',', '.') ?>
                            </p>
                        </div>
                    </a>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</section>

<section class="container-fluid px-4 px-lg-5 my-5">
    <div class="row g-4">
        <div class="col-12 col-md-4">
            <div class="card product-card border-0 text-white rounded-4 p-4 h-100">
                <span class="text-yeahger fw-bold text-uppercase small mb-2">01 / A tu gusto</span>
                <h4 class="fw-bold text-uppercase mb-2">100% Personalizable</h4>
                <p class="text-white-50 mb-0">
                    Añade extras o quita los ingredientes que no te gusten en cualquier plato al instante.
                </p>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card product-card border-0 text-white rounded-4 p-4 h-100">
                <span class="text-yeahger fw-bold text-uppercase small mb-2">02 / Sabor único</span>
                <h4 class="fw-bold text-uppercase mb-2">Receta de la casa</h4>
                <p class="text-white-50 mb-0">
                    Ingredientes seleccionados, salsas propias y carne preparada a la parrilla en el momento.
                </p>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card product-card border-0 text-white rounded-4 p-4 h-100">
                <span class="text-yeahger fw-bold text-uppercase small mb-2">03 / Sin esperas</span>
                <h4 class="fw-bold text-uppercase mb-2">Pedido rápido</h4>
                <p class="text-white-50 mb-0">
                    Monta tu carrito desde la web y confirma tu pedido en segundos sin complicaciones.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid px-4 px-lg-5 my-5 pb-4">
    <div class="home-cta rounded-4 p-4 p-lg-5 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
        <div>
            <h2 class="text-uppercase fw-bold text-white mb-2">¿Hambre de verdad?</h2>
            <p class="text-white mb-0 opacity-75">
                Explora nuestra carta completa de burgers, hot dogs y acompañamientos.
            </p>
        </div>
        <div>
            <a href="<?= url ?>?controller=producto&action=index" class="btn btn-light rounded-pill px-5 py-3 fw-bold text-uppercase hero-btn">
                Ir a la Carta
            </a>
        </div>
    </div>
</section>