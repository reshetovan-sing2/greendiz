(() => {
  const root = document.querySelector('.paymo-case');
  if (!root) return;

  const card = root.querySelector('.pm-card');
  const pull = root.querySelector('.pm-pull');
  let open = false;
  let drag;

  function setCard(expanded) {
    open = expanded;
    card.style.setProperty('--pull', open ? 1 : 0);
    pull.setAttribute('aria-expanded', String(open));
    pull.textContent = open ? 'Спрятать вкладыш' : 'Вытянуть вкладыш';
  }

  setCard(false);
  card.classList.add('is-ready');
  pull.hidden = false;
  pull.addEventListener('click', () => setCard(!open));
  card.addEventListener('pointerdown', event => {
    if (!event.isPrimary || event.button !== 0) return;
    event.preventDefault();
    card.setPointerCapture(event.pointerId);
    drag = { x: event.clientX, distance: card.clientWidth * 380 / 1160 };
    card.classList.add('is-dragging');
  });
  card.addEventListener('pointermove', event => {
    if (!drag || !card.hasPointerCapture(event.pointerId)) return;
    const value = Number(open) + (event.clientX - drag.x) / drag.distance;
    card.style.setProperty('--pull', Math.min(1, Math.max(0, value)));
  });
  card.addEventListener('pointerup', event => {
    if (!drag || !card.hasPointerCapture(event.pointerId)) return;
    const dx = event.clientX - drag.x;
    card.classList.remove('is-dragging');
    setCard(Math.abs(dx) < 5 ? !open : Number(open) + dx / drag.distance >= .5);
    drag = null;
  });
  card.addEventListener('lostpointercapture', () => {
    if (!drag) return;
    drag = null;
    card.classList.remove('is-dragging');
    setCard(open);
  });

  const reader = root.querySelector('.pm-reader');
  const book = reader.querySelector('.pm-book');
  const spreads = [...book.children];
  const controls = reader.querySelector('.pm-tools');
  const [prev, next] = controls.querySelectorAll('button');
  const status = controls.querySelector('[role="status"]');
  const mobile = matchMedia('(max-width: 740px)');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  let page = 0;
  let start;
  let frame;
  function turn(from, to, previous) {
    const single = mobile.matches;
    const direction = page > previous ? 1 : -1;
    const front = from.querySelector('img');
    const back = to.querySelector('img');
    if (!front.naturalWidth || !back.naturalWidth) return;

    const leaf = document.createElement('canvas');
    const ctx = leaf.getContext('2d');
    if (!ctx) return;
    const width = Math.min(2000, Math.round(book.clientWidth * devicePixelRatio));
    const span = single ? width : width / 2;
    const height = span * front.naturalHeight / (front.naturalWidth / 2);
    const spine = single ? (direction > 0 ? 0 : width) : span;
    leaf.width = width;
    leaf.height = Math.round(height * 1.3);
    leaf.className = 'pm-leaf';
    leaf.setAttribute('aria-hidden', 'true');
    book.append(leaf);
    ctx.translate(spine, leaf.height / 2);
    const startTime = performance.now();
    const strips = Math.ceil(span / 4);
    const step = span / strips;
    const source = front.naturalWidth / 2;

    function draw(now) {
      const t = Math.min(1, (now - startTime) / (single ? 650 : 960));
      if (t >= 1 || reduced.matches) {
        leaf.remove();
        return;
      }
      const progress = (1 - Math.cos(Math.PI * t)) / 2;
      const bend = Math.sin(Math.PI * progress);
      ctx.clearRect(-spine, -leaf.height / 2, width, leaf.height);
      if (!single) {
        const left = direction > 0;
        ctx.drawImage(front, left ? 0 : source, 0, source, front.naturalHeight,
          left ? -span : 0, -height / 2, span, height);
      }

      const shadowWidth = span * (.05 + .45 * bend);
      const center = direction * span * Math.cos(progress * Math.PI);
      const shadow = ctx.createLinearGradient(center - shadowWidth, 0, center + shadowWidth, 0);
      shadow.addColorStop(0, 'transparent');
      shadow.addColorStop(.5, 'rgba(10, 19, 42, .36)');
      shadow.addColorStop(1, 'transparent');
      ctx.globalAlpha = bend;
      ctx.fillStyle = shadow;
      ctx.fillRect(-spine, -height / 2, width, height);
      ctx.globalAlpha = 1;

      // The free edge lifts first. Integrate the local angle along the sheet.
      let x = 0;
      let z = 0;
      for (let i = 0; i < strips; i++) {
        const u = (i + .5) / strips;
        const angle = Math.PI * progress + (u - .5) * 1.65 * bend;
        const nextX = x + direction * step * Math.cos(angle);
        z += step * Math.sin(angle);
        const rise = z / span;
        const h = height * (1 + rise * .18);
        const reverse = (nextX < x) !== (direction < 0);
        const image = reverse ? back : front;
        const side = single ? previous % 2 : Number(nextX > x);
        const offset = side + (nextX > x ? i : strips - i - 1) / strips;
        const edge = Math.min(x, nextX);
        const w = Math.abs(nextX - x) + .7;
        const y = -h / 2 - height * .035 * rise;
        ctx.drawImage(image, offset * source, 0, source / strips, image.naturalHeight, edge, y, w, h);
        ctx.globalAlpha = .32 * (1 - Math.abs(Math.cos(angle)));
        ctx.fillStyle = '#13182c';
        ctx.fillRect(edge, y, w, h);
        ctx.globalAlpha = 1;
        x = nextX;
        if (single && reverse) break;
      }
      frame = requestAnimationFrame(draw);
    }
    draw(startTime);
  }

  function show(target, animate = true) {
    const step = mobile.matches ? 1 : 2;
    const limit = spreads.length * 2 - step;
    const old = spreads[Math.floor(page / 2)];
    const previous = page;
    const forward = target > page;
    page = Math.max(0, Math.min(limit, target - target % step));
    const active = spreads[Math.floor(page / 2)];
    cancelAnimationFrame(frame);
    book.querySelector('.pm-leaf')?.remove();
    spreads.forEach(spread => { spread.hidden = spread !== active; });
    active.classList.toggle('pm-right', page % 2 === 1);
    const img = active.querySelector('img');
    if (animate) {
      img.loading = 'eager';
      const adjacent = spreads[Math.floor(page / 2) + (forward ? 1 : -1)];
      if (adjacent) adjacent.querySelector('img').loading = 'eager';
    }
    if (animate && !reduced.matches && page !== previous) turn(old, active, previous);
    const number = step === 1 ? page + 2 : `${page + 2}–${page + 3}`;
    status.textContent = `${number} · ${img.alt}`;
    prev.setAttribute('aria-disabled', String(page === 0));
    next.setAttribute('aria-disabled', String(page === limit));
  }

  function move(direction) {
    if ((direction < 0 ? prev : next).getAttribute('aria-disabled') === 'true') return;
    show(page + direction * (mobile.matches ? 1 : 2));
  }

  // Warm the second spread only when the reader is near the viewport.
  if ('IntersectionObserver' in window && spreads.length > 1) {
    const observer = new IntersectionObserver(([entry]) => {
      if (!entry.isIntersecting) return;
      spreads[1].querySelector('img').loading = 'eager';
      observer.disconnect();
    }, { rootMargin: '360px' });
    observer.observe(reader);
  }
  show(0, false);
  controls.hidden = false;
  reader.classList.add('is-ready');
  prev.addEventListener('click', () => move(-1));
  next.addEventListener('click', () => move(1));
  mobile.addEventListener('change', () => show(page, false));
  reader.addEventListener('keydown', event => {
    if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
    event.preventDefault();
    move(event.key === 'ArrowLeft' ? -1 : 1);
  });
  book.addEventListener('dragstart', event => event.preventDefault());
  book.addEventListener('pointerdown', event => {
    if (!event.isPrimary || event.button !== 0) return;
    start = event.clientX;
    event.target.setPointerCapture(event.pointerId);
  });
  book.addEventListener('pointercancel', () => { start = null; });
  book.addEventListener('pointerup', event => {
    if (!event.isPrimary || start === null) return;
    const dx = event.clientX - start;
    start = null;
    if (Math.abs(dx) < 36) return;
    move(-Math.sign(dx));
  });

  const receipt = root.querySelector('.pm-receipt');
  const detail = root.querySelector('.pm-detail');
  if (receipt.showModal) {
    detail.setAttribute('aria-haspopup', 'dialog');
    detail.addEventListener('click', event => {
      event.preventDefault();
      receipt.showModal();
      receipt.scrollTop = 0;
    });
    receipt.addEventListener('click', event => {
      if (event.target === receipt) receipt.close();
    });
  }
})();
