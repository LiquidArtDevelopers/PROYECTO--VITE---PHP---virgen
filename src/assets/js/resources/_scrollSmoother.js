import { gsap } from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { ScrollSmoother } from "gsap/ScrollSmoother";

export function scrollSmoother() {
    const wrapper = document.getElementById("smooth-wrapper");
    const content = document.getElementById("smooth-content");
    const nav = document.querySelector("body > .nav01");

    if (!wrapper || !content || !nav) {
        return;
    }

    gsap.registerPlugin(ScrollTrigger, ScrollSmoother);

    const scrollStyles = [document.documentElement, document.body].map((element) => [element.style, element.style.scrollBehavior]);
    const listeners = new AbortController();
    let focusingFragment = false;

    const updateNavHeight = () => content.style.setProperty("--nav-height", `${nav.offsetHeight}px`);
    updateNavHeight();
    const navResize = "ResizeObserver" in window ? new ResizeObserver(updateNavHeight) : null;
    navResize?.observe(nav);

    const smoother = ScrollSmoother.create({
        wrapper,
        content,
        smooth: 0.8,
        smoothTouch: 0,
        onFocusIn: (_, event) => content.contains(event.target) && !focusingFragment,
    });

    function fragmentTarget(hash) {
        try {
            const target = document.getElementById(decodeURIComponent(hash.slice(1)));
            return target && content.contains(target) ? target : null;
        } catch {
            return null;
        }
    }

    function scrollToTarget(target, animate) {
        smoother.scrollTo(target, animate, `top ${nav.offsetHeight + 8}px`);
    }

    function scrollToHash() {
        const target = fragmentTarget(location.hash);

        if (target) {
            scrollToTarget(target, false);
        }
    }

    document.addEventListener("click", (event) => {
        if (!(event.target instanceof Element) || event.defaultPrevented || event.button !== 0
            || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        const hash = event.target.closest('a[href^="#"]')?.hash ?? "";
        const target = fragmentTarget(hash);

        if (!target) {
            return;
        }

        event.preventDefault();
        if (location.hash !== hash) {
            history.pushState(history.state, "", hash);
        }

        if (target.tabIndex < 0 && !target.hasAttribute("tabindex")) {
            target.tabIndex = -1;
        }

        focusingFragment = true;
        target.focus({ preventScroll: true });
        focusingFragment = false;
        scrollToTarget(target, true);
    }, { signal: listeners.signal });

    window.addEventListener("hashchange", scrollToHash, { signal: listeners.signal });
    const initialScroll = requestAnimationFrame(scrollToHash);

    return () => {
        cancelAnimationFrame(initialScroll);
        listeners.abort();
        navResize?.disconnect();
        smoother.kill();
        content.style.removeProperty("--nav-height");
        scrollStyles.forEach(([style, behavior]) => {
            style.scrollBehavior = behavior;
        });
    };
}
