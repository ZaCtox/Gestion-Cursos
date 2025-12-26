<?= $this->extend('layout/main') ?> <!-- Indica que extiende el layout -->

<?= $this->section('content') ?> <!-- Inicio de la sección 'content' -->
<body>
    <h1 class="text-center my-4 text-warning">Catálogo de Productos</h1>
    
    <?php if (!empty($productos) && is_array($productos)): ?>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($productos as $producto): ?>
                <div class="col producto" data-stock="<?= esc($producto['stock']) ?>"> <!-- Añadido data-stock -->
                    <div class="card h-100">
                        <?php if (!empty($producto['imagen'])): ?>
                            <img src="/productos/<?= esc($producto['imagen']) ?>" alt="<?= esc($producto['nombre']) ?>" class="card-img-top imagen-producto">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= esc($producto['nombre']) ?></h5>
                            <p class="card-text"><strong>Descripción:</strong> <?= esc($producto['descripcion']) ?></p>
                            <p class="card-text"><strong>Precio:</strong> $<?= esc($producto['precio']) ?></p>
                            <p class="card-text"><strong>Stock:</strong> <?= esc($producto['stock']) ?></p>

                            <!-- Texto "Sin Stock" que estará oculto por defecto -->
                            <?php if ($producto['stock'] == 0): ?>
                                <div class="sin-stock-texto position-absolute top-50 start-50 translate-middle" style="color: white; font-size: 20px; font-weight: bold;">
                                    Sin Stock
                                </div>
                            <?php endif; ?>

                            <!-- Formulario para añadir al carrito -->
                            <form action="/carrito/agregar" method="post">
                                <input type="hidden" name="producto_id" value="<?= esc($producto['id']) ?>">
                                <div class="mb-3">
                                    <label for="cantidad-<?= esc($producto['id']) ?>" class="form-label">Cantidad:</label>
                                    <div class="d-flex align-items-center">
                                        <!-- Botón "-" -->
                                        
                                        <!-- Campo de cantidad -->
                                        <input 
                                            type="number" 
                                            name="cantidad" 
                                            id="cantidad-<?= esc($producto['id']) ?>" 
                                            value="1"
                                            min="1" 
                                            max="<?= esc($producto['stock']) ?>" 
                                            required
                                            class="form-control text-center cantidad-input"
                                            <?= $producto['stock'] == 0 ? 'disabled' : '' ?>>
                                        
                                        <!-- Botón "+" -->
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-warning w-100" <?= $producto['stock'] == 0 ? 'disabled' : '' ?>>Añadir al Carrito</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-center">No hay productos disponibles en este momento.</p>
    <?php endif; ?>

</body>
<?= $this->endSection() ?> <!-- Fin de la sección 'content' -->

<?= $this->section('scripts') ?>
<script src="/js/catalogo.js"></script> <!-- Asegúrate de que la ruta sea correcta -->
<?= $this->endSection() ?>
