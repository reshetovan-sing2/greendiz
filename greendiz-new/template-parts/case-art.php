<?php
/** Decorative layers. Keep large case screens out of the cover requests. */
defined( 'ABSPATH' ) || exit;

$slug  = $args['slug'];
$image = static function ( string $class, string $path, int $width, int $height ) use ( $args ): void {
	printf(
		'<img class="%s" src="%s" width="%d" height="%d" loading="%s" alt="" decoding="async" draggable="false">',
		esc_attr( $class ),
		esc_url( GREENDIZ_URI . '/assets/images/' . $path ),
		$width,
		$height,
		esc_attr( $args['loading'] )
	);
};
?>
<span class="card-art" aria-hidden="true">
 <?php if ( 'vdoh' === $slug ) : ?>
  <span class="card-glow"></span>
  <?php foreach ( array( 'left', 'right' ) as $side ) : ?>
   <svg class="card-star card-star-<?php echo esc_attr( $side ); ?>" viewBox="0 0 34 34" stroke="currentColor" stroke-width="2" fill="none" stroke-linejoin="round"><path d="M2 17Q16 16 17 2Q18 16 32 17Q18 18 17 32Q16 18 2 17Z"/></svg>
  <?php endforeach; ?>
  <?php $image( 'card-phone diary', 'cards/diary.webp', 420, 898 ); ?>
  <?php $image( 'card-phone warmup', 'cards/warmup.webp', 420, 885 ); ?>
  <span class="card-breath">
   <span>Сделай вдох.</span><em>здесь можно не торопиться</em>
   <?php get_template_part( 'template-parts/vdoh-cat' ); ?>
   <small>Вдох носом</small>
  </span>
 <?php elseif ( 'paycards' === $slug ) : ?>
  <span class="scan-corner"></span><span class="scan-corner end"></span>
  <?php $image( 'credit', 'cards/scanner.webp', 820, 522 ); ?>
  <span class="scan-line"></span>
 <?php elseif ( 'yves-rocher' === $slug ) : ?>
  <?php $image( 'letter', 'yves-rocher-email-body.webp', 542, 1084 ); ?>
  <?php $image( 'card-phone notice', 'cards/privee.webp', 440, 885 ); ?>
 <?php elseif ( 'vetreno' === $slug ) : ?>
  <span class="card-glow"></span>
  <?php $image( 'boat', 'cases/vetreno/summer.webp', 480, 480 ); ?>
  <?php $image( 'card-phone cabin', 'cards/sphere.webp', 480, 1011 ); ?>
 <?php elseif ( 'alpuzunkol' === $slug ) : ?>
  <?php $image( 'summit', 'cards/peaks.webp', 940, 625 ); ?>
  <?php $image( 'climb', 'cards/camp.webp', 480, 870 ); ?>
 <?php elseif ( 'paymo' === $slug ) : ?>
  <?php $image( 'paper', 'cases/paymo/cards.webp', 1280, 783 ); ?>
 <?php elseif ( 'redexpress' === $slug ) : ?>
  <?php $image( 'parcel', 'cards/parcel.webp', 690, 690 ); ?>
 <?php elseif ( 'valuer' === $slug ) : ?>
  <?php $image( 'sheet', 'cards/valuer.webp', 937, 820 ); ?>
 <?php elseif ( 'payberry' === $slug ) : ?>
  <span class="terminal">
   <?php $image( 'bank-card', 'cases/payberry/card.svg', 1026, 648 ); ?>
   <?php $image( 'reader', 'cases/payberry/reader.webp', 663, 973 ); ?>
  </span>
 <?php endif; ?>
</span>
