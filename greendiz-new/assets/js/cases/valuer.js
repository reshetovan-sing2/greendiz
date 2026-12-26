(() => {
  const root = document.querySelector('.mv-case');
  if (!root) return;

  const years = root.querySelector('.mv-years');
  const stat = root.querySelector('.mv-stat');
  const buttons = years.querySelectorAll('button');
  buttons.forEach(button => {
    button.addEventListener('click', () => {
      const { before, after, rate } = button.dataset;
      buttons.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
      stat.querySelector('[data-year]').textContent = button.textContent;
      stat.querySelector('[data-before]').textContent = before;
      stat.querySelector('[data-after]').textContent = after;
      stat.querySelector('strong').textContent = '−' + rate + '%';
      stat.querySelector('circle:last-child').setAttribute('stroke-dasharray', rate.replace(',', '.') + ' 100');
    });
  });
  years.hidden = false;

  if (!('IntersectionObserver' in window)) return;
  const tour = root.querySelector('.mv-tour');
  const frame = tour.querySelector('.mv-browser');
  const steps = tour.querySelectorAll('li');
  const show = step => frame.style.setProperty('--mv-top', step.style.getPropertyValue('--mv-top'));
  const layout = window.matchMedia('(min-width:901px) and (min-height:600px) and (prefers-reduced-motion:no-preference)');
  let observer;
  function syncLayout() {
    if (observer) observer.disconnect();
    tour.classList.toggle('is-ready', layout.matches);
    if (!layout.matches) return;

    const inset = Math.floor(window.innerHeight * 0.49);
    observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) show(entry.target);
      });
    }, { rootMargin: '-' + inset + 'px 0px' });
    show(steps[0]);
    steps.forEach(step => observer.observe(step));
  }
  syncLayout();
  window.addEventListener('resize', syncLayout);
  layout.addEventListener('change', syncLayout);
})();
