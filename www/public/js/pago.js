document.addEventListener('DOMContentLoaded', function() {
    const pagoOpcion = document.getElementById('pago_opcion');
    const tarjetaPago = document.getElementById('tarjeta_pago');
    const transferenciaPago = document.getElementById('transferencia_pago');

    // Función para cambiar entre los métodos de pago
    pagoOpcion.addEventListener('change', function() {
        if (pagoOpcion.value === 'credito') {
            tarjetaPago.style.display = 'block';
            transferenciaPago.style.display = 'none';
        } else if (pagoOpcion.value === 'transferencia') {
            tarjetaPago.style.display = 'none';
            transferenciaPago.style.display = 'block';
        }
    });

    // Inicializar la opción por defecto
    if (pagoOpcion.value === 'credito') {
        tarjetaPago.style.display = 'block';
        transferenciaPago.style.display = 'none';
    }
    
});
