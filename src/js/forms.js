import { Modal } from './vendors.js';

const messages = {
  sent: 'Сообщение отправлено.',
  partial: 'Сообщение принято. Один из каналов доставки недоступен.',
  test: 'Тест пройден. Сообщение не отправлено.',
  invalid: 'Проверьте поля и согласие на обработку данных.',
  csrf: 'Обновите страницу и заполните форму заново.',
  size: 'Размер запроса превышает допустимый предел.',
  limited: 'Слишком много попыток. Попробуйте позже.',
  pending: 'Отправка уже обрабатывается. Проверьте результат позже.',
  delivery_unknown: 'Доставку подтвердить не удалось.',
  disabled: 'Отправка временно недоступна.',
  unavailable: 'Отправка временно недоступна.',
};

function setStatus(form, message) {
  const status = form.querySelector('[data-coffee-form-status]');
  if (status) status.textContent = message;
}

function nextRequestId() {
  return Array.from(crypto.getRandomValues(new Uint8Array(16)), (byte) => byte.toString(16).padStart(2, '0')).join('');
}

async function submit(form, event) {
  event.preventDefault();
  if (form.classList.contains('is-loading') || !form.reportValidity()) return;

  const data = new FormData(form);
  const buttons = Array.from(form.elements).filter((element) => element.type === 'submit' && !element.disabled);
  const focusedButton = buttons.find((button) => button === document.activeElement);
  form.classList.add('is-loading');
  form.setAttribute('aria-busy', 'true');
  buttons.forEach((button) => { button.disabled = true; });
  setStatus(form, 'Отправка…');

  let code = 'unavailable';
  let success = false;
  let test = false;
  try {
    const response = await fetch(form.action, {
      method: 'POST',
      body: data,
      mode: 'same-origin',
      headers: { Accept: 'application/json' },
    });
    const result = await response.json();
    code = typeof result.code === 'string' && Object.prototype.hasOwnProperty.call(messages, result.code) ? result.code : code;
    success = response.ok && result.ok === true;
    test = response.ok && result.test === true;
    if (success || test) {
      form.reset();
      const requestId = form.elements.namedItem('request_id');
      if (requestId instanceof HTMLInputElement) requestId.value = nextRequestId();
    }
  } catch {
    code = 'unavailable';
  } finally {
    form.classList.remove('is-loading');
    form.removeAttribute('aria-busy');
    buttons.forEach((button) => { button.disabled = false; });
    if (document.activeElement === document.body) focusedButton?.focus({ preventScroll: true });
  }

  setStatus(form, messages[code]);
  form.dispatchEvent(new CustomEvent(
    test ? 'coffee:form-test' : success ? 'coffee:form-success' : 'coffee:form-error',
    { bubbles: true, detail: { form, type: data.get('type'), code } },
  ));

  if (success && form.hasAttribute('data-coffee-close-modal')) {
    const modal = form.closest('.modal');
    if (modal && Modal) Modal.getInstance(modal)?.hide();
  }
}

export default function initForms() {
  document.addEventListener('submit', (event) => {
    if (event.target instanceof HTMLFormElement && event.target.matches('[data-coffee-form]')) {
      void submit(event.target, event);
    }
  });
}
