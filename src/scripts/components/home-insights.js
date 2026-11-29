// =====================================================================
// Home Insights — card slider on every device (Swiper).
// Card widths come from CSS (slidesPerView: "auto"):
// desktop 4 visible, tablet ~2.5, mobile 260px cards.
// Without JS the row still scrolls sideways (CSS fallback).
// Markup: components/Home/insights.php
// Styles: src/styles/components/home/insights.scss
// =====================================================================

import Swiper from "swiper";
import { A11y, Keyboard } from "swiper/modules";
// Swiper CSS is imported in src/scripts/index.js, before the theme styles.

const reduceMotion = () => window.matchMedia("(prefers-reduced-motion: reduce)").matches;

export default function initHomeInsights() {
  document.querySelectorAll(".home-insights-slider").forEach((sliderEl) => {
    // eslint-disable-next-line no-new
    new Swiper(sliderEl, {
      modules: [A11y, Keyboard],
      slidesPerView: "auto",
      spaceBetween: 20,
      speed: reduceMotion() ? 0 : 600,
      grabCursor: true,
      watchOverflow: true,
      keyboard: { enabled: true, onlyInViewport: true },
      a11y: { enabled: true, slideRole: "listitem", containerRole: null },
      breakpoints: {
        0: { spaceBetween: 16 },
        769: { spaceBetween: 20 },
      },
    });
  });
}
