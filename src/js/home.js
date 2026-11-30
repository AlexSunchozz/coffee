import { Modal, Offcanvas } from './vendors.js';

function initMenu() {
  const menu = document.querySelector('#site-menu');
  if (!menu || !Offcanvas) return;

  const contact = menu.querySelector('[data-coffee-menu-contact]');
  const dialog = document.getElementById(contact?.dataset.coffeeMenuContact ?? '');
  let opener = null;

  menu.addEventListener('show.bs.offcanvas', (event) => {
    opener = event.relatedTarget;
  });

  menu.addEventListener('click', (event) => {
    const link = event.target.closest('[data-coffee-section-link], [data-coffee-menu-contact] a');
    if (!link || link.pathname !== window.location.pathname || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

    const offcanvas = Offcanvas.getInstance(menu);
    if (!offcanvas) return;

    if (dialog && Modal && contact.contains(link)) {
      event.preventDefault();
      if (!menu.classList.contains('show') || menu.classList.contains('hiding')) return;

      const trigger = opener;
      menu.addEventListener('hidden.bs.offcanvas', () => {
        dialog.addEventListener('hidden.bs.modal', () => trigger?.focus({ preventScroll: true }), { once: true });
        Modal.getOrCreateInstance(dialog).show(trigger);
      }, { once: true });
    }

    offcanvas.hide();
  });
}

function initRepairDetails() {
  const modal = document.querySelector('#repair-details');
  if (!modal) return;

  const copy = modal.querySelector('#repair-details-copy');
  modal.addEventListener('show.bs.modal', (event) => {
    const repair = event.relatedTarget?.closest('[data-coffee-repair-description]');
    copy.textContent = repair?.dataset.coffeeRepairDescription ?? '';
  });
}

function initQuickEstimate() {
  const panel = document.querySelector('[data-coffee-quick-estimate]');
  if (!panel) return;

  const hero = document.querySelector('.coffee-hero');
  const footer = document.querySelector('.coffee-footer');
  const observer = new IntersectionObserver(() => {
    panel.hidden = hero.getBoundingClientRect().bottom > 0
      || footer.getBoundingClientRect().top < window.innerHeight;
  });
  observer.observe(hero);
  observer.observe(footer);
}

function initReviews() {
  const reviews = document.querySelector('[data-coffee-reviews]');
  if (!reviews) return;

  const track = reviews.querySelector('[data-coffee-reviews-track]');
  const previous = reviews.querySelector('[data-coffee-reviews-prev]');
  const next = reviews.querySelector('[data-coffee-reviews-next]');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let drag = null;

  const updateButtons = () => {
    previous.setAttribute('aria-disabled', String(track.scrollLeft <= 1));
    next.setAttribute('aria-disabled', String(track.scrollLeft + track.clientWidth >= track.scrollWidth - 1));
  };
  const move = (direction) => {
    const button = direction < 0 ? previous : next;
    if (button.getAttribute('aria-disabled') === 'true') return;

    const first = track.firstElementChild;
    const second = first?.nextElementSibling;
    if (!second) return;

    const step = second.getBoundingClientRect().left - first.getBoundingClientRect().left;
    track.scrollBy({ left: direction * step, behavior: reducedMotion.matches ? 'auto' : 'smooth' });
  };

  previous.addEventListener('click', () => move(-1));
  next.addEventListener('click', () => move(1));

  track.addEventListener('pointerdown', (event) => {
    if (event.pointerType !== 'mouse' || event.button !== 0 || track.scrollWidth <= track.clientWidth) return;

    event.preventDefault();
    track.focus({ preventScroll: true });
    drag = { pointerId: event.pointerId, x: event.clientX, scrollLeft: track.scrollLeft };
    track.setPointerCapture(event.pointerId);
  });

  track.addEventListener('pointermove', (event) => {
    if (drag?.pointerId !== event.pointerId) return;

    const delta = drag.x - event.clientX;
    if (Math.abs(delta) < 5 && !track.classList.contains('is-dragging')) return;

    track.classList.add('is-dragging');
    track.scrollLeft = drag.scrollLeft + delta;
  });

  track.addEventListener('lostpointercapture', (event) => {
    if (drag?.pointerId !== event.pointerId) return;

    drag = null;
    track.classList.remove('is-dragging');
  });

  track.addEventListener('scroll', updateButtons, { passive: true });
  new ResizeObserver(updateButtons).observe(track);
  updateButtons();
}

export default function initHome() {
  initMenu();
  initRepairDetails();
  initQuickEstimate();
  initReviews();
}
