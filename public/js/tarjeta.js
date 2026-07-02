document.addEventListener("DOMContentLoaded", () => {

    const popup = document.getElementById("popupTarjeta");
    const cerrar = document.getElementById("cerrarPopupTarjeta");

    let popupVisible = false;

    function mostrarPopup() {

        if (popupVisible) return;

        popupVisible = true;

        popup.classList.remove("-translate-x-[130%]");
        popup.classList.add("translate-x-0");

        // Se oculta automáticamente a los 12 segundos
        setTimeout(() => {

            ocultarPopup();

        }, 12000);

    }

    function ocultarPopup() {

        popupVisible = false;

        popup.classList.remove("translate-x-0");
        popup.classList.add("-translate-x-[130%]");

    }

    // Primera aparición después de 5 segundos
    setTimeout(() => {

        mostrarPopup();

    }, 5000);

    // Cada 60 segundos vuelve a aparecer
    setInterval(() => {

        mostrarPopup();

    }, 120000);

    // Botón cerrar
    cerrar.addEventListener("click", () => {

        ocultarPopup();

    });

});