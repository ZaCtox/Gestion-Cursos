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
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@700&display=swap">
    <link rel="icon" type="image/png" href="img/icons/icons8-bicicleta-50.png">
    <title><?= $title ?? 'Tienda de Bicicletas' ?></title>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">
                <img src="img/icons/icons8-bicicleta-50.png" alt="Logo">
                Central Riders
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="/">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="quienes_somos">Quienes somos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ver">Catálogo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="mantenimiento">Mantenimiento</a>
                    </li>
                </ul>
                <a class="nav-item" href="carrito">
                    <img src="img/icons/carrito.png" alt="Carrito" id="carrito-icon">
                    <span class="badge bg-danger" id="carrito-count"></span> <!-- Inicia en 0 -->
                </a>
            </div>
        </div>
    </nav>
    <main>
    <!-- Contenido dinámico -->
    <div class="container mt-4">
        <?= $this->renderSection('content') ?>
    </div>
    </main>
    <footer class="footer bg-body-tertiary">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h4>Síguenos en nuestras redes sociales:</h4>
                    <ul class="list-inline redes">
                        <li class="list-inline-item">
                            <a href="https://www.facebook.com/" target="_blank">
                                <img src="img/icons/icons8-facebook-50.png" alt="Facebook" width="32" height="32">
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="https://www.instagram.com/" target="_blank">
                                <img src="img/icons/icons8-instagram-50.png" alt="Instagram" width="32" height="32">
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="https://api.whatsapp.com/send?phone=" target="_blank">
                                <img src="img/icons/icons8-whatsapp-50.png" alt="WhatsApp" width="32" height="32">
                            </a>
                        </li>
                    </ul>
                    <p>&copy; 2024 Central Riders</p>
                </div>
            </div>
        </div>
    </footer>
     <!-- Sección para JavaScript específico de cada vista -->
     <!-- Asegúrate de que el archivo JS esté incluido en el footer -->
    <?= $this->renderSection('scripts') ?>

    <!-- Incluyendo carrito.js -->
    <script src="js/carrito.js"></script>


</body>

</html>