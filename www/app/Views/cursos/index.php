<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Cursos</title>
    <link rel="stylesheet" type="text/css" href="/assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Lista de Cursos</h1>
        <a href="/logout" class="btn btn-danger">Cerrar Sesión</a>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre del Curso</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cursos as $curso): ?>
                    <tr>
                        <td><?= $curso['id_curso'] ?></td>
                        <td><?= $curso['nombre_curso'] ?></td>
                        <td><?= $curso['descripcion'] ?></td>
                        <td><?= $curso['precio'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <a href="create" class="btn btn-danger">Crear</a>
</body>
</html>
