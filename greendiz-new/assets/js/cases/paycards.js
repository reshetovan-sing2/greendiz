(() => {
  const root = document.querySelector('.paycards-case');
  if (!root) return;

  const photo = root.querySelector('.pc-photo');
  const scan = photo.querySelector('.pc-scan');
  const result = photo.querySelector('.pc-result');
  scan.hidden = false;
  scan.addEventListener('click', () => {
    const scanned = photo.classList.toggle('is-scanned');
    result.hidden = !scanned;
    scan.setAttribute('aria-expanded', String(scanned));
    scan.querySelector('span').textContent = scanned ? 'Показать карту' : 'Сканировать карту';
  });

  const rail = root.querySelector('.pc-rail');
  const screens = Array.from(rail.children);
  const tools = root.querySelector('.pc-tools');
  const prev = tools.querySelector('[data-pc-prev]');
  const next = tools.querySelector('[data-pc-next]');
  const steps = Array.from(tools.querySelectorAll('[data-pc-step]'));
  const motion = matchMedia('(prefers-reduced-motion: reduce)');
  const stride = () => screens[1].offsetLeft - screens[0].offsetLeft;
  const index = () => Math.round(rail.scrollLeft / (stride() || 1));

  function moveTo(i) {
    rail.scrollTo({ left: stride() * i, behavior: motion.matches ? 'instant' : 'smooth' });
  }
  function update() {
    const end = rail.scrollLeft >= rail.scrollWidth - rail.clientWidth - 2;
    prev.disabled = rail.scrollLeft <= 2;
    next.disabled = end;
    const position = end ? screens.length - 1 : index();
    const selected = steps.filter(step => Number(step.dataset.pcStep) <= position).pop();
    steps.forEach(step => step.setAttribute('aria-pressed', String(step === selected)));
  }
  tools.hidden = false;
  prev.addEventListener('click', () => moveTo(index() - 1));
  next.addEventListener('click', () => moveTo(index() + 1));
  steps.forEach(step => step.addEventListener('click', () => moveTo(Number(step.dataset.pcStep))));
  rail.addEventListener('scroll', update, { passive: true });
  window.addEventListener('resize', update);
  update();

  const viewer = root.querySelector('.pc-viewer');
  if (!viewer.showModal) return;
  const image = viewer.querySelector('img');
  const caption = viewer.querySelector('.pc-paging span');
  let links;
  let active;
  let start;

  function show(i) {
    active = (i + links.length) % links.length;
    const link = links[active];
    image.alt = link.querySelector('img').alt;
    image.src = link.href;
    caption.textContent = (active + 1) + ' / ' + links.length + '   ' + image.alt;
  }
  root.querySelectorAll('[data-pc-gallery]').forEach(group => {
    const items = Array.from(group.querySelectorAll('a'));
    items.forEach((link, i) => link.addEventListener('click', event => {
      if (event.ctrlKey || event.metaKey || event.altKey || event.shiftKey) return;
      event.preventDefault();
      links = items;
      viewer.setAttribute('aria-label', group.dataset.pcGallery);
      show(i);
      viewer.showModal();
    }));
  });
  viewer.querySelector('[data-pc-prev]').addEventListener('click', () => show(active - 1));
  viewer.querySelector('[data-pc-next]').addEventListener('click', () => show(active + 1));
  viewer.addEventListener('keydown', event => {
    if (event.key === 'ArrowRight') show(active + 1);
    if (event.key === 'ArrowLeft') show(active - 1);
  });
  viewer.addEventListener('click', event => {
    if (event.target === viewer) viewer.close();
  });
  image.addEventListener('pointerdown', event => {
    start = event.isPrimary ? event.clientX : null;
  });
  image.addEventListener('pointercancel', () => { start = null; });
  image.addEventListener('pointerup', event => {
    if (start == null) return;
    const delta = event.clientX - start;
    if (Math.abs(delta) > 45) show(active - Math.sign(delta));
    start = null;
  });
})();
