/**
 * About › Selected work (components/About/work.php).
 *
 * Rows without a file show Download as a button; a click shows the
 * "no file" message from the block (data-work-empty) in an alert.
 * Rows with a file are plain download links and need no script.
 */
export default function initAboutWork() {
  document.addEventListener("click", (event) => {
    const button = event.target.closest("[data-work-empty]");
    if (!button) return;
    window.alert(button.dataset.workEmpty || "The file is empty.");
  });
}
