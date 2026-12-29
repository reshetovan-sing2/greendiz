(() => {
  const root = document.querySelector('.wallet-one-case');
  if (!root) return;

  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const viewer = root.querySelector('.w1-viewer');
  const canvas = viewer.querySelector('.w1-canvas');
  const image = canvas.querySelector('img');
  const zoom = viewer.querySelector('.w1-zoom');
  const arrows = viewer.querySelectorAll('[data-step]');
  let gallery;
  let current;

  function setZoom(enlarged) {
    const width = Math.max(image.naturalWidth, image.clientWidth * 1.6);
    image.style.width = enlarged ? width + 'px' : '';
    canvas.classList.toggle('is-zoomed', enlarged);
    zoom.setAttribute('aria-label', enlarged ? 'Уменьшить макет' : 'Увеличить макет');
    zoom.textContent = enlarged ? '−' : '+';
    canvas.scrollTo(0, 0);
  }

  function show(index) {
    const items = gallery.querySelectorAll('a');
    current = (index + items.length) % items.length;
    const item = items[current];
    setZoom(false);
    image.alt = item.querySelector('img').alt;
    image.src = item.href;
    arrows.forEach(button => { button.hidden = items.length < 2; });
    viewer.querySelector('span').textContent = gallery.dataset.gallery +
      (items.length > 1 ? ' · ' + (current + 1) + ' / ' + items.length : '');
  }

  for (const group of root.querySelectorAll('[data-gallery]')) {
    const track = group.classList.contains('w1-track');
    const links = [...group.querySelectorAll('a')];
    if (typeof viewer.showModal === 'function') {
      links.forEach((link, i) => {
        link.setAttribute('aria-haspopup', 'dialog');
        link.addEventListener('click', event => {
          if (event.ctrlKey || event.shiftKey || event.metaKey || event.altKey || event.button) return;
          event.preventDefault();
          gallery = group;
          show(i);
          viewer.showModal();
        });
      });
    }
    if (!track) continue;

    const controls = group.parentElement.querySelector('.w1-pager, .w1-switch');
    const counter = controls.querySelector('span');
    const buttons = [...controls.querySelectorAll('button')];
    let active = -1;
    function update() {
      const index = Math.round(group.scrollLeft / group.clientWidth) || 0;
      if (active === index) return;
      active = Math.max(0, Math.min(index, links.length - 1));
      if (counter) {
        counter.textContent = (active + 1) + ' / ' + links.length;
      } else {
        buttons.forEach((button, i) => button.setAttribute('aria-pressed', String(i === active)));
      }
    }
    buttons.forEach((button, i) => {
      button.addEventListener('click', () => {
        const step = Number(button.dataset.step);
        const index = step ? (active + step + links.length) % links.length : i;
        group.scrollTo({ left: index * group.clientWidth, behavior: reduced.matches ? 'instant' : 'smooth' });
      });
    });
    group.addEventListener('scroll', update, { passive: true });
    controls.hidden = false;
    group.classList.add('is-ready');
    update();
  }

  for (const button of arrows) {
    button.addEventListener('click', () => show(current + Number(button.dataset.step)));
  }
  for (const target of [zoom, image]) {
    target.addEventListener('click', () => setZoom(!canvas.classList.contains('is-zoomed')));
  }
  viewer.addEventListener('keydown', event => {
    if (event.altKey || event.ctrlKey || event.metaKey || canvas.classList.contains('is-zoomed')) return;
    if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
    event.preventDefault();
    show(current + (event.key === 'ArrowLeft' ? -1 : 1));
  });
  canvas.addEventListener('click', event => {
    if (event.target === canvas) viewer.close();
  });
})();
