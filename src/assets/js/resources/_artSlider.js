export default function artSlider(root = document) {
    root.querySelectorAll(".artSlider01").forEach((carrusel) => {
        const pista = carrusel.querySelector("[data-slider-track]");
        const diapositivas = pista?.querySelectorAll("figure");

        if (carrusel.dataset.sliderReady || !diapositivas?.length) return;
        carrusel.dataset.sliderReady = "true";

        const indicadores = carrusel.querySelectorAll("[data-slider-dot]");
        const anterior = carrusel.querySelector("[data-slider-prev]");
        const siguiente = carrusel.querySelector("[data-slider-next]");
        const estado = carrusel.querySelector("[data-slider-status]");
        let posicion = 0;

        function mostrar(indice, anunciar = true) {
            posicion = (indice + diapositivas.length) % diapositivas.length;
            pista.style.transform = `translateX(-${posicion * 100}%)`;

            diapositivas.forEach((diapositiva, numero) => {
                diapositiva.inert = numero !== posicion;
                diapositiva.setAttribute("aria-hidden", String(numero !== posicion));
            });

            indicadores.forEach((indicador, numero) => {
                const activo = numero === posicion;
                indicador.setAttribute("aria-current", String(activo));
            });

            if (estado && anunciar) {
                estado.textContent = diapositivas[posicion].querySelector("figcaption").textContent;
            }
        }

        anterior?.addEventListener("click", () => mostrar(posicion - 1));
        siguiente?.addEventListener("click", () => mostrar(posicion + 1));
        indicadores.forEach((indicador, indice) => {
            indicador.addEventListener("click", () => mostrar(indice));
        });
        mostrar(0, false);
    });
}
