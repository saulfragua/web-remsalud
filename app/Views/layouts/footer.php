<footer class="relative overflow-hidden bg-[#0F4C81] text-white">

    <!-- Fondos decorativos -->
    <div class="absolute -left-32 top-10 h-80 w-80 rounded-full bg-[#2FB344]/20 blur-3xl"></div>
    <div class="absolute -right-32 bottom-10 h-96 w-96 rounded-full bg-white/10 blur-3xl"></div>
    <div class="relative z-10 mx-auto max-w-7xl px-6">

    <!-- Logo Marca de Agua -->
    <img
        src="<?= URL ?>/img/logo.png"
        alt="REMSALUD"
        class="pointer-events-none absolute left-1/2 top-1/2 -z-10 w-[420px] -translate-x-1/2 -translate-y-1/2 opacity-[0.05] select-none md:w-[550px] lg:w-[700px]">

    <div class="grid items-center gap-12 lg:grid-cols-2">

        <!-- Tu contenido -->

    </div>

</div>

    <div class="relative z-10 mx-auto max-w-7xl px-6 py-20">

        <div class="grid gap-12 lg:grid-cols-4">

            <!-- Marca -->
            <div class="lg:col-span-1">

                <div class="rounded-3xl bg-white/95 p-6 shadow-2xl">
                    <img src="<?= URL ?>/img/logo2.png"
                        alt="REMSALUD"
                        class="h-20">
                </div>

                <p class="mt-6 leading-8 text-white/75">
                    Somos una IPS especializada en diagnóstico por imágenes,
                    consultas médicas especializadas y atención integral con
                    calidad, calidez humana y compromiso.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">

                    <?php
                    $redes = [
                        ['url' => 'https://facebook.com', 'img' => 'facebook.png', 'nombre' => 'Facebook'],
                        ['url' => 'https://instagram.com', 'img' => 'instagram.png', 'nombre' => 'Instagram'],
                        ['url' => 'https://youtube.com', 'img' => 'youtube.png', 'nombre' => 'YouTube'],
                        ['url' => 'https://linkedin.com', 'img' => 'linkedin.png', 'nombre' => 'LinkedIn'],
                    ];
                    ?>

                    <?php foreach ($redes as $red) : ?>
                        <a href="<?= $red['url'] ?>"
                            target="_blank"
                            class="group relative flex h-13 w-13 items-center justify-center rounded-2xl bg-white/10 backdrop-blur-md ring-1 ring-white/20 transition-all duration-300 hover:-translate-y-2 hover:bg-white hover:shadow-2xl">

                            <span class="absolute -top-10 rounded-lg bg-slate-950 px-3 py-1 text-xs font-semibold text-white opacity-0 transition-all duration-300 group-hover:-top-12 group-hover:opacity-100">
                                <?= $red['nombre'] ?>
                            </span>

                            <img src="<?= URL ?>/img/redes/<?= $red['img'] ?>"
                                alt="<?= $red['nombre'] ?>"
                                class="h-7 w-7 object-contain transition-transform duration-300 group-hover:scale-110">
                        </a>
                    <?php endforeach; ?>

                </div>

            </div>

            <!-- Servicios -->
            <div>
                <h3 class="mb-7 flex items-center gap-3 text-xl font-black">
                    <span class="h-10 w-1 rounded-full bg-[#2FB344]"></span>
                    Servicios
                </h3>

                <ul class="space-y-4 text-white/75">
                    <li><a href="#" class="transition hover:pl-2 hover:text-[#2FB344]">Consultas Especializadas</a></li>
                    <li><a href="#" class="transition hover:pl-2 hover:text-[#2FB344]">Ecografías</a></li>
                    <li><a href="#" class="transition hover:pl-2 hover:text-[#2FB344]">Rayos X</a></li>
                    <li><a href="#" class="transition hover:pl-2 hover:text-[#2FB344]">Laboratorio Clínico</a></li>
                    <li><a href="#" class="transition hover:pl-2 hover:text-[#2FB344]">Tomografía</a></li>
                </ul>
            </div>

            <!-- Enlaces -->
            <div>
                <h3 class="mb-7 flex items-center gap-3 text-xl font-black">
                    <span class="h-10 w-1 rounded-full bg-[#2FB344]"></span>
                    Enlaces
                </h3>

                <ul class="space-y-4 text-white/75">
                    <li><a href="<?= URL ?>/#inicio" class="transition hover:pl-2 hover:text-[#2FB344]">Inicio</a></li>
                    <li><a href="<?= URL ?>/#beneficios" class="transition hover:pl-2 hover:text-[#2FB344]">Beneficios</a></li>
                    <li><a href="<?= URL ?>/#especialidades" class="transition hover:pl-2 hover:text-[#2FB344]">Especialidades</a></li>
                    <li><a href="<?= URL ?>/#contacto" class="transition hover:pl-2 hover:text-[#2FB344]">Contacto</a></li>
                    <li><a href="<?= URL ?>/#contacto" class="transition hover:pl-2 hover:text-[#2FB344]">Tarjeta Preferencial</a></li>
                </ul>
            </div>

            <!-- Contacto -->
            <div>
                <h3 class="mb-7 flex items-center gap-3 text-xl font-black">
                    <span class="h-10 w-1 rounded-full bg-[#2FB344]"></span>
                    Contáctanos
                </h3>

                <ul class="space-y-5 text-white/75">

                    <li class="flex items-start gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10">
                            <i data-lucide="map-pin" class="h-5 w-5 text-[#2FB344]"></i>
                        </span>
                        <span>Cúcuta, Norte de Santander</span>
                    </li>

                    <li class="flex items-center gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10">
                            <i data-lucide="phone" class="h-5 w-5 text-[#2FB344]"></i>
                        </span>
                        <span>(+57) 320 000 0000</span>
                    </li>

                    <li class="flex items-center gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10">
                            <i data-lucide="mail" class="h-5 w-5 text-[#2FB344]"></i>
                        </span>
                        <span>info@remsalud.com</span>
                    </li>

                    <li class="flex items-center gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10">
                            <i data-lucide="clock-3" class="h-5 w-5 text-[#2FB344]"></i>
                        </span>
                        <span>Lun - Sáb | 7:00 AM - 7:00 PM</span>
                    </li>

                </ul>

                <a href="<?= URL ?>/#contacto"
                    class="mt-8 inline-flex items-center gap-3 rounded-2xl bg-[#2FB344] px-6 py-4 font-bold text-white shadow-xl transition hover:-translate-y-1 hover:bg-[#11771E]">
                    Agenda tu cita
                    <i data-lucide="arrow-right" class="h-5 w-5"></i>
                </a>

            </div>

        </div>

        <div class="my-12 border-t border-white/15"></div>

        <div class="flex flex-col items-center justify-between gap-4 text-center text-sm text-white/70 md:flex-row">

            <p>
                © <?= date('Y') ?> REMSALUD IPS. Todos los derechos reservados.
            </p>

<div class="flex items-center gap-3">

    <span class="text-white/70">
        Desarrollado por
    </span>

    <a href="https://wa.me/573209839356?text=Hola%20%F0%9F%91%8B,%20encontr%C3%A9%20su%20informaci%C3%B3n%20en%20la%20p%C3%A1gina%20de%20REMSALUD%20y%20me%20gustar%C3%ADa%20conocer%20m%C3%A1s%20sobre%20sus%20servicios%20de%20desarrollo%20de%20software."
        target="_blank"
        rel="noopener noreferrer"
        class="transition-all duration-300 hover:scale-105">

        <img
            src="<?= URL ?>/img/nova.png"
            alt="NOVA"
            class="h-10 w-auto object-contain opacity-90 transition-all duration-300 hover:opacity-100">

    </a>

</div>

        </div>

    </div>

</footer>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>
<script src="<?= URL ?>/js/navbar.js"></script>
<script src="<?= URL ?>/js/tarjeta.js"></script>
<script src="<?= URL ?>/js/inicio.js"></script>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
    AOS.init({
        once: true,
        duration: 800
    });
</script>

</body>

</html>