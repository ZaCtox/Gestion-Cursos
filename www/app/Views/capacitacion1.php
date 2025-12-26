<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Capacitación - Cuidado de Plantas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
        }
        .header {
            display: flex;
            justify-content: space-around;
            background-color: #007bff;
            padding: 10px;
            color: white;
        }
        .header a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        .curso-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .curso-container h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        .video-container iframe {
            width: 100%;
            height: 400px;
            border: none;
        }
        .btn-complete {
            display: block;
            width: 100%;
            padding: 10px;
            text-align: center;
            background-color: #28a745;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            margin-top: 20px;
            text-decoration: none;
        }
        .btn-complete:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

    <div class="header">
        <a href="<?= site_url('courses'); ?>">Inicio</a>
        <a href="<?= site_url('perfil'); ?>">Mi Perfil</a>
        <a href="<?= site_url('logout'); ?>">Cerrar Sesión</a>
    </div>

    <div class="curso-container">
        <h1>Curso de Cuidado de Plantas</h1>
        <p>Bienvenido a tu primer módulo. Aprende lo principal sobre el cuidado de las plantas.</p>

        <div class="video-container">
            <iframe 
                src="https://www.youtube.com/embed/Y1jTRsBRh3g" 
                allow="autoplay; encrypted-media" 
                allowfullscreen>
            </iframe>
        </div>

        <a href="<?= site_url('cuestionario'); ?>" class="btn-complete">Ingresar al Cuestionario</a>
    </div>

</body>
</html>
