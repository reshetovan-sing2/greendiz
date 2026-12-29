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

$case_id      = get_queried_object_id();
$selected_tpl = greendiz_case_template( $case_id );

if ( '' !== $selected_tpl ) {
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

	if ( '' !== $selected_tpl ) {
		// The resolver checks the allowed names, real path and both assets before enqueueing.
		include GREENDIZ_DIR . '/template-parts/cases/case-' . $selected_tpl . '.php';
		continue;
	}

	// 2. Universal Case Study Template (reads original ACF fields first, with fallbacks).
	$h1 = greendiz_first_non_empty(
		array(
			greendiz_field( 'zagolovok', $case_id, '' ),
			greendiz_field( 'case_h1', $case_id, '' ),
		),
		get_the_title()
	);
	$case_type = implode( ' · ', greendiz_case_categories( $case_id ) );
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
	$result        = trim( (string) greendiz_field( 'case_result', $case_id, '' ) );
	$has_facts     = '' !== $case_type || '' !== $deliverables || '' !== $site_url;
	$has_blocks    = '' !== $task || '' !== $solution || '' !== $result;
	$has_narrative = $has_blocks || '' !== trim( (string) get_the_content() );
	$screens       = array();
	// Filter missing attachments before counting screens and choosing the wide item.
	foreach ( (array) greendiz_field( 'case_screens', $case_id, array() ) as $row ) {
		if ( ! is_array( $row ) || empty( $row['image'] ) ) {
			continue;
		}
		$raw = $row['image'];
		$id  = is_array( $raw ) ? (int) ( $raw['ID'] ?? 0 ) : ( is_numeric( $raw ) ? (int) $raw : 0 );
		$src = $id ? wp_get_attachment_image_src( $id, 'large' ) : false;
		$url = $src[0] ?? greendiz_resolve_image_url( $raw, 'large' );
		if ( '' === esc_url( $url ) ) {
			continue;
		}
		$label = trim( (string) ( $row['label'] ?? '' ) );
		$alt   = $id ? (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) : (string) ( $raw['alt'] ?? '' );
		$screens[] = array(
			'url'     => $url,
			'width'   => (int) ( $src[1] ?? $raw['width'] ?? 1200 ),
			'height'  => (int) ( $src[2] ?? $raw['height'] ?? 800 ),
			'alt'     => '' !== $alt ? $alt : $h1 . ( '' !== $label ? ' — ' . $label : '' ),
			'label'   => $label,
			'caption' => trim( (string) ( $row['caption'] ?? '' ) ),
			'is_wide' => ! empty( $row['is_wide'] ),
		);
	}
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
  <?php if ( '' !== $case_type || '' !== $site_label ) : ?>
  <div class="case-single-kicker">
   <?php if ( '' !== $case_type ) : ?>
    <span class="case-type"><?php echo esc_html( $case_type ); ?></span>
   <?php endif; ?>
   <?php if ( '' !== $site_label ) : ?>
    <span class="case-single-domain"><?php echo esc_html( $site_label ); ?></span>
   <?php endif; ?>
  </div>
  <?php endif; ?>
  <h1><?php echo esc_html( $h1 ); ?></h1>
  <?php if ( '' !== $lead_html ) : ?>
   <div class="case-single-lead"><?php echo wp_kses_post( $lead_html ); ?></div>
  <?php endif; ?>
 </header>

 <?php if ( '' !== esc_url( $cover['url'] ) ) : ?>
 <figure class="case-hero-cover" style="--tint:<?php echo esc_attr( $tint ); ?>">
  <img src="<?php echo esc_url( $cover['url'] ); ?>" width="<?php echo esc_attr( (string) $cover['width'] ); ?>" height="<?php echo esc_attr( (string) $cover['height'] ); ?>" alt="<?php echo esc_attr( $cover['alt'] ); ?>" fetchpriority="high">
 </figure>
 <?php endif; ?>

 <?php if ( $has_facts || $has_narrative ) : ?>
 <section class="case-overview" aria-label="О проекте">
  <?php if ( $has_facts ) : ?>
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
  <?php endif; ?>

  <?php if ( $has_narrative ) : ?>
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
   <?php if ( ! $has_blocks ) : ?>
    <div class="article-prose"><?php the_content(); ?></div>
   <?php endif; ?>
  </div>
  <?php endif; ?>
 </section>
 <?php endif; ?>

 <?php if ( $screens ) : ?>
  <section class="case-screens-section" aria-labelledby="case-screens-title">
   <div class="case-section-head">
    <h2 id="case-screens-title">Экраны и детали</h2>
   </div>
   <div class="case-screens-grid">
    <?php foreach ( $screens as $idx => $scr ) : ?>
     <?php
     $is_portrait = $scr['height'] > $scr['width'];
     $is_wide     = $scr['is_wide'] || ( 0 === $idx && count( $screens ) % 2 === 1 );
     $label       = $scr['label'];
     $caption     = $scr['caption'];
     ?>
     <figure class="case-screen-item<?php echo $is_wide ? ' is-wide' : ''; ?>">
      <div class="case-screen-frame<?php echo $is_portrait ? ' is-portrait' : ''; ?>">
       <img src="<?php echo esc_url( $scr['url'] ); ?>" width="<?php echo esc_attr( (string) $scr['width'] ); ?>" height="<?php echo esc_attr( (string) $scr['height'] ); ?>" alt="<?php echo esc_attr( $scr['alt'] ); ?>" loading="lazy" decoding="async">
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

 <?php get_template_part( 'template-parts/case-review', null, array( 'post_id' => $case_id ) ); ?>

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

 <?php get_template_part( 'template-parts/case-more' ); ?>
</main>
	<?php
endwhile;

get_footer();
