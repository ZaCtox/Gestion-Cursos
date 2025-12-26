<?= $this->extend('layout/main') ?> <!-- Indica que extiende el layout -->

<?= $this->section('content') ?> <!-- Inicio de la sección 'content' -->

<section class="carousel mt-3">
            <div class="container">
                <div id="carouselExampleCaptions" class="carousel slide">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="img/conocenos.jpg" id="imgcarrusel" class="d-block w-100">
                            <div class="carousel-caption custom-caption">
                                <a class="btn btn-warning" href="quienes_somos" role="button">Quienes Somos</a>
                                <p>Conocenos y contactanos por nuestras redes sociales</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="img/catalogo.jpeg" class="d-block w-100">
                            <div class="carousel-caption custom-caption">
                                <a class="btn btn-warning" href="productos" role="button">Ver Catálogo</a>
                                <p>Venta de repuestos y accesorios que necesites.</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="img/mantencion.jpeg" id="imgcarrusel" class="d-block w-100">
                            <div class="carousel-caption custom-caption">
                                <a class="btn btn-warning" href="mantenimiento" role="button">Reparación y Mantenimiento</a>
                                <p>Mantención simple, full o completa, reparación de tu bike, cambio de repuestos, etc.</p>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </section>
<?= $this->endSection() ?> <!-- Fin de la sección 'content' -->



