<?php
defined( 'ABSPATH' ) || exit;

$mv_dir = GREENDIZ_URI . '/assets/images/valuer/';
$review = greendiz_get_case_review( $case_id );
if ( ! $review ) {
	$review = array(
		'text'        => 'Удалось сделать сложную юридическую тему понятной для каждого. Сайт выглядит профессионально, строго, но дружелюбно. Главным козырем на страницах стала инфографика со статистикой Росреестра — это сразу снимает вопросы о целесообразности работы. Разделение форм на быструю и подробную анкету помогло охватить абсолютно всех клиентов, а блок FAQ закрывает возражения еще до первого контакта. Получил отличный готовый инструмент для продаж.',
		'author_name' => 'Константин Г.',
		'author_role' => 'Индивидуальный предприниматель',
		'photo_url'   => GREENDIZ_URI . '/assets/images/review-konstantin.jpg',
	);
}

$mv_steps = array(
	array( 'Почему оценка завышена?', 'Я показала, что при массовой оценке могут упустить особенности конкретного участка. На примерах с подъездными путями и инфраструктурой собственнику проще узнать свою ситуацию.', 'reasons', 280, 'Факторы, влияющие на кадастровую стоимость' ),
	array( 'Как пройдёт пересмотр?', 'Я разложила работу на шесть шагов. Сразу видно, что начать можно с бесплатного анализа за один–три дня. Договор и предоплата появятся позже, когда станет понятна перспектива дела.', 'process', 374, 'Этапы работы от первой заявки до заседания' ),
	array( 'Куда обращаться?', 'У частного собственника и компании могут быть разные вопросы. Я собрала ответы о порядке обращения, сроках и документах в одном месте. Посетитель раскрывает только нужный ему ответ.', 'questions', 482, 'Раздел вопросов и ответов с открытым пояснением для физических и юридических лиц' ),
);
?>
<main class="mv-case">
 <div class="wrap mv-intro">
  <div class="case-heading">
   <a class="case-back" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>"><svg aria-hidden="true"><use href="#chevron"/></svg>Все проекты</a>
   <h1>My valuer</h1>
   <div class="case-tags"><span>Брендинг</span><span>Многостраничный сайт</span></div>
   <p>Фирменный стиль и сайт для компании, которая помогает оспорить кадастровую стоимость земли и зданий.</p>
  </div>
  <div class="mv-stage">
   <div class="mv-desktop"><img src="<?php echo esc_url( $mv_dir . 'main_desc.webp' ); ?>" alt="Главная страница «Мой оценщик»" width="937" height="3928" fetchpriority="high"></div>
   <img class="mv-phone" src="<?php echo esc_url( $mv_dir . 'img_0.webp' ); ?>" alt="Первый экран на телефоне с кнопкой бесплатного расчёта" width="567" height="1159">
  </div>
 </div>
 <div class="wrap">
  <dl class="case-summary">
   <div>
    <dt>Что сделано</dt>
    <dd>Логотип, фирменный стиль, структура, тексты, инфографика, дизайн и разработка</dd>
   </div>
   <div>
    <dt>Формат</dt>
    <dd>Многостраничный сайт для собственников земли и зданий</dd>
   </div>
   <div>
    <dt>Особенность</dt>
    <dd>Статистика Росреестра и два сценария обращения к оценщику</dd>
   </div>
  </dl>
 </div>
 <section class="wrap mv-section mv-task">
  <h2>Объяснить сложное простыми словами. Убедить цифрами.</h2>
  <p>Собственник видит сумму налога. Но как понять, стоит ли тратить время и деньги на пересмотр оценки? Я выстроила рассказ вокруг вопросов, с которыми люди приходят к оценщику на первую консультацию.</p>
 </section>
 <section class="wrap mv-section mv-identity">
  <div>
   <h2>Строгость без дистанции</h2>
   <p>В основу знака я положила монограмму в круге. Глубокий синий и золото придают ей вес. На сайте золотом выделила ключевые цифры и кнопки, а в заголовки вынесла вопросы собственников.</p>
  </div>
  <div class="mv-brand">
   <div class="mv-logo"><img loading="lazy" width="168" height="185" src="<?php echo esc_url( $mv_dir . 'logo.svg' ); ?>" alt="Монограмма «Мой оценщик» в геральдическом круге"></div>
   <div class="mv-palette" aria-label="Палитра проекта"><span>#263B66</span><span>#BE9B70</span><span>#F4F5F9</span></div>
  </div>
 </section>
 <section class="mv-data mv-section">
  <div class="wrap">
   <div class="mv-data-head">
    <h2>Стоит ли оспаривать оценку?</h2>
    <p>Я разделила статистику Росреестра на два графика. Один показывает масштаб снижения, второй — как часто решение принимали в пользу собственника.</p>
   </div>
   <div class="mv-evidence">
    <div class="mv-choices" role="group" aria-label="Показатели по России за 2025 год">
     <button type="button" aria-controls="mv-reduction" aria-pressed="true">
      <span>На сколько снизилась стоимость?</span>
      <strong>15,4%</strong>
      <span>Если принять общую стоимость объектов до пересмотра за 100 ₽, после него осталось около 85 ₽.</span>
     </button>
     <button type="button" aria-controls="mv-decisions" aria-pressed="false">
      <span>Как часто принимали решение в пользу собственника?</span>
      <strong>58,1%</strong>
      <span>Почти шесть из десяти решений были положительными.</span>
     </button>
    </div>
    <div class="mv-tablet">
     <a class="mv-zoom" id="mv-reduction" href="<?php echo esc_url( $mv_dir . 'reduction.webp' ); ?>">
      <img src="<?php echo esc_url( $mv_dir . 'reduction.webp' ); ?>" width="824" height="340" loading="lazy" alt="Снижение кадастровой стоимости по годам с 2022 по 2025">
     </a>
     <a class="mv-zoom" id="mv-decisions" href="<?php echo esc_url( $mv_dir . 'decisions.webp' ); ?>">
      <img src="<?php echo esc_url( $mv_dir . 'decisions.webp' ); ?>" width="824" height="458" loading="lazy" alt="Статистика решений по России с 2022 по 2025 год">
     </a>
    </div>
   </div>
   <p class="mv-note">Показатели за 2025 год по России. Под графиками я разместила анкету для тех, кто хочет узнать возможную экономию по своему объекту.</p>
  </div>
 </section>
 <section class="wrap mv-section">
  <h2>От сомнения к заявке</h2>
  <ol class="mv-tour">
   <?php foreach ( $mv_steps as $index => $step ) : ?>
    <li>
     <div>
      <small>0<?php echo (int) $index + 1; ?> / 03</small>
      <h3><?php echo esc_html( $step[0] ); ?></h3>
      <p><?php echo esc_html( $step[1] ); ?></p>
     </div>
     <a class="mv-zoom" href="<?php echo esc_url( $mv_dir . $step[2] . '.webp' ); ?>">
      <img loading="lazy" src="<?php echo esc_url( $mv_dir . $step[2] . '.webp' ); ?>" width="824" height="<?php echo (int) $step[3]; ?>" alt="<?php echo esc_attr( $step[4] ); ?>">
     </a>
    </li>
   <?php endforeach; ?>
  </ol>
 </section>
 <section class="wrap mv-section">
  <h2>Два способа начать разговор</h2>
  <div class="mv-forms">
   <div>
    <h3>Задать вопрос</h3>
    <p>Если документов под рукой нет, достаточно описать ситуацию и оставить контакты. Так можно начать разговор без поиска кадастрового номера.</p>
    <a class="mv-zoom" href="<?php echo esc_url( $mv_dir . 'contact.webp' ); ?>">
     <img loading="lazy" src="<?php echo esc_url( $mv_dir . 'contact.webp' ); ?>" width="526" height="288" alt="Короткая форма обратной связи">
    </a>
   </div>
   <div>
    <h3>Запросить расчёт</h3>
    <p>Для тех, кто готов к расчёту, я добавила анкету об объекте. Оценщик получает площадь, стоимость и другие исходные данные уже с первой заявкой.</p>
    <a class="mv-zoom" href="<?php echo esc_url( $mv_dir . 'request.webp' ); ?>">
     <img loading="lazy" src="<?php echo esc_url( $mv_dir . 'request.webp' ); ?>" width="744" height="369" alt="Подробная анкета для бесплатного расчёта">
    </a>
   </div>
  </div>
 </section>
 <dialog class="mv-view" aria-label="Увеличенный фрагмент сайта">
  <button type="button" autofocus>Закрыть ×</button>
  <div tabindex="0" role="region" aria-label="Просмотр фрагмента"></div>
 </dialog>
 <section class="wrap mv-section">
  <div class="mv-mobile-head">
   <h2>На экране телефона</h2>
   <p>Четыре года статистики я разместила попарно, чтобы цифры можно было сравнить без горизонтальной прокрутки. Этапы работы собрала в вертикальную последовательность со сроками.</p>
  </div>
  <div class="mv-mobile">
   <?php foreach ( array( 2 => 'Навигация по услугам', 3 => 'Снижение стоимости по годам', 1 => 'Шесть этапов работы' ) as $number => $alt ) : ?>
    <img loading="lazy" width="567" height="1159" src="<?php echo esc_url( $mv_dir . 'img_' . $number . '.webp' ); ?>" alt="<?php echo esc_attr( $alt ); ?>">
   <?php endforeach; ?>
  </div>
 </section>
 <section class="wrap mv-section mv-result">
  <div><h2>До первого звонка</h2><p>Сайт берёт на себя часть первой консультации. Собственник может оценить перспективы пересмотра, разобраться в процедуре и выбрать, с чего начать разговор с оценщиком.</p></div>
  <figure class="case-review-card">
   <blockquote><?php echo esc_html( $review['text'] ); ?></blockquote>
   <figcaption>
    <?php if ( ! empty( $review['photo_url'] ) ) : ?>
     <img loading="lazy" src="<?php echo esc_url( $review['photo_url'] ); ?>" width="60" height="60" alt="">
    <?php endif; ?>
    <div><strong><?php echo esc_html( $review['author_name'] ); ?></strong><span><?php echo esc_html( $review['author_role'] ); ?></span></div>
   </figcaption>
  </figure>
 </section>
 <section class="wrap" aria-label="Подход к работе">
  <article class="specialty case-specialty" aria-labelledby="specialty-title">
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
 <?php get_template_part( 'template-parts/case-more' ); ?>
</main>
