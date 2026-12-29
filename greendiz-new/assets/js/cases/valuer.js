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
})();
