<?= $this->extend('layout/main') ?> <!-- Indica que extiende el layout -->

<?= $this->section('content') ?> <!-- Inicio de la sección 'content' -->

<body>
    <div class="container my-5">
        <h2 class="text-center mb-4 text-warning">Carrito de Compras</h2>

        <?php if (empty($carrito)): ?>
            <p class="text-center">El carrito está vacío.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($carrito as $producto): ?>
                            <tr>
                                <td><?= esc($producto['nombre']) ?></td>
                                <td><?= esc($producto['cantidad']) ?></td>
                                <td>$<?= number_format($producto['precio'], 0) ?></td>
                                <td>$<?= number_format($producto['cantidad'] * $producto['precio'], 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center my-4">
                <h3>Total: $<?= number_format($total, 0) ?></h3>
                <div class="btn-group">
                    <a href="/" class="btn btn-secondary">Volver</a>
                </div>
                <div class="btn-group">
                    <a href="/carrito/pagar" class="btn btn-success">Proceder al pago</a>
                </div>
                <div class="btn-group">
                    <!-- Formulario para vaciar el carrito -->
                    <form action="/carrito/vaciarCarrito" method="post">
                        <button type="submit" class="btn btn-danger">Vaciar Carrito</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>

</body>

<?= $this->endSection() ?> <!-- Fin de la sección 'content' -->
