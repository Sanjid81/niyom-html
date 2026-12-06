/**
 * Soft scroll reveal, site wide (styles: src/styles/components/shared/reveal.scss).
 *
 * Section blocks (intros, headers, content, media, cards, items, steps, rows)
 * fade and rise a little the first time they scroll into view. Blocks next to
 * each other come in one after another. Nothing is hidden without JS, with
 * reduced motion, or when it is already on screen at page load.
 */

// Section parts, matched by the end of their class name (e.g. .home-insights-card).
const PART = /(^|\s)[a-z0-9-]+-(intro|header|head|content|media|card|item|step|row)(\s|$)/;

// Never animate these, or anything inside them.
const SKIP = [
  ".home-banner",
  ".swiper",
  "[data-no-reveal]",
  ".site-header",
  ".site-footer",
].join(",");

const STAGGER = 0.08; // Seconds between neighbours.
const MAX_STEPS = 5;

export default function initScrollReveal() {
  const main = document.querySelector("main");
  if (!main || !("IntersectionObserver" in window)) return;
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  const candidates = Array.from(main.querySelectorAll("[class]")).filter((el) => {
    const cls = typeof el.className === "string" ? el.className : "";
    return (PART.test(cls) || el.classList.contains("in-card")) && !el.closest(SKIP);
  });

  // Outermost parts only, so a card and its own media do not both animate.
  const targets = candidates.filter((el) => {
    return !candidates.some((other) => other !== el && other.contains(el));
  }).filter((el) => {
    const style = getComputedStyle(el);
    // Leave background layers and elements that already use a transform alone.
    if (style.position === "absolute" || style.position === "fixed") return false;
    if (style.transform !== "none") return false;
    // Cards in a sideways-scrolling row (e.g. related insights on mobile).
    const row = getComputedStyle(el.parentElement);
    if (row.overflowX === "auto" || row.overflowX === "scroll") return false;
    // Already on screen at load: show as is (no flash).
    const rect = el.getBoundingClientRect();
    return rect.top >= window.innerHeight;
  });

  if (!targets.length) return;

  // Neighbours (same parent) get an increasing delay.
  const counts = new Map();
  targets.forEach((el) => {
    const n = counts.get(el.parentElement) || 0;
    counts.set(el.parentElement, n + 1);
    el.style.setProperty("--reveal-delay", `${Math.min(n, MAX_STEPS) * STAGGER}s`);
    el.classList.add("reveal");
  });

  const done = (el) => {
    // Drop the reveal styles so the element's own hover transitions work again.
    el.classList.remove("reveal", "is-revealed");
    el.style.removeProperty("--reveal-delay");
  };

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        observer.unobserve(el);
        el.classList.add("is-revealed");
        const delay = parseFloat(el.style.getPropertyValue("--reveal-delay")) || 0;
        setTimeout(() => done(el), (delay + 1.1) * 1000);
      });
    },
    { rootMargin: "0px 0px -8% 0px", threshold: 0.05 }
  );

  targets.forEach((el) => observer.observe(el));
}
