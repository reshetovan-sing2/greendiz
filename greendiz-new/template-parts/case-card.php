<?php
/**
 * Reusable Portfolio Case Card.
 *
 * Clean layout without year or deliverables strip (per approved design).
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

$case_id = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_the_ID();
if ( $case_id <= 0 ) {
	return;
}

$card        = greendiz_project_card( $case_id );
$title       = $card['name'] ?? get_the_title( $case_id );
$permalink   = (string) get_permalink( $case_id );
$case_type   = $card['type'] ?? (string) greendiz_field( 'case_type', $case_id, '' );
$description = $card['description'] ?? greendiz_first_non_empty(
	array(
		greendiz_field( 'case_card_description', $case_id, '' ),
		greendiz_field( 'opisanie', $case_id, '' ),
	),
	''
);
if ( '' === $description ) {
	$description = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $case_id ) ), 24, '…' );
}
$tint  = greendiz_safe_hex( (string) greendiz_field( 'case_card_tint', $case_id, '#e7e2d8' ) );
$cover = greendiz_get_case_cover( $case_id );

$term_slugs = array();
$terms      = get_the_terms( $case_id, 'portfolio_category' );
if ( is_array( $terms ) ) {
	foreach ( $terms as $term ) {
		$term_slugs[] = sanitize_key( $term->slug );
		if ( '' === $case_type ) {
			$case_type = $term->name;
		}
	}
}
$is_hidden = ! empty( $args['hidden'] );
?>
<article class="portfolio-card" data-cats="<?php echo esc_attr( implode( ' ', $term_slugs ) ); ?>"<?php echo $is_hidden ? ' hidden' : ''; ?>>
 <a class="card portfolio-card-btn" href="<?php echo esc_url( $permalink ); ?>">
  <span class="poster" style="--tint:<?php echo esc_attr( $tint ); ?>">
   <img src="<?php echo esc_url( $cover['url'] ); ?>" width="<?php echo esc_attr( (string) $cover['width'] ); ?>" height="<?php echo esc_attr( (string) $cover['height'] ); ?>" alt="<?php echo esc_attr( $cover['alt'] ); ?>" loading="lazy" decoding="async">
  </span>
  <span class="caption portfolio-caption">
   <strong><?php echo esc_html( $title ); ?></strong>
   <?php if ( '' !== $case_type ) : ?>
    <span class="case-type"><?php echo esc_html( $case_type ); ?></span>
   <?php endif; ?>
  </span>
  <?php if ( '' !== $description ) : ?>
   <span class="card-description portfolio-card-desc"><?php echo esc_html( $description ); ?></span>
  <?php endif; ?>
 </a>
</article>
