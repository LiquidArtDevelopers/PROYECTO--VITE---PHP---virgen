const simbolos = "0123456789ｦｧｨｩｪｫｬｭｮｯｱｲｳｴｵｶｷｸｹｺｻｼｽｾｿﾀﾁﾂﾃﾄﾅﾆﾇﾈﾉﾊﾋﾌﾍﾎﾏﾐﾑﾒﾓﾔﾕﾖﾗﾘﾙﾚﾛﾜﾝ";
const colores = ["#178c41", "#2dc55d", "#46ed77", "#87ff9d", "#e2ffe5"];
const intervalo = 32;

function azar(minimo, maximo) {
    return minimo + Math.random() * (maximo - minimo);
}

function prepararSimbolos(paso, altoFila, escala) {
    const fichaAncho = Math.ceil((paso + 6) * escala);
    const fichaAlto = Math.ceil((altoFila + 6) * escala);
    const mapa = document.createElement("canvas");
    mapa.width = fichaAncho * simbolos.length;
    mapa.height = fichaAlto * colores.length;

    const contexto = mapa.getContext("2d");
    contexto.font = `600 ${paso * escala}px "MS Gothic", "Noto Sans Mono CJK JP", monospace`;
    contexto.textAlign = "center";
    contexto.textBaseline = "middle";

    colores.forEach((color, nivel) => {
        contexto.fillStyle = color;
        contexto.shadowColor = nivel === colores.length - 1 ? "#4dff78" : "transparent";
        contexto.shadowBlur = 3 * escala;
        for (let indice = 0; indice < simbolos.length; indice += 1) {
            contexto.save();
            contexto.translate((indice + .5) * fichaAncho, (nivel + .5) * fichaAlto);
            // La katakana se lee en espejo y los números conservan su orientación.
            if (indice >= 10) contexto.scale(-1, 1);
            contexto.fillText(simbolos[indice], 0, 0);
            contexto.restore();
        }
    });

    return { mapa, fichaAncho, fichaAlto };
}

function iniciarLluvia(lienzo, contexto) {
    const movimientoReducido = window.matchMedia("(prefers-reduced-motion: reduce)");
    const pausa = lienzo.parentElement.querySelector("[data-lluvia-pausa]");
    let pausada = pausa?.getAttribute("aria-pressed") === "true";
    let visible = !("IntersectionObserver" in window);
    let solicitud = 0;
    let anterior = 0;
    let ancho = 0;
    let alto = 0;
    let paso = 0;
    let altoFila = 0;
    let filas = 0;
    let escala = 0;
    let columnas = [];
    let fichas;

    function pintar() {
        const { mapa, fichaAncho, fichaAlto } = fichas;
        const glifoAncho = fichaAncho / escala;
        const glifoAlto = fichaAlto / escala;
        const nivelCabeza = colores.length - 1;
        contexto.clearRect(0, 0, ancho, alto);

        columnas.forEach((columna, indice) => {
            const cabeza = Math.floor(columna.cabeza);
            const inicio = Math.max(0, cabeza - columna.cola);
            const fin = Math.min(filas - 1, cabeza);
            const x = (indice + .5) * paso - glifoAncho / 2;

            for (let fila = inicio; fila <= fin; fila += 1) {
                const distancia = cabeza - fila;
                const simbolo = columna.simbolos[fila];
                const nivel = Math.floor((1 - distancia / columna.cola) * nivelCabeza);
                const y = (fila + .5) * altoFila - glifoAlto / 2;
                contexto.globalAlpha = columna.intensidad * (1 - .8 * distancia / columna.cola);
                contexto.drawImage(mapa, simbolo * fichaAncho, nivel * fichaAlto, fichaAncho, fichaAlto, x, y, glifoAncho, glifoAlto);
            }
        });
    }

    function ajustar() {
        const caja = lienzo.getBoundingClientRect();
        const nuevoAncho = Math.round(caja.width);
        const nuevoAlto = Math.round(caja.height);
        if (!nuevoAncho || !nuevoAlto) return;

        // Limita píxeles y densidad de pantalla para no penalizar el scroll.
        const nuevaEscala = Math.min(window.devicePixelRatio || 1, 1.65, Math.sqrt(2e6 / (nuevoAncho * nuevoAlto)));
        if (nuevoAncho === ancho && nuevoAlto === alto && nuevaEscala === escala) return;

        ancho = nuevoAncho;
        alto = nuevoAlto;
        escala = nuevaEscala;
        lienzo.width = Math.round(ancho * escala);
        lienzo.height = Math.round(alto * escala);
        contexto.setTransform(escala, 0, 0, escala, 0, 0);
        paso = ancho < 720 ? 11 : 12;
        altoFila = paso + 1;
        filas = Math.ceil(alto / altoFila);
        fichas = prepararSimbolos(paso, altoFila, escala);

        columnas = Array.from({ length: Math.ceil(ancho / paso) }, () => ({
            cabeza: azar(-6, filas + 7),
            cola: Math.floor(azar(11, 27)),
            velocidad: azar(6, 15),
            intensidad: azar(.58, 1),
            simbolos: Array.from({ length: filas }, () => Math.floor(azar(0, simbolos.length))),
        }));
        pintar();
        sincronizar();
    }

    function fotograma(tiempo) {
        const transcurrido = tiempo - anterior;

        if (transcurrido >= intervalo) {
            const segundos = anterior ? Math.min(transcurrido, 80) / 1000 : 0;
            columnas.forEach((columna) => {
                columna.cabeza += columna.velocidad * segundos;

                if (columna.cabeza - columna.cola >= filas) {
                    columna.cabeza = -azar(0, filas / 2);
                    columna.velocidad = azar(6, 15);
                }
            });
            pintar();
            anterior = tiempo;
        }

        solicitud = window.requestAnimationFrame(fotograma);
    }

    function sincronizar() {
        if (pausa) pausa.hidden = movimientoReducido.matches;

        if (fichas && visible && !document.hidden && !movimientoReducido.matches && !pausada) {
            if (!solicitud) {
                anterior = 0;
                solicitud = window.requestAnimationFrame(fotograma);
            }
        } else if (solicitud) {
            window.cancelAnimationFrame(solicitud);
            solicitud = 0;
        }
    }

    if ("IntersectionObserver" in window) {
        const observador = new IntersectionObserver(([entrada]) => {
            visible = entrada.isIntersecting;
            sincronizar();
        });
        observador.observe(lienzo);
    }

    if ("ResizeObserver" in window) {
        new ResizeObserver(ajustar).observe(lienzo);
    }

    if (movimientoReducido.addEventListener) {
        movimientoReducido.addEventListener("change", sincronizar);
    } else {
        movimientoReducido.addListener(sincronizar);
    }

    document.addEventListener("visibilitychange", sincronizar);
    window.addEventListener("resize", ajustar);
    pausa?.addEventListener("click", () => {
        pausada = !pausada;
        pausa.setAttribute("aria-pressed", String(pausada));
        sincronizar();
    });
    ajustar();
}

export function moduloLluvia01(raiz = document) {
    raiz.querySelectorAll("canvas.moduloLluvia01").forEach((lienzo) => {
        if (lienzo.dataset.lluviaReady) return;

        const contexto = lienzo.getContext("2d");
        if (!contexto) return;

        lienzo.dataset.lluviaReady = "true";
        iniciarLluvia(lienzo, contexto);
    });
}
