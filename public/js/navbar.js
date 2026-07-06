document.addEventListener('DOMContentLoaded', () => {

    const topbar = document.getElementById('topbar');
    const navbar = document.getElementById('navbar');
    const navbarSpace = document.getElementById('navbar-space');

    const openMenu = document.getElementById('open-menu');
    const closeMenu = document.getElementById('close-menu');
    const mobileMenu = document.getElementById('mobile-menu');
    const overlay = document.getElementById('overlay');
    const mobileLinks = document.querySelectorAll('.mobile-link');

    function abrirMenu() {
        mobileMenu?.classList.remove('right-[-100%]');
        mobileMenu?.classList.add('right-0');
        overlay?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function cerrarMenu() {
        mobileMenu?.classList.remove('right-0');
        mobileMenu?.classList.add('right-[-100%]');
        overlay?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function ajustarEspacioNavbar() {
        if (!navbar || !navbarSpace) return;
        navbarSpace.style.height = navbar.offsetHeight + 'px';
    }

    function controlarTopbar() {
        if (!topbar) return;

        if (window.scrollY > 10) {
            topbar.style.maxHeight = '0px';
            topbar.style.opacity = '0';
        } else {
            topbar.style.maxHeight = topbar.scrollHeight + 'px';
            topbar.style.opacity = '1';
        }

        setTimeout(ajustarEspacioNavbar, 310);
    }

    openMenu?.addEventListener('click', abrirMenu);
    closeMenu?.addEventListener('click', cerrarMenu);
    overlay?.addEventListener('click', cerrarMenu);

    mobileLinks.forEach(link => {
        link.addEventListener('click', cerrarMenu);
    });

    window.addEventListener('scroll', controlarTopbar);
    window.addEventListener('resize', () => {
        cerrarMenu();
        controlarTopbar();
        ajustarEspacioNavbar();
    });

    controlarTopbar();
    ajustarEspacioNavbar();

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

});