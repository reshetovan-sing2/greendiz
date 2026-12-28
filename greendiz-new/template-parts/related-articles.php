<?php
defined( 'ABSPATH' ) || exit;

foreach ( $args['posts'] as $rel ) :
	$rid          = (int) $rel->ID;
	$rcats        = get_the_category( $rid );
	$rcat         = ! empty( $rcats ) ? $rcats[0]->name : 'Статья';
	$rctor        = greendiz_get_construktor_parts( $rid );
	$rcontent     = trim( (string) get_post_field( 'post_content', $rid ) . "\n" . $rctor['html'] );
	$rexcerpt     = (string) greendiz_field( 'post_lead', $rid, '' );
	if ( '' === $rexcerpt ) {
		$rexcerpt = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $rid ) ), 22, '…' );
	}
	if ( '' === $rexcerpt && '' !== $rctor['html'] ) {
		$rexcerpt = wp_trim_words( wp_strip_all_tags( $rctor['html'] ), 22, '…' );
	}
	$rread = (string) greendiz_field( 'post_reading_time', $rid, '' );
	if ( '' === $rread ) {
		$rread = greendiz_reading_time( $rcontent, true );
	} else {
		$rread = trim( (string) preg_replace( '/\s+чтения$/u', '', $rread ) );
	}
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
