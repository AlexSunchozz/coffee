import initForms from './forms.js';
import initFloatingHeader from './floating-header.js';
import initHome from './home.js';
import initCookieNotice from '../ui/cookie-notice/cookie-notice.js';

export default function initCore() {
  initFloatingHeader();
  initForms();
  initCookieNotice();
  initHome();
}
