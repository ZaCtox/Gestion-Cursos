let lastScrollTop = 0; // Guarda la posición del scroll previa
const header = document.getElementById('main-header'); // Referencia al header

window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset || document.documentElement.scrollTop;

    if (currentScroll > lastScrollTop) {
        // Usuario está haciendo scroll hacia abajo
        header.style.top = '-100px'; // Oculta el header (ajusta el valor según la altura del header)
    } else {
        // Usuario está haciendo scroll hacia arriba
        header.style.top = '0'; // Muestra el header
    }

    lastScrollTop = currentScroll <= 0 ? 0 : currentScroll; // Asegura que el scroll no sea negativo
});