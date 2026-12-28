<?php
defined( 'ABSPATH' ) || exit;
$pb_base = GREENDIZ_URI . '/assets/images/cases/payberry/';
?>
<main class="payberry-case">
 <div class="wrap">
  <section class="pb-hero" aria-labelledby="pb-title">
   <div class="case-heading">
    <a class="case-back" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>"><svg aria-hidden="true"><use href="#chevron"/></svg>Все проекты</a>
    <h1 id="pb-title"><img src="<?php echo esc_url( $pb_base . 'logo.png' ); ?>" width="416" height="100" alt="PayBerry"></h1>
    <?php greendiz_case_tags( $case_id ); ?>
    <p>Как принять оплату картой у&nbsp;двери покупателя? Курьеру достаточно смартфона и&nbsp;карманного терминала.</p>
    <a class="pill" href="#pb-story">О проекте <svg aria-hidden="true"><use href="#arrow-down"/></svg></a>
   </div>
   <div class="pb-stage">
    <img class="pb-fallback" src="<?php echo esc_url( greendiz_project_cover_url( 'payberry' ) ); ?>" alt="Карта PayBerry перед считывателем мобильного терминала">
    <button class="pb-demo" type="button" hidden aria-label="Вставить карту в терминал. Демонстрация">
     <span class="pb-axis" aria-hidden="true">
      <img src="<?php echo esc_url( $pb_base . 'card.svg' ); ?>" class="pb-card" alt="">
      <img src="<?php echo esc_url( $pb_base . 'reader.webp' ); ?>" class="pb-terminal" alt="">
      <img src="<?php echo esc_url( $pb_base . 'paid.webp' ); ?>" class="pb-terminal pb-paid" alt="">
     </span>
     <span class="pb-invite"><svg aria-hidden="true" viewBox="0 0 60 36" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M58 30Q15 36 4 4M2 17 4 4l12 5"/></svg><span>Вставить карту</span></span>
    </button>
    <span class="pb-live" aria-live="polite"></span>
   </div>
  </section>
  <dl class="case-summary" id="pb-story">
   <div><dt>Проект</dt><dd>PayBerry, мобильный эквайринг</dd></div>
   <div><dt>Задача</dt><dd>Показать продавцу, как принять платёж на&nbsp;выезде и найти его в отчёте</dd></div>
   <div><dt>Что сделано</dt><dd>Редизайн лендинга, экраны приложения и&nbsp;личного кабинета, презентация</dd></div>
  </dl>

  <section class="pb-chapter" aria-labelledby="pb-web">
   <div class="pb-story">
    <h2 id="pb-web">Терминал<br> на сайте<span>.</span></h2>
    <p>Продавец может оценить, подойдёт ли терминал его курьерам, ещё до&nbsp;встречи с&nbsp;менеджером. Для этого я вынесла на&nbsp;первый экран пробную оплату, а&nbsp;следом показала, когда понадобится телефон и&nbsp;как отправить покупателю чек.</p>
   </div>
   <div class="pb-web" data-pb-gallery="Лендинг">
    <a href="<?php echo esc_url( $pb_base . 'intro.webp' ); ?>"><img src="<?php echo esc_url( $pb_base . 'intro.webp' ); ?>" width="1440" height="810" loading="lazy" alt="Первый экран лендинга на компьютере"></a>
    <a href="<?php echo esc_url( $pb_base . 'sign.webp' ); ?>"><img src="<?php echo esc_url( $pb_base . 'sign.webp' ); ?>" width="414" height="724" loading="lazy" alt="Мобильная версия лендинга. Как покупатель подтверждает оплату"></a>
   </div>
  </section>

  <section class="pb-chapter pb-florist" aria-labelledby="pb-order">
   <img class="pb-flowers" loading="lazy" src="<?php echo esc_url( $pb_base . 'flowers.webp' ); ?>" alt="Флорист перевязывает лентой букет красных тюльпанов">
   <div class="pb-app">
    <div class="pb-appcopy">
     <h2 id="pb-order">Один телефон<br> на двоих<span>.</span></h2>
     <p>В приложении продавец собирает заказ, а&nbsp;покупатель подтверждает сумму. Для подписи я сделала отдельный экран. Когда продавец передаёт телефон покупателю, на&nbsp;виду остаются только данные заказа и&nbsp;поле для подписи.</p>
     <div class="pb-steps" role="group" aria-label="Экраны приложения" hidden>
      <button type="button" aria-pressed="true">Заказ</button>
      <button type="button" aria-pressed="false">Подпись</button>
      <button type="button" aria-pressed="false">Чек</button>
     </div>
     <p class="pb-hint" aria-live="polite">Продавец видит состав заказа и&nbsp;может добавить упаковку или доставку. Итоговая сумма всегда рядом с&nbsp;кнопкой оплаты.</p>
    </div>
    <div class="pb-phones" data-pb-gallery="Приложение">
     <a href="<?php echo esc_url( $pb_base . 'phone0.webp' ); ?>"><img loading="lazy" width="336" height="670" src="<?php echo esc_url( $pb_base . 'phone0.webp' ); ?>" alt="Заказ № 009 на 1 250 ₽"></a>
     <a href="<?php echo esc_url( $pb_base . 'phone1.webp' ); ?>"><img loading="lazy" width="336" height="670" src="<?php echo esc_url( $pb_base . 'phone1.webp' ); ?>" alt="Подпись покупателя на экране телефона"></a>
     <a href="<?php echo esc_url( $pb_base . 'phone2.webp' ); ?>"><img loading="lazy" width="336" height="670" src="<?php echo esc_url( $pb_base . 'phone2.webp' ); ?>" alt="Выбор способа отправки чека"></a>
    </div>
   </div>
  </section>

  <section class="pb-chapter" aria-labelledby="pb-sale">
   <div class="pb-story">
    <h2 id="pb-sale">Итоги смены<br> и детали оплаты<span>.</span></h2>
    <p>Владельцу магазина важно быстро оценить выручку за&nbsp;день, а если у покупателя возник вопрос — найти конкретный платёж. Я объединила график и&nbsp;список оплат на одном экране. На компьютере детали заказа открываются сбоку, так что при сверке отчёт остаётся перед глазами.</p>
   </div>
   <div class="pb-book">
    <div class="pb-total">
     <div class="pb-steps" role="group" aria-label="Отчёт за смену" hidden>
      <button type="button" aria-pressed="false">До оплаты</button>
      <button type="button" aria-pressed="true">После оплаты</button>
      <button type="button" aria-pressed="false">Детали</button>
     </div>
     <div aria-live="polite" aria-atomic="true"><strong>19 700 ₽</strong><span>Выручка за смену · 9 продаж</span></div>
    </div>
    <div class="pb-reports" data-pb-gallery="Личный кабинет">
     <a href="<?php echo esc_url( $pb_base . 'prior.webp' ); ?>"><picture><source media="(max-width: 640px)" srcset="<?php echo esc_url( $pb_base . 'prior-small.webp' ); ?>" width="370" height="620"><img width="940" height="655" loading="lazy" src="<?php echo esc_url( $pb_base . 'prior.webp' ); ?>" alt="До оплаты букета, 8 продаж на 18 450 ₽"></picture></a>
     <a href="<?php echo esc_url( $pb_base . 'sales.webp' ); ?>"><picture><source media="(max-width: 640px)" srcset="<?php echo esc_url( $pb_base . 'sales-small.webp' ); ?>" width="370" height="620"><img width="940" height="655" loading="lazy" src="<?php echo esc_url( $pb_base . 'sales.webp' ); ?>" alt="После оплаты, 9 продаж на 19 700 ₽"></picture></a>
     <a href="<?php echo esc_url( $pb_base . 'opened.webp' ); ?>"><picture><source media="(max-width: 640px)" srcset="<?php echo esc_url( $pb_base . 'opened-small.webp' ); ?>" width="370" height="620"><img width="940" height="655" loading="lazy" src="<?php echo esc_url( $pb_base . 'opened.webp' ); ?>" alt="Оплаченный заказ № 009, состав и сумма"></picture></a>
    </div>
   </div>
  </section>

  <section class="pb-chapter" aria-labelledby="pb-talk">
   <div class="pb-story">
    <h2 id="pb-talk">Презентация<br> для переговоров<span>.</span></h2>
    <p>Для команды продаж я подготовила короткую презентацию. На&nbsp;четырёх слайдах видно, какое оборудование нужно курьеру, что делает покупатель и&nbsp;как владелец магазина проверяет выручку. После встречи менеджер может отправить эти слайды клиенту для обсуждения с&nbsp;коллегами.</p>
   </div>
   <div class="pb-deck" data-pb-gallery="Презентация">
    <a href="<?php echo esc_url( $pb_base . 'slide1.webp' ); ?>"><img loading="lazy" width="1440" height="810" src="<?php echo esc_url( $pb_base . 'slide1.webp' ); ?>" alt="Оплата картой на выезде"></a>
    <a href="<?php echo esc_url( $pb_base . 'slide2.webp' ); ?>"><img loading="lazy" width="1440" height="810" src="<?php echo esc_url( $pb_base . 'slide2.webp' ); ?>" alt="Как проходит платёж"></a>
    <a href="<?php echo esc_url( $pb_base . 'slide3.webp' ); ?>"><img loading="lazy" width="1440" height="810" src="<?php echo esc_url( $pb_base . 'slide3.webp' ); ?>" alt="Заказ в приложении"></a>
    <a href="<?php echo esc_url( $pb_base . 'slide4.webp' ); ?>"><img loading="lazy" width="1440" height="810" src="<?php echo esc_url( $pb_base . 'slide4.webp' ); ?>" alt="Продажи за день"></a>
   </div>
  </section>
  <?php get_template_part( 'template-parts/case-review', null, array( 'post_id' => $case_id ) ); ?>
  <article class="specialty case-specialty" aria-labelledby="specialty-title">
   <div class="specialty-heading"><h3 id="specialty-title">Демо прямо<br> на сайте<span>.</span></h3></div>
   <div class="specialty-copy"><p>Пришлите ссылку на&nbsp;продукт или короткую запись экрана. Предложу, какие функции стоит дать посетителям попробовать до&nbsp;покупки.</p></div>
   <a class="pill" href="#contacts">Обсудить задачу <svg aria-hidden="true"><use href="#diagonal"/></svg></a>
  </article>
 </div>
 <dialog class="pb-viewer" aria-label="Просмотр макетов">
  <form method="dialog"><button type="submit" aria-label="Закрыть" autofocus>×</button></form>
  <img alt="">
  <div><button type="button" aria-label="Предыдущий макет">←</button><span aria-live="polite"></span><button type="button" aria-label="Следующий макет">→</button></div>
 </dialog>
 <?php get_template_part( 'template-parts/case-more' ); ?>
</main>
