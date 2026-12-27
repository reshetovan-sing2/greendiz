(() => {
 'use strict';

 const root = document.querySelector('.yr-case');
 if (!root) return;
 const mobile = matchMedia('(max-width:740px)');
 const reduced = matchMedia('(prefers-reduced-motion:reduce)');

 // Project a curved sheet in strips. Only the two adjacent spreads participate.
 function curl(canvas, current, target, direction, single) {
  const ctx = canvas.getContext('2d');
  if (!ctx) return;
  const ratio = Math.min(window.devicePixelRatio || 1, 2);
  const width = Math.round(canvas.parentElement.clientWidth * ratio / (single ? 1 : 2));
  if (!width) return;
  const height = Math.round(width * 1226 / 960);
  const pad = Math.round(height * .07);
  canvas.width = width * (single ? 1 : 2);
  canvas.height = height + pad * 2;

  function half(view, side) {
   const img = view.img;
   const full = view.position === 'spread';
   const right = single ? view.right : side > 0;
   const w = full ? img.naturalWidth / 2 : img.naturalWidth;
   return { img, w, x: full && right ? w : 0 };
  }
  function origin(view) {
   if (single) return direction > 0 ? 0 : width;
   if (view.position === 'front') return width / 2;
   if (view.position === 'back') return width * 1.5;
   return width;
  }
  function flat(view, side, spine) {
   if (!single && view.position !== 'spread') return;
   const {img, x, w} = half(view, side);
   ctx.drawImage(img, x, 0, w, img.naturalHeight, spine + (side < 0 ? -width : 0), pad, width, height);
  }
  const face = half(current, direction);
  const reverse = half(target, -direction);
  const steps = Math.min(160, Math.ceil(width / 4));

  function draw(t) {
   const spine = origin(current) * (1 - t) + origin(target) * t;
   ctx.clearRect(0, 0, canvas.width, canvas.height);
   if (!single) flat(current, -direction, spine);
   flat(target, direction, spine);
   const bend = Math.sin(Math.PI * t);
   const shadow = ctx.createLinearGradient(spine - width * .5, 0, spine + width * .5, 0);
   shadow.addColorStop(0, 'transparent');
   shadow.addColorStop(.5, 'rgba(44,26,19,' + (.12 + bend * .23) + ')');
   shadow.addColorStop(1, 'transparent');
   const covers = [current.position, target.position];
   const left = single ? 0 : spine - (covers.includes('front') ? 0 : width);
   const right = single ? width : spine + (covers.includes('back') ? 0 : width);
   ctx.fillStyle = shadow;
   ctx.fillRect(left, pad, right - left, height);

   let x = spine;
   let lift = 0;
   for (let i = 0; i < steps; i++) {
    const u = (i + .5) / steps;
    const angle = Math.PI * t + 2.25 * (u - .5) * bend;
    const slope = Math.cos(angle);
    const end = x + direction * width * slope / steps;
    lift += Math.sin(angle) / steps;
    const back = slope < 0;
    const surface = back && !single ? reverse : face;
    const part = (back ? -direction : direction) > 0 ? i : steps - 1 - i;
    const dst = Math.round(Math.min(x, end));
    const span = Math.abs(Math.round(end) - Math.round(x));
    x = end;
    if (!span) continue;
    const raised = lift * pad;
    ctx.drawImage(surface.img, surface.x + surface.w * part / steps, 0,
     surface.w / steps, surface.img.naturalHeight, dst, pad - raised, span, height + raised * 1.6);
    const light = Math.sin(angle);
    ctx.fillStyle = back && single ? 'rgba(255,253,244,.91)' :
     'rgba(42,28,18,' + (light * light * .26) + ')';
    ctx.fillRect(dst, pad - raised, span, height + raised * 1.6);
   }
  }

  const book = current.img.parentElement;
  return new Promise(resolve => {
   const start = performance.now();
   function frame(now) {
    const t = Math.max(0, (now - start) / (single ? 510 : 780));
    if (t >= 1 || reduced.matches || single !== mobile.matches) return resolve();
    draw(.5 - .5 * Math.cos(t * Math.PI));
    if (canvas.hidden) {
     canvas.hidden = false;
     book.hidden = true;
    }
    requestAnimationFrame(frame);
   }
   requestAnimationFrame(frame);
  });
 }

 function initBook(print) {
  const desk = print.querySelector('.yr-desk');
  const book = desk.querySelector('.yr-book');
  const canvas = desk.querySelector('canvas');
  const links = [...print.querySelectorAll('.yr-index a')];
  const controls = print.querySelector('.yr-controls');
  const prev = controls.querySelector('[data-prev]');
  const next = controls.querySelector('[data-next]');
  const turn = controls.querySelector('.yr-turn');
  const error = print.querySelector('.yr-error');
  const last = 2 * links.length - 3;
  let index = 0;
  let busy = false;
  let start = null;

  function view(page, img) {
   return {
    img,
    position: !page ? 'front' : page === last ? 'back' : 'spread',
    right: page > 0 && page % 2 === 0
   };
  }

  function render(img) {
   const state = view(index, img);
   book.dataset.position = state.position;
   book.classList.toggle('is-right', state.right);
   book.replaceChildren(img);
   print.classList.toggle('is-open', index > 0);
   const status = mobile.matches ? 'Страница ' + index + ' из ' + (last - 1)
    : 'Разворот ' + Math.ceil(index / 2) + ' из ' + (links.length - 2);
   turn.textContent = !index ? 'Открыть каталог' : index === last ? 'К обложке' : status + ' →';
   turn.setAttribute('aria-label', state.position === 'spread' ? status + '. Листать дальше' : turn.textContent);
   prev.disabled = !index;
   next.setAttribute('aria-label', index === last ? 'К обложке' : 'Вперёд');
  }

  async function move(direction) {
   if (busy || (!index && direction < 0)) return;
   const single = mobile.matches;
   const step = single || !index || (index === 1 && direction < 0) ? 1 : 2;
   const to = index === last && direction > 0 ? 0 : index + direction * step;
   const link = links[Math.ceil(to / 2)];
   const img = new Image();
   img.alt = link.textContent;
   img.src = link.href;
   busy = true;
   error.textContent = '';
   print.classList.add('is-busy');
   try {
    await img.decode();
    if (single !== mobile.matches) return;
    const old = book.firstElementChild;
    if (!reduced.matches && old.naturalWidth && !(index === last && !to)) {
     print.classList.add('is-open');
     await curl(canvas, view(index, old), view(to, img), direction, single);
    }
    index = to;
    if (!mobile.matches && index && index % 2 === 0) index--;
    render(img);
   } catch {
    error.textContent = 'Не удалось открыть страницу. Попробуйте ещё раз.';
   } finally {
    book.hidden = false;
    canvas.hidden = true;
    print.classList.toggle('is-open', index > 0);
    print.classList.remove('is-busy');
    busy = false;
   }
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
   if (!mobile.matches && index && index % 2 === 0) index--;
   render(book.firstElementChild);
  });
  render(book.firstElementChild);
  print.classList.add('is-ready');
  print.querySelector('.yr-index').hidden = true;
  controls.hidden = false;
 }

 function initGifts(section) {
  const choices = section.querySelector('fieldset');
  const gifts = section.querySelectorAll('.yr-gift-screen img');
  const result = section.querySelector('.yr-result');
  function select() {
   const active = choices.querySelector(':checked');
   gifts.forEach((gift, i) => gift.classList.toggle('is-selected', choices.elements[i] === active));
   result.textContent = active.value;
  }
  choices.addEventListener('change', select);
  choices.hidden = false;
  select();
 }

 function initMail(dialog) {
  if (!dialog.showModal) return;
  const links = [...root.querySelectorAll('.yr-mail')];
  const read = root.querySelector('.yr-read');
  const message = dialog.querySelector('.yr-message');
  let selected;
  function select(link) {
   selected?.removeAttribute('aria-current');
   selected = link;
   link.setAttribute('aria-current', 'true');
   read.setAttribute('aria-label', link.getAttribute('aria-label'));
  }
  function open() {
   const img = selected.querySelector('img').cloneNode();
   img.loading = 'eager';
   dialog.querySelector('strong').textContent = img.alt;
   message.replaceChildren(img);
   dialog.showModal();
   message.scrollTop = 0;
  }
  links.forEach(link => {
   link.addEventListener('click', event => {
    if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    if (link === selected) open();
    else select(link);
   });
  });
  select(links[1]);
  read.hidden = false;
  read.setAttribute('aria-haspopup', 'dialog');
  read.addEventListener('click', open);
  dialog.addEventListener('click', event => {
   if (event.target === dialog) dialog.close();
  });
 }

 function initBridge(bridge) {
  if (reduced.matches || !window.IntersectionObserver) return;
  bridge.classList.add('is-waiting');
  const observer = new IntersectionObserver(([entry]) => {
   const visible = Math.min(entry.boundingClientRect.height, window.innerHeight);
   if (entry.intersectionRect.height < visible * .55) return;
   observer.disconnect();
   bridge.classList.remove('is-waiting');
  }, { threshold: Array.from({length: 21}, (_, i) => i / 20) });
  observer.observe(bridge);
 }

 initBook(root.querySelector('.yr-print'));
 initGifts(root.querySelector('.yr-gifts'));
 initMail(root.querySelector('.yr-reader'));
 initBridge(root.querySelector('.yr-bridge'));
})();
