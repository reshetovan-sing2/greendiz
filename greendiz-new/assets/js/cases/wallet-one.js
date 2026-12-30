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
    canvas.classList.toggle('is-long', gallery.matches('.w1-letters, .w1-sites'));
    setZoom(false);
    image.alt = item.querySelector('img').alt;
    image.src = item.href;
    arrows.forEach(button => { button.hidden = items.length < 2; });
    viewer.querySelector('span').textContent = gallery.dataset.gallery +
      (items.length > 1 ? ' · ' + (current + 1) + ' / ' + items.length : '');
  }

  for (const group of root.querySelectorAll('[data-gallery]')) {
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
  }

  const spreads = root.querySelector('.w1-spreads');
  const pages = [...spreads.querySelectorAll('a')];
  const pager = root.querySelector('.w1-pager');
  const count = pager.querySelector('span');
  const play = pager.querySelector('.w1-play');
  let page = 0;
  let timer;
  let inView = false;
  let playing = !reduced.matches;

  function schedule() {
    clearTimeout(timer);
    if (!playing || !inView || document.hidden || viewer.open) return;
    timer = setTimeout(() => selectPage(page + 1), 5000);
  }

  function selectPage(index) {
    page = (index + pages.length) % pages.length;
    pages.forEach((link, i) => {
      link.classList.toggle('is-active', i === page);
      link.inert = i !== page;
    });
    count.textContent = (page + 1) + ' / ' + pages.length;
    schedule();
  }

  function setPlaying(enabled) {
    playing = enabled;
    play.setAttribute('aria-label', playing ? 'Остановить смену разворотов' : 'Включить смену разворотов');
    play.children[0].toggleAttribute('hidden', !playing);
    play.children[1].toggleAttribute('hidden', playing);
    count.setAttribute('aria-live', playing ? 'off' : 'polite');
    schedule();
  }

  play.addEventListener('click', () => setPlaying(!playing));
  for (const button of pager.querySelectorAll('[data-step]')) {
    button.addEventListener('click', () => {
      setPlaying(false);
      selectPage(page + Number(button.dataset.step));
    });
  }
  spreads.addEventListener('focusin', () => setPlaying(false));
  spreads.addEventListener('click', () => setPlaying(false));
  document.addEventListener('visibilitychange', schedule);
  viewer.addEventListener('close', schedule);
  reduced.addEventListener('change', () => {
    if (reduced.matches) setPlaying(false);
  });
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(([entry]) => {
      inView = entry.isIntersecting;
      schedule();
    }, { threshold: 0.15 });
    observer.observe(spreads);
  } else {
    inView = true;
  }
  setPlaying(playing);
  selectPage(0);
  spreads.classList.add('is-ready');
  pager.hidden = false;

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
