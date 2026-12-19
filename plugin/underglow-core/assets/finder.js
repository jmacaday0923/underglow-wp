// Treatment finder: swaps the details and moves the probe when a concern is picked.
// Listens on the document so it also works inside the Elementor editor.
document.addEventListener("change", (event) => {
  const input = event.target;
  const finder = input.closest?.("[data-finder]");
  if (!finder || input.type !== "radio") return;

  const options = JSON.parse(
    finder.querySelector("[data-finder-options]").textContent,
  );
  const active = options.find((option) => option.slug === input.value);
  if (!active) return;

  finder.querySelector("[data-active]").dataset.active = active.layer;
  finder.querySelector("[data-probe]").style.height = active.top;
  finder.querySelector("[data-mark]").style.top = active.top;
  finder.querySelector("[data-depth]").textContent = active.depth;
  finder.querySelector("[data-name]").textContent = active.name;
  finder.querySelector("[data-summary]").textContent = active.summary;

  const details = finder.querySelector("[data-details]");
  const rows = details.children;
  active.details.forEach(([term, value], index) => {
    const row = rows[index];
    if (!row) return;
    row.querySelector("dt").textContent = term;
    row.querySelector("dd").textContent = value;
  });
});
