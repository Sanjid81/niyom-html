// Follow-cursor dot (whole site). A soft grey dot trails the mouse with a
// little lag. Always the same size. The normal cursor stays.
// Only on devices with a mouse (no touch screens). Styles:
// src/styles/components/shared/cursor.scss

const EASE = 0.18; // 0–1: higher = follows closer.

export default function initCursorFollow() {
  if (!window.matchMedia("(hover: hover) and (pointer: fine)").matches) return;

  const dot = document.createElement("div");
  dot.className = "cursor-follow";
  dot.setAttribute("aria-hidden", "true");
  document.body.appendChild(dot);

  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  let mouseX = 0;
  let mouseY = 0;
  let dotX = 0;
  let dotY = 0;
  let frame = 0;
  let shown = false;

  const render = () => {
    const ease = reduceMotion ? 1 : EASE;
    dotX += (mouseX - dotX) * ease;
    dotY += (mouseY - dotY) * ease;
    dot.style.transform = `translate3d(${dotX}px, ${dotY}px, 0)`;
    // Keep moving until the dot reaches the mouse.
    frame = Math.abs(mouseX - dotX) > 0.1 || Math.abs(mouseY - dotY) > 0.1 ? requestAnimationFrame(render) : 0;
  };

  const start = () => {
    if (!frame) frame = requestAnimationFrame(render);
  };

  document.addEventListener(
    "pointermove",
    (event) => {
      if (event.pointerType !== "mouse") return;
      mouseX = event.clientX;
      mouseY = event.clientY;
      if (!shown) {
        // First move: jump to the mouse, then fade in.
        dotX = mouseX;
        dotY = mouseY;
        shown = true;
        dot.classList.add("is-visible");
      }
      start();
    },
    { passive: true },
  );

  // Hide when the mouse leaves the window.
  document.documentElement.addEventListener("mouseleave", () => {
    dot.classList.remove("is-visible");
    shown = false;
  });
}
