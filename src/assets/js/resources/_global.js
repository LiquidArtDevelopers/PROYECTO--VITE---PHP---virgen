import "./_nav01.js";

const desktopMotion = window.matchMedia("(min-width: 800px) and (hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)");
let stopScrollSmoother;

async function updateScrollSmoother() {
    if (!desktopMotion.matches) {
        stopScrollSmoother?.();
        stopScrollSmoother = undefined;
        return;
    }

    if (!stopScrollSmoother) {
        const { scrollSmoother } = await import("./_scrollSmoother.js");

        if (desktopMotion.matches && !stopScrollSmoother) {
            stopScrollSmoother = scrollSmoother();
        }
    }
}

desktopMotion.addEventListener?.("change", updateScrollSmoother);
updateScrollSmoother();
