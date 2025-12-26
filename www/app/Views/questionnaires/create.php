<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuestionario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/../css/style.css"> <!-- Enlace al CSS -->
</head>

<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card shadow border-0" style="width: 60%;"> <!-- Ajustamos el ancho al 60% -->
            <div class="card-header bg-secondary text-white text-center">
                <h1 class="h4 mb-0">Crear Cuestionario</h1>
            </div>
            <div class="card-body">
                <form method="post" action="/questionnaires/store">
                    <input type="hidden" name="course_id" value="<?= esc($courseId); ?>">

                    <div class="mb-3">
                        <label for="title" class="form-label">Título del Cuestionario</label>
                        <input type="text" id="title" name="title" class="form-control" required>
                    </div>

                    <h3>Preguntas:</h3>
                    <div id="questions-container">
                        <div class="question mb-3">
                            <label for="question_0" class="form-label">Pregunta</label>
                            <input type="text" id="question_0" name="questions[0][question_text]" class="form-control" required><br>

                            <label for="question_type_0" class="form-label">Tipo</label>
                            <select name="questions[0][question_type]" class="form-select" required>
                                <option value="selection">Selección</option>
                                <option value="development">Desarrollo</option>
                            </select><br>

                            <label for="options_0" class="form-label">Opciones (solo para selección, separadas por comas)</label>
                            <input type="text" name="questions[0][options]" class="form-control"><br>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-warning" onclick="addQuestion()">Agregar Pregunta</button><br>
                        <button type="submit" class="btn btn-danger">Guardar Cuestionario</button>
                        <a href="<?= site_url('courses'); ?>" class= "btn-admin">Volver</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let questionIndex = 1;
        function addQuestion() {
            const container = document.getElementById('questions-container');
            const newQuestion = `
                <div class="question mb-3">
                    <label for="question_${questionIndex}" class="form-label">Pregunta</label>
                    <input type="text" id="question_${questionIndex}" name="questions[${questionIndex}][question_text]" class="form-control" required><br>

                    <label for="question_type_${questionIndex}" class="form-label">Tipo</label>
                    <select name="questions[${questionIndex}][question_type]" class="form-select" required>
                        <option value="selection">Selección</option>
                        <option value="development">Desarrollo</option>
                    </select><br>

                    <label for="options_${questionIndex}" class="form-label">Opciones (solo para selección, separadas por comas)</label>
                    <input type="text" name="questions[${questionIndex}][options]" class="form-control"><br>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', newQuestion);
            questionIndex++;
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
