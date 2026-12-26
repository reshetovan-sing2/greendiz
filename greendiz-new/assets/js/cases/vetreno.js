/* Case Study: Ветрено — isolated interactive logic */
(() => {
	const root = document.querySelector('.vetreno-case');
	if (!root) {
		return;
	}

	/* 1. Hero Desktop / Mobile Switcher */
	const deviceBtns = root.querySelectorAll('[data-device]');
	const devicePanels = root.querySelectorAll('[data-device-panel]');

	if (deviceBtns.length && devicePanels.length) {
		deviceBtns.forEach((btn) => {
			btn.addEventListener('click', () => {
				const target = btn.dataset.device;
				deviceBtns.forEach((b) => {
					const active = b.dataset.device === target;
					b.classList.toggle('is-active', active);
					b.setAttribute('aria-selected', String(active));
				});
				devicePanels.forEach((panel) => {
					panel.hidden = panel.dataset.devicePanel !== target;
				});
			});
		});
	}

	/* 2. Season Compare Slider (Summer / Winter + Promo Banners) */
	const compare = document.getElementById('vetreno-season-compare');
	const range = document.getElementById('vetreno-season-range');
	const statusEl = document.getElementById('vetreno-season-status');
	const seasonPresets = root.querySelectorAll('[data-season-pos]');

	function setSeasonPos(rawValue) {
		if (!compare || !range) {
			return;
		}
		const val = Math.max(0, Math.min(100, Number(rawValue)));
		compare.style.setProperty('--pos', val + '%');
		range.value = String(val);

		if (statusEl) {
			if (val >= 75) {
				statusEl.textContent = 'Летняя подача: пляж, сапы, семейный лагерь и навигация метеора';
			} else if (val <= 25) {
				statusEl.textContent = 'Зимняя подача: сферы с камином, купель фурако и новогодняя акция −50%';
			} else {
				statusEl.textContent = `Сравнение подачи: лето слева, зима справа (${val}% / ${100 - val}%)`;
			}
		}

		seasonPresets.forEach((btn) => {
			const preset = Number(btn.dataset.seasonPos);
			btn.classList.toggle('is-active', Math.abs(val - preset) <= 10);
		});
	}

	if (range) {
		range.addEventListener('input', (e) => setSeasonPos(e.target.value));
		seasonPresets.forEach((btn) => {
			btn.addEventListener('click', () => setSeasonPos(btn.dataset.seasonPos));
		});
		setSeasonPos(range.value);
	}

	/* 3. Interactive Guest Journey Sitemap */
	const PERSONAS = {
		couple: {
			nodes: ['home', 'glamping', 'spa', 'promo'],
			goal: 'booking',
			route: 'Главная → Глэмпинг (сферы и лоджи) → Баня и купель СПА → Онлайн-бронирование',
			insight: 'Пара сразу видит панорамные сферы и романтические допуслуги (баня с купелью) без лишнего шума про кемпинг и корпоративы.',
			badge: '+ средний чек',
		},
		family: {
			nodes: ['home', 'cottages', 'food', 'camp-event', 'workshops'],
			goal: 'booking',
			route: 'Главная → Коттеджи и номера → Питание и Семейный лагерь → Онлайн-бронирование',
			insight: 'Родители за пару кликов находят просторные коттеджи, кафе WindPoint и детскую программу — ключевые факторы семейного отдыха.',
			badge: 'быстрый выбор',
		},
		camp: {
			nodes: ['home', 'infra', 'camping', 'rental', 'faq'],
			goal: 'booking',
			route: 'Главная → Кемпинг и автодома → Инфраструктура и Прокат → Онлайн-бронирование',
			insight: 'Туристы с палатками и караванеры сразу проверяют подключение к электричеству, санитарные зоны и прокат сапов и каяков.',
			badge: 'меньше звонков',
		},
		event: {
			nodes: ['home', 'about', 'party', 'festival', 'newyear'],
			goal: 'contacts',
			route: 'Главная → Организация праздника / Фестивали и Новый год → Контакты и заявка',
			insight: 'Корпоративные и событийные клиенты переходят от масштаба площадки к условиям проведения и прямой связи с менеджером.',
			badge: 'групповые заявки',
		},
	};

	const personaBtns = root.querySelectorAll('[data-persona]');
	const sitemapNodes = root.querySelectorAll('#vetreno-sitemap [data-node]');
	const routePathEl = document.getElementById('vetreno-route-path');
	const routeInsightEl = document.getElementById('vetreno-route-insight');
	const routeBadgeEl = document.getElementById('vetreno-route-badge');

	function applyPersona(key) {
		const data = PERSONAS[key];
		if (!data) {
			return;
		}
		personaBtns.forEach((btn) => {
			const active = btn.dataset.persona === key;
			btn.classList.toggle('is-active', active);
			btn.setAttribute('aria-selected', String(active));
		});
		sitemapNodes.forEach((node) => {
			const id = node.dataset.node;
			node.classList.remove('is-active', 'is-goal', 'is-dimmed');
			if (id === data.goal) {
				node.classList.add('is-goal');
			} else if (data.nodes.includes(id)) {
				node.classList.add('is-active');
			} else {
				node.classList.add('is-dimmed');
			}
		});
		if (routePathEl) {
			routePathEl.textContent = data.route;
		}
		if (routeInsightEl) {
			routeInsightEl.textContent = data.insight;
		}
		if (routeBadgeEl) {
			routeBadgeEl.textContent = data.badge;
		}
	}

	if (personaBtns.length) {
		personaBtns.forEach((btn) => {
			btn.addEventListener('click', () => applyPersona(btn.dataset.persona));
		});
		applyPersona('couple');
	}

	/* 4. Dark Showcase Tabs (with keyboard support) */
	const tabBtns = Array.from(root.querySelectorAll('#vetreno-showcase-tabs [data-tab]'));
	const tabPanels = Array.from(root.querySelectorAll('.vetreno-panels [data-panel]'));

	function activateTab(key) {
		tabBtns.forEach((btn) => {
			const active = btn.dataset.tab === key;
			btn.classList.toggle('is-active', active);
			btn.setAttribute('aria-selected', String(active));
		});
		tabPanels.forEach((panel) => {
			const active = panel.dataset.panel === key;
			panel.classList.toggle('is-active', active);
			panel.hidden = !active;
		});
	}

	if (tabBtns.length && tabPanels.length) {
		tabBtns.forEach((btn, idx) => {
			btn.addEventListener('click', () => activateTab(btn.dataset.tab));
			btn.addEventListener('keydown', (e) => {
				let next = null;
				if (e.key === 'ArrowRight') next = (idx + 1) % tabBtns.length;
				if (e.key === 'ArrowLeft') next = (idx - 1 + tabBtns.length) % tabBtns.length;
				if (e.key === 'Home') next = 0;
				if (e.key === 'End') next = tabBtns.length - 1;
				if (next !== null) {
					e.preventDefault();
					tabBtns[next].focus();
					activateTab(tabBtns[next].dataset.tab);
				}
			});
		});
	}

	/* 5. Lightbox Dialog (#viewer) */
	const viewer = document.getElementById('viewer');
	const zoomable = Array.from(root.querySelectorAll('.vetreno-shot img, .vetreno-device-frame img'));

	if (viewer && zoomable.length) {
		const viewerImg = viewer.querySelector('img');
		const viewerCaption = viewer.querySelector('span');
		const prevBtn = viewer.querySelector('[data-viewer-prev]');
		const nextBtn = viewer.querySelector('[data-viewer-next]');
		const closeBtn = viewer.querySelector('[data-viewer-close]');
		let currentIndex = 0;

		function showAt(index) {
			currentIndex = (index + zoomable.length) % zoomable.length;
			const target = zoomable[currentIndex];
			if (viewerImg) {
				viewerImg.src = target.currentSrc || target.src;
				viewerImg.alt = target.alt || '';
			}
			if (viewerCaption) {
				const label = target.dataset.viewerCaption || target.alt || '';
				viewerCaption.textContent = `${currentIndex + 1} / ${zoomable.length}${label ? ' · ' + label : ''}`;
			}
		}

		zoomable.forEach((img, idx) => {
			img.addEventListener('click', () => {
				showAt(idx);
				if (typeof viewer.showModal === 'function') {
					viewer.showModal();
				}
			});
		});

		if (prevBtn) prevBtn.addEventListener('click', () => showAt(currentIndex - 1));
		if (nextBtn) nextBtn.addEventListener('click', () => showAt(currentIndex + 1));
		if (closeBtn) closeBtn.addEventListener('click', () => viewer.close());

		viewer.addEventListener('click', (e) => {
			if (e.target === viewer) {
				viewer.close();
			}
		});

		viewer.addEventListener('keydown', (e) => {
			if (e.key === 'ArrowLeft') {
				e.preventDefault();
				showAt(currentIndex - 1);
			} else if (e.key === 'ArrowRight') {
				e.preventDefault();
				showAt(currentIndex + 1);
			}
		});
	}
})();
