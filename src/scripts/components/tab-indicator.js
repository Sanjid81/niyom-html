/**
 * Smooth tabs: Insights categories (components/Insights/grid.php) and the
 * Events Upcoming / Past / All tabs (components/EventsHub/events.php).
 *
 * - One underline slides (and resizes) to the selected tab instead of
 *   jumping; it follows aria-selected, which the page scripts already set.
 * - On narrow screens the tab row scrolls smoothly to keep the selected tab
 *   in view.
 * Without JS each tab keeps its own underline.
 * Styles: src/styles/components/shared/tabs.scss
 */

const SELECTOR = ".in-grid-tabs, .eh-events-tabs";

function setup(list) {
  const tabs = () => Array.from(list.querySelectorAll('[role="tab"]'));
  const indicator = document.createElement("span");
  indicator.className = "tab-indicator";
  indicator.setAttribute("aria-hidden", "true");
  list.appendChild(indicator);
  list.classList.add("has-tab-indicator");

  let ready = false;

  const update = (scroll = true) => {
    const active = tabs().find((tab) => tab.getAttribute("aria-selected") === "true");
    if (!active || !active.offsetWidth) {
      indicator.style.opacity = "0";
      return;
    }
    indicator.style.opacity = "1";
    indicator.style.width = `${active.offsetWidth}px`;
    indicator.style.transform = `translateX(${active.offsetLeft}px)`;

    // Keep the selected tab in view when the row scrolls sideways.
    if (scroll && list.scrollWidth > list.clientWidth) {
      const left = active.offsetLeft - (list.clientWidth - active.offsetWidth) / 2;
      list.scrollTo({ left: Math.max(0, left), behavior: ready ? "smooth" : "auto" });
    }
  };

  // First position without animation, then turn the slide on.
  update();
  requestAnimationFrame(() => {
    ready = true;
    list.classList.add("is-tab-indicator-ready");
  });

  new MutationObserver(() => update()).observe(list, {
    subtree: true,
    attributes: true,
    attributeFilter: ["aria-selected"],
  });

  new ResizeObserver(() => update(false)).observe(list);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(() => update(false));
}

export default function initTabIndicators() {
  document.querySelectorAll(SELECTOR).forEach(setup);
}
