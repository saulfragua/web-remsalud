<div id="popupTarjeta"
    class="fixed left-6 bottom-6 z-[9998] w-[500px] max-w-[92%] -translate-x-[130%] rounded-3xl bg-white shadow-2xl transition-all duration-700">

    <button id="cerrarPopupTarjeta"
        class="absolute right-5 top-5 text-2xl text-slate-400 transition hover:text-red-500">
        <i class="bi bi-x-lg"></i>
    </button>

    <div class="flex flex-col items-center gap-6 p-6 md:flex-row">

        <img src="<?= URL ?>/img/medicos.png"
            alt="Tarjeta Preferencial REMSALUD"
            class="h-44 object-contain">

        <div>
            <span class="rounded-full bg-green-100 px-4 py-1 text-sm font-bold text-[rgb(28,142,50)]">
                TARJETA PREFERENCIAL
            </span>

            <h3 class="mt-4 text-2xl font-black text-slate-800">
                ¿Aún no tienes tu Tarjeta Preferencial?
            </h3>

            <p class="mt-3 leading-7 text-slate-600">
                Déjanos tus datos y un asesor te contactará para orientarte.
            </p>

            <a href="#contacto"
                class="mt-5 inline-flex rounded-xl bg-[rgb(28,142,50)] px-6 py-3 font-bold text-white transition hover:bg-green-700">
                Quiero mi tarjeta
            </a>
        </div>

    </div>
</div>