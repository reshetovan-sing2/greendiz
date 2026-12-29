<?php
/** Decorative layers. Keep large case screens out of the cover requests. */
defined( 'ABSPATH' ) || exit;

$slug  = $args['slug'];
$image = static function ( string $class, string $path, int $width, int $height, string $small = '' ) use ( $args ): void {
	printf(
		'<img class="%s" src="%s"%s width="%d" height="%d" loading="%s" alt="" decoding="async" draggable="false">',
		esc_attr( $class ),
		esc_url( GREENDIZ_URI . '/assets/images/' . $path ),
		$small ? sprintf(
			' srcset="%s 640w, %s 1200w" sizes="(max-width: 720px) 67vw, min(33vw, 580px)"',
			esc_url( GREENDIZ_URI . '/assets/images/cards/' . $small ),
			esc_url( GREENDIZ_URI . '/assets/images/' . $path )
		) : '',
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
  <?php $image( 'vt-booking', 'previews/vetreno-booking.webp', 1200, 760, 'vetreno-640.webp' ); ?>
  <?php $image( 'vt-lodge', 'cases/vetreno/autumn.webp', 480, 480 ); ?>
  <?php $image( 'vt-board', 'cases/vetreno/summer.webp', 480, 480 ); ?>
 <?php elseif ( 'alpuzunkol' === $slug ) : ?>
  <?php $image( 'camp-desktop', 'previews/alpuzunkol-desktop.webp', 1200, 760, 'uzunkol-640.webp' ); ?>
  <?php $image( 'camp-mobile', 'cards/camp.webp', 480, 870 ); ?>
 <?php elseif ( 'paymo' === $slug ) : ?>
  <?php $image( 'pm-receipt', 'cases/paymo/receipt.webp', 596, 2000 ); ?>
  <span class="pm-cards pm-cards-light"><?php $image( 'pm-mark', 'cases/paymo/logo.webp', 1800, 304 ); ?></span>
  <span class="pm-cards pm-cards-dark"><?php $image( 'pm-mark', 'cases/paymo/logo-white.webp', 1235, 209 ); ?></span>
 <?php elseif ( 'redexpress' === $slug ) : ?>
  <span class="rx-desktop">
   <?php $image( 'rx-nav', 'cards/rx-nav.webp', 1080, 73 ); ?>
   <span class="rx-heading"><small>География доставки</small>До двери в <span>60 городах</span></span>
   <span class="rx-map">
    <?php $image( 'rx-territory', 'cards/rx-map.webp', 720, 405 ); ?>
    <svg class="rx-points" viewBox="0 0 720 405" aria-hidden="true" fill="#ef2017" stroke="#fff" stroke-width="2">
     <circle cx="116" cy="235" r="9" style="--i:0"/>
     <circle cx="67" cy="263" r="5" style="--i:1"/>
     <circle cx="157" cy="218" r="9" style="--i:2"/>
     <circle cx="197" cy="259" r="5" style="--i:3"/>
     <circle cx="253" cy="277" r="5" style="--i:4"/>
     <circle cx="314" cy="330" r="9" style="--i:5"/>
     <circle cx="366" cy="308" r="5" style="--i:6"/>
     <circle cx="440" cy="340" r="9" style="--i:7"/>
     <circle cx="506" cy="246" r="5" style="--i:8"/>
     <circle cx="619" cy="326" r="9" style="--i:9"/>
    </svg>
   </span>
   <span class="rx-places">
    <span>Москва и Санкт-Петербург<small>Доставка на следующий день</small></span>
    <span>В пределах 60 городов<small>До двери без наценки</small></span>
    <span>В радиусе 100 км<small>Доставка за город</small></span>
   </span>
  </span>
  <span class="rx-mobile"><?php $image( 'rx-home', 'cards/rx-phone.webp', 420, 845 ); ?></span>
 <?php elseif ( 'valuer' === $slug ) : ?>
  <?php $image( 'valuer-steps', 'cards/valuer-1.webp', 440, 899 ); ?>
  <?php $image( 'valuer-data', 'cards/valuer-3.webp', 440, 899 ); ?>
  <?php $image( 'valuer-home', 'cards/valuer-0.webp', 440, 899 ); ?>
  <?php $image( 'valuer-menu', 'cards/valuer-2.webp', 440, 899 ); ?>
 <?php elseif ( 'payberry' === $slug ) : ?>
  <?php $image( 'berry-order', 'cases/payberry/phone0.webp', 700, 1396 ); ?>
  <span class="terminal">
   <?php $image( 'bank-card', 'cases/payberry/card.svg', 1026, 648 ); ?>
   <?php $image( 'reader', 'cases/payberry/reader.webp', 663, 973 ); ?>
  </span>
 <?php endif; ?>
</span>
