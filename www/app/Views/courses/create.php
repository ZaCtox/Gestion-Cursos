<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Curso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../css/style.css"> <!-- Enlace al CSS -->
</head>

<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card shadow border-0" style="width: 60%;"> <!-- Ajustamos el ancho al 60% -->
            <div class="card-header bg-secondary text-white text-center">
                <h1 class="h4 mb-0">Crear Curso</h1>
            </div>
            <div class="card-body">
                <form method="post" action="/courses/store">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre del Curso</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Nombre del curso" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción del Curso</label>
                        <textarea id="description" name="description" class="form-control" placeholder="Descripción" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Precio</label>
                        <input type="number" id="price" name="price" class="form-control" placeholder="Precio" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label for="url" class="form-label">URL del Video (YouTube)</label>
                        <input type="url" id="url" name="url" class="form-control" placeholder="https://youtube.com/..." required>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-danger">Guardar</button>
                        <a href="/courses" class="btn btn-outline-secondary">Regresar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
