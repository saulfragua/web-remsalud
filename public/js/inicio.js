document.addEventListener('DOMContentLoaded', () => {

    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    const prev = document.getElementById('hero-prev');
    const next = document.getElementById('hero-next');

    if (!slides.length) return;

    let actual = 0;
    let intervalo = null;
    const tiempo = 6500;

    function mostrarSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.toggle('opacity-100', i === index);
            slide.classList.toggle('opacity-0', i !== index);
            slide.classList.toggle('active', i === index);
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle('w-9', i === index);
            dot.classList.toggle('w-3', i !== index);
            dot.classList.toggle('bg-[#2FB344]', i === index);
            dot.classList.toggle('bg-white/50', i !== index);
        });

        actual = index;

        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    function siguienteSlide() {
        mostrarSlide((actual + 1) % slides.length);
    }

    function anteriorSlide() {
        mostrarSlide((actual - 1 + slides.length) % slides.length);
    }

    function iniciarAutoPlay() {
        detenerAutoPlay();
        intervalo = setInterval(siguienteSlide, tiempo);
    }

    function detenerAutoPlay() {
        if (intervalo) clearInterval(intervalo);
    }

    next?.addEventListener('click', () => {
        siguienteSlide();
        iniciarAutoPlay();
    });

    prev?.addEventListener('click', () => {
        anteriorSlide();
        iniciarAutoPlay();
    });

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            mostrarSlide(index);
            iniciarAutoPlay();
        });
    });

    let inicioX = 0;

    document.getElementById('hero-slider')?.addEventListener('touchstart', (e) => {
        inicioX = e.touches[0].clientX;
    });

    document.getElementById('hero-slider')?.addEventListener('touchend', (e) => {
        const finX = e.changedTouches[0].clientX;
        const diferencia = inicioX - finX;

        if (Math.abs(diferencia) > 60) {
            diferencia > 0 ? siguienteSlide() : anteriorSlide();
            iniciarAutoPlay();
        }
    });

    mostrarSlide(actual);
    iniciarAutoPlay();

});