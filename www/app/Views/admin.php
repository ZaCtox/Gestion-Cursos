<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="img/icons/icons8-bicicleta-50.png">
    <title>Administrar Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container my-5">
        <h1 class="brand text-center bold text-warning">Bienvenido al Administrador de los Productos</h1>

        <!-- Formulario para agregar productos -->
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <form action="/producto/agregar" method="post" enctype="multipart/form-data"
                        class="p-4 shadow-sm rounded bg-white">
                        <h2 class="text-center mb-4">Agregar Producto</h2>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre:</label>
                            <input type="text" id="nombre" name="nombre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción:</label>
                            <textarea id="descripcion" name="descripcion" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="precio" class="form-label">Precio:</label>
                            <input type="number" id="precio" name="precio" class="form-control" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label for="stock" class="form-label">Stock:</label>
                            <input type="number" id="stock" name="stock" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="imagen" class="form-label">Imagen:</label>
                            <input type="file" id="imagen" name="imagen" class="form-control" accept="image/*" required>
                        </div>
                        <button type="submit" class="btn btn-warning w-100">Agregar</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Lista de productos -->
        <h2 class="mt-5 text-center">Productos Existentes</h2>
        <div class="row">
            <?php foreach ($productos as $producto): ?>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card shadow-sm my-3">
                    <?php if (!empty($producto['imagen'])): ?>
                    <img src="/productos/<?= esc($producto['imagen']) ?>" class="card-img-top custom-img" alt="<?= esc($producto['nombre']) ?>">
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= esc($producto['nombre']) ?></h5>
                        <p class="card-text"><?= esc($producto['descripcion']) ?></p>
                        <p class="text-warning">Precio: $<?= esc($producto['precio']) ?></p>
                        <p class="text-success">Stock: <?= esc($producto['stock']) ?></p>
                        <div class="d-flex gap-2">
                            <!-- Botón para mostrar el modal de edición -->
                            <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#editModal<?= $producto['id'] ?>">Editar</button>

                            <!-- Formulario para eliminar productos -->
                            <form action="/producto/eliminar/<?= esc($producto['id']) ?>" method="get" class="w-100">
                                <button type="submit" class="btn btn-outline-danger w-100">Eliminar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de edición -->
            <div class="modal fade" id="editModal<?= $producto['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $producto['id'] ?>" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel<?= $producto['id'] ?>">Editar Producto</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="/producto/editar/<?= esc($producto['id']) ?>" method="post" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="nombre<?= $producto['id'] ?>" class="form-label">Nombre:</label>
                                    <input type="text" id="nombre<?= $producto['id'] ?>" name="nombre" class="form-control" value="<?= esc($producto['nombre']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="descripcion<?= $producto['id'] ?>" class="form-label">Descripción:</label>
                                    <textarea id="descripcion<?= $producto['id'] ?>" name="descripcion" class="form-control" rows="3" required><?= esc($producto['descripcion']) ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="precio<?= $producto['id'] ?>" class="form-label">Precio:</label>
                                    <input type="number" id="precio<?= $producto['id'] ?>" name="precio" class="form-control" step="0.01" value="<?= esc($producto['precio']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="stock<?= $producto['id'] ?>" class="form-label">Stock:</label>
                                    <input type="number" id="stock<?= $producto['id'] ?>" name="stock" class="form-control" value="<?= esc($producto['stock']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="imagen<?= $producto['id'] ?>" class="form-label">Imagen:</label>
                                    <?php if (!empty($producto['imagen'])): ?>
                                        <img src="/productos/<?= esc($producto['imagen']) ?>" alt="Imagen del producto" style="max-width: 100px;">
                                    <?php endif; ?>
                                    <input type="file" id="imagen<?= $producto['id'] ?>" name="imagen" class="form-control" accept="image/*">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-warning">Guardar Cambios</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-4">
            <a href="/dashboard" class="btn btn-secondary">Volver</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
