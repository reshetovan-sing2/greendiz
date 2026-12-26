<?php
/**
 * Front Page Template (Homepage).
 *
 * Uses bundled theme photos directly (no admin upload required) and includes the full
 * interactive case preview modal (Vdoh breathing widget, Yves Rocher, Vetreno, Uzunkol).
 * Services, reviews, FAQ, and featured articles pull from ACF with clean built-in fallbacks.
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

get_header();

$front_id      = get_queried_object_id();
$img_uri       = GREENDIZ_URI . '/assets/images';
$portfolio_url = greendiz_get_url( 'portfolio' );
$blog_url      = greendiz_get_url( 'blog' );
$faq_url       = greendiz_get_url( 'faq' );
$contacts_url  = greendiz_get_url( 'contacts' );

// 1. Hero fields (portrait is bundled directly in the theme).
$hero_heading      = (string) greendiz_field( 'hero_heading', $front_id, 'Анастасия Гриндиз' );
$hero_intro_strong = (string) greendiz_field( 'hero_intro_strong', $front_id, "Проектирую\nинтерфейсы\nи пишу код —" );
$hero_intro_text   = (string) greendiz_field( 'hero_intro_text', $front_id, "дизайн и разработка\nсайта в одних руках." );
$portrait_url      = $img_uri . '/portrait.webp';

$project_cards = greendiz_project_cards();

// 2. Services accordion + Specialty.
$services = greendiz_field( 'services_list', $front_id, array() );
if ( ! is_array( $services ) || empty( $services ) ) {
	$services = array(
		array(
			'title'       => 'Брендинг',
			'description' => 'Собираю визуальную систему с характером: логотип, типографику, палитру и правила, по которым бренд узнаваемо выглядит на сайте, в соцсетях и печати.',
			'cta_label'   => 'Обсудить брендинг',
			'cta_url'     => '#contacts',
		),
		array(
			'title'       => 'Лендинг',
			'description' => 'Одна страница для запуска продукта, курса или события. Проектирую подачу так, чтобы за пять секунд была понятна суть и путь к заявке — без аренды конструкторов и лишнего шума.',
			'cta_label'   => 'Обсудить лендинг',
			'cta_url'     => '#contacts',
		),
		array(
			'title'       => 'Многостраничный сайт',
			'description' => 'Для бизнеса, студии или эксперта, которому тесно на одной странице. Проектирую навигацию, страницы услуг и кейсов, настраиваю удобное редактирование материалов.',
			'cta_label'   => 'Обсудить сайт',
			'cta_url'     => '#contacts',
		),
		array(
			'title'       => 'Веб-приложение',
			'description' => 'Для задач, к которым люди возвращаются: личный кабинет, бронирование или трекер. Установка на домашний экран и работа без сети.',
			'cta_label'   => 'Обсудить приложение',
			'cta_url'     => '#contacts',
		),
	);
}

$specialty_label  = (string) greendiz_field( 'specialty_label', $front_id, 'Отдельное направление' );
$specialty_title  = (string) greendiz_field( 'specialty_title', $front_id, 'Сайты для психологов' );
$specialty_desc   = (string) greendiz_field( 'specialty_description', $front_id, 'Бережные, спокойные и понятные сайты для частной практики, психотерапевтов и коучей.' );
$specialty_points = greendiz_field( 'specialty_points', $front_id, array() );
if ( ! is_array( $specialty_points ) || empty( $specialty_points ) ) {
	$specialty_points = array(
		array( 'text' => 'Структура с фокусом на доверие' ),
		array( 'text' => 'Онлайн-запись и интеграции' ),
		array( 'text' => 'Лёгкое редактирование текстов' ),
	);
}
$specialty_url = (string) greendiz_field( 'specialty_url', $front_id, 'https://psy.greendiz.ru/' );

// 3. About + Reviews pulled from selected Portfolio cases (original `tekst-opisanie` & `reviews_list`).
$about_text = (string) greendiz_field( 'tekst-opisanie', $front_id, '' );
if ( '' === $about_text ) {
	$about_text = (string) greendiz_field( 'about_text', $front_id, '' );
}
$about_stats = greendiz_field( 'about_stats', $front_id, array() );
if ( ! is_array( $about_stats ) || empty( $about_stats ) ) {
	$about_stats = array(
		array( 'number' => '10+', 'label' => 'лет опыта' ),
		array( 'number' => '60+', 'label' => 'проектов' ),
	);
}

$reviews_case_ids = greendiz_field( 'reviews_list', $front_id, array() );
if ( ! is_array( $reviews_case_ids ) || empty( $reviews_case_ids ) ) {
	$reviews_case_ids = greendiz_field( 'reviews_cases', $front_id, array() );
}
if ( ! is_array( $reviews_case_ids ) || empty( $reviews_case_ids ) ) {
	$reviews_case_ids = get_posts(
		array(
			'post_type'      => 'portfolio',
			'post_status'    => 'publish',
			'posts_per_page' => 8,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
}
$reviews = greendiz_collect_case_reviews( $reviews_case_ids );
if ( empty( $reviews ) ) {
	$reviews = greendiz_get_default_reviews();
}

// 4. Front-page FAQ (original `faq` -> `front_faq` -> FAQ page -> built-in defaults).
$front_faq = greendiz_get_front_faq( $front_id );
if ( empty( $front_faq ) ) {
	$front_faq = array(
		array(
			'question' => 'С чего начать работу над сайтом?',
			'answer'   => '<p>Расскажите, чем вы занимаетесь, кто придёт на сайт и что человек должен на нём сделать. Например, выбрать букет и оформить подписку. Этого хватит для первого разговора.</p>',
		),
		array(
			'question' => 'От чего зависят стоимость и сроки?',
			'answer'   => '<p>От количества разных страниц, готовности материалов и функций сайта. Например, для записи на занятие можно оставить ссылку на календарь или сделать выбор времени и оплату прямо на сайте. Оценю оба варианта, если вы ещё выбираете.</p>',
		),
		array(
			'question' => 'Можно начать без текстов и фотографий?',
			'answer'   => '<p>Да. Для прототипа подойдут черновики и примеры. Когда определим структуру страниц, я составлю список нужных текстов и подскажу, какие фотографии подготовить.</p>',
		),
		array(
			'question' => 'Что делать, если сайт уже есть?',
			'answer'   => '<p>Пришлите ссылку и опишите, что хотите изменить. Посмотрим, где посетители сталкиваются с трудностями. Иногда достаточно упростить меню или переработать одну страницу.</p>',
		),
		array(
			'question' => 'Как самостоятельно обновлять сайт?',
			'answer'   => '<p>Заранее обсудим, что вы хотите менять сами. Для цен, статей или новых проектов я настрою редактирование и покажу, как публиковать изменения.</p>',
		),
	);
}

// 5. Featured articles (`featured_articles` -> original `poleznye_stati` -> latest 6 posts).
$featured_article_ids = greendiz_field( 'featured_articles', $front_id, array() );
if ( ! is_array( $featured_article_ids ) || empty( $featured_article_ids ) ) {
	$featured_article_ids = array();
	$saved_articles       = greendiz_field( 'poleznye_stati', $front_id, array() );
	if ( is_array( $saved_articles ) ) {
		foreach ( $saved_articles as $row ) {
			if ( ! empty( $row['ssylka_na_statyu'] ) ) {
				$raw_art = $row['ssylka_na_statyu'];
				$art_id  = $raw_art instanceof WP_Post ? (int) $raw_art->ID : (int) $raw_art;
				if ( $art_id > 0 ) {
					$featured_article_ids[] = $art_id;
				}
			}
		}
	}
}
if ( empty( $featured_article_ids ) ) {
	$featured_article_ids = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 6,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
}
?>
<main>
 <section class="wrap hero" aria-labelledby="name">
  <h1 id="name"><?php echo esc_html( $hero_heading ); ?></h1>
  <div class="stage">
   <p class="intro"><strong><?php echo nl2br( esc_html( $hero_intro_strong ) ); ?></strong> <?php echo nl2br( esc_html( $hero_intro_text ) ); ?></p>
   <div class="portrait">
    <div class="portrait-figure">
     <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 976 979" aria-hidden="true" class="gd-back">
      <path fill="#161515" d="M681 554Q702 473 803 460C903 446 936 548 859 617L850 700Z"/>
     </svg>
     <img src="<?php echo esc_url( $portrait_url ); ?>" width="976" height="979" alt="<?php echo esc_attr( $hero_heading ); ?>" fetchpriority="high">
     <button type="button" class="cat" aria-label="Кот из кейса «Вдох». Открыть проект" aria-haspopup="dialog" aria-controls="case">
      <span class="cat-speech" aria-hidden="true">
       <span>Там можно<br>посмотреть кейс</span>
       <svg class="cat-speech-tail" viewBox="0 0 24 16" fill="none" aria-hidden="true">
        <path d="M1 0H22C18.2 5.8 12.6 11.4 5.5 14.2C7.8 9.2 6.8 4.4 1 0Z" fill="#fffdf6"/>
        <path d="M2 1.2C6.6 5.2 7.6 9.4 5.5 14.2C12.4 11.4 17.8 6.2 21.2 1.2" stroke="#161515" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
       </svg>
      </span>
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="675 220 368 390" aria-hidden="true" fill="#161515" stroke="#161515" stroke-width="4" stroke-linejoin="round" stroke-linecap="round">
       <defs>
        <path id="gd-mitten" d="M-34 3C-34-29 25-37 33-3C39 18 22 21 14 16Q4 25-8 17C-23 23-36 16-34 3Z"/>
        <g id="gd-foot" fill="#fffdf6">
         <use href="#gd-mitten"/>
         <path d="M-9 6Q-10 13-8 17M13 5Q12 11 14 16" fill="none" stroke-width="3.5"/>
        </g>
        <g id="gd-point" fill="#fffdf6">
         <path d="M-24-17C-6-24 18-21 37-12C47-7 47 4 36 8C41 14 34 22 23 19C14 27-2 27-16 21C-27 16-29 2-24-17Z"/>
         <path d="M23-2Q30 3 36 8M15 9Q20 14 23 19" fill="none" stroke-width="3.5"/>
        </g>
        <clipPath id="gd-eyes"><circle cx="-39" cy="4" r="18"/><circle cx="43" cy="4" r="18"/></clipPath>
       </defs>
       <path class="gd-arm" d="M853 509Q847 542 827 552" fill="none" stroke-width="55"/>
       <g class="gd-breath"><g class="gd-head" transform="translate(827 440) rotate(-21)">
        <path fill="#fffdf6" d="M-106 0C-107-65-59-86 0-86C62-86 108-55 106 3C105 59 58 92 0 92C-55 92-106 58-106 0Z"/>
        <path stroke="none" d="M-106 8Q-109-12-100-39L-92-98Q-91-106-84-103L-41-81Q-2-91 41-81L84-103Q91-106 92-98L101-36Q110-10 105 12C100 39 28 55 10 12Q5 0 4-36H-4Q-5-3-11 13C-28 57-100 36-106 8Z"/>
        <path fill="#969391" stroke="none" d="M-77-81L-55-69L-79-55ZM77-81L55-69L79-55Z"/>
        <path d="M-10 36Q1 34 13 36L2 46Z"/>
        <path d="M2 45V51M-39 53Q-21 71 2 51Q22 71 41 52" fill="none" stroke-width="5"/>
        <path class="gd-lids" d="M-56 3Q-40 18-22 3M26 3Q43 18 60 3" stroke="#fffdf6" stroke-width="4.5" fill="none"/>
        <g class="gd-open" opacity="0" clip-path="url(#gd-eyes)" stroke="none">
         <rect x="-60" y="-15" width="124" height="40" fill="#fffdf6"/>
         <g class="gd-gaze"><circle cx="-39" cy="4" r="12"/><circle cx="43" cy="4" r="12"/></g>
        </g>
       </g></g>
       <use href="#gd-foot" transform="translate(745 534) rotate(5)"/>
       <g class="gd-raised" transform="translate(814 559) rotate(23)">
        <use class="gd-paw-rest" href="#gd-foot"/>
        <use class="gd-paw-point" href="#gd-point" opacity="0"/>
       </g>
      </svg>
     </button>
    </div>
   </div>
   <button type="button" class="cat-note" aria-haspopup="dialog" aria-controls="case">
    <span>кот из кейса</span> <u>«Вдох»</u>
    <svg viewBox="0 0 300 160" fill="none" aria-hidden="true">
     <path d="M282 5C310 57 219 113 204 77C191 44 247 17 244 57C240 110 137 179 7 143M24 137L7 143L21 155" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
   </button>
   <a class="pill view-work" href="#work">Смотреть проекты</a>
  </div>
 </section>

 <section class="section wrap" id="work" tabindex="-1">
  <div class="section-head">
   <h2>Последние проекты</h2>
  </div>
  <div class="gallery"></div>
  <template id="project-card">
   <button type="button" class="card" aria-haspopup="dialog" aria-controls="case">
    <span class="poster" aria-hidden="true"></span>
    <span class="caption"><strong></strong><span class="case-type"></span></span>
    <span class="card-description"></span>
   </button>
  </template>
  <a class="section-link" href="<?php echo esc_url( $portfolio_url ); ?>">Все проекты</a>
 </section>

 <section class="section wrap" id="services" aria-labelledby="services-title" tabindex="-1">
  <div class="service-panel split">
   <h2 id="services-title">Услуги</h2>
   <div class="offers accordion">
    <?php foreach ( $services as $service ) : ?>
     <?php
     $s_title = (string) ( $service['title'] ?? '' );
     $s_desc  = (string) ( $service['description'] ?? '' );
     $s_cta   = (string) ( $service['cta_label'] ?? 'Обсудить проект' );
     $s_url   = (string) ( $service['cta_url'] ?? '' );
     $s_href  = '' !== $s_url ? greendiz_safe_url( $s_url ) : esc_url( $contacts_url );
     if ( '' === $s_title ) {
     	continue;
     }
     ?>
     <details>
      <summary><?php echo esc_html( $s_title ); ?></summary>
      <div class="disclosure-body">
       <p><?php echo esc_html( $s_desc ); ?></p>
       <a href="<?php echo $s_href; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped via greendiz_safe_url/esc_url. ?>"><?php echo esc_html( $s_cta ); ?></a>
      </div>
     </details>
    <?php endforeach; ?>
   </div>
  </div>

  <?php if ( '' !== $specialty_title ) : ?>
   <article class="specialty split" aria-labelledby="specialty-title">
    <div class="specialty-heading">
     <p class="specialty-label"><?php echo esc_html( $specialty_label ); ?></p>
     <h3 id="specialty-title"><?php echo esc_html( $specialty_title ); ?></h3>
    </div>
    <div class="specialty-copy">
     <p><?php echo esc_html( $specialty_desc ); ?></p>
     <?php if ( ! empty( $specialty_points ) ) : ?>
      <ul>
       <?php foreach ( $specialty_points as $pt ) : ?>
        <?php if ( ! empty( $pt['text'] ) ) : ?>
         <li><?php echo esc_html( (string) $pt['text'] ); ?></li>
        <?php endif; ?>
       <?php endforeach; ?>
      </ul>
     <?php endif; ?>
    </div>
    <?php if ( '' !== $specialty_url ) : ?>
     <a class="pill" href="<?php echo greendiz_safe_url( $specialty_url ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( 'Подробнее: ' . $specialty_title . ', откроется в новой вкладке' ); ?>">Подробнее<svg aria-hidden="true"><use href="#diagonal"/></svg></a>
    <?php endif; ?>
   </article>
  <?php endif; ?>
 </section>

 <section class="section wrap" id="about" aria-labelledby="about-title" tabindex="-1">
  <div class="about-layout">
   <div class="about-main">
    <h2 id="about-title">Обо мне</h2>
    <div class="about-copy">
     <?php if ( '' !== $about_text ) : ?>
      <?php echo wp_kses_post( $about_text ); ?>
     <?php else : ?>
      <p>Я начинаю с вопросов, которые задают ваши клиенты. Из ответов складываются структура сайта, тексты, визуальный образ и детали интерфейса.</p>
      <p>Первые эскизы показываю сразу в браузере. Можно открыть сайт на телефоне, пройти путь клиента и решить, что стоит изменить.</p>
      <p>Использую AI-инструменты там, где они ускоряют рутину. За логику, характер дизайна, скорость и предсказуемость запуска отвечаю лично.</p>
     <?php endif; ?>
    </div>
    <?php if ( ! empty( $about_stats ) ) : ?>
     <ul class="about-stats">
      <?php foreach ( $about_stats as $stat ) : ?>
       <?php if ( ! empty( $stat['number'] ) || ! empty( $stat['label'] ) ) : ?>
        <li><span><?php echo esc_html( (string) ( $stat['number'] ?? '' ) ); ?></span> <?php echo esc_html( (string) ( $stat['label'] ?? '' ) ); ?></li>
       <?php endif; ?>
      <?php endforeach; ?>
     </ul>
    <?php endif; ?>
   </div>

   <?php if ( ! empty( $reviews ) ) : ?>
    <section id="reviews" aria-label="Отзывы клиентов" aria-roledescription="карусель" tabindex="-1">
     <div class="review-stack">
      <div class="review-cards" id="review-cards">
       <?php foreach ( $reviews as $idx => $rev ) : ?>
        <?php $pos = $idx < 3 ? (string) $idx : 'rest'; ?>
        <figure class="review-card" data-pos="<?php echo esc_attr( $pos ); ?>"<?php echo $idx > 0 ? ' inert' : ''; ?>>
         <blockquote><?php echo esc_html( $rev['text'] ); ?></blockquote>
         <figcaption>
          <?php if ( '' !== $rev['photo_url'] ) : ?>
           <img class="review-avatar" src="<?php echo esc_url( $rev['photo_url'] ); ?>" width="52" height="52" alt="<?php echo esc_attr( $rev['author_name'] ); ?>" loading="lazy" decoding="async">
          <?php endif; ?>
          <div>
           <strong><?php echo esc_html( $rev['author_name'] ); ?></strong>
           <span>
            <?php echo esc_html( $rev['author_role'] ); ?>
            <?php if ( '' !== $rev['case_url'] ) : ?>
             <?php echo '' !== $rev['author_role'] ? ' · ' : ''; ?>
             <a href="<?php echo esc_url( $rev['case_url'] ); ?>"><?php echo esc_html( $rev['case_title'] ); ?></a>
            <?php endif; ?>
           </span>
          </div>
         </figcaption>
        </figure>
       <?php endforeach; ?>
      </div>
      <?php if ( count( $reviews ) > 1 ) : ?>
       <div class="review-controls">
        <span class="review-counter" aria-live="polite">1 / <?php echo esc_html( (string) count( $reviews ) ); ?></span>
        <div class="review-nav">
         <button type="button" class="circle prev" aria-controls="review-cards" aria-label="Предыдущий отзыв"><svg aria-hidden="true"><use href="#chevron"/></svg></button>
         <button type="button" class="circle next" aria-controls="review-cards" aria-label="Следующий отзыв"><svg aria-hidden="true"><use href="#chevron"/></svg></button>
        </div>
       </div>
      <?php endif; ?>
     </div>
    </section>
   <?php endif; ?>
  </div>
 </section>

 <?php if ( ! empty( $front_faq ) ) : ?>
  <section class="section wrap split" id="faq" aria-labelledby="faq-title" tabindex="-1">
   <div class="section-intro">
    <h2 id="faq-title">Частые вопросы</h2>
    <a class="section-link" href="<?php echo esc_url( $faq_url ); ?>">Все вопросы</a>
   </div>
   <div class="answers accordion">
    <?php foreach ( $front_faq as $item ) : ?>
     <?php if ( ! empty( $item['question'] ) ) : ?>
      <details>
       <summary><?php echo esc_html( (string) $item['question'] ); ?></summary>
       <div class="disclosure-body"><?php echo wp_kses_post( (string) ( $item['answer'] ?? '' ) ); ?></div>
      </details>
     <?php endif; ?>
    <?php endforeach; ?>
   </div>
  </section>
 <?php endif; ?>

 <?php if ( ! empty( $featured_article_ids ) ) : ?>
  <section class="section wrap" id="articles" tabindex="-1" aria-labelledby="articles-title" aria-roledescription="карусель">
   <div class="section-head">
    <h2 id="articles-title">Статьи</h2>
    <div class="article-controls">
     <a class="section-link" href="<?php echo esc_url( $blog_url ); ?>">Все статьи</a>
     <button type="button" class="circle prev" aria-controls="reading" aria-label="Предыдущая статья"><svg aria-hidden="true"><use href="#chevron"/></svg></button>
     <button type="button" class="circle next" aria-controls="reading" aria-label="Следующая статья"><svg aria-hidden="true"><use href="#chevron"/></svg></button>
    </div>
   </div>
   <div class="reading" id="reading">
    <?php foreach ( $featured_article_ids as $art_id ) : ?>
     <?php
     $art_id = (int) $art_id;
     if ( 'publish' !== get_post_status( $art_id ) ) {
     	continue;
     }
     $cats     = get_the_category( $art_id );
     $cat_name = ! empty( $cats ) ? $cats[0]->name : 'Статья';
     ?>
     <article>
      <a class="article-link" href="<?php echo esc_url( (string) get_permalink( $art_id ) ); ?>">
       <span><?php echo esc_html( $cat_name ); ?></span><svg aria-hidden="true"><use href="#diagonal"/></svg>
       <h3><?php echo esc_html( get_the_title( $art_id ) ); ?></h3>
      </a>
     </article>
    <?php endforeach; ?>
   </div>
  </section>
 <?php endif; ?>
</main>

<dialog id="case" aria-labelledby="case-title">
 <div class="preview-bar">
  <button type="button" class="preview-exit"><svg aria-hidden="true"><use href="#chevron"/></svg>На главную</button>
  <button type="button" class="preview-next"><span>Следующий проект</span><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M2 12h19m-8-8 8 8-8 8" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></button>
  <button type="button" class="case-close circle" aria-label="Закрыть предпросмотр" autofocus><svg aria-hidden="true"><use href="#cross"/></svg></button>
 </div>
 <div class="preview-body">
  <div class="preview-info">
   <div class="preview-kicker"></div>
   <h2 id="case-title"></h2>
   <p class="preview-lead"></p>
   <div class="screen-options" role="tablist" aria-label="Экраны проекта"></div>
   <p class="preview-note" aria-live="polite"></p>
   <a class="preview-link pill" href="<?php echo esc_url( $portfolio_url ); ?>">Смотреть кейс<svg aria-hidden="true"><use href="#diagonal"/></svg></a>
  </div>
  <div class="preview-art">
   <div class="rx-preview">
    <img src="<?php echo esc_url( $img_uri . '/cases/redexpress/desktop.webp' ); ?>" width="1920" height="1340" alt="Первый экран лендинга RedExpress" data-caption="На первом экране магазин сразу видит предложение — первые 10 отправлений бесплатно." loading="lazy" decoding="async">
    <img src="<?php echo esc_url( $img_uri . '/cases/redexpress/mobile.webp' ); ?>" width="780" height="2071" alt="Мобильная версия лендинга" data-caption="На телефоне под фотографией посылки собраны условия доставки." loading="lazy" decoding="async" hidden>
    <img src="<?php echo esc_url( $img_uri . '/cases/redexpress/slide-4.webp' ); ?>" width="1600" height="900" alt="Слайд о примерке и частичном выкупе" data-caption="В презентации объясняем частичный выкуп. Покупатель примеряет две пары, оплачивает одну, а вторую курьер возвращает магазину." loading="lazy" decoding="async" hidden>
   </div>
   <div class="lake-scene">
    <div class="lake-slide" data-caption="Гость сразу видит берег Рыбинского моря и может проверить свободные даты.">
     <img class="wave-lines" src="<?php echo esc_url( $img_uri . '/wave-lines.svg' ); ?>" alt="">
     <div class="postcard"><div><img src="<?php echo esc_url( $img_uri . '/vetreno-booking.webp' ); ?>" alt="Главная страница глэмпинга с формой бронирования" width="1200" height="760" loading="lazy" decoding="async"></div></div>
    </div>
    <div class="lake-slide lake-phones" hidden data-caption="Сфера с купелью или лодж у воды? На первом экране каждого домика — фото, цена и кнопка проверки дат.">
     <div class="lake-stage"><div class="grip"><div class="device"><img src="<?php echo esc_url( $img_uri . '/vetreno-sphere.webp' ); ?>" alt="Сфера с купелью" width="678" height="1428" loading="lazy" decoding="async"></div></div></div>
     <div class="device"><img src="<?php echo esc_url( $img_uri . '/vetreno-lodge.webp' ); ?>" alt="Страница лоджа Панорама Ривер" width="678" height="1428" loading="lazy" decoding="async"></div>
    </div>
    <div class="lake-slide lake-phones" hidden data-caption="Карточки развлечений помогают выбрать занятие, а в разделе услуг можно сравнить цены на прокат.">
     <div class="lake-stage"><div class="grip"><div class="device"><img src="<?php echo esc_url( $img_uri . '/vetreno-entertainment.webp' ); ?>" alt="Каталог развлечений" width="678" height="1428" loading="lazy" decoding="async"></div></div></div>
     <div class="device"><img src="<?php echo esc_url( $img_uri . '/vetreno-rental.webp' ); ?>" alt="Услуги и цены на прокат" width="678" height="1428" loading="lazy" decoding="async"></div>
    </div>
   </div>
   <div class="app-scene">
    <img class="app-spark" src="<?php echo esc_url( $img_uri . '/app-spark.svg' ); ?>" alt="">
    <div class="app-stage">
     <div class="grip">
      <div class="device">
       <div class="vdoh-slide vdoh-demo" data-caption="Кот задаёт спокойный темп вдоха и выдоха. Попробуйте ритм и ночную тему прямо здесь.">
        <div class="vdoh-top">
         <div class="vdoh-logo" aria-label="Вдох с котом">
          <svg class="vdoh-logo-mark" viewBox="0 0 90 32" aria-hidden="true">
           <circle cx="16" cy="18" r="11" stroke-dasharray="2 3.76"/>
           <path d="M6.67 12.17L7.9 5.6L11.53 7.95M25.33 12.17L24.1 5.6L20.47 7.95" stroke-width="1.8" stroke-linejoin="round"/>
           <circle class="dot" cx="16" cy="18" r="5.8"/>
           <text class="vdoh-logo-word" x="38" y="18.5">Вдох</text>
           <text class="vdoh-logo-sub" x="38" y="29.6">с котом</text>
          </svg>
         </div>
         <button type="button" class="vdoh-theme-btn" aria-pressed="false" aria-label="Включить ночной режим">
          <svg class="vdoh-theme-ico" viewBox="0 0 24 24" aria-hidden="true">
           <g class="sun"><circle cx="12" cy="12" r="4.2"/><path d="M12 2.2v2.2M12 19.6v2.2M2.2 12h2.2M19.6 12h2.2M5.1 5.1l1.5 1.5M17.4 17.4l1.5 1.5M5.1 18.9l1.5-1.5M17.4 6.6l1.5-1.5"/></g>
           <path class="moon" d="M19.8 14.6A8.2 8.2 0 0 1 9.4 4.2a8.2 8.2 0 1 0 10.4 10.4z"/>
          </svg>
         </button>
        </div>
        <div class="vdoh-heading">
         <div class="vdoh-h">Сделай вдох.</div>
         <span class="vdoh-sub">здесь можно не торопиться<svg viewBox="0 0 190 12" aria-hidden="true"><path d="M3 8c30-5 62-6 94-3s62 3 90-2"/></svg></span>
        </div>
        <div class="vdoh-orb" aria-hidden="true">
         <svg class="vdoh-vis vdoh-vis-cat" viewBox="0 0 240 240">
          <defs><clipPath id="vdoh-cat-clip"><circle cx="120" cy="120" r="111"/></clipPath></defs>
          <circle class="vdoh-disc" cx="120" cy="120" r="70"/>
          <circle class="vdoh-guide" cx="120" cy="120" r="112"/>
          <g clip-path="url(#vdoh-cat-clip)">
           <g class="vdoh-cat-ch" fill="none" stroke="currentColor" stroke-width="2">
            <g class="ch-body">
             <path class="k" stroke="none" d="M22 210L34 182C48 166 68 156 90 150L96 126H144L150 150C172 156 192 166 206 182L218 210V242H22Z"/>
             <path class="f" stroke="none" d="M94 126H146C148 150 142 196 137 226L136 242H104L103 226C98 196 92 150 94 126Z"/>
            </g>
            <g class="ch-head" transform="translate(0 2)">
             <path d="M91 145C98 163 142 163 149 145C142 156 98 156 91 145Z" fill="#E6DECF" stroke="none"/>
             <g transform="translate(120 85.5) scale(1.45) translate(-120 -105)">
              <g transform="translate(120 108) scale(.97) translate(-120 -105)">
               <g transform="translate(120 0) scale(1.28 1) translate(-120 0)">
                <path d="M90 100L87 71l24 13z" fill="currentColor"/>
                <path d="M150 100l3-29-24 13z" fill="currentColor"/>
                <path d="M93.500 90l-1.500-8 7.500 5zM146.500 90l1.500-8-7.500 5z" fill="#E3A9A2" stroke="none" opacity=".55"/>
                <path d="M87 112c0-22 14-34 33-34s33 12 33 34c0 19-11.500 34.500-33 34.500S87 131 87 112z" fill="currentColor" stroke="none"/>
                <path d="M119 93.500H121C121.500 108 122 116 127 121C132 125 141 125 147 121.500C150 119 152 116 153.200 113C153.400 130 143 148.500 120 148.500C97 148.500 86.600 130 86.800 113C88 116 90 119 93 121.500C99 125 108 125 113 121C118 116 118.500 108 119 93.500z" fill="var(--card)" stroke="none"/>
               </g>
               <g class="cat-eyes">
                <ellipse cx="102" cy="111.300" rx="5.600" ry="5.200" fill="#B79A4C" stroke="none"/>
                <ellipse cx="138" cy="111.300" rx="5.600" ry="5.200" fill="#B79A4C" stroke="none"/>
                <ellipse cx="102.500" cy="112" rx="2.500" ry="3.800" fill="currentColor" stroke="none"/>
                <ellipse cx="137.500" cy="112" rx="2.500" ry="3.800" fill="currentColor" stroke="none"/>
                <path d="M94.600 108.400C94.600 100 109.400 100 109.400 108.400Q102 106.400 94.600 108.400zM130.600 108.400C130.600 100 145.400 100 145.400 108.400Q138 106.400 130.600 108.400z" fill="currentColor" stroke="none"/>
                <circle cx="100.800" cy="112.500" r="1.100" fill="var(--card)" stroke="none"/>
                <circle cx="136.800" cy="112.500" r="1.100" fill="var(--card)" stroke="none"/>
               </g>
               <path class="cat-shut" d="M96 110.500q6 5 12 0M132 110.500q6 5 12 0" stroke="#E6DECF" stroke-width="1.600"/>
               <path d="M115.500 125h9l-4.500 5z" fill="currentColor" stroke-width="1.400"/>
               <path d="M120 130v3M99.500 133.500q10.500 9 20.500-.500 10.500 9.500 20.500 .500" stroke-width="1.600"/>
              </g>
             </g>
            </g>
           </g>
          </g>
         </svg>
         <svg class="vdoh-vis vdoh-vis-flower" viewBox="0 0 240 240"></svg>
        </div>
        <div class="vdoh-cue" aria-live="off">
         <div class="vdoh-phase">Вдох носом</div>
         <div class="vdoh-count">4</div>
         <div class="vdoh-hint">живот наполняется</div>
        </div>
        <div class="vdoh-controls">
         <button type="button" class="vdoh-play-btn" aria-pressed="true" aria-label="Пауза">
          <svg class="icon-pause" viewBox="0 0 24 24" aria-hidden="true"><rect x="7" y="5.5" width="3.4" height="13" rx="1.2" fill="currentColor"/><rect x="13.6" y="5.5" width="3.4" height="13" rx="1.2" fill="currentColor"/></svg>
          <svg class="icon-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.5 5.8 18.5 12l-10 6.2Z" fill="currentColor"/></svg>
         </button>
        </div>
       </div>
       <img class="vdoh-slide" hidden data-caption="Формат каждой практики подобран под её задачу. Работа с мыслями и вниманием, телесные и письменные практики. У каждой — свой образ и понятное действие." src="<?php echo esc_url( $img_uri . '/vdoh-practices.webp' ); ?>" alt="Практики" width="678" height="1428" loading="lazy" decoding="async">
       <img class="vdoh-slide" hidden data-caption="Зарядка с котом: авторские иллюстрации, таймер и два комплекса на 10 и 18 минут, чтобы сбросить напряжение в теле." src="<?php echo esc_url( $img_uri . '/vdoh-warmup.webp' ); ?>" alt="Зарядка с котом" width="678" height="1428" loading="lazy" decoding="async">
       <img class="vdoh-slide" hidden data-caption="Дневник настроения, история тестов, статистика и заметки. Данные можно перенести или удалить." src="<?php echo esc_url( $img_uri . '/vdoh-cabinet.webp' ); ?>" alt="Дневник" width="678" height="1428" loading="lazy" decoding="async">
      </div>
     </div>
    </div>
   </div>
   <div class="alpine-scene">
    <div class="alpine-slide" data-caption="С главной страницы альпинисты переходят к учебным сменам и маршрутам, а туристы — к экскурсиям.">
     <div class="postcard"><div><img src="<?php echo esc_url( $img_uri . '/alpuzunkol-desktop.webp' ); ?>" alt="Главная страница альплагеря «Узункол»" width="1200" height="760" loading="lazy" decoding="async"></div></div>
     <img class="alpine-mobile" src="<?php echo esc_url( $img_uri . '/alpuzunkol-mobile.webp' ); ?>" alt="Мобильная версия главной страницы" width="760" height="1377" loading="lazy" decoding="async">
    </div>
    <div class="alpine-slide" hidden data-caption="В карточке коттеджа видны вместимость, цена за сутки и условия проживания.">
     <div class="app-stage"><div class="grip"><div class="device"><img src="<?php echo esc_url( $img_uri . '/alpuzunkol-lodging.webp' ); ?>" alt="Проживание в коттеджах" width="678" height="1428" loading="lazy" decoding="async"></div></div></div>
    </div>
    <div class="alpine-slide" hidden data-caption="В дороге удобно проверить, как организовано питание в лагере и где после похода принять горячий душ.">
     <img src="<?php echo esc_url( $img_uri . '/alpuzunkol-dining.webp' ); ?>" alt="Питание в лагере" width="644" height="1078" loading="lazy" decoding="async">
     <img src="<?php echo esc_url( $img_uri . '/alpuzunkol-bath.webp' ); ?>" alt="Баня и горячий душ" width="624" height="1046" loading="lazy" decoding="async">
    </div>
   </div>
   <div class="rose-scene">
    <div class="rose-slide" data-caption="На одной странице участники клуба находят промокоды, подарки и специальные предложения.">
     <div class="rose-paper"><div class="rose-image"><img src="<?php echo esc_url( $img_uri . '/yves-rocher-landing.webp' ); ?>" alt="Лендинг клуба Privée" width="1200" height="784" loading="lazy" decoding="async"></div></div>
    </div>
    <div class="rose-slide rose-mail" hidden data-caption="Четыре письма для участников клуба. Выберите письмо, чтобы вывести его на передний план.">
     <button type="button" aria-label="Письмо о парфюмерии" aria-pressed="false"><img src="<?php echo esc_url( $img_uri . '/yves-rocher-email-perfume.webp' ); ?>" alt="" width="542" height="1084" loading="lazy" decoding="async"></button>
     <button type="button" aria-label="Письмо об уходе за телом" aria-pressed="true"><img src="<?php echo esc_url( $img_uri . '/yves-rocher-email-body.webp' ); ?>" alt="" width="542" height="1084" loading="lazy" decoding="async"></button>
     <button type="button" aria-label="Письмо о весенних ароматах" aria-pressed="false"><img src="<?php echo esc_url( $img_uri . '/yves-rocher-email-spring.webp' ); ?>" alt="" width="542" height="1084" loading="lazy" decoding="async"></button>
     <button type="button" aria-label="Письмо о подарках" aria-pressed="false"><img src="<?php echo esc_url( $img_uri . '/yves-rocher-email-gifts.webp' ); ?>" alt="" width="542" height="1084" loading="lazy" decoding="async"></button>
    </div>
    <div class="rose-slide rose-print" hidden data-caption="За два года я подготовила восемь печатных каталогов. На лендинге объяснила, как теперь получать предложения онлайн.">
     <img class="rose-catalog" src="<?php echo esc_url( $img_uri . '/yves-rocher-catalog.webp' ); ?>" alt="Разворот печатного каталога Yves Rocher формата А6" width="1152" height="864" loading="lazy" decoding="async">
    </div>
   </div>
  </div>
 </div>
</dialog>
<?php foreach ( $project_cards as $slug => $project_card ) : ?>
 <?php if ( empty( $project_card['lead'] ) ) { continue; } ?>
 <template id="<?php echo esc_attr( $slug ); ?>-cover" data-project="<?php echo esc_attr( wp_json_encode( $project_card, JSON_UNESCAPED_UNICODE ) ); ?>" data-url="<?php echo esc_url( greendiz_get_case_url_by_slug( $slug ) ); ?>">
  <img src="<?php echo esc_url( greendiz_project_cover_url( $slug ) ); ?>" alt="" width="775" height="558" draggable="false">
 </template>
<?php endforeach; ?>
<?php
get_footer();
