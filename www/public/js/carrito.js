document.addEventListener('DOMContentLoaded', function () {
    // Función para obtener la cantidad total de productos en el carrito
    function actualizarContadorCarrito() {
        // Hacemos la solicitud AJAX al backend para obtener el conteo del carrito
        fetch('/carrito/getCarritoCount')  // Esta ruta debe apuntar a tu método getCarritoCount en el controlador
            .then(response => response.json())  // Suponemos que el backend devuelve un JSON
            .then(data => {
                const cartCountElement = document.getElementById('carrito-count');
                if (data.count > 0) {
                    cartCountElement.textContent = data.count; // Actualiza el contador
                    cartCountElement.style.display = 'inline'; // Muestra el contador
                } else {
                    cartCountElement.style.display = 'none'; // Oculta el contador si no hay productos
                }
            })
            .catch(error => console.error('Error al obtener el carrito:', error));
    }

    // Llamada inicial para actualizar el contador cuando se carga la página
    actualizarContadorCarrito();

    // También puedes llamar a esta función cuando se agreguen o eliminen productos del carrito
});
