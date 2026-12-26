/**
 * Greendiz Interactive Browser Tools — WordPress IIFE bundle (Zero-Backend, Zero-PII).
 * Built from src/tools/tools-logic.js + src/tools/tools-ui.js.
 */
(function () {
'use strict';

/**
 * Pure domain data, scoring engines, and plain-text exporters for the 4 client-side
 * interactive tools on greendiz.ru (Zero-Backend, Zero-PII, 100% browser-local).
 *
 * Strictly adheres to greendiz-tools-tz-2027.md:
 * - Zero invented statistics, cases, reviews, service prices, or timelines.
 * - Zero mentions of the psychology niche.
 * - Deterministic pure functions testable via node:test without a browser DOM.
 */

const STORAGE_KEYS = {
  brief: 'gd_brief_v1',
  readiness: 'gd_readiness_v1',
  aiChecker: 'gd_aisite_v1',
  fz152: 'gd_152fz_v1',
  roi: 'gd_roi_v1',
};

const UTF8_BOM = '\uFEFF';

/* ============================================================================
 * TOOL 1 (gd27t1): Генератор простого брифа на разработку сайта за 5 минут
 * ========================================================================== */

const BRIEF_CONFIG = {
  totalSteps: 5,
  maxGoals: 2,
  steps: [
    { id: 1, shortLabel: 'О проекте', title: 'Шаг 1. О проекте и задаче' },
    { id: 2, shortLabel: 'Цель сайта', title: 'Шаг 2. Главная цель сайта' },
    { id: 3, shortLabel: 'Что есть', title: 'Шаг 3. Что уже есть на руках' },
    { id: 4, shortLabel: 'Разделы', title: 'Шаг 4. Разделы, функции и ориентиры' },
    { id: 5, shortLabel: 'Сроки', title: 'Шаг 5. Сроки и пожелания' },
  ],
  tasks: [
    { id: 'new', label: 'Создать новый сайт с нуля' },
    { id: 'redesign', label: 'Обновить / сделать редизайн действующего сайта' },
    { id: 'migrate', label: 'Перенести сайт с конструктора или после нейросети (Lovable, Bolt, v0 и др.)' },
    { id: 'tweak', label: 'Точечно доработать действующий сайт' },
  ],
  geographies: [
    { id: 'local', label: 'Один город / локальный бизнес' },
    { id: 'russia', label: 'Вся Россия / онлайн' },
    { id: 'multi', label: 'Несколько регионов / международная работа' },
  ],
  goals: [
    { id: 'leads', label: 'Приводить заявки и обращения на услуги' },
    { id: 'showcase', label: 'Работать как понятная витрина (показать подход, примеры работ и вызвать доверие)' },
    { id: 'booking', label: 'Принимать онлайн-запись или бронирование' },
    { id: 'catalog', label: 'Показывать каталог услуг / товаров с описанием' },
    { id: 'mvp', label: 'Проверить новую идею / запустить быстрый лендинг' },
  ],
  assets: [
    { id: 'domain', label: 'Есть домен (адрес сайта)' },
    { id: 'hosting', label: 'Есть хостинг' },
    { id: 'existing_site', label: 'Есть действующий сайт или прототип (в т. ч. из нейросети)' },
    { id: 'texts', label: 'Есть готовые тексты' },
    { id: 'photos', label: 'Есть реальные фотографии / примеры работ' },
    { id: 'branding', label: 'Есть логотип или фирменные цвета' },
    { id: 'nothing', label: 'Пока ничего нет — нужна помощь с нуля' },
  ],
  sections: [
    { id: 'home', label: 'Главная страница' },
    { id: 'services', label: 'Описание услуг / направлений' },
    { id: 'portfolio', label: 'Портфолио / примеры работ' },
    { id: 'about', label: 'О компании / об авторе' },
    { id: 'faq', label: 'Частые вопросы (FAQ)' },
    { id: 'blog', label: 'Блог / полезные статьи' },
    { id: 'contacts', label: 'Контакты и схема проезда / карты' },
  ],
  techPriorities: [
    { id: 'easy_edit', label: 'Удобно менять тексты и фото самостоятельно без программиста' },
    { id: 'leads_routing', label: 'Отправка заявок в почту / Telegram / CRM' },
    { id: 'seo_geo', label: 'Подготовка под поиск и ответы ИИ (SEO + GEO)' },
    { id: 'fz152', label: 'Базовая техническая гигиена по 152-ФЗ (формы, согласия, локальные шрифты)' },
    { id: 'payments', label: 'Онлайн-оплата / интеграция с внешним сервисом' },
  ],
  timelines: [
    { id: 'fast', label: 'Нужно как можно быстрее (в ближайшие 2–3 недели)' },
    { id: 'calm', label: 'Спокойно в течение 1–2 месяцев' },
    { id: 'flexible', label: 'Без жёсткого дедлайна, главное — продумать структуру' },
    { id: 'research', label: 'Пока только собираю информацию и сравниваю варианты' },
  ],
};

function createInitialBriefState() {
  return {
    step: 1,
    business: '',
    task: '',
    geography: '',
    city: '',
    goals: [],
    audience: '',
    assets: [],
    currentUrl: '',
    sections: [],
    techPriorities: [],
    references: '',
    timeline: '',
    notes: '',
  };
}

function normalizeBriefState(raw) {
  const base = createInitialBriefState();
  if (!raw || typeof raw !== 'object') return base;
  const stepNum = Number(raw.step);
  const validTasks = new Set(BRIEF_CONFIG.tasks.map((t) => t.id));
  const validGeo = new Set(BRIEF_CONFIG.geographies.map((g) => g.id));
  const validGoals = new Set(BRIEF_CONFIG.goals.map((g) => g.id));
  const validAssets = new Set(BRIEF_CONFIG.assets.map((a) => a.id));
  const validSections = new Set(BRIEF_CONFIG.sections.map((s) => s.id));
  const validTech = new Set(BRIEF_CONFIG.techPriorities.map((t) => t.id));
  const validTimelines = new Set(BRIEF_CONFIG.timelines.map((t) => t.id));

  return {
    step: Number.isInteger(stepNum) && stepNum >= 1 && stepNum <= BRIEF_CONFIG.totalSteps ? stepNum : 1,
    business: typeof raw.business === 'string' ? raw.business : '',
    task: typeof raw.task === 'string' && validTasks.has(raw.task) ? raw.task : '',
    geography: typeof raw.geography === 'string' && validGeo.has(raw.geography) ? raw.geography : '',
    city: typeof raw.city === 'string' ? raw.city : '',
    goals: Array.isArray(raw.goals)
      ? raw.goals.filter((id) => validGoals.has(id)).slice(0, BRIEF_CONFIG.maxGoals)
      : [],
    audience: typeof raw.audience === 'string' ? raw.audience : '',
    assets: Array.isArray(raw.assets) ? raw.assets.filter((id) => validAssets.has(id)) : [],
    currentUrl: typeof raw.currentUrl === 'string' ? raw.currentUrl : '',
    sections: Array.isArray(raw.sections) ? raw.sections.filter((id) => validSections.has(id)) : [],
    techPriorities: Array.isArray(raw.techPriorities)
      ? raw.techPriorities.filter((id) => validTech.has(id))
      : [],
    references: typeof raw.references === 'string' ? raw.references : '',
    timeline: typeof raw.timeline === 'string' && validTimelines.has(raw.timeline) ? raw.timeline : '',
    notes: typeof raw.notes === 'string' ? raw.notes : '',
  };
}

function toggleBriefGoal(currentGoals, goalId) {
  const list = Array.isArray(currentGoals) ? [...currentGoals] : [];
  const idx = list.indexOf(goalId);
  if (idx >= 0) {
    list.splice(idx, 1);
    return { goals: list, limitReached: false };
  }
  if (list.length >= BRIEF_CONFIG.maxGoals) {
    return { goals: list, limitReached: true };
  }
  list.push(goalId);
  return { goals: list, limitReached: false };
}

function findLabel(items, id) {
  return items.find((item) => item.id === id)?.label || '';
}

function mapLabels(items, ids) {
  return (ids || []).map((id) => findLabel(items, id)).filter(Boolean);
}

function buildBriefText(state) {
  const s = normalizeBriefState(state);
  const blocks = [];

  const part1 = [];
  const taskLabel = findLabel(BRIEF_CONFIG.tasks, s.task);
  if (taskLabel) part1.push(`- Задача: ${taskLabel}`);
  if (s.business.trim()) part1.push(`- Сфера: ${s.business.trim()}`);
  const geoLabel = findLabel(BRIEF_CONFIG.geographies, s.geography);
  if (geoLabel) {
    const citySuffix = s.geography === 'local' && s.city.trim() ? ` (${s.city.trim()})` : '';
    part1.push(`- География: ${geoLabel}${citySuffix}`);
  }
  if (part1.length) blocks.push(['1. Проект и задача', ...part1].join('\n'));

  const part2 = [];
  const goalLabels = mapLabels(BRIEF_CONFIG.goals, s.goals);
  if (goalLabels.length) part2.push(`- Главная цель: ${goalLabels.join('; ')}`);
  if (s.audience.trim()) part2.push(`- Аудитория: ${s.audience.trim()}`);
  if (part2.length) blocks.push(['2. Цель сайта', ...part2].join('\n'));

  const part3 = [];
  const assetLabels = mapLabels(BRIEF_CONFIG.assets, s.assets);
  if (assetLabels.length) part3.push(`- В наличии: ${assetLabels.join('; ')}`);
  if (s.currentUrl.trim()) part3.push(`- Текущий сайт / прототип: ${s.currentUrl.trim()}`);
  if (part3.length) blocks.push(['3. Что уже есть', ...part3].join('\n'));

  const part4 = [];
  const sectionLabels = mapLabels(BRIEF_CONFIG.sections, s.sections);
  if (sectionLabels.length) part4.push(`- Разделы: ${sectionLabels.join(', ')}`);
  const techLabels = mapLabels(BRIEF_CONFIG.techPriorities, s.techPriorities);
  if (techLabels.length) part4.push(`- Технические приоритеты: ${techLabels.join('; ')}`);
  if (s.references.trim()) part4.push(`- Референсы: ${s.references.trim()}`);
  if (part4.length) blocks.push(['4. Структура и задачи', ...part4].join('\n'));

  const part5 = [];
  const timelineLabel = findLabel(BRIEF_CONFIG.timelines, s.timeline);
  if (timelineLabel) part5.push(`- Ориентир по срокам: ${timelineLabel}`);
  if (s.notes.trim()) part5.push(`- Дополнительно: ${s.notes.trim()}`);
  if (part5.length) blocks.push(['5. Сроки и комментарии', ...part5].join('\n'));

  if (!blocks.length) {
    return '';
  }

  return `БРИФ НА САЙТ (собран на greendiz.ru)\n\n${blocks.join('\n\n')}`;
}

function countBriefFilledSteps(state) {
  const s = normalizeBriefState(state);
  let filled = 0;
  if (s.business.trim() || s.task || s.geography) filled += 1;
  if (s.goals.length || s.audience.trim()) filled += 1;
  if (s.assets.length || s.currentUrl.trim()) filled += 1;
  if (s.sections.length || s.techPriorities.length || s.references.trim()) filled += 1;
  if (s.timeline || s.notes.trim()) filled += 1;
  return filled;
}

/* ============================================================================
 * TOOL 2 (gd27t2): Диагностика готовности сайта к запуску или редизайну
 * ========================================================================== */

const READINESS_SCENARIOS = [
  {
    id: 'existing',
    label: 'Проверяю действующий сайт',
    fullLabel: 'Проверяю действующий сайт (понять, нужен ли редизайн или доработка)',
    planTitle: 'План доработки действующего сайта',
  },
  {
    id: 'launch',
    label: 'Проверяю новый сайт перед запуском',
    fullLabel: 'Проверяю новый сайт перед публикацией и запуском рекламы',
    planTitle: 'План подготовки нового сайта к запуску',
  },
];

const READINESS_BLOCKS = [
  {
    id: 'meaning',
    title: 'Блок 1. Смысл и первый экран',
    items: [
      {
        id: 'r1',
        critical: true,
        text: 'На первом экране за 5 секунд понятно, чем занимается компания, для кого услуга и какой результат получает клиент.',
      },
      {
        id: 'r2',
        critical: false,
        text: 'На сайте указаны регион или формат работы (онлайн / конкретный город) и понятные условия взаимодействия.',
      },
      {
        id: 'r3',
        critical: false,
        text: 'На страницах нет устаревших акций, прошлогодних дат, «рыбных» текстов и неактуальных услуг.',
      },
      {
        id: 'r4',
        critical: false,
        text: 'На каждом ключевом экране есть понятный следующий шаг (кнопка связи, мессенджер, форма или переход в нужный раздел).',
      },
    ],
  },
  {
    id: 'mobile',
    title: 'Блок 2. Мобильная версия и скорость',
    items: [
      {
        id: 'r5',
        critical: true,
        text: 'Сайт открыт и проверен на реальном смартфоне: текст читается без приближения, нет горизонтального скролла.',
      },
      {
        id: 'r6',
        critical: false,
        text: 'Меню, ссылки и кнопки удобно нажимать пальцем одной рукой — ничего не наезжает друг на друга.',
      },
      {
        id: 'r7',
        critical: false,
        text: 'Страницы открываются быстро на обычном мобильном интернете (4G/LTE), а не только на офисном Wi-Fi.',
      },
    ],
  },
  {
    id: 'leads',
    title: 'Блок 3. Заявки и доверие',
    items: [
      {
        id: 'r8',
        critical: true,
        text: 'По каждой форме на сайте отправлена тестовая заявка с телефона, и она реально дошла до почты, мессенджера или CRM (не попала в спам).',
      },
      {
        id: 'r9',
        critical: false,
        text: 'Клики по номеру телефона, почте и кнопкам мессенджеров со смартфона открывают правильные чаты и контакты.',
      },
      {
        id: 'r10',
        critical: false,
        text: 'На сайте есть реальные примеры работ, фотографии или подтверждения опыта (не только стоковые картинки) и понятная информация о компании/авторе.',
      },
      {
        id: 'r11',
        critical: false,
        text: 'Есть ответы на частые вопросы клиентов (как строится работа, сроки, этапы, что нужно от заказчика).',
      },
    ],
  },
  {
    id: 'seo',
    title: 'Блок 4. Поиск и видимость для ИИ',
    items: [
      {
        id: 'r12',
        critical: true,
        text: 'Сайт открыт для индексации (robots.txt и метатеги не закрывают страницы от поиска) и добавлен в Яндекс Вебмастер и Google Search Console.',
      },
      {
        id: 'r13',
        critical: false,
        text: 'Название, адрес, телефон и график работы на сайте полностью совпадают с карточками в Яндекс Бизнесе и 2ГИС.',
      },
      {
        id: 'r14',
        critical: false,
        text: 'У главных страниц заполнены уникальные заголовки (Title) и описания (Description), а заголовки внутри текста выстроены по смыслу.',
      },
      {
        id: 'r15',
        critical: false,
        text: 'Основной текст страниц виден в исходном коде HTML (Ctrl+U в браузере), а не спрятан целиком внутри клиентских скриптов.',
      },
    ],
  },
  {
    id: 'tech',
    title: 'Блок 5. Техническая база, доступы и 152-ФЗ',
    items: [
      {
        id: 'r16',
        critical: false,
        text: 'Домен, хостинг и счётчики аналитики оформлены на владельца бизнеса, все актуальные доступы сохранены у вас.',
      },
      {
        id: 'r17',
        critical: false,
        text: 'Подключён действующий SSL-сертификат (https://, замочек в адресной строке) и настроена страница 404.',
      },
      {
        id: 'r18',
        critical: true,
        text: 'Если на сайте есть формы сбора данных или аналитика — размещена актуальная политика обработки ПДн, а под формами стоит отдельное согласие без предзаполненной галочки.',
      },
    ],
  },
];

const READINESS_ITEMS = READINESS_BLOCKS.flatMap((block) =>
  block.items.map((item) => ({ ...item, blockId: block.id, blockTitle: block.title })),
);

const READINESS_SCORE = { yes: 2, partial: 1, no: 0 };

function createInitialReadinessState() {
  return {
    scenario: 'existing',
    answers: {},
  };
}

function normalizeReadinessState(raw) {
  const base = createInitialReadinessState();
  if (!raw || typeof raw !== 'object') return base;
  const validIds = new Set(READINESS_ITEMS.map((i) => i.id));
  const answers = {};
  if (raw.answers && typeof raw.answers === 'object') {
    for (const [id, value] of Object.entries(raw.answers)) {
      if (validIds.has(id) && (value === 'yes' || value === 'partial' || value === 'no')) {
        answers[id] = value;
      }
    }
  }
  return {
    scenario: raw.scenario === 'launch' ? 'launch' : 'existing',
    answers,
  };
}

function evaluateReadiness(state) {
  const s = normalizeReadinessState(state);
  const maxScore = READINESS_ITEMS.length * 2; // 36
  let sum = 0;
  let answeredCount = 0;

  const firstPriority = [];
  const nextWeek = [];
  const verifyLater = [];

  const blocks = READINESS_BLOCKS.map((block) => {
    const blockMax = block.items.length * 2;
    let blockSum = 0;
    let blockAnswered = 0;

    for (const item of block.items) {
      const val = s.answers[item.id];
      if (!val) continue;
      answeredCount += 1;
      blockAnswered += 1;
      const pts = READINESS_SCORE[val];
      sum += pts;
      blockSum += pts;

      if (val === 'no') {
        if (item.critical) firstPriority.push(item);
        else nextWeek.push(item);
      } else if (val === 'partial') {
        verifyLater.push(item);
      }
    }

    return {
      id: block.id,
      title: block.title,
      score: blockSum,
      maxScore: blockMax,
      answered: blockAnswered,
      total: block.items.length,
      percent: Math.round((blockSum / blockMax) * 100),
    };
  });

  const percent = Math.round((sum / maxScore) * 100);
  const criticalNoCount = firstPriority.length;

  let level = 'medium';
  let verdictTitle = 'Рабочая база с узкими местами.';
  let verdictText =
    'Сайт можно использовать, но часть блоков (обычно мобильность, поиск или доверие) стоит доработать по списку ниже.';

  if (answeredCount === 0) {
    level = 'empty';
    verdictTitle = 'Отметьте пункты, чтобы увидеть результат';
    verdictText =
      'Выберите состояние по каждому из 18 пунктов — индекс готовности и приоритетный план действий соберутся автоматически.';
  } else if (percent <= 45 || criticalNoCount >= 2) {
    level = 'low';
    verdictTitle = 'Есть критические пробелы.';
    verdictText =
      'Перед запуском платного трафика стоит закрыть отмеченные красные пункты — иначе часть обращений может теряться на технических или смысловых мелочах.';
  } else if (percent >= 76 && criticalNoCount === 0) {
    level = 'high';
    verdictTitle = 'Хорошая готовность.';
    verdictText =
      'Базовые опоры на месте — достаточно пройтись по оставшимся пунктам «Частично» и периодически проверять работу форм.';
  }

  const scenarioObj =
    READINESS_SCENARIOS.find((sc) => sc.id === s.scenario) || READINESS_SCENARIOS[0];

  return {
    scenario: scenarioObj,
    answeredCount,
    totalCount: READINESS_ITEMS.length,
    sum,
    maxScore,
    percent,
    criticalNoCount,
    level,
    verdictTitle,
    verdictText,
    blocks,
    plan: {
      firstPriority,
      nextWeek,
      verifyLater,
    },
  };
}

function buildReadinessText(state) {
  const res = evaluateReadiness(state);
  const lines = [
    `${res.scenario.planTitle.toUpperCase()} (greendiz.ru)`,
    `Сценарий: ${res.scenario.fullLabel}`,
    `Отмечено пунктов: ${res.answeredCount} из ${res.totalCount}`,
    `Индекс готовности: ${res.percent}% (${res.sum} из ${res.maxScore} баллов)`,
    `Итог: ${res.verdictTitle} ${res.verdictText}`,
    '',
    'Готовность по блокам:',
    ...res.blocks.map((b) => `- ${b.title}: ${b.percent}% (отмечено ${b.answered} из ${b.total})`),
  ];

  if (res.plan.firstPriority.length) {
    lines.push('', '1. Сделать в первую очередь (критические пункты):');
    res.plan.firstPriority.forEach((item) => lines.push(`- [!] ${item.text}`));
  }
  if (res.plan.nextWeek.length) {
    lines.push('', '2. Закрыть в ближайшую неделю:');
    res.plan.nextWeek.forEach((item) => lines.push(`- [ ] ${item.text}`));
  }
  if (res.plan.verifyLater.length) {
    lines.push('', '3. Проверить и уточнить:');
    res.plan.verifyLater.forEach((item) => lines.push(`- [?] ${item.text}`));
  }

  return lines.join('\n');
}

/* ============================================================================
 * TOOL 3 (gd27t3): Чекер типичных проблем сайта из нейросети (Lovable, Bolt, v0)
 * ========================================================================== */

const AI_CHECKER_BLOCKS = [
  {
    id: 'hosting',
    title: 'Блок 1. Доступность в России и хостинг',
    items: [
      {
        id: 'ai1',
        critical: true,
        category: 'hosting',
        title: 'Площадка публикации',
        text: 'Сайт размещён на *.lovable.app, *.vercel.app, *.netlify.app или за зарубежным Cloudflare.',
        hint: 'Проверьте, где физически размещены файлы сайта; покупка своего домена .ru сама по себе не меняет сервер хостинга.',
      },
      {
        id: 'ai2',
        critical: true,
        category: 'hosting',
        title: 'Проверка без VPN',
        text: 'Сайт открывается у клиентов из России с домашнего интернета и мобильной сети с выключенным VPN.',
        hint: 'Отключите VPN на смартфоне, переключитесь на мобильный интернет и откройте сайт в режиме инкогнито.',
      },
      {
        id: 'ai3',
        critical: false,
        category: 'hosting',
        title: 'Работа внутренних страниц после переноса',
        text: 'При обновлении (F5) на внутренних страницах сайт не выдаёт ошибку 404 или белый экран.',
        hint: 'Перейдите на любую внутреннюю страницу сайта и нажмите «Обновить страницу» в браузере.',
      },
    ],
  },
  {
    id: 'seo',
    title: 'Блок 2. Поиск, ИИ-ответы и аналитика',
    items: [
      {
        id: 'ai4',
        critical: true,
        category: 'spa',
        title: 'Текст виден в HTML-коде (SPA vs SSR)',
        text: 'При просмотре исходного кода страницы в нём есть заголовки и тексты сайта, а не только пустой <div id="root"></div>.',
        hint: 'Откройте главную страницу на компьютере, нажмите Ctrl+U (на Mac — Cmd+Option+U) и поищите через Ctrl+F пару слов из вашего главного заголовка.',
      },
      {
        id: 'ai5',
        critical: false,
        category: 'seo',
        title: 'Превью ссылки в мессенджерах',
        text: 'При отправке адреса сайта в Telegram или WhatsApp отображается корректный заголовок и описание, а не пустая карточка или заглушка конструктора.',
        hint: 'Отправьте ссылку себе в «Избранное» в Telegram и посмотрите, какую карточку подтянул мессенджер.',
      },
      {
        id: 'ai6',
        critical: false,
        category: 'seo',
        title: 'Цели Яндекс Метрики в SPA',
        text: 'Счётчик установлен и фиксирует переходы между экранами и отправку форм, а не только первый заход на главную.',
        hint: 'Отправьте тестовую заявку и проверьте, сработала ли цель в отчёте Яндекс Метрики.',
      },
    ],
  },
  {
    id: 'content',
    title: 'Блок 3. Заявки, контент и удобство правок',
    items: [
      {
        id: 'ai7',
        critical: true,
        category: 'leads',
        title: 'Реальная доставка заявок',
        text: 'Формы на сайте подключены к рабочему серверному обработчику и доставляют заявки в почту, Telegram или CRM (не остались декоративной заглушкой и не хранят секретный токен Telegram-бота в открытом JS-коде).',
        hint: 'Отправьте тестовую заявку со смартфона и убедитесь, что она пришла в ваш рабочий канал.',
      },
      {
        id: 'ai8',
        critical: false,
        category: 'content',
        title: 'Живой текст без ИИ-штампов',
        text: 'На странице нет «воды», выдуманных цифр, англоязычных кнопок, плашки «Edit with Lovable» и «ломающихся» блоков на узком экране смартфона.',
        hint: 'Пролистайте весь сайт на телефоне от шапки до подвала глазами незнакомого клиента.',
      },
      {
        id: 'ai9',
        critical: false,
        category: 'editing',
        title: 'Безопасность мелких правок',
        text: 'Вы можете поменять телефон, фото или текст без риска сломать соседние блоки и без постоянной траты платных кредитов в нейросети.',
        hint: 'Оцените, сколько времени и попыток заняла последняя правка текста на сайте.',
      },
      {
        id: 'ai10',
        critical: false,
        category: 'speed',
        title: 'Мобильная скорость',
        text: 'Первый экран загружается быстро даже на мобильном интернете (ориентир Google Core Web Vitals по главному элементу LCP — до 2,5 секунды).',
        hint: 'Проверьте URL в бесплатном сервисе PageSpeed Insights (вкладка «Для мобильных»).',
      },
    ],
  },
  {
    id: 'legal',
    title: 'Блок 4. Законодательство РФ и безопасность данных',
    items: [
      {
        id: 'ai11',
        critical: true,
        category: 'legal_db',
        title: 'Локализация заявок и БД в РФ (152-ФЗ)',
        text: 'Заявки и данные клиентов не уходят напрямую в зарубежный облачный Supabase / Lovable Cloud без первичной записи на сервере в России (ч. 5 ст. 18 152-ФЗ).',
        hint: 'Откройте инструменты разработчика в браузере (вкладка Network) и посмотрите, на какие домены уходит запрос при отправке формы.',
      },
      {
        id: 'ai12',
        critical: true,
        category: 'legal_law',
        title: 'Запрет иностранной авторизации (ст. 13.55 КоАП РФ)',
        text: 'На сайте нет кнопки «Войти через Google / GitHub / Apple ID» (с 7 июля 2026 года за авторизацию через иностранные сервисы предусмотрены штрафы по ст. 13.55 КоАП РФ).',
        hint: 'Проверьте все экраны входа и регистрации, если на сайте есть личный кабинет; если кабинет бизнесу не нужен — его проще убрать.',
      },
      {
        id: 'ai13',
        critical: true,
        category: 'legal_db',
        title: 'Права доступа к базе (Supabase RLS)',
        text: 'Если подключена база данных Supabase, доступ к таблицам клиентов закрыт корректными правилами (не открыт для анонимного чтения через правило USING (true)).',
        hint: 'Встроенный быстрый сканер Lovable проверяет лишь наличие правила RLS, но может пропустить слишком широкое правило; проверьте таблицы в Supabase Security Advisor.',
      },
      {
        id: 'ai14',
        critical: true,
        category: 'legal_law',
        title: 'Отдельное согласие и политика ПДн',
        text: 'Под формами стоит отдельная не предзаполненная галочка согласия на обработку ПДн (требование 156-ФЗ с 1 сентября 2025 года) и есть ссылка на актуальную политику конфиденциальности.',
        hint: 'Откройте каждую форму на сайте и убедитесь, что галочка не стоит по умолчанию и согласие не склеено с офертой.',
      },
    ],
  },
];

const AI_CHECKER_ITEMS = AI_CHECKER_BLOCKS.flatMap((block) =>
  block.items.map((item) => ({ ...item, blockId: block.id, blockTitle: block.title })),
);

function createInitialAiCheckerState() {
  return { answers: {} };
}

function normalizeAiCheckerState(raw) {
  const validIds = new Set(AI_CHECKER_ITEMS.map((i) => i.id));
  const answers = {};
  if (raw && typeof raw === 'object' && raw.answers && typeof raw.answers === 'object') {
    for (const [id, value] of Object.entries(raw.answers)) {
      if (validIds.has(id) && (value === 'ok' || value === 'issue' || value === 'unchecked')) {
        answers[id] = value;
      }
    }
  }
  return { answers };
}

function evaluateAiChecker(state) {
  const s = normalizeAiCheckerState(state);
  let okCount = 0;
  const issues = [];
  const unchecked = [];

  for (const item of AI_CHECKER_ITEMS) {
    const val = s.answers[item.id];
    if (val === 'ok') okCount += 1;
    else if (val === 'issue') issues.push(item);
    else if (val === 'unchecked') unchecked.push(item);
  }

  // Sort issues so critical items always appear first
  issues.sort((a, b) => Number(b.critical) - Number(a.critical));

  const answeredCount = okCount + issues.length + unchecked.length;
  const hasAnyCriticalIssue = issues.some((i) => i.critical);
  const hasRebuildCombo =
    issues.some((i) => i.id === 'ai4') &&
    issues.some((i) => i.id === 'ai11' || i.id === 'ai13') &&
    issues.some((i) => i.id === 'ai9');

  let guidanceLevel = 'empty';
  let guidanceTitle = 'Отметьте пункты, чтобы получить отчёт';
  let guidanceText =
    'Выберите статус для каждого из 14 пунктов — чекер сгруппирует критичные риски, подсказки для проверки и спокойный ориентир по следующему шагу.';

  if (answeredCount > 0) {
    if (issues.length >= 6 || hasRebuildCombo) {
      guidanceLevel = 'rebuild';
      guidanceTitle = 'Рациональнее использовать прототип как основу для переноса';
      guidanceText =
        'Часто практичнее использовать собранный в нейросети сайт как готовый визуальный прототип и перенести его на чистую вёрстку или WordPress с понятной админкой.';
    } else if (issues.length >= 3 || hasAnyCriticalIssue) {
      guidanceLevel = 'tune';
      guidanceTitle = 'Нужна техническая доводка и/или перенос';
      guidanceText =
        'Сайту нужна техническая доводка и/или перенос на российский хостинг с настройкой форм и прав доступа.';
    } else {
      guidanceLevel = 'ready';
      guidanceTitle = 'Проект близок к запуску';
      guidanceText =
        'Проект близок к запуску — достаточно закрыть найденные пункты точечно и проверить оставшиеся невыбранные пункты.';
    }
  }

  return {
    totalCount: AI_CHECKER_ITEMS.length,
    answeredCount,
    okCount,
    issueCount: issues.length,
    uncheckedCount: unchecked.length,
    issues,
    unchecked,
    guidanceLevel,
    guidanceTitle,
    guidanceText,
  };
}

function buildAiCheckerText(state) {
  const res = evaluateAiChecker(state);
  const lines = [
    'ОТЧЁТ ПРОВЕРКИ ИИ-САЙТА (greendiz.ru)',
    `Проверено пунктов: ${res.answeredCount} из ${res.totalCount}`,
    `В порядке: ${res.okCount} · Найдены проблемы: ${res.issueCount} · Нужно проверить: ${res.uncheckedCount}`,
    '',
    `Ориентир по дальнейшему шагу: ${res.guidanceTitle}`,
    res.guidanceText,
  ];

  if (res.issues.length) {
    lines.push('', '1. Исправить до запуска трафика:');
    res.issues.forEach((item) => {
      const mark = item.critical ? '[Критично]' : '[Проблема]';
      lines.push(`- ${mark} ${item.title}: ${item.text}`);
    });
  }

  if (res.unchecked.length) {
    lines.push('', '2. Проверить самостоятельно:');
    res.unchecked.forEach((item) => {
      lines.push(`- [?] ${item.title} — Как проверить: ${item.hint}`);
    });
  }

  return lines.join('\n');
}

/* ============================================================================
 * TOOL 4 (gd27t4): Чек-лист юридико-технической готовности сайта в РФ (152-ФЗ)
 * ========================================================================== */

const FZ152_DISCLAIMER =
  'Инструмент носит справочно-информационный характер и помогает проверить базовую техническую гигиену сайта. Он не является юридической консультацией и не заменяет проверку профильного юриста. Все отметки обрабатываются локально в вашем браузере и никуда не передаются.';

const FZ152_OWNER_STATUSES = [
  { id: 'ip', label: 'ИП' },
  { id: 'ooo', label: 'ООО' },
  { id: 'npd', label: 'Самозанятый (плательщик НПД)' },
];

const FZ152_FEATURES = [
  { id: 'forms', label: 'Есть формы обратной связи, записи, обратного звонка или квиз' },
  { id: 'analytics', label: 'Подключена Яндекс Метрика или другая веб-аналитика' },
  {
    id: 'foreign_scripts',
    label: 'Используются зарубежные шрифты, капча или виджеты (Google Fonts, Google reCAPTCHA, YouTube, Google Maps)',
  },
  {
    id: 'foreign_hosting',
    label: 'Сайт, конструктор или база заявок расположены на зарубежном сервере (Wix, Webflow, Vercel, облачный Supabase / Lovable Cloud, заявки падают в Gmail / Google Forms)',
  },
  { id: 'foreign_auth', label: 'Есть личный кабинет или кнопка «Войти через Google / GitHub / Apple ID»' },
  { id: 'marketing', label: 'Есть подписка на email-рассылку или рекламные сообщения в мессенджерах' },
  { id: 'payments', label: 'На сайте подключена онлайн-оплата (эквайринг, СБП)' },
];

const REQUISITES_BY_STATUS = {
  ip: 'ФИО индивидуального предпринимателя, ИНН, ОГРНИП, актуальный способ связи.',
  ooo: 'Полное/сокращённое наименование, ИНН, ОГРН, юридический адрес и контакты.',
  npd: 'ФИО, статус плательщика НПД, ИНН, контакты для связи.',
};

function createInitialFz152State() {
  return {
    ownerStatus: 'ip',
    features: ['forms', 'analytics'],
    done: {},
  };
}

function normalizeFz152State(raw) {
  const base = createInitialFz152State();
  if (!raw || typeof raw !== 'object') return base;
  const validStatuses = new Set(FZ152_OWNER_STATUSES.map((s) => s.id));
  const validFeatures = new Set(FZ152_FEATURES.map((f) => f.id));
  const done = {};
  if (raw.done && typeof raw.done === 'object') {
    for (const [k, v] of Object.entries(raw.done)) {
      if (v === true) done[k] = true;
    }
  }
  return {
    ownerStatus:
      typeof raw.ownerStatus === 'string' && validStatuses.has(raw.ownerStatus)
        ? raw.ownerStatus
        : base.ownerStatus,
    features: Array.isArray(raw.features)
      ? raw.features.filter((f) => validFeatures.has(f))
      : base.features,
    done,
  };
}

function buildFz152Checklist(state) {
  const s = normalizeFz152State(state);
  const has = (flag) => s.features.includes(flag);
  const items = [];

  // Base minimum (always shown)
  items.push({
    id: 'fz_requisites',
    group: 'Базовый минимум',
    title: 'Реквизиты владельца в подвале или разделе «Контакты»',
    text: REQUISITES_BY_STATUS[s.ownerStatus] || REQUISITES_BY_STATUS.ip,
    note: '',
  });
  items.push({
    id: 'fz_https',
    group: 'Базовый минимум',
    title: 'Действующий HTTPS (SSL-сертификат)',
    text: 'Сайт открывается по защищённому протоколу https:// без предупреждений браузера.',
    note: '',
  });

  // forms OR analytics
  if (has('forms') || has('analytics')) {
    items.push({
      id: 'fz_rkn',
      group: 'Персональные данные и РКН',
      title: 'Подано уведомление в Роскомнадзор об обработке ПДн',
      text: 'Проверить наличие компании/ИП в реестре операторов РКН.',
      note: 'Справочно: с 30 мая 2025 года по ч. 10 ст. 13.11 КоАП РФ штраф за неподачу уведомления для организаций и ИП составляет от 100 000 до 300 000 ₽.',
    });
    items.push({
      id: 'fz_policy',
      group: 'Персональные данные и РКН',
      title: 'На сайте размещена актуальная Политика обработки персональных данных',
      text: 'Документ размещён в свободном доступе (обычно в подвале сайта и ссылкой рядом с формами; ч. 3 ст. 13.11 КоАП РФ).',
      note: '',
    });
  }

  // forms
  if (has('forms')) {
    items.push({
      id: 'fz_consent',
      group: 'Формы заявок',
      title: 'Отдельное согласие на обработку ПДн под каждой формой',
      text: 'Оформлено отдельным документом/чекбоксом, не склеено с политикой конфиденциальности или офертой, и галочка не проставлена по умолчанию (156-ФЗ, ч. 1 ст. 9 152-ФЗ — действует с 1 сентября 2025 года).',
      note: '',
    });
    items.push({
      id: 'fz_minimize',
      group: 'Формы заявок',
      title: 'Минимизация собираемых данных',
      text: 'В форме запрашиваются только те поля, которые действительно нужны для ответа клиенту (без лишних чувствительных данных).',
      note: '',
    });
  }

  // analytics
  if (has('analytics')) {
    items.push({
      id: 'fz_cookies',
      group: 'Веб-аналитика и cookies',
      title: 'Уведомление об использовании cookies',
      text: 'На сайте есть аккуратное уведомление о сборе cookie-файлов и работе аналитики со ссылкой на Политику обработки ПДн.',
      note: '',
    });
  }

  // foreign_hosting
  if (has('foreign_hosting')) {
    items.push({
      id: 'fz_localization',
      group: 'Локализация и зарубежные сервисы',
      title: 'Локализация первичного сбора данных граждан РФ на серверах в России',
      text: 'Перенести сайт и первичную запись заявок на российский хостинг/базу данных; не отправлять заявки напрямую в облачный Supabase (Lovable Cloud), Google Forms или на зарубежные серверы без первичной локализации в РФ (ч. 5 ст. 18 152-ФЗ, 23-ФЗ с 1 июля 2025 года; перечень стран для трансграничной передачи обновлён приказом РКН № 253 от 30 октября 2026 года).',
      note: '',
    });
  }

  // foreign_scripts
  if (has('foreign_scripts')) {
    items.push({
      id: 'fz_scripts',
      group: 'Локализация и зарубежные сервисы',
      title: 'Замена зарубежных шрифтов, капчи и виджетов',
      text: 'Перевести шрифты Google Fonts на локальное подключение (.woff2 со своего сервера), заменить Google reCAPTCHA на российский аналог (например, Яндекс SmartCaptcha), проверить встроенные карты и видео во вкладке Network инструментов разработчика, чтобы не передавать IP-адреса посетителей на зарубежные серверы (ст. 12 152-ФЗ).',
      note: '',
    });
  }

  // foreign_auth
  if (has('foreign_auth')) {
    items.push({
      id: 'fz_auth',
      group: 'Авторизация (ст. 13.55 КоАП РФ)',
      title: 'Отключение входа через иностранные сервисы (Google, GitHub, Apple ID)',
      text: 'Убрать зарубежные кнопки авторизации или перевести вход на разрешённые в РФ способы (Яндекс ID, VK ID, Госуслуги/ЕСИА, российский номер телефона) либо отказаться от личного кабинета, если бизнесу он не нужен.',
      note: 'Справочно: с 7 июля 2026 года действует ст. 13.55 КоАП РФ (199-ФЗ) со штрафами 10 000–20 000 ₽ для граждан, 30 000–50 000 ₽ для должностных лиц и 500 000–700 000 ₽ для юрлиц (по применению ставки к ИП в юридических разъяснениях встречаются разночтения — уточняйте у юриста).',
    });
  }

  // marketing
  if (has('marketing')) {
    items.push({
      id: 'fz_marketing',
      group: 'Рассылки и реклама',
      title: 'Отдельное согласие на рекламную рассылку',
      text: 'Не объединять его в один чекбокс с согласием на обработку ПДн; галочка не должна стоять заранее; в письмах предусмотрена простая отписка.',
      note: '',
    });
  }

  // payments
  if (has('payments')) {
    items.push({
      id: 'fz_payments',
      group: 'Онлайн-оплата',
      title: 'Оферта, порядок возврата и чеки по 54-ФЗ',
      text: 'На сайте опубликованы публичная оферта и понятные условия оплаты/возврата, а при приёме платежей настроена фискализация чеков по 54-ФЗ (в том числе через встроенные решения платёжного сервиса).',
      note: '',
    });
  }

  const enriched = items.map((item) => ({
    ...item,
    completed: Boolean(s.done[item.id]),
  }));
  const doneCount = enriched.filter((item) => item.completed).length;

  return {
    ownerStatus: s.ownerStatus,
    ownerStatusLabel:
      FZ152_OWNER_STATUSES.find((st) => st.id === s.ownerStatus)?.label || 'ИП',
    items: enriched,
    doneCount,
    totalCount: enriched.length,
    percent: enriched.length ? Math.round((doneCount / enriched.length) * 100) : 0,
  };
}

function buildFz152Text(state) {
  const res = buildFz152Checklist(state);
  const lines = [
    'ЧЕК-ЛИСТ ЮРИДИКО-ТЕХНИЧЕСКОЙ ГОТОВНОСТИ САЙТА В РФ (greendiz.ru)',
    `Статус владельца: ${res.ownerStatusLabel}`,
    `Выполнено: ${res.doneCount} из ${res.totalCount}`,
    '',
  ];

  res.items.forEach((item, index) => {
    const box = item.completed ? '[x]' : '[ ]';
    lines.push(`${index + 1}. ${box} ${item.title}`);
    lines.push(`   ${item.text}`);
    if (item.note) {
      lines.push(`   ${item.note}`);
    }
  });

  lines.push('', '---', FZ152_DISCLAIMER);
  return lines.join('\n');
}

/* ============================================================================
 * TOOL 5 (gd27t5): Калькулятор окупаемости сайта
 * ========================================================================== */

const ROI_DISCLAIMER =
  'Числа по умолчанию и пресеты — условный пример для расчёта, а не прайс-лист и не гарантия продаж. Подставьте собственные показатели воронки, среднего чека и маржинальности, чтобы получить ориентир для своего бизнеса.';

const ROI_MODES = [
  {
    id: 'new',
    label: 'Новый сайт с нуля',
    hint: 'Считает, за сколько месяцев окупятся вложения в запуск сайта с учётом ежемесячных расходов на трафик и поддержку.',
  },
  {
    id: 'redesign',
    label: 'Редизайн (было / стало)',
    hint: 'Сравнивает текущий и обновлённый сайт при том же трафике и считает окупаемость редизайна за счёт прироста конверсии.',
  },
];

const ROI_PRESETS = [
  {
    id: 'local_services',
    label: 'Услуги / локальный бизнес',
    note: 'Условный пример',
    values: {
      siteCost: 120000,
      monthlyCost: 35000,
      visitors: 1200,
      siteCr: 2.5,
      targetSiteCr: 4.0,
      salesCr: 30,
      avgCheck: 18000,
      margin: 45,
    },
  },
  {
    id: 'b2b_services',
    label: 'B2B и сложные услуги',
    note: 'Условный пример',
    values: {
      siteCost: 250000,
      monthlyCost: 50000,
      visitors: 800,
      siteCr: 2.0,
      targetSiteCr: 3.4,
      salesCr: 25,
      avgCheck: 85000,
      margin: 40,
    },
  },
  {
    id: 'catalog_retail',
    label: 'Каталог / розница',
    note: 'Условный пример',
    values: {
      siteCost: 180000,
      monthlyCost: 45000,
      visitors: 3500,
      siteCr: 1.8,
      targetSiteCr: 2.8,
      salesCr: 45,
      avgCheck: 7500,
      margin: 35,
    },
  },
];

function clampRoiNum(val, min, max, fallback) {
  const n = Number(val);
  if (!Number.isFinite(n)) return fallback;
  return Math.min(max, Math.max(min, n));
}

function createInitialRoiState() {
  const def = ROI_PRESETS[0].values;
  return {
    mode: 'new',
    presetId: ROI_PRESETS[0].id,
    siteCost: def.siteCost,
    monthlyCost: def.monthlyCost,
    visitors: def.visitors,
    siteCr: def.siteCr,
    targetSiteCr: def.targetSiteCr,
    salesCr: def.salesCr,
    avgCheck: def.avgCheck,
    margin: def.margin,
  };
}

function normalizeRoiState(raw) {
  const base = createInitialRoiState();
  if (!raw || typeof raw !== 'object') return base;
  const validModes = new Set(ROI_MODES.map((m) => m.id));
  const validPresets = new Set(ROI_PRESETS.map((p) => p.id));
  return {
    mode: typeof raw.mode === 'string' && validModes.has(raw.mode) ? raw.mode : base.mode,
    presetId: typeof raw.presetId === 'string' && validPresets.has(raw.presetId) ? raw.presetId : '',
    siteCost: Math.round(clampRoiNum(raw.siteCost, 0, 50000000, base.siteCost)),
    monthlyCost: Math.round(clampRoiNum(raw.monthlyCost, 0, 20000000, base.monthlyCost)),
    visitors: Math.round(clampRoiNum(raw.visitors, 0, 10000000, base.visitors)),
    siteCr: Math.round(clampRoiNum(raw.siteCr, 0, 50, base.siteCr) * 10) / 10,
    targetSiteCr: Math.round(clampRoiNum(raw.targetSiteCr, 0, 50, base.targetSiteCr) * 10) / 10,
    salesCr: Math.round(clampRoiNum(raw.salesCr, 0, 100, base.salesCr)),
    avgCheck: Math.round(clampRoiNum(raw.avgCheck, 0, 50000000, base.avgCheck)),
    margin: Math.round(clampRoiNum(raw.margin, 1, 100, base.margin)),
  };
}

function computeRoiFunnel({ visitors, siteCr, salesCr, avgCheck, margin, monthlyCost }) {
  const leads = visitors * (siteCr / 100);
  const clients = leads * (salesCr / 100);
  const revenue = clients * avgCheck;
  const profitPerClient = avgCheck * (margin / 100);
  const grossProfit = revenue * (margin / 100);
  const netMonthlyProfit = grossProfit - monthlyCost;
  const cpl = leads > 0 ? monthlyCost / leads : null;
  const cac = clients > 0 ? monthlyCost / clients : null;

  return {
    leads: Math.round(leads * 10) / 10,
    clients: Math.round(clients * 10) / 10,
    revenue: Math.round(revenue),
    profitPerClient: Math.round(profitPerClient),
    grossProfit: Math.round(grossProfit),
    netMonthlyProfit: Math.round(netMonthlyProfit),
    cpl: cpl !== null ? Math.round(cpl) : null,
    cac: cac !== null ? Math.round(cac) : null,
  };
}

function calcPaybackMetrics(siteCost, monthlyGain) {
  let paybackMonths = null;
  if (siteCost <= 0) {
    paybackMonths = 0;
  } else if (monthlyGain > 0) {
    paybackMonths = Math.round((siteCost / monthlyGain) * 10) / 10;
  }
  const annualNetAfterSite = Math.round(monthlyGain * 12 - siteCost);
  const roi12m = siteCost > 0 ? Math.round(((monthlyGain * 12 - siteCost) / siteCost) * 100) : null;
  return { paybackMonths, annualNetAfterSite, roi12m };
}

function evaluateRoi(rawState) {
  const s = normalizeRoiState(rawState);
  const current = computeRoiFunnel({
    visitors: s.visitors,
    siteCr: s.siteCr,
    salesCr: s.salesCr,
    avgCheck: s.avgCheck,
    margin: s.margin,
    monthlyCost: s.monthlyCost,
  });

  const projected =
    s.mode === 'redesign'
      ? computeRoiFunnel({
          visitors: s.visitors,
          siteCr: s.targetSiteCr,
          salesCr: s.salesCr,
          avgCheck: s.avgCheck,
          margin: s.margin,
          monthlyCost: s.monthlyCost,
        })
      : current;

  const monthlyGain =
    s.mode === 'redesign'
      ? projected.netMonthlyProfit - current.netMonthlyProfit
      : current.netMonthlyProfit;

  const { paybackMonths, annualNetAfterSite, roi12m } = calcPaybackMetrics(s.siteCost, monthlyGain);
  const clientsToCoverSite =
    projected.profitPerClient > 0 && s.siteCost > 0
      ? Math.ceil(s.siteCost / projected.profitPerClient)
      : 0;

  let verdictLevel = 'healthy';
  let verdictTitle = 'Рабочая экономика: сайт окупается в пределах года';
  let verdictText =
    'Вложения возвращаются в понятный срок, а дальше сайт работает на чистую прибыль. Перед запуском проверьте запас прочности по осторожному сценарию ниже.';

  if (s.siteCost <= 0 && monthlyGain > 0) {
    verdictLevel = 'fast';
    verdictTitle = 'Положительная ежемесячная экономика без стартового бюджета';
    verdictText = 'Укажите ориентировочный бюджет создания или обновления сайта, чтобы увидеть точный срок окупаемости.';
  } else if (monthlyGain <= 0) {
    verdictLevel = 'unprofitable';
    verdictTitle =
      s.mode === 'redesign'
        ? 'При таких цифрах редизайн не даёт прироста прибыли'
        : 'При текущих параметрах сайт не выходит в плюс';
    verdictText =
      s.mode === 'redesign'
        ? 'Ожидаемая конверсия нового сайта не выше текущей (или трафик/чек равны нулю). Проверьте, какой рост конверсии реалистичен в вашей нише.'
        : 'Ежемесячные расходы на рекламу и поддержку равны или выше валовой прибыли с сайта. Имеет смысл пересмотреть конверсию, средний чек, маржинальность или стоимость привлечения трафика.';
  } else if (paybackMonths !== null && paybackMonths <= 4) {
    verdictLevel = 'fast';
    verdictTitle = 'Быстрая окупаемость (до 4 месяцев)';
    verdictText =
      'При такой воронке вложения возвращаются быстро. Проверьте осторожный сценарий (−25% к заявкам), чтобы убедиться, что модель устойчива даже при более дорогом трафике.';
  } else if (paybackMonths !== null && paybackMonths > 12) {
    verdictLevel = 'slow';
    verdictTitle = 'Долгая окупаемость (больше 12 месяцев)';
    verdictText =
      'Вложения возвращаются медленно. Часто ситуацию меняют повторные покупки (LTV), рост конверсии сайта на 0,5–1 п.п. или сокращение потерь на этапе обработки заявок.';
  }

  let breakEvenMonth = null;
  const timeline = [];
  for (let m = 1; m <= 12; m += 1) {
    const cumulative = Math.round(monthlyGain * m - s.siteCost);
    const isBreakEven = breakEvenMonth === null && cumulative >= 0 && monthlyGain > 0;
    if (isBreakEven) breakEvenMonth = m;
    timeline.push({ month: m, cumulative, isBreakEven });
  }

  const scenarioDefs = [
    { id: 'conservative', label: 'Осторожный (−25% заявок)', factor: 0.75 },
    { id: 'base', label: 'Базовый (ваши цифры)', factor: 1 },
    { id: 'optimistic', label: 'Оптимистичный (+25% заявок)', factor: 1.25 },
  ];

  const scenarios = scenarioDefs.map((def) => {
    const curF = computeRoiFunnel({
      visitors: s.visitors * def.factor,
      siteCr: s.siteCr,
      salesCr: s.salesCr,
      avgCheck: s.avgCheck,
      margin: s.margin,
      monthlyCost: s.monthlyCost,
    });
    const projF =
      s.mode === 'redesign'
        ? computeRoiFunnel({
            visitors: s.visitors * def.factor,
            siteCr: s.targetSiteCr,
            salesCr: s.salesCr,
            avgCheck: s.avgCheck,
            margin: s.margin,
            monthlyCost: s.monthlyCost,
          })
        : curF;
    const gain = s.mode === 'redesign' ? projF.netMonthlyProfit - curF.netMonthlyProfit : curF.netMonthlyProfit;
    const m = calcPaybackMetrics(s.siteCost, gain);
    return {
      id: def.id,
      label: def.label,
      leads: projF.leads,
      clients: projF.clients,
      monthlyGain: gain,
      paybackMonths: m.paybackMonths,
      annualNetAfterSite: m.annualNetAfterSite,
    };
  });

  return {
    state: s,
    mode: s.mode,
    current,
    projected,
    delta: {
      leads: Math.round((projected.leads - current.leads) * 10) / 10,
      clients: Math.round((projected.clients - current.clients) * 10) / 10,
      revenue: projected.revenue - current.revenue,
      grossProfit: projected.grossProfit - current.grossProfit,
      netMonthlyProfit: projected.netMonthlyProfit - current.netMonthlyProfit,
    },
    monthlyGain,
    paybackMonths,
    annualNetAfterSite,
    roi12m,
    clientsToCoverSite,
    breakEvenMonth,
    timeline,
    scenarios,
    verdictLevel,
    verdictTitle,
    verdictText,
  };
}

function formatRub(amount) {
  const n = Math.round(Number(amount) || 0);
  const sign = n < 0 ? '−' : '';
  const abs = Math.abs(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '\u00A0');
  return `${sign}${abs}\u00A0₽`;
}

function formatRoiNum(val, decimals = 1) {
  const n = Number(val) || 0;
  const fixed = decimals > 0 ? Number(n.toFixed(decimals)) : Math.round(n);
  return String(fixed).replace('.', ',');
}

function formatPaybackLabel(paybackMonths) {
  if (paybackMonths === null) return 'Не окупается';
  if (paybackMonths === 0) return 'Сразу (0\u00A0мес.)';
  return `${formatRoiNum(paybackMonths, 1)}\u00A0мес.`;
}

function buildRoiText(rawState) {
  const res = evaluateRoi(rawState);
  const s = res.state;
  const modeLabel = ROI_MODES.find((m) => m.id === s.mode)?.label || s.mode;
  const lines = [
    'РАСЧЁТ ОКУПАЕМОСТИ САЙТА (greendiz.ru)',
    `Режим расчёта: ${modeLabel}`,
    '',
    'Исходные параметры (введены пользователем / условный пример):',
    `- Бюджет на сайт: ${formatRub(s.siteCost)}`,
    `- Расходы на рекламу и поддержку: ${formatRub(s.monthlyCost)} / мес.`,
    `- Трафик: ${s.visitors} посетителей / мес.`,
  ];

  if (s.mode === 'redesign') {
    lines.push(
      `- Конверсия текущего сайта: ${formatRoiNum(s.siteCr)}%`,
      `- Ожидаемая конверсия нового сайта: ${formatRoiNum(s.targetSiteCr)}%`,
    );
  } else {
    lines.push(`- Конверсия сайта в заявку: ${formatRoiNum(s.siteCr)}%`);
  }

  lines.push(
    `- Конверсия из заявки в продажу: ${s.salesCr}%`,
    `- Средний чек: ${formatRub(s.avgCheck)}`,
    `- Маржинальность: ${s.margin}%`,
    '',
    'Итоги расчёта:',
    `- Вывод: ${res.verdictTitle}`,
    `- Срок окупаемости: ${formatPaybackLabel(res.paybackMonths)}`,
    s.mode === 'redesign'
      ? `- Дополнительная прибыль от редизайна: ${formatRub(res.monthlyGain)} / мес.`
      : `- Чистая прибыль сайта (после рекламы и поддержки): ${formatRub(res.monthlyGain)} / мес.`,
    `- Финансовый итог за 12 месяцев (с учётом бюджета сайта): ${formatRub(res.annualNetAfterSite)}`,
  );

  if (res.roi12m !== null) {
    lines.push(`- ROI за 12 месяцев: ${res.roi12m > 0 ? '+' : ''}${res.roi12m}%`);
  }

  lines.push(
    '',
    'Воронка в месяц:',
    s.mode === 'redesign'
      ? `- Заявки: ${formatRoiNum(res.current.leads)} -> ${formatRoiNum(res.projected.leads)} (${res.delta.leads >= 0 ? '+' : ''}${formatRoiNum(res.delta.leads)})`
      : `- Заявки: ${formatRoiNum(res.projected.leads)}`,
    s.mode === 'redesign'
      ? `- Клиенты: ${formatRoiNum(res.current.clients)} -> ${formatRoiNum(res.projected.clients)} (${res.delta.clients >= 0 ? '+' : ''}${formatRoiNum(res.delta.clients)})`
      : `- Клиенты: ${formatRoiNum(res.projected.clients)}`,
    `- Выручка в месяц: ${formatRub(res.projected.revenue)}`,
    `- Валовая прибыль в месяц: ${formatRub(res.projected.grossProfit)}`,
  );

  if (res.projected.cpl !== null) {
    lines.push(`- Ориентировочная стоимость заявки: ${formatRub(res.projected.cpl)}`);
  }

  lines.push('', 'Проверка запаса прочности (3 сценария):');
  res.scenarios.forEach((sc) => {
    lines.push(
      `- ${sc.label}: окупаемость — ${formatPaybackLabel(sc.paybackMonths)}, за 12 мес. — ${formatRub(sc.annualNetAfterSite)}`,
    );
  });

  lines.push('', '---', ROI_DISCLAIMER);
  return lines.join('\n');
}

function el(tag, attrs = {}, children = []) {
  const node = document.createElement(tag);
  for (const [key, val] of Object.entries(attrs)) {
    if (val === undefined || val === null || val === false) continue;
    if (key === 'className') node.className = val;
    else if (key === 'text') node.textContent = String(val);
    else if (key.startsWith('on') && typeof val === 'function') {
      node.addEventListener(key.slice(2).toLowerCase(), val);
    } else if (key === 'checked' || key === 'disabled' || key === 'value' || key === 'type') {
      node[key] = val;
    } else {
      node.setAttribute(key, String(val));
    }
  }
  for (const child of Array.isArray(children) ? children : [children]) {
    if (child === null || child === undefined || child === false) continue;
    node.append(typeof child === 'string' ? document.createTextNode(child) : child);
  }
  return node;
}

function pluralRu(n, one, few, many) {
  const mod10 = n % 10;
  const mod100 = n % 100;
  if (mod10 === 1 && mod100 !== 11) return one;
  if (mod10 >= 2 && mod10 <= 4 && (mod100 < 12 || mod100 > 14)) return few;
  return many;
}

function getToolUrls() {
  const cfg = (typeof window !== 'undefined' && window.greendizToolsConfig) || {};
  return {
    contactsUrl: cfg.contactsUrl || 'contacts.html',
    portfolioUrl: cfg.portfolioUrl || 'portfolio.html',
    priceUrl: cfg.priceUrl || 'price.html',
    briefUrl: cfg.briefUrl || 'tool-brief.html',
    redesignUrl:
      cfg.redesignUrl ||
      'https://greendiz.ru/blog/dizajn/redizajn-sajta-kogda-pora-menyat-i-kak-ne-poteryat-poziczii-v-seo/',
    update2027Url:
      cfg.update2027Url ||
      'https://greendiz.ru/blog/prodvizhenie/chto-obnovit-na-sajte-v-yanvare-2027/',
    siteReadyUrl:
      cfg.siteReadyUrl ||
      'https://greendiz.ru/blog/prodvizhenie/sajt-gotov-chto-dalshe/',
    aiVisibilityUrl:
      cfg.aiVisibilityUrl ||
      'https://greendiz.ru/blog/iskusstvennyj-intellekt-ai/pochemu-sajt-ot-nejroseti-ne-viden-v-poiske/',
    aiLeadsUrl:
      cfg.aiLeadsUrl ||
      'https://greendiz.ru/blog/iskusstvennyj-intellekt-ai/sayt-na-ii-bez-zayavok/',
    vibecodingUrl:
      cfg.vibecodingUrl ||
      'https://greendiz.ru/blog/razrabotka/vajbkoding-vs-razrabotka-sajta-na-zakaz-v-2026/',
  };
}

function loadState(key, normalizer, fallbackFn) {
  try {
    const raw = window.localStorage.getItem(key);
    if (!raw) return fallbackFn();
    return normalizer(JSON.parse(raw));
  } catch {
    return fallbackFn();
  }
}

function saveState(key, state) {
  try {
    window.localStorage.setItem(key, JSON.stringify(state));
  } catch {
    // Ignore private mode / quota errors silently
  }
}

function clearState(key) {
  try {
    window.localStorage.removeItem(key);
  } catch {
    // Ignore storage errors
  }
}

async function copyTextToClipboard(text) {
  if (!text) return false;
  if (navigator.clipboard && navigator.clipboard.writeText) {
    try {
      await navigator.clipboard.writeText(text);
      return true;
    } catch {
      // Fallback below
    }
  }
  const ta = document.createElement('textarea');
  ta.value = text;
  ta.setAttribute('readonly', '');
  ta.style.position = 'fixed';
  ta.style.opacity = '0';
  document.body.appendChild(ta);
  ta.select();
  let ok = false;
  try {
    ok = document.execCommand('copy');
  } catch {
    ok = false;
  }
  ta.remove();
  return ok;
}

function downloadTextFile(filename, text) {
  if (!text) return;
  const blob = new Blob([UTF8_BOM + text], { type: 'text/plain;charset=utf-8' });
  const url = URL.createObjectURL(blob);
  const link = document.createElement('a');
  link.href = url;
  link.download = filename;
  document.body.appendChild(link);
  link.click();
  link.remove();
  window.setTimeout(() => URL.revokeObjectURL(url), 1000);
}

function createCopyButton(label, getText, liveEl) {
  let timer = 0;
  const btn = el('button', {
    type: 'button',
    className: 'gd-btn gd-btn-primary',
    text: label,
  });
  btn.addEventListener('click', async () => {
    const text = getText();
    if (!text) return;
    const ok = await copyTextToClipboard(text);
    if (ok) {
      btn.textContent = 'Скопировано';
      if (liveEl) liveEl.textContent = 'Результат скопирован в буфер обмена.';
      window.clearTimeout(timer);
      timer = window.setTimeout(() => {
        btn.textContent = label;
        if (liveEl) liveEl.textContent = '';
      }, 2000);
    }
  });
  return btn;
}

/* ============================================================================
 * 1. BRIEF GENERATOR UI
 * ========================================================================== */

function mountBriefTool(root) {
  let state = loadState(STORAGE_KEYS.brief, normalizeBriefState, createInitialBriefState);
  let goalLimitNote = false;

  const sheet = el('div', { className: 'gd-tool-sheet' });
  const topbar = el('div', { className: 'gd-tool-topbar' });
  const metaText = el('div', { className: 'gd-tool-meta', 'aria-live': 'polite' });
  topbar.append(metaText);

  const progressTrack = el('div', { className: 'gd-progress-track', 'aria-hidden': 'true' });
  const progressFill = el('div', { className: 'gd-progress-fill' });
  progressTrack.append(progressFill);

  const stepper = el('nav', { className: 'gd-stepper', 'aria-label': 'Шаги брифа' });
  const grid = el('div', { className: 'gd-brief-grid' });
  const formPane = el('div', { className: 'gd-brief-form' });
  const previewPane = el('aside', { className: 'gd-preview-pane', 'aria-label': 'Предпросмотр брифа' });

  const liveStatus = el('span', { className: 'gd-live-status', 'aria-live': 'polite' });
  const previewTitle = el('h3', { className: 'gd-preview-title', text: 'Готовый текст брифа' });
  const previewHead = el('div', { className: 'gd-preview-head' }, [previewTitle, liveStatus]);
  const previewBodyWrap = el('div');

  const copyBtn = createCopyButton('Скопировать бриф', () => buildBriefText(state), liveStatus);
  const downloadBtn = el('button', {
    type: 'button',
    className: 'gd-btn gd-btn-secondary',
    text: 'Скачать .txt',
    onClick: () => downloadTextFile('brief-sajt.txt', buildBriefText(state)),
  });
  const resetBottomBtn = el('button', {
    type: 'button',
    className: 'gd-btn gd-btn-ghost',
    text: 'Сбросить и заполнить заново',
    onClick: () => {
      clearState(STORAGE_KEYS.brief);
      state = createInitialBriefState();
      goalLimitNote = false;
      render();
    },
  });
  const previewActions = el('div', { className: 'gd-actions' }, [copyBtn, downloadBtn, resetBottomBtn]);
  previewPane.append(previewHead, previewBodyWrap, previewActions);

  grid.append(formPane, previewPane);

  const urls = getToolUrls();
  const softCta = el('div', { className: 'gd-soft-cta' }, [
    el('p', {
      text: 'Этот бриф универсален — вы можете отправить его любому специалисту. Если хотите обсудить объём работ и возможные варианты решения со мной, скопируйте текст и пришлите его через страницу контактов или в мессенджер.',
    }),
    el('div', { className: 'gd-soft-links' }, [
      el('a', { href: urls.contactsUrl, text: 'Перейти в контакты' }),
      el('a', { href: urls.portfolioUrl, text: 'Посмотреть примеры работ' }),
    ]),
  ]);

  sheet.append(topbar, progressTrack, el('div', { style: 'height:18px' }), stepper, grid, softCta);
  root.replaceChildren(sheet);

  function updatePreviewAndMeta() {
    saveState(STORAGE_KEYS.brief, state);
    const filled = countBriefFilledSteps(state);
    metaText.replaceChildren(
      el('strong', { text: `Шаг ${state.step} из ${BRIEF_CONFIG.totalSteps}` }),
      el('span', { className: 'gd-tool-meta-sep', text: '·', 'aria-hidden': 'true' }),
      el('span', { text: `Заполнено разделов: ${filled} из 5` }),
      el('span', { className: 'gd-tool-meta-sep', text: '·', 'aria-hidden': 'true' }),
      el('span', { text: 'Сохраняется локально в браузере' }),
    );
    progressFill.style.width = `${(state.step / BRIEF_CONFIG.totalSteps) * 100}%`;

    const briefText = buildBriefText(state);
    copyBtn.disabled = !briefText;
    downloadBtn.disabled = !briefText;

    if (briefText) {
      previewBodyWrap.replaceChildren(el('pre', { className: 'gd-preview-pre', text: briefText }));
    } else {
      previewBodyWrap.replaceChildren(
        el('p', {
          className: 'gd-preview-empty',
          text: 'Ответьте хотя бы на один пункт слева — здесь сразу начнёт собираться аккуратный текст брифа без пустых строк.',
        }),
      );
    }
  }

  function renderRadioList(name, items, currentValue, onChange) {
    const wrap = el('div', { className: 'gd-options', role: 'radiogroup' });
    items.forEach((item) => {
      const checked = currentValue === item.id;
      const input = el('input', {
        type: 'radio',
        name,
        value: item.id,
        checked,
        onChange: () => {
          onChange(item.id);
        },
      });
      const label = el('label', { className: `gd-option${checked ? ' is-checked' : ''}` }, [
        input,
        el('span', { text: item.label }),
      ]);
      wrap.append(label);
    });
    return wrap;
  }

  function renderCheckboxList(items, selectedList, onToggle, maxLimit) {
    const wrap = el('div', { className: 'gd-options' });
    const atLimit = Boolean(maxLimit && selectedList.length >= maxLimit);
    items.forEach((item) => {
      const checked = selectedList.includes(item.id);
      const disabled = !checked && atLimit;
      const input = el('input', {
        type: 'checkbox',
        value: item.id,
        checked,
        onChange: () => {
          onToggle(item.id);
        },
      });
      const label = el(
        'label',
        { className: `gd-option${checked ? ' is-checked' : ''}${disabled ? ' is-disabled' : ''}` },
        [input, el('span', { text: item.label })],
      );
      wrap.append(label);
    });
    return wrap;
  }

  function renderStepContent() {
    formPane.replaceChildren();
    const stepMeta = BRIEF_CONFIG.steps[state.step - 1];
    formPane.append(el('h3', { className: 'gd-brief-step-title', text: stepMeta.title }));

    if (state.step === 1) {
      const businessInput = el('input', {
        id: 'gd-brief-business',
        type: 'text',
        className: 'gd-input',
        value: state.business,
        placeholder: 'Например: студия ремонта квартир в Казани, частный бухгалтер, локальная кофейня',
        onInput: (e) => {
          state.business = e.target.value;
          updatePreviewAndMeta();
        },
      });
      formPane.append(
        el('div', { className: 'gd-field-group' }, [
          el('label', { className: 'gd-field-label', for: 'gd-brief-business' }, [
            el('span', { text: 'Чем занимается бизнес или специалист' }),
            el('span', { className: 'gd-field-hint', text: 'опционально' }),
          ]),
          businessInput,
        ]),
        el('div', { className: 'gd-field-group' }, [
          el('span', { className: 'gd-field-label', text: 'Что нужно сделать' }),
          renderRadioList('gd-brief-task', BRIEF_CONFIG.tasks, state.task, (val) => {
            state.task = val;
            render();
          }),
        ]),
        el('div', { className: 'gd-field-group' }, [
          el('span', { className: 'gd-field-label', text: 'География работы' }),
          renderRadioList('gd-brief-geo', BRIEF_CONFIG.geographies, state.geography, (val) => {
            state.geography = val;
            render();
          }),
        ]),
      );

      if (state.geography === 'local') {
        const cityInput = el('input', {
          id: 'gd-brief-city',
          type: 'text',
          className: 'gd-input',
          value: state.city,
          placeholder: 'Например: Казань',
          onInput: (e) => {
            state.city = e.target.value;
            updatePreviewAndMeta();
          },
        });
        formPane.append(
          el('div', { className: 'gd-field-group' }, [
            el('label', { className: 'gd-field-label', for: 'gd-brief-city' }, [
              el('span', { text: 'Город' }),
              el('span', { className: 'gd-field-hint', text: 'опционально' }),
            ]),
            cityInput,
          ]),
        );
      }
    } else if (state.step === 2) {
      const goalsGroup = el('div', { className: 'gd-field-group' }, [
        el('span', { className: 'gd-field-label' }, [
          el('span', { text: 'Что должен делать сайт в первую очередь' }),
          el('span', { className: 'gd-field-hint', text: `можно выбрать до ${BRIEF_CONFIG.maxGoals} вариантов` }),
        ]),
        renderCheckboxList(
          BRIEF_CONFIG.goals,
          state.goals,
          (id) => {
            const res = toggleBriefGoal(state.goals, id);
            state.goals = res.goals;
            goalLimitNote = res.limitReached;
            render();
          },
          BRIEF_CONFIG.maxGoals,
        ),
      ]);
      if (goalLimitNote || state.goals.length >= BRIEF_CONFIG.maxGoals) {
        goalsGroup.append(
          el('p', {
            className: 'gd-limit-note',
            text: 'Выбрано 2 главных цели. Чтобы выбрать другой вариант, сначала снимите одну отметку.',
          }),
        );
      }

      const audienceInput = el('input', {
        id: 'gd-brief-audience',
        type: 'text',
        className: 'gd-input',
        value: state.audience,
        placeholder: 'Например: владельцы малого бизнеса, частные клиенты, B2B-заказчики',
        onInput: (e) => {
          state.audience = e.target.value;
          updatePreviewAndMeta();
        },
      });
      formPane.append(
        goalsGroup,
        el('div', { className: 'gd-field-group' }, [
          el('label', { className: 'gd-field-label', for: 'gd-brief-audience' }, [
            el('span', { text: 'Кто основной клиент' }),
            el('span', { className: 'gd-field-hint', text: 'опционально' }),
          ]),
          audienceInput,
        ]),
      );
    } else if (state.step === 3) {
      const urlInput = el('input', {
        id: 'gd-brief-url',
        type: 'text',
        className: 'gd-input',
        value: state.currentUrl,
        placeholder: 'Например: site.ru или ссылка на прототип',
        onInput: (e) => {
          state.currentUrl = e.target.value;
          updatePreviewAndMeta();
        },
      });
      formPane.append(
        el('div', { className: 'gd-field-group' }, [
          el('span', { className: 'gd-field-label', text: 'Отметьте, что уже готово' }),
          renderCheckboxList(BRIEF_CONFIG.assets, state.assets, (id) => {
            if (state.assets.includes(id)) {
              state.assets = state.assets.filter((x) => x !== id);
            } else {
              state.assets = [...state.assets, id];
            }
            render();
          }),
        ]),
        el('div', { className: 'gd-field-group' }, [
          el('label', { className: 'gd-field-label', for: 'gd-brief-url' }, [
            el('span', { text: 'Ссылка на текущий сайт или прототип' }),
            el('span', { className: 'gd-field-hint', text: 'опционально' }),
          ]),
          urlInput,
        ]),
      );
    } else if (state.step === 4) {
      const refsInput = el('textarea', {
        id: 'gd-brief-refs',
        className: 'gd-textarea',
        value: state.references,
        placeholder: '1–3 ссылки и пара слов, что именно нравится',
        onInput: (e) => {
          state.references = e.target.value;
          updatePreviewAndMeta();
        },
      });
      formPane.append(
        el('div', { className: 'gd-field-group' }, [
          el('span', { className: 'gd-field-label', text: 'Какие разделы предположительно нужны' }),
          renderCheckboxList(BRIEF_CONFIG.sections, state.sections, (id) => {
            if (state.sections.includes(id)) {
              state.sections = state.sections.filter((x) => x !== id);
            } else {
              state.sections = [...state.sections, id];
            }
            render();
          }),
        ]),
        el('div', { className: 'gd-field-group' }, [
          el('span', { className: 'gd-field-label', text: 'Что важно учесть технически' }),
          renderCheckboxList(BRIEF_CONFIG.techPriorities, state.techPriorities, (id) => {
            if (state.techPriorities.includes(id)) {
              state.techPriorities = state.techPriorities.filter((x) => x !== id);
            } else {
              state.techPriorities = [...state.techPriorities, id];
            }
            render();
          }),
        ]),
        el('div', { className: 'gd-field-group' }, [
          el('label', { className: 'gd-field-label', for: 'gd-brief-refs' }, [
            el('span', { text: 'Сайты, которые нравятся визуально или по структуре' }),
            el('span', { className: 'gd-field-hint', text: 'опционально' }),
          ]),
          refsInput,
        ]),
      );
    } else if (state.step === 5) {
      const notesInput = el('textarea', {
        id: 'gd-brief-notes',
        className: 'gd-textarea',
        value: state.notes,
        placeholder: 'Например: не хочу публиковать цены на сайте, важно сохранить старые адреса страниц',
        onInput: (e) => {
          state.notes = e.target.value;
          updatePreviewAndMeta();
        },
      });
      formPane.append(
        el('div', { className: 'gd-field-group' }, [
          el('span', { className: 'gd-field-label', text: 'Ориентир по запуску' }),
          renderRadioList('gd-brief-timeline', BRIEF_CONFIG.timelines, state.timeline, (val) => {
            state.timeline = val;
            render();
          }),
        ]),
        el('div', { className: 'gd-field-group' }, [
          el('label', { className: 'gd-field-label', for: 'gd-brief-notes' }, [
            el('span', { text: 'Дополнительные комментарии или ограничения' }),
            el('span', { className: 'gd-field-hint', text: 'опционально' }),
          ]),
          notesInput,
        ]),
      );
    }

    const prevBtn = el('button', {
      type: 'button',
      className: 'gd-btn gd-btn-secondary',
      text: 'Назад',
      disabled: state.step === 1,
      onClick: () => {
        if (state.step > 1) {
          state.step -= 1;
          render();
        }
      },
    });
    const nextBtn = el('button', {
      type: 'button',
      className: 'gd-btn gd-btn-primary',
      text: state.step < BRIEF_CONFIG.totalSteps ? 'Далее' : 'Перейти к результату',
      onClick: () => {
        if (state.step < BRIEF_CONFIG.totalSteps) {
          state.step += 1;
          render();
        } else {
          previewPane.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      },
    });
    formPane.append(el('div', { className: 'gd-step-nav' }, [prevBtn, nextBtn]));
  }

  function render() {
    stepper.replaceChildren();
    BRIEF_CONFIG.steps.forEach((step) => {
      const isActive = state.step === step.id;
      const btn = el(
        'button',
        {
          type: 'button',
          className: `gd-step-tab${isActive ? ' is-active' : ''}`,
          'aria-current': isActive ? 'step' : undefined,
          onClick: () => {
            state.step = step.id;
            render();
          },
        },
        [
          el('span', { className: 'gd-step-tab-num', text: `0${step.id}` }),
          el('span', { className: 'gd-step-tab-label', text: step.shortLabel }),
        ],
      );
      stepper.append(btn);
    });

    renderStepContent();
    updatePreviewAndMeta();
  }

  render();
}

/* ============================================================================
 * 2. SITE READINESS DIAGNOSTIC UI
 * ========================================================================== */

function mountReadinessTool(root) {
  let state = loadState(
    STORAGE_KEYS.readiness,
    normalizeReadinessState,
    createInitialReadinessState,
  );

  const sheet = el('div', { className: 'gd-tool-sheet' });
  const topbar = el('div', { className: 'gd-tool-topbar' });
  const metaText = el('div', { className: 'gd-tool-meta', 'aria-live': 'polite' });
  topbar.append(metaText);

  const scenarioBar = el('div', {
    className: 'gd-segment-bar',
    role: 'radiogroup',
    'aria-label': 'Сценарий проверки',
  });
  const blocksWrap = el('div', { className: 'gd-block-list' });
  const resultWrap = el('div');

  const urls = getToolUrls();
  const softCta = el('div', { className: 'gd-soft-cta' }, [
    el('p', {
      text: 'Если не хочется разбираться со списком самостоятельно — можно прислать ссылку на ваш сайт через страницу контактов, обсудим, что лучше доработать, а что оставить как есть.',
    }),
    el('div', { className: 'gd-soft-links' }, [
      el('a', { href: urls.contactsUrl, text: 'Перейти в контакты' }),
      el('a', { href: urls.portfolioUrl, text: 'Портфолио' }),
      el('a', { href: urls.redesignUrl, text: 'Редизайн без потери SEO' }),
      el('a', { href: urls.update2027Url, text: 'Что обновить на сайте в 2027' }),
      el('a', { href: urls.siteReadyUrl, text: 'Сайт готов. Что дальше?' }),
    ]),
  ]);

  sheet.append(topbar, scenarioBar, blocksWrap, resultWrap, softCta);
  root.replaceChildren(sheet);

  const answerChoices = [
    { id: 'yes', label: 'Да', tone: 'good' },
    { id: 'partial', label: 'Частично', tone: 'warn' },
    { id: 'no', label: 'Нет', tone: 'bad' },
  ];

  function render() {
    saveState(STORAGE_KEYS.readiness, state);
    const res = evaluateReadiness(state);

    metaText.replaceChildren(
      el('strong', { text: `Отмечено: ${res.answeredCount} из ${res.totalCount}` }),
      el('span', { className: 'gd-tool-meta-sep', text: '·', 'aria-hidden': 'true' }),
      el('span', { text: `Индекс готовности: ${res.percent}%` }),
    );

    scenarioBar.replaceChildren();
    READINESS_SCENARIOS.forEach((sc) => {
      const active = state.scenario === sc.id;
      scenarioBar.append(
        el('button', {
          type: 'button',
          role: 'radio',
          'aria-checked': String(active),
          className: `gd-segment-btn${active ? ' is-active' : ''}`,
          text: sc.fullLabel,
          onClick: () => {
            state.scenario = sc.id;
            render();
          },
        }),
      );
    });

    blocksWrap.replaceChildren();
    READINESS_BLOCKS.forEach((block, blockIdx) => {
      const blockRes = res.blocks[blockIdx];
      const section = el('section', { className: 'gd-block' });
      section.append(
        el('div', { className: 'gd-block-head' }, [
          el('h3', { className: 'gd-block-title', text: block.title }),
          el('span', {
            className: 'gd-block-stat',
            text: `${blockRes.percent}% · отмечено ${blockRes.answered} из ${blockRes.total}`,
          }),
        ]),
      );

      block.items.forEach((item) => {
        const current = state.answers[item.id] || '';
        const triGroup = el('div', {
          className: 'gd-tri-group',
          role: 'group',
          'aria-label': item.text,
        });
        answerChoices.forEach((choice) => {
          const isActive = current === choice.id;
          triGroup.append(
            el('button', {
              type: 'button',
              className: `gd-tri-btn${isActive ? ' is-active' : ''}`,
              'data-tone': choice.tone,
              'aria-pressed': String(isActive),
              text: choice.label,
              onClick: () => {
                if (state.answers[item.id] === choice.id) {
                  delete state.answers[item.id];
                } else {
                  state.answers[item.id] = choice.id;
                }
                render();
              },
            }),
          );
        });

        const textCol = el('div', { className: 'gd-check-text' }, [
          item.critical ? el('span', { className: 'gd-crit-label', text: 'Критический пункт' }) : null,
          el('p', { className: 'gd-check-desc', text: item.text }),
        ]);

        section.append(
          el('div', { className: 'gd-check-item' }, [
            el('div', { className: 'gd-check-row' }, [textCol, triGroup]),
          ]),
        );
      });

      blocksWrap.append(section);
    });

    // Result panel
    const liveStatus = el('span', { className: 'gd-live-status', 'aria-live': 'polite' });
    const resultBox = el('section', { className: 'gd-result-box', 'aria-live': 'polite' });

    const scoreTone = res.level === 'low' ? ' is-low' : res.level === 'high' ? ' is-high' : '';
    resultBox.append(
      el('div', { className: 'gd-result-header' }, [
        el('div', {}, [
          el('h3', { className: `gd-verdict-title${scoreTone}`, text: `${res.scenario.planTitle}: ${res.verdictTitle}` }),
          el('p', { className: 'gd-verdict-text', text: res.verdictText }),
        ]),
        el('div', { className: 'gd-score-big', text: `${res.percent}%` }),
      ]),
    );

    const barsWrap = el('div', { className: 'gd-bars' });
    res.blocks.forEach((b) => {
      const tone = b.percent <= 45 ? ' is-low' : b.percent >= 76 ? ' is-high' : ' is-medium';
      const track = el('div', { className: 'gd-progress-track' }, [
        el('div', { className: `gd-progress-fill${tone}`, style: `width:${b.percent}%` }),
      ]);
      barsWrap.append(
        el('div', { className: 'gd-bar-row' }, [
          el('div', { className: 'gd-bar-head' }, [
            el('span', { text: b.title }),
            el('span', { text: `${b.percent}%` }),
          ]),
          track,
        ]),
      );
    });
    resultBox.append(barsWrap);

    if (res.plan.firstPriority.length) {
      resultBox.append(
        el('div', { className: 'gd-plan-group' }, [
          el('h4', { className: 'gd-plan-heading is-critical', text: 'Сделать в первую очередь' }),
          el(
            'ul',
            { className: 'gd-plan-list' },
            res.plan.firstPriority.map((item) => el('li', { text: item.text })),
          ),
        ]),
      );
    }
    if (res.plan.nextWeek.length) {
      resultBox.append(
        el('div', { className: 'gd-plan-group' }, [
          el('h4', { className: 'gd-plan-heading', text: 'Закрыть в ближайшую неделю' }),
          el(
            'ul',
            { className: 'gd-plan-list' },
            res.plan.nextWeek.map((item) => el('li', { text: item.text })),
          ),
        ]),
      );
    }
    if (res.plan.verifyLater.length) {
      resultBox.append(
        el('div', { className: 'gd-plan-group' }, [
          el('h4', { className: 'gd-plan-heading', text: 'Проверить и уточнить' }),
          el(
            'ul',
            { className: 'gd-plan-list' },
            res.plan.verifyLater.map((item) => el('li', { text: item.text })),
          ),
        ]),
      );
    }

    const copyBtn = createCopyButton('Скопировать план действий', () => buildReadinessText(state), liveStatus);
    const downloadBtn = el('button', {
      type: 'button',
      className: 'gd-btn gd-btn-secondary',
      text: 'Скачать .txt',
      disabled: res.answeredCount === 0,
      onClick: () => downloadTextFile('plan-gotovnosti-sajta.txt', buildReadinessText(state)),
    });
    copyBtn.disabled = res.answeredCount === 0;
    const resetBtn = el('button', {
      type: 'button',
      className: 'gd-btn gd-btn-ghost',
      text: 'Сбросить ответы',
      onClick: () => {
        clearState(STORAGE_KEYS.readiness);
        state = createInitialReadinessState();
        render();
      },
    });
    resultBox.append(el('div', { className: 'gd-actions' }, [copyBtn, downloadBtn, resetBtn]), liveStatus);
    resultWrap.replaceChildren(resultBox);
  }

  render();
}

/* ============================================================================
 * 3. AI-SITE CHECKER UI
 * ========================================================================== */

function mountAiCheckerTool(root) {
  let state = loadState(
    STORAGE_KEYS.aiChecker,
    normalizeAiCheckerState,
    createInitialAiCheckerState,
  );
  const openHints = new Set();

  const sheet = el('div', { className: 'gd-tool-sheet' });
  const topbar = el('div', { className: 'gd-tool-topbar' });
  const metaText = el('div', { className: 'gd-tool-meta', 'aria-live': 'polite' });
  topbar.append(metaText);

  const blocksWrap = el('div', { className: 'gd-block-list' });
  const resultWrap = el('div');

  const urls = getToolUrls();
  const softCta = el('div', { className: 'gd-soft-cta' }, [
    el('p', {
      text: 'Если прототип из нейросети нужно перенести на российский хостинг, подключить заявки или пересобрать в удобный рабочий сайт — пришлите ссылку через страницу контактов, разберём, что можно сохранить, а что лучше переделать.',
    }),
    el('div', { className: 'gd-soft-links' }, [
      el('a', { href: urls.contactsUrl, text: 'Контакты' }),
      el('a', { href: urls.aiVisibilityUrl, text: 'Почему сайт от нейросети не виден в Яндексе' }),
      el('a', { href: urls.aiLeadsUrl, text: 'Сайт из нейросети без заявок' }),
      el('a', { href: urls.vibecodingUrl, text: 'Вайбкодинг vs разработка на заказ' }),
    ]),
  ]);

  sheet.append(topbar, blocksWrap, resultWrap, softCta);
  root.replaceChildren(sheet);

  const choices = [
    { id: 'ok', label: 'Всё в порядке', tone: 'good' },
    { id: 'issue', label: 'Есть проблема', tone: 'bad' },
    { id: 'unchecked', label: 'Не проверял', tone: 'warn' },
  ];

  function render() {
    saveState(STORAGE_KEYS.aiChecker, state);
    const res = evaluateAiChecker(state);

    metaText.replaceChildren(
      el('strong', { text: `Проверено: ${res.answeredCount} из ${res.totalCount}` }),
      el('span', { className: 'gd-tool-meta-sep', text: '·', 'aria-hidden': 'true' }),
      el('span', { text: `Проблем: ${res.issueCount}` }),
      el('span', { className: 'gd-tool-meta-sep', text: '·', 'aria-hidden': 'true' }),
      el('span', { text: `Нужно проверить: ${res.uncheckedCount}` }),
    );

    blocksWrap.replaceChildren();
    AI_CHECKER_BLOCKS.forEach((block) => {
      const section = el('section', { className: 'gd-block' });
      section.append(
        el('div', { className: 'gd-block-head' }, [
          el('h3', { className: 'gd-block-title', text: block.title }),
          el('span', {
            className: 'gd-block-stat',
            text: `${block.items.length} ${pluralRu(block.items.length, 'пункт', 'пункта', 'пунктов')}`,
          }),
        ]),
      );

      block.items.forEach((item) => {
        const current = state.answers[item.id] || '';
        const hintOpen = openHints.has(item.id);

        const triGroup = el('div', {
          className: 'gd-tri-group',
          role: 'group',
          'aria-label': item.title,
        });
        choices.forEach((choice) => {
          const isActive = current === choice.id;
          triGroup.append(
            el('button', {
              type: 'button',
              className: `gd-tri-btn${isActive ? ' is-active' : ''}`,
              'data-tone': choice.tone,
              'aria-pressed': String(isActive),
              text: choice.label,
              onClick: () => {
                if (state.answers[item.id] === choice.id) {
                  delete state.answers[item.id];
                } else {
                  state.answers[item.id] = choice.id;
                }
                render();
              },
            }),
          );
        });

        const hintId = `gd-hint-${item.id}`;
        const hintBtn = el('button', {
          type: 'button',
          className: 'gd-hint-toggle',
          'aria-expanded': String(hintOpen),
          'aria-controls': hintId,
          text: hintOpen ? 'Скрыть подсказку проверки' : 'Как проверить за 1 минуту',
          onClick: () => {
            if (openHints.has(item.id)) openHints.delete(item.id);
            else openHints.add(item.id);
            render();
          },
        });

        const textCol = el('div', { className: 'gd-check-text' }, [
          item.critical ? el('span', { className: 'gd-crit-label', text: 'Критический риск' }) : null,
          el('span', { className: 'gd-check-title', text: item.title }),
          el('p', { className: 'gd-check-desc', text: item.text }),
          hintBtn,
          hintOpen ? el('div', { id: hintId, className: 'gd-hint-box', text: item.hint }) : null,
        ]);

        section.append(
          el('div', { className: 'gd-check-item' }, [
            el('div', { className: 'gd-check-row' }, [textCol, triGroup]),
          ]),
        );
      });

      blocksWrap.append(section);
    });

    // Result panel
    const liveStatus = el('span', { className: 'gd-live-status', 'aria-live': 'polite' });
    const resultBox = el('section', { className: 'gd-result-box', 'aria-live': 'polite' });

    const counters = el('div', { className: 'gd-counters' }, [
      el('div', { className: 'gd-counter' }, [
        el('span', { className: 'gd-counter-val is-good', text: String(res.okCount) }),
        el('span', { className: 'gd-counter-label', text: 'В порядке' }),
      ]),
      el('div', { className: 'gd-counter' }, [
        el('span', { className: 'gd-counter-val is-bad', text: String(res.issueCount) }),
        el('span', { className: 'gd-counter-label', text: 'Найдены проблемы' }),
      ]),
      el('div', { className: 'gd-counter' }, [
        el('span', { className: 'gd-counter-val', text: String(res.uncheckedCount) }),
        el('span', { className: 'gd-counter-label', text: 'Нужно проверить' }),
      ]),
    ]);

    const guidanceTone =
      res.guidanceLevel === 'rebuild' ? ' is-low' : res.guidanceLevel === 'ready' ? ' is-high' : '';
    resultBox.append(
      counters,
      el('div', {}, [
        el('h3', { className: `gd-verdict-title${guidanceTone}`, text: res.guidanceTitle }),
        el('p', { className: 'gd-verdict-text', text: res.guidanceText }),
      ]),
    );

    if (res.issues.length) {
      resultBox.append(
        el('div', { className: 'gd-plan-group' }, [
          el('h4', { className: 'gd-plan-heading is-critical', text: 'Исправить до запуска трафика' }),
          el(
            'ul',
            { className: 'gd-plan-list' },
            res.issues.map((item) =>
              el('li', {}, [
                el('strong', { text: `${item.title}: ` }),
                document.createTextNode(item.text),
              ]),
            ),
          ),
        ]),
      );
    }

    if (res.unchecked.length) {
      resultBox.append(
        el('div', { className: 'gd-plan-group' }, [
          el('h4', { className: 'gd-plan-heading', text: 'Проверить самостоятельно' }),
          el(
            'ul',
            { className: 'gd-plan-list' },
            res.unchecked.map((item) =>
              el('li', {}, [
                el('strong', { text: item.title }),
                el('span', { className: 'gd-plan-hint', text: `Как проверить: ${item.hint}` }),
              ]),
            ),
          ),
        ]),
      );
    }

    const copyBtn = createCopyButton('Скопировать отчёт', () => buildAiCheckerText(state), liveStatus);
    const downloadBtn = el('button', {
      type: 'button',
      className: 'gd-btn gd-btn-secondary',
      text: 'Скачать .txt',
      disabled: res.answeredCount === 0,
      onClick: () => downloadTextFile('proverka-ii-sajta.txt', buildAiCheckerText(state)),
    });
    copyBtn.disabled = res.answeredCount === 0;
    const resetBtn = el('button', {
      type: 'button',
      className: 'gd-btn gd-btn-ghost',
      text: 'Сбросить',
      onClick: () => {
        clearState(STORAGE_KEYS.aiChecker);
        state = createInitialAiCheckerState();
        openHints.clear();
        render();
      },
    });

    resultBox.append(el('div', { className: 'gd-actions' }, [copyBtn, downloadBtn, resetBtn]), liveStatus);
    resultWrap.replaceChildren(resultBox);
  }

  render();
}

/* ============================================================================
 * 4. 152-FZ DYNAMIC CHECKLIST UI
 * ========================================================================== */

function mountFz152Tool(root) {
  let state = loadState(STORAGE_KEYS.fz152, normalizeFz152State, createInitialFz152State);

  const sheet = el('div', { className: 'gd-tool-sheet' });
  const disclaimerTop = el('div', { className: 'gd-disclaimer', role: 'note' }, [
    el('strong', { text: 'Важно: ' }),
    document.createTextNode(FZ152_DISCLAIMER),
  ]);

  const topbar = el('div', { className: 'gd-tool-topbar' });
  const metaText = el('div', { className: 'gd-tool-meta', 'aria-live': 'polite' });
  topbar.append(metaText);

  const configWrap = el('div', { className: 'gd-block-list' });
  const checklistWrap = el('div');

  const urls = getToolUrls();
  const softCta = el('div', { className: 'gd-soft-cta' }, [
    el('p', {
      text: 'При разработке и переносе сайтов я сразу закладываю базовую техническую гигиену: локальные шрифты, формы с раздельными чекбоксами, хостинг в РФ и чистую структуру под документы вашего юриста. Посмотреть примеры работ можно в портфолио, а обсудить перенос или очистку действующего сайта — через страницу контактов.',
    }),
    el('div', { className: 'gd-soft-links' }, [
      el('a', { href: urls.portfolioUrl, text: 'Портфолио' }),
      el('a', { href: urls.contactsUrl, text: 'Контакты' }),
      el('a', { href: urls.priceUrl, text: 'Условия работы' }),
    ]),
  ]);

  sheet.append(disclaimerTop, topbar, configWrap, checklistWrap, softCta);
  root.replaceChildren(sheet);

  function render() {
    saveState(STORAGE_KEYS.fz152, state);
    const res = buildFz152Checklist(state);

    metaText.replaceChildren(
      el('strong', { text: `Выполнено ${res.doneCount} из ${res.totalCount}` }),
      el('span', { className: 'gd-tool-meta-sep', text: '·', 'aria-hidden': 'true' }),
      el('span', { text: `Статус: ${res.ownerStatusLabel}` }),
      el('span', { className: 'gd-tool-meta-sep', text: '·', 'aria-hidden': 'true' }),
      el('span', { text: 'Обработка локально в браузере' }),
    );

    // Step 1: Configurator
    configWrap.replaceChildren();
    const statusBar = el('div', {
      className: 'gd-segment-bar',
      role: 'radiogroup',
      'aria-label': 'Статус владельца сайта',
    });
    FZ152_OWNER_STATUSES.forEach((st) => {
      const active = state.ownerStatus === st.id;
      statusBar.append(
        el('button', {
          type: 'button',
          role: 'radio',
          'aria-checked': String(active),
          className: `gd-segment-btn${active ? ' is-active' : ''}`,
          text: st.label,
          onClick: () => {
            state.ownerStatus = st.id;
            render();
          },
        }),
      );
    });

    const featuresWrap = el('div', { className: 'gd-options' });
    FZ152_FEATURES.forEach((feat) => {
      const checked = state.features.includes(feat.id);
      const input = el('input', {
        type: 'checkbox',
        value: feat.id,
        checked,
        onChange: () => {
          if (state.features.includes(feat.id)) {
            state.features = state.features.filter((f) => f !== feat.id);
          } else {
            state.features = [...state.features, feat.id];
          }
          render();
        },
      });
      featuresWrap.append(
        el('label', { className: `gd-option${checked ? ' is-checked' : ''}` }, [
          input,
          el('span', { text: feat.label }),
        ]),
      );
    });

    configWrap.append(
      el('section', { className: 'gd-block' }, [
        el('div', { className: 'gd-block-head' }, [
          el('h3', { className: 'gd-block-title', text: 'Шаг 1. Что есть на вашем сайте' }),
          el('span', { className: 'gd-block-stat', text: 'Личные данные вводить не нужно' }),
        ]),
        el('div', { className: 'gd-field-group' }, [
          el('span', { className: 'gd-field-label', text: 'Ваш статус владельца сайта' }),
          statusBar,
        ]),
        el('div', { className: 'gd-field-group' }, [
          el('span', { className: 'gd-field-label', text: 'Отметьте элементы, которые есть на сайте' }),
          featuresWrap,
        ]),
      ]),
    );

    // Step 2: Dynamic checklist
    const liveStatus = el('span', { className: 'gd-live-status', 'aria-live': 'polite' });
    const resultBox = el('section', { className: 'gd-result-box', 'aria-live': 'polite' });

    const tone = res.percent >= 80 ? ' is-high' : res.percent >= 40 ? ' is-medium' : ' is-low';
    resultBox.append(
      el('div', { className: 'gd-result-header' }, [
        el('div', {}, [
          el('h3', {
            className: 'gd-verdict-title',
            text: `Шаг 2. Персональный контрольный список (${res.totalCount} ${pluralRu(res.totalCount, 'пункт', 'пункта', 'пунктов')})`,
          }),
          el('p', {
            className: 'gd-verdict-text',
            text: 'Отмечайте выполненные пункты — список обновляется автоматически по выбранным параметрам выше.',
          }),
        ]),
        el('div', { className: 'gd-score-big', text: `${res.doneCount}/${res.totalCount}` }),
      ]),
      el('div', { className: 'gd-progress-track' }, [
        el('div', { className: `gd-progress-fill${tone}`, style: `width:${res.percent}%` }),
      ]),
    );

    const listEl = el('div', { className: 'gd-fz-list' });
    res.items.forEach((item) => {
      const input = el('input', {
        type: 'checkbox',
        checked: item.completed,
        onChange: () => {
          state.done[item.id] = !item.completed;
          render();
        },
      });
      listEl.append(
        el('label', { className: `gd-fz-item${item.completed ? ' is-done' : ''}` }, [
          input,
          el('div', { className: 'gd-fz-body' }, [
            el('span', { className: 'gd-fz-group-kicker', text: item.group }),
            el('span', { className: 'gd-fz-title', text: item.title }),
            el('p', { className: 'gd-fz-desc', text: item.text }),
            item.note ? el('p', { className: 'gd-fz-note', text: item.note }) : null,
          ]),
        ]),
      );
    });
    resultBox.append(listEl);

    const copyBtn = createCopyButton('Скопировать чек-лист', () => buildFz152Text(state), liveStatus);
    const downloadBtn = el('button', {
      type: 'button',
      className: 'gd-btn gd-btn-secondary',
      text: 'Скачать .txt',
      onClick: () => downloadTextFile('chek-list-152fz-sajt.txt', buildFz152Text(state)),
    });
    const resetBtn = el('button', {
      type: 'button',
      className: 'gd-btn gd-btn-ghost',
      text: 'Сбросить',
      onClick: () => {
        clearState(STORAGE_KEYS.fz152);
        state = createInitialFz152State();
        render();
      },
    });

    resultBox.append(
      el('div', { className: 'gd-actions' }, [copyBtn, downloadBtn, resetBtn]),
      liveStatus,
      el('div', { className: 'gd-disclaimer', role: 'note', style: 'margin:0' }, [
        el('strong', { text: 'Справочный дисклеймер: ' }),
        document.createTextNode(FZ152_DISCLAIMER),
      ]),
    );

    checklistWrap.replaceChildren(resultBox);
  }

  render();
}

/* ============================================================================
 * TOOL 5: Калькулятор окупаемости сайта
 * ========================================================================== */

function mountRoiTool(mount) {
  const urls = getToolUrls();
  let state = loadState(STORAGE_KEYS.roi, normalizeRoiState, createInitialRoiState);

  const sheet = el('div', { className: 'gd-tool-sheet' });
  const topbar = el('div', { className: 'gd-tool-topbar' });
  const modeBar = el('div', { className: 'gd-segment-bar', role: 'radiogroup', 'aria-label': 'Режим расчёта окупаемости' });
  const modeHint = el('p', { className: 'gd-roi-mode-hint' });
  const presetsWrap = el('div', { className: 'gd-roi-presets' });
  const grid = el('div', { className: 'gd-roi-grid' });
  const inputsCol = el('div', { className: 'gd-roi-inputs' });
  const resultsCol = el('div', { className: 'gd-roi-results' });
  const detailsWrap = el('div', { className: 'gd-roi-details' });
  const liveStatus = el('div', { className: 'gd-live-status', role: 'status', 'aria-live': 'polite' });

  const softCta = el('div', { className: 'gd-soft-cta' }, [
    el('p', {
      text: 'Если экономика сходится и вы планируете запуск или редизайн, соберите короткий бриф за 5 минут или напишите — подскажу, на какой формат сайта имеет смысл опираться под вашу задачу.',
    }),
    el('div', { className: 'gd-soft-links' }, [
      el('a', { href: urls.briefUrl, text: 'Собрать бриф за 5 минут' }),
      el('a', { href: urls.priceUrl, text: 'Как устроена стоимость работы' }),
      el('a', { href: urls.contactsUrl, text: 'Обсудить задачу' }),
    ]),
  ]);

  grid.append(inputsCol, resultsCol);
  sheet.append(
    topbar,
    el('div', { className: 'gd-disclaimer', role: 'note' }, [
      el('strong', { text: 'Условный пример для расчёта: ' }),
      document.createTextNode(ROI_DISCLAIMER),
    ]),
    modeBar,
    modeHint,
    presetsWrap,
    grid,
    detailsWrap,
    softCta,
  );
  mount.replaceChildren(sheet);

  const inputRefs = new Map();

  function setFieldValue(key, rawValue) {
    const num = Number(String(rawValue).replace(',', '.'));
    if (!Number.isFinite(num)) return;
    state = normalizeRoiState({ ...state, presetId: '', [key]: num });
    saveState(STORAGE_KEYS.roi, state);
    syncControlsFromState(key);
    renderPresets();
    renderResults();
  }

  function syncControlsFromState(skipNumberKey = '') {
    inputRefs.forEach(({ numberEl, rangeEl, sliderMax }, key) => {
      const val = state[key];
      if (key !== skipNumberKey && numberEl) {
        numberEl.value = String(val);
      }
      if (rangeEl) {
        rangeEl.value = String(Math.min(sliderMax, val));
      }
    });
  }

  function buildNumericField({ key, label, hint, unit, min, sliderMax, step, max }) {
    const inputId = `gd-roi-${key}`;
    const numInput = el('input', {
      id: inputId,
      type: 'number',
      'data-roi-key': key,
      className: 'gd-input gd-roi-num-input',
      min: String(min),
      max: String(max),
      step: String(step),
      value: String(state[key]),
      onInput: (e) => {
        if (e.target.value === '') return;
        setFieldValue(key, e.target.value);
      },
      onBlur: (e) => {
        const cleaned = normalizeRoiState({ ...state, [key]: e.target.value });
        state = { ...cleaned, presetId: state.presetId };
        e.target.value = String(state[key]);
        saveState(STORAGE_KEYS.roi, state);
        syncControlsFromState();
        renderResults();
      },
    });

    const rangeInput = el('input', {
      type: 'range',
      className: 'gd-roi-range',
      min: String(min),
      max: String(sliderMax),
      step: String(step),
      value: String(Math.min(sliderMax, state[key])),
      'aria-label': `${label} (ползунок)`,
      onInput: (e) => {
        setFieldValue(key, e.target.value);
      },
    });

    inputRefs.set(key, { numberEl: numInput, rangeEl: rangeInput, sliderMax });

    return el('div', { className: 'gd-roi-field' }, [
      el('div', { className: 'gd-roi-field-top' }, [
        el('div', { className: 'gd-roi-field-copy' }, [
          el('label', { className: 'gd-field-label', for: inputId, text: label }),
          hint ? el('span', { className: 'gd-field-hint', text: hint }) : null,
        ]),
        el('div', { className: 'gd-roi-num-wrap' }, [
          numInput,
          el('span', { className: 'gd-roi-unit', text: unit }),
        ]),
      ]),
      rangeInput,
    ]);
  }

  function renderTopbar() {
    const activeMode = ROI_MODES.find((m) => m.id === state.mode) || ROI_MODES[0];
    topbar.replaceChildren(
      el('div', { className: 'gd-tool-meta' }, [
        el('strong', { text: activeMode.label }),
        el('span', { className: 'gd-tool-meta-sep', text: '·' }),
        el('span', { text: 'Расчёт локально в браузере' }),
      ]),
      el('div', { className: 'gd-tool-meta' }, [
        el('span', { text: 'Без регистрации и передачи данных' }),
      ]),
    );
  }

  function renderModeBar() {
    modeBar.replaceChildren();
    ROI_MODES.forEach((mode) => {
      const isActive = state.mode === mode.id;
      modeBar.append(
        el('button', {
          type: 'button',
          role: 'radio',
          'data-roi-mode': mode.id,
          'aria-checked': String(isActive),
          className: `gd-segment-btn${isActive ? ' is-active' : ''}`,
          text: mode.label,
          onClick: () => {
            if (state.mode === mode.id) return;
            state = normalizeRoiState({ ...state, mode: mode.id });
            saveState(STORAGE_KEYS.roi, state);
            renderAll();
          },
        }),
      );
    });
    const active = ROI_MODES.find((m) => m.id === state.mode) || ROI_MODES[0];
    modeHint.textContent = active.hint;
  }

  function renderPresets() {
    presetsWrap.replaceChildren(
      el('span', { className: 'gd-roi-presets-label', text: 'Условные примеры для быстрого старта:' }),
      el(
        'div',
        { className: 'gd-roi-preset-list' },
        ROI_PRESETS.map((preset) => {
          const isActive = state.presetId === preset.id;
          return el('button', {
            type: 'button',
            className: `gd-roi-preset-btn${isActive ? ' is-active' : ''}`,
            'aria-pressed': String(isActive),
            text: preset.label,
            onClick: () => {
              state = normalizeRoiState({
                ...state,
                presetId: preset.id,
                ...preset.values,
              });
              saveState(STORAGE_KEYS.roi, state);
              syncControlsFromState();
              renderPresets();
              renderResults();
            },
          });
        }),
      ),
    );
  }

  function renderInputs() {
    inputRefs.clear();
    const isRedesign = state.mode === 'redesign';

    const group1 = el('section', { className: 'gd-roi-group' }, [
      el('h3', { className: 'gd-block-title', text: '1. Инвестиции и ежемесячные расходы' }),
      buildNumericField({
        key: 'siteCost',
        label: isRedesign ? 'Бюджет на редизайн сайта' : 'Бюджет на создание сайта',
        hint: 'Единовременные вложения (дизайн, разработка, запуск)',
        unit: '₽',
        min: 0,
        sliderMax: 1000000,
        max: 50000000,
        step: 5000,
      }),
      buildNumericField({
        key: 'monthlyCost',
        label: 'Расходы на рекламу и поддержку',
        hint: 'Рекламный бюджет, SEO, хостинг и сервис в месяц',
        unit: '₽/мес',
        min: 0,
        sliderMax: 300000,
        max: 20000000,
        step: 1000,
      }),
    ]);

    const group2Fields = [
      buildNumericField({
        key: 'visitors',
        label: 'Посетителей сайта в месяц',
        hint: 'Целевой трафик из поиска, рекламы, карт или соцсетей',
        unit: 'чел.',
        min: 0,
        sliderMax: 15000,
        max: 10000000,
        step: 50,
      }),
      buildNumericField({
        key: 'siteCr',
        label: isRedesign ? 'Текущая конверсия сайта в заявку' : 'Конверсия сайта в заявку или заказ',
        hint: isRedesign ? 'Сколько процентов посетителей оставляют заявку сейчас' : 'Обычно 1–5% в услугах и каталогах',
        unit: '%',
        min: 0,
        sliderMax: 15,
        max: 50,
        step: 0.1,
      }),
    ];

    if (isRedesign) {
      group2Fields.push(
        buildNumericField({
          key: 'targetSiteCr',
          label: 'Ожидаемая конверсия после редизайна',
          hint: 'Реалистичный прирост — обычно +0,5…2 п.п. за счёт структуры и скорости',
          unit: '%',
          min: 0,
          sliderMax: 15,
          max: 50,
          step: 0.1,
        }),
      );
    }

    group2Fields.push(
      buildNumericField({
        key: 'salesCr',
        label: 'Конверсия из заявки в оплату',
        hint: 'Какая доля обращений доходит до сделки',
        unit: '%',
        min: 0,
        sliderMax: 100,
        max: 100,
        step: 1,
      }),
    );

    const group2 = el('section', { className: 'gd-roi-group' }, [
      el('h3', { className: 'gd-block-title', text: '2. Трафик и воронка продаж' }),
      ...group2Fields,
    ]);

    const group3 = el('section', { className: 'gd-roi-group' }, [
      el('h3', { className: 'gd-block-title', text: '3. Средний чек и маржинальность' }),
      buildNumericField({
        key: 'avgCheck',
        label: 'Средний чек одной сделки',
        hint: 'Сумма выручки с одного клиента за первый заказ',
        unit: '₽',
        min: 0,
        sliderMax: 300000,
        max: 50000000,
        step: 500,
      }),
      buildNumericField({
        key: 'margin',
        label: 'Маржинальность бизнеса',
        hint: 'Доля валовой прибыли после себестоимости (без учёта сайта и рекламы)',
        unit: '%',
        min: 1,
        sliderMax: 100,
        max: 100,
        step: 1,
      }),
    ]);

    inputsCol.replaceChildren(group1, group2, group3);
  }

  function renderResults() {
    const res = evaluateRoi(state);
    const isRedesign = res.mode === 'redesign';

    const verdictToneClass =
      res.verdictLevel === 'unprofitable'
        ? ' is-low'
        : res.verdictLevel === 'fast'
          ? ' is-high'
          : '';

    const kpiItems = [
      {
        label: isRedesign ? 'Прирост прибыли / мес.' : 'Чистая прибыль / мес.',
        value: formatRub(res.monthlyGain),
        tone: res.monthlyGain > 0 ? 'good' : 'bad',
        wide: false,
      },
      {
        label: res.roi12m !== null ? 'ROI за 12 месяцев' : 'Сделок на бюджет сайта',
        value:
          res.roi12m !== null
            ? `${res.roi12m > 0 ? '+' : ''}${res.roi12m}%`
            : `${res.clientsToCoverSite}`,
        tone: res.roi12m !== null ? (res.roi12m >= 0 ? 'good' : 'bad') : '',
        wide: false,
      },
      {
        label: 'Финансовый итог за 12 месяцев (с учётом бюджета сайта)',
        value: formatRub(res.annualNetAfterSite),
        tone: res.annualNetAfterSite >= 0 ? 'good' : 'bad',
        wide: true,
      },
    ];

    const kpiStrip = el(
      'div',
      { className: 'gd-counters gd-roi-kpis' },
      kpiItems.map((item) =>
        el('div', { className: `gd-counter${item.wide ? ' gd-roi-kpi-wide' : ''}` }, [
          el('span', {
            className: `gd-counter-val gd-roi-kpi-val${item.tone === 'good' ? ' is-good' : item.tone === 'bad' ? ' is-bad' : ''}`,
            text: item.value,
          }),
          el('span', { className: 'gd-counter-label', text: item.label }),
        ]),
      ),
    );

    // Compact monthly funnel summary inside sticky panel
    const funnelItems = isRedesign
      ? [
          {
            label: 'Прирост заявок / мес.',
            value: `${res.delta.leads >= 0 ? '+' : ''}${formatRoiNum(res.delta.leads)}`,
          },
          {
            label: 'Прирост клиентов / мес.',
            value: `${res.delta.clients >= 0 ? '+' : ''}${formatRoiNum(res.delta.clients)}`,
          },
          {
            label: 'Выручка после редизайна',
            value: formatRub(res.projected.revenue),
          },
          {
            label: 'Новая цена заявки (CPL)',
            value: res.projected.cpl !== null ? formatRub(res.projected.cpl) : '—',
          },
        ]
      : [
          { label: 'Заявок в месяц', value: formatRoiNum(res.projected.leads) },
          { label: 'Клиентов в месяц', value: formatRoiNum(res.projected.clients) },
          { label: 'Выручка в месяц', value: formatRub(res.projected.revenue) },
          {
            label: 'Цена заявки (CPL)',
            value: res.projected.cpl !== null ? formatRub(res.projected.cpl) : '—',
          },
        ];

    const funnelBlock = el('div', { className: 'gd-roi-funnel' }, [
      el('h4', {
        className: 'gd-plan-heading',
        text: isRedesign ? 'Эффект редизайна за 1 месяц' : 'Экономика воронки за 1 месяц',
      }),
      el(
        'dl',
        { className: 'gd-roi-funnel-grid' },
        funnelItems.map((item) =>
          el('div', { className: 'gd-roi-funnel-cell' }, [
            el('dt', { text: item.label }),
            el('dd', { text: item.value }),
          ]),
        ),
      ),
    ]);

    // Full-width Было / Стало comparison table (shown below grid in redesign mode)
    let compareBlock = null;
    if (isRedesign) {
      const rows = [
        {
          name: 'Заявки в месяц',
          before: formatRoiNum(res.current.leads),
          after: formatRoiNum(res.projected.leads),
          diff: `${res.delta.leads >= 0 ? '+' : ''}${formatRoiNum(res.delta.leads)}`,
        },
        {
          name: 'Клиенты в месяц',
          before: formatRoiNum(res.current.clients),
          after: formatRoiNum(res.projected.clients),
          diff: `${res.delta.clients >= 0 ? '+' : ''}${formatRoiNum(res.delta.clients)}`,
        },
        {
          name: 'Цена заявки (CPL)',
          before: res.current.cpl !== null ? formatRub(res.current.cpl) : '—',
          after: res.projected.cpl !== null ? formatRub(res.projected.cpl) : '—',
          diff:
            res.current.cpl !== null && res.projected.cpl !== null
              ? formatRub(res.projected.cpl - res.current.cpl)
              : '—',
        },
        {
          name: 'Чистая прибыль / мес.',
          before: formatRub(res.current.netMonthlyProfit),
          after: formatRub(res.projected.netMonthlyProfit),
          diff: `${res.delta.netMonthlyProfit >= 0 ? '+' : ''}${formatRub(res.delta.netMonthlyProfit)}`,
        },
      ];

      compareBlock = el('div', { className: 'gd-roi-table-wrap' }, [
        el('h4', { className: 'gd-plan-heading', text: 'Сравнение «Было / Стало» при том же трафике' }),
        el('table', { className: 'gd-roi-table' }, [
          el('thead', {}, [
            el('tr', {}, [
              el('th', { scope: 'col', text: 'Показатель' }),
              el('th', { scope: 'col', text: 'Было' }),
              el('th', { scope: 'col', text: 'Стало' }),
              el('th', { scope: 'col', text: 'Разница' }),
            ]),
          ]),
          el(
            'tbody',
            {},
            rows.map((r) =>
              el('tr', {}, [
                el('th', { scope: 'row', text: r.name }),
                el('td', { text: r.before }),
                el('td', { text: r.after }),
                el('td', { className: 'gd-roi-diff-cell', text: r.diff }),
              ]),
            ),
          ),
        ]),
      ]);
    }

    // 12-month cumulative payback bar chart (full width)
    const maxAbs = Math.max(
      1,
      ...res.timeline.map((pt) => Math.abs(pt.cumulative)),
    );
    const chartSummary =
      res.breakEvenMonth !== null
        ? `Выход в плюс на ${res.breakEvenMonth}-м месяце`
        : res.monthlyGain > 0
          ? 'Выход в плюс — позже 12-го месяца'
          : 'При текущих цифрах баланс остаётся в минусе';

    const chartBlock = el('div', { className: 'gd-roi-chart-block' }, [
      el('div', { className: 'gd-roi-chart-head' }, [
        el('h4', { className: 'gd-plan-heading', text: 'Накопительный баланс по месяцам (1–12)' }),
        el('span', { className: 'gd-roi-chart-note', text: chartSummary }),
      ]),
      el(
        'div',
        { className: 'gd-roi-bars', role: 'list', 'aria-label': 'Накопительный финансовый результат за 12 месяцев' },
        res.timeline.map((pt) => {
          const pct = Math.max(6, Math.round((Math.abs(pt.cumulative) / maxAbs) * 100));
          const isPos = pt.cumulative >= 0;
          return el(
            'div',
            {
              className: `gd-roi-bar-col${pt.isBreakEven ? ' is-breakeven' : ''}`,
              role: 'listitem',
              title: `Месяц ${pt.month}: ${formatRub(pt.cumulative)}`,
            },
            [
              el('div', { className: 'gd-roi-bar-pos-slot' }, [
                isPos
                  ? el('div', {
                      className: 'gd-roi-bar-fill is-pos',
                      style: `height:${pct}%`,
                    })
                  : null,
              ]),
              el('div', { className: 'gd-roi-bar-axis' }),
              el('div', { className: 'gd-roi-bar-neg-slot' }, [
                !isPos
                  ? el('div', {
                      className: 'gd-roi-bar-fill is-neg',
                      style: `height:${pct}%`,
                    })
                  : null,
              ]),
              el('span', { className: 'gd-roi-bar-month', text: `${pt.month}` }),
            ],
          );
        }),
      ),
      el('div', { className: 'gd-roi-chart-legend' }, [
        el('span', { text: `1-й месяц: ${formatRub(res.timeline[0].cumulative)}` }),
        el('span', { text: `12-й месяц: ${formatRub(res.timeline[11].cumulative)}` }),
      ]),
    ]);

    // 3 sensitivity scenarios table (full width)
    const scenariosBlock = el('div', { className: 'gd-roi-table-wrap' }, [
      el('h4', { className: 'gd-plan-heading', text: 'Проверка запаса прочности (3 сценария)' }),
      el('table', { className: 'gd-roi-table' }, [
        el('thead', {}, [
          el('tr', {}, [
            el('th', { scope: 'col', text: 'Сценарий' }),
            el('th', { scope: 'col', text: 'Заявок / мес.' }),
            el('th', { scope: 'col', text: 'Окупаемость' }),
            el('th', { scope: 'col', text: 'Итог за 12 мес.' }),
          ]),
        ]),
        el(
          'tbody',
          {},
          res.scenarios.map((sc) =>
            el('tr', { className: sc.id === 'base' ? 'is-base-row' : '' }, [
              el('th', { scope: 'row', text: sc.label }),
              el('td', { text: formatRoiNum(sc.leads) }),
              el('td', { text: formatPaybackLabel(sc.paybackMonths) }),
              el('td', { text: formatRub(sc.annualNetAfterSite) }),
            ]),
          ),
        ),
      ]),
    ]);

    const copyBtn = createCopyButton('Скопировать расчёт', () => buildRoiText(state), liveStatus);
    const downloadBtn = el('button', {
      type: 'button',
      className: 'gd-btn gd-btn-secondary',
      text: 'Скачать .txt',
      onClick: () => downloadTextFile('raschet-okupaemosti-sajta.txt', buildRoiText(state)),
    });
    const resetBtn = el('button', {
      type: 'button',
      className: 'gd-btn gd-btn-ghost',
      text: 'Сбросить пример',
      onClick: () => {
        clearState(STORAGE_KEYS.roi);
        state = createInitialRoiState();
        liveStatus.textContent = '';
        renderAll();
      },
    });

    const resultBox = el('div', { className: 'gd-result-box gd-roi-result-box' }, [
      el('div', { className: 'gd-result-header' }, [
        el('div', {}, [
          el('span', { className: 'gd-roi-kicker', text: 'Срок окупаемости вложений' }),
          el('div', { className: `gd-score-big${verdictToneClass}`, text: formatPaybackLabel(res.paybackMonths) }),
        ]),
      ]),
      el('div', {}, [
        el('h3', { className: `gd-verdict-title${verdictToneClass}`, text: res.verdictTitle }),
        el('p', { className: 'gd-verdict-text', text: res.verdictText }),
      ]),
      kpiStrip,
      funnelBlock,
      el('div', { className: 'gd-actions' }, [copyBtn, downloadBtn, resetBtn]),
      liveStatus,
    ]);

    resultsCol.replaceChildren(resultBox);
    detailsWrap.replaceChildren(...[compareBlock, chartBlock, scenariosBlock].filter(Boolean));
  }

  function renderAll() {
    renderTopbar();
    renderModeBar();
    renderPresets();
    renderInputs();
    renderResults();
  }

  renderAll();
}

/* ============================================================================
 * Scrollspy for article TOC & mount dispatcher
 * ========================================================================== */

function initToolToc() {
  const toc = document.getElementById('tool-toc');
  if (!toc || !('IntersectionObserver' in window)) return;
  const links = [...toc.querySelectorAll('a[href^="#"]')];
  const targets = links
    .map((link) => document.getElementById(link.getAttribute('href').slice(1)))
    .filter(Boolean);
  if (!targets.length) return;

  const observer = new IntersectionObserver(
    (entries) => {
      const visible = entries.find((entry) => entry.isIntersecting);
      if (!visible) return;
      const id = visible.target.id;
      links.forEach((link) => {
        link.classList.toggle('is-active', link.getAttribute('href') === `#${id}`);
      });
    },
    { rootMargin: '-15% 0px -70% 0px', threshold: 0 },
  );
  targets.forEach((t) => observer.observe(t));
}

function initTools() {
  const mounts = document.querySelectorAll('[data-gd-tool]');
  mounts.forEach((node) => {
    const type = node.getAttribute('data-gd-tool');
    if (type === 'brief') mountBriefTool(node);
    else if (type === 'readiness') mountReadinessTool(node);
    else if (type === 'ai-checker') mountAiCheckerTool(node);
    else if (type === '152fz') mountFz152Tool(node);
    else if (type === 'roi') mountRoiTool(node);
  });
  initToolToc();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initTools, { once: true });
} else {
  initTools();
}
})();
