<?php
defined( 'ABSPATH' ) || exit;

$pc_base = GREENDIZ_URI . '/assets/images/cases/paycards/';
$pc_screens = array(
	0 => 'Сумма заказа',
	1 => 'Сканирование карты',
	2 => 'Проверка реквизитов',
	3 => 'Ввод защитного кода',
	6 => 'Подтверждение оплаты',
	7 => 'Обработка платежа',
	9 => 'Платёж принят. Сохранить карту?',
	10 => 'Название карты',
	11 => 'Карта сохранена',
);
$pc_slides = array(
	'Почему неудобно вводить реквизиты вручную',
	'Как камера считывает данные карты',
	'Подтверждение оплаты и сохранение карты',
	'Подключение для разработчиков и банков',
);
?>
<main class="paycards-case">
 <div class="wrap">
  <section class="pc-cover" aria-labelledby="pc-title">
   <div class="case-heading">
    <a class="case-back" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>"><svg aria-hidden="true"><use href="#chevron"/></svg>Все проекты</a>
    <h1 id="pc-title">Pay.Cards</h1>
    <div class="case-tags"><span>Логотип</span><span>Лендинг</span><span>Интерфейс</span><span>Презентация</span></div>
    <p>Оплата картой в мобильном приложении. Наводишь камеру на&nbsp;карту, и реквизиты появляются в&nbsp;форме.</p>
    <a class="pill" href="#pc-web">О проекте <svg aria-hidden="true"><use href="#arrow-down"/></svg></a>
   </div>
   <div class="pc-photo">
    <img src="<?php echo esc_url( $pc_base . 'cover.webp' ); ?>" alt="Оранжевая карта с изображением бегущей лошади в рамке сканера" width="1250" height="795" fetchpriority="high">
    <div class="pc-frame" aria-hidden="true"><i></i><i></i><i></i><i></i><b></b></div>
    <div class="pc-result" id="pc-result" hidden>
     <span>Номер карты<strong>•••• &nbsp;•••• &nbsp;•••• &nbsp;3772</strong></span>
     <span>Владелец<strong>Alex Morgan</strong></span>
     <small>Код с оборота карты покупатель вводит сам.</small>
    </div>
    <button class="pc-scan" type="button" hidden aria-controls="pc-result" aria-expanded="false">
     <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M3 8V5q0-2 2-2h3m8 0h3q2 0 2 2v3m0 8v3q0 2-2 2h-3M8 21H5q-2 0-2-2v-3M2 12h20"/></svg>
     <span>Сканировать карту</span>
    </button>
   </div>
  </section>
  <dl class="case-summary">
   <div><dt>Проект</dt><dd>Pay.Cards, сервис мобильного эквайринга</dd></div>
   <div><dt>Задача</dt><dd>Показать, как работает оплата через камеру телефона</dd></div>
   <div><dt>Что сделано</dt><dd>Логотип, редизайн лендинга и экранов оплаты, презентация для партнёров</dd></div>
  </dl>
  <section id="pc-web" class="pc-section" aria-labelledby="pc-web-title">
   <div class="pc-intro">
    <h2 id="pc-web-title">16 цифр или<br>один клик?</h2>
    <p>Сколько времени займёт оплата, если убрать ручной ввод? На первом экране лендинга я предложила посетителям проверить это самим — отсканировать тестовую карту и пройти весь путь до оплаты. Основой для рамки сканера стал контур карты из логотипа, который я разработала для Pay.Cards. На сайте рамка привлекает внимание к демоверсии, а в приложении подсказывает, куда навести камеру.</p>
   </div>
   <div class="pc-devices" data-pc-gallery="Лендинг">
    <a href="<?php echo esc_url( $pc_base . 'desktop.webp' ); ?>"><img src="<?php echo esc_url( $pc_base . 'desktop.webp' ); ?>" alt="Лендинг Pay.Cards на компьютере" width="1920" height="1080" loading="lazy"></a>
    <a href="<?php echo esc_url( $pc_base . 'mobile.webp' ); ?>"><img src="<?php echo esc_url( $pc_base . 'mobile.webp' ); ?>" alt="Мобильная версия лендинга" width="780" height="1656" loading="lazy"></a>
   </div>
  </section>
 </div>
 <section class="pc-section pc-flow" aria-labelledby="pc-flow-title">
  <div class="wrap">
   <div class="pc-intro">
    <h2 id="pc-flow-title">От суммы<br>до оплаты</h2>
    <p>После сканирования покупатель сверяет данные и вводит защитный код. Я разделила эти шаги, чтобы перед подтверждением можно было ещё раз проверить карту. Сохранить её для следующей покупки приложение предлагает уже после оплаты.</p>
   </div>
   <div class="pc-tools" hidden>
    <div class="pc-jumps" aria-label="Этапы оплаты" role="group">
     <button type="button" data-pc-step="0">Сумма</button>
     <button type="button" data-pc-step="1">Сканирование</button>
     <button type="button" data-pc-step="3">Код</button>
     <button type="button" data-pc-step="5">Оплата и сохранение</button>
    </div>
    <div class="pc-arrows">
     <button type="button" aria-label="Предыдущий экран" data-pc-prev><svg aria-hidden="true"><use href="#chevron"/></svg></button>
     <button type="button" aria-label="Следующий экран" data-pc-next><svg aria-hidden="true"><use href="#chevron"/></svg></button>
    </div>
   </div>
   <div class="pc-rail" data-pc-gallery="Интерфейс" aria-label="Экраны оплаты" role="group">
    <?php foreach ( $pc_screens as $pc_index => $pc_caption ) : ?>
     <a href="<?php echo esc_url( $pc_base . 'screen-' . $pc_index . '.webp' ); ?>">
      <img src="<?php echo esc_url( $pc_base . 'screen-' . $pc_index . '.webp' ); ?>" alt="<?php echo esc_attr( $pc_caption ); ?>" width="648" height="1323" loading="lazy" decoding="async">
      <span aria-hidden="true"><?php echo esc_html( $pc_caption ); ?></span>
     </a>
    <?php endforeach; ?>
   </div>
  </div>
 </section>
 <div class="wrap">
  <section class="pc-section" aria-labelledby="pc-deck-title">
   <div class="pc-intro">
    <h2 id="pc-deck-title">Четыре слайда<br>для партнёров</h2>
    <p>Для банков и разработчиков я собрала короткую презентацию. Начала со знакомой задачи — ввести 16&nbsp;цифр на маленьком экране. На примере одной покупки показала, что берёт на себя камера и как подключить сервис.</p>
   </div>
   <div class="pc-slides" data-pc-gallery="Презентация">
    <?php foreach ( $pc_slides as $pc_index => $pc_caption ) : ?>
     <a href="<?php echo esc_url( $pc_base . 'slide-' . $pc_index . '.webp' ); ?>"><img src="<?php echo esc_url( $pc_base . 'slide-' . $pc_index . '.webp' ); ?>" width="1920" height="1080" alt="<?php echo esc_attr( $pc_caption ); ?>" loading="lazy" decoding="async"></a>
    <?php endforeach; ?>
   </div>
  </section>
  <article class="specialty case-specialty" aria-labelledby="specialty-title">
   <div class="specialty-heading"><h3 id="specialty-title">Покажем ваш<br>продукт в деле?</h3></div>
   <div class="specialty-copy"><p>Что ваши клиенты чаще всего спрашивают о&nbsp;продукте? Давайте покажем ответ на&nbsp;примере в&nbsp;лендинге или презентации.</p></div>
   <a class="pill" href="#contacts">Обсудить проект <svg aria-hidden="true"><use href="#diagonal"/></svg></a>
  </article>
 </div>
 <dialog class="pc-viewer" aria-label="Просмотр макетов">
  <div class="pc-view-content">
   <form method="dialog"><button aria-label="Закрыть" autofocus><svg aria-hidden="true"><use href="#cross"/></svg></button></form>
   <img alt="">
   <div class="pc-paging">
    <button type="button" data-pc-prev aria-label="Предыдущий макет"><svg aria-hidden="true"><use href="#chevron"/></svg></button>
    <span aria-live="polite"></span>
    <button type="button" data-pc-next aria-label="Следующий макет"><svg aria-hidden="true"><use href="#chevron"/></svg></button>
   </div>
  </div>
 </dialog>
 <?php get_template_part( 'template-parts/case-more' ); ?>
</main>
