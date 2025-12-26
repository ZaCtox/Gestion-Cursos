<?= $this->extend('layout/main') ?> <!-- Indica que extiende el layout -->

<?= $this->section('content') ?> <!-- Inicio de la sección 'content' -->
<body>
    <h1>Catálogo de Productos</h1>
    
    <?php if (!empty($productos) && is_array($productos)): ?>
        <div class="catalogo" style="display: flex; flex-wrap: wrap; gap: 20px;">
            <?php foreach ($productos as $producto): ?>
                <div class="producto" style="border: 1px solid #ddd; padding: 10px; max-width: 300px;">
                    <h2><?= esc($producto['nombre']) ?></h2>
                    <p><strong>Descripción:</strong> <?= esc($producto['descripcion']) ?></p>
                    <p><strong>Precio:</strong> $<?= esc($producto['precio']) ?></p>
                    <p><strong>Stock:</strong> <?= esc($producto['stock']) ?></p>
                    
                    <?php if ($producto['stock'] == 0): ?>
                        <div class="sin-stock" style="position: relative; text-align: center;">
                            <?php if (!empty($producto['imagen'])): ?>
                                <img src="/productos/<?= esc($producto['imagen']) ?>" alt="<?= esc($producto['nombre']) ?>" style="width: 100%; height: auto; filter: grayscale(100%);">
                            <?php endif; ?>
                            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; font-size: 20px; font-weight: bold;">
                                Sin Stock
                            </div>
                        </div>
                    <?php else: ?>
                        <?php if (!empty($producto['imagen'])): ?>
                            <img src="/productos/<?= esc($producto['imagen']) ?>" alt="<?= esc($producto['nombre']) ?>" style="width: 100%; height: auto;">
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php if ($producto['stock'] > 0): ?>
                        <form action="/carrito/agregar" method="post" style="margin-top: 10px;">
                            <input type="hidden" name="producto_id" value="<?= esc($producto['id']) ?>">
                            <label for="cantidad-<?= esc($producto['id']) ?>">Cantidad:</label>
                            <input 
                                type="number" 
                                name="cantidad" 
                                id="cantidad-<?= esc($producto['id']) ?>" 
                                min="1" 
                                max="<?= esc($producto['stock']) ?>" 
                                required>
                            <button type="submit" style="margin-top: 5px;">Añadir al Carrito</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No hay productos disponibles en este momento.</p>
    <?php endif; ?>

</body>
<?= $this->endSection() ?> <!-- Fin de la sección 'content' -->
