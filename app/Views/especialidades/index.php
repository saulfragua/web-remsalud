<section id="especialidades" class="relative overflow-hidden bg-[rgb(28,142,50)] py-24 text-white">

    <!-- Fondo decorativo -->
    <div class="absolute inset-0 opacity-10"
        style="background-image: radial-gradient(circle at 20px 20px, #ffffff 2px, transparent 2px); background-size: 80px 80px;">
    </div>

    <div class="relative z-10 mx-auto max-w-7xl px-6">

        <div class="mx-auto max-w-3xl text-center">
            <h2 class="text-4xl font-black md:text-5xl">
                Beneficios de la Tarjeta Preferencial
            </h2>

            <p class="mt-5 text-lg font-medium text-teal-100">
                Descubre todo lo que puedes disfrutar con la Tarjeta Preferencial REMSALUD: descuentos exclusivos,
                acceso a especialidades médicas, ayudas diagnósticas y mucho más.
            </p>
        </div>

        <!-- Menú de servicios -->
        <div class="mt-16 grid grid-cols-2 gap-8 border-b border-white/40 pb-10 md:grid-cols-3 lg:grid-cols-6">

            <div class="text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#35D6C3] text-[#005246]">
                    <i data-lucide="stethoscope" class="h-8 w-8"></i>
                </div>
                <p class="mt-4 font-bold leading-tight text-[#35D6C3]">Consultas<br>médicas</p>
            </div>

            <div class="text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-white text-[#005246]">
                    <i data-lucide="clipboard-plus" class="h-8 w-8"></i>
                </div>
                <p class="mt-4 font-bold leading-tight">Ayudas<br>diagnósticas</p>
            </div>

            <div class="text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-white text-[#005246]">
                    <i data-lucide="hand-heart" class="h-8 w-8"></i>
                </div>
                <p class="mt-4 font-bold leading-tight">Procedimientos<br>médicos</p>
            </div>

            <div class="text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-white text-[#005246]">
                    <i data-lucide="briefcase-medical" class="h-8 w-8"></i>
                </div>
                <p class="mt-4 font-bold leading-tight">Servicios<br>domiciliarios</p>
            </div>

            <div class="text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-white text-[#005246]">
                    <i data-lucide="pill-bottle" class="h-8 w-8"></i>
                </div>
                <p class="mt-4 font-bold leading-tight">Red de<br>farmacias</p>
            </div>

            <div class="text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-white text-[#005246]">
                    <i data-lucide="package-check" class="h-8 w-8"></i>
                </div>
                <p class="mt-4 font-bold leading-tight">Paquetes<br>integrales</p>
            </div>

        </div>

        <!-- Contenido -->
        <div class="mt-14 grid items-center gap-14 lg:grid-cols-2">

            <div>
                <h3 class="text-4xl font-black leading-tight md:text-5xl">
                    Con tu Tarjeta Preferencial accedes a una amplia gama de servicios médicos
                </h3>

                <div class="mt-10 space-y-7 text-lg leading-8 text-teal-100">

                    <p class="flex gap-3">
                        <i data-lucide="check" class="mt-1 h-5 w-5 shrink-0 text-[#35D6C3]"></i>
                        <span>
                            Con tu Tarjeta Preferencial disfruta de descuentos en consultas médicas generales, especializadas y subespecializadas.
                        </span>
                    </p>

                    <p class="flex gap-3">
                        <i data-lucide="check" class="mt-1 h-5 w-5 shrink-0 text-[#35D6C3]"></i>
                        <span>
                            Accede a más de 15 especialidades y subespecialidades médicas con tarifas preferenciales.
                        </span>
                    </p>

                    <p class="flex gap-3">
                        <i data-lucide="check" class="mt-1 h-5 w-5 shrink-0 text-[#35D6C3]"></i>
                        <span>
                            Obtén atención presencial y accede a beneficios exclusivos en los servicios de REMSALUD.
                        </span>
                    </p>

                </div>

                <a href="#contacto"
                    class="mt-10 inline-flex items-center gap-3 rounded-full bg-orange-400 px-7 py-4 font-bold text-white shadow-lg transition hover:scale-105 hover:bg-orange-500">
                    Quiero mi Tarjeta Preferencial
                    <i data-lucide="arrow-right" class="h-5 w-5"></i>
                </a>
            </div>

            <!-- Imagen / tarjeta visual -->
            <div class="relative">

                <div class="overflow-hidden rounded-[28px] bg-[#35D6C3] p-4 shadow-2xl">
                    <img src="<?= URL ?>/img/medico.jpg"
                        alt="Consultas médicas REMSALUD"
                        class="h-[430px] w-full rounded-[22px] object-cover">
                </div>

                <div class="absolute -right-4 top-6 hidden w-48 overflow-hidden rounded-3xl bg-gradient-to-b from-sky-100 to-sky-50 shadow-2xl md:block">

                    <!-- Encabezado -->

                    <div class="flex justify-center pt-5">

                        <span class="rounded-full bg-[rgb(28,142,50)] px-6 py-2 text-lg font-bold text-white shadow-lg">
                            Pediatría
                        </span>

                    </div>

                    <!-- Imagen -->

                    <div class="mt-5 px-4">

                        <img
                            src="<?= URL ?>/img/pediatria-avion.png"
                            alt="Pediatría"
                            class="mx-auto w-full rounded-2xl object-contain">

                    </div>

                </div>

                <div class="absolute -right-6 top-52 hidden rounded-full bg-white px-6 py-3 font-bold text-purple-500 shadow-xl md:flex">
                    + 15 especialidades
                </div>

                <div class="absolute -bottom-4 -right-4 hidden w-52 rounded-2xl border border-white/30 bg-white/15 p-5 backdrop-blur-md md:block">
                    <div class="space-y-4 text-sm">

                        <div class="flex items-center gap-3">
                            <i data-lucide="stethoscope" class="h-5 w-5 text-[#35D6C3]"></i>
                            <span>Consultas Especializadas</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <i data-lucide="badge-percent" class="h-5 w-5 text-[#35D6C3]"></i>
                            <span>Descuentos Exclusivos</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <i data-lucide="microscope" class="h-5 w-5 text-[#35D6C3]"></i>
                            <span>Ayudas Diagnósticas</span>
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </div>
</section>