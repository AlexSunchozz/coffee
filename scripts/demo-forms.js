// GitHub Pages only: never call the production API or send user data.
document.addEventListener('submit', (event) => {
  const form = event.target;
  if (!(form instanceof HTMLFormElement) || !form.matches('[data-coffee-demo-form]')) return;
  event.preventDefault();
  if (!form.reportValidity()) return;
  const type = form.elements.namedItem('type')?.value;
  form.reset();
  const status = form.querySelector('[data-coffee-form-status]');
  if (status) status.textContent = 'Демо. Заявка не отправлена.';
  form.dispatchEvent(new CustomEvent('coffee:form-test', {
    bubbles: true, detail: { form, type, code: 'test' },
  }));
}, true);
