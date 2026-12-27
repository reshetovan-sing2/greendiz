(() => {
  const root = document.querySelector('.paycards-case');
  if (!root) return;

  const photo = root.querySelector('.pc-photo');
  const scan = root.querySelector('.pc-scan');
  const target = photo.querySelector('.pc-target');
  const result = photo.querySelector('.pc-result');
  scan.hidden = false;
  function toggleScan() {
    const scanned = photo.classList.toggle('is-scanned');
    result.hidden = !scanned;
    const label = scanned ? 'Показать карту' : 'Сканировать карту';
    scan.setAttribute('aria-expanded', String(scanned));
    target.setAttribute('aria-expanded', String(scanned));
    target.setAttribute('aria-label', label);
    scan.querySelector('span').textContent = label;
  }
  scan.addEventListener('click', toggleScan);
  target.addEventListener('click', toggleScan);

  const phone = root.querySelector('.pc-phone');
  const guide = root.querySelector('.pc-guide');
  const reset = guide.querySelector('button');
  const hint = guide.querySelector('p');
  const brackets = '<i></i>'.repeat(4);
  const card = '<img class="plastic" alt="Sample card ending in 3772">';
  const icons = {
    focus: 'M3 8V5q0-2 2-2h3m8 0h3q2 0 2 2v3m0 8v3q0 2-2 2h-3M8 21H5q-2 0-2-2v-3M2 12h20',
    back: 'm15 5-7 7 7 7',
    check: 'm4 12 5.5 5.5L20 6.5',
    del: 'M2 12l6-8h14v16H8zM11 9l6 6m0-6-6 6',
    card: 'M2 5h20v14H2zM2 9h20M5 15h3',
    lock: 'M5 10h14v11H5zM8 10V7a4 4 0 0 1 8 0v3M12 14v3'
  };
  const icon = id => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"><path d="' + icons[id] + '"/></svg>';
  const status='<div class="status">9:41<span></span><svg viewBox="0 0 72 16" fill="currentColor"><path d="M0 13v-3h3v3h-3m5 0V8h3v5h-3m5 0V5h3v8h-3m5 0V2h3v11h-3M24 5q9-8 18 0l-2 2q-7-6-14 0zm3 4q6-6 12 0l-2 2q-4-4-8 0zm3 3q3-3 6 0l-3 3z"/><rect x="47" y="2" width="22" height="12" rx="3" stroke="currentColor" fill="none"/><rect x="49" y="4" width="18" height="8" rx="1"/><path d="M71 6v4h1V6z"/></svg></div>';
  const action=(label,n,cls='primary')=>'<button type="button" class="'+cls+'" data-go="'+n+'">'+label+'</button>';
  const field=(k,v)=>'<div class="field">'+k+'<b>'+v+'</b></div>';
  const titles=['Checkout','Scan card','Card details','Security code','Security code','Security code','Security code','Payment','Payment','Payment','Save card','My cards','Sample details'];
  function ui(n) {
    let content = '';
    const cv = n >= 3 && n <= 6;
    const dark = n === 1 || n === 7;
    const back = [-1,0,1,2,2,2,2,-1,-1,-1,9,-1,1][n];
    const head='<div class="bar">'+(back<0?'':action(icon('back'),back,'back'))+titles[n]+'</div>';
    const mini='<div class="mini">'+card+'<div>Debit card<b>•••• 3772</b></div></div>';
    if (n === 0) content = '<div class="total"><span>Order total</span><strong>$100<small>.00</small></strong></div><div class="summary">'+field('Subtotal','$95.00')+field('Delivery','$5.00')+'</div>'+action(icon('card')+'Pay by card',1);
    if (n === 1) content = '<div class="camera"><div class="target"><div class="corners">'+brackets+'</div>'+card+'<div class="beam"></div></div></div><p>Fit the card inside the frame</p>'+action(icon('focus')+'Scan sample card',2)+action('Enter manually',12,'secondary');
    if (n === 2||n===12) content = (n===2?card:'<p>Check the sample details below.</p>')+'<div class="data">'+field('Card number',n===2?'••••   ••••   ••••   3772':'Sample card ending in 3772')+field('Cardholder','Alex Morgan')+field('Expiry date','08/30')+'</div>'+action(n===2?'Continue':'Use sample details',n===2?3:2)+action('Scan again',1,'secondary');
    if (cv) content = mini+'<p>Enter any three digits for this demo.</p><div class="dots">'+[0,1,2].map(i=>'<i class="'+(i<n-3?'filled':'')+'"></i>').join('')+'</div><div class="pad">'+[1,2,3,4,5,6,7,8,9,'',0,'delete'].map(x=>x===''?'<span></span>':'<button type="button" data-key="'+x+'" aria-label="'+x+'">'+(x==='delete'?icon('del'):x)+'</button>').join('')+'</div><button type="button" class="primary" data-go="7" '+(n!==6?'disabled':'')+'>'+icon('lock')+'Pay $100.00</button>';
    if (n === 7) content = '<div class="finish"><div class="loading"></div><strong>Processing…</strong><p>Confirming your payment</p></div>';
    if (n === 9||n===11) content = '<div class="finish"><div class="success">'+icon('check')+'</div><strong>'+(n===11?'Card saved':'Payment complete')+'</strong><p>'+(n===11?'<span class="alias"></span> ending in 3772':'$100.00 · Card ending in 3772')+'</p></div>'+(n===11?action('Done',-1):action('Save card',10)+action('Not now',-1,'secondary'));
    if (n === 10) content = card+'<div class="data">'+field('Card number','••••   ••••   ••••   3772')+'<label>Card nickname<input class="pc-nickname" value="My card" maxlength="18" autocomplete="off"></label></div>'+action('Save card',11)+action('Cancel',-1,'secondary');
    return '<div class="screen s'+n+(dark?' dark':'')+'">'+status+head+'<div class="inside">'+content+'</div><div class="foot">Demo only · No real payments</div></div>';
  }
  const instructions = [
    'Нажмите Pay by card, чтобы открыть сканер.',
    'Нажмите Scan sample card. Камера устройства не понадобится.',
    'Проверьте реквизиты и нажмите Continue.',
    'Введите любые три цифры на клавиатуре телефона.',
    'Осталось две цифры.', 'Осталась одна цифра.',
    'Нажмите Pay $100.00, чтобы подтвердить оплату.',
    'Подтверждаем тестовый платёж…', '',
    'Готово! Можете сохранить карту для следующей покупки.',
    'Дайте карте имя и нажмите Save card.',
    'Карта сохранена только в этой демонстрации.',
    'Нажмите Use sample details, чтобы использовать тестовые данные.'
  ];
  let current = 0;
  let timer;
  function go(n, focus = true) {
    clearTimeout(timer);
    if (n < 0) n = 0;
    const nickname = phone.querySelector('.pc-nickname')?.value.trim() || 'My card';
    current = n;
    phone.innerHTML = ui(n);
    const image = phone.querySelector('.plastic');
    if (image) image.src = target.querySelector('img').src;
    if (n === 11) phone.querySelector('.alias').textContent = nickname;
    hint.textContent = instructions[n];
    reset.disabled = n === 0;
    phone.querySelector('.back')?.setAttribute('aria-label', 'Back');
    const bar = phone.querySelector('.bar');
    bar.tabIndex = -1;
    if (focus) bar.focus({preventScroll: true});
    if (n === 7) timer = setTimeout(() => go(9, phone.contains(document.activeElement)), 1350);
  }
  function key(k) {
    if (current < 3 || current > 6) return;
    if (k === 'delete' || k === 'Backspace') {
      if (current > 3) go(current - 1);
    } else if (/^[0-9]$/.test(k) && current < 6) go(current + 1);
  }
  phone.addEventListener('click', event => {
    const button = event.target.closest('button');
    if (!button || button.disabled) return;
    if (button.dataset.go !== undefined) go(Number(button.dataset.go));
    else if (button.dataset.key) key(button.dataset.key);
  });
  phone.addEventListener('keydown', event => {
    if (current < 3 || current > 6 || event.ctrlKey || event.metaKey || event.altKey) return;
    if (/^[0-9]$/.test(event.key) || event.key === 'Backspace') {
      event.preventDefault();
      key(event.key);
    }
  });
  reset.addEventListener('click', () => go(0));
  guide.hidden = false;
  go(0, false);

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
