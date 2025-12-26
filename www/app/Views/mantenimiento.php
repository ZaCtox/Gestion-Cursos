<?= $this->extend('layout/main') ?> <!-- Indica que extiende el layout -->

<?= $this->section('content') ?> <!-- Inicio de la sección 'content' -->

<section class="text-center mt-2 col">
    <h1 class="fw-bold">Catálogo de Mantención</h1>
    <p class="mt-3">Elige una de nuestros 4 tipos de mantenimiento</p>
</section>
<section class="mantencion mt-5">
    <div class="container text-center">
        <div id="mantenciones" class="row justify-content-center">
            <!-- Aquí están las tarjetas -->
        </div>
    </div>
</section>

<?= $this->endSection() ?> <!-- Fin de la sección 'content' -->

<?= $this->section('scripts') ?>
<script src="js/mantencion.js"></script>
<?= $this->endSection() ?>
