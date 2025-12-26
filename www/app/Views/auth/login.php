<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academia</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="rectangulo">
        <h2 class="text-center">Iniciar Sesión</h2>
        <form action="/auth/loginProcess" method="POST">
                <label for="email">Correo Electrónico</label>
                <input type="text" id="email" name="email" placeholder="Ingresa tu Email" required>
                <label for="password">Contraseña</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Ingresa tu contraseña" required>
            <button type="submit" class="btn btn-primary">Entrar</button>
        </form>
        <div class="text-center mt-3">
            <p>Aún no tienes cuenta? <a href="register">Regístrate</a></p>
        </div>
    </div>
</body>
</html>
