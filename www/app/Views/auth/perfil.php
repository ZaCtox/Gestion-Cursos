<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container my-5">
        <div class="card">
            <div class="card-header bg-danger text-white text-center">
                <h2>Mi Perfil</h2>
            </div>
            <div class="card-body">
                <?php if (session()->has('user')): ?>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Nombre de usuario:</strong></div>
                        <div class="col-md-8"><?= esc(session()->get('user')['username']); ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Correo electrónico:</strong></div>
                        <div class="col-md-8"><?= esc(session()->get('user')['email']); ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Rol:</strong></div>
                        <div class="col-md-8"><?= esc(session()->get('user')['role']); ?></div>
                    </div>
                    <div class="d-flex justify-content-start">
                        <a href="<?= site_url('courses'); ?>" class="btn btn-secondary">Volver</a>
                    </div>
                    <div class="d-flex justify-content-end">
                        <a href="<?= site_url('logout'); ?>" class="btn btn-danger">Cerrar sesión</a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning" role="alert">
                        No has iniciado sesión. <a href="<?= site_url('auth/login'); ?>">Inicia sesión aquí</a>.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
