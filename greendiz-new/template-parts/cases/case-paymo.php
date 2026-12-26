<?php
defined( 'ABSPATH' ) || exit;

$paymo_images = GREENDIZ_URI . '/assets/images/cases/paymo/';
$paymo_spreads = array(
	'2-3'   => 'Платформа для приёма платежей',
	'4-5'   => 'Настройка формы оплаты',
	'6-7'   => 'Платёжные страницы',
	'8-9'   => 'Личный кабинет',
	'10-11' => 'Интеграция и способы оплаты',
);
?>
<main class="paymo-case">
 <div class="wrap">
  <section class="pm-cover" aria-labelledby="pm-title">
   <div class="case-heading">
    <a class="case-back" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>">
     <svg aria-hidden="true"><use href="#chevron"/></svg>Все проекты
    </a>
    <h1 id="pm-title"><img src="<?php echo esc_url( $paymo_images . 'logo.webp' ); ?>" width="1800" height="304" alt="PAYMO" fetchpriority="high"></h1>
    <div class="case-tags"><span>Фирменный стиль</span><span>Полиграфия</span></div>
    <p>Фирменный стиль платёжной системы PAYMO. От визитки в виде банковской карты до чека во всю стену.</p>
    <a class="pill" href="#pm-identity">О проекте <svg aria-hidden="true"><use href="#arrow-down"/></svg></a>
   </div>
   <div class="pm-still" aria-hidden="true">
    <img class="pm-slip" src="<?php echo esc_url( $paymo_images . 'receipt.webp' ); ?>" width="596" height="2000" alt="" fetchpriority="high">
    <div class="pm-stack pm-light"><img src="<?php echo esc_url( $paymo_images . 'logo.webp' ); ?>" width="1800" height="304" alt=""></div>
    <div class="pm-stack pm-dark"><img src="<?php echo esc_url( $paymo_images . 'logo-white.webp' ); ?>" width="1235" height="209" alt=""></div>
   </div>
  </section>
  <dl class="case-summary">
   <div><dt>Что сделано</dt><dd>Логотип и фирменный стиль PAYMO</dd></div>
   <div><dt>Полиграфия</dt><dd>Визитки и буклет PAYMO.Air</dd></div>
   <div><dt>Для ECOM Expo</dt><dd>Выставочный стенд и ролл-апы</dd></div>
  </dl>
  <section class="pm-identity pm-row" id="pm-identity">
   <div class="pm-copy">
    <h2>Стрелка<br>в букве «А»</h2>
    <p>В логотипе я выделила бирюзовым две буквы. В просвете «А» видна стрелка, а последняя «О» собрана из двух закрученных лент.</p>
   </div>
   <div class="pm-letters" aria-hidden="true"><i></i><i></i></div>
  </section>
 </div>

 <section class="pm-cards" aria-labelledby="pm-cards-title">
  <div class="wrap">
   <div class="pm-row">
    <h2 id="pm-cards-title">Визитки</h2>
    <p>Для повседневных встреч я сделала обычные визитки, а для ограниченного тиража придумала конструкцию с выдвижным вкладышем.</p>
   </div>
   <div class="pm-pair">
    <figure>
     <img class="pm-bank" src="<?php echo esc_url( $paymo_images . 'cards.webp' ); ?>" width="1280" height="783" alt="Лицевая и оборотная стороны визитки PAYMO в виде банковской карты" loading="lazy" decoding="async">
     <figcaption><h3>Визитка как карта</h3><p>Вместо номера карты — телефон сотрудника. На лицевой стороне золотистый чип, на обороте — полоса для подписи.</p></figcaption>
    </figure>
    <figure>
     <div class="pm-demo">
      <div class="pm-card" id="pm-card" role="img" aria-label="Визитка с выдвижным вкладышем и бирюзовым графиком">
       <img class="pm-insert" src="<?php echo esc_url( $paymo_images . 'insert.webp' ); ?>" width="771" height="424" alt="" loading="lazy">
       <span class="pm-graph"></span>
       <img class="pm-sleeve" src="<?php echo esc_url( $paymo_images . 'sleeve.webp' ); ?>" width="780" height="432" alt="" loading="lazy">
      </div>
     </div>
     <figcaption>
      <h3>Визитка с секретом</h3>
      <p>На язычке написано «повысить конверсию». Когда вкладыш выдвигается, график на визитке растёт.</p>
      <button class="pm-pull" type="button" aria-controls="pm-card" hidden>Вытянуть вкладыш</button>
     </figcaption>
    </figure>
   </div>
  </div>
 </section>

 <section class="wrap pm-air" aria-labelledby="pm-air-title">
  <div class="pm-row">
   <h2 id="pm-air-title">Буклет<br>PAYMO.Air</h2>
   <p>В буклете для ECOM Expo я показала, как устроен основной продукт PAYMO. Внутри — примеры платёжных страниц, обзор личного кабинета и таблица тарифов.</p>
  </div>
  <div class="pm-edition"><span>А5 · 24 листа</span><span>Избранные развороты</span></div>
  <div class="pm-reader" role="group" aria-label="Развороты буклета PAYMO.Air">
   <div class="pm-book">
    <?php foreach ( $paymo_spreads as $pages => $title ) : ?>
     <a class="pm-spread" href="<?php echo esc_url( $paymo_images . "air-{$pages}.webp" ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $title . ' — открыть крупно в новой вкладке' ); ?>">
      <img src="<?php echo esc_url( $paymo_images . "air-{$pages}.webp" ); ?>" width="2480" height="874" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" decoding="async" draggable="false">
     </a>
    <?php endforeach; ?>
   </div>
   <div class="pm-tools" hidden>
    <button type="button" aria-label="Назад"><svg aria-hidden="true"><use href="#chevron"/></svg></button>
    <span role="status" aria-atomic="true"></span>
    <button type="button" aria-label="Вперёд"><svg aria-hidden="true"><use href="#chevron"/></svg></button>
   </div>
  </div>
 </section>

 <section class="pm-expo" aria-labelledby="pm-expo-title">
  <div class="wrap">
   <div class="pm-row">
    <h2 id="pm-expo-title">Чек во весь рост</h2>
    <p>Для стенда на ECOM Expo я превратила список услуг в кассовый чек, а из объёмных букв PAYMO собрала стойку. На ролл-апах показала, как выглядит сервис.</p>
   </div>
   <div class="pm-display">
    <a class="pm-stand" href="<?php echo esc_url( $paymo_images . 'expo.webp' ); ?>" target="_blank" rel="noopener" aria-label="Открыть макет стенда крупно в новой вкладке">
     <img src="<?php echo esc_url( $paymo_images . 'expo.webp' ); ?>" alt="Стенд PAYMO с объёмным логотипом, тележкой и чеком слева, рядом ролл-ап о платформе" width="2400" height="1098" loading="lazy" decoding="async">
    </a>
    <a class="pm-detail" href="<?php echo esc_url( $paymo_images . 'receipt.webp' ); ?>" target="_blank" rel="noopener">
     <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10" cy="10" r="7.5"/><path d="M15.5 15.5 22 22M6 10h8M10 6v8"/></svg>
     Рассмотреть чек
    </a>
   </div>
   <dialog class="pm-receipt" aria-label="Макет чека для ECOM Expo">
    <form method="dialog"><button aria-label="Закрыть чек" autofocus><svg aria-hidden="true"><use href="#cross"/></svg></button></form>
    <img src="<?php echo esc_url( $paymo_images . 'receipt.webp' ); ?>" alt="Макет кассового чека со списком услуг платёжной системы" width="596" height="2000" loading="lazy">
   </dialog>
  </div>
 </section>
 <div class="wrap">
  <article class="specialty case-specialty" aria-labelledby="specialty-title">
   <div class="specialty-heading"><h3 id="specialty-title">Фирменный стиль<br>для вашего проекта</h3></div>
   <div class="specialty-copy">
    <p>Где ваши клиенты впервые увидят логотип? Обсудим, как будет выглядеть ваш бренд на сайте, в печати или на выставке. Вместе выберем, с каких носителей начать.</p>
   </div>
   <a class="pill" href="#contacts">Обсудить проект <svg aria-hidden="true"><use href="#diagonal"/></svg></a>
  </article>
 </div>
 <?php get_template_part( 'template-parts/case-more' ); ?>
</main>
