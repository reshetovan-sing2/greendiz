<?php
defined( 'ABSPATH' ) || exit;

$vt_images = GREENDIZ_URI . '/assets/images';
$review = greendiz_get_case_review( $case_id );
if ( ! $review ) {
	foreach ( greendiz_get_default_reviews() as $entry ) {
		if ( 'Ветрено' === $entry['case_title'] ) {
			$review = $entry;
			break;
		}
	}
}
$related_ids = get_posts(
	array(
		'post_type'      => 'portfolio',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'post__not_in'   => array( $case_id ),
		'fields'         => 'ids',
		'no_found_rows'  => true,
	)
);
?>
<main class="vetreno-case">
<div class="wrap vt">
<div class="vt-intro">
<div>
<div class="case-heading">
 <a class="case-back" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>">
  <svg aria-hidden="true"><use href="#chevron"/></svg>
  <span>Все проекты</span>
 </a>
 <h1>Ветрено</h1>
 <div class="case-tags">
  <span>Многостраничный сайт</span>
  <span>Бронирование</span>
 </div>
</div>
<p>Сайт глэмпинга на Рыбинском море. Здесь можно выбрать домик, спланировать отдых и забронировать проживание.</p>
<div class="facts">
<div><strong>23 га</strong>территория комплекса</div>
<div><strong>14+</strong>вариантов проживания</div></div>
<div class="links"><a href="#vt-story">О проекте ↓</a><a href="https://vetrenocamp.ru/">Открыть сайт ↗</a></div></div>
<div class="vt-stage">
<img decoding="async" fetchpriority="high" src="<?php echo esc_url( $vt_images . '/vetreno-booking.webp' ); ?>" alt="Главная с формой подбора номеров">
<img decoding="async" src="<?php echo esc_url( $vt_images . '/vetreno-sphere.webp' ); ?>" alt="Мобильная карточка сферы"></div></div>
<dl class="case-summary">
 <div>
  <dt>Что сделано</dt>
  <dd>Структура, прототипы, тексты, дизайн и разработка</dd>
 </div>
 <div>
  <dt>Формат</dt>
  <dd>Многостраничный сайт на WordPress с онлайн-бронированием через Bnovo</dd>
 </div>
 <div>
  <dt>Особенность</dt>
  <dd>Команда глэмпинга сама меняет фотографии, афишу и спецпредложения к каждому сезону</dd>
 </div>
</dl>
<section id="vt-story">
<div>
<h2>От лендинга<br>до сервиса</h2>
<div class="ten"><strong>10</strong><span>лет совместной<br>работы</span></div></div>
<div class="copy">
<p>Когда мы начинали, «Ветрено» хватало одной страницы. С каждым годом появлялись новые домики, развлечения и события. Гостям стало важно сравнить варианты и заранее спланировать поездку.</p>
<p>Я вела проект с самого начала. Продумывала структуру и прототипы, писала тексты, занималась дизайном и разработкой на WordPress.</p></div>
</section>
<section>
<div class="season-intro">
<h2>Три сезона<br>на большой воде</h2>
<p>Каждый год у «Ветрено» новые фотографии и предложения. Я предусмотрела ручное обновление сайта к сезону. Посмотрите, как вместе с видом на берег меняются программа отдыха и баннеры.</p></div>
<div class="seasons">
<div class="calendar" role="radiogroup" aria-label="Время года">
<label><input type="radio" name="vt-season" checked><svg viewBox="0 0 32 32"><circle cx="16" cy="16" r="7"/><path d="M16 1v4m0 22v4M1 16h4m22 0h4M5 5l3 3m16 16 3 3M5 27l3-3M24 8l3-3"/></svg>Лето
</label>
<label><input id="vt-mid" type="radio" name="vt-season"><svg viewBox="0 0 32 32"><path d="M7 25C-4 8 20 9 27 3c0 17-4 27-20 22ZM3 30l17-17m-8 9v-7m3 3h6"/></svg>Демисезон
</label>
<label><input id="vt-winter" type="radio" name="vt-season"><svg viewBox="0 0 32 32"><path d="M16 1v30M3 8l26 16M3 24 29 8M12 4l4 4 4-4M12 28l4-4 4 4M3 13l6-2-1-6m21 8-6-2 1-6M3 19l6 2-1 6m21-8-6 2 1 6"/></svg>Зима
</label></div>
<div class="seasonbody">
<div class="vista"><small>Главная страница</small>
<div class="photo" role="img" aria-label="Сфера и купель у воды"></div></div>
<div class="stay"><small>Сезонные активности</small>
<div class="ticket" aria-live="polite">
<article class="sum"><span>Лето</span>
<div>
<h3>Детские лагеря</h3>
<p>Летние смены на берегу моря</p></div>
</article>
<article class="aut"><span>Весна<br>и осень</span>
<div>
<h3>Фестивали</h3>
<p>Музыка и встречи на природе</p></div>
</article>
<article class="win"><span>Зима</span>
<div>
<h3>Новый год</h3>
<p>Праздничные заезды за городом</p></div>
</article></div></div>
<div class="promo"><small>Баннер спецпредложения</small>
<div class="vt-offers" aria-live="polite">
<article class="sum">
<img decoding="async" loading="lazy" class="artwork" src="<?php echo esc_url( $vt_images . '/cases/vetreno/summer.webp' ); ?>" alt="">
<h3>Утро на сапе</h3>
<p>Возьмите доску напрокат и посмотрите на мыс с воды.</p>
</article>
<article class="aut">
<img decoding="async" loading="lazy" class="artwork" src="<?php echo esc_url( $vt_images . '/cases/vetreno/autumn.webp' ); ?>" alt="">
<h3>Три дня по&nbsp;цене двух</h3>
<p>Акция для лоджей и коттеджей в будни.</p>
</article>
<article class="win">
<img decoding="async" loading="lazy" class="artwork" src="<?php echo esc_url( $vt_images . '/cases/vetreno/winter.webp' ); ?>" alt="">
<h3>В горячую купель</h3>
<p>Воду на террасе подогревают даже в мороз.</p>
</article>
</div></div></div></div>
</section>
<section class="rooms housing">
<div>
<h2>Выбор домика</h2>
<p>Я разделила варианты проживания по типам. В каталоге можно сравнить домики, а на странице каждого — рассмотреть интерьер и проверить свободные даты.</p>
<div class="questions">
<button type="button" aria-expanded="true" aria-controls="answer0">Каталог проживания</button>
<div class="answer" id="answer0">
<div>
<p>Площадь, вместимость и особенности домиков видны уже в каталоге. Гость может сузить выбор, не открывая каждую страницу.</p></div></div>
<button type="button" aria-expanded="false" aria-controls="answer1">Карточка лоджа</button>
<div class="answer" id="answer1">
<div>
<p>В карточке «Панорама Ривер» я показала лодж снаружи и внутри. Рядом с фотографиями разместила описание, время заезда и условия проживания с питомцами.</p></div></div>
<button type="button" aria-expanded="false" aria-controls="answer2">Акции и подарки</button>
<div class="answer" id="answer2">
<div>
<p>В отдельном блоке я показала условия акции в будни и возможность подарить отдых с открытой датой.</p></div></div></div></div>
<div class="carousel">
<div class="track" aria-live="polite">
<img decoding="async" loading="lazy" src="<?php echo esc_url( $vt_images . '/cases/vetreno/catalog.webp' ); ?>" alt="Десктопный каталог вариантов проживания" width="1400" height="950">
<img decoding="async" loading="lazy" src="<?php echo esc_url( $vt_images . '/cases/vetreno/room.webp' ); ?>" alt="Лодж Панорама Ривер и детали карточки" width="1400" height="950" hidden>
<img decoding="async" loading="lazy" src="<?php echo esc_url( $vt_images . '/cases/vetreno/offers.webp' ); ?>" alt="Акция и подарочный сертификат" width="1400" height="950" hidden>
</div>
<div class="controls">
<button type="button" aria-label="Назад"><svg viewBox="0 0 100 22" aria-hidden="true"><path d="M1 11h96m-10-9q2 7 10 9-8 2-10 9"/></svg></button>
<button type="button" aria-label="Вперёд"><svg viewBox="0 0 100 22" aria-hidden="true"><path d="M1 11h96m-10-9q2 7 10 9-8 2-10 9"/></svg></button></div></div>
</section>
<section class="rooms leisure">
<div class="carousel">
<div class="track">
<div class="handset" data-pos="0">
<img decoding="async" loading="lazy" src="<?php echo esc_url( $vt_images . '/vetreno-entertainment.webp' ); ?>" alt="Каталог занятий"></div>
<div class="handset" data-pos="1">
<img decoding="async" loading="lazy" src="<?php echo esc_url( $vt_images . '/vetreno-rental.webp' ); ?>" alt="Прокат инвентаря"></div>
<div class="handset" data-pos="2">
<div class="afisha" role="img" aria-label="Афиша мероприятий"></div></div>
</div>
<div class="controls">
<button type="button" aria-label="Назад"><svg viewBox="0 0 100 22" aria-hidden="true"><path d="M1 11h96m-10-9q2 7 10 9-8 2-10 9"/></svg></button>
<button type="button" aria-label="Вперёд"><svg viewBox="0 0 100 22" aria-hidden="true"><path d="M1 11h96m-10-9q2 7 10 9-8 2-10 9"/></svg></button></div></div>
<div>
<h2>Занятия и афиша</h2>
<p>Одни гости решают, чем заняться, уже на месте. Другие приезжают ради конкретного события. Для каждого сценария я продумала свой путь.</p>
<div class="questions">
<button type="button" aria-expanded="true" aria-controls="activity0">Каталог занятий</button>
<div class="answer" id="activity0">
<div>
<p>Собрала развлечения в каталог с фотографиями и фильтрами, чтобы гости могли выбрать занятие по сезону и интересам.</p></div></div>
<button type="button" aria-expanded="false" aria-controls="activity1">Прокат</button>
<div class="answer" id="activity1">
<div>
<p>Рядом с фотографиями инвентаря разместила цены. Так можно заранее сравнить варианты и прикинуть бюджет.</p></div></div>
<button type="button" aria-expanded="false" aria-controls="activity2">Афиша</button>
<div class="answer" id="activity2">
<div>
<p>Для лагерных смен, фестивалей и концертов я сделала отдельную афишу. Гости могут выбрать событие, а уже под него — даты поездки.</p></div></div></div></div>
</section>
<section class="show blue">
<div class="copy">
<h2>От выбора<br><i>к бронированию</i></h2>
<p>Я подключила Bnovo. Гость может начать с дат на главной или сначала выбрать конкретный домик и проверить доступность на его странице.</p></div>
<img decoding="async" loading="lazy" class="phone" src="<?php echo esc_url( $vt_images . '/vetreno-lodge.webp' ); ?>" alt="Форма бронирования и другие варианты размещения">
</section>

<?php if ( $review ) : ?>
 <aside aria-label="Отзыв клиента">
  <i aria-hidden="true">“</i>
  <blockquote><?php echo esc_html( $review['text'] ); ?></blockquote>
  <div class="who">
   <?php if ( $review['photo_url'] ) : ?>
    <img src="<?php echo esc_url( $review['photo_url'] ); ?>" alt="" loading="lazy">
   <?php endif; ?>
   <div><?php echo esc_html( $review['author_name'] ); ?><br><small><?php echo esc_html( $review['author_role'] ); ?></small></div>
  </div>
 </aside>
<?php endif; ?>
</div>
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
 <?php if ( $related_ids ) : ?>
  <section class="section wrap" id="more" aria-labelledby="more-title">
   <div class="section-head">
    <h2 id="more-title">Другие проекты</h2>
    <a class="section-link" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>">Все проекты</a>
   </div>
   <div class="case-more-grid">
    <?php foreach ( $related_ids as $rel_id ) : ?>
     <?php get_template_part( 'template-parts/case-card', null, array( 'post_id' => (int) $rel_id ) ); ?>
    <?php endforeach; ?>
   </div>
  </section>
 <?php endif; ?>
</main>
