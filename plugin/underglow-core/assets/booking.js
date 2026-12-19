// Demo booking: nothing is sent. Shows the chosen slot and moves focus
// so keyboard and screen reader users land on the result.
function slotOf(booking) {
  const day = booking.querySelector('input[name$="-day"]:checked');
  const time = booking.querySelector('input[name$="-time"]:checked');
  return day && time ? `${day.value} at ${time.value}` : "";
}

document.addEventListener("change", (event) => {
  const booking = event.target.closest?.("[data-booking]");
  if (!booking) return;
  booking.querySelector("[data-submit]").textContent =
    `${booking.dataset.prefix} ${slotOf(booking)}`;
});

document.addEventListener("submit", (event) => {
  const booking = event.target.closest?.("[data-booking]");
  if (!booking) return;
  event.preventDefault();
  booking.querySelector("[data-slot]").textContent = slotOf(booking);
  booking.querySelector("[data-form]").hidden = true;
  const done = booking.querySelector("[data-done]");
  done.hidden = false;
  done.querySelector("h3").focus();
});

document.addEventListener("click", (event) => {
  const change = event.target.closest?.("[data-change]");
  const booking = change?.closest("[data-booking]");
  if (!booking) return;
  booking.querySelector("[data-done]").hidden = true;
  booking.querySelector("[data-form]").hidden = false;
  booking.querySelector('input[name$="-day"]:checked')?.focus();
});
