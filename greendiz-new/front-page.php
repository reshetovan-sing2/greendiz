<?php
/**
 * Front Page Template (Homepage).
 *
 * Uses bundled theme photos directly (no admin upload required) and the shared project previews.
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
// ACF textareas can return literal line breaks or formatted <br> tags.
$intro_lines = static function ( string $text ): string {
	return trim( wp_strip_all_tags( preg_replace( '~<br\s*/?>\s*~i', "\n", $text ) ) );
};
$vdoh_url     = greendiz_get_case_url_by_slug( 'vdoh' );
$portrait_url = $img_uri . '/portrait.webp';

// Selected projects lead the grid. Keep an intentionally empty selection empty.
$project_ids    = greendiz_home_project_ids();
$featured_limit = min( 4, count( $project_ids ) );
if ( $project_ids ) {
	$archive_ids = array_map( 'intval', wp_list_pluck( greendiz_portfolio_projects(), 'ID' ) );
	$project_ids = array_merge( $project_ids, array_diff( $archive_ids, $project_ids ) );
}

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
$specialty_desc   = (string) greendiz_field( 'specialty_description', $front_id, 'Помогаю психологам и психотерапевтам рассказать о своей практике так, чтобы будущему клиенту было проще понять, подходит ли ему специалист, и решиться на первую встречу.' );
$specialty_points = greendiz_field( 'specialty_points', $front_id, array() );
$specialty_url = (string) greendiz_field( 'specialty_url', $front_id, 'https://psy.greendiz.ru/' );

// 3. About + Reviews pulled from selected Portfolio cases (original `tekst-opisanie` & `reviews_list`).
$about_text = (string) greendiz_field( 'tekst-opisanie', $front_id, '' );
if ( '' === $about_text ) {
	$about_text = (string) greendiz_field( 'about_text', $front_id, '' );
}
// Replace only the original published copy at render time. Never update stored fields.
$original_bio = 'В разработке 10+ лет, за это время сотрудничала с личными брендами, крупными компаниями и госструктурами, соло и в команде, реализовано 60+ проектов различной сложности.';
if ( $original_bio === trim( wp_strip_all_tags( $about_text ) ) ) {
	$about_text = '';
}
$about_stats = greendiz_field( 'about_stats', $front_id, array() );
if ( ! is_array( $about_stats ) || empty( $about_stats ) ) {
	$about_stats = array(
		array( 'number' => '10+', 'label' => 'лет опыта' ),
		array( 'number' => '60+', 'label' => 'проектов' ),
	);
}

$reviews_key = metadata_exists( 'post', $front_id, 'reviews_list' ) ? 'reviews_list' : 'reviews_cases';
$reviews_case_ids = wp_parse_id_list( get_post_meta( $front_id, $reviews_key, true ) );
$reviews = greendiz_collect_case_reviews( $reviews_case_ids );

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
   <p class="intro"><strong><?php echo esc_html( $intro_lines( $hero_intro_strong ) ); ?></strong> <?php echo esc_html( $intro_lines( $hero_intro_text ) ); ?></p>
   <div class="portrait">
    <div class="portrait-figure">
     <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 976 979" aria-hidden="true" class="gd-back">
      <path fill="#161515" d="M681 554Q702 473 803 460C903 446 936 548 859 617L850 700Z"/>
     </svg>
     <img src="<?php echo esc_url( $portrait_url ); ?>" width="976" height="979" alt="<?php echo esc_attr( $hero_heading ); ?>" fetchpriority="high">
     <a class="cat" href="<?php echo esc_url( $vdoh_url ); ?>" aria-label="Кот из кейса «Вдох». Открыть проект">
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
     </a>
    </div>
   </div>
   <a class="cat-note" href="<?php echo esc_url( $vdoh_url ); ?>" aria-label="Открыть кейс «Вдох»">
    <span>кот из кейса</span> <u>«Вдох»</u>
    <svg viewBox="0 0 300 160" fill="none" aria-hidden="true">
     <path d="M282 5C310 57 219 113 204 77C191 44 247 17 244 57C240 110 137 179 7 143M24 137L7 143L21 155" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
     <path class="cat-arrow-mobile" d="M282 5C310 57 219 113 204 77C191 44 247 17 244 57C238 149 133 296 -20 258M-2 253L-20 258L-8 273" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
   </a>
   <a class="pill view-work" href="#work">Смотреть проекты</a>
  </div>
 </section>

 <section class="section wrap" id="work" tabindex="-1">
  <div class="section-head">
   <h2>Избранные проекты</h2>
   <a class="section-link" href="<?php echo esc_url( $portfolio_url ); ?>">Все проекты<svg aria-hidden="true"><use href="#diagonal"/></svg></a>
  </div>
  <div class="gallery" id="featured-grid">
   <?php foreach ( $project_ids as $project_id ) : ?>
    <?php get_template_part( 'template-parts/case-card', null, array( 'post_id' => $project_id, 'preview' => true ) ); ?>
   <?php endforeach; ?>
  </div>
  <?php if ( count( $project_ids ) > $featured_limit ) : ?>
   <button class="section-link featured-toggle" data-limit="<?php echo (int) $featured_limit; ?>" type="button" hidden aria-controls="featured-grid">Показать ещё</button>
  <?php endif; ?>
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
     <details name="services">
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
     <?php if ( is_array( $specialty_points ) && $specialty_points ) : ?>
      <ul>
       <?php foreach ( $specialty_points as $pt ) : ?>
        <?php if ( ! empty( $pt['text'] ) ) : ?>
         <li><?php echo esc_html( (string) $pt['text'] ); ?></li>
        <?php endif; ?>
       <?php endforeach; ?>
      </ul>
     <?php endif; ?>
     <?php if ( '' !== $specialty_url ) : ?>
      <a class="pill" href="<?php echo greendiz_safe_url( $specialty_url ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( 'Подробнее: ' . $specialty_title . ', откроется в новой вкладке' ); ?>">Подробнее<svg aria-hidden="true"><use href="#diagonal"/></svg></a>
     <?php endif; ?>
    </div>
   </article>
  <?php endif; ?>
 </section>

 <section class="section wrap" id="about" aria-labelledby="about-title" tabindex="-1">
  <div class="about-layout">
   <div class="about-main">
    <h2 id="about-title">Обо мне</h2>
    <div class="about-copy">
     <?php if ( '' !== $about_text ) : ?>
      <?php echo wp_kses_post( wpautop( $about_text ) ); ?>
     <?php else : ?>
      <p>За годы работы я убедилась, что даже у компаний из одной сферы могут быть совершенно разные задачи. Поэтому сначала мы с вами обсуждаем, как устроен ваш бизнес, кто ваши клиенты и чего вы ждёте от сайта.</p>
      <p>Вам не придётся разбираться в технических деталях или самостоятельно составлять техзадание. Я помогу определиться со структурой, содержанием и функциональностью сайта, объясню возможные решения и возьму на себя их реализацию.</p>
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
           <?php if ( '' !== $rev['author_name'] ) : ?>
            <strong><?php echo esc_html( $rev['author_name'] ); ?></strong>
           <?php endif; ?>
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

<?php
get_template_part( 'template-parts/case-preview', null, array( 'ids' => $project_ids ) );
get_footer();
