<!--==================================================
                    CONTACTO
===================================================-->

<section id="contacto" class="relative overflow-hidden bg-[#F8FAFC] py-16 sm:py-20 lg:py-24">

    <!-- Decoración -->
    <div class="absolute -left-24 top-20 h-72 w-72 rounded-full bg-[#2FB344]/15 blur-3xl"></div>
    <div class="absolute -right-24 bottom-20 h-80 w-80 rounded-full bg-[#0F4C81]/15 blur-3xl"></div>

    <!-- Marca de agua -->
    <img src="<?= URL ?>/img/logo.png" alt="REMSALUD"
        class="pointer-events-none absolute left-1/2 top-1/2 z-0 w-[420px] -translate-x-1/2 -translate-y-1/2 select-none opacity-[0.035] grayscale sm:w-[560px] lg:w-[760px]">

    <div class="relative z-10 mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">

        <!-- Encabezado -->
        <div class="mx-auto mb-12 max-w-3xl text-center sm:mb-16">

            <span class="inline-flex rounded-full bg-[#11771E]/10 px-5 py-2 text-sm font-black text-[#11771E]">
                Contáctanos
            </span>

            <h2 class="mt-6 text-4xl font-black leading-tight text-slate-800 sm:text-5xl lg:text-6xl">
                Estamos para ayudarte
            </h2>

            <p class="mt-6 text-base leading-8 text-slate-600 sm:text-lg">
                Escríbenos y uno de nuestros asesores se comunicará contigo para resolver tus dudas o ayudarte a
                programar tu cita.
            </p>

        </div>

        <div class="grid gap-8 lg:grid-cols-2 lg:gap-12">

            <!-- Información -->
            <div class="relative overflow-hidden rounded-[2rem] bg-white p-7 shadow-xl sm:p-8 lg:p-10">

                <div class="absolute -right-16 -top-16 h-48 w-48 rounded-full bg-[#2FB344]/10 blur-2xl"></div>

                <div class="relative z-10 space-y-7">

                    <div class="flex flex-col gap-4 text-center sm:flex-row sm:text-left">
                        <div
                            class="mx-auto flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#11771E] text-white sm:mx-0">
                            <i data-lucide="map-pin" class="h-6 w-6"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-slate-800">Dirección</h3>
                            <p class="mt-2 leading-7 text-slate-600">Calle XX # XX - XX, Cúcuta - Norte de Santander</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-4 text-center sm:flex-row sm:text-left">
                        <div
                            class="mx-auto flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#11771E] text-white sm:mx-0">
                            <i data-lucide="phone" class="h-6 w-6"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-slate-800">Teléfono</h3>
                            <p class="mt-2 leading-7 text-slate-600">(607) XXX XXXX</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-4 text-center sm:flex-row sm:text-left">
                        <div
                            class="mx-auto flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#11771E] text-white sm:mx-0">
                            <i data-lucide="mail" class="h-6 w-6"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-slate-800">Correo</h3>
                            <p class="mt-2 break-words leading-7 text-slate-600">contacto@remsalud.com</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-4 text-center sm:flex-row sm:text-left">
                        <div
                            class="mx-auto flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#11771E] text-white sm:mx-0">
                            <i data-lucide="clock-3" class="h-6 w-6"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-slate-800">Horario</h3>
                            <p class="mt-2 leading-7 text-slate-600">Lunes a Sábado | 7:00 AM - 6:00 PM</p>
                        </div>
                    </div>

                </div>

                <a href="https://wa.me/573200000000" target="_blank"
                    class="relative z-10 mt-9 inline-flex w-full items-center justify-center gap-3 rounded-2xl bg-[#11771E] px-6 py-4 font-black text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:bg-[#0B5E16] hover:shadow-2xl">

                    <img src="<?= URL ?>/img/redes/whatsapp.png" alt="WhatsApp" class="h-6 w-6 object-contain">

                    <span>Escribir por WhatsApp</span>

                </a>
            </div>

            <!-- Formulario -->
            <form class="relative overflow-hidden rounded-[2rem] bg-white p-7 shadow-xl sm:p-8 lg:p-10">

                <div class="absolute -left-16 -bottom-16 h-48 w-48 rounded-full bg-[#0F4C81]/10 blur-2xl"></div>

                <div class="relative z-10 grid gap-5">

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Nombre completo
                        </label>
                        <input type="text" placeholder="Escribe tu nombre"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-slate-700 outline-none transition focus:border-[#11771E] focus:ring-4 focus:ring-green-100">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Correo electrónico
                        </label>
                        <input type="email" placeholder="correo@ejemplo.com"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-slate-700 outline-none transition focus:border-[#11771E] focus:ring-4 focus:ring-green-100">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Teléfono
                        </label>
                        <input type="text" placeholder="Número de contacto"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-slate-700 outline-none transition focus:border-[#11771E] focus:ring-4 focus:ring-green-100">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Mensaje
                        </label>
                        <textarea rows="5" placeholder="Escribe tu mensaje..."
                            class="w-full resize-none rounded-2xl border border-slate-200 bg-white px-5 py-4 text-slate-700 outline-none transition focus:border-[#11771E] focus:ring-4 focus:ring-green-100"></textarea>
                    </div>

                    <button type="submit"
                        class="rounded-2xl bg-[#11771E] py-4 font-black text-white shadow-lg transition hover:-translate-y-1 hover:bg-[#0B5E16]">
                        Enviar Mensaje
                    </button>

                </div>

            </form>

        </div>

        <!-- Mapa -->
        <div class="mt-10 overflow-hidden rounded-[2rem] bg-white p-2 shadow-xl sm:mt-12">

            <iframe src="https://www.google.com/maps/embed?pb="
                class="h-[300px] w-full rounded-[1.5rem] border-0 sm:h-[380px] lg:h-[450px]" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>

        </div>

    </div>

</section>