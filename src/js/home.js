import { Modal, Offcanvas, Swiper, SwiperModules } from './vendors.js';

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
  if (!reviews || !Swiper) return;

  const track = reviews.querySelector('[data-coffee-reviews-track]');
  const previous = reviews.querySelector('[data-coffee-reviews-prev]');
  const next = reviews.querySelector('[data-coffee-reviews-next]');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const speed = () => (reducedMotion.matches ? 0 : 300);
  let resizeDuringTransition = false;
  const swiper = new Swiper(track, {
    modules: [SwiperModules.Navigation, SwiperModules.A11y],
    slidesPerView: 'auto',
    grabCursor: true,
    speed: speed(),
    preventInteractionOnTransition: true,
    navigation: { prevEl: previous, nextEl: next },
    a11y: {
      prevSlideMessage: previous.getAttribute('aria-label'),
      nextSlideMessage: next.getAttribute('aria-label'),
      firstSlideMessage: 'Первый отзыв',
      lastSlideMessage: 'Последний отзыв',
      slideRole: 'listitem',
      slideLabelMessage: '',
    },
    on: {
      resize(swiper) {
        resizeDuringTransition = swiper.animating;
      },
      transitionEnd(swiper) {
        if (!resizeDuringTransition) return;

        // Transition locking also blocks Swiper's resize-time repositioning.
        resizeDuringTransition = false;
        swiper.update();
      },
    },
  });

  reducedMotion.addEventListener('change', () => {
    swiper.params.speed = speed();
  });

  track.addEventListener('keydown', (event) => {
    if (event.target !== track || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
    if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;

    event.preventDefault();
    if (event.key === 'ArrowLeft') swiper.slidePrev();
    else swiper.slideNext();
  });
}

export default function initHome() {
  initMenu();
  initRepairDetails();
  initQuickEstimate();
  initReviews();
}
