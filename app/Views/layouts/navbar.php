<header id="navbar" class="fixed top-0 left-0 z-[900] w-full bg-white shadow-lg">

    <div id="topbar"
        class="overflow-hidden bg-[#0F4C81] text-white transition-all duration-300 ease-in-out"
        style="max-height: 70px; opacity: 1;">

        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-2 text-sm sm:flex-row sm:items-center sm:justify-between sm:px-6">

            <div class="flex flex-wrap items-center justify-center gap-3 sm:justify-start">
                <div class="flex items-center gap-2">
                    <i data-lucide="phone-call" class="h-4 w-4 text-[#2FB344]"></i>
                    <span class="font-medium">Escríbenos o Llámanos:</span>
                </div>

                <a href="https://wa.me/573241000103"
                    target="_blank"
                    class="flex items-center gap-2 transition hover:text-[#2FB344]">
                    <i data-lucide="message-circle" class="h-4 w-4"></i>
                    <span>(+57) 324 100 01 03</span>
                </a>
            </div>


            <div class="flex items-center gap-3">

                <span class="font-medium">
                    Síguenos:
                </span>

                <a href="https://facebook.com/remsalud"
                    target="_blank"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-white/30 transition hover:scale-110 hover:bg-white">

                    <img
                        src="<?= URL ?>/img/redes/facebook.png"
                        alt="Facebook"
                        class="h-5 w-5 object-contain">

                </a>

                <a href="https://instagram.com/remsalud"
                    target="_blank"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-white/30 transition hover:scale-110 hover:bg-white">

                    <img
                        src="<?= URL ?>/img/redes/instagram.png"
                        alt="Instagram"
                        class="h-5 w-5 object-contain">

                </a>

                <a href="https://linkedin.com/company/remsalud"
                    target="_blank"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-white/30 transition hover:scale-110 hover:bg-white">

                    <img
                        src="<?= URL ?>/img/redes/linkedin.png"
                        alt="LinkedIn"
                        class="h-5 w-5 object-contain">

                </a>

                <!-- TikTok -->
                <a href="#" target="_blank"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-white/30 transition hover:scale-110 hover:bg-white">

                    <img
                        src="<?= URL ?>/img/redes/tiktok.png"
                        alt="TikTok"
                        class="h-5 w-5">

                </a>

                <!-- YouTube -->
                <a href="#" target="_blank"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-white/30 transition hover:scale-110 hover:bg-white">

                    <img
                        src="<?= URL ?>/img/redes/youtube.png"
                        alt="YouTube"
                        class="h-5 w-5">

                </a>

                <!-- X (Twitter) -->
                <a href="#" target="_blank"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-white/30 transition hover:scale-110 hover:bg-white">

                    <img
                        src="<?= URL ?>/img/redes/x.png"
                        alt="X"
                        class="h-5 w-5">

                </a>

            </div>
        </div>

    </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="relative flex items-center justify-between py-4">

            <button id="open-menu" class="z-20 text-4xl text-slate-700 lg:hidden">
                ☰
            </button>

            <a href="<?= URL ?>"
                class="absolute left-1/2 -translate-x-1/2 lg:static lg:translate-x-0">
                <img src="<?= URL ?>/img/logo2.png" alt="Logo" class="h-12 sm:h-14">
            </a>

            <nav class="hidden lg:flex items-center gap-8 font-semibold text-slate-700">
                <a href="#inicio" class="hover:text-[#11771E] transition">Inicio</a>
                <a href="#beneficios" class="hover:text-[#11771E] transition">Beneficios</a>
                <a href="#especialidades" class="hover:text-[#11771E] transition">Especialidades</a>
                <a href="#procedimientos" class="hover:text-[#11771E] transition">Procedimientos</a>
                <a href="#contacto" class="hover:text-[#11771E] transition">Contacto</a>

                <a href="<?= URL ?>/login/index"
                    class="flex items-center gap-2 transition hover:text-[#11771E]">
                    <i data-lucide="circle-user-round" class="h-5 w-5 text-[#11771E]"></i>
                    <span>Mi cuenta</span>
                </a>
            </nav>

            <a href="#contacto"
                class="hidden rounded-xl bg-[#11771E] px-6 py-3 font-bold text-white shadow-md transition hover:bg-[#0B5E16] lg:inline-flex">
                Solicitar Tarjeta
            </a>

            <div class="w-10 lg:hidden"></div>

        </div>
    </div>
</header>

<div id="navbar-space" class="h-[130px]"></div>

<div id="mobile-menu"
    class="fixed top-0 right-[-100%] z-[999] h-screen w-80 max-w-[85%] bg-white shadow-2xl transition-all duration-500 lg:hidden">

    <div class="flex items-center justify-between border-b p-6">
        <img src="<?= URL ?>/img/logo2.png" alt="Logo" class="h-14">

        <button id="close-menu" class="text-3xl text-slate-700">
            ✕
        </button>
    </div>

    <nav class="flex flex-col gap-6 p-8 text-lg font-semibold text-slate-700">
        <a href="#inicio" class="mobile-link hover:text-[#11771E]">Inicio</a>
        <a href="#beneficios" class="mobile-link hover:text-[#11771E]">Beneficios</a>
        <a href="#especialidades" class="mobile-link hover:text-[#11771E]">Especialidades</a>
        <a href="#procedimientos" class="mobile-link hover:text-[#11771E]">Procedimientos</a>
        <a href="#contacto" class="mobile-link hover:text-[#11771E]">Contacto</a>

        <a href="<?= URL ?>/login/index"
            class="mobile-link flex items-center gap-3 transition hover:text-[#11771E]">
            <i data-lucide="circle-user-round" class="h-5 w-5 text-[#11771E]"></i>
            <span>Mi cuenta</span>
        </a>

        <a href="#contacto"
            class="mt-6 rounded-xl bg-[#11771E] py-4 text-center font-bold text-white hover:bg-[#0B5E16]">
            Solicitar Tarjeta
        </a>
    </nav>
</div>