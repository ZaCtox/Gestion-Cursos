<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Curso</title>
    <link rel="stylesheet" type="text/css" href="/assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Agregar Nuevo Curso</h1>
        <form action="/cursos" method="POST">
            <label for="nombre_curso">Nombre del Curso</label>
            <input type="text" id="nombre_curso" name="nombre_curso" required>

            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="4" required></textarea>

            <label for="precio">Precio</label>
            <input type="number" id="precio" name="precio" step="0.01" required>

            <button type="submit">Guardar</button>
        </form>
    </div>
</body>
</html>
