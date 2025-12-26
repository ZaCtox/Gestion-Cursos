<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curso de Plantas Comestibles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../css/style.css"> <!-- Enlace al CSS -->
</head>
<body>
<div class="header" id="main-header">
    <a href="<?= site_url('courses'); ?>">Inicio</a>
    <a href="<?= site_url('perfil'); ?>">Mi Perfil</a>
    <a href="<?= site_url('logout'); ?>">Cerrar Sesión</a>
</div>


    <div class="container d-flex flex-column align-items-center mt-4">
        <h2 class="text-center ">Curso de <?= esc($course['name']); ?></h2>
        <p class="text-center">
            Bienvenido a tu primer módulo. Aprende lo principal sobre <?= esc($course['name']); ?>, disfrútalo!.
        </p>

        <div class="video-container">
            <?php if (!empty($course['url'])): ?>
                <iframe 
                    src="https://www.youtube.com/embed/<?= esc(parse_url($course['url'], PHP_URL_QUERY)); ?>" 
                    allow="autoplay; encrypted-media" 
                    allowfullscreen>
                </iframe>
            <?php else: ?>
                <div class="placeholder"></div>
                <p class="mt-3">Este curso no tiene un video asociado.</p>
            <?php endif; ?>
        </div>

        <a href="<?= site_url('courses/'.$course['id'].'/questionnaires'); ?>" class="btn btn-danger mt-1">Ingresar a  los Cuestionarios</a>
    </div>
    <script src="../../js/header.js"></script>
</body>
</html>
