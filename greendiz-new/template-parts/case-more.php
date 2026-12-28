<?php
defined( 'ABSPATH' ) || exit;

$related_ids = greendiz_related_project_ids( (int) get_the_ID() );
if ( ! $related_ids ) {
	return;
}
?>
<section class="section wrap case-more" id="more" aria-labelledby="more-title">
 <div class="section-head">
  <h2 id="more-title">Другие проекты</h2>
  <a class="section-link" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>">Все проекты</a>
 </div>
 <div class="case-more-grid" id="related-grid">
  <?php foreach ( $related_ids as $rel_id ) : ?>
   <?php get_template_part( 'template-parts/case-card', null, array( 'post_id' => (int) $rel_id ) ); ?>
  <?php endforeach; ?>
 </div>
 <?php if ( count( $related_ids ) > 3 ) : ?>
  <button type="button" class="section-link case-more-toggle" data-limit="3" hidden aria-controls="related-grid" aria-expanded="false">Показать ещё</button>
 <?php endif; ?>
</section>
