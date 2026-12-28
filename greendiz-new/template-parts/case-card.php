<?php
/** Project link. Only the featured grid and archive opt into the dialog. */
defined( 'ABSPATH' ) || exit;

$case_id = (int) ( $args['post_id'] ?? get_the_ID() );
if ( $case_id <= 0 ) {
	return;
}

$card       = greendiz_card_data( $case_id );
$categories = greendiz_case_categories( $case_id );
$label      = $card['type'] ?: ( $card['title'] ?? '' );
$summary    = $card['summary'] ?? $card['description'];
$custom     = isset( greendiz_card_seeds()[ $card['id'] ] );
$loading    = empty( $args['eager'] ) ? 'lazy' : 'eager';
if ( ! empty( $args['preview'] ) ) {
	$preview = array(
		'id'     => $card['id'],
		'name'   => $card['name'],
		'title'  => $card['title'] ?? $label,
		'domain' => $card['domain'] ?? '',
		'lead'   => $card['lead'] ?? $card['description'],
	);
}
?>
<article class="portfolio-card" data-cats="<?php echo esc_attr( implode( ' ', array_keys( $categories ) ) ); ?>"<?php echo empty( $args['hidden'] ) ? '' : ' hidden'; ?>>
 <a class="portfolio-card-btn" href="<?php echo esc_url( get_permalink( $case_id ) ); ?>"
    data-cover="<?php echo esc_attr( $custom ? $card['id'] : 'default' ); ?>"
    <?php if ( isset( $preview ) ) : ?>
    data-project="<?php echo esc_attr( wp_json_encode( $preview, JSON_UNESCAPED_UNICODE ) ); ?>"
    <?php endif; ?>>
  <span class="card-heading">
   <strong><?php echo esc_html( $card['name'] ); ?></strong>
   <?php if ( $label ) : ?>
    <span class="card-label"><?php echo esc_html( $label ); ?></span>
   <?php endif; ?>
  </span>
  <span class="card-arrow" aria-hidden="true"><svg><use href="#diagonal"/></svg></span>
  <?php if ( $custom ) : ?>
   <?php get_template_part( 'template-parts/case-art', null, array( 'slug' => $card['id'], 'loading' => $loading ) ); ?>
  <?php else : ?>
   <?php
   $cover = greendiz_get_case_cover( $case_id );
   $tint  = greendiz_safe_hex( (string) greendiz_field( 'case_card_tint', $case_id, '#e7e2d8' ) );
   ?>
   <span class="card-art" style="background-color:<?php echo esc_attr( $tint ); ?>">
    <?php if ( $cover['url'] ) : ?>
     <img class="card-photo" src="<?php echo esc_url( $cover['url'] ); ?>" width="<?php echo (int) $cover['width']; ?>" height="<?php echo (int) $cover['height']; ?>" alt="" loading="<?php echo esc_attr( $loading ); ?>" decoding="async">
    <?php endif; ?>
   </span>
  <?php endif; ?>
  <?php if ( '' !== $summary ) : ?>
   <span class="card-summary"><?php echo esc_html( $summary ); ?></span>
  <?php endif; ?>
 </a>
</article>
