<?php
defined( 'ABSPATH' ) || exit;

foreach ( $args['posts'] as $rel ) :
	$rid = (int) $rel->ID;
	list( $rcat, $rexcerpt, $rread ) = greendiz_article_card_data( $rid );
?>
<article class="blog-card">
 <a class="blog-card-link" href="<?php echo esc_url( (string) get_permalink( $rid ) ); ?>">
  <div class="blog-card-body">
   <div class="blog-card-meta-row">
    <div class="blog-card-meta">
     <span class="blog-card-cat"><?php echo esc_html( $rcat ); ?></span>
     <span class="blog-card-time"><?php echo esc_html( $rread ); ?></span>
    </div>
    <svg aria-hidden="true"><use href="#diagonal"/></svg>
   </div>
   <h3 class="blog-card-title"><?php echo esc_html( get_the_title( $rid ) ); ?></h3>
   <?php if ( '' !== $rexcerpt ) : ?>
    <p class="blog-card-excerpt"><?php echo esc_html( $rexcerpt ); ?></p>
   <?php endif; ?>
  </div>
 </a>
</article>
<?php endforeach; ?>
