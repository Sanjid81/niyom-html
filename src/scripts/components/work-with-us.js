/**
 * Work With Us › Project enquiry (components/WorkWithUs/enquiry.php).
 *
 * - Upload box: highlights while a file is dragged over it, accepts a
 *   dropped file and shows the chosen file name.
 * - After Contact Form 7 sends the enquiry (wpcf7mailsent), goes to the
 *   success page set in the block (data-success-url).
 *
 * Does nothing when the section is not on the page.
 */
export default function initWorkWithUs() {
  const sections = document.querySelectorAll("[data-wwu-enquiry]");
  if (!sections.length) return;

  sections.forEach((section) => {
    section.querySelectorAll("[data-wwu-upload]").forEach(initUpload);

    const successUrl = section.dataset.successUrl;
    if (successUrl) {
      section.addEventListener("wpcf7mailsent", () => {
        window.location.assign(successUrl);
      });
    }
  });
}

function initUpload(box) {
  const input = box.querySelector('input[type="file"]');
  const nameEl = box.querySelector("[data-wwu-upload-name]");
  if (!input) return;

  const showName = () => {
    if (!nameEl) return;
    const file = input.files && input.files[0];
    nameEl.textContent = file ? file.name : "";
  };

  let depth = 0;
  const setDrag = (on) => box.classList.toggle("is-dragover", on);

  box.addEventListener("dragenter", (event) => {
    event.preventDefault();
    depth += 1;
    setDrag(true);
  });

  box.addEventListener("dragover", (event) => {
    event.preventDefault();
  });

  box.addEventListener("dragleave", () => {
    depth = Math.max(0, depth - 1);
    if (!depth) setDrag(false);
  });

  box.addEventListener("drop", (event) => {
    event.preventDefault();
    depth = 0;
    setDrag(false);
    const files = event.dataTransfer && event.dataTransfer.files;
    if (!files || !files.length) return;

    // The field takes one file: keep the first one.
    try {
      const transfer = new DataTransfer();
      transfer.items.add(files[0]);
      input.files = transfer.files;
    } catch (error) {
      input.files = files;
    }
    input.dispatchEvent(new Event("change", { bubbles: true }));
  });

  input.addEventListener("change", showName);

  // CF7 clears the form after a successful send.
  const form = box.closest("form");
  if (form) {
    form.addEventListener("reset", () => window.setTimeout(showName, 0));
  }
}
