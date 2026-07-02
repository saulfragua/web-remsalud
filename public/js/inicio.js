document.addEventListener('DOMContentLoaded', () => {

    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    const prev = document.getElementById('hero-prev');
    const next = document.getElementById('hero-next');

    let indexActual = 0;
    let intervalo = null;

    function mostrarSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.toggle('opacity-100', i === index);
            slide.classList.toggle('opacity-0', i !== index);
            slide.classList.toggle('active', i === index);
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle('w-8', i === index);
            dot.classList.toggle('w-3', i !== index);
            dot.classList.toggle('bg-white', i === index);
            dot.classList.toggle('bg-white/40', i !== index);
        });

        indexActual = index;
    }

    function siguienteSlide() {
        mostrarSlide((indexActual + 1) % slides.length);
    }

    function anteriorSlide() {
        mostrarSlide((indexActual - 1 + slides.length) % slides.length);
    }

    function iniciarAutoplay() {
        intervalo = setInterval(siguienteSlide, 5000);
    }

    function reiniciarAutoplay() {
        clearInterval(intervalo);
        iniciarAutoplay();
    }

    next?.addEventListener('click', () => {
        siguienteSlide();
        reiniciarAutoplay();
    });

    prev?.addEventListener('click', () => {
        anteriorSlide();
        reiniciarAutoplay();
    });

    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            mostrarSlide(i);
            reiniciarAutoplay();
        });
    });

    mostrarSlide(indexActual);
    iniciarAutoplay();

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

});