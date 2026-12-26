(() => {
  'use strict';
  const root = document.querySelector('.redexpress-case');
  if (!root) return;

  function switcher(selector, initial) {
    const group = root.querySelector(selector);
    const buttons = Array.from(group.querySelectorAll('button'));
    const panels = buttons.map(button => root.querySelector('#' + button.getAttribute('aria-controls')));
    function select(index) {
      panels.forEach((panel, i) => {
        panel.hidden = index !== i;
        buttons[i].setAttribute('aria-pressed', String(index === i));
      });
    }
    buttons.forEach((button, i) => button.addEventListener('click', () => select(i)));
    select(initial);
    group.hidden = false;
    return select;
  }

  const compare = switcher('.rx-switch', 1);
  const showSlide = switcher('.rx-toc', 0);
  const steps = root.querySelectorAll('.rx-steps details');
  const scenes = root.querySelectorAll('.rx-scenes img');
  steps.forEach((step, index) => {
    step.addEventListener('toggle', () => {
      if (!step.open) return;
      steps.forEach((other, i) => {
        if (i !== index) other.open = false;
        scenes[i].hidden = i !== index;
      });
    });
  });

  const viewer = root.querySelector('.rx-viewer');
  if (!viewer || typeof viewer.showModal !== 'function') return;
  const canvas = viewer.querySelector('.rx-canvas');
  const image = canvas.querySelector('img');
  const counter = viewer.querySelector('[aria-live]');
  const zoom = viewer.querySelector('[data-rx-scale]');
  let items, current, isDeck, trigger;

  function setZoom(full, x = 0, y = 0) {
    canvas.classList.toggle('rx-full', full);
    zoom.textContent = full ? '−' : '+';
    zoom.setAttribute('aria-pressed', String(full));
    zoom.setAttribute('aria-label', full ? 'Уменьшить' : 'Увеличить');
    canvas.scrollLeft = full ? (image.naturalWidth - canvas.clientWidth) / 2 + x : 0;
    canvas.scrollTop = full ? (image.naturalHeight - canvas.clientHeight) / 2 + y : 0;
  }

  function show(index) {
    current = (index + items.length) % items.length;
    const source = items[current].querySelector('img');
    setZoom(false);
    image.src = source.src;
    image.alt = source.alt;
    counter.textContent = (current + 1) + ' / ' + items.length;
    if (isDeck) showSlide(current);
    else compare(current === 0 ? 0 : 1);
  }

  root.querySelectorAll('[data-rx-zoom]').forEach(link => {
    link.setAttribute('aria-haspopup', 'dialog');
    link.addEventListener('click', event => {
      if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
      event.preventDefault();
      trigger = link;
      isDeck = Boolean(link.closest('.rx-pages'));
      items = Array.from(link.closest('.rx-pages, .rx-compare').querySelectorAll('[data-rx-zoom]'));
      show(items.indexOf(link));
      viewer.showModal();
    });
  });

  viewer.querySelector('[data-rx-close]').addEventListener('click', () => viewer.close());
  viewer.querySelector('[data-rx-prev]').addEventListener('click', () => show(current - 1));
  viewer.querySelector('[data-rx-next]').addEventListener('click', () => show(current + 1));
  viewer.addEventListener('keydown', event => {
    if (canvas.classList.contains('rx-full')) return;
    if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
      event.preventDefault();
      show(current + (event.key === 'ArrowRight' ? 1 : -1));
    }
  });
  zoom.addEventListener('click', () => setZoom(!canvas.classList.contains('rx-full')));
  image.addEventListener('click', event => {
    if (canvas.classList.contains('rx-full')) return setZoom(false);
    if (!image.naturalWidth) return;
    const bounds = image.getBoundingClientRect();
    const scale = Math.min(bounds.width / image.naturalWidth, bounds.height / image.naturalHeight);
    const x = (event.clientX - bounds.left - bounds.width / 2) / scale;
    const y = (event.clientY - bounds.top - bounds.height / 2) / scale;
    setZoom(true, x, y);
  });
  viewer.addEventListener('click', event => {
    if (event.target === viewer) viewer.close();
  });
  viewer.addEventListener('close', () => {
    const active = trigger.closest('[hidden]') ? items[current] : trigger;
    active.focus({ preventScroll: true });
  });
})();
