(() => {
 'use strict';
 const root = document.querySelector('.payberry-case');
 if (!root) return;
 const find = s => root.querySelector(s);
 const all = (s, node = root) => Array.from(node.querySelectorAll(s));
 const demo = find('.pb-demo');
 const live = find('.pb-live');
 const invite = find('.pb-invite');
 const reduced = matchMedia('(prefers-reduced-motion: reduce)');
 let timer;
 demo.addEventListener('click', () => {
  clearTimeout(timer);
  const insert = demo.classList.toggle('pb-inserted');
  demo.setAttribute('aria-label', insert ? 'Вернуть карту' : 'Вставить карту в терминал. Демонстрация');
  invite.textContent = insert ? 'Оплата…' : 'Вставить карту';
  live.textContent = insert ? 'Оплата' : 'Карта извлечена';
  if (insert) timer = setTimeout(() => {
   invite.textContent = 'Вернуть карту';
   live.textContent = 'Оплачено 1 250 рублей';
  }, reduced.matches ? 0 : 800);
 });
 find('.pb-fallback').hidden = true;
 demo.hidden = false;

 const hint = find('.pb-hint');
 const descriptions = [
  hint.textContent,
  'Терминал связан со смартфоном по Bluetooth. Покупатель сверяет сумму и расписывается на экране.',
  'Оплата прошла по карте •• 2486. Покупатель выбирает, куда отправить чек — по СМС или на почту.'
 ];
 const totals = [['18 450 ₽','Выручка за смену · 8 продаж'],['19 700 ₽','Выручка за смену · 9 продаж'],['1 250 ₽','Букет с доставкой · 18:00']];
 const switches = new Map();
 function setup(container, initial, update) {
  const group = container.querySelector('.pb-steps');
  const buttons = all('button',group);
  const gallery = container.querySelector('[data-pb-gallery]');
  const links = all('a',gallery);
  function select(i) {
   buttons.forEach((b,j) => {
    b.setAttribute('aria-pressed',String(i === j));
    links[j].hidden = j !== i;
   });
   update(i);
  }
  buttons.forEach((b,i) => b.addEventListener('click',() => select(i)));
  switches.set(gallery,select);
  select(initial);
  group.hidden = false;
 }
 setup(find('.pb-app'),0,i => { hint.textContent = descriptions[i]; });
 setup(find('.pb-book'),1,i => {
  find('.pb-total strong').textContent = totals[i][0];
  find('.pb-total span').textContent = totals[i][1];
 });

 const dialog = find('dialog');
 if (typeof dialog.showModal !== 'function') return;
 const image = dialog.querySelector('img');
 const [prev,next] = all('div button',dialog);
 let links, gallery, index, start;
 function show(i) {
  index = (i + links.length) % links.length;
  const source = links[index].querySelector('source');
  image.src = source && matchMedia(source.media).matches ? source.srcset : links[index].href;
  image.alt = links[index].querySelector('img').alt;
  dialog.querySelector('span').textContent = gallery.dataset.pbGallery+' · '+(index+1)+' / '+links.length;
 }
 all('[data-pb-gallery]').forEach(group => {
  all('a',group).forEach((link,i) => link.addEventListener('click',event => {
   if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
   event.preventDefault();
   gallery = group;
   links = all('a',gallery);
   show(i);
   dialog.showModal();
  }));
 });
 prev.onclick = () => show(index-1);
 next.onclick = () => show(index+1);
 dialog.addEventListener('keydown',e => {
  if (e.key === 'ArrowLeft') show(index-1);
  if (e.key === 'ArrowRight') show(index+1);
 });
 dialog.addEventListener('click',e => { if (e.target === dialog) dialog.close(); });
 dialog.addEventListener('close',() => {
  if (switches.has(gallery)) {
   switches.get(gallery)(index);
   links[index].focus({preventScroll:true});
  }
 });
 image.addEventListener('pointerdown',e => { start = e.clientX; });
 image.addEventListener('pointercancel',() => { start = null; });
 image.addEventListener('pointerup',e => {
  if (start != null && Math.abs(e.clientX-start)>55) show(index+(e.clientX<start?1:-1));
  start = null;
 });
})();
