<?php
defined( 'ABSPATH' ) || exit;

$related_ids = get_posts(
	array(
		'post_type'      => 'portfolio',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'post__not_in'   => array( get_the_ID() ),
		'fields'         => 'ids',
		'no_found_rows'  => true,
	)
);
if ( ! $related_ids ) {
	return;
}
?>
<section class="section wrap case-more" id="more" aria-labelledby="more-title">
 <div class="section-head">
  <h2 id="more-title">Другие проекты</h2>
  <a class="section-link" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>">Все проекты</a>
 </div>
 <div class="case-more-grid">
  <?php foreach ( $related_ids as $rel_id ) : ?>
   <?php get_template_part( 'template-parts/case-card', null, array( 'post_id' => (int) $rel_id ) ); ?>
  <?php endforeach; ?>
 </div>
</section>
