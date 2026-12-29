<?php
defined( 'ABSPATH' ) || exit;

$w1_base = GREENDIZ_URI . '/assets/images/cases/wallet-one/';
$w1_book = array(
	6  => 'Личный кабинет и настройка формы оплаты',
	10 => 'Модули для CMS и мобильное приложение',
	14 => 'География доставки и услуги для покупателей',
	16 => 'Скидки и витрина магазина',
	18 => 'Партнёрская программа и другие продукты Wallet One',
	22 => 'Офисы Единой кассы и контакты',
);
$w1_sites = array(
	'partner' => 'Партнёрская программа',
	'promo'   => 'Совместные акции',
);
$w1_slides = array(
	'Единая касса для интернет-магазинов. Цифра один из пиктограмм и логотипов',
	'Оплата картой или электронным кошельком через одну форму',
	'График продаж в личном кабинете магазина',
	'Партнёрская программа для тех, кто подключает магазины к Единой кассе',
);
?>
<main class="wallet-one-case">
 <div class="wrap">
  <section class="w1-hero" aria-labelledby="w1-title">
   <div class="case-heading">
    <a class="case-back" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>"><svg aria-hidden="true"><use href="#chevron"/></svg>Все проекты</a>
    <h1 id="w1-title">Wallet One</h1>
    <?php greendiz_case_tags( $case_id ); ?>
    <p>Как интернет-магазину принимать платежи? Для Wallet One я показала это на&nbsp;стенде, в&nbsp;буклете и&nbsp;на&nbsp;сайте.</p>
    <a class="pill" href="#w1-book">О проекте <svg aria-hidden="true"><use href="#arrow-down"/></svg></a>
   </div>
   <img src="<?php echo esc_url( $w1_base . 'booklets.webp' ); ?>" width="1402" height="1122" fetchpriority="high" alt="Чёрные буклеты Wallet One с глянцевым знаком и оранжевой единицей">
  </section>
  <dl class="case-summary">
   <div><dt>Клиент</dt><dd>Платёжная система Wallet One</dd></div>
   <div><dt>Полиграфия</dt><dd>Более 15 работ, включая буклеты, листовки, промоматериалы и выставочные стенды</dd></div>
   <div><dt>Веб-дизайн</dt><dd>Лендинги для партнёрской программы, франшизы, акций и двух конкурсов, письма и&nbsp;презентации</dd></div>
  </dl>

  <section id="w1-book" class="w1-section w1-book" aria-labelledby="w1-print">
   <div class="w1-copy">
    <h2 id="w1-print">Внутри<br> буклета</h2>
    <p>Покупатель видит форму оплаты, а&nbsp;продавец — поступления в&nbsp;личном кабинете. В&nbsp;буклете о&nbsp;«Единой кассе» я поставила эти экраны рядом, а&nbsp;пояснения вынесла на&nbsp;поля.</p>
    <div class="w1-pager" hidden>
     <button type="button" aria-label="Предыдущий разворот" aria-controls="w1-spreads" data-step="-1"><svg aria-hidden="true"><use href="#chevron"/></svg></button>
     <span aria-live="polite" aria-atomic="true"></span>
     <button type="button" aria-label="Следующий разворот" aria-controls="w1-spreads" data-step="1"><svg aria-hidden="true"><use href="#chevron"/></svg></button>
    </div>
   </div>
   <div class="w1-track" id="w1-spreads" data-gallery="Буклет">
    <?php $w1_index = 2; ?>
    <?php foreach ( $w1_book as $w1_page => $w1_alt ) : ?>
     <a href="<?php echo esc_url( $w1_base . 'pages-' . $w1_page . '.webp' ); ?>" aria-label="<?php echo esc_attr( 'Увеличить разворот. ' . $w1_alt ); ?>">
      <img src="<?php echo esc_url( $w1_base . 'book-' . $w1_index++ . '.webp' ); ?>" width="1393" height="800" loading="lazy" decoding="async" alt="<?php echo esc_attr( $w1_alt ); ?>">
     </a>
    <?php endforeach; ?>
   </div>
  </section>

  <section class="w1-section" aria-labelledby="w1-expo">
   <div class="w1-intro">
    <h2 id="w1-expo">На ECOM Expo</h2>
    <p>Для выставки я оформила стенды и&nbsp;роллапы. Белый стенд рассказывает о&nbsp;приёме платежей вместе с&nbsp;доставкой, чёрный — о&nbsp;способах оплаты через «Единую кассу». Из&nbsp;пиктограмм я собрала узор для оранжевых стоек.</p>
   </div>
   <div class="w1-expo" data-gallery="ECOM Expo">
    <a href="<?php echo esc_url( $w1_base . 'expo.webp' ); ?>"><img src="<?php echo esc_url( $w1_base . 'expo.webp' ); ?>" width="1529" height="775" loading="lazy" decoding="async" alt="Два стенда Wallet One с экранами и оранжевыми стойками для ECOM Expo"></a>
   </div>
  </section>

  <section class="w1-section" aria-labelledby="w1-web">
   <div class="w1-intro">
    <h2 id="w1-web">Два лендинга<br> для партнёров</h2>
    <p>Первый лендинг объяснял веб-студиям, как получать процент с&nbsp;оборота магазинов, которые они подключили к&nbsp;«Единой кассе». Второй предлагал магазинам провести акцию для владельцев электронного кошелька.</p>
   </div>
   <div class="w1-switch" role="group" aria-label="Выбрать лендинг" hidden>
    <?php foreach ( $w1_sites as $w1_label ) : ?>
     <button type="button" aria-controls="w1-landings"><?php echo esc_html( $w1_label ); ?></button>
    <?php endforeach; ?>
   </div>
   <div class="w1-track w1-sites" id="w1-landings" data-gallery="Лендинги">
    <?php foreach ( $w1_sites as $w1_file => $w1_label ) : ?>
     <a href="<?php echo esc_url( $w1_base . $w1_file . '.webp' ); ?>"><img src="<?php echo esc_url( $w1_base . $w1_file . '.webp' ); ?>" width="1440" height="1491" loading="lazy" decoding="async" alt="<?php echo esc_attr( 'Лендинг «' . $w1_label . '»' ); ?>"></a>
    <?php endforeach; ?>
   </div>
  </section>
 </div>

 <section class="w1-section w1-mail" aria-labelledby="w1-email">
  <div class="wrap">
   <div class="w1-copy">
    <h2 id="w1-email">Письма<br> Wallet One</h2>
    <p>В одном письме я объяснила, зачем привязывать карту к&nbsp;кошельку. В&nbsp;другом пригласила владельцев магазинов на&nbsp;тренинг по&nbsp;продажам. В&nbsp;обоих случаях главное действие выделила оранжевым.</p>
   </div>
   <div class="w1-letters" data-gallery="Письма">
    <a href="<?php echo esc_url( $w1_base . 'card.webp' ); ?>"><img src="<?php echo esc_url( $w1_base . 'card.webp' ); ?>" width="760" height="1097" loading="lazy" decoding="async" alt="Письмо о привязке банковской карты к Единому кошельку"></a>
    <a href="<?php echo esc_url( $w1_base . 'webinar.webp' ); ?>"><img src="<?php echo esc_url( $w1_base . 'webinar.webp' ); ?>" width="760" height="1198" loading="lazy" decoding="async" alt="Приглашение на онлайн-тренинг по продажам в интернете"></a>
   </div>
  </div>
 </section>

 <div class="wrap">
  <section class="w1-section" aria-labelledby="w1-deck">
   <div class="w1-intro">
    <h2 id="w1-deck">«Единая касса»<br> на слайдах</h2>
    <p>На первом слайде я собрала единицу из&nbsp;маленьких знаков. Вблизи видны логотипы платёжных систем и&nbsp;магазинов. Издалека — часть знака Wallet&nbsp;One.</p>
   </div>
   <div class="w1-slides" data-gallery="Презентация">
    <?php foreach ( $w1_slides as $w1_index => $w1_alt ) : ?>
     <a href="<?php echo esc_url( $w1_base . 'slide-' . $w1_index . '.webp' ); ?>"><img src="<?php echo esc_url( $w1_base . 'slide-' . $w1_index . '.webp' ); ?>" width="1440" height="810" loading="lazy" decoding="async" alt="<?php echo esc_attr( $w1_alt ); ?>"></a>
    <?php endforeach; ?>
   </div>
  </section>
  <?php get_template_part( 'template-parts/case-review', null, array( 'post_id' => $case_id ) ); ?>
  <article class="specialty case-specialty" aria-labelledby="specialty-title">
   <div class="specialty-heading"><h3 id="specialty-title">Готовитесь<br> к выставке?</h3></div>
   <div class="specialty-copy"><p>Что посетитель заметит издалека, что возьмёт с&nbsp;собой и&nbsp;куда перейдёт после встречи? Давайте вместе продумаем стенд, буклет и&nbsp;страницу продукта.</p></div>
   <a class="pill" href="#contacts">Обсудить проект <svg aria-hidden="true"><use href="#diagonal"/></svg></a>
  </article>
 </div>

 <dialog class="w1-viewer" aria-label="Просмотр макетов Wallet One">
  <div class="w1-toolbar">
   <button type="button" data-step="-1" aria-label="Предыдущий макет"><svg aria-hidden="true"><use href="#chevron"/></svg></button>
   <span aria-live="polite" aria-atomic="true"></span>
   <button type="button" data-step="1" aria-label="Следующий макет"><svg aria-hidden="true"><use href="#chevron"/></svg></button>
   <button type="button" class="w1-zoom" aria-label="Увеличить макет">+</button>
   <form method="dialog"><button aria-label="Закрыть" autofocus><svg aria-hidden="true"><use href="#cross"/></svg></button></form>
  </div>
  <div class="w1-canvas" tabindex="0" role="region" aria-label="Макет"><img alt=""></div>
 </dialog>
 <?php get_template_part( 'template-parts/case-more' ); ?>
</main>
