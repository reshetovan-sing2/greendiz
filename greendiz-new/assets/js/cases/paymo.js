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
  let swiped = false;

  // Only the two moving faces and the stationary half of the old spread are temporary.
  function turn(from, to, forward) {
    const left = 'inset(0 50% 0 0)';
    const right = 'inset(0 0 0 50%)';
    const angle = forward ? -180 : 180;
    const timing = { duration: 620, easing: 'cubic-bezier(.45,0,.2,1)' };
    function layer(source, clip, first, last) {
      const face = document.createElement('div');
      face.className = 'pm-leaf pm-spread';
      face.setAttribute('aria-hidden', 'true');
      face.style.clipPath = clip;
      face.append(source.querySelector('img').cloneNode());
      book.append(face);
      face.animate([
        { transform: `rotateY(${first}deg)` },
        { transform: `rotateY(${last}deg)` }
      ], timing).onfinish = () => face.remove();
    }
    layer(from, forward ? left : right, 0, 0);
    layer(from, forward ? right : left, 0, angle);
    layer(to, forward ? left : right, -angle, 0);
  }

  function show(target, animate = true) {
    const step = mobile.matches ? 1 : 2;
    const limit = spreads.length * 2 - step;
    const old = spreads[Math.floor(page / 2)];
    const forward = target > page;
    page = Math.max(0, Math.min(limit, target - target % step));
    const active = spreads[Math.floor(page / 2)];
    book.querySelectorAll('.pm-leaf').forEach(face => face.remove());
    spreads.forEach(spread => { spread.hidden = spread !== active; });
    active.classList.toggle('pm-right', page % 2 === 1);
    const img = active.querySelector('img');
    if (animate) {
      img.loading = 'eager';
      const adjacent = spreads[Math.floor(page / 2) + (forward ? 1 : -1)];
      if (adjacent) adjacent.querySelector('img').loading = 'eager';
    }
    if (animate && !reduced.matches && active.animate) {
      if (mobile.matches) {
        active.animate([{ opacity: .35, transform: `translateX(${forward ? 4 : -4}%)` }, { opacity: 1, transform: 'none' }], 240);
      } else if (old !== active && img.complete) {
        turn(old, active, forward);
      }
    }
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
    const focused = book.contains(document.activeElement);
    move(event.key === 'ArrowLeft' ? -1 : 1);
    if (focused) spreads[Math.floor(page / 2)].focus({ preventScroll: true });
  });
  book.addEventListener('dragstart', event => event.preventDefault());
  book.addEventListener('pointerdown', event => {
    if (!event.isPrimary || event.button !== 0) return;
    swiped = false;
    start = event.clientX;
    event.target.setPointerCapture(event.pointerId);
  });
  book.addEventListener('pointercancel', () => { start = null; });
  book.addEventListener('pointerup', event => {
    if (!event.isPrimary || start === null) return;
    const dx = event.clientX - start;
    start = null;
    if (Math.abs(dx) < 36) return;
    swiped = true;
    move(-Math.sign(dx));
  });

  book.addEventListener('click', event => {
    if (swiped && event.detail) event.preventDefault();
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
