<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../css/compra_exitosa.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@700&display=swap">
    <link rel="icon" type="image/png" href="../img/icons/icons8-bicicleta-50.png">
    <title>Compra!!</title>
</head>
<body>

    <header class="bg-ligth py-3">
        <div class="container text-center">
            <img src="../img/icons/icons8-bicicleta-50.png" alt="Logo Central Riders" class="img-fluid" style="max-width: 200px;">
        </div>
    </header>

    <main>
        <div class="container py-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="card-title text-center text-warning">Compra Exitosa</h2>
                    <p class="card-text text-center">Gracias, <strong><?= esc($nombre) ?></strong>. Tu compra ha sido procesada con éxito.</p>
                    
                    <h5><strong>Detalles de la compra:</strong></h5>
                    <ul class="list-unstyled">
                        <li><strong>Nombre:</strong> <?= esc($nombre) ?></li>
                        <li><strong>Dirección:</strong> <?= esc($direccion) ?></li>
                        <li><strong>Total:</strong> $<?= number_format($total ?? 0, 0) ?></li>
                    </ul>

                    <p class="text-center">¡Gracias por comprar con nosotros!</p>

                    <div class="text-center">
                        <a href="/" class="btn btn-secondary">Volver</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Vinculación con los scripts de Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-s3sjeqdH2hzHjAk/hFQmQu9hA3x1c9F9tnOh3aZDlDgmJ88fv01JsdTKQnsrkWpc" crossorigin="anonymous"></script>
</body>
</html>
