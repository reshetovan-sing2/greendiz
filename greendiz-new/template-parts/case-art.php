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
  <svg class="camp-panorama" viewBox="0 0 500 285" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
   <circle cx="106" cy="166" r="56" fill="#ffa458"/>
   <path class="camp-clouds" fill="#fffaf0" d="M14 105q2-9 18-7 11-14 24-1 14-1 17 8Z"/>
   <path fill="#426994" d="M0 209 48 201 141 158 256 206 361 196 447 173 500 198V285H0Z"/>
   <path fill="#fffaf0" d="M94 180 141 158 180 174 146 170 121 183 124 174ZM417 181 447 173 479 188 452 182 432 190 434 183Z"/>
   <path fill="#172f50" d="M0 241 90 211 247 257 357 246 461 224 500 238V285H0Z"/>
  </svg>
  <?php $image( 'climb', 'cards/camp.webp', 480, 870 ); ?>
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
     <circle cx="67" cy="263" r="9" style="--i:1"/>
     <circle cx="157" cy="218" r="9" style="--i:2"/>
     <circle cx="197" cy="259" r="9" style="--i:3"/>
     <circle cx="253" cy="277" r="9" style="--i:4"/>
     <circle cx="314" cy="330" r="9" style="--i:5"/>
     <circle cx="366" cy="308" r="9" style="--i:6"/>
     <circle cx="440" cy="340" r="9" style="--i:7"/>
     <circle cx="506" cy="246" r="9" style="--i:8"/>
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
  <?php $image( 'sheet', 'cards/valuer.webp', 937, 820 ); ?>
 <?php elseif ( 'payberry' === $slug ) : ?>
  <span class="terminal">
   <?php $image( 'bank-card', 'cases/payberry/card.svg', 1026, 648 ); ?>
   <?php $image( 'reader', 'cases/payberry/reader.webp', 663, 973 ); ?>
  </span>
 <?php endif; ?>
</span>
