(() => {
  const root = document.querySelector('.mv-case');
  if (!root) return;

  const choices = root.querySelectorAll('.mv-choices button');
  function select(active) {
    choices.forEach(button => {
      const selected = button === active;
      button.setAttribute('aria-pressed', String(selected));
      document.getElementById(button.getAttribute('aria-controls')).hidden = !selected;
    });
  }
  choices.forEach(button => button.addEventListener('click', () => select(button)));
  select(choices[0]);

  const viewer = root.querySelector('.mv-view');
  if (!viewer.showModal) return;
  viewer.querySelector('button').addEventListener('click', () => viewer.close());
  const area = viewer.querySelector('[role="region"]');
  root.querySelectorAll('.mv-zoom').forEach(link => {
    link.addEventListener('click', event => {
      if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
      event.preventDefault();
      const image = link.querySelector('img').cloneNode();
      image.loading = 'eager';
      area.replaceChildren(image);
      viewer.showModal();
      area.scrollTo(0, 0);
    });
  });
  viewer.addEventListener('click', event => {
    if (event.target === viewer) viewer.close();
  });
})();
