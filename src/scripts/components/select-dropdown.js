/**
 * Custom dropdown for the form selects (Work With Us enquiry + Home contact).
 *
 * The browser's own option list cannot be styled, so each select gets a
 * button + list in the theme style. The real <select> stays in the form
 * (hidden) and keeps the value, so Contact Form 7 sends and validates it as
 * before. Keyboard: Enter / Space / arrows open; arrows, Home, End and
 * typing move; Enter / Space choose; Escape / Tab close.
 * Styles: src/styles/components/shared/select.scss
 */

const SELECTOR = "select.wwu-field-control, select.niyom-field-control";
let uid = 0;

function enhance(select) {
  if (select.multiple || select.dataset.niyomSelect) return;
  select.dataset.niyomSelect = "1";
  uid += 1;
  const listId = `niyom-select-list-${uid}`;

  const wrap = document.createElement("div");
  wrap.className = "niyom-select";
  select.parentNode.insertBefore(wrap, select);
  wrap.appendChild(select);
  select.classList.add("niyom-select-native");
  select.tabIndex = -1;
  select.setAttribute("aria-hidden", "true");

  const button = document.createElement("button");
  button.type = "button";
  button.className = "niyom-select-button";
  button.setAttribute("aria-haspopup", "listbox");
  button.setAttribute("aria-expanded", "false");
  button.setAttribute("aria-controls", listId);

  // Label the button from the field's <label>, if any.
  const label = select.id ? document.querySelector(`label[for="${select.id}"]`) : null;
  const labelText = label ? label.textContent.trim() : select.getAttribute("aria-label") || "";
  const valueEl = document.createElement("span");
  valueEl.className = "niyom-select-value";
  button.appendChild(valueEl);

  const list = document.createElement("ul");
  list.className = "niyom-select-list";
  list.id = listId;
  list.setAttribute("role", "listbox");
  list.tabIndex = -1;
  if (labelText) list.setAttribute("aria-label", labelText);

  wrap.appendChild(button);
  wrap.appendChild(list);

  let active = -1;
  let items = [];

  const build = () => {
    list.innerHTML = "";
    items = Array.from(select.options).map((option, i) => {
      const li = document.createElement("li");
      li.className = "niyom-select-option";
      li.id = `${listId}-${i}`;
      li.setAttribute("role", "option");
      li.textContent = option.textContent;
      if (option.value === "") li.classList.add("is-placeholder");
      if (option.disabled) li.setAttribute("aria-disabled", "true");
      li.addEventListener("mousedown", (event) => event.preventDefault());
      li.addEventListener("click", () => {
        if (option.disabled) return;
        choose(i);
        close();
        button.focus();
      });
      li.addEventListener("mousemove", () => setActive(i, false));
      list.appendChild(li);
      return li;
    });
  };

  const sync = () => {
    const option = select.options[select.selectedIndex];
    valueEl.textContent = option ? option.textContent : "";
    button.classList.toggle("is-placeholder", !option || option.value === "");
    items.forEach((li, i) => li.setAttribute("aria-selected", String(i === select.selectedIndex)));
    button.setAttribute("aria-label", labelText ? `${labelText}: ${valueEl.textContent}` : valueEl.textContent);
  };

  const setActive = (i, scroll = true) => {
    active = i;
    items.forEach((li, j) => li.classList.toggle("is-active", j === i));
    if (items[i]) {
      list.setAttribute("aria-activedescendant", items[i].id);
      if (scroll) items[i].scrollIntoView({ block: "nearest" });
    }
  };

  const choose = (i) => {
    if (i === select.selectedIndex) return;
    select.selectedIndex = i;
    select.dispatchEvent(new Event("change", { bubbles: true }));
    sync();
  };

  const isOpen = () => wrap.classList.contains("is-open");

  const open = () => {
    if (isOpen() || select.disabled) return;
    // Open upwards when there is no room below.
    const rect = button.getBoundingClientRect();
    wrap.classList.toggle("is-up", window.innerHeight - rect.bottom < 300 && rect.top > 300);
    wrap.classList.add("is-open");
    button.setAttribute("aria-expanded", "true");
    setActive(Math.max(0, select.selectedIndex));
    list.focus({ preventScroll: true });
  };

  const close = () => {
    if (!isOpen()) return;
    wrap.classList.remove("is-open");
    button.setAttribute("aria-expanded", "false");
  };

  const move = (i) => {
    const max = items.length - 1;
    let next = Math.min(max, Math.max(0, i));
    // Skip disabled options.
    const dir = i >= active ? 1 : -1;
    while (items[next] && items[next].getAttribute("aria-disabled") === "true" && next > 0 && next < max) next += dir;
    setActive(next);
  };

  // Type a letter to jump to the next option starting with it.
  let typed = "";
  let typedTimer = 0;
  const typeahead = (key) => {
    typed += key.toLowerCase();
    clearTimeout(typedTimer);
    typedTimer = setTimeout(() => (typed = ""), 600);
    const start = active + 1;
    const order = items.map((_, i) => (start + i) % items.length);
    const hit = order.find((i) => items[i].textContent.trim().toLowerCase().startsWith(typed));
    if (hit !== undefined) setActive(hit);
  };

  button.addEventListener("click", () => (isOpen() ? close() : open()));

  button.addEventListener("keydown", (event) => {
    if (["ArrowDown", "ArrowUp", "Enter", " "].includes(event.key)) {
      event.preventDefault();
      open();
    }
  });

  list.addEventListener("keydown", (event) => {
    switch (event.key) {
      case "ArrowDown":
        event.preventDefault();
        move(active + 1);
        break;
      case "ArrowUp":
        event.preventDefault();
        move(active - 1);
        break;
      case "Home":
        event.preventDefault();
        move(0);
        break;
      case "End":
        event.preventDefault();
        move(items.length - 1);
        break;
      case "Enter":
      case " ":
        event.preventDefault();
        if (items[active] && items[active].getAttribute("aria-disabled") !== "true") choose(active);
        close();
        button.focus();
        break;
      case "Escape":
        event.preventDefault();
        close();
        button.focus();
        break;
      case "Tab":
        close();
        break;
      default:
        if (event.key.length === 1 && !event.ctrlKey && !event.metaKey && !event.altKey) typeahead(event.key);
    }
  });

  list.addEventListener("blur", (event) => {
    if (!wrap.contains(event.relatedTarget)) close();
  });

  document.addEventListener("click", (event) => {
    if (!wrap.contains(event.target)) close();
  });

  // Value changed elsewhere (form reset after sending, other scripts).
  select.addEventListener("change", sync);
  const form = select.closest("form");
  if (form) form.addEventListener("reset", () => setTimeout(sync, 0));

  // Show CF7's error state on the button.
  new MutationObserver(() => {
    button.classList.toggle("is-invalid", select.classList.contains("wpcf7-not-valid"));
    button.disabled = select.disabled;
  }).observe(select, { attributes: true, attributeFilter: ["class", "disabled"] });

  // A click on the field's <label> opens the dropdown.
  if (label) {
    label.addEventListener("click", (event) => {
      event.preventDefault();
      button.focus();
    });
  }

  build();
  sync();
}

export default function initSelectDropdowns() {
  document.querySelectorAll(SELECTOR).forEach(enhance);
}
