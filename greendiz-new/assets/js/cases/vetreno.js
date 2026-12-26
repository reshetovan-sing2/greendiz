(() => {
  document.querySelectorAll('.vetreno-case .rooms').forEach(section => {
    const track = section.querySelector('.track');
    const slides = Array.from(track.children);
    const buttons = section.querySelectorAll('.questions button');
    const single = section.classList.contains('housing');
    const count = slides.length;
    let active = 0;
    let start = null;

    function expand(button, open) {
      button.setAttribute('aria-expanded', String(open));
      document.getElementById(button.getAttribute('aria-controls')).setAttribute('aria-hidden', String(!open));
    }

    function show(index) {
      active = (index + count) % count;
      slides.forEach((slide, i) => {
        if (single) {
          slide.hidden = i !== active;
        } else {
          slide.dataset.pos = (i - active + count) % count;
          slide.setAttribute('aria-hidden', String(i !== active));
        }
        expand(buttons[i], i === active);
      });
    }

    buttons.forEach((button, i) => {
      button.addEventListener('click', () => {
        if (button.getAttribute('aria-expanded') === 'true') {
          expand(button, false);
        } else {
          show(i);
        }
      });
    });
    section.querySelectorAll('.controls button').forEach((button, i) => {
      button.addEventListener('click', () => show(active + (i ? 1 : -1)));
    });

    const surface = section.querySelector('.carousel');
    surface.addEventListener('pointerdown', event => {
      if (!event.isPrimary || event.button !== 0 || event.target.closest('button')) return;
      start = event.clientX;
      surface.setPointerCapture(event.pointerId);
    });
    surface.addEventListener('pointerup', event => {
      if (!event.isPrimary || start === null) return;
      const dx = event.clientX - start;
      start = null;
      if (Math.abs(dx) > 32) {
        show(active - Math.sign(dx));
      } else if (!single) {
        const target = document.elementFromPoint(event.clientX, event.clientY)?.closest('.handset');
        if (slides.includes(target)) show(slides.indexOf(target));
      }
    });
    surface.addEventListener('pointercancel', () => { start = null; });
    show(0);
  });
})();
