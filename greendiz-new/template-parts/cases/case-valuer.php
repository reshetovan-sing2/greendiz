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

$mv_years = array(
	2022 => array( '4', '2,7', '32,3' ),
	2023 => array( '6,17', '3,68', '40,4' ),
	2024 => array( '5,64', '4,95', '12,2' ),
	2025 => array( '9,4', '8', '15,4' ),
);
$mv_steps = array(
	array( 'Почему я переплачиваю?', 'Я начала с причин завышенной оценки. Например, при массовой оценке могут не учесть особенности конкретного участка.' ),
	array( 'Сколько можно сэкономить?', 'Сначала я показала, как менялась стоимость объектов после пересмотра. Следом — как часто принимали положительные решения.' ),
	array( 'Что потребуется от меня?', 'Я разбила работу на шесть шагов и указала сроки. Уже до звонка видно, когда понадобится участие собственника и что возьмёт на себя оценщик.' ),
	array( 'Какие нужны документы?', 'Вопросы о документах, сроках и выборе оценщика я собрала в FAQ. Ответ можно найти по знакомой формулировке, даже если не знаешь юридических терминов.' ),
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
  <div class="wrap mv-split">
   <div>
    <h2>Что меняется после пересмотра?</h2>
    <p>Я показала, как менялась общая кадастровая стоимость объектов до и после пересмотра. Выберите год, чтобы сравнить данные Росреестра по России.</p>
    <p class="mv-note">Экономию по конкретному объекту оценщик рассчитывает отдельно.</p>
   </div>
   <div class="mv-tablet">
    <div class="mv-years" role="group" aria-label="Год пересмотра" hidden>
     <?php foreach ( $mv_years as $year => $values ) : ?>
      <button type="button" data-before="<?php echo esc_attr( $values[0] ); ?>" data-after="<?php echo esc_attr( $values[1] ); ?>" data-rate="<?php echo esc_attr( $values[2] ); ?>" aria-pressed="<?php echo 2023 === $year ? 'true' : 'false'; ?>"><?php echo esc_html( $year ); ?></button>
     <?php endforeach; ?>
    </div>
    <div class="mv-stat" aria-live="polite" aria-atomic="true">
     <svg viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="50" r="43"/><circle cx="50" cy="50" r="43" pathLength="100" stroke-dasharray="40.4 100"/></svg>
     <div><small>Кадастровая стоимость за <span data-year>2023</span> год</small><strong>−40,4%</strong>
     <small>До пересмотра — <span data-before>6,17</span> трлн ₽<br>После — <span data-after>3,68</span> трлн ₽</small></div>
    </div>
   </div>
  </div>
 </section>
 <section class="wrap mv-section">
  <h2>От сомнения к заявке</h2>
  <div class="mv-tour">
   <div class="mv-preview">
    <img loading="lazy" src="<?php echo esc_url( $mv_dir . 'main_desc.webp' ); ?>" width="937" height="3928" alt="Фрагмент главной страницы от причин завышенной оценки до ответов на вопросы">
   </div>
   <ol>
    <?php foreach ( $mv_steps as $index => $step ) : ?>
     <li>
      <small>0<?php echo (int) $index + 1; ?> / 04</small>
      <h3><?php echo esc_html( $step[0] ); ?></h3>
      <p><?php echo esc_html( $step[1] ); ?></p>
     </li>
    <?php endforeach; ?>
   </ol>
  </div>
 </section>
 <section class="wrap mv-section">
  <h2>Два способа начать разговор</h2>
  <div class="mv-forms">
   <div>
    <div class="mv-window" style="--mv-top:88.2%"><img loading="lazy" src="<?php echo esc_url( $mv_dir . 'main_desc.webp' ); ?>" alt="Форма обратной связи с полем для вопроса"></div>
    <h3>Задать вопрос</h3><p>Для первого знакомства я оставила короткую форму. Можно написать о своей ситуации, даже если документов под рукой нет.</p>
   </div>
   <div>
    <div class="mv-window" style="--mv-top:34.5%"><img loading="lazy" src="<?php echo esc_url( $mv_dir . 'main_desc.webp' ); ?>" alt="Анкета с кадастровым номером, стоимостью, площадью и контактами"></div>
    <h3>Запросить расчёт</h3><p>Для тех, кто готов к расчёту, я собрала данные об объекте в одной анкете. Оценщик получает исходные сведения уже с заявкой.</p>
   </div>
  </div>
 </section>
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
