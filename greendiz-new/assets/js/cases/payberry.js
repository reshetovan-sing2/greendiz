(() => {
 'use strict';
 const root = document.querySelector('.payberry-case');
 if (!root) return;
 const find = s => root.querySelector(s);
 const all = (s, node = root) => Array.from(node.querySelectorAll(s));
 const demo = find('.pb-demo');
 const live = find('.pb-live');
 const invite = find('.pb-invite span');
 const reduced = matchMedia('(prefers-reduced-motion: reduce)');
 demo.addEventListener('click', () => {
  if (demo.getAttribute('aria-disabled') === 'true') return;
  if (demo.dataset.state === 'paid') {
   demo.dataset.state = 'idle';
   demo.setAttribute('aria-label', 'Вставить карту в терминал. Демонстрация');
   invite.textContent = 'Вставить карту';
   live.textContent = 'Карта извлечена';
   return;
  }
  demo.dataset.state = 'inserting';
  demo.setAttribute('aria-disabled', 'true');
  demo.setAttribute('aria-label', 'Обработка платежа');
  invite.textContent = 'Обработка…';
  live.textContent = 'Обработка платежа';
  setTimeout(() => {
   demo.dataset.state = 'processing';
   setTimeout(() => {
    demo.dataset.state = 'paid';
    demo.setAttribute('aria-disabled', 'false');
    demo.setAttribute('aria-label', 'Вернуть карту');
    invite.textContent = 'Вернуть карту';
    live.textContent = 'Оплачено 1 250 рублей';
   }, 1400);
  }, reduced.matches ? 0 : 640);
 });
 find('.pb-fallback').hidden = true;
 demo.hidden = false;

 const hint = find('.pb-hint');
 const descriptions = [
  hint.textContent,
  'Покупатель сверяет сумму и расписывается в выделенной области. Если подпись не получилась, её можно стереть.',
  'Продавец видит подтверждение оплаты и может сразу отправить чек по СМС или электронной почте.'
 ];
 const totals = [['18 450 ₽','Выручка за смену · 8 продаж'],['19 700 ₽','Выручка за смену · 9 продаж'],['1 250 ₽','Букет с доставкой · 18:00']];
 function setup(container, initial, update) {
  const group = container.querySelector('.pb-steps');
  const buttons = all('button',group);
  const screens = all('.pb-phones > img, .pb-reports > picture',container);
  function select(i) {
   buttons.forEach((b,j) => {
    b.setAttribute('aria-pressed',String(i === j));
    screens[j].hidden = j !== i;
   });
   update(i);
  }
  buttons.forEach((b,i) => b.addEventListener('click',() => select(i)));
  select(initial);
  group.hidden = false;
 }
 setup(find('.pb-app'),0,i => { hint.textContent = descriptions[i]; });
 setup(find('.pb-book'),1,i => {
  find('.pb-total strong').textContent = totals[i][0];
  find('.pb-total span').textContent = totals[i][1];
 });
})();
