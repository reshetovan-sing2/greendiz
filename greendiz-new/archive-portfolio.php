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

$all_cases = greendiz_portfolio_projects();

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only archive filter.
$requested = $_GET['project_category'] ?? $_GET['cat'] ?? '';
$requested = is_string( $requested ) ? sanitize_title( wp_unslash( $requested ) ) : '';
$order     = array_flip( array( 'brending', 'lending', 'sajt', 'prilozhenie', 'graficheskij-dizajn' ) );
$filters   = wp_list_pluck( $terms, 'name', 'slug' );
uksort( $filters, static fn( $a, $b ) => ( $order[ $a ] ?? PHP_INT_MAX ) <=> ( $order[ $b ] ?? PHP_INT_MAX ) );
$filters   = array( '' => 'Все проекты' ) + $filters;
$active    = isset( $filters[ $requested ] ) ? $requested : '';
$archive   = greendiz_get_url( 'portfolio' );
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
  </div>
  <p class="portfolio-lead">Отобранные проекты: сайты, веб-приложения, лендинги и фирменный стиль — от структуры и текстов до чистой вёрстки и запуска.</p>
 </header>

 <?php if ( ! empty( $terms ) ) : ?>
  <nav class="portfolio-toolbar" aria-label="Фильтр проектов по типу">
   <button class="portfolio-filter-toggle" type="button" aria-expanded="false" aria-controls="wp-portfolio-filters" hidden>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
     <path d="M2 7h4m6 0h10M2 17h10m6 0h4"/><circle cx="9" cy="7" r="3"/><circle cx="15" cy="17" r="3"/>
    </svg>
    <span><?php echo esc_html( $filters[ $active ] ); ?></span>
    <svg aria-hidden="true"><use href="#chevron"/></svg>
   </button>
   <div class="portfolio-filters" id="wp-portfolio-filters">
    <?php foreach ( $filters as $slug => $label ) :
     $slug = (string) $slug;
     $selected = $slug === $active;
     $url = '' === $slug ? $archive : add_query_arg( 'project_category', rawurlencode( $slug ), $archive );
     ?>
     <a href="<?php echo esc_url( $url ); ?>" class="portfolio-filter-btn<?php echo $selected ? ' is-active' : ''; ?>" data-cat="<?php echo esc_attr( $slug ); ?>"<?php echo $selected ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $label ); ?></a>
    <?php endforeach; ?>
   </div>
  </nav>
 <?php endif; ?>

 <section class="portfolio-grid" id="wp-portfolio-grid" aria-label="Архив кейсов" aria-live="polite">
  <?php
  if ( ! empty( $all_cases ) ) {
    $visible = 0;
    foreach ( $all_cases as $case ) {
      $matches = '' === $active || isset( greendiz_case_categories( $case->ID )[ $active ] );
      if ( $matches ) {
        ++$visible;
      }
      get_template_part(
        'template-parts/case-card',
        null,
        array(
          'post_id'  => $case->ID,
          'preview'  => true,
          'hidden'   => ! $matches,
          'eager'    => $matches && $visible <= 2,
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
get_template_part( 'template-parts/case-preview', null, array(
	'ids'     => wp_list_pluck( $all_cases, 'ID' ),
	'archive' => true,
) );
get_footer();
