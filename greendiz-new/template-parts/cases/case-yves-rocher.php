<?php
defined( 'ABSPATH' ) || exit;

$yr_base = GREENDIZ_URI . '/assets/images/cases/yves-rocher/';
$yr_pages = array(
	'flower'     => 'Обложка каталога Yves Rocher',
	'cat-7-3'    => 'Очищение и уход за кожей',
	'cat-7-4'    => 'Сияние и защита кожи',
	'summary-4'  => 'Две линии ухода за лицом',
	'cat-7-7'    => 'Уход за телом и макияж',
	'kaz-1-2'    => 'Очищение и увлажнение',
	'kaz-4-3'    => 'Уход за кожей лица',
	'kaz-5-6'    => 'Коллекция ароматов',
	'cat-7-8'    => 'Наборы и новогодние подарки',
	'r-brn1ac-4' => 'Акционные предложения',
	'16'         => 'Задняя обложка с подарками к заказу',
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
   <div class="yr-cover">
    <div class="case-heading">
     <a class="case-back" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>"><svg aria-hidden="true"><use href="#chevron"/></svg>Все проекты</a>
     <h1 id="case-title">Yves Rocher</h1>
     <div class="case-tags"><span>Лендинг</span><span>Email</span><span>Графический дизайн</span></div>
     <p>Для клиентов Yves Rocher в Казахстане я оформляла печатные каталоги, а затем перенесла предложения на сайт клуба Privée и в email-рассылки.</p>
     <a class="pill" href="#yr-print-title">Листать каталог <span aria-hidden="true">↓</span></a>
    </div>
    <div class="yr-still" aria-hidden="true">
     <img class="yr-still-print" src="<?php echo esc_url( $yr_base . 'flower.webp' ); ?>" alt="">
     <img class="yr-still-screen" src="<?php echo esc_url( GREENDIZ_URI . '/assets/images/yves-rocher-landing.webp' ); ?>" fetchpriority="high" alt="">
     <img class="yr-still-mail" src="<?php echo esc_url( GREENDIZ_URI . '/assets/images/yves-rocher-email-body.webp' ); ?>" alt="">
    </div>
   </div>
   <dl class="case-summary">
    <div><dt>Клиент</dt><dd>Yves Rocher, французский бренд растительной косметики и парфюмерии</dd></div>
    <div><dt>Задача</dt><dd>Помочь постоянным клиентам найти в онлайне привычные скидки и подарки.</dd></div>
    <div><dt>Моя роль</dt><dd>Дизайн и подготовка каталогов к печати, проектирование лендинга, дизайн и адаптивная вёрстка писем.</dd></div>
   </dl>
  </section>

  <section class="yr-section" aria-labelledby="yr-print-title">
   <div class="yr-heading">
    <h2 id="yr-print-title">8 каталогов<br>за два года</h2>
    <p>Клиенты получали каталог по почте. Я разработала сетку для разворотов на русском и казахском языках. Рядом с крупными фотографиями нужно было разместить цены, артикулы и условия акций. Каждый выпуск я готовила к печати.</p>
   </div>
   <div class="yr-print" role="group" aria-label="Избранные развороты каталогов Yves Rocher">
    <div class="yr-desk">
     <div class="yr-stack" aria-hidden="true">
      <?php foreach ( array( 'privee-cover', 'sky', '01' ) as $yr_cover ) : ?>
       <img loading="lazy" src="<?php echo esc_url( $yr_base . $yr_cover . '.webp' ); ?>" alt="">
      <?php endforeach; ?>
     </div>
     <div class="yr-book" data-position="front">
      <img loading="lazy" width="960" height="1226" src="<?php echo esc_url( $yr_base . 'flower.webp' ); ?>" alt="<?php echo esc_attr( $yr_pages['flower'] ); ?>">
     </div>
     <canvas hidden aria-hidden="true"></canvas>
    </div>
    <div class="yr-controls" hidden>
     <button class="circle" type="button" aria-label="Назад" data-prev><svg aria-hidden="true"><use href="#chevron"/></svg></button>
     <button class="yr-turn" type="button" aria-live="polite">Открыть каталог</button>
     <button class="circle" type="button" aria-label="Вперёд" data-next><svg aria-hidden="true"><use href="#chevron"/></svg></button>
    </div>
    <div class="yr-index">
     <?php foreach ( $yr_pages as $yr_number => $yr_alt ) : ?>
      <a href="<?php echo esc_url( $yr_base . $yr_number . '.webp' ); ?>"><?php echo esc_html( $yr_alt ); ?></a>
     <?php endforeach; ?>
    </div>
    <p class="yr-error" role="status"></p>
   </div>
  </section>

  <section class="yr-section" aria-labelledby="yr-club-title">
   <div class="yr-heading">
    <h2 id="yr-club-title">Как в каталоге,<br>только на сайте</h2>
    <p>Когда Yves Rocher решил отказаться от бумажных выпусков, я разработала страницу клуба Privée. Знакомая по обложке фотография встречает клиента на первом экране. Рядом — промокод и переходы к предложениям месяца.</p>
   </div>
   <div class="yr-bridge">
    <img class="yr-web" loading="lazy" width="1418" height="1226" src="<?php echo esc_url( $yr_base . 'club.webp' ); ?>" alt="Лендинг Privée с промокодом, навигацией по акциям и ссылкой на электронный каталог">
    <img class="yr-paper" loading="lazy" width="960" height="1227" src="<?php echo esc_url( $yr_base . 'privee-cover.webp' ); ?>" alt="Обложка весеннего каталога с тем же портретом">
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
     <img loading="lazy" width="1770" height="233" src="<?php echo esc_url( $yr_base . 'gift-1.webp' ); ?>" alt="От 12 000 ₸ — бесплатная доставка">
     <img loading="lazy" width="1770" height="584" src="<?php echo esc_url( $yr_base . 'gift-2.webp' ); ?>" alt="От 15 000 ₸ — скидка по промокоду и подарок">
     <img loading="lazy" width="870" height="623" src="<?php echo esc_url( $yr_base . 'gift-3.webp' ); ?>" alt="От 25 000 ₸ — набор на выбор">
     <img loading="lazy" width="870" height="623" src="<?php echo esc_url( $yr_base . 'gift-4.webp' ); ?>" alt="От 30 000 ₸ — косметика или украшение">
    </div>
   </div>
   <div class="yr-adapt">
    <div class="yr-heading">
     <h3>Клуб в телефоне</h3>
     <p>По данным аналитики, около 80% просмотров приходилось на телефоны. На первом экране я разместила промокод, а для каждой акции показала, как получить скидку или товар в подарок.</p>
    </div>
    <div class="yr-screens" role="group" aria-label="Экраны мобильной версии" tabindex="0">
     <img loading="lazy" src="<?php echo esc_url( $yr_base . 'phone-privee.webp' ); ?>" width="542" height="1090" alt="Первый экран клуба Privée со скидкой 30% по промокоду">
     <img loading="lazy" src="<?php echo esc_url( $yr_base . 'phone-offer.webp' ); ?>" width="542" height="1090" alt="Как меняется скидка с каждым товаром">
     <img loading="lazy" src="<?php echo esc_url( $yr_base . 'phone-summer.webp' ); ?>" width="542" height="1090" alt="Акция «Хиты лета» — третий товар в подарок">
    </div>
   </div>
  </section>

  <section class="yr-section yr-letters" aria-labelledby="yr-mail-title">
   <div class="yr-heading">
    <h2 id="yr-mail-title">Письма клиентам</h2>
    <p>Для регулярных рассылок я сделала шаблон с заменяемыми блоками. У каждой акции свой первый экран, а предложение, подборка товаров и подарки остаются на знакомых местах.</p>
   </div>
   <div class="yr-inbox">
    <div class="yr-fan">
     <?php foreach ( $yr_mail as $yr_id => $yr_item ) : ?>
      <a class="yr-mail" href="<?php echo esc_url( $yr_base . 'email-' . $yr_id . '.webp' ); ?>" aria-label="<?php echo esc_attr( 'Открыть письмо «' . $yr_item[0] . '»' ); ?>">
       <img loading="lazy" src="<?php echo esc_url( $yr_base . 'email-' . $yr_id . '.webp' ); ?>" width="542" height="<?php echo (int) $yr_item[1]; ?>" alt="<?php echo esc_attr( $yr_item[0] ); ?>">
      </a>
     <?php endforeach; ?>
    </div>
    <button type="button" class="yr-read section-link" hidden>Читать письмо <svg aria-hidden="true"><use href="#diagonal"/></svg></button>
   </div>
   <dialog class="yr-reader" aria-labelledby="yr-subject">
    <form method="dialog">
     <strong id="yr-subject"></strong>
     <button type="submit" class="circle" aria-label="Закрыть письмо" autofocus>×</button>
    </form>
    <div class="yr-message" tabindex="0" role="region" aria-label="Содержимое письма"></div>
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
  <article class="yr-cta" aria-labelledby="yr-cta-title">
   <div>
    <h2 id="yr-cta-title">Планируете новую кампанию?</h2>
    <p>Расскажите, что вы хотите предложить клиентам. Я помогу связать сайт, рассылку и печатные материалы общим дизайном.</p>
   </div>
   <a class="pill" href="#contacts">Обсудить проект <svg aria-hidden="true"><use href="#diagonal"/></svg></a>
  </article>
 </div>
 <?php get_template_part( 'template-parts/case-more' ); ?>
</main>
