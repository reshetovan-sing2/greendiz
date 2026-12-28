<?php
defined( 'ABSPATH' ) || exit;

$review = greendiz_get_case_review( (int) ( $args['post_id'] ?? get_the_ID() ) );
if ( ! $review ) {
	return;
}
if ( empty( $args['inline'] ) ) : ?>
<aside class="case-review-section<?php echo empty( $args['wrap'] ) ? '' : ' wrap'; ?>" aria-label="Отзыв клиента">
<?php endif; ?>
 <figure class="case-review-card">
  <blockquote><?php echo esc_html( $review['text'] ); ?></blockquote>
  <?php if ( $review['photo_url'] || $review['author_name'] || $review['author_role'] ) : ?>
   <figcaption>
    <?php if ( $review['photo_url'] ) : ?>
     <img src="<?php echo esc_url( $review['photo_url'] ); ?>" width="60" height="60" alt="" loading="lazy" decoding="async">
    <?php endif; ?>
    <div>
     <?php if ( $review['author_name'] ) : ?><strong><?php echo esc_html( $review['author_name'] ); ?></strong><?php endif; ?>
     <?php if ( $review['author_role'] ) : ?><span><?php echo esc_html( $review['author_role'] ); ?></span><?php endif; ?>
    </div>
   </figcaption>
  <?php endif; ?>
 </figure>
<?php if ( empty( $args['inline'] ) ) : ?>
</aside>
<?php endif; ?>
