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
  let verdictText = [
    firstPriority.length && 'Сначала устраните критические проблемы.',
    nextWeek.length && 'На ближайшую неделю запланируйте доработки по списку ниже.',
    verifyLater.length && 'Уточните, что осталось сделать по пунктам с ответом «Частично».',
  ].filter(Boolean).join(' ') || 'По вашим ответам все пункты выполнены. Периодически проверяйте работу форм.';

  if (answeredCount === 0) {
    level = 'empty';
    verdictTitle = 'Отметьте пункты, чтобы увидеть результат';
    verdictText =
      'Ответьте на вопросы в пяти разделах. По вашим ответам появится план действий.';
  } else if (answeredCount < READINESS_ITEMS.length) {
    verdictTitle = 'Промежуточный результат';
    verdictText = 'Пока учтены только набранные баллы. Ответьте на оставшиеся вопросы для итоговой оценки.';
  } else if (percent <= 45 || criticalNoCount >= 2) {
    level = 'low';
    verdictTitle = 'Есть критические пробелы.';
  } else if (percent >= 76 && criticalNoCount === 0) {
    level = 'high';
    verdictTitle = 'Хорошая готовность.';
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
    'Отметьте состояние сайта по каждому пункту. Подсказки помогут провести проверку.';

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
    } else if (answeredCount < AI_CHECKER_ITEMS.length || unchecked.length) {
      guidanceLevel = 'partial';
      guidanceTitle = 'Проверка не завершена';
      guidanceText = answeredCount < AI_CHECKER_ITEMS.length
        ? 'Пройдите оставшиеся пункты, чтобы оценить готовность сайта.'
        : 'Проверьте пункты с ответом «Не проверял» и уточните их статус.';
    } else {
      guidanceLevel = 'ready';
      guidanceTitle = 'Проект близок к запуску';
      guidanceText =
        issues.length ? 'Исправьте найденные проблемы и повторите проверку.' : 'По вашим ответам проблем не обнаружено.';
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
    `Отмечено пунктов: ${res.answeredCount} из ${res.totalCount}`,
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
  'Цифры в примерах условные. Прогноз зависит от трафика, конверсии и расходов.';

const ROI_MODES = [
  {
    id: 'new',
    label: 'Новый сайт',
    hint: 'Укажите свои цифры или выберите пример. Расчёт обновится сразу.',
  },
  {
    id: 'redesign',
    label: 'Редизайн',
    hint: 'Считаем, когда прирост прибыли окупит редизайн. Трафик и ежемесячные расходы остаются прежними.',
  },
];

const ROI_PRESETS = [
  {
    id: 'local_services',
    label: 'Местные услуги',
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
    label: 'Услуги B2B',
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
    label: 'Розничный магазин',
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

// Site conversion has one decimal place, sales and margin are whole percentages.
// Subtract costs before dividing to preserve small gains near break-even.
const ROI_PROFIT_SCALE = 1000 * 100 * 100;

function computeRoiFunnel({ visitors, siteCr, salesCr, avgCheck, margin, monthlyCost }) {
  const leadUnits = visitors * Math.round(siteCr * 10);
  const leads = leadUnits / 1000;
  const clients = leadUnits * salesCr / 100000;
  const revenue = clients * avgCheck;
  const profitPerClient = avgCheck * margin / 100;
  const grossUnits = leadUnits * salesCr * avgCheck * margin;
  const profitUnits = grossUnits - monthlyCost * ROI_PROFIT_SCALE;
  return {
    leads,
    clients,
    revenue,
    profitPerClient,
    grossProfit: grossUnits / ROI_PROFIT_SCALE,
    profitUnits,
    netMonthlyProfit: profitUnits / ROI_PROFIT_SCALE,
    cpl: leads > 0 ? monthlyCost / leads : null,
    cac: clients > 0 ? monthlyCost / clients : null,
  };
}

function roiGain(mode, current, projected) {
  return mode === 'redesign'
    ? (projected.profitUnits - current.profitUnits) / ROI_PROFIT_SCALE
    : current.netMonthlyProfit;
}

function calcPaybackMetrics(siteCost, monthlyGain) {
  let paybackMonths = null;
  if (siteCost <= 0) {
    paybackMonths = 0;
  } else if (monthlyGain > 0) {
    paybackMonths = siteCost / monthlyGain;
  }
  const annualNetAfterSite = monthlyGain * 12 - siteCost;
  const roi12m = siteCost > 0 ? Math.round((annualNetAfterSite / siteCost) * 100) : null;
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

  const monthlyGain = roiGain(s.mode, current, projected);

  const { paybackMonths, annualNetAfterSite, roi12m } = calcPaybackMetrics(s.siteCost, monthlyGain);

  let verdictText;
  if (s.siteCost === 0) {
    verdictText = 'Укажите стоимость проекта, чтобы рассчитать срок окупаемости и ROI.';
  } else if (monthlyGain <= 0) {
    verdictText = s.mode === 'redesign'
      ? 'При такой конверсии редизайн не увеличивает прибыль.'
      : 'Валовая прибыль не превышает расходы на рекламу и поддержку.';
  } else {
    verdictText = s.mode === 'redesign'
      ? 'Срок рассчитан по дополнительной прибыли от редизайна.'
      : 'Из прибыли вычтены расходы на рекламу и поддержку.';
  }

  let breakEvenMonth = null;
  const timeline = [];
  for (let m = 1; m <= 12; m += 1) {
    const cumulative = monthlyGain * m - s.siteCost;
    const isBreakEven = s.siteCost > 0 && breakEvenMonth === null && cumulative >= 0 && monthlyGain > 0;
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
    const gain = roiGain(s.mode, curF, projF);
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
      leads: projected.leads - current.leads,
      clients: projected.clients - current.clients,
      revenue: projected.revenue - current.revenue,
      grossProfit: projected.grossProfit - current.grossProfit,
      netMonthlyProfit: roiGain('redesign', current, projected),
    },
    monthlyGain,
    paybackMonths,
    annualNetAfterSite,
    roi12m,
    breakEvenMonth,
    timeline,
    scenarios,
    verdictText,
  };
}

function formatRub(amount) {
  if (amount && Math.abs(amount) < 1) {
    const value = Math.abs(amount) < 0.01 ? '< 0,01' : formatRoiNum(Math.abs(amount), 2);
    return `${amount < 0 ? '−' : ''}${value}\u00A0₽`;
  }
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
  if (paybackMonths === 0) return 'Нет вложений';
  if (paybackMonths < 0.1) return '< 0,1\u00A0мес.';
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
    `- Вывод: ${res.verdictText}`,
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

function createToolStorage(key) {
  const notice = el('div', { className: 'gd-live-status gd-storage-warning', role: 'status' });

  function warn(message) {
    if (notice.textContent !== message) notice.textContent = message;
  }

  function load(normalize, initial) {
    try {
      const raw = window.localStorage.getItem(key);
      if (raw === null) return initial();
      const saved = JSON.parse(raw);
      if (saved && typeof saved === 'object' && !Array.isArray(saved)) return normalize(saved);
    } catch {
      // Storage may be blocked or the saved JSON may be damaged.
    }
    warn('Не удалось прочитать сохранённые данные. Можно начать заново.');
    return initial();
  }

  function persist(state) {
    try {
      if (state === null) window.localStorage.removeItem(key);
      else window.localStorage.setItem(key, JSON.stringify(state));
      warn('');
      return true;
    } catch {
      warn(state === null
        ? 'Не удалось удалить данные из браузера. После перезагрузки прежние ответы могут вернуться.'
        : 'Изменения не сохранены. Скопируйте или скачайте результат перед уходом со страницы.');
      return false;
    }
  }

  return { notice, load, save: persist, clear: () => persist(null) };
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
  ta.className = 'ym-disable-keys ym-hide-content';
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

function toolLink(href, text) {
  const contact = href === getToolUrls().contactsUrl;
  return el('a', {
    href, text,
    'data-project-contact': contact ? '' : undefined,
    'aria-haspopup': contact ? 'dialog' : undefined,
    'aria-controls': contact ? 'project-contact' : undefined,
  });
}

function createToolPanel(root, storage, { metric, action, filename, getText, onReset, links, note }) {
  const status = el('div', { className: 'gd-live-status', role: 'status' });
  const copy = createCopyButton(action, getText, status);
  const download = el('button', {
    type: 'button',
    className: 'gd-btn gd-btn-secondary',
    text: 'Скачать .txt',
    onClick: () => downloadTextFile(filename, getText()),
  });
  const reset = el('button', {
    type: 'button',
    className: 'gd-tool-reset',
    text: 'Сбросить',
    onClick: () => {
      status.textContent = '';
      onReset();
    },
  });

  const toolbar = el('div', { className: 'gd-tool-toolbar' }, [reset]);
  const form = el('div', { className: 'gd-tool-form' });
  const value = el('div', { className: 'gd-tool-value' });
  const progress = el('div', { className: 'gd-progress-fill' });
  const summary = el('div', { className: 'gd-tool-summary' });
  const report = el('div', { className: 'gd-tool-report', tabindex: '-1' }, [
    el('div', { className: 'gd-progress-track', 'aria-hidden': 'true' }, [progress]),
    summary,
    el('div', { className: 'gd-actions' }, [copy, download]),
    status,
    storage.notice,
  ]);
  const details = el('div', { className: 'gd-tool-details' });
  const sheet = el('div', { className: 'gd-tool-sheet gd-guide' }, [
    toolbar,
    el('div', { className: 'gd-tool-grid' }, [
      form,
      el('div', { className: 'gd-tool-results' }, [
        el('div', { className: 'gd-tool-headline', role: 'status', 'aria-atomic': 'true' }, [
          el('span', { text: metric }), value,
        ]),
        report,
      ]),
    ]),
    details,
    el('p', { className: 'gd-tool-note', text: note || 'Ответы обрабатываются только в этом браузере.' }),
    el('div', { className: 'gd-soft-links' }, links.map(([href, text]) => toolLink(href, text))),
  ]);
  root.replaceChildren(sheet);

  function update(text, percent, canExport = true) {
    if (value.textContent !== text) value.textContent = text;
    progress.style.width = `${percent}%`;
    copy.disabled = download.disabled = !canExport;
  }
  return { toolbar, form, summary, report, details, update };
}

function toolSegments(label, options, select) {
  const buttons = options.map(({ id, label }) => el('button', {
    type: 'button',
    className: 'gd-segment-btn',
    text: label,
    onClick: () => select(id),
  }));
  return {
    bar: el('div', { className: 'gd-segment-bar', role: 'group', 'aria-label': label }, buttons),
    update(value) {
      buttons.forEach((button, i) => {
        const active = options[i].id === value;
        button.classList.toggle('is-active', active);
        button.setAttribute('aria-pressed', String(active));
      });
    },
  };
}

function showToolSection(node) {
  node.focus({ preventScroll: true });
  node.scrollIntoView({ block: 'start' });
}

function toolHeading(number, text) {
  return el('h3', { className: 'gd-block-title', tabindex: '-1' }, [
    el('span', { className: 'gd-section-number', text: String(number).padStart(2, '0') }),
    document.createTextNode(text),
  ]);
}

function toolOption(input, text) {
  return el('label', { className: 'gd-option' }, [input, el('span', { text })]);
}

function mountBriefTool(root) {
  const storage = createToolStorage(STORAGE_KEYS.brief);
  let state = storage.load(normalizeBriefState, createInitialBriefState);
  const urls = getToolUrls();
  const panel = createToolPanel(root, storage, {
    metric: 'Заполнено разделов',
    action: 'Скопировать бриф',
    filename: 'brief-sajt.txt',
    getText: () => buildBriefText(state),
    onReset: () => {
      storage.clear();
      state = createInitialBriefState();
      renderStep();
    },
    links: [[urls.contactsUrl, 'Обсудить проект'], [urls.portfolioUrl, 'Посмотреть работы']],
  });
  const { totalSteps, steps, maxGoals } = BRIEF_CONFIG;
  const tabs = steps.map((step) => el('button', {
    type: 'button',
    className: 'gd-step-tab',
    'aria-label': `Шаг ${step.id}. ${step.shortLabel}`,
    onClick: () => goToStep(step.id),
  }, [
    el('span', { className: 'gd-step-tab-num', text: String(step.id).padStart(2, '0') }),
    el('span', { className: 'gd-step-tab-label', text: step.shortLabel }),
  ]));
  panel.toolbar.prepend(el('nav', { className: 'gd-stepper', 'aria-label': 'Шаги брифа' }, tabs));
  const preview = el('pre', { className: 'gd-preview-pre', tabindex: '0' });
  panel.summary.append(el('strong', { text: 'Текст брифа' }), preview);

  function updatePreview() {
    const filled = countBriefFilledSteps(state);
    const text = buildBriefText(state);
    panel.update(`${filled} из ${totalSteps}`, filled / totalSteps * 100, Boolean(text));
    preview.textContent = text || 'Выберите задачу или заполните любое поле. Здесь появится текст, который можно отправить разработчику.';
    preview.classList.toggle('is-empty', !text);
  }

  function change() {
    storage.save(state);
    updatePreview();
  }

  function goToStep(step) {
    state.step = step;
    storage.save(state);
    renderStep();
    showToolSection(panel.form.querySelector('h3'));
  }

  function textField(key, label, placeholder, multiline = false) {
    return el('label', { className: 'gd-field-group' }, [
      el('span', { className: 'gd-field-label', text: label }),
      el(multiline ? 'textarea' : 'input', {
        id: `gd-brief-${key}`,
        type: multiline ? undefined : 'text',
        className: multiline ? 'gd-textarea' : 'gd-input',
        value: state[key],
        placeholder,
        onInput: (event) => {
          state[key] = event.target.value;
          change();
        },
      }),
    ]);
  }

  function options(key, label, items, afterChange) {
    const multiple = Array.isArray(state[key]);
    const limit = key === 'goals';
    const note = el('p', { className: 'gd-field-hint', role: 'status' });
    const inputs = items.map(({ id }) => el('input', {
      type: multiple ? 'checkbox' : 'radio',
      name: multiple ? undefined : `gd-brief-${key}`,
      value: id,
      checked: multiple ? state[key].includes(id) : state[key] === id,
      onChange: (event) => {
        if (limit) {
          state.goals = toggleBriefGoal(state.goals, id).goals;
          syncLimit();
        } else if (multiple) {
          state[key] = event.target.checked ? [...state[key], id] : state[key].filter((v) => v !== id);
        } else {
          state[key] = id;
        }
        if (afterChange) afterChange();
        change();
      },
    }));
    function syncLimit() {
      const full = state.goals.length >= maxGoals;
      inputs.forEach((input) => {
        input.checked = state.goals.includes(input.value);
        input.disabled = full && !input.checked;
      });
      note.textContent = full ? 'Снимите одну отметку, чтобы выбрать другую цель.' : `Выберите до ${maxGoals} целей.`;
    }
    if (limit) syncLimit();
    return el('fieldset', { className: 'gd-options' }, [
      el('legend', { className: 'gd-field-label', text: label }),
      limit ? note : null,
      ...inputs.map((input, i) => toolOption(input, items[i].label)),
    ]);
  }

  function renderStep() {
    tabs.forEach((tab, i) => {
      const active = state.step === i + 1;
      tab.setAttribute('aria-current', active ? 'step' : 'false');
      tab.classList.toggle('is-active', active);
    });
    const { form } = panel;
    const step = steps[state.step - 1];
    form.replaceChildren(toolHeading(step.id, step.title.replace(/^Шаг \d+\. /, '')));
    if (state.step === 1) {
      const city = textField('city', 'Город', 'Например, Казань');
      const updateCity = () => { city.hidden = state.geography !== 'local'; };
      updateCity();
      form.append(
        textField('business', 'Чем вы занимаетесь', 'Например, ремонт квартир'),
        options('task', 'Что нужно сделать', BRIEF_CONFIG.tasks),
        options('geography', 'География работы', BRIEF_CONFIG.geographies, updateCity),
        city,
      );
    } else if (state.step === 2) {
      form.append(
        options('goals', 'Что должен делать сайт', BRIEF_CONFIG.goals),
        textField('audience', 'Кто ваш клиент', 'Например, владельцы квартир'),
      );
    } else if (state.step === 3) {
      form.append(
        options('assets', 'Что уже готово', BRIEF_CONFIG.assets),
        textField('currentUrl', 'Текущий сайт или прототип', 'Ссылка на сайт или макет'),
      );
    } else if (state.step === 4) {
      form.append(
        options('sections', 'Какие разделы нужны', BRIEF_CONFIG.sections),
        options('techPriorities', 'Что важно учесть технически', BRIEF_CONFIG.techPriorities),
        textField('references', 'Примеры сайтов', 'Ссылки и пара слов о том, что нравится', true),
      );
    } else {
      form.append(
        options('timeline', 'Когда планируете запуск', BRIEF_CONFIG.timelines),
        textField('notes', 'Пожелания и ограничения', 'Например, сохранить адреса страниц', true),
      );
    }

    const last = state.step === totalSteps;
    form.append(el('div', { className: 'gd-step-nav' }, [
      el('button', {
        type: 'button', className: 'gd-btn gd-btn-secondary', text: 'Назад',
        disabled: state.step === 1, onClick: () => goToStep(state.step - 1),
      }),
      el('button', {
        type: 'button', className: 'gd-btn gd-btn-primary', text: last ? 'К брифу' : 'Далее',
        onClick: () => last ? showToolSection(panel.report) : goToStep(state.step + 1),
      }),
    ]));
    updatePreview();
  }
  renderStep();
}

function reportGroup(panel) {
  const title = el('summary');
  const content = el('div', { className: 'gd-tool-content' });
  const group = el('details', {}, [title, content]);
  panel.details.append(group);
  return (label, children) => {
    group.hidden = !children.length;
    title.textContent = label;
    content.replaceChildren(...children);
  };
}

function planList(items, describe) {
  if (!items.length) return [];
  return [el('ul', { className: 'gd-plan-list' }, items.map((item) => el('li', {}, describe(item))))];
}

function mountReadinessTool(root) {
  const urls = getToolUrls();
  mountDiagnostic(root, {
    key: STORAGE_KEYS.readiness,
    normalize: normalizeReadinessState,
    initial: createInitialReadinessState,
    evaluate: evaluateReadiness,
    exportText: buildReadinessText,
    blocks: READINESS_BLOCKS,
    choices: [['yes', 'Да'], ['partial', 'Частично'], ['no', 'Нет']],
    metric: 'Индекс готовности',
    action: 'Скопировать план',
    filename: 'plan-gotovnosti-sajta.txt',
    links: [[urls.contactsUrl, 'Обсудить проект'], [urls.portfolioUrl, 'Портфолио']],
    articles: [
      [urls.redesignUrl, 'Редизайн без потери SEO'],
      [urls.update2027Url, 'Что обновить на сайте в 2027'],
      [urls.siteReadyUrl, 'Сайт готов. Что дальше?'],
    ],
    setup(panel, select) {
      const scenario = toolSegments('Сценарий проверки', [
        { id: 'existing', label: 'Действующий сайт' }, { id: 'launch', label: 'Перед запуском' },
      ], select);
      panel.toolbar.prepend(scenario.bar);
      const priority = reportGroup(panel);
      const next = reportGroup(panel);
      const verify = reportGroup(panel);
      const breakdown = reportGroup(panel);
      return (res) => {
        scenario.update(res.scenario.id);
        panel.update(`${res.percent}%`, res.percent, res.answeredCount > 0);
        panel.summary.replaceChildren(
          el('span', { className: 'gd-field-hint', text: `${res.scenario.planTitle} · ${res.answeredCount} из ${res.totalCount}` }),
          el('strong', { text: res.verdictTitle }),
          el('p', { text: res.verdictText }),
        );
        const { firstPriority, nextWeek, verifyLater } = res.plan;
        const describe = (item) => item.text;
        priority(`В первую очередь · ${firstPriority.length}`, planList(firstPriority, describe));
        next(`На ближайшую неделю · ${nextWeek.length}`, planList(nextWeek, describe));
        verify(`Нужно уточнить · ${verifyLater.length}`, planList(verifyLater, describe));
        breakdown('Готовность по разделам', res.blocks.map((block) =>
          el('div', { className: 'gd-bar-row' }, [
            el('div', { className: 'gd-bar-head' }, [
              el('span', { text: block.title }), el('strong', { text: `${block.percent}%` }),
            ]),
            el('div', { className: 'gd-progress-track' }, [
              el('div', { className: 'gd-progress-fill', style: `width:${block.percent}%` }),
            ]),
          ]),
        ));
      };
    },
  });
}

function mountAiCheckerTool(root) {
  const urls = getToolUrls();
  mountDiagnostic(root, {
    key: STORAGE_KEYS.aiChecker,
    normalize: normalizeAiCheckerState,
    initial: createInitialAiCheckerState,
    evaluate: evaluateAiChecker,
    exportText: buildAiCheckerText,
    blocks: AI_CHECKER_BLOCKS,
    choices: [['ok', 'В порядке'], ['issue', 'Проблема'], ['unchecked', 'Не проверял']],
    metric: 'Отмечено пунктов',
    action: 'Скопировать отчёт',
    filename: 'proverka-ii-sajta.txt',
    links: [[urls.contactsUrl, 'Обсудить проект']],
    articles: [
      [urls.aiVisibilityUrl, 'Почему сайт от нейросети не виден в Яндексе'],
      [urls.aiLeadsUrl, 'Сайт из нейросети без заявок'],
      [urls.vibecodingUrl, 'Вайбкодинг и разработка на заказ'],
    ],
    setup(panel) {
      panel.toolbar.prepend(el('strong', { text: 'Проверка сайта из нейросети' }));
      const issues = reportGroup(panel);
      const unchecked = reportGroup(panel);
      return (res) => {
        panel.update(`${res.answeredCount} из ${res.totalCount}`, res.answeredCount / res.totalCount * 100, res.answeredCount > 0);
        const metrics = [
          ['В порядке', res.okCount], ['Есть проблемы', res.issueCount], ['Нужно проверить', res.uncheckedCount],
        ];
        panel.summary.replaceChildren(
          el('strong', { text: res.guidanceTitle }),
          el('p', { text: res.guidanceText }),
          el('dl', { className: 'gd-tool-metrics' }, metrics.map(([label, count]) =>
            el('div', {}, [el('dt', { text: label }), el('dd', { text: count })]),
          )),
        );
        issues(`Исправить до запуска рекламы · ${res.issueCount}`, planList(res.issues, (item) => [
          el('strong', { text: item.title }), el('span', { className: 'gd-plan-hint', text: item.text }),
        ]));
        unchecked(`Проверить самостоятельно · ${res.uncheckedCount}`, planList(res.unchecked, (item) => [
          el('strong', { text: item.title }), el('span', { className: 'gd-plan-hint', text: item.hint }),
        ]));
      };
    },
  });
}

function mountDiagnostic(root, config) {
  const storage = createToolStorage(config.key);
  let state = storage.load(config.normalize, config.initial);
  const panel = createToolPanel(root, storage, {
    ...config,
    getText: () => config.exportText(state),
    onReset: () => {
      state = config.initial();
      storage.clear();
      panel.details.querySelectorAll('details').forEach((group) => { group.open = false; });
      buildBlocks();
      refresh();
    },
  });
  const updateReport = config.setup(panel, (scenario) => {
    state.scenario = scenario;
    change();
  });
  const jumpToPlan = el('button', {
    type: 'button',
    className: 'gd-tool-link',
    onClick: () => {
      const first = [...panel.details.querySelectorAll('details')].find((group) => !group.hidden);
      first.open = true;
      showToolSection(first.querySelector('summary'));
    },
  });
  panel.report.insertBefore(jumpToPlan, panel.report.querySelector('.gd-actions'));
  function refresh() {
    const result = config.evaluate(state);
    updateReport(result);
    const count = result.plan
      ? result.plan.firstPriority.length + result.plan.nextWeek.length + result.plan.verifyLater.length
      : result.issueCount + result.uncheckedCount;
    jumpToPlan.hidden = !count;
    jumpToPlan.textContent = `Что сделать · ${count} ${pluralRu(count, 'пункт', 'пункта', 'пунктов')}`;
  }
  reportGroup(panel)('Статьи по теме', [
    el('div', { className: 'gd-related-links' }, config.articles.map(([href, text]) => el('a', { href, text }))),
  ]);

  function change() {
    storage.save(state);
    refresh();
  }

  function question(item, updateCount) {
    const group = el('div', { className: 'gd-tri-group', role: 'group', 'aria-label': item.title || item.text });
    const buttons = config.choices.map(([id, label]) => el('button', {
      type: 'button',
      className: 'gd-tri-btn',
      'data-answer': id,
      text: label,
      onClick: () => {
        if (state.answers[item.id] === id) delete state.answers[item.id];
        else state.answers[item.id] = id;
        syncButtons();
        updateCount();
        change();
      },
    }));
    function syncButtons() {
      buttons.forEach((button, i) => {
        button.setAttribute('aria-pressed', String(state.answers[item.id] === config.choices[i][0]));
      });
    }
    syncButtons();
    group.append(...buttons);
    return el('div', { className: 'gd-check-item' }, [
      item.critical ? el('span', { className: 'gd-crit-label', text: 'Критический пункт' }) : null,
      item.title ? el('strong', { text: item.title }) : null,
      el('p', { text: item.text }),
      item.hint ? el('details', { className: 'gd-hint' }, [
        el('summary', { text: 'Как проверить' }), el('p', { text: item.hint }),
      ]) : null,
      group,
    ]);
  }

  function buildBlocks() {
    let foundIncomplete = false;
    const groups = config.blocks.map((block, index) => {
      const stat = el('span', { className: 'gd-block-stat' });
      function updateCount() {
        const answered = block.items.filter((item) => state.answers[item.id]).length;
        stat.textContent = `${answered}/${block.items.length}`;
        return answered;
      }
      const answered = updateCount();
      const group = el('details', { className: 'gd-block' }, [
        el('summary', {}, [
          el('span', { className: 'gd-section-number', text: String(index + 1).padStart(2, '0') }),
          el('span', { text: block.title.replace(/^Блок \d+\. /, '') }),
          stat,
        ]),
        ...block.items.map((item) => question(item, updateCount)),
        el('button', {
          type: 'button', className: 'gd-btn gd-btn-secondary',
          text: index === config.blocks.length - 1 ? 'К результатам' : 'Следующий раздел',
          onClick: () => {
            const next = groups[index + 1];
            if (!next) return showToolSection(panel.report);
            group.open = false;
            next.open = true;
            showToolSection(next.querySelector('summary'));
          },
        }),
      ]);
      if (!foundIncomplete && answered < block.items.length) {
        group.open = true;
        foundIncomplete = true;
      }
      return group;
    });
    panel.form.replaceChildren(...groups);
  }

  buildBlocks();
  refresh();
}

function mountFz152Tool(root) {
  const storage = createToolStorage(STORAGE_KEYS.fz152);
  let state = storage.load(normalizeFz152State, createInitialFz152State);
  const urls = getToolUrls();
  const panel = createToolPanel(root, storage, {
    metric: 'Выполнено пунктов',
    action: 'Скопировать чек-лист',
    filename: 'chek-list-152fz-sajt.txt',
    getText: () => buildFz152Text(state),
    onReset: () => {
      storage.clear();
      state = createInitialFz152State();
      renderConfig();
      renderList();
    },
    note: FZ152_DISCLAIMER,
    links: [[urls.portfolioUrl, 'Портфолио'], [urls.contactsUrl, 'Обсудить проект'], [urls.priceUrl, 'Условия работы']],
  });
  const status = toolSegments('Статус владельца сайта', FZ152_OWNER_STATUSES.map(({ id, label }) => ({
    id, label: id === 'npd' ? 'Самозанятый' : label,
  })), (id) => {
    state.ownerStatus = id;
    status.update(id);
    storage.save(state);
    renderList();
  });
  panel.toolbar.prepend(el('strong', { text: 'Владелец сайта' }), status.bar);
  const features = el('div', { className: 'gd-options' });
  const checks = toolHeading(2, 'Контрольный список');
  const list = el('div', { className: 'gd-fz-list' });
  panel.form.append(
    toolHeading(1, 'Что есть на сайте'),
    el('p', { className: 'gd-field-hint', text: 'Выберите функции сайта. Список проверок ниже обновится автоматически.' }),
    features,
    checks,
    el('p', { className: 'gd-field-hint', text: 'Отметьте выполненные пункты.' }),
    list,
  );

  function renderConfig() {
    status.update(state.ownerStatus);
    features.replaceChildren(...FZ152_FEATURES.map(({ id, label }) => toolOption(el('input', {
      type: 'checkbox', value: id, checked: state.features.includes(id),
      onChange: (event) => {
        state.features = event.target.checked ? [...state.features, id] : state.features.filter((v) => v !== id);
        storage.save(state);
        renderList();
      },
    }), label)));
  }

  function updateSummary(res) {
    panel.update(`${res.doneCount} из ${res.totalCount}`, res.percent);
    panel.summary.replaceChildren(
      el('strong', { text: res.ownerStatusLabel }),
      el('p', { text: res.doneCount === res.totalCount
        ? 'Вы отметили все пункты текущего списка.'
        : 'Проверьте настройки сайта и пройдите список. Можно сохранить его на любом этапе.' }),
      el('button', {
        type: 'button', className: 'gd-tool-link', text: 'К контрольному списку',
        onClick: () => showToolSection(checks),
      }),
    );
  }

  function renderList() {
    const res = buildFz152Checklist(state);
    list.replaceChildren();
    let lastGroup;
    res.items.forEach((item) => {
      if (item.group !== lastGroup) {
        list.append(el('h4', { className: 'gd-plan-heading', text: item.group }));
        lastGroup = item.group;
      }
      list.append(el('label', { className: 'gd-fz-item' }, [
        el('input', {
          type: 'checkbox', value: item.id, checked: item.completed,
          onChange: (event) => {
            state.done[item.id] = event.target.checked;
            storage.save(state);
            updateSummary(buildFz152Checklist(state));
          },
        }),
        el('span', { className: 'gd-fz-body' }, [
          el('strong', { text: item.title }),
          el('span', { text: item.text }),
          item.note ? el('span', { className: 'gd-field-hint', text: item.note }) : null,
        ]),
      ]));
    });
    updateSummary(res);
  }

  renderConfig();
  renderList();
}


/* ============================================================================
 * TOOL 5: Калькулятор окупаемости сайта
 * ========================================================================== */

function mountRoiTool(mount) {
  const urls = getToolUrls();
  const storage = createToolStorage(STORAGE_KEYS.roi);
  let state = storage.load(normalizeRoiState, createInitialRoiState);
  const inputRefs = new Map();
  const modeHint = el('p', { className: 'gd-roi-hint' });
  const modeButtons = ROI_MODES.map((mode) =>
    el('button', {
      type: 'button',
      className: 'gd-segment-btn',
      'data-roi-mode': mode.id,
      text: mode.label,
      onClick: () => {
        if (state.mode === mode.id) return;
        state.mode = mode.id;
        storage.save(state);
        renderAll();
      },
    }),
  );
  const presetSelect = el('select', {
    className: 'gd-roi-select',
    onChange: (e) => {
      const preset = ROI_PRESETS.find((p) => p.id === e.target.value);
      if (!preset) return;
      state = normalizeRoiState({ ...state, ...preset.values, presetId: preset.id });
      storage.save(state);
      syncControls();
      renderResults();
    },
  }, [
    el('option', { value: '', disabled: true, text: 'Свои данные' }),
    ...ROI_PRESETS.map((p) => el('option', { value: p.id, text: p.label })),
  ]);

  const inputsCol = el('div', { className: 'gd-roi-inputs' });
  const payback = el('div', { className: 'gd-roi-payback' });
  const summary = el('div', { className: 'gd-roi-summary' });
  const liveStatus = el('div', { className: 'gd-live-status', role: 'status' });
  const actions = el('div', { className: 'gd-actions' }, [
    createCopyButton('Скопировать расчёт', () => buildRoiText(state), liveStatus),
    el('button', {
      type: 'button',
      className: 'gd-btn gd-btn-secondary',
      text: 'Скачать .txt',
      onClick: () => downloadTextFile('raschet-okupaemosti-sajta.txt', buildRoiText(state)),
    }),
  ]);
  const reset = el('button', {
    type: 'button',
    className: 'gd-roi-reset',
    text: 'Сбросить',
    onClick: () => {
      storage.clear();
      state = createInitialRoiState();
      liveStatus.textContent = '';
      renderAll();
    },
  });

  function disclosure(title, build) {
    const content = el('div', { className: 'gd-roi-content' });
    const section = el('details', {}, [el('summary', { text: title }), content]);
    function update(res) {
      if (section.open) content.replaceChildren(build(res));
    }
    section.addEventListener('toggle', () => {
      if (section.open) update(evaluateRoi(state));
    });
    return { section, update };
  }

  const funnel = disclosure('Как складывается прибыль', buildFunnel);
  const chart = disclosure('Баланс по месяцам', buildChart);
  const scenarios = disclosure('Если заявок станет на 25% меньше или больше', buildScenarios);
  const details = [funnel, chart, scenarios];

  mount.replaceChildren(el('div', { className: 'gd-tool-sheet gd-roi' }, [
    el('div', { className: 'gd-roi-toolbar' }, [
      el('div', { className: 'gd-segment-bar', role: 'group', 'aria-label': 'Режим расчёта' }, modeButtons),
      el('label', { className: 'gd-roi-example' }, [document.createTextNode('Пример'), presetSelect]),
      reset,
    ]),
    modeHint,
    el('div', { className: 'gd-roi-grid' }, [
      inputsCol,
      el('div', { className: 'gd-roi-results' }, [
        el('div', { className: 'gd-roi-headline', role: 'status', 'aria-atomic': 'true' }, [
          el('span', { text: 'Срок окупаемости' }), payback,
        ]),
        el('div', { className: 'gd-roi-report' }, [summary, actions, liveStatus, storage.notice]),
      ]),
    ]),
    el('div', { className: 'gd-roi-details' }, details.map((d) => d.section)),
    el('p', { className: 'gd-roi-note', text: ROI_DISCLAIMER + ' Данные остаются в вашем браузере.' }),
    el('div', { className: 'gd-soft-links' }, [
      el('a', { href: urls.briefUrl, text: 'Собрать бриф' }),
      el('a', { href: urls.priceUrl, text: 'Стоимость работы' }),
      toolLink(urls.contactsUrl, 'Обсудить проект'),
    ]),
  ]));

  function syncField(key, source) {
    const { numberEl, rangeEl, sliderMax, step } = inputRefs.get(key);
    const value = state[key];
    if (source !== numberEl) numberEl.value = String(value);
    if (source !== rangeEl) {
      // Ручной ввод может выходить за обычную шкалу и шаг ползунка.
      rangeEl.max = String(Math.max(sliderMax, value));
      rangeEl.step = String(step > 1 && value % step ? 1 : step);
      rangeEl.value = String(value);
    }
    const progress = (value - rangeEl.min) / (rangeEl.max - rangeEl.min);
    rangeEl.style.setProperty('--progress', `${progress * 100}%`);
  }

  function syncControls() {
    presetSelect.value = state.presetId;
    inputRefs.forEach((_, key) => syncField(key));
  }

  function buildNumericField({ key, label, unit, min, sliderMax, step, max }) {
    const inputId = `gd-roi-${key}`;
    function onInput(e) {
      const source = e.target;
      if (source.value === '') return;
      state = normalizeRoiState({ ...state, presetId: '', [key]: source.value });
      presetSelect.value = '';
      syncField(key, source);
      storage.save(state);
      renderResults();
    }
    const numberEl = el('input', {
      id: inputId,
      type: 'number',
      'data-roi-key': key,
      'aria-label': `${label}, ${unit}`,
      className: 'gd-roi-num-input',
      inputmode: step < 1 ? 'decimal' : 'numeric',
      min, max,
      step: Math.min(step, 1),
      onInput,
      onBlur: () => syncField(key),
    });
    const rangeEl = el('input', {
      type: 'range',
      className: 'gd-roi-range',
      min,
      'aria-label': `${label}, ${unit} (ползунок)`,
      onInput,
    });
    inputRefs.set(key, { numberEl, rangeEl, sliderMax, step });
    return el('div', { className: 'gd-roi-field' }, [
      el('label', { for: inputId, text: label }),
      el('div', { className: 'gd-roi-num-wrap' }, [
        numberEl,
        el('span', { className: 'gd-roi-unit', text: unit }),
      ]),
      rangeEl,
    ]);
  }

  function renderInputs() {
    inputRefs.clear();
    const isRedesign = state.mode === 'redesign';

    const group1 = el('section', { className: 'gd-roi-group' }, [
      el('h3', { className: 'gd-block-title', text: 'Расходы' }),
      buildNumericField({
        key: 'siteCost',
        label: isRedesign ? 'Редизайн сайта' : 'Создание сайта',
        unit: '₽',
        min: 0,
        sliderMax: 1000000,
        max: 50000000,
        step: 5000,
      }),
      buildNumericField({
        key: 'monthlyCost',
        label: 'Реклама и поддержка в месяц',
        unit: '₽',
        min: 0,
        sliderMax: 300000,
        max: 20000000,
        step: 1000,
      }),
    ]);

    const group2Fields = [
      buildNumericField({
        key: 'visitors',
        label: 'Посетители в месяц',
        unit: 'чел.',
        min: 0,
        sliderMax: 15000,
        max: 10000000,
        step: 50,
      }),
      buildNumericField({
        key: 'siteCr',
        label: isRedesign ? 'Конверсия в заявку сейчас' : 'Конверсия в заявку',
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
          label: 'Конверсия после редизайна',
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
        label: 'Доля заявок с оплатой',
        unit: '%',
        min: 0,
        sliderMax: 100,
        max: 100,
        step: 1,
      }),
    );

    const group2 = el('section', { className: 'gd-roi-group' }, [
      el('h3', { className: 'gd-block-title', text: 'Трафик и конверсия' }),
      ...group2Fields,
    ]);

    const group3 = el('section', { className: 'gd-roi-group' }, [
      el('h3', { className: 'gd-block-title', text: 'Экономика заказа' }),
      buildNumericField({
        key: 'avgCheck',
        label: 'Средний чек',
        unit: '₽',
        min: 0,
        sliderMax: 300000,
        max: 50000000,
        step: 500,
      }),
      buildNumericField({
        key: 'margin',
        label: 'Маржинальность',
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
    const period = formatPaybackLabel(res.paybackMonths);
    if (payback.textContent !== period) payback.textContent = period;
    payback.classList.toggle('is-long', period.length > 10);
    payback.classList.toggle('is-loss', res.paybackMonths === null);
    const rows = [
      [isRedesign ? 'Прирост прибыли в месяц' : 'Прибыль в месяц', formatRub(res.monthlyGain)],
      ['Итог за год с учётом вложений', formatRub(res.annualNetAfterSite)],
    ];
    if (res.roi12m !== null) {
      rows.push(['ROI за год', `${res.roi12m > 0 ? '+' : ''}${res.roi12m.toLocaleString('ru-RU')}%`]);
    }
    summary.replaceChildren(
      el('p', { text: res.verdictText }),
      buildMetrics(rows),
    );
    details.forEach((d) => d.update(res));
  }

  function buildMetrics(rows) {
    return el('dl', { className: 'gd-roi-metrics' }, rows.map(([name, value]) =>
      el('div', {}, [el('dt', { text: name }), el('dd', { text: value })]),
    ));
  }

  function buildFunnel(res) {
    const p = res.projected;
    if (res.mode !== 'redesign') {
      return buildMetrics([
        ['Заявки', formatRoiNum(p.leads)],
        ['Клиенты', formatRoiNum(p.clients)],
        ['Стоимость заявки', p.cpl === null ? '—' : formatRub(p.cpl)],
        ['Выручка', formatRub(p.revenue)],
        ['Валовая прибыль', formatRub(p.grossProfit)],
        ['Реклама и поддержка', formatRub(res.state.monthlyCost)],
        ['Прибыль в месяц', formatRub(p.netMonthlyProfit)],
      ]);
    }

    const before = res.current;
    const signed = (value, format) => `${value > 0 ? '+' : ''}${format(value)}`;
    const cpl = (value) => value === null ? '—' : formatRub(value);
    const cplDiff = before.cpl === null || p.cpl === null ? '—' : signed(p.cpl - before.cpl, formatRub);
    return buildTable('Показатели до и после редизайна', ['Показатель', 'Было', 'Стало', 'Разница'], [
      ['Заявки', formatRoiNum(before.leads), formatRoiNum(p.leads), signed(res.delta.leads, formatRoiNum)],
      ['Клиенты', formatRoiNum(before.clients), formatRoiNum(p.clients), signed(res.delta.clients, formatRoiNum)],
      ['Стоимость заявки', cpl(before.cpl), cpl(p.cpl), cplDiff],
      ['Выручка', formatRub(before.revenue), formatRub(p.revenue), signed(res.delta.revenue, formatRub)],
      ['Прибыль', formatRub(before.netMonthlyProfit), formatRub(p.netMonthlyProfit), signed(res.delta.netMonthlyProfit, formatRub)],
    ]);
  }

  function buildTable(label, headings, rows, highlight = -1) {
    return el('div', { className: 'gd-roi-table-wrap' }, [
      el('table', { className: 'gd-roi-table', 'aria-label': label }, [
        el('thead', {}, [
          el('tr', {}, headings.map((text) => el('th', { scope: 'col', text }))),
        ]),
        el('tbody', {}, rows.map(([name, ...cells], index) =>
          el('tr', { className: index === highlight ? 'is-base-row' : '' }, [
            el('th', { scope: 'row', text: name }),
            ...cells.map((text, i) => el('td', { 'data-label': headings[i + 1], text })),
          ]),
        )),
      ]),
    ]);
  }

  function buildChart(res) {
    const maxAbs = Math.max(
      1,
      ...res.timeline.map((pt) => Math.abs(pt.cumulative)),
    );
    let chartSummary = 'Прибыль не покрывает затраты';
    if (!res.state.siteCost) chartSummary = 'Без стартовых вложений';
    else if (res.breakEvenMonth) chartSummary = `Окупаемость на ${res.breakEvenMonth}-м месяце`;
    else if (res.monthlyGain > 0) chartSummary = 'Окупаемость позже 12-го месяца';

    return el('div', { className: 'gd-roi-chart-block' }, [
      el('div', { className: 'gd-roi-chart-head' }, [
        el('h4', { className: 'gd-plan-heading', text: 'Баланс с учётом вложений' }),
        el('span', { className: 'gd-roi-chart-note', text: chartSummary }),
      ]),
      el(
        'div',
        { className: 'gd-roi-bars', role: 'list', 'aria-label': 'Накопительный финансовый результат за 12 месяцев' },
        res.timeline.map((pt) => {
          const pct = (Math.abs(pt.cumulative) / maxAbs) * 100;
          const isPos = pt.cumulative > 0;
          return el(
            'div',
            {
              className: `gd-roi-bar-col${pt.isBreakEven ? ' is-breakeven' : ''}`,
              role: 'listitem',
              'aria-label': `Месяц ${pt.month}: ${formatRub(pt.cumulative)}`,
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
                pt.cumulative < 0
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
  }

  function buildScenarios(res) {
    return buildTable(
      'Сценарии по числу заявок',
      ['Сценарий', 'Заявок в месяц', 'Окупаемость', 'Итог за год'],
      res.scenarios.map((sc) => [
        sc.label,
        formatRoiNum(sc.leads),
        formatPaybackLabel(sc.paybackMonths),
        formatRub(sc.annualNetAfterSite),
      ]),
      res.scenarios.findIndex((sc) => sc.id === 'base'),
    );
  }

  function renderAll() {
    const active = ROI_MODES.find((mode) => mode.id === state.mode);
    modeButtons.forEach((button, i) => {
      const selected = ROI_MODES[i] === active;
      button.classList.toggle('is-active', selected);
      button.setAttribute('aria-pressed', String(selected));
    });
    modeHint.textContent = active.hint;
    funnel.section.querySelector('summary').textContent =
      state.mode === 'redesign' ? 'До и после редизайна за месяц' : 'Как складывается прибыль за месяц';
    renderInputs();
    syncControls();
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
