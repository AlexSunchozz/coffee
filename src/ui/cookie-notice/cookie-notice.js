export default function initCookieNotice() {
  const notice = document.querySelector('[data-coffee-cookie-notice]');
  if (!notice) return;

  const key = 'coffee:cookie-notice-dismissed';
  try {
    if (localStorage.getItem(key) === '1') return;
  } catch {
    // The notice still works on the current page when storage is blocked.
  }

  notice.hidden = false;
  notice.querySelector('button').addEventListener('click', () => {
    notice.hidden = true;
    try {
      localStorage.setItem(key, '1');
    } catch {
      // Closing the notice does not depend on persistent storage.
    }
  });
}
