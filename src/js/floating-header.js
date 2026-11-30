export default function initFloatingHeader() {
  const regular = document.querySelector('[data-coffee-header="regular"]');
  const floating = document.querySelector('[data-coffee-header="floating"]');
  if (!regular || !floating) return;

  const controls = 'a[href], button';
  const observer = new IntersectionObserver(([entry]) => {
    const show = !entry.isIntersecting && entry.boundingClientRect.bottom <= 0;
    if (show === regular.inert) return;

    const outgoing = show ? regular : floating;
    const incoming = show ? floating : regular;
    const controlIndex = [...outgoing.querySelectorAll(controls)].indexOf(document.activeElement);

    floating.classList.toggle('is-visible', show);
    incoming.inert = false;
    incoming.querySelectorAll(controls)[controlIndex]?.focus({ preventScroll: true });
    outgoing.inert = true;
  });

  observer.observe(regular);
}
