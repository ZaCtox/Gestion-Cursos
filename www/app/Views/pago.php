<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
        <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/pago.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@700&display=swap">
    <link rel="icon" type="image/png" href="../img/icons/icons8-bicicleta-50.png">
    <title><?= $title ?? 'Tienda de Bicicletas' ?></title>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">
                <img src="../img/icons/icons8-bicicleta-50.png" alt="Logo">
                Central Riders
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="/">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="quienes_somos">Quienes somos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ver">Catálogo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="mantenimiento">Mantenimiento</a>
                    </li>
                </ul>
                <a class="nav-item" href="carrito">
                    <img src="../img/icons/carrito.png" alt="Carrito" id="carrito-icon">
                    <span class="badge bg-danger" id="carrito-count"></span> <!-- Inicia en 0 -->
                </a>
            </div>
        </div>
    </nav>
    <main>
<h2 class="text-center">Formulario de Pago</h2>
<form id="pago-form" action="/carrito/confirmarPago" method="post">
    <label for="pago_opcion">Selecciona Método de Pago:</label>
    <select id="pago_opcion" name="pago_opcion" required>
        <option value="credito">Tarjeta de Crédito</option>
        <option value="transferencia">Transferencia Bancaria</option>
    </select>
    <br><br>

    <!-- Formulario de pago con tarjeta -->
    <div id="tarjeta_pago" class="pago_metodo">
        <label for="nombre">Nombre en la Tarjeta:</label>
        <input type="text" id="nombre" name="nombre" required>
        <br><br>
        
        <label for="numero_tarjeta">Número de Tarjeta:</label>
        <input type="text" id="numero_tarjeta" name="numero_tarjeta" maxlength="16" required>
        <br><br>
        
        <label for="fecha_vencimiento">Fecha de Vencimiento:</label>
        <input type="month" id="fecha_vencimiento" name="fecha_vencimiento" required>
        <br><br>
        
        <label for="cvv">CVV:</label>
        <input type="number" id="cvv" name="cvv" maxlength="3" required>
        <br><br>
        
        <label for="direccion">Dirección de Envío:</label>
        <textarea id="direccion" name="direccion" required></textarea>
        <br><br>
    </div>

    <!-- Enlace para pago por transferencia -->
    <div id="transferencia_pago" class="pago_metodo" style="display:none;">
        <p>Para realizar el pago por transferencia, haz clic en el siguiente enlace para proceder:</p>
        <a href="https://wa.me/56981873771?text=<?= $mensaje ?>" id="whatsapp-link"  class="btn btn-warning">Enviar Mensaje de Pago por Transferencia</a>
        <p>Instrucciones: Realiza la transferencia al número de cuenta proporcionado y notifica el pago por WhatsApp.</p>
    </div>



    <button type="submit" id="submit-button">Confirmar Pago</button>
</form>

</main>
<footer class="footer bg-body-tertiary">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h4>Síguenos en nuestras redes sociales:</h4>
                    <ul class="list-inline redes">
                        <li class="list-inline-item">
                            <a href="https://www.facebook.com/" target="_blank">
                                <img src="../img/icons/icons8-facebook-50.png" alt="Facebook" width="32" height="32">
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="https://www.instagram.com/" target="_blank">
                                <img src="../img/icons/icons8-instagram-50.png" alt="Instagram" width="32" height="32">
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="https://api.whatsapp.com/send?phone=" target="_blank">
                                <img src="../img/icons/icons8-whatsapp-50.png" alt="WhatsApp" width="32" height="32">
                            </a>
                        </li>
                    </ul>
                    <p>&copy; 2024 Central Riders</p>
                </div>
            </div>
        </div>
    </footer>
<!-- Sección de scripts -->

<script src="../js/pago.js"></script>

