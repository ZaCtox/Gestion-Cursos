<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" type="image/png" href="img/icons/icons8-bicicleta-50.png">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/register.css"> <!-- Archivo CSS con los estilos proporcionados -->
</head>

<body>
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div id="registerUser" class="col-md-4">
            <h2 class="text-center">Login</h2>
            
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form method="POST" action="/loginPost">
                <div class="mb-3">
                    <label for="email" class="form-label">Correo electrónico:</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña:</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-success">Iniciar sesión</button>
                </div>
            </form>
            
            <p class="text-center mt-3">
            <a href="/" class="btn btn-secondary">Volver</a>
            </p>
        </div>
    </div>
</body>
</html>
