<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="/css/style.css"> <!-- Asegúrate de que el archivo CSS esté correctamente enlazado -->
</head>
<body>
    <div class="rectangulo">
        <h2>Regístrate</h2>
        <p>Recuerda que serás registrado como cliente</p>
        <form method="post" action="/auth/registerProcess">
            <input type="text" name="username" placeholder="Nombre de Usuario" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Registrarse</button>
        </form>
        <a href="/" class="btn-complete">Tengo Cuenta</a>
    </div>
</body>
</html>
