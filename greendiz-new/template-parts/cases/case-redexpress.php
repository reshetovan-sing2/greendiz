<?php
defined( 'ABSPATH' ) || exit;

$rx_images = GREENDIZ_URI . '/assets/images/cases/redexpress/';
$rx_steps  = array(
	array( 'Передача заказа', 'Магазин может передавать данные о заказах через API. Условия подключения и скидки команда RedExpress обсуждает с каждым магазином отдельно.', 'parcel-wrap', 'Упаковка и накладные RedExpress' ),
	array( 'Встреча с курьером', 'Покупатель выбирает удобные три часа с 9:00 до 21:00. Если планы изменились, время и адрес можно поменять через круглосуточный кол-центр.', 'couriers', 'Курьеры RedExpress у фирменного фургона' ),
	array( 'Примерка и оплата', 'Можно заказать кроссовки двух размеров, примерить обе пары и заплатить только за подходящую. Курьер примет наличные или карту.', 'fitting', 'Покупатель достаёт кроссовки из коробки для примерки' ),
	array( 'Выплата магазину', 'На следующий день после оплаты RedExpress перечисляет деньги магазину. Вторую пару курьер бесплатно вернёт на склад.', 'payment', 'Платёжный терминал курьера' ),
);
$rx_slides = array(
	1 => 'Доставка для интернет-магазинов',
	2 => 'География и сроки доставки',
	3 => 'Приём заказов и выплаты',
	4 => 'Примерка и частичный выкуп',
);
?>
<main class="redexpress-case">
 <div class="wrap">
  <section class="rx-hero" aria-labelledby="rx-title">
   <div class="case-heading">
    <a class="case-back" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>">
     <svg aria-hidden="true"><use href="#chevron"/></svg>Все проекты
    </a>
    <h1 id="rx-title"><img src="<?php echo esc_url( $rx_images . 'logo.jpg' ); ?>" width="1000" height="250" alt="RedExpress" fetchpriority="high"></h1>
    <?php greendiz_case_tags( $case_id ); ?>
    <p>Курьерская служба для интернет-магазинов. На примере одного заказа я показала, как устроены доставка, примерка и возврат.</p>
    <a class="pill" href="#rx-landing">О проекте <svg aria-hidden="true"><use href="#arrow-down"/></svg></a>
   </div>
   <div class="rx-parcel">
    <img src="<?php echo esc_url( $rx_images . 'parcel.webp' ); ?>" width="1254" height="1254" alt="Курьер протягивает посылку RedExpress" fetchpriority="high">
    <img src="<?php echo esc_url( $rx_images . 'logo.jpg' ); ?>" width="1000" height="250" alt="">
   </div>
  </section>
  <dl class="case-summary">
   <div><dt>Задача</dt><dd>Помочь владельцу магазина оценить условия доставки и оставить заявку</dd></div>
   <div><dt>Что сделано</dt><dd>Структура, тексты и адаптивный дизайн лендинга</dd></div>
   <div><dt>Для отдела продаж</dt><dd>Презентация на четырёх слайдах в стиле сайта</dd></div>
  </dl>

  <section class="rx-block" id="rx-landing" aria-labelledby="rx-first">
   <div class="rx-intro">
    <h2 id="rx-first">Первые десять<br><em>бесплатно</em></h2>
    <p>В старом макете предложение о десяти бесплатных отправлениях стояло мелким шрифтом под кнопкой. Я вынесла его в основной текст первого экрана. А вместо слайдера с машинами показала момент, когда курьер передаёт посылку в руки.</p>
   </div>
   <div class="rx-compare">
    <div class="rx-switch" role="group" aria-label="Сравнить варианты лендинга" hidden>
     <button type="button" aria-pressed="false" aria-controls="rx-old">До редизайна</button>
     <button type="button" aria-pressed="true" aria-controls="rx-new">После</button>
    </div>
    <div class="rx-stage" id="rx-old">
     <a class="rx-screen" href="<?php echo esc_url( $rx_images . 'original.webp' ); ?>" data-rx-zoom>
      <img src="<?php echo esc_url( $rx_images . 'original.webp' ); ?>" alt="Старый макет со слайдером и шестью преимуществами" width="1654" height="1224" loading="lazy">
     </a>
    </div>
    <div class="rx-stage" id="rx-new">
     <a class="rx-screen" href="<?php echo esc_url( $rx_images . 'desktop.webp' ); ?>" data-rx-zoom>
      <img src="<?php echo esc_url( $rx_images . 'desktop.webp' ); ?>" alt="Новый лендинг RedExpress. Предложение и кнопка подключения магазина" width="1920" height="1340" loading="lazy">
     </a>
     <a class="rx-phone" href="<?php echo esc_url( $rx_images . 'mobile.webp' ); ?>" data-rx-zoom>
      <img src="<?php echo esc_url( $rx_images . 'mobile.webp' ); ?>" alt="Мобильная версия с условиями доставки под фотографией посылки" width="780" height="2071" loading="lazy">
     </a>
    </div>
   </div>
  </section>

  <section class="rx-block rx-order" aria-labelledby="rx-order-title">
   <div class="rx-intro">
    <h2 id="rx-order-title">Один заказ,<br><em>две пары</em></h2>
    <p>Покупатель заказал два размера кроссовок, а после примерки оставил одну пару. Кто заберёт вторую и когда магазин получит деньги? Я разбила путь заказа на четыре этапа и на каждом ответила на вопросы о доставке.</p>
   </div>
   <div class="rx-route">
    <div class="rx-steps">
     <?php foreach ( $rx_steps as $rx_index => $rx_step ) : ?>
      <details name="rx-route"<?php echo 0 === $rx_index ? ' open' : ''; ?>>
       <summary><span aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $rx_index + 1 ) ); ?></span><?php echo esc_html( $rx_step[0] ); ?></summary>
       <p><?php echo esc_html( $rx_step[1] ); ?></p>
      </details>
     <?php endforeach; ?>
    </div>
    <div class="rx-scenes">
     <?php foreach ( $rx_steps as $rx_index => $rx_step ) : ?>
      <img src="<?php echo esc_url( $rx_images . $rx_step[2] . '.webp' ); ?>" alt="<?php echo esc_attr( $rx_step[3] ); ?>" loading="lazy"<?php echo 0 === $rx_index ? '' : ' hidden'; ?>>
     <?php endforeach; ?>
    </div>
   </div>
  </section>

  <section class="rx-block rx-pitch" aria-labelledby="rx-pitch-title">
   <div class="rx-intro">
    <h2 id="rx-pitch-title">Презентация<br><em>для магазинов</em></h2>
    <p>Для первой встречи с магазином я сократила рассказ до четырёх слайдов. Начала с условий пробной доставки, затем показала географию и сроки, порядок расчётов и пример с частичным выкупом.</p>
   </div>
   <div class="rx-gallery">
    <div class="rx-pages">
     <?php foreach ( $rx_slides as $rx_number => $rx_label ) : ?>
      <a id="rx-page-<?php echo (int) $rx_number; ?>" href="<?php echo esc_url( $rx_images . 'slide-' . $rx_number . '.webp' ); ?>" data-rx-zoom>
       <img src="<?php echo esc_url( $rx_images . 'slide-' . $rx_number . '.webp' ); ?>" width="1600" height="900" loading="lazy" alt="<?php echo esc_attr( $rx_label ); ?>">
      </a>
     <?php endforeach; ?>
    </div>
    <div class="rx-toc" role="group" aria-label="Выбор слайда" hidden>
     <?php foreach ( $rx_slides as $rx_number => $rx_label ) : ?>
      <button type="button" aria-controls="rx-page-<?php echo (int) $rx_number; ?>"><span><?php echo esc_html( sprintf( '%02d', $rx_number ) ); ?></span><?php echo esc_html( $rx_label ); ?></button>
     <?php endforeach; ?>
    </div>
   </div>
  </section>

  <?php get_template_part( 'template-parts/case-review', null, array( 'post_id' => $case_id ) ); ?>
  <article class="specialty case-specialty" aria-labelledby="specialty-title">
   <div class="specialty-heading"><h3 id="specialty-title">Лендинг для<br>вашей услуги</h3></div>
   <div class="specialty-copy"><p>Что чаще всего спрашивают клиенты перед заказом? Расскажите, как вы им отвечаете. Я помогу собрать из этих ответов страницу и презентацию для встреч.</p></div>
   <a class="pill" href="#contacts">Обсудить проект <svg aria-hidden="true"><use href="#diagonal"/></svg></a>
   <img class="rx-cta-photo" src="<?php echo esc_url( $rx_images . 'parcel-wrap.webp' ); ?>" alt="" width="892" height="546" loading="lazy">
  </article>
 </div>
 <?php get_template_part( 'template-parts/case-more' ); ?>
 <dialog class="rx-viewer" aria-label="Просмотр макетов">
  <div class="rx-canvas"><img alt=""></div>
  <div class="rx-tools">
   <button type="button" data-rx-prev aria-label="Предыдущий макет"><svg aria-hidden="true"><use href="#chevron"/></svg></button>
   <span aria-live="polite"></span>
   <button type="button" data-rx-next aria-label="Следующий макет"><svg aria-hidden="true"><use href="#chevron"/></svg></button>
   <button type="button" data-rx-scale aria-label="Увеличить" aria-pressed="false">+</button>
   <button type="button" data-rx-close aria-label="Закрыть" autofocus>×</button>
  </div>
 </dialog>
</main>
