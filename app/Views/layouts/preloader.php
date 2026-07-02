<div id="preloader"
    class="fixed inset-0 z-[99999] flex items-center justify-center bg-white transition-all duration-700">

    <div class="px-6 text-center">

        <img src="<?= URL ?>/img/logofifa.jpg"
            alt="Mundial 2026"
            class="mx-auto w-72 animate-pulse">

        <h2 class="mt-8 text-3xl font-black text-[rgb(28,142,50)]">
            ¡Vivamos la pasión del Mundial!
        </h2>

        <div class="mt-8 flex flex-col items-center">

            <div class="relative flex h-24 w-24 items-center justify-center">

                <svg class="h-24 w-24 -rotate-90">
                    <circle cx="48" cy="48" r="40"
                        stroke="#E2E8F0"
                        stroke-width="8"
                        fill="none" />

                    <circle id="progressCircle"
                        cx="48" cy="48" r="40"
                        stroke="rgb(28,142,50)"
                        stroke-width="8"
                        fill="none"
                        stroke-linecap="round"
                        stroke-dasharray="251"
                        stroke-dashoffset="251" />
                </svg>

                <span id="progressText"
                    class="absolute text-xl font-black text-[rgb(28,142,50)]">
                    0%
                </span>

            </div>

            <p class="mt-5 text-base font-semibold text-slate-600">
                Cargando REMSALUD...
            </p>

        </div>

    </div>
</div>






<script>
document.addEventListener("DOMContentLoaded", () => {

    const preloader = document.getElementById("preloader");
    const circle = document.getElementById("progressCircle");
    const text = document.getElementById("progressText");

    if (!preloader || !circle || !text) return;

    const radius = 40;
    const circumference = 2 * Math.PI * radius;

    circle.style.strokeDasharray = circumference;
    circle.style.strokeDashoffset = circumference;

    let porcentaje = 0;

    // 3000 ms / 100 = 30 ms por cada 1%
    const intervalo = setInterval(() => {

        porcentaje++;

        text.textContent = porcentaje + "%";

        const offset = circumference - (porcentaje / 100) * circumference;

        circle.style.strokeDashoffset = offset;

        if (porcentaje >= 100) {

            clearInterval(intervalo);

            // Ocultar el preloader
            preloader.classList.add("opacity-0");

            setTimeout(() => {

                preloader.remove();

            }, 700);

        }

    }, 30);

});
</script>