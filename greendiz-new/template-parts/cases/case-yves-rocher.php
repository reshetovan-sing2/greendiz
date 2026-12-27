<?php
defined( 'ABSPATH' ) || exit;

$yr_base = GREENDIZ_URI . '/assets/images/cases/yves-rocher/';
$yr_pages = array(
	'01' => 'Новогодний выпуск',
	'04' => 'Уход за лицом',
	'05' => 'Увлажнение и очищение',
	'08' => 'Коллекция ароматов',
	'09' => 'Цветочные ароматы',
	'10' => 'Праздничная коллекция',
	'11' => 'Новогодние наборы',
	'16' => 'Подарки к заказу',
);
$yr_gifts = array(
	'12 000' => 'Бесплатная доставка',
	'15 000' => 'Скидка 30% по промокоду и подарок на выбор',
	'25 000' => 'Подарок № 3 — набор на выбор',
	'30 000' => 'Подарок № 4 — косметика или украшение',
);
$yr_mail = array(
	22 => array( 'Раскройте вашу природу', 1820 ),
	23 => array( 'Ритуал обновления для вашей кожи', 2639 ),
	21 => array( 'Красота, которой не всё равно', 2290 ),
	24 => array( 'Последний шанс', 2131 ),
);
$yr_review = greendiz_get_case_review( $case_id );
if ( ! $yr_review ) {
	foreach ( greendiz_get_default_reviews() as $yr_entry ) {
		if ( 'Yves Rocher' === $yr_entry['case_title'] ) {
			$yr_review = $yr_entry;
			break;
		}
	}
}
?>
<main class="yr-case">
 <div class="wrap">
  <section class="yr-intro" aria-labelledby="case-title">
   <div class="yr-heading">
    <div class="case-heading">
     <a class="case-back" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>"><svg aria-hidden="true"><use href="#chevron"/></svg>Все проекты</a>
     <h1 id="case-title">Yves Rocher</h1>
     <div class="case-tags"><span>Лендинг</span><span>Email</span><span>Графический дизайн</span></div>
    </div>
    <p>Из почтового ящика в&nbsp;клуб Privée. Как я перенесла предложения печатного каталога на сайт и оформила рассылки для клиентов Yves Rocher в&nbsp;Казахстане.</p>
   </div>
   <div class="yr-still" aria-hidden="true">
    <img class="yr-still-print" src="<?php echo esc_url( $yr_base . 'flower.webp' ); ?>" alt="">
    <img class="yr-still-screen" src="<?php echo esc_url( GREENDIZ_URI . '/assets/images/yves-rocher-landing.webp' ); ?>" fetchpriority="high" alt="">
    <img class="yr-still-mail" src="<?php echo esc_url( GREENDIZ_URI . '/assets/images/yves-rocher-email-body.webp' ); ?>" alt="">
   </div>
   <dl class="case-summary">
    <div><dt>Клиент</dt><dd>Yves Rocher, французский бренд растительной косметики и парфюмерии</dd></div>
    <div><dt>Задача</dt><dd>Помочь постоянным клиентам найти в онлайне привычные скидки и подарки.</dd></div>
    <div><dt>Моя роль</dt><dd>Дизайн и подготовка каталогов к печати, проектирование лендинга, дизайн и адаптивная вёрстка писем.</dd></div>
   </dl>
  </section>

  <section class="yr-section" aria-labelledby="yr-print-title">
   <div class="yr-heading">
    <h2 id="yr-print-title"><em>8 каталогов</em><br>за два года</h2>
    <p>Клиенты получали каталог по почте. Я разработала сетку для разворотов на русском и казахском языках. Рядом с крупными фотографиями нужно было разместить цены, артикулы и условия акций. Каждый выпуск я готовила к печати.</p>
   </div>
   <div class="yr-print" role="group" aria-label="Избранные страницы новогоднего каталога">
    <div class="yr-desk">
     <div class="yr-stack" aria-hidden="true">
      <?php foreach ( array( 'spring', 'sky', 'flower' ) as $yr_cover ) : ?>
       <img loading="lazy" src="<?php echo esc_url( $yr_base . $yr_cover . '.webp' ); ?>" alt="">
      <?php endforeach; ?>
     </div>
     <div class="yr-book" data-position="front">
      <?php foreach ( array_chunk( $yr_pages, 2, true ) as $yr_leaf ) : ?>
       <div class="yr-leaf">
        <?php foreach ( $yr_leaf as $yr_number => $yr_alt ) : ?>
         <div class="yr-face">
          <img <?php if ( '01' === $yr_number ) : ?>loading="lazy" src<?php else : ?>data-src<?php endif; ?>="<?php echo esc_url( $yr_base . $yr_number . '.webp' ); ?>" alt="<?php echo esc_attr( $yr_alt ); ?>">
         </div>
        <?php endforeach; ?>
       </div>
      <?php endforeach; ?>
     </div>
    </div>
    <div class="yr-controls" hidden>
     <button class="circle" type="button" aria-label="Назад" data-prev><svg aria-hidden="true"><use href="#chevron"/></svg></button>
     <button class="yr-turn" type="button" aria-live="polite">Открыть каталог</button>
     <button class="circle" type="button" aria-label="Вперёд" data-next><svg aria-hidden="true"><use href="#chevron"/></svg></button>
    </div>
    <noscript>
     <?php foreach ( $yr_pages as $yr_number => $yr_alt ) : ?>
      <a href="<?php echo esc_url( $yr_base . $yr_number . '.webp' ); ?>"><?php echo esc_html( $yr_alt ); ?></a>
     <?php endforeach; ?>
    </noscript>
   </div>
  </section>

  <section class="yr-section" aria-labelledby="yr-club-title">
   <div class="yr-heading">
    <h2 id="yr-club-title">Как в каталоге,<br><em>только на сайте</em></h2>
    <p>Когда Yves Rocher решил отказаться от бумажных выпусков, я разработала страницу клуба Privée. Знакомая по обложке фотография встречает клиента на первом экране. Рядом — промокод и переходы к предложениям месяца.</p>
   </div>
   <div class="yr-bridge">
    <img class="yr-web" loading="lazy" width="1418" height="1226" src="<?php echo esc_url( $yr_base . 'club.webp' ); ?>" alt="Лендинг Privée с промокодом, навигацией по акциям и ссылкой на электронный каталог">
    <img class="yr-paper" loading="lazy" width="740" height="945" src="<?php echo esc_url( $yr_base . 'spring.webp' ); ?>" alt="Обложка весеннего каталога с тем же портретом">
   </div>
   <div class="yr-gifts">
    <div class="yr-copy">
     <h3>Больше заказ —<br>больше подарков</h3>
     <p>Я сгруппировала подарки по сумме заказа. Так покупатель может сравнить предложения и решить, стоит ли добавить что-то в корзину.</p>
     <fieldset hidden>
      <legend>Выберите сумму заказа</legend>
      <?php foreach ( $yr_gifts as $yr_amount => $yr_gift ) : ?>
       <label><input type="radio" name="yr-amount" value="<?php echo esc_attr( $yr_gift ); ?>" <?php checked( '15 000', $yr_amount ); ?>><span><?php echo esc_html( $yr_amount ); ?>&nbsp;₸</span></label>
      <?php endforeach; ?>
     </fieldset>
     <p class="yr-result" aria-live="polite"></p>
    </div>
    <div class="yr-gift-screen">
     <img loading="lazy" width="1320" height="1200" src="<?php echo esc_url( $yr_base . 'gifts.webp' ); ?>" alt="Четыре уровня подарков на странице клуба, от бесплатной доставки до набора на выбор">
     <span aria-hidden="true"></span>
    </div>
   </div>
   <div class="yr-adapt">
    <div class="yr-copy">
     <h3>Одна акция на двух экранах</h3>
     <p>На компьютере под баннером помещается целый ряд товаров. На телефоне я перестроила композицию по вертикали, а край соседней карточки подсказывает, что подборку можно листать.</p>
    </div>
    <div class="yr-screens">
     <img loading="lazy" src="<?php echo esc_url( $yr_base . 'summer.webp' ); ?>" width="1360" height="1040" alt="Десктопная версия акции «Хиты лета» с четырьмя карточками товаров">
     <img loading="lazy" src="<?php echo esc_url( $yr_base . 'mobile.webp' ); ?>" width="542" height="1580" alt="Мобильная версия той же акции с горизонтальной лентой товаров">
    </div>
   </div>
  </section>

  <section class="yr-section" aria-labelledby="yr-mail-title">
   <div class="yr-heading">
    <h2 id="yr-mail-title">Письма <em>клиентам</em></h2>
    <p>Для регулярных рассылок я сделала шаблон с заменяемыми блоками. У каждой акции свой первый экран, а предложение, подборка товаров и подарки остаются на знакомых местах.</p>
   </div>
   <div class="yr-inbox">
    <?php foreach ( $yr_mail as $yr_id => $yr_item ) : ?>
     <a class="yr-mail" href="<?php echo esc_url( $yr_base . 'email-' . $yr_id . '.webp' ); ?>" aria-label="<?php echo esc_attr( 'Открыть письмо «' . $yr_item[0] . '»' ); ?>">
      <img loading="lazy" src="<?php echo esc_url( $yr_base . 'email-' . $yr_id . '.webp' ); ?>" width="542" height="<?php echo (int) $yr_item[1]; ?>" alt="<?php echo esc_attr( $yr_item[0] ); ?>">
      <span aria-hidden="true">Читать письмо <svg><use href="#diagonal"/></svg></span>
     </a>
    <?php endforeach; ?>
   </div>
   <dialog class="yr-reader" aria-labelledby="yr-subject">
    <form method="dialog">
     <strong id="yr-subject"></strong>
     <button type="submit" class="circle" aria-label="Закрыть письмо" autofocus>×</button>
    </form>
    <div></div>
   </dialog>
  </section>

  <?php if ( $yr_review ) : ?>
   <aside class="case-review-section" aria-label="Отзыв клиента">
    <figure class="case-review-card">
     <blockquote><?php echo esc_html( $yr_review['text'] ); ?></blockquote>
     <figcaption>
      <?php if ( $yr_review['photo_url'] ) : ?>
       <img loading="lazy" src="<?php echo esc_url( $yr_review['photo_url'] ); ?>" alt="">
      <?php endif; ?>
      <div><strong><?php echo esc_html( $yr_review['author_name'] ); ?></strong><span><?php echo esc_html( $yr_review['author_role'] ); ?></span></div>
     </figcaption>
    </figure>
   </aside>
  <?php endif; ?>
  <article class="specialty case-specialty" aria-labelledby="specialty-title">
   <div class="specialty-heading"><h3 id="specialty-title">От печатного каталога до сайта и рассылок</h3></div>
   <div class="specialty-copy"><p>Помогу сохранить узнаваемый стиль бренда на бумаге и на экране. Разработаю макеты под ваши задачи и подготовлю их к печати, публикации или отправке.</p></div>
   <a class="pill" href="#contacts">Обсудить проект <svg aria-hidden="true"><use href="#diagonal"/></svg></a>
  </article>
 </div>
 <?php get_template_part( 'template-parts/case-more' ); ?>
</main>
