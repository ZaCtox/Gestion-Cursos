<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cursos</title>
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
        <h2>Bienvenido a tus cursos</h2>
        <?php if (session()->get('user')['role'] === 'admin'): ?>
            <a href="<?= site_url('courses/create'); ?>" class="btn-admin">Añadir Nuevo Curso</a>

        <?php endif; ?>

        <section id="cursos">
    <?php foreach ($courses as $course): ?>
        <div class="curso">
            <h3><?= esc($course['name']); ?></h3>
            <p><?= esc($course['description']); ?></p>
            <div class="curso-contenedor">
                <?php if (session()->get('user')['role'] === 'client'): ?>
                    <a href="<?= site_url('courses/view/'.$course['id']); ?>" class="btn btn-block">Entrar</a>
                <?php else: ?>
                    <?php if (session()->get('user')['role'] === 'admin'): ?>
                        <a href="<?= site_url('courses/view/'.$course['id']); ?>" class="btn btn-admin">Entrar</a>
                        <a href="<?= site_url('courses/'.$course['id'].'/questionnaires'); ?>" class="btn btn-admin">Ver Cuestionario</a>
                        <a href="<?= site_url('courses/edit/'.$course['id']); ?>" class="btn btn-admin">Editar</a>
                        <a href="<?= site_url('courses/delete/'.$course['id']); ?>" class="btn btn-admin" onclick="return confirm('¿Estás seguro de que deseas eliminar este curso?')">Eliminar</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>

    </div>

    <script src="../../js/header.js"></script>
</body>
</html>
