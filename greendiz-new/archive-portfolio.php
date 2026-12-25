<?php
/**
 * Portfolio Archive Template (/portfolio/).
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

get_header();

$terms = get_terms(
	array(
		'taxonomy'   => 'portfolio_category',
		'hide_empty' => true,
	)
);
if ( is_wp_error( $terms ) ) {
	$terms = array();
}

$all_cases = get_posts(
	array(
		'post_type'      => 'portfolio',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'fields'         => 'ids',
		'no_found_rows'  => true,
	)
);

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public archive filter query param.
$active_cat = isset( $_GET['cat'] ) ? sanitize_key( (string) wp_unslash( $_GET['cat'] ) ) : 'all';
$valid_cats = array_map( static fn( $t ) => sanitize_key( $t->slug ), $terms );
if ( 'all' !== $active_cat && ! in_array( $active_cat, $valid_cats, true ) ) {
	$active_cat = 'all';
}

$total_count   = count( $all_cases );
$visible_map   = array();
$visible_count = 0;
foreach ( $all_cases as $case_id ) {
	$cid     = (int) $case_id;
	$matches = 'all' === $active_cat || has_term( $active_cat, 'portfolio_category', $cid );
	$visible_map[ $cid ] = $matches;
	if ( $matches ) {
		++$visible_count;
	}
}
?>
<main id="portfolio-page" class="wrap">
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
 		),
 	)
 );
 ?>

 <header class="portfolio-head">
  <div class="portfolio-head-title">
   <h1 id="portfolio-title">Портфолио</h1>
   <span id="wp-portfolio-count" class="portfolio-count" aria-live="polite"><?php echo esc_html( greendiz_plural( $visible_count, 'проект', 'проекта', 'проектов' ) ); ?></span>
  </div>
  <p class="portfolio-lead">Отобранные проекты: сайты, веб-приложения, лендинги и фирменный стиль — от структуры и текстов до чистой вёрстки и запуска.</p>
 </header>

 <?php if ( ! empty( $terms ) ) : ?>
  <div class="portfolio-toolbar" aria-label="Фильтр проектов по типу">
   <div class="portfolio-filters" id="wp-portfolio-filters" role="group" aria-label="Категории проектов">
    <button type="button" class="portfolio-filter-btn<?php echo 'all' === $active_cat ? ' is-active' : ''; ?>" data-cat="all" aria-pressed="<?php echo 'all' === $active_cat ? 'true' : 'false'; ?>">
     <span class="portfolio-filter-label">Все проекты</span>
     <span class="portfolio-filter-count"><?php echo esc_html( (string) $total_count ); ?></span>
    </button>
    <?php foreach ( $terms as $term ) : ?>
     <?php $slug = sanitize_key( $term->slug ); ?>
     <button type="button" class="portfolio-filter-btn<?php echo $active_cat === $slug ? ' is-active' : ''; ?>" data-cat="<?php echo esc_attr( $slug ); ?>" aria-pressed="<?php echo $active_cat === $slug ? 'true' : 'false'; ?>">
      <span class="portfolio-filter-label"><?php echo esc_html( $term->name ); ?></span>
      <span class="portfolio-filter-count"><?php echo esc_html( (string) $term->count ); ?></span>
     </button>
    <?php endforeach; ?>
   </div>
  </div>
 <?php endif; ?>

 <section class="portfolio-grid" id="wp-portfolio-grid" aria-label="Архив кейсов" aria-live="polite">
  <?php
  if ( ! empty( $all_cases ) ) {
  	foreach ( $all_cases as $case_id ) {
  		$cid = (int) $case_id;
  		get_template_part(
  			'template-parts/case-card',
  			null,
  			array(
  				'post_id' => $cid,
  				'hidden'  => empty( $visible_map[ $cid ] ),
  			)
  		);
  	}
  } else {
  	echo '<p class="blog-lead">Кейсы скоро появятся.</p>';
  }
  ?>
 </section>

 <?php
 get_template_part(
 	'template-parts/cta-banner',
 	null,
 	array(
 		'class' => 'portfolio-cta',
 		'id'    => 'portfolio-cta-title',
 	)
 );
 ?>
</main>
<?php
get_footer();
