document.addEventListener("DOMContentLoaded", function() {
    const productos = document.querySelectorAll('.producto');
    
    productos.forEach(producto => {
        const stock = parseInt(producto.getAttribute('data-stock')); // Obtener el stock del producto
        const imagen = producto.querySelector('.imagen-producto'); // Obtener la imagen del producto
        const sinStockTexto = producto.querySelector('.sin-stock-texto'); // Obtener el texto "Sin Stock"
        const cantidadInput = producto.querySelector('input[name="cantidad"]'); // Obtener el input de cantidad
        const addToCartButton = producto.querySelector('button'); // Obtener el botón de añadir al carrito
        
        if (stock === 0) {
            // Cambiar la imagen a gris
            if (imagen) {
                imagen.style.filter = 'grayscale(100%)';
            }
            // Mostrar el texto de "Sin Stock"
            if (sinStockTexto) {
                sinStockTexto.style.display = 'block';
            }
            // Deshabilitar el input y el botón
            if (cantidadInput) {
                cantidadInput.disabled = true;
            }
            if (addToCartButton) {
                addToCartButton.disabled = true;
            }
        }
    });
});
