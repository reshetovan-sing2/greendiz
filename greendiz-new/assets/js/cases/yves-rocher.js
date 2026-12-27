(() => {
 'use strict';

 const root = document.querySelector('.yr-case');
 if (!root) return;
 const mobile = matchMedia('(max-width:740px)');
 const reduced = matchMedia('(prefers-reduced-motion:reduce)');

 function initBook(print) {
  const desk = print.querySelector('.yr-desk');
  const book = desk.querySelector('.yr-book');
  const sheets = [...book.children];
  const pages = [...book.querySelectorAll('.yr-face')];
  const controls = print.querySelector('.yr-controls');
  const prev = controls.querySelector('[data-prev]');
  const next = controls.querySelector('[data-next]');
  const turn = controls.querySelector('.yr-turn');
  const last = pages.length - 1;
  let index = 0;
  let busy = false;
  let start = null;

  function load(i) {
   const img = pages[i].querySelector('img');
   if (img.dataset.src) {
    img.src = img.dataset.src;
    delete img.dataset.src;
   }
   img.loading = 'eager';
   return img;
  }

  function render(from) {
   const single = mobile.matches;
   const spread = Math.ceil(index / 2);
   const back = index === last;
   const open = index > 0 && !back;
   const animate = from !== index && !reduced.matches;
   book.dataset.position = open ? 'spread' : back ? 'back' : 'front';
   print.classList.toggle('is-open', index > 0);
   sheets.forEach((sheet, i) => {
    const turned = i < spread;
    sheet.style.setProperty('--order', turned ? i + 1 : sheets.length - i);
    sheet.classList.toggle('is-turned', turned);
   });
   pages.forEach((page, i) => {
    const visible = i === index || (!single && open && i === index + 1);
    page.classList.toggle('is-current', i === index);
    page.setAttribute('aria-hidden', String(!visible));
    if (visible && i) load(i);
   });
   const status = single ? 'Страница ' + (index + 1) + ' из ' + pages.length
    : 'Разворот ' + spread + ' из ' + (sheets.length - 1);
   turn.textContent = open ? status + ' →' : back ? 'К обложке' : 'Открыть каталог';
   turn.setAttribute('aria-label', open ? status + '. Листать дальше' : turn.textContent);
   prev.disabled = !index;
   next.setAttribute('aria-label', back ? 'К обложке' : 'Вперёд');

   if (!animate) return;
   if (single) {
    pages[index].animate?.([
     { opacity: .25, transform: 'translateX(' + (from < index ? '10%' : '-10%') + ')' },
     { opacity: 1, transform: 'translateX(0)' }
    ], { duration: 300, easing: 'ease-out' });
   } else {
    const moving = sheets[Math.min(spread, Math.ceil(from / 2))];
    moving.classList.add('is-moving');
   }
  }

  async function move(direction) {
   if (busy || (!index && direction < 0)) return;
   const from = index;
   const single = mobile.matches;
   const step = single || !index || (index === 1 && direction < 0) ? 1 : 2;
   const target = index === last && direction > 0 ? 0 : index + direction * step;
   const needed = [target];
   if (!single && target && target < last) needed.push(target + 1);
   busy = true;
   print.classList.add('is-busy');
   await Promise.all(needed.map(i => load(i).decode?.().catch(() => {})));
   print.classList.remove('is-busy');
   if (single === mobile.matches) {
    index = target;
    render(from);
    if (!single && !reduced.matches) {
     await new Promise(resolve => setTimeout(resolve, 720));
     sheets.forEach(sheet => sheet.classList.remove('is-moving'));
    }
   }
   busy = false;
  }

  prev.addEventListener('click', () => move(-1));
  [turn, next].forEach(button => button.addEventListener('click', () => move(1)));
  controls.addEventListener('keydown', event => {
   if (!['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
   event.preventDefault();
   move(event.key === 'ArrowLeft' ? -1 : 1);
  });
  desk.addEventListener('click', event => {
   const rect = desk.getBoundingClientRect();
   move(index && event.clientX < rect.left + rect.width / 2 ? -1 : 1);
  });
  desk.addEventListener('touchstart', event => {
   start = event.touches.length === 1 ? event.touches[0] : null;
  }, { passive: true });
  desk.addEventListener('touchend', event => {
   if (!start) return;
   const end = event.changedTouches[0];
   const dx = end.clientX - start.clientX;
   if (Math.abs(dx) > Math.max(40, Math.abs(end.clientY - start.clientY) * 1.5)) {
    if (event.cancelable) event.preventDefault();
    move(dx < 0 ? 1 : -1);
   }
   start = null;
  }, { passive: false });
  mobile.addEventListener('change', () => {
   if (!mobile.matches && index && !(index % 2)) index--;
   render(index);
  });
  render(index);
  print.classList.add('is-ready');
  controls.hidden = false;
 }

 function initGifts(section) {
  const choices = section.querySelector('fieldset');
  const screen = section.querySelector('.yr-gift-screen');
  const result = section.querySelector('.yr-result');
  function select() {
   const active = choices.querySelector(':checked');
   screen.dataset.gift = [...choices.elements].indexOf(active);
   result.textContent = active.value;
  }
  choices.addEventListener('change', select);
  choices.hidden = false;
  select();
 }

 function initMail(dialog) {
  if (!dialog.showModal) return;
  root.querySelectorAll('.yr-mail').forEach(link => {
   link.setAttribute('aria-haspopup', 'dialog');
   link.addEventListener('click', event => {
    if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    const img = link.querySelector('img').cloneNode();
    img.loading = 'eager';
    dialog.querySelector('strong').textContent = img.alt;
    dialog.querySelector('div').replaceChildren(img);
    dialog.showModal();
    dialog.scrollTop = 0;
   });
  });
  dialog.addEventListener('click', event => {
   if (event.target === dialog) dialog.close();
  });
 }

 function initMotion() {
  const bridge = root.querySelector('.yr-bridge');
  const inbox = root.querySelector('.yr-inbox');
  let pending = false;
  const clamp = n => Math.max(0, Math.min(1, n));
  function update() {
   pending = false;
   const h = window.innerHeight;
   const cover = bridge.getBoundingClientRect();
   const mail = inbox.getBoundingClientRect();
   const reveal = reduced.matches ? 1 : clamp((.98 * h - cover.top) / Math.min(.52 * h, cover.height));
   const drift = reduced.matches || mobile.matches ? 0 : clamp((h - mail.top) / (h + mail.height));
   bridge.style.setProperty('--reveal', reveal);
   inbox.style.setProperty('--drift', drift);
  }
  function queue() {
   if (pending) return;
   pending = true;
   requestAnimationFrame(update);
  }
  window.addEventListener('scroll', queue, { passive: true });
  window.addEventListener('resize', queue);
  reduced.addEventListener('change', queue);
  update();
 }

 initBook(root.querySelector('.yr-print'));
 initGifts(root.querySelector('.yr-gifts'));
 initMail(root.querySelector('.yr-reader'));
 initMotion();
})();
