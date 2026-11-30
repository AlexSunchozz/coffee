// Проверка вёрстки на длинные тексты (вставить в консоль браузера на открытой странице, npm run dev / preview).
// 1) Удваивает все тексты (кроме служебных с white-space: nowrap — телефон, цены, логотип), как будто контента стало больше.
// 2) Ищет элементы, вылезающие за свой контейнер, и тексты, не помещающиеся в свой блок; проверяет горизонтальный скролл.
// Результат — в консоли. Обновите страницу, чтобы вернуть тексты. Проверять на ширинах 320, 375, 576, 768, 992, 1200, 1440, 1920
// и в плавающей шапке (прокрутите страницу ниже 200px перед запуском).
(() => {
  const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
  const nodes = [];
  for (let n = walker.nextNode(); n; n = walker.nextNode()) {
    const p = n.parentElement;
    if (!p || p.closest('script, style, svg') || n.nodeValue.trim().length < 2) continue;
    if (getComputedStyle(p).whiteSpace === 'nowrap') continue;
    nodes.push(n);
  }
  nodes.forEach((n) => {
    const t = n.nodeValue.trim();
    n.nodeValue = ` ${t} ${t} `;
  });

  requestAnimationFrame(() => {
    const de = document.documentElement;
    const problems = [];
    const label = (el) => (typeof el.className === 'string' && el.className.trim() ? `.${el.className.trim().split(/\s+/)[0]}` : el.tagName.toLowerCase());
    document.querySelectorAll('body *').forEach((el) => {
      if (el.closest('svg, .swiper-wrapper, .offcanvas:not(.show), .modal:not(.show), [hidden]')) return;
      const cs = getComputedStyle(el);
      if (cs.display === 'none' || cs.position === 'fixed' || cs.position === 'absolute') return;
      const r = el.getBoundingClientRect();
      const p = el.parentElement;
      if (!r.width || !p) return;
      const pr = p.getBoundingClientRect();
      const pcs = getComputedStyle(p);
      const right = pr.right - parseFloat(pcs.paddingRight) - parseFloat(pcs.borderRightWidth);
      if (r.right > right + 1.5) problems.push([`${label(p)} > ${label(el)}`, `выходит вправо на ${Math.round(r.right - right)}px`, el]);
      else if (!el.children.length && el.scrollWidth > el.clientWidth + 1 && cs.overflowX === 'visible')
        problems.push([`${label(p)} > ${label(el)}`, `текст не помещается на ${el.scrollWidth - el.clientWidth}px`, el]);
    });
    console.log(`Горизонтальный скролл: ${de.scrollWidth > de.clientWidth ? `ЕСТЬ (${de.scrollWidth} > ${de.clientWidth})` : 'нет'}`);
    console.log('Отрицательные поля .row (сетка Bootstrap) и намеренные «выходы» за край (кадрирование картинок) — не ошибка.');
    console.table(problems.map(([where, what]) => ({ where, what })));
    problems.forEach(([, , el]) => { el.style.outline = '2px solid red'; });
  });
})();
