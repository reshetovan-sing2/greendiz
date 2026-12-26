<?php
defined( 'ABSPATH' ) || exit;

$vdoh_images = GREENDIZ_URI . '/assets/images/cases/vdoh/';
$vdoh_url    = 'https://vdoh-s-kotom.ru';
$related_ids = get_posts(
	array(
		'post_type'      => 'portfolio',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'post__not_in'   => array( $case_id ),
		'fields'         => 'ids',
		'no_found_rows'  => true,
	)
);
?>
<main class="vdoh-case">
 <section class="wrap case-hero" aria-labelledby="case-title">
  <div class="case-crumb">
   <a class="case-back" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>"><svg aria-hidden="true"><use href="#chevron"/></svg>
    <span>Все проекты</span></a>
   <div class="case-crumb-meta">
    <span class="case-type">Веб-приложение</span>
    <span class="case-type">2026</span>
   </div>
  </div>

  <div class="cover">
   <div class="case-hero-head">
    <div>
     <h1 id="case-title">Вдох</h1>
     <span class="case-hero-note">здесь можно не торопиться</span>
    </div>
    <p class="case-hero-lead">Сервис для спокойной самопомощи, который открывается прямо в браузере телефона: дыхание, короткие практики, тесты в формате диалога и зарядка с котом — без скачивания и регистрации.</p>
    <div class="case-hero-actions">
     <a class="try" href="#task">Смотреть подробности</a>
     <a class="case-ext-link" href="<?php echo esc_url( $vdoh_url ); ?>" target="_blank" rel="noopener noreferrer">Открыть «Вдох»<svg aria-hidden="true"><use href="#diagonal"/></svg></a>
    </div>
   </div>

   <div class="case-hero-stage" aria-label="Визуальная презентация экранов приложения Вдох">
    <div class="case-hero-stage-grid">
     <div class="case-device is-reel">
      <div class="case-device-notch" aria-hidden="true">
      </div>
      <div class="case-device-screen case-reel-screen">
       <div id="hero-reel" class="vdoh-slide vdoh-demo" aria-hidden="true">
        <div class="vdoh-top">
         <div class="vdoh-logo">
          <svg class="vdoh-logo-mark" viewBox="0 0 90 32">
           <circle cx="16" cy="18" r="11" stroke-dasharray="2 3.76"/>
           <path d="M6.67 12.17L7.9 5.6L11.53 7.95M25.33 12.17L24.1 5.6L20.47 7.95" stroke-width="1.8" stroke-linejoin="round"/>
           <circle class="dot" cx="16" cy="18" r="5.8"/>
           <text class="vdoh-logo-word" x="38" y="18.5">Вдох</text>
           <text class="vdoh-logo-sub" x="38" y="29.6">с котом</text>
          </svg>
         </div>
        </div>
        <div class="vdoh-heading">
         <div class="vdoh-h">Сделай вдох.</div>
         <span class="vdoh-sub">здесь можно не торопиться<svg viewBox="0 0 190 12"><path d="M3 8c30-5 62-6 94-3s62 3 90-2"/></svg></span>
        </div>
        <div class="vdoh-orb">
         <svg class="vdoh-vis vdoh-vis-cat" viewBox="0 0 240 240">
          <defs><clipPath id="hero-cat-clip"><circle cx="120" cy="120" r="111"/></clipPath></defs>
          <circle class="vdoh-disc" cx="120" cy="120" r="70"/>
          <circle class="vdoh-guide" cx="120" cy="120" r="112"/>
          <g clip-path="url(#hero-cat-clip)">
           <g class="vdoh-cat-ch" fill="none" stroke="currentColor" stroke-width="2">
            <g class="ch-body">
             <path class="k" stroke="none" d="M22 210L34 182C48 166 68 156 90 150L96 126H144L150 150C172 156 192 166 206 182L218 210V242H22Z"/>
             <path class="f" stroke="none" d="M94 126H146C148 150 142 196 137 226L136 242H104L103 226C98 196 92 150 94 126Z"/>
            </g>
            <g class="ch-head" transform="translate(0 2)">
             <path d="M91 145C98 163 142 163 149 145C142 156 98 156 91 145Z" fill="#E6DECF" stroke="none"/>
             <g transform="translate(120 85.5) scale(1.45) translate(-120 -105)">
              <g transform="translate(120 108) scale(.97) translate(-120 -105)">
               <g transform="translate(120 0) scale(1.28 1) translate(-120 0)">
                <path d="M90 100L87 71l24 13z" fill="currentColor"/>
                <path d="M150 100l3-29-24 13z" fill="currentColor"/>
                <path d="M93.500 90l-1.500-8 7.500 5zM146.500 90l1.500-8-7.500 5z" fill="#E3A9A2" stroke="none" opacity=".55"/>
                <path d="M87 112c0-22 14-34 33-34s33 12 33 34c0 19-11.500 34.500-33 34.500S87 131 87 112z" fill="currentColor" stroke="none"/>
                <path d="M119 93.500H121C121.500 108 122 116 127 121C132 125 141 125 147 121.500C150 119 152 116 153.200 113C153.400 130 143 148.500 120 148.500C97 148.500 86.600 130 86.800 113C88 116 90 119 93 121.500C99 125 108 125 113 121C118 116 118.500 108 119 93.500z" fill="var(--card)" stroke="none"/>
               </g>
               <g class="cat-eyes">
                <ellipse cx="102" cy="111.300" rx="5.600" ry="5.200" fill="#B79A4C" stroke="none"/>
                <ellipse cx="138" cy="111.300" rx="5.600" ry="5.200" fill="#B79A4C" stroke="none"/>
                <ellipse cx="102.500" cy="112" rx="2.500" ry="3.800" fill="currentColor" stroke="none"/>
                <ellipse cx="137.500" cy="112" rx="2.500" ry="3.800" fill="currentColor" stroke="none"/>
                <path d="M94.600 108.400C94.600 100 109.400 100 109.400 108.400Q102 106.400 94.600 108.400zM130.600 108.400C130.600 100 145.400 100 145.400 108.400Q138 106.400 130.600 108.400z" fill="currentColor" stroke="none"/>
                <circle cx="100.800" cy="112.500" r="1.100" fill="var(--card)" stroke="none"/>
                <circle cx="136.800" cy="112.500" r="1.100" fill="var(--card)" stroke="none"/>
               </g>
               <path class="cat-shut" d="M96 110.500q6 5 12 0M132 110.500q6 5 12 0" stroke="#E6DECF" stroke-width="1.600"/>
               <path d="M115.500 125h9l-4.500 5z" fill="currentColor" stroke-width="1.400"/>
               <path d="M120 130v3M99.500 133.500q10.500 9 20.500-.500 10.500 9.500 20.500 .500" stroke-width="1.600"/>
              </g>
             </g>
            </g>
           </g>
          </g>
         </svg>
         <svg class="vdoh-vis vdoh-vis-flower" viewBox="0 0 240 240"></svg>
        </div>
        <div class="vdoh-cue">
         <div class="vdoh-phase">Вдох носом</div>
         <div class="vdoh-count">4</div>
         <div class="vdoh-hint">живот наполняется</div>
        </div>
       </div>
      </div>
     </div>

     <div class="second">
      <img src="<?php echo esc_url( $vdoh_images . 'wheel.jpg' ); ?>" alt="Колесо эмоций" width="624" height="1334" fetchpriority="high" decoding="async">
     </div>
    </div>
    <div class="case-reel-bar">
     <span class="case-reel-dot" aria-hidden="true"></span>
     <span>День и ночь</span>
     <button type="button" id="reel-toggle" class="case-reel-btn" aria-pressed="false">Пауза</button>
    </div>
   </div>
  </div><dl class="vdoh-facts">
   <div>
    <dt>Что сделано</dt>
    <dd>Идея, структура, тексты, иллюстрации, дизайн и сборка</dd>
   </div>
   <div>
    <dt>Формат</dt>
    <dd>Сайт-приложение для телефона и компьютера</dd>
   </div>
   <div>
    <dt>Особенность</dt>
    <dd>Работает без регистрации, можно сохранить на экран телефона</dd>
   </div>
   <div>
    <dt>Проект в сети</dt>
    <dd><a class="case-ext-link" href="<?php echo esc_url( $vdoh_url ); ?>" target="_blank" rel="noopener noreferrer">vdoh-s-kotom.ru<svg aria-hidden="true"><use href="#diagonal"/></svg></a></dd>
   </div>
  </dl>

 </section>

 <section class="section wrap split" id="task" aria-labelledby="task-title">
  <div>
   <h2 id="task-title">Задача</h2>
   <p class="case-col-note">поддержка без лишних барьеров</p>
  </div>
  <div class="about-main">
   <div class="about-copy">
    <p>Сделать спокойный и понятный инструмент, который помогает человеку перевести дух за пару минут — в тот момент, когда нет сил разбираться в сложном меню.</p>
    <p>Большинство сервисов для самопомощи встречают стеной: сначала скачай приложение, потом зарегистрируйся, заполни длинную анкету и привяжи карту. Когда человек устал или тревожится, он просто закрывает такой экран.</p>
    <p>Во «Вдохе» путь устроен иначе: страница открывается мгновенно прямо в браузере, не просит паролей и с первой секунды предлагает простое, бережное действие.</p>
   </div>
   <ul class="about-stats">
    <li>
     <span>42</span> короткие практики</li>
    <li>
     <span>7</span> тестов и чекапов</li>
    <li>
     <span>10</span> образов дыхания</li>
   </ul>
  </div>
 </section>

 <section class="section wrap" id="approach" aria-labelledby="approach-title">
  <div>
   <h2 id="approach-title">Продуманные сценарии</h2>
   <p class="case-col-sub">Каждая деталь интерфейса решает конкретную человеческую задачу — чтобы сервисом хотелось пользоваться регулярно, а не закрыть через минуту.</p>
  </div>
  <ol class="stories">
   <li>
    <div class="story"><i>01</i>
     <h3>Сначала — один вдох</h3>
     <p>Соломон задаёт ритм сразу, как только открываешь страницу. Можно оставить кота, выбрать одуванчик или один из восьми других образов. Темп, звук и вибрацию каждый настраивает под себя. Одним касанием на поле «Как ты сейчас?» можно отметить настроение и уровень энергии, чтобы подобрать практику.</p>
    </div>
    <div class="pair">
     <button class="shot" aria-label="Увеличить экран — Образы и ритмы дыхания">
      <img src="<?php echo esc_url( $vdoh_images . 'views.jpg' ); ?>" alt="Образы и ритмы дыхания" width="624" height="1334" loading="lazy" decoding="async">
      <span>Образы и ритмы дыхания</span>
     </button>
     <button class="shot" aria-label="Увеличить экран — Подбор практик по состоянию">
      <img src="<?php echo esc_url( $vdoh_images . 'mood.webp' ); ?>" alt="Подбор практик по состоянию" width="624" height="1334" loading="lazy" decoding="async">
      <span>Подбор практик по состоянию</span>
     </button>
    </div>
   </li>
   <li>
    <div class="story"><i>02</i>
     <h3>Где ощущается напряжение?</h3>
     <p>Иногда проще показать, чем описать. В «Карте тела» можно коснуться силуэта и выбрать подходящее слово. А если беспокоит конкретная мысль, практика «Три сценария» помогает разобрать возможные исходы.</p>
    </div>
    <div class="pair">
     <button class="shot" aria-label="Увеличить экран — Карта тела">
      <img src="<?php echo esc_url( $vdoh_images . 'body.webp' ); ?>" alt="Карта тела" width="624" height="1334" loading="lazy" decoding="async">
      <span>Карта тела</span>
     </button>
     <button class="shot" aria-label="Увеличить экран — Три сценария">
      <img src="<?php echo esc_url( $vdoh_images . 'scenarios.jpg' ); ?>" alt="Три сценария" width="624" height="1334" loading="lazy" decoding="async">
      <span>Три сценария</span>
     </button>
    </div>
   </li>
   <li>
    <div class="story"><i>03</i>
     <h3>Тест как переписка</h3>
     <p>Вопросы появляются по одному. Ответ выбираешь прямо в чате. В конце рядом с баллом есть объяснение и несколько практик, которые можно попробовать сразу.</p>
    </div>
    <div class="pair">
     <button class="shot" aria-label="Увеличить экран — Вопросы в чате">
      <img src="<?php echo esc_url( $vdoh_images . 'test-chat.webp' ); ?>" alt="Вопросы в чате" width="780" height="1667" loading="lazy" decoding="async">
      <span>Вопросы в чате</span>
     </button>
     <button class="shot" aria-label="Увеличить экран — Результат и рекомендации">
      <img src="<?php echo esc_url( $vdoh_images . 'test-result.webp' ); ?>" alt="Результат и рекомендации" width="780" height="1667" loading="lazy" decoding="async">
      <span>Результат и рекомендации</span>
     </button>
    </div>
   </li>
   <li>
    <div class="story"><i>04</i>
     <h3>Что изменилось за неделю?</h3>
     <p>В дневнике можно оставить пару слов о своём дне, а потом посмотреть, как менялись настроение и сон. Записи и результаты тестов остаются на устройстве. Их можно перенести или удалить самостоятельно.</p>
    </div>
    <div class="pair">
     <button class="shot" aria-label="Увеличить экран — Дневник настроения">
      <img src="<?php echo esc_url( $vdoh_images . 'diary.webp' ); ?>" alt="Дневник настроения" width="780" height="1667" loading="lazy" decoding="async">
      <span>Дневник настроения</span>
     </button>
     <button class="shot" aria-label="Увеличить экран — Изменения за неделю">
      <img src="<?php echo esc_url( $vdoh_images . 'stats.webp' ); ?>" alt="Изменения за неделю" width="780" height="1667" loading="lazy" decoding="async">
      <span>Изменения за неделю</span>
     </button>
    </div>
   </li>
  </ol>
 </section>

 <section class="section wrap" id="screens" aria-labelledby="screens-title">
  <div class="case-compare-wrap">
   <div class="case-compare-head">
    <div>
     <h2 id="screens-title">День и ночь</h2>
     <p style="margin-top:.55em">Потяните разделитель влево или вправо, чтобы сравнить дневную и ночную цветовую схему одного экрана.</p>
    </div>
    <div class="case-compare-quick" role="group" aria-label="Быстрое переключение темы">
     <button type="button" data-pos="92" aria-pressed="false">День</button>
     <button type="button" data-pos="50" aria-pressed="true">50 / 50</button>
     <button type="button" data-pos="8" aria-pressed="false">Ночь</button>
    </div>
   </div>

   <div id="theme-compare" class="case-compare" aria-label="Сравнение дневной и ночной темы">
    <div class="case-compare-layer is-day">
     <div class="case-compare-side">
      <span class="case-compare-kicker">Дневная тема</span>
      <h3>Тёплая бумага и кот Соломон</h3>
      <p>Спокойный светлый фон снижает визуальную усталость днём и ощущается как личный бумажный блокнот.</p>
      <div class="case-compare-swatches" aria-hidden="true">
       <i style="background:#F4EFE6"></i>
       <i style="background:#1B1B1B"></i>
       <i style="background:#2B44D6"></i>
      </div>
     </div>
     <div class="case-compare-phone" aria-hidden="true">
      <div class="case-device-screen">
       <div class="vdoh-slide vdoh-demo">
        <div class="vdoh-top">
         <div class="vdoh-logo">
          <svg class="vdoh-logo-mark" viewBox="0 0 90 32">
           <circle cx="16" cy="18" r="11" stroke-dasharray="2 3.76"/>
           <path d="M6.67 12.17L7.9 5.6L11.53 7.95M25.33 12.17L24.1 5.6L20.47 7.95" stroke-width="1.8" stroke-linejoin="round"/>
           <circle class="dot" cx="16" cy="18" r="5.8"/>
           <text class="vdoh-logo-word" x="38" y="18.5">Вдох</text>
           <text class="vdoh-logo-sub" x="38" y="29.6">с котом</text>
          </svg>
         </div>
        </div>
        <div class="vdoh-heading">
         <div class="vdoh-h">Сделай вдох.</div>
         <span class="vdoh-sub">здесь можно не торопиться<svg viewBox="0 0 190 12"><path d="M3 8c30-5 62-6 94-3s62 3 90-2"/></svg></span>
        </div>
        <div class="vdoh-orb">
         <svg class="vdoh-vis vdoh-vis-cat" viewBox="0 0 240 240">
          <defs><clipPath id="cmp-cat-clip"><circle cx="120" cy="120" r="111"/></clipPath></defs>
          <circle class="vdoh-disc" cx="120" cy="120" r="98"/>
          <circle class="vdoh-guide" cx="120" cy="120" r="112"/>
          <g clip-path="url(#cmp-cat-clip)">
           <g class="vdoh-cat-ch" fill="none" stroke="currentColor" stroke-width="2">
            <g class="ch-body">
             <path class="k" stroke="none" d="M22 210L34 182C48 166 68 156 90 150L96 126H144L150 150C172 156 192 166 206 182L218 210V242H22Z"/>
             <path class="f" stroke="none" d="M94 126H146C148 150 142 196 137 226L136 242H104L103 226C98 196 92 150 94 126Z"/>
            </g>
            <g class="ch-head" transform="translate(0 2)">
             <path d="M91 145C98 163 142 163 149 145C142 156 98 156 91 145Z" fill="#E6DECF" stroke="none"/>
             <g transform="translate(120 85.5) scale(1.45) translate(-120 -105)">
              <g transform="translate(120 108) scale(.97) translate(-120 -105)">
               <g transform="translate(120 0) scale(1.28 1) translate(-120 0)">
                <path d="M90 100L87 71l24 13z" fill="currentColor"/>
                <path d="M150 100l3-29-24 13z" fill="currentColor"/>
                <path d="M93.500 90l-1.500-8 7.500 5zM146.500 90l1.500-8-7.500 5z" fill="#E3A9A2" stroke="none" opacity=".55"/>
                <path d="M87 112c0-22 14-34 33-34s33 12 33 34c0 19-11.500 34.500-33 34.500S87 131 87 112z" fill="currentColor" stroke="none"/>
                <path d="M119 93.500H121C121.500 108 122 116 127 121C132 125 141 125 147 121.500C150 119 152 116 153.200 113C153.400 130 143 148.500 120 148.500C97 148.500 86.600 130 86.800 113C88 116 90 119 93 121.500C99 125 108 125 113 121C118 116 118.500 108 119 93.500z" fill="var(--card)" stroke="none"/>
               </g>
               <g class="cat-eyes">
                <ellipse cx="102" cy="111.300" rx="5.600" ry="5.200" fill="#B79A4C" stroke="none"/>
                <ellipse cx="138" cy="111.300" rx="5.600" ry="5.200" fill="#B79A4C" stroke="none"/>
                <ellipse cx="102.500" cy="112" rx="2.500" ry="3.800" fill="currentColor" stroke="none"/>
                <ellipse cx="137.500" cy="112" rx="2.500" ry="3.800" fill="currentColor" stroke="none"/>
                <path d="M94.600 108.400C94.600 100 109.400 100 109.400 108.400Q102 106.400 94.600 108.400zM130.600 108.400C130.600 100 145.400 100 145.400 108.400Q138 106.400 130.600 108.400z" fill="currentColor" stroke="none"/>
                <circle cx="100.800" cy="112.500" r="1.100" fill="var(--card)" stroke="none"/>
                <circle cx="136.800" cy="112.500" r="1.100" fill="var(--card)" stroke="none"/>
               </g>
               <path d="M115.500 125h9l-4.500 5z" fill="currentColor" stroke-width="1.400"/>
               <path d="M120 130v3M99.500 133.500q10.500 9 20.500-.500 10.500 9.500 20.500 .500" stroke-width="1.600"/>
              </g>
             </g>
            </g>
           </g>
          </g>
         </svg>
        </div>
        <div class="vdoh-cue">
         <div class="vdoh-phase">Вдох носом</div>
         <div class="vdoh-count">4</div>
         <div class="vdoh-hint">живот наполняется</div>
        </div>
       </div>
      </div>
     </div>
     <div class="case-compare-side right" aria-hidden="true">
     </div>
    </div>

    <div class="case-compare-layer is-night">
     <div class="case-compare-side" aria-hidden="true">
     </div>
     <div class="case-compare-phone" aria-hidden="true">
      <div class="case-device-screen">
       <div class="vdoh-slide vdoh-demo is-dark">
        <div class="vdoh-top">
         <div class="vdoh-logo">
          <svg class="vdoh-logo-mark" viewBox="0 0 90 32">
           <circle cx="16" cy="18" r="11" stroke-dasharray="2 3.76"/>
           <path d="M6.67 12.17L7.9 5.6L11.53 7.95M25.33 12.17L24.1 5.6L20.47 7.95" stroke-width="1.8" stroke-linejoin="round"/>
           <circle class="dot" cx="16" cy="18" r="5.8"/>
           <text class="vdoh-logo-word" x="38" y="18.5">Вдох</text>
           <text class="vdoh-logo-sub" x="38" y="29.6">с котом</text>
          </svg>
         </div>
        </div>
        <div class="vdoh-heading">
         <div class="vdoh-h">Сделай вдох.</div>
         <span class="vdoh-sub">здесь можно не торопиться<svg viewBox="0 0 190 12"><path d="M3 8c30-5 62-6 94-3s62 3 90-2"/></svg></span>
        </div>
        <div class="vdoh-orb">
         <svg id="compare-night-flower" class="vdoh-vis vdoh-vis-flower" viewBox="0 0 240 240"></svg>
        </div>
        <div class="vdoh-cue">
         <div class="vdoh-phase">Выдох ртом</div>
         <div class="vdoh-count">6</div>
         <div class="vdoh-hint">живот сдувается</div>
        </div>
       </div>
      </div>
     </div>
     <div class="case-compare-side right">
      <span class="case-compare-kicker">Ночная тема</span>
      <h3>Тишина и одуванчик перед сном</h3>
      <p>Глубокий тёмный фон не слепит в темноте и помогает спокойно переключиться на вечерний ритм.</p>
      <div class="case-compare-swatches" aria-hidden="true">
       <i style="background:#161614"></i>
       <i style="background:#E6DFD3"></i>
       <i style="background:#8FA4FF"></i>
      </div>
     </div>
    </div>

    <div class="case-compare-divider" aria-hidden="true">
     <div class="case-compare-handle">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 7 3 12l5 5M16 7l5 5-5 5"/></svg>
     </div>
    </div>
    <input id="theme-range" class="case-compare-range" type="range" min="4" max="96" value="50" aria-label="Сравнение дневной и ночной темы">
   </div>
  </div>

  <div class="case-feature-spread">
   <div class="case-warmup-stage">
    <div class="case-device">
     <div class="case-device-screen">
      <img src="<?php echo esc_url( $vdoh_images . 'warmup.webp' ); ?>" alt="Зарядка с котом и таймером" width="678" height="1428" loading="lazy" decoding="async">
     </div>
    </div>
    <div class="case-warmup-cat">
     <img src="<?php echo esc_url( $vdoh_images . 'solomon.svg' ); ?>" alt="Кот Соломон одобряет выполненную зарядку" width="195" height="195" loading="lazy" decoding="async">
     <span>кот повторяет за вами</span>
    </div>
   </div>

   <div class="case-feature-copy">
    <h3>Зарядка, в которой кот делает вместе с тобой</h3>
    <p>Авторские векторные иллюстрации снимают внутреннее сопротивление: упражнения показывает человек, а рядом кот Соломон повторяет движения и добавляет тепла.</p>
    <div class="case-mini-stats">
     <div>
      <strong>2</strong>
      <span>комплекса разной длительности</span>
     </div>
     <div>
      <strong>25</strong>
      <span>авторских сцен с таймером</span>
     </div>
    </div>
   </div>
  </div>

  <div class="case-dark-reel">
   <div>
    <h3>От выбора практики до личного дневника</h3>
    <p class="lead">Во «Вдохе» 42 практики, а ещё 7 тестов и чекапов. На каждой полке собраны практики под одну задачу. Выбираешь, что хочется сделать сейчас — разобраться в мыслях, размяться или успокоиться перед сном.</p>
   </div>
   <div id="dark-reel-tabs" class="case-reel-tabs" role="tablist" aria-label="Разделы приложения" aria-orientation="vertical">
    <button type="button" class="case-reel-tab" role="tab" data-slide="practices" id="tab-practices" aria-controls="showcase" aria-selected="true" tabindex="0">
     <strong>01 · Мысли и эмоции</strong>
     <span>На полке «Разобраться с мыслями» можно разложить тревожную мысль на три сценария или составить план из пяти шагов.</span>
    </button>
    <button type="button" class="case-reel-tab" role="tab" data-slide="movement" id="tab-movement" aria-controls="showcase" aria-selected="false" tabindex="-1">
     <strong>02 · Тело и движение</strong>
     <span>Если хочется размяться, можно потянуться всем телом или выбрать «Встряхнуться» на две минуты. Время видно на каждой карточке.</span>
    </button>
    <button type="button" class="case-reel-tab" role="tab" data-slide="checks" id="tab-checks" aria-controls="showcase" aria-selected="false" tabindex="-1">
     <strong>03 · Тесты и чекапы</strong>
     <span>«Чекап потребностей» помогает заметить, чего сейчас не хватает. А результаты «Термометра тревоги» можно сравнить с предыдущими.</span>
    </button>
    <button type="button" class="case-reel-tab" role="tab" data-slide="cabinet" id="tab-cabinet" aria-controls="showcase" aria-selected="false" tabindex="-1">
     <strong>04 · Личное пространство</strong>
     <span>В разделе «Моё» собраны дневник настроения, история тестов и заметки. Сюда же можно сохранить понравившиеся практики.</span>
    </button>
   </div>
   <div class="case-dark-stage" id="showcase" role="tabpanel" aria-labelledby="tab-practices">
    <div class="case-device">
     <div class="case-device-screen">
      <img class="case-dark-slide is-active" data-slide="practices" src="<?php echo esc_url( $vdoh_images . 'practices.webp' ); ?>" alt="Полки практик и карточки для работы с мыслями" width="678" height="1428" loading="lazy" decoding="async">
      <img class="case-dark-slide" data-slide="movement" src="<?php echo esc_url( $vdoh_images . 'movement.webp' ); ?>" alt="Подборка практик с растяжкой, колесом эмоций и чекапом потребностей" width="624" height="1334" loading="lazy" decoding="async">
      <img class="case-dark-slide" data-slide="checks" src="<?php echo esc_url( $vdoh_images . 'history.webp' ); ?>" alt="История тестов и сравнение результатов" width="780" height="1667" loading="lazy" decoding="async">
      <img class="case-dark-slide" data-slide="cabinet" src="<?php echo esc_url( $vdoh_images . 'cabinet.webp' ); ?>" alt="Дневник, заметки и избранное" width="678" height="1428" loading="lazy" decoding="async">
     </div>
    </div>
   </div>
  </div></section>

 <section class="section wrap split" id="visual" aria-labelledby="visual-title">
  <div>
   <h2 id="visual-title">Спокойный интерфейс</h2>
   <p class="case-col-note">ничего лишнего в кадре</p>
  </div>
  <div>
   <div class="about-copy">
    <p>Когда сервис создан для отдыха и поддержки, визуальный шум мешает так же сильно, как сложная навигация. Поэтому весь интерфейс собран на спокойной бумажной основе с одним выразительным акцентом для главных действий.</p>
    <p>Четыре базовых цвета и выразительная графика держат единый характер на всех экранах — от дыхания до тестов и зарядки.</p>
   </div>

   <div class="case-palette" aria-label="Цветовая основа проекта">
    <div class="case-swatch-item">
     <div class="case-swatch-arch" style="background:#F4EFE6">
     </div>
     <strong>Тёплая бумага</strong>
     <span>Мягкий фон для чтения</span>
    </div>
    <div class="case-swatch-item">
     <div class="case-swatch-arch" style="background:#1B1B1B">
     </div>
     <strong>Графит</strong>
     <span>Чёткий текст и графика</span>
    </div>
    <div class="case-swatch-item">
     <div class="case-swatch-arch" style="background:#2B44D6">
     </div>
     <strong>Ультрамарин</strong>
     <span>Один акцент для действия</span>
    </div>
    <div class="case-swatch-item">
     <div class="case-swatch-arch" style="background:#161614">
     </div>
     <strong>Ночь</strong>
     <span>Бережный вечерний режим</span>
    </div>
   </div>
  </div>
 </section>

 <section class="wrap" aria-label="Подход к работе">
  <article class="specialty" aria-labelledby="specialty-title">
   <div class="specialty-heading"><h3 id="specialty-title">Такая же проработка<br>для вашего сайта</h3>
   </div>
   <div class="specialty-copy">
    <p>Я веду проект от первой схемы до запуска. Вместе определим, что важно вашим клиентам. Дальше я возьму на себя структуру, дизайн и разработку.</p>
    <ul>
     <li>Продуманный путь от знакомства до заявки</li>
     <li>Интерактивы под задачи проекта</li>
     <li>Проверка на телефонах и компьютерах</li></ul>
   </div>
   <a class="pill" href="#contacts">Обсудить задачу <svg aria-hidden="true"><use href="#diagonal"/></svg></a>
  </article>
 </section>
 <?php if ( $related_ids ) : ?>
  <section class="section wrap" id="more" aria-labelledby="more-title">
   <div class="section-head">
    <h2 id="more-title">Другие проекты</h2>
    <a class="section-link" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>">Все проекты</a>
   </div>
   <div class="case-more-grid">
    <?php foreach ( $related_ids as $rel_id ) : ?>
     <?php get_template_part( 'template-parts/case-card', null, array( 'post_id' => (int) $rel_id ) ); ?>
    <?php endforeach; ?>
   </div>
  </section>
 <?php endif; ?>
</main>
<dialog id="viewer" aria-label="Просмотр экранов">
<img alt="">
<div>
<button aria-label="Предыдущий экран">←</button>
<span aria-live="polite">
</span>
<button aria-label="Следующий экран">→</button>
<button aria-label="Закрыть">×</button>
</div>
</dialog>
