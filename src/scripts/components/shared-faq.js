// =====================================================================
// Shared FAQ accordion (components/Shared/faq.php).
// Adds .is-ready so answers collapse (CSS animates grid rows), then
// toggles .is-open + aria-expanded on click. Only one item per FAQ is
// open at a time: opening one closes the others. No-op without a FAQ.
// =====================================================================

const setOpen = (item, open) => {
  item.classList.toggle("is-open", open);
  const button = item.querySelector("button.shared-faq-toggle");
  if (button) button.setAttribute("aria-expanded", open ? "true" : "false");
};

export default function initSharedFaq() {
  const sections = document.querySelectorAll("[data-shared-faq]");

  sections.forEach((section) => {
    section.classList.add("is-ready");

    const items = Array.from(section.querySelectorAll(".shared-faq-item"));

    // If several items start open (e.g. edited markup), keep only the first.
    items.filter((item) => item.classList.contains("is-open")).slice(1).forEach((item) => setOpen(item, false));

    section.querySelectorAll("button.shared-faq-toggle").forEach((button) => {
      const item = button.closest(".shared-faq-item");
      if (!item) return;

      button.addEventListener("click", () => {
        const open = !item.classList.contains("is-open");
        if (open) {
          items.forEach((other) => {
            if (other !== item) setOpen(other, false);
          });
        }
        setOpen(item, open);
      });
    });
  });
}
