'use strict';

(function () {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  const contact = document.getElementById('project-contact');
  if (contact && contact.showModal) {
    const contactSelector = 'a[data-project-contact], a[href$="#contacts"]';
    const isContactLink = link => link && link.origin === location.origin
      && !link.hasAttribute('download') && (!link.target || link.target === '_self');

    document.querySelectorAll(contactSelector).forEach(link => {
      if (!isContactLink(link)) return;
      link.setAttribute('aria-haspopup', 'dialog');
      link.setAttribute('aria-controls', contact.id);
    });
    // Tools add their CTA links after this script has run.
    document.addEventListener('click', event => {
      if (event.defaultPrevented || event.button || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
      const link = event.target.closest(contactSelector);
      if (!isContactLink(link)) return;
      event.preventDefault();
      contact.showModal();
      contact.scrollTop = 0;
    });
    contact.querySelector('button').addEventListener('click', () => contact.close());
    contact.addEventListener('click', (event) => {
      if (event.target === contact) contact.close();
    });
  }

  const moreArticles = document.querySelector('.related-more');
  const relatedGrid = document.getElementById('related-grid');
  if (moreArticles && relatedGrid && window.fetch) {
    const status = document.querySelector('.related-status');
    const url = new URL(moreArticles.dataset.url, document.baseURI);
    let page = 2;
    moreArticles.hidden = false;
    moreArticles.addEventListener('click', async () => {
      if (moreArticles.getAttribute('aria-busy') === 'true') return;
      moreArticles.setAttribute('aria-busy', 'true');
      status.textContent = '';
      url.searchParams.set('page', page);
      try {
        const response = await fetch(url);
        if (!response.ok) throw new Error();
        const batch = await response.json();
        if (typeof batch.html !== 'string') throw new Error();
        const template = document.createElement('template');
        template.innerHTML = batch.html;
        const seen = new Set([...relatedGrid.querySelectorAll('a')].map(link => link.href));
        const cards = [...template.content.querySelectorAll('.blog-card')].filter(
          card => !seen.has(card.querySelector('a').href)
        );
        relatedGrid.append(...cards);
        page++;
        moreArticles.hidden = !batch.more;
        if (cards.length) {
          cards[0].querySelector('a').focus({ preventScroll: true });
          cards[0].scrollIntoView({ block: 'nearest' });
        } else {
          status.textContent = 'Нет новых материалов в этой подборке.';
        }
      } catch {
        status.textContent = 'Не удалось загрузить статьи. Попробуйте ещё раз или откройте «Все статьи».';
      } finally {
        moreArticles.removeAttribute('aria-busy');
      }
    });
  }

  function pluralize(count, one, few, many) {
    const n = Math.abs(count) % 100;
    const n1 = n % 10;
    let word = many;
    if (n > 10 && n < 20) word = many;
    else if (n1 > 1 && n1 < 5) word = few;
    else if (n1 === 1) word = one;
    return `${count} ${word}`;
  }

  // 1. Portfolio archive category filter
  const portfolioFilters = document.getElementById('wp-portfolio-filters');
  const portfolioGrid = document.getElementById('wp-portfolio-grid');
  const toggle = document.querySelector('.portfolio-filter-toggle');
  if (portfolioFilters && portfolioGrid && toggle) {
    const links = [...portfolioFilters.querySelectorAll('[data-cat]')];
    const cards = [...portfolioGrid.querySelectorAll('.portfolio-card')];

    // Keep the server-rendered category links usable with or without the disclosure.
    const toolbar = portfolioFilters.closest('.portfolio-toolbar');
    const mobile = matchMedia('(max-width:740px)');
    function setFilterOpen(open) {
      toggle.setAttribute('aria-expanded', String(open));
      toggle.querySelector('span').textContent = open
        ? 'Тип проекта'
        : portfolioFilters.querySelector('.is-active').textContent;
    }
    function returnToFilter() {
      setFilterOpen(false);
      toggle.focus({ preventScroll: true });
      toggle.scrollIntoView({ block: 'nearest' });
    }
    toggle.hidden = false;
    toggle.addEventListener('click', () => setFilterOpen(toggle.getAttribute('aria-expanded') !== 'true'));
    toolbar.addEventListener('keydown', event => {
      if (event.key !== 'Escape' || toggle.getAttribute('aria-expanded') !== 'true') return;
      returnToFilter();
    });
    function closeOutside(event) {
      if (toggle.getAttribute('aria-expanded') === 'true' && !toolbar.contains(event.target)) setFilterOpen(false);
    }
    document.addEventListener('click', closeOutside);
    document.addEventListener('focusin', closeOutside);
    mobile.addEventListener('change', () => {
      setFilterOpen(false);
      if (mobile.matches && portfolioFilters.contains(document.activeElement)) toggle.focus({ preventScroll: true });
      placeMarker();
    });

    const marker = document.createElement('span');
    marker.className = 'portfolio-marker';
    marker.setAttribute('aria-hidden', 'true');
    portfolioFilters.prepend(marker);
    let glide, fade;

    function placeMarker(animate = false) {
      if (mobile.matches) return;
      const active = portfolioFilters.querySelector('.is-active');
      if (!active) return;
      const from = marker.getBoundingClientRect();
      const to = active.getBoundingClientRect();
      glide?.cancel();
      Object.assign(marker.style, {
        left: active.offsetLeft + 'px', top: active.offsetTop + 'px',
        width: active.offsetWidth + 'px', height: active.offsetHeight + 'px'
      });
      portfolioFilters.classList.add('has-marker');
      if (!animate || reducedMotion.matches || !marker.animate || !to.width) return;
      const dx = from.left + from.width / 2 - to.left - to.width / 2;
      const dy = from.top + from.height / 2 - to.top - to.height / 2;
      const stretch = Math.min(.45, Math.abs(dx) / to.width * .26);
      glide = marker.animate([
        { transform: `translate(${dx}px,${dy}px) scale(${from.width/to.width},${from.height/to.height})` },
        { transform: `translate(${dx*.46}px,${dy*.46}px) scale(${1+stretch},${dy ? 1.12 : .91})`, offset: .48 },
        { transform: 'none' }
      ], { duration: 420, easing: 'cubic-bezier(.35,0,.16,1)' });
    }
    placeMarker();
    if ('ResizeObserver' in window) {
      const resize = new ResizeObserver(() => placeMarker());
      resize.observe(portfolioFilters);
      links.forEach(link => resize.observe(link));
    } else {
      window.addEventListener('resize', () => placeMarker());
      document.fonts?.ready.then(() => placeMarker());
    }

    function filterProjects(selected) {
      const category = selected.dataset.cat;
      links.forEach(link => {
        link.classList.toggle('is-active', link === selected);
        if (link === selected) link.setAttribute('aria-current', 'true');
        else link.removeAttribute('aria-current');
      });
      placeMarker(true);
      const update = () => {
        cards.forEach(card => {
          card.hidden = !!category && !card.dataset.cats.split(' ').includes(category);
        });
      };
      // A second selection supersedes the pending filter, including its animation.
      const opacity = getComputedStyle(portfolioGrid).opacity;
      if (fade) {
        fade.onfinish = null;
        fade.cancel();
      }
      if (reducedMotion.matches || !portfolioGrid.animate) {
        update();
        return;
      }
      fade = portfolioGrid.animate([{ opacity }, { opacity: 0 }], { duration: 125, easing: 'ease-in', fill: 'forwards' });
      fade.onfinish = () => {
        fade.cancel();
        update();
        fade = portfolioGrid.animate([
          { opacity: 0, transform: 'translateY(14px)' },
          { opacity: 1, transform: 'none' }
        ], { duration: 330, easing: 'cubic-bezier(.18,.72,.24,1)' });
      };
    }

    links.forEach(link => link.addEventListener('click', event => {
      if (event.button || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
      event.preventDefault();
      if (!link.classList.contains('is-active')) {
        const url = new URL(location.href);
        url.searchParams.delete('cat');
        const category = new URL(link.href).searchParams.get('project_category');
        if (category) url.searchParams.set('project_category', category);
        else url.searchParams.delete('project_category');
        history.replaceState(history.state, '', url);
        filterProjects(link);
      }
      if (mobile.matches) returnToFilter();
    }));
  }

  // Keep all project links available when JavaScript is disabled.
  for (const more of document.querySelectorAll('.case-more-toggle, .featured-toggle')) {
    const grid = document.getElementById(more.getAttribute('aria-controls'));
    if (!grid) continue;
    const limit = Number(more.dataset.limit);
    const remaining = [...grid.querySelectorAll('.portfolio-card')].slice(limit);
    remaining.forEach(card => { card.hidden = true; });
    more.hidden = !remaining.length;
    more.addEventListener('click', event => {
      const batch = remaining.splice(0, 4);
      if (!batch.length) return;
      batch.forEach(card => { card.hidden = false; });
      more.hidden = !remaining.length;
      if (event.detail === 0) batch[0].querySelector('a')?.focus({ preventScroll: true });
      batch[0].scrollIntoView({ block: 'nearest' });
    });
  }

  // 2. FAQ anchor navigation (scrollspy) + live search
  const faqRoot = document.getElementById('wp-faq-sections');
  if (faqRoot) {
    const tocLinks = [...document.querySelectorAll('#wp-faq-toc a[href^="#"]')];
    const groups = [...faqRoot.querySelectorAll('[data-faq-group]')];
    const searchInput = document.getElementById('wp-faq-search');
    const searchClear = document.getElementById('wp-faq-search-clear');
    const resetBtn = document.getElementById('wp-faq-reset');
    const emptyBox = document.getElementById('wp-faq-empty');
    const emptyReset = document.getElementById('wp-faq-empty-reset');
    const countEl = document.getElementById('wp-faq-count');

    let query = '';

    function setActiveToc(id) {
      if (!tocLinks.length || !id) return;
      tocLinks.forEach((link) => {
        link.classList.toggle('is-active', link.getAttribute('href') === '#' + id);
      });
    }

    function updateFaq() {
      const q = query.trim().toLowerCase();
      let visibleTotal = 0;

      groups.forEach((group) => {
        const items = [...group.querySelectorAll('[data-faq-item]')];
        const groupCountEl = group.querySelector('.faq-group-count');
        let visibleInGroup = 0;

        items.forEach((item) => {
          const text = (item.textContent || '').toLowerCase();
          const show = !q || text.includes(q);
          item.hidden = !show;
          if (show) {
            visibleInGroup += 1;
            visibleTotal += 1;
          }
        });

        group.hidden = visibleInGroup === 0;
        if (groupCountEl) {
          groupCountEl.textContent = pluralize(visibleInGroup, 'вопрос', 'вопроса', 'вопросов');
        }
      });

      if (countEl) {
        const label = pluralize(visibleTotal, 'вопрос', 'вопроса', 'вопросов');
        countEl.textContent = q ? `Найдено: ${label}` : label;
      }
      if (emptyBox) {
        emptyBox.hidden = visibleTotal > 0;
      }
      if (searchClear) {
        searchClear.hidden = q.length === 0;
      }
      if (resetBtn) {
        resetBtn.hidden = q.length === 0;
      }
    }

    function resetFaq() {
      query = '';
      if (searchInput) searchInput.value = '';
      updateFaq();
    }

    tocLinks.forEach((link) => {
      link.addEventListener('click', (event) => {
        const href = link.getAttribute('href') || '';
        const targetId = href.startsWith('#') ? href.slice(1) : '';
        if (!targetId) return;
        const target = document.getElementById(targetId);
        if (!target) return;

        event.preventDefault();
        if (query.trim().length > 0) {
          resetFaq();
        }
        setActiveToc(targetId);
        target.scrollIntoView({
          behavior: reducedMotion.matches ? 'auto' : 'smooth',
          block: 'start',
        });
        window.history.replaceState(null, '', '#' + targetId);
      });
    });

    if (tocLinks.length && groups.length && 'IntersectionObserver' in window) {
      const faqObserver = new IntersectionObserver(
        (entries) => {
          const visible = entries.find((entry) => entry.isIntersecting && !entry.target.hidden);
          if (!visible) return;
          setActiveToc(visible.target.id);
        },
        { rootMargin: '-12% 0px -68% 0px', threshold: 0 }
      );
      groups.forEach((group) => faqObserver.observe(group));
    }

    if (window.location.hash && window.location.hash.length > 1) {
      const hashId = window.location.hash.slice(1);
      if (document.getElementById(hashId)) {
        setActiveToc(hashId);
      }
    }

    if (searchInput) {
      searchInput.addEventListener('input', () => {
        query = searchInput.value || '';
        updateFaq();
      });
    }
    searchClear?.addEventListener('click', () => {
      query = '';
      if (searchInput) {
        searchInput.value = '';
        searchInput.focus();
      }
      updateFaq();
    });
    resetBtn?.addEventListener('click', resetFaq);
    emptyReset?.addEventListener('click', resetFaq);
  }

  // 3. Contacts page copy email with toast
  const toastEl = document.getElementById('contact-toast');
  let toastTimer = 0;
  function showToast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.hidden = false;
    window.clearTimeout(toastTimer);
    requestAnimationFrame(() => toastEl.classList.add('is-visible'));
    toastTimer = window.setTimeout(() => {
      toastEl.classList.remove('is-visible');
      window.setTimeout(() => {
        toastEl.hidden = true;
      }, 240);
    }, 2600);
  }

  document.querySelectorAll('[data-copy-email]').forEach((btn) => {
    const defaultLabel = (btn.textContent || '').trim() || 'Скопировать';
    let resetTimer = 0;
    btn.addEventListener('click', async () => {
      const email = btn.getAttribute('data-copy-email') || '';
      if (!email) return;
      let copied = false;
      if (navigator.clipboard && navigator.clipboard.writeText) {
        try {
          await navigator.clipboard.writeText(email);
          copied = true;
        } catch {
          copied = false;
        }
      }
      if (!copied) {
        const ta = document.createElement('textarea');
        ta.value = email;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try {
          copied = document.execCommand('copy');
        } catch {
          copied = false;
        }
        ta.remove();
      }
      if (copied) {
        btn.textContent = 'Скопировано';
        btn.classList.add('is-copied');
        showToast('Почта скопирована: ' + email);
        window.clearTimeout(resetTimer);
        resetTimer = window.setTimeout(() => {
          btn.textContent = defaultLabel;
          btn.classList.remove('is-copied');
        }, 2200);
      } else {
        showToast('Почта: ' + email);
      }
    });
    btn.hidden = false;
  });

  // 4. 404 Interactive Tuxedo Cat (cursor tracking + petting)
  const catBtn = document.getElementById('cat-zero');
  const pupils = document.getElementById('nf-pupils');
  const heroDigits = document.getElementById('hero-digits');
  const petHint = document.getElementById('pet-hint');
  if (catBtn && pupils) {
    let petTimer = 0;
    let petCount = 0;
    const phrases = [
      'Мур! Кот доволен, но всё равно советует вернуться на главную',
      'Ещё погладили — кажется, кот уже забыл, куда дел ту страницу',
      'Мур-р-р… ну ладно, эта страница точно нашлась не зря',
      'Кот мурчит на максимальной громкости. Можно идти смотреть проекты!',
    ];

    window.addEventListener(
      'pointermove',
      (e) => {
        if (e.pointerType === 'touch' || reducedMotion.matches || catBtn.classList.contains('is-happy')) return;
        const rect = catBtn.getBoundingClientRect();
        const cx = rect.left + rect.width / 2;
        const cy = rect.top + rect.height / 2;
        const dx = e.clientX - cx;
        const dy = e.clientY - cy;
        const angle = Math.atan2(dy, dx);
        const dist = Math.min(1, Math.hypot(dx, dy) / 260);
        const tx = Math.cos(angle) * 3.4 * dist;
        const ty = Math.sin(angle) * 3.1 * dist;
        pupils.setAttribute('transform', `translate(${tx.toFixed(2)} ${ty.toFixed(2)})`);
      },
      { passive: true }
    );

    reducedMotion.addEventListener('change', () => {
      if (reducedMotion.matches) {
        pupils.setAttribute('transform', 'translate(0 0)');
      }
    });

    catBtn.addEventListener('click', () => {
      catBtn.classList.add('is-happy');
      heroDigits?.classList.add('is-happy');
      if (petHint) {
        petHint.textContent = phrases[petCount % phrases.length];
        petCount += 1;
      }
      window.clearTimeout(petTimer);
      petTimer = window.setTimeout(() => {
        catBtn.classList.remove('is-happy');
        heroDigits?.classList.remove('is-happy');
      }, 1700);
    });
  }

  // 5. Article TOC active heading observer
  const tocList = document.getElementById('wp-article-toc');
  if (tocList && 'IntersectionObserver' in window) {
    const tocLinks = [...tocList.querySelectorAll('a[href^="#"]')];
    const sections = tocLinks
      .map((a) => document.getElementById(a.getAttribute('href').slice(1)))
      .filter(Boolean);

    if (sections.length) {
      const observer = new IntersectionObserver(
        (entries) => {
          const visible = entries.find((entry) => entry.isIntersecting);
          if (!visible) return;
          const id = visible.target.id;
          tocLinks.forEach((link) => {
            link.classList.toggle('is-active', link.getAttribute('href') === '#' + id);
          });
        },
        { rootMargin: '-15% 0px -70% 0px', threshold: 0 }
      );
      sections.forEach((sec) => observer.observe(sec));
    }
  }
})();
