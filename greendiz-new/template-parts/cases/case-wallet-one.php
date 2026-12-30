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
	'partner' => array( 'Партнёрская программа', 1275 ),
	'promo'   => array( 'Совместные акции', 1275 ),
	'ride'    => array( 'Голосование за видеоролики с велопарада', 1118 ),
	'ring'    => array( 'Конкурс озвучки с Wrestle-1', 1154 ),
);
$w1_slides = array(
	'Единая касса для интернет-магазинов. Цифра один из пиктограмм и логотипов',
	'Личный кабинет «Единой кассы» на экране ноутбука',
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
    <p>Wallet One — платёжная система, с&nbsp;командой которой я работала долгое время. Вместе мы выпустили шесть лендингов и&nbsp;серию рассылок, подготовили презентации и&nbsp;материалы для трёх выставок.</p>
    <a class="pill" href="#w1-web">К лендингам <svg aria-hidden="true"><use href="#arrow-down"/></svg></a>
   </div>
   <a class="w1-showcase" href="#w1-web" aria-label="Смотреть лендинги Wallet One">
    <span><img src="<?php echo esc_url( $w1_base . 'partner-screen.webp' ); ?>" width="1000" height="1275" fetchpriority="high" alt="Лендинг партнёрской программы «Прибыль пополам!»"></span>
    <span><img src="<?php echo esc_url( $w1_base . 'ride-screen.webp' ); ?>" width="1000" height="1118" alt="Конкурс видеороликов с велопарада"></span>
   </a>
  </section>
  <dl class="case-summary">
   <div><dt>Веб-дизайн</dt><dd>6 лендингов и&nbsp;5 HTML-писем для&nbsp;рассылок</dd></div>
   <div><dt>Презентации и выставки</dt><dd>8 презентаций, оформление для&nbsp;3&nbsp;выставок</dd></div>
   <div><dt>Полиграфия и промопродукция</dt><dd>2 буклета, 4 листовки и&nbsp;8&nbsp;промопродуктов</dd></div>
  </dl>

  <section class="w1-section" id="w1-web" aria-labelledby="w1-web-title">
   <div class="w1-intro">
    <h2 id="w1-web-title">От партнёрской<br> программы<br> до конкурсов</h2>
    <p>Для партнёрской программы, франшизы и&nbsp;совместных акций с&nbsp;магазинами я делала отдельные страницы. Ещё два лендинга посвятили конкурсам. В&nbsp;одном зрители голосовали за&nbsp;лучшее видео с&nbsp;велопарада, в&nbsp;другом участники придумывали озвучку для роликов с&nbsp;японским рестлингом.</p>
   </div>
   <div class="w1-sites" data-gallery="Лендинги">
    <?php foreach ( $w1_sites as $w1_file => list( $w1_label, $w1_height ) ) : ?>
     <a href="<?php echo esc_url( $w1_base . $w1_file . '.webp' ); ?>">
      <span><?php echo esc_html( $w1_label ); ?><svg aria-hidden="true"><use href="#diagonal"/></svg></span>
      <img src="<?php echo esc_url( $w1_base . $w1_file . '-screen.webp' ); ?>" width="1000" height="<?php echo (int) $w1_height; ?>" loading="lazy" decoding="async" alt="<?php echo esc_attr( 'Открыть лендинг «' . $w1_label . '» целиком' ); ?>">
     </a>
    <?php endforeach; ?>
   </div>
  </section>
 </div>

 <section class="w1-section w1-mail" aria-labelledby="w1-email">
  <div class="wrap">
   <div class="w1-copy">
    <h2 id="w1-email">Письма<br> Wallet One</h2>
    <p>Для владельцев кошелька я сделала письмо с&nbsp;пошаговой инструкцией по&nbsp;привязке карты. Для владельцев магазинов — приглашение на&nbsp;тренинг по&nbsp;продажам в&nbsp;интернете.</p>
   </div>
   <div class="w1-letters" data-gallery="Письма">
    <a href="<?php echo esc_url( $w1_base . 'card.webp' ); ?>"><img src="<?php echo esc_url( $w1_base . 'card.webp' ); ?>" width="900" height="3297" loading="lazy" decoding="async" alt="Письмо о привязке банковской карты к Единому кошельку"></a>
    <a href="<?php echo esc_url( $w1_base . 'webinar.webp' ); ?>"><img src="<?php echo esc_url( $w1_base . 'webinar.webp' ); ?>" width="900" height="1937" loading="lazy" decoding="async" alt="Приглашение на онлайн-тренинг по продажам в интернете"></a>
   </div>
  </div>
 </section>

 <div class="wrap">
  <section class="w1-section" aria-labelledby="w1-deck">
   <div class="w1-intro">
    <h2 id="w1-deck">«Единая касса»<br> на слайдах</h2>
    <p>Для продуктов Wallet One я оформила восемь презентаций. На&nbsp;титульном слайде «Единой кассы» единица из&nbsp;логотипа складывается из&nbsp;пиктограмм и&nbsp;знаков платёжных систем. На&nbsp;слайдах о&nbsp;личном кабинете можно рассмотреть детали интерфейса под лупой.</p>
   </div>
   <div class="w1-slides" data-gallery="Презентация">
    <?php foreach ( $w1_slides as $w1_index => $w1_alt ) : ?>
     <a href="<?php echo esc_url( $w1_base . 'slide-' . $w1_index . '.webp' ); ?>"><img src="<?php echo esc_url( $w1_base . 'slide-' . $w1_index . '.webp' ); ?>" width="1440" height="1018" loading="lazy" decoding="async" alt="<?php echo esc_attr( $w1_alt ); ?>"></a>
    <?php endforeach; ?>
   </div>
  </section>

  <section id="w1-book" class="w1-section w1-book" aria-labelledby="w1-print">
   <div class="w1-intro">
    <h2 id="w1-print">Буклет<br> о Wallet One</h2>
    <div>
     <p>В одном из двух буклетов собраны продукты Wallet One. На&nbsp;развороте о&nbsp;«Единой кассе» я поставила рядом форму оплаты для покупателя и&nbsp;личный кабинет магазина. Пояснения к&nbsp;обоим экранам вынесла на&nbsp;поля.</p>
     <div class="w1-pager" hidden>
      <button type="button" class="w1-play" aria-controls="w1-spreads" aria-label="Остановить смену разворотов">
       <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M6 4h4v16H6zm8 0h4v16h-4z"/></svg>
       <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor" hidden><path d="M6 3v18l15-9z"/></svg>
      </button>
      <button type="button" aria-label="Предыдущий разворот" aria-controls="w1-spreads" data-step="-1"><svg aria-hidden="true"><use href="#chevron"/></svg></button>
      <span aria-atomic="true"></span>
      <button type="button" aria-label="Следующий разворот" aria-controls="w1-spreads" data-step="1"><svg aria-hidden="true"><use href="#chevron"/></svg></button>
     </div>
    </div>
   </div>
   <div class="w1-spreads" id="w1-spreads" data-gallery="Буклет">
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
    <h2 id="w1-expo">Стенды для<br> ECOM Expo</h2>
    <p>За время сотрудничества я оформила материалы для трёх выставок. Здесь — два стенда для ECOM Expo. На&nbsp;белом представили приём платежей вместе с&nbsp;доставкой, на&nbsp;чёрном — «Единую кассу». Кроме стендов, для выставки я сделала роллапы.</p>
   </div>
   <div class="w1-expo" data-gallery="ECOM Expo">
    <a href="<?php echo esc_url( $w1_base . 'expo.webp' ); ?>"><img src="<?php echo esc_url( $w1_base . 'expo.webp' ); ?>" width="1529" height="775" loading="lazy" decoding="async" alt="Два стенда Wallet One с экранами и оранжевыми стойками для ECOM Expo"></a>
   </div>
  </section>

  <?php get_template_part( 'template-parts/case-review', null, array( 'post_id' => $case_id ) ); ?>
  <article class="specialty case-specialty" aria-labelledby="specialty-title">
   <div class="specialty-heading"><h3 id="specialty-title">Нужен сайт<br> или лендинг?</h3></div>
   <div class="specialty-copy"><p>Расскажите, что вы предлагаете и&nbsp;для кого. Я помогу выбрать формат сайта, продумаю структуру и&nbsp;доведу проект до&nbsp;запуска.</p></div>
   <a class="pill" href="#contacts">Обсудить сайт <svg aria-hidden="true"><use href="#diagonal"/></svg></a>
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
