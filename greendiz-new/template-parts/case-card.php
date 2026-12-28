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

$card        = greendiz_card_data( $case_id );
$title       = $card['name'];
$permalink   = (string) get_permalink( $case_id );
$categories  = greendiz_case_categories( $case_id );
$description = $card['description'];
$tint  = greendiz_safe_hex( (string) greendiz_field( 'case_card_tint', $case_id, '#e7e2d8' ) );
$cover = greendiz_get_case_cover( $case_id );

$term_slugs = array_keys( $categories );
$is_hidden  = ! empty( $args['hidden'] );
$loading    = ! empty( $args['eager'] ) ? 'eager' : 'lazy';
?>
<article class="portfolio-card" data-cats="<?php echo esc_attr( implode( ' ', $term_slugs ) ); ?>"<?php echo $is_hidden ? ' hidden' : ''; ?>>
 <a class="card portfolio-card-btn"<?php if ( ! empty( $args['home'] ) ) : ?> data-project="<?php echo esc_attr( wp_json_encode( $card, JSON_UNESCAPED_UNICODE ) ); ?>"<?php endif; ?> href="<?php echo esc_url( $permalink ); ?>">
  <span class="poster" style="--tint:<?php echo esc_attr( $tint ); ?>">
   <?php if ( $cover['url'] ) : ?>
   <img src="<?php echo esc_url( $cover['url'] ); ?>" width="<?php echo esc_attr( (string) $cover['width'] ); ?>" height="<?php echo esc_attr( (string) $cover['height'] ); ?>" alt="" loading="<?php echo esc_attr( $loading ); ?>" decoding="async">
   <?php endif; ?>
  </span>
  <span class="caption portfolio-caption">
   <strong><?php echo esc_html( $title ); ?></strong>
   <?php foreach ( $categories as $category ) : ?>
    <span class="case-type"><?php echo esc_html( $category ); ?></span>
   <?php endforeach; ?>
  </span>
  <?php if ( '' !== $description ) : ?>
   <span class="card-description portfolio-card-desc"><?php echo esc_html( $description ); ?></span>
  <?php endif; ?>
 </a>
</article>
