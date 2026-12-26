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
})();
