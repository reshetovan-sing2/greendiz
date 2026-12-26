<?php
/**
 * Single Portfolio Case Template (/portfolio/{slug}/).
 *
 * Automatically checks for a bespoke case template under
 * `template-parts/cases/case-{template}.php` (confined strictly inside that directory)
 * and gracefully falls back to the universal case layout.
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

$case_id = get_queried_object_id();
$selected_tpl = sanitize_key( (string) greendiz_field( 'shablon_stranicy', $case_id, '' ) );
if ( '' === $selected_tpl ) {
	$selected_tpl = sanitize_key( (string) greendiz_field( 'case_template', $case_id, '' ) );
	if ( 'custom' === $selected_tpl ) {
		$selected_tpl = sanitize_key( (string) greendiz_field( 'case_custom_slug', $case_id, '' ) );
	}
}

$case_slug = get_post_field( 'post_name', $case_id );
$bundled_cases = array( 'vdoh', 'vetreno', 'valuer' );
if ( '' === $selected_tpl && in_array( $case_slug, $bundled_cases, true ) ) {
	$selected_tpl = $case_slug;
}

if ( 'my-valuer-ru' === $selected_tpl || ( '' === $selected_tpl && 'my-valuer-ru' === $case_slug ) ) {
	$selected_tpl = 'valuer';
}

if ( in_array( $selected_tpl, $bundled_cases, true ) ) {
	add_action(
		'wp_enqueue_scripts',
		static function () use ( $selected_tpl ): void {
			$css = "/assets/css/cases/{$selected_tpl}.css";
			$js  = "/assets/js/cases/{$selected_tpl}.js";
			wp_enqueue_style(
				'greendiz-' . $selected_tpl,
				GREENDIZ_URI . $css,
				array( 'greendiz-main' ),
				(string) filemtime( GREENDIZ_DIR . $css )
			);
			wp_enqueue_script(
				'greendiz-' . $selected_tpl,
				GREENDIZ_URI . $js,
				array( 'greendiz-main' ),
				(string) filemtime( GREENDIZ_DIR . $js ),
				array( 'in_footer' => true, 'strategy' => 'defer' )
			);
		}
	);
}

get_header();

while ( have_posts() ) :
	the_post();
	$case_id = get_the_ID();

	if ( '' !== $selected_tpl && 'default' !== $selected_tpl ) {
		$cases_dir = realpath( GREENDIZ_DIR . '/template-parts/cases' );
		$candidate = $cases_dir ? realpath( $cases_dir . '/case-' . $selected_tpl . '.php' ) : false;
		if ( $cases_dir && $candidate && str_starts_with( $candidate, $cases_dir . DIRECTORY_SEPARATOR ) && is_readable( $candidate ) ) {
			include $candidate;
			continue;
		}
	}

	// 2. Universal Case Study Template (reads original ACF fields first, with fallbacks).
	$h1 = greendiz_first_non_empty(
		array(
			greendiz_field( 'zagolovok', $case_id, '' ),
			greendiz_field( 'case_h1', $case_id, '' ),
		),
		get_the_title()
	);
	$case_type = (string) greendiz_field( 'case_type', $case_id, '' );
	$lead_html = greendiz_first_non_empty(
		array(
			greendiz_field( 'opisanie_full', $case_id, '' ),
			greendiz_field( 'opisanie', $case_id, '' ),
			greendiz_field( 'case_lead', $case_id, '' ),
			greendiz_field( 'case_card_description', $case_id, '' ),
		),
		''
	);
	$site_url = greendiz_first_non_empty(
		array(
			greendiz_field( 'link', $case_id, '' ),
			greendiz_field( 'case_site_url', $case_id, '' ),
		),
		''
	);
	$site_label = greendiz_first_non_empty(
		array(
			greendiz_field( 'link_text', $case_id, '' ),
			greendiz_field( 'case_site_label', $case_id, '' ),
		),
		''
	);
	if ( '' === $site_label && '' !== $site_url ) {
		$site_label = (string) ( wp_parse_url( $site_url, PHP_URL_HOST ) ?: $site_url );
	}
	$deliverables = greendiz_get_case_deliverables( $case_id );
	$tint         = greendiz_safe_hex( (string) greendiz_field( 'case_card_tint', $case_id, '#e7e2d8' ) );
	$cover        = greendiz_get_case_cover( $case_id );

	$task = greendiz_first_non_empty(
		array(
			greendiz_field( 'zadacha', $case_id, '' ),
			greendiz_field( 'case_task', $case_id, '' ),
		),
		''
	);
	$solution = greendiz_first_non_empty(
		array(
			greendiz_field( 'reshenie', $case_id, '' ),
			greendiz_field( 'case_solution', $case_id, '' ),
		),
		''
	);
	$result     = (string) greendiz_field( 'case_result', $case_id, '' );
	$screens    = greendiz_field( 'case_screens', $case_id, array() );
	$review     = greendiz_get_case_review( $case_id );
	$has_review = null !== $review;

	$related_ids = get_posts(
		array(
			'post_type'      => 'portfolio',
			'post_status'    => 'publish',
			'posts_per_page' => 2,
			'post__not_in'   => array( $case_id ),
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	?>
<main id="case-page" class="wrap">
 <?php
 get_template_part(
 	'template-parts/breadcrumbs',
 	null,
 	array(
 		'items' => array(
 			array(
 				'label' => 'Главная',
 				'url'   => home_url( '/' ),
 			),
 			array(
 				'label' => 'Портфолио',
 				'url'   => greendiz_get_url( 'portfolio' ),
 			),
 		),
 	)
 );
 ?>

 <header class="case-single-head">
  <div class="case-single-kicker">
   <?php if ( '' !== $case_type ) : ?>
    <span class="case-type"><?php echo esc_html( $case_type ); ?></span>
   <?php endif; ?>
   <?php if ( '' !== $site_label ) : ?>
    <span class="case-single-domain"><?php echo esc_html( $site_label ); ?></span>
   <?php endif; ?>
  </div>
  <h1><?php echo esc_html( $h1 ); ?></h1>
  <?php if ( '' !== $lead_html ) : ?>
   <div class="case-single-lead"><?php echo wp_kses_post( $lead_html ); ?></div>
  <?php endif; ?>
 </header>

 <figure class="case-hero-cover" style="--tint:<?php echo esc_attr( $tint ); ?>">
  <img src="<?php echo esc_url( $cover['url'] ); ?>" width="<?php echo esc_attr( (string) $cover['width'] ); ?>" height="<?php echo esc_attr( (string) $cover['height'] ); ?>" alt="<?php echo esc_attr( $cover['alt'] ); ?>" fetchpriority="high">
 </figure>

 <section class="case-overview" aria-label="О проекте">
  <aside class="case-facts">
   <dl>
    <?php if ( '' !== $case_type ) : ?>
     <div>
      <dt>Формат</dt>
      <dd><?php echo esc_html( $case_type ); ?></dd>
     </div>
    <?php endif; ?>
    <?php if ( '' !== $deliverables ) : ?>
     <div>
      <dt>Что сделано</dt>
      <dd><?php echo esc_html( $deliverables ); ?></dd>
     </div>
    <?php endif; ?>
    <?php if ( '' !== $site_url ) : ?>
     <div>
      <dt>Сайт проекта</dt>
      <dd>
       <a href="<?php echo greendiz_safe_url( $site_url ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" target="_blank" rel="noopener noreferrer">
        <span><?php echo esc_html( $site_label ); ?></span>
        <svg aria-hidden="true"><use href="#diagonal"/></svg>
       </a>
      </dd>
     </div>
    <?php endif; ?>
   </dl>
  </aside>

  <div class="case-narrative">
   <?php if ( '' !== $task ) : ?>
    <div class="case-narrative-block">
     <h2>Задача</h2>
     <div><?php echo wp_kses_post( $task ); ?></div>
    </div>
   <?php endif; ?>
   <?php if ( '' !== $solution ) : ?>
    <div class="case-narrative-block">
     <h2>Решение</h2>
     <div><?php echo wp_kses_post( $solution ); ?></div>
    </div>
   <?php endif; ?>
   <?php if ( '' !== $result ) : ?>
    <div class="case-narrative-block">
     <h2>Результат</h2>
     <div><?php echo wp_kses_post( $result ); ?></div>
    </div>
   <?php endif; ?>
   <?php if ( '' === $task && '' === $solution && '' === $result && '' !== trim( (string) get_the_content() ) ) : ?>
    <div class="article-prose"><?php the_content(); ?></div>
   <?php endif; ?>
  </div>
 </section>

 <?php if ( is_array( $screens ) && ! empty( $screens ) ) : ?>
  <section class="case-screens-section" aria-labelledby="case-screens-title">
   <div class="case-section-head">
    <h2 id="case-screens-title">Экраны и детали</h2>
   </div>
   <div class="case-screens-grid">
    <?php foreach ( $screens as $idx => $scr ) : ?>
     <?php
     $raw_scr_img = $scr['image'] ?? null;
     $img_id      = is_array( $raw_scr_img ) ? (int) ( $raw_scr_img['ID'] ?? 0 ) : ( is_numeric( $raw_scr_img ) ? (int) $raw_scr_img : 0 );
     $img_src     = $img_id ? wp_get_attachment_image_src( $img_id, 'large' ) : false;
     if ( is_array( $img_src ) && ! empty( $img_src[0] ) ) {
     	$img_url = (string) $img_src[0];
     	$img_w   = (int) $img_src[1];
     	$img_h   = (int) $img_src[2];
     } else {
     	$img_url = greendiz_resolve_image_url( $raw_scr_img, 'large' );
     	$img_w   = is_array( $raw_scr_img ) ? (int) ( $raw_scr_img['width'] ?? 1200 ) : 1200;
     	$img_h   = is_array( $raw_scr_img ) ? (int) ( $raw_scr_img['height'] ?? 800 ) : 800;
     }
     if ( '' === $img_url ) {
     	continue;
     }
     $is_portrait = $img_h > $img_w;
     $is_wide     = ! empty( $scr['is_wide'] ) || ( 0 === $idx && count( $screens ) % 2 === 1 );
     $label       = (string) ( $scr['label'] ?? '' );
     $caption     = (string) ( $scr['caption'] ?? '' );
     $alt         = $img_id ? (string) get_post_meta( $img_id, '_wp_attachment_image_alt', true ) : ( is_array( $raw_scr_img ) ? (string) ( $raw_scr_img['alt'] ?? '' ) : '' );
     if ( '' === $alt ) {
     	$alt = $h1 . ( '' !== $label ? ' — ' . $label : '' );
     }
     ?>
     <figure class="case-screen-item<?php echo $is_wide ? ' is-wide' : ''; ?>">
      <div class="case-screen-frame<?php echo $is_portrait ? ' is-portrait' : ''; ?>">
       <img src="<?php echo esc_url( $img_url ); ?>" width="<?php echo esc_attr( (string) $img_w ); ?>" height="<?php echo esc_attr( (string) $img_h ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy" decoding="async">
      </div>
      <?php if ( '' !== $label || '' !== $caption ) : ?>
       <figcaption>
        <?php if ( '' !== $label ) : ?>
         <strong><?php echo esc_html( $label ); ?></strong>
        <?php endif; ?>
        <?php if ( '' !== $caption ) : ?>
         <span><?php echo esc_html( $caption ); ?></span>
        <?php endif; ?>
       </figcaption>
      <?php endif; ?>
     </figure>
    <?php endforeach; ?>
   </div>
  </section>
 <?php endif; ?>

 <?php if ( $has_review ) : ?>
  <section class="case-review-section" aria-labelledby="case-review-title">
   <h2 id="case-review-title" class="sr-only">Отзыв клиента</h2>
   <figure class="case-review-card">
    <blockquote>«<?php echo esc_html( $review['text'] ); ?>»</blockquote>
    <figcaption>
     <?php if ( '' !== $review['photo_url'] ) : ?>
      <img src="<?php echo esc_url( $review['photo_url'] ); ?>" width="60" height="60" alt="<?php echo esc_attr( $review['author_name'] ); ?>" loading="lazy" decoding="async">
     <?php endif; ?>
     <div>
      <strong><?php echo esc_html( $review['author_name'] ); ?></strong>
      <?php if ( '' !== $review['author_role'] ) : ?>
       <span><?php echo esc_html( $review['author_role'] ); ?></span>
      <?php endif; ?>
     </div>
    </figcaption>
   </figure>
  </section>
 <?php endif; ?>

 <?php
 get_template_part(
 	'template-parts/cta-banner',
 	null,
 	array(
 		'class' => 'case-single-cta',
 		'id'    => 'case-cta-title',
 	)
 );
 ?>

 <?php if ( ! empty( $related_ids ) ) : ?>
  <section class="case-more" aria-labelledby="case-more-title">
   <div class="section-head">
    <h2 id="case-more-title">Другие проекты</h2>
    <a class="section-link" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>">Все проекты</a>
   </div>
   <div class="portfolio-grid">
    <?php
    foreach ( $related_ids as $rel_id ) {
    	get_template_part( 'template-parts/case-card', null, array( 'post_id' => (int) $rel_id ) );
    }
    ?>
   </div>
  </section>
 <?php endif; ?>
</main>
	<?php
endwhile;

get_footer();
