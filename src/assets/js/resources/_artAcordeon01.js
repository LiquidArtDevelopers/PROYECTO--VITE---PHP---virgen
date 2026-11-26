export function artAcordeon01(root = document) {
    const esEuskera = document.documentElement.lang.toLowerCase().startsWith("eu");
    const etiquetaAbrir = esEuskera ? "Gehiago erakutsi" : "Mostrar más";
    const etiquetaCerrar = esEuskera ? "Gutxiago erakutsi" : "Mostrar menos";

    root.querySelectorAll(".artAcordeon01 .mostrar").forEach((boton) => {
        const respuesta = boton.parentElement.querySelector(".respuesta");

        if (!respuesta || boton.dataset.acordeonReady) return;
        boton.dataset.acordeonReady = "true";
        boton.setAttribute("aria-expanded", String(respuesta.classList.contains("open")));
        if (respuesta.id) boton.setAttribute("aria-controls", respuesta.id);

        boton.addEventListener("click", () => {
            const visible = respuesta.classList.toggle("open");
            boton.setAttribute("aria-expanded", String(visible));
            boton.textContent = visible ? etiquetaCerrar : etiquetaAbrir;
        });

        if (boton.tagName !== "BUTTON") {
            boton.setAttribute("role", "button");
            boton.tabIndex = 0;
            boton.addEventListener("keydown", (evento) => {
                if (evento.key !== "Enter" && evento.key !== " ") return;
                evento.preventDefault();
                boton.click();
            });
        }
    });
}
