<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuestionarios del Curso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container my-5">
        <h1 class="mb-4">Cuestionarios del Curso</h1>

        <a href="<?= site_url('courses'); ?>" class="btn btn-outline-secondary mb-3">Volver a Cursos</a>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Lista de Cuestionarios</h5>
                <ul class="list-group">
                    <?php foreach ($questionnaires as $questionnaire): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= esc($questionnaire['title']); ?>
                            <a href="<?= site_url('questionnaires/view/'.$questionnaire['id']); ?>" class="btn btn-info btn-sm">Realizar Cuestionario</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <?php if (session()->get('user')['role'] === 'admin'): ?>
            <a href="<?= site_url('courses/'.$courseId.'/questionnaires/create'); ?>" class="btn btn-danger mt-3">Crear Cuestionario</a>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
