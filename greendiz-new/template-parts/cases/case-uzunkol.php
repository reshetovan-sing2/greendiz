<?php
defined( 'ABSPATH' ) || exit;

$uz_images = GREENDIZ_URI . '/assets/images/cases/uzunkol/';
?>
<main class="uz-page">
<div class="uz-case">
<section class="wrap">
<div class="uz-cover">
<div>
<a class="uz-back" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M13 3 6 10l7 7"/></svg>Все проекты</a>
<h1>Узункол</h1><span class="uz-note">увидимся в горах!</span>
<?php greendiz_case_tags( $case_id, 'uz-tags' ); ?>
<p>Редизайн сайта альплагеря на Кавказе. Альпинисты выбирают здесь учебную смену, а туристы ищут тропу с видом на Эльбрус.</p>
<div class="uz-actions"><a class="uz-go" href="#story">О проекте ↓</a><a class="uz-out" href="https://alpuzunkol.ru/" target="_blank" rel="noopener">Открыть сайт ↗</a></div>
</div>
<div class="uz-stage">
<div class="uz-postcard">
<img fetchpriority="high" src="<?php echo esc_url( $uz_images . 'desktop.webp' ); ?>"
 srcset="<?php echo esc_url( GREENDIZ_URI . '/assets/images/cards/uzunkol-640.webp' ); ?> 640w, <?php echo esc_url( GREENDIZ_URI . '/assets/images/previews/alpuzunkol-desktop.webp' ); ?> 1200w"
 sizes="(max-width: 760px) 76vw, min(44vw, 780px)" width="1200" height="760" alt="Главная Узункола с тремя разделами для гостей"></div>
<img class="uz-mobile" src="<?php echo esc_url( $uz_images . 'mobile.webp' ); ?>" width="760" height="1377" alt="Мобильная версия сайта">
</div></div>
<dl class="uz-summary">
<div><dt>Что сделано</dt><dd>Структура, тексты, фотосъёмка, фирменный стиль и дизайн сайта</dd></div>
<div><dt>Клиент</dt><dd>Альпинистская учебно-спортивная база «Узункол»</dd></div>
<div><dt>Задача</dt><dd>Сохранить дух классического альпинизма и помочь новым гостям спланировать поездку</dd></div></dl>
</section>
<section id="story">
<div class="wrap uz-task">
<div><h2>Какой он,<br>Узункол?</h2>
<div class="uz-arrows">
<button type="button" aria-label="Предыдущие фотографии" data-dir="-1"><svg viewBox="0 0 88 28" aria-hidden="true"><path d="M1 14H85M72 1l13 13-13 13"/></svg></button>
<button type="button" aria-label="Следующие фотографии" data-dir="1"><svg viewBox="0 0 88 28" aria-hidden="true"><path d="M1 14H85M72 1l13 13-13 13"/></svg></button></div></div>
<div class="uz-copy"><p>Для кого-то Узункол начинается со скальных занятий, для кого-то — с горсти черники на тропе. Я сама альпинистка. Мне хотелось показать и горы, и жизнь между восхождениями, поэтому для сайта я взяла свои фотографии вершин и лагеря.</p><p>С командой лагеря мы обсудили, какие вопросы возникают у гостей перед первой поездкой. Эти вопросы помогли мне продумать структуру сайта и написать тексты.</p></div></div>
<div class="uz-photos" tabindex="0" role="region" aria-label="Фотографии из Узункола. Листайте по горизонтали">
<figure style="--ratio:253/153">
 <img class="uz-crop" src="<?php echo esc_url( $uz_images . 'peaks.webp' ); ?>" width="1040" height="692" loading="lazy" decoding="async" alt="Скалистые вершины">
</figure>
<figure style="--ratio:134/188">
 <img class="uz-crop" src="<?php echo esc_url( $uz_images . 'summit-note.webp' ); ?>" width="757" height="1050" loading="lazy" decoding="async" alt="Записка на вершине">
</figure>
<figure style="--ratio:248/165">
 <img class="uz-crop" src="<?php echo esc_url( $uz_images . 'lesson.webp' ); ?>" width="1040" height="692" loading="lazy" decoding="async" alt="Альпинисты на занятии">
</figure>
<figure style="--ratio:110/131">
 <img class="uz-crop" src="<?php echo esc_url( $uz_images . 'blueberries.webp' ); ?>" width="930" height="1050" loading="lazy" decoding="async" alt="Горсть черники">
</figure>
<figure style="--ratio:394/249">
 <img class="uz-crop" src="<?php echo esc_url( $uz_images . 'camp-dog.webp' ); ?>" width="1040" height="681" loading="lazy" decoding="async" alt="Лагерь и собака на поляне">
</figure>
<figure style="--ratio:192/173">
 <img class="uz-crop" src="<?php echo esc_url( $uz_images . 'ibex.webp' ); ?>" width="1040" height="691" loading="lazy" decoding="async" alt="Тур над облаками">
</figure>
<figure style="--ratio:134/165">
 <img class="uz-crop" src="<?php echo esc_url( $uz_images . 'climber.webp' ); ?>" width="588" height="1040" loading="lazy" decoding="async" alt="На скалах">
</figure>
<figure style="--ratio:270/143">
 <img class="uz-crop" src="<?php echo esc_url( $uz_images . 'trail.webp' ); ?>" width="1040" height="691" loading="lazy" decoding="async" alt="Тропа по долине">
</figure>
<figure style="--ratio:191/171">
 <img class="uz-crop" src="<?php echo esc_url( $uz_images . 'mist.webp' ); ?>" width="1040" height="469" loading="lazy" decoding="async" alt="Туман в лагере">
</figure>
<figure style="--ratio:187/171">
 <img class="uz-crop" src="<?php echo esc_url( $uz_images . 'tent.webp' ); ?>" width="1280" height="577" loading="lazy" decoding="async" alt="Свет в палатке под ночным небом">
</figure></div>
</section>
<div class="wrap">
<section class="uz-journey uz-break" aria-labelledby="navigation" data-group="0">
<div class="uz-landscape" aria-live="polite">
  <article class="uz-focuscard uz-season" id="display-0" aria-labelledby="dates-title">
    <div class="uz-season-cover">
      <h3 id="dates-title">Лето<br>2026</h3>
      <span class="uz-seal" aria-hidden="true"></span>
    </div>
    <div class="uz-timetable">
      <table aria-label="Даты учебных смен 2026 года">
        <thead><tr><th scope="col">Заезд</th><th scope="col">Отъезд</th></tr></thead>
        <tbody>
          <tr><td>27 июня</td><td>11 июля</td></tr>
          <tr><td>11 июля</td><td>25 июля</td></tr>
          <tr><td>25 июля</td><td>8 августа</td></tr>
          <tr><td>8 августа</td><td>22 августа</td></tr>
          <tr><td>22 августа</td><td>5 сентября</td></tr>
        </tbody>
      </table>
      <div class="uz-formats">
        <div><b>10 дней</b>Знакомство с альпинизмом</div>
        <div><b>14 дней</b>Начальная подготовка</div>
      </div>
    </div>
  </article>
  <article class="uz-focuscard uz-climbs" id="display-1" aria-label="Примеры восхождений" hidden>
    <div class="uz-difficulty" role="group" aria-labelledby="level-title">
      <h3 id="level-title">Категория</h3>
      <button type="button" aria-pressed="true" aria-controls="grade-1b">1Б</button>
      <button type="button" aria-pressed="false" aria-controls="grade-2a">2А</button>
      <button type="button" aria-pressed="false" aria-controls="grade-2b">2Б</button>
    </div>
    <div class="uz-range-view">
      <svg viewBox="0 0 1000 260" aria-hidden="true">
        <path fill="#91afc5" d="M0 95l14-4 8 4 40-31 22 15 16-5 36 36 35 48 38-24 31-5 32-21 25-21 14 4 9-8 13 7 23-19 16 7 22-5 38 38 55 27 33-22 70-36 13 8 24-13 24 19 16-2 26 21 47 25 78 12 68-48 10-13 7 4 39-33 12 6 7-4 29 12v185H0Z"/>
        <path fill="#628aa4" d="M0 140L38 113 74 129 94 115 123 135 164 150 228 159 263 146 293 135 319 109 339 117 347 113 370 128 384 119 398 122 407 113 455 131 524 174 570 151 606 126 619 131 643 111 662 117 683 100 700 110 720 111 760 154 856 181 907 134 936 126 960 109 968 119 1000 93V260H0Z"/>
        <path fill="#365d78" d="M0 183L41 163 55 164 81 145 94 157 114 149 129 150 154 132 166 134 177 121 187 127 198 126 218 147 233 150 239 158 251 154 287 178 305 175 320 186 338 166 351 169 396 143 415 125 429 130 447 110 455 112 480 89 487 89 500 71 514 87 527 90 542 111 553 108 570 134 588 143 599 139 617 150 638 175 668 184 704 158 730 169 745 166 766 147 784 149 800 135 808 136 823 121 837 124 849 138 858 134 871 149 884 147 918 173 943 168 962 181 978 156 1000 148V260H0Z"/>
        <path fill="#f6f6eb" d="M81 145L56 177 77 161 85 163 94 157ZM177 121L164 147 151 152 121 192 128 174 111 182 142 153 154 132 166 134ZM177 121L190 141 196 133 215 156 210 139 198 126 187 127ZM239 158L259 183 257 172 278 181 251 154ZM351 169L369 167 362 179 391 157 394 164 415 125 396 143ZM500 71L487 89 480 89 455 112 447 110 415 149 443 131 433 151 468 120 462 135 484 101 491 99ZM500 71L506 102 521 115 515 100 546 139 536 112 555 127 569 135 553 108 542 111 527 90 514 87ZM484 114L471 144 473 150 457 167 479 155 491 135 487 138ZM588 143L605 164 600 152 626 168 617 150 599 139ZM823 121L803 156 783 165 788 157 755 175 784 149 800 135 808 136ZM823 121L838 150 839 140 864 163 858 134 849 138 837 124ZM177 146L161 175 175 162 178 167 185 155Z"/>
        <path fill="#203e56" d="M0 196L61 180 88 191 129 189 162 204 191 188 222 191 241 207 275 200 311 212 377 183 396 190 430 169 426 182 409 198 433 195 492 163 474 184 521 152 511 173 550 189 585 183 622 196 663 205 710 187 742 189 775 179 798 190 837 172 873 182 898 178 936 202 970 182 1000 174V260H0Z"/>
      </svg>
      <ul id="grade-1b" aria-label="Категория 1Б">
        <li><strong>Актур</strong><span class="uz-pencil">3 710 м</span><small>Комбиниро&shy;ванный</small></li>
        <li><strong>Гвандра (В)</strong><span class="uz-pencil">3 900 м</span><small>Снежно-ледовый</small></li>
        <li><strong>Кирпич</strong><span class="uz-pencil">3 800 м</span><small>Скальный</small></li>
      </ul>
      <ul id="grade-2a" aria-label="Категория 2А" hidden>
        <li><strong>Кичкинекол</strong><span class="uz-pencil">3 610 м</span><small>Скальный</small></li>
        <li><strong>Ак-Баши</strong><span class="uz-pencil">3 853 м</span><small>Комбиниро&shy;ванный</small></li>
        <li><strong>Пирамида</strong><span class="uz-pencil">3 650 м</span><small>Скальный</small></li>
      </ul>
      <ul id="grade-2b" aria-label="Категория 2Б" hidden>
        <li><strong>Далар (М)</strong><span class="uz-pencil">3 700 м</span><small>Скальный</small></li>
        <li><strong>Гвандра (В)</strong><span class="uz-pencil">3 900 м</span><small>Комбиниро&shy;ванный</small></li>
        <li><strong>Джалпакол</strong><span class="uz-pencil">3 640 м</span><small>Скальный</small></li>
      </ul>
    </div>
    <p class="uz-full-list">В каталоге — маршруты от 1Б до 6А</p>
  </article>
  <article class="uz-focuscard uz-training uz-grid-paper" id="display-2" aria-labelledby="training-title" hidden>
    <h3 id="training-title">Первые<br>занятия</h3>
    <ol>
      <li><strong>В лагере</strong>Разбираем снаряжение и вяжем узлы.</li>
      <li><strong>На скалах</strong>Учимся лазать и страховать напарника.</li>
      <li><strong>В связке</strong>Движемся вместе и по очереди.</li>
    </ol>
    <figure class="uz-snapshot uz-rock"><img class="uz-crop" src="<?php echo esc_url( $uz_images . 'climber.webp' ); ?>" width="588" height="1040" loading="lazy" decoding="async" alt="На скалах" style="--ratio:134/165">
</figure>
    <figure class="uz-snapshot uz-lesson"><img class="uz-crop" src="<?php echo esc_url( $uz_images . 'lesson.webp' ); ?>" width="1040" height="692" loading="lazy" decoding="async" alt="Альпинисты на занятии" style="--ratio:248/165"><figcaption class="uz-pencil">На скалах</figcaption>
</figure>
  </article>
  <article class="uz-focuscard uz-trail" id="display-3" aria-labelledby="trail-title" hidden>
    <div class="uz-trail-photo"><h3 id="trail-title">Кичкинекольская подкова</h3></div>
    <div class="uz-trail-map">
      <svg viewBox="0 0 600 105" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M100 81C155 17 217 108 300 74S394 7 429 36 472 86 500 71" stroke-dasharray="5 7" stroke="#718555"/>
        <g fill="#c14c26" stroke="none"><circle cx="100" cy="81" r="6"/><circle cx="300" cy="74" r="6"/><circle cx="500" cy="71" r="6"/></g>
        <path d="M69 64L93 20 119 64ZM93 20L110 17 135 56 119 64M87 64L94 49 103 64M110 17V8M115 9L124 7V22"/>
        <path d="M279 55L294 32 286 34 298 15 307 33 301 32 315 55ZM297 55V61M319 32L330 50H318M324 50V56M276 35L267 51H275M271 52V56"/>
        <path d="M462 55L484 28 495 39 514 9 545 54ZM473 42L485 39 493 47 501 30 506 33 513 25 520 31 525 27"/>
      </svg>
      <ol>
        <li><b>Старт</b><span>Альплагерь<br>«Узункол»</span></li>
        <li><b>≈ 30 минут</b><span>Край<br>соснового леса</span></li>
        <li><b>≈ 1 час</b><span>Смотровая<br>у поворота долины</span></li>
      </ol>
    </div>
  </article>
  <article class="uz-focuscard uz-botany uz-grid-paper" id="display-4" aria-labelledby="berries-title" hidden>
    <h3 id="berries-title">Ягодный<br>календарь</h3>
    <dl>
      <div><dt>Конец июля</dt><dd>Черника</dd></div>
      <div><dt>Август</dt><dd>Малина</dd></div>
      <div><dt>Конец августа</dt><dd>Брусника</dd></div>
    </dl>
    <p>А на лугах и опушках пахнет чабрецом.</p>
    <figure class="uz-snapshot uz-harvest"><img class="uz-crop" src="<?php echo esc_url( $uz_images . 'blueberries.webp' ); ?>" width="930" height="1050" loading="lazy" decoding="async" alt="Горсть черники" style="--ratio:110/131"><figcaption class="uz-pencil">С тропы!</figcaption>
</figure>
    <svg viewBox="0 0 210 150" aria-hidden="true">
      <g stroke="#4b603a" stroke-width="3" fill="none" stroke-linecap="round">
        <path d="M22 139Q58 96 148 31M71 93Q110 95 144 68M91 74Q89 52 75 34M118 55Q146 57 168 42M46 113Q80 116 101 125"/>
      </g>
      <g fill="#899657" stroke="#435534" stroke-width="1.6">
        <path d="M88 65Q39 57 46 9 92 19 88 65ZM124 50Q112 1 166 4 164 34 124 50ZM142 54Q166 10 201 34 178 66 142 54Z"/>
        <path fill="#677d46" d="M65 97Q12 103 3 61 52 63 65 97ZM108 87Q146 59 181 93 149 115 108 87ZM51 115Q98 97 118 134 78 150 51 115Z"/>
        <path d="M46 9L88 65M124 50L166 4M142 54L201 34M65 97L3 61M108 87L181 93M51 115L118 134" fill="none"/>
      </g>
      <g fill="#38486b" stroke="#1e2e42" stroke-width="2">
        <circle cx="109" cy="77" r="17"/><circle cx="144" cy="68" r="16" fill="#556584"/><circle cx="122" cy="99" r="17" fill="#57698c"/>
        <path fill="#202940" d="M100 69l4 1 3-4 1 5 5 1-4 3v4l-4-2-5 2 2-5ZM145 61l4 3 5-1-2 4 1 5-5-2-4 3 1-5-4-3 4-1ZM115 95l4 3 5-2-2 5 2 4-5-1-4 4v-5l-5-3 5-1Z"/>
      </g>
    </svg>
  </article>
  <article class="uz-focuscard uz-excursion" id="display-5" aria-label="Экскурсии" hidden>
    <div class="uz-mail">
      <div class="uz-mail-side">
        <div class="uz-mail-picture"><h3 class="uz-pencil">В горы вместе!</h3></div>
        <div class="uz-mail-row"><span>Долина Мырды</span>
<button type="button" data-flip>Перевернуть <svg viewBox="0 0 24 20" aria-hidden="true"><path d="M5 5C14 1 22 5 22 10S14 18 5 15M9 10L3 14 8 19"/></svg></button></div>
      </div>
      <div class="uz-mail-side" hidden>
        <div class="uz-mail-text">
          <span class="uz-seal" aria-hidden="true"></span>
          <h3>Хочу на экскурсию с группой</h3>
          <p>Здравствуйте! Какие прогулки будут в дни моего приезда? Сколько времени займёт путь туда и обратно? Что взять с собой?</p>
        </div>
        <div class="uz-mail-row">
<button type="button" data-flip>К фото <svg viewBox="0 0 24 20" aria-hidden="true"><path d="M19 5C10 1 2 5 2 10S10 18 19 15M15 10L21 14 16 19"/></svg></button></div>
      </div>
    </div>
  </article>
</div>
<div class="uz-words">
<h2 id="navigation">На сборы или в поход?</h2>
<div class="uz-switch" role="group" aria-label="Выберите аудиторию">
<button type="button" data-group="0" aria-pressed="true">Альпинистам</button>
<button type="button" data-group="1" aria-pressed="false">Туристам</button></div>
<div class="uz-choices">
<div class="uz-group" aria-hidden="false"><p>Для альпинистов я собрала в одном разделе расписание смен, программу занятий и маршруты по категориям сложности.</p>
<div class="uz-topics"><svg class="uz-track" viewBox="0 0 40 120" preserveAspectRatio="none" aria-hidden="true"><path d="M20 0 C-12 36 50 36 20 60 S-6 86 20 120" stroke-dasharray="3 5" stroke-width="1.5" stroke-linecap="round" vector-effect="non-scaling-stroke"/></svg>
<button type="button" aria-pressed="true" data-topic="0" aria-controls="display-0"><span class="uz-pin" aria-hidden="true"><svg viewBox="0 0 32 32"><path d="M5 7H27V27H5ZM5 13H27M10 4V10M22 4V10M10 19H12M16 19H18M22 19H23M10 23H12M16 23H18"/></svg></span><span class="uz-label">Учебные смены</span></button>
<button type="button" aria-pressed="false" data-topic="1" aria-controls="display-1"><span class="uz-pin" aria-hidden="true"><svg viewBox="0 0 32 32"><path d="M2 25L11 10 15 16 20 6 30 25ZM11 25L15 16M16 14L19 16 22 13 25 16M20 6V2L26 3 20 5"/></svg></span><span class="uz-label">Альпинистские маршруты</span></button>
<button type="button" aria-pressed="false" data-topic="2" aria-controls="display-2"><span class="uz-pin" aria-hidden="true"><svg viewBox="0 0 32 32"><path d="M22 17L17 25A7 7 0 0 1 5 18L12 7A8 8 0 0 1 26 15L24 18M21 17L16 24A5 5 0 0 1 7 19L14 8A6 6 0 0 1 24 14L23 16M18 23L23 15M18 19L22 22"/></svg></span><span class="uz-label">Программа и тренировки</span></button></div></div>
<div class="uz-group" aria-hidden="true"><p>Туристам я показала, сколько идти до смотровой, когда в лесу поспевает черника и как узнать об экскурсиях.</p>
<div class="uz-topics"><svg class="uz-track" viewBox="0 0 40 120" preserveAspectRatio="none" aria-hidden="true"><path d="M20 0 C-12 36 50 36 20 60 S-6 86 20 120" stroke-dasharray="3 5" stroke-width="1.5" stroke-linecap="round" vector-effect="non-scaling-stroke"/></svg>
<button type="button" aria-pressed="false" data-topic="3" aria-controls="display-3"><span class="uz-pin" aria-hidden="true"><svg viewBox="0 0 32 32"><path d="M12 27C22 22 4 21 14 17S23 16 22 12M5 17V4H16L13 8 16 12H5M21 27H29M25 27V20M20 20L25 11 30 20ZM4 27H7"/></svg></span><span class="uz-label">Пешие маршруты</span></button>
<button type="button" aria-pressed="false" data-topic="4" aria-controls="display-4"><span class="uz-pin" aria-hidden="true"><svg viewBox="0 0 32 32"><path d="M6 26Q10 13 24 6M14 16Q4 16 5 6 15 5 14 16ZM18 12Q17 3 28 4 28 13 18 12ZM17 14L21 18M14 16L12 21M17 22a5 5 0 1 0 10 0 5 5 0 1 0-10 0M17 24a5 5 0 1 1-5-4M21 20L23 22M23 20L21 22"/></svg></span><span class="uz-label">Ягоды и травы</span></button>
<button type="button" aria-pressed="false" data-topic="5" aria-controls="display-5"><span class="uz-pin" aria-hidden="true"><svg viewBox="0 0 32 32"><path d="M3 7H29V25H3ZM3 8L16 18 29 8M4 24L12 15M28 24L20 15"/></svg></span><span class="uz-label">Экскурсии</span></button></div></div></div>
</div>
</section>
<section class="uz-identity">
<div>
<div class="uz-identity-text"><h2>Вид из лагеря</h2><p>Острые крыши домиков повторяют очертания гор. Я перенесла этот вид в знак, чтобы те, кто уже бывал в Узунколе, сразу узнали свой лагерь.</p><p>Цвета тоже нашлись на месте. Для страниц о восхождениях я взяла голубой оттенок неба, для прогулок по долине — травяной зелёный.</p>
</div>
<div class="uz-swatches" aria-label="Палитра сайта"><span style="--color:#b9d4eb"></span><span style="--color:#eef2fc"></span><span style="--color:#d8dfc2"></span><span style="--color:#97a872"></span><span style="--color:#64784e"></span></div></div>
<div class="uz-insignia" data-mode="over">
<div class="uz-patch">
<div class="uz-mark"><span class="uz-scene">
<img src="<?php echo esc_url( $uz_images . 'cabins.webp' ); ?>" width="1024" height="1024" loading="lazy" alt="Иллюстрация к знаку. Два домика под вершиной"></span>
<img class="uz-outline" src="<?php echo esc_url( $uz_images . 'badge.svg' ); ?>" width="199" height="202" loading="lazy" alt="Линейный знак Узункола"></div>
</div>
<div class="uz-develop">
<input type="range" aria-orientation="vertical" min="0" max="100" value="50" aria-label="От фотографии к знаку" aria-valuetext="Наложение">
<div class="uz-stops">
<button type="button" data-value="0">Фото</button>
<button type="button" data-value="50" aria-pressed="true">Наложение</button>
<button type="button" data-value="100">Знак</button></div>
</div></div>
</section>
<section class="uz-camp">
<div class="uz-camp-copy"><h2>А после гор?</h2><p>Всё, что нужно обеим группам, собрала в разделе «Для всех гостей».</p>
<div class="uz-topics uz-services" role="group" aria-label="Услуги лагеря"><svg class="uz-track" viewBox="0 0 40 180" preserveAspectRatio="none" aria-hidden="true"><path d="M20 0 C-12 36 50 36 20 60 S-6 86 20 120 C-12 156 50 156 20 180" stroke-dasharray="3 5" stroke-width="1.5" stroke-linecap="round" vector-effect="non-scaling-stroke"/></svg>
<button type="button" aria-pressed="true" data-service="0"><span class="uz-pin" aria-hidden="true"><svg viewBox="0 0 32 32"><path d="M5 4V11Q5 15 9 15T13 11V4M9 4V28M23 28V20H19Q18 8 24 4V28"/></svg></span><span class="uz-label">Столовая</span></button>
<button type="button" aria-pressed="false" data-service="1"><span class="uz-pin" aria-hidden="true"><svg viewBox="0 0 32 32"><path d="M3 15L16 4 29 15M7 12V27H25V12M13 27V18H19V27M22 9V5H25V12"/></svg></span><span class="uz-label">Проживание</span></button>
<button type="button" aria-pressed="false" data-service="2"><span class="uz-pin" aria-hidden="true"><svg viewBox="0 0 32 32"><path d="M4 27V10A5 5 0 0 1 14 10M8 15Q14 4 20 15ZM11 19L10 21M16 19V21M21 19L22 21M13 25L12 27M19 25L20 27"/></svg></span><span class="uz-label">Душ и баня</span></button>
<button type="button" aria-pressed="false" data-service="3"><span class="uz-pin" aria-hidden="true"><svg viewBox="0 0 32 32"><path d="M16 4V28M5 7H24L28 11 24 15H5ZM26 19H8L4 22 8 25H26Z"/></svg></span><span class="uz-label">Как добраться</span></button></div>
<div class="uz-descriptions" aria-live="polite"><p aria-hidden="false">Показала зал столовой и рассказала о трёхразовом питании и перекусах на маршрут.</p><p aria-hidden="true">От комнаты в коттедже до места под палатку — в карточках легко сравнить цены и условия проживания.</p><p aria-hidden="true">После дня на скалах горячий душ — уже счастье. А из бани можно нырнуть в купель в горной реке! У душа и бани свои страницы со всеми подробностями.</p><p aria-hidden="true">На машине, поездом или самолётом? Я разложила каждый путь по шагам и напомнила про пропуск в погранзону. Тут же объяснила, как его получить.</p></div></div>
<div class="uz-demo">
<div class="uz-grip">
<div class="uz-device">
<img src="<?php echo esc_url( $uz_images . 'dining.webp' ); ?>" width="644" height="1078" loading="lazy" alt="Столовая лагеря с деревянными столами. Раздел о питании" >
<img src="<?php echo esc_url( $uz_images . 'rooms.webp' ); ?>" width="678" height="1428" loading="lazy" alt="Карточка коттеджа с ценой и условиями" hidden>
<img src="<?php echo esc_url( $uz_images . 'sauna.webp' ); ?>" width="624" height="1046" loading="lazy" alt="Общая карточка бани и душа на главной" hidden>
<img src="<?php echo esc_url( $uz_images . 'travel.webp' ); ?>" width="412" height="498" loading="lazy" alt="Как доехать на машине, поезде или самолёте" hidden></div></div></div>
</section>
<section class="uz-archive" aria-labelledby="history-title">
<div class="uz-album">
<div class="uz-prints" aria-live="polite">
<figure aria-hidden="false">
<div class="uz-negative">
<img src="<?php echo esc_url( $uz_images . 'team.jpg' ); ?>" width="850" height="622" loading="lazy" alt="Встреча альпинистов у палаток в лагере"></div><figcaption>1960 · Новички вернулись с зачётного восхождения<small>Из архива альплагеря</small></figcaption>
</figure>
<figure aria-hidden="true">
<div class="uz-negative">
<img src="<?php echo esc_url( $uz_images . 'camp.jpg' ); ?>" width="1000" height="626" loading="lazy" alt="Люди на поляне перед первыми коттеджами"></div><figcaption>1968 · Первые коттеджи Узункола<small>© MOUNTAIN.RU</small></figcaption>
</figure>
<figure aria-hidden="true">
<div class="uz-negative">
<img src="<?php echo esc_url( $uz_images . 'clearing.jpg' ); ?>" width="1000" height="880" loading="lazy" alt="Вид на лагерь в долине с высоты"></div><figcaption>Поляна лагеря и вершина Чат<small>© MOUNTAIN.RU</small></figcaption>
</figure>
<figure aria-hidden="true">
<div class="uz-negative">
<img src="<?php echo esc_url( $uz_images . 'myrdy.jpg' ); ?>" width="1000" height="956" loading="lazy" alt="Архивная панорама Мырды со снежными склонами"></div><figcaption>Вершина Мырды<small>© MOUNTAIN.RU</small></figcaption>
</figure></div>
<div class="uz-album-footer">
<div class="uz-arrows">
<button type="button" data-step="-1" aria-label="Предыдущее архивное фото"><svg viewBox="0 0 88 28" aria-hidden="true"><path d="M1 14H85M72 1l13 13-13 13"/></svg></button>
<button type="button" data-step="1" aria-label="Следующее архивное фото"><svg viewBox="0 0 88 28" aria-hidden="true"><path d="M1 14H85M72 1l13 13-13 13"/></svg></button></div><span class="uz-count">1 / 4</span></div></div>
<div class="uz-chronicle"><h2 id="history-title">До первых коттеджей</h2>
<p>Лагерь открылся в 1959 году под именем «Гвандра». Жили тогда в палатках. На одном из первых снимков здесь встречают новичков после зачётного восхождения.</p>
<p>В разделе «Статьи» я собрала историю лагеря и архивные фотографии. На них можно разглядеть, какой была знакомая поляна до появления домиков с остроконечными крышами.</p>

</div>
</section>
<?php $review = greendiz_get_case_review( $case_id ); ?>
<?php if ( $review ) : ?>
<section class="uz-quote" aria-label="Отзыв клиента">
<div class="uz-author">
<?php if ( $review['photo_url'] ) : ?>
 <img src="<?php echo esc_url( $review['photo_url'] ); ?>" width="90" height="90" loading="lazy" alt="">
<?php endif; ?>
<div>
 <?php if ( $review['author_name'] ) : ?><b><?php echo esc_html( $review['author_name'] ); ?></b><?php endif; ?>
 <?php if ( $review['author_role'] ) : ?><span><?php echo esc_html( $review['author_role'] ); ?></span><?php endif; ?>
</div></div>
<blockquote>«<?php echo esc_html( $review['text'] ); ?>»</blockquote>
</section>
<?php endif; ?>
<div class="uz-cta"><h2>Такая же проработка<br>для вашего сайта</h2><a class="uz-go" href="#contacts">Обсудить проект ↗</a></div>
</div>
</div>
<?php get_template_part( 'template-parts/case-more' ); ?>
</main>
