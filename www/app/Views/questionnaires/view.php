<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($questionnaire['title']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5">
        <div class="card shadow-lg p-4">
            <div class="card-header bg-danger text-white text-center">
                <h1><?= esc($questionnaire['title']); ?></h1>
            </div>
            <div class="card-body">
                <form action="<?= site_url('questionnaires/submit/'.$questionnaire['id']); ?>" method="post">
                    <?php foreach ($questions as $question): ?>
                        <div class="mb-4">
                            <p><strong><?= esc($question['question_text']); ?></strong></p>
                            <?php if ($question['question_type'] === 'selection'): ?>
                                <ul class="list-group">
                                    <?php foreach (explode(',', $question['options']) as $option): ?>
                                        <li class="list-group-item">
                                            <input type="radio" name="answers[<?= $question['id']; ?>]" value="<?= esc($option); ?>" id="option-<?= $question['id'] . '-' . esc($option); ?>" class="form-check-input">
                                            <label for="option-<?= $question['id'] . '-' . esc($option); ?>" class="form-check-label"><?= esc($option); ?></label>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <textarea name="answers[<?= $question['id']; ?>]" rows="4" class="form-control mt-2" placeholder="Escribe tu respuesta..."></textarea>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    <button type="submit" class="btn btn-success btn-lg w-100">Enviar Respuestas</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
