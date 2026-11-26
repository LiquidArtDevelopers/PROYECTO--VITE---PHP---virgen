function initNav01() {
    document.querySelectorAll("[data-nav01]").forEach((nav) => {
        const toggle = nav.querySelector("[data-nav01-toggle]");

        if (!toggle?.hidden) {
            return;
        }

        const isOpen = () => toggle.getAttribute("aria-expanded") === "true";
        const setOpen = (open) => {
            toggle.setAttribute("aria-expanded", String(open));
            toggle.setAttribute("aria-label", open ? toggle.dataset.nav01LabelClose : toggle.dataset.nav01LabelOpen);
        };

        toggle.hidden = false;

        toggle.addEventListener("click", () => setOpen(!isOpen()));

        nav.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && isOpen() && toggle.getClientRects().length) {
                event.preventDefault();
                setOpen(false);
                toggle.focus();
            }
        });

        nav.addEventListener("focusout", (event) => {
            if (event.relatedTarget && !nav.contains(event.relatedTarget)) {
                setOpen(false);
            }
        });

        document.addEventListener("click", (event) => {
            if (!nav.contains(event.target)) {
                setOpen(false);
            }
        });
    });
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initNav01);
} else {
    initNav01();
}
