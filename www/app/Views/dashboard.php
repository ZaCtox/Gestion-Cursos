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
    <title>Administración</title>
</head>
<body class="bg-light">
    <div class="container mt-5 bg-white p-4 rounded shadow-sm">
        <h2 class="text-center text-warning fw-bold">Bienvenido al Panel de Administración</h2>
        <p class="text-center">¡Has iniciado sesión correctamente!</p>

        <!-- Mensajes de éxito o error -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success text-center fw-bold"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger text-center fw-bold"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <div class="text-center my-4">
            <a href="<?= base_url('admin') ?>" class="btn btn-success mx-2">Ver Catálogo</a>
            <a href="<?= base_url('register') ?>" class="btn btn-primary mx-2">Registrar Usuario</a>
            <a href="<?= base_url('/logout') ?>" class="btn btn-danger mx-2">Cerrar Sesión</a>
        </div>

        <h3 class="text-center mt-4 text-secondary">Lista de Usuarios</h3>
        <div class="table-responsive mt-3">
            <table class="table table-hover table-striped align-middle text-center">
                <thead class="table-secondary">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $user['id'] ?></td>
                            <td><?= esc($user['nombre']) ?></td>
                            <td><?= esc($user['email']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
