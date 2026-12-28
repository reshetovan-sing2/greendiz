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
  <svg class="camp-panorama" viewBox="0 0 500 285" preserveAspectRatio="none" aria-hidden="true">
   <circle cx="136" cy="91" r="68" fill="#ffab67"/>
   <g class="camp-clouds" fill="#fffdf2">
    <path d="M-40 78h143q-5-11-25-10C74 47 40 44 32 63Q8 59-2 70Z"/>
    <path d="M165 100h113l-15-7-20-1q-15-31-40-5-17-3-22 8Z"/>
   </g>
   <path fill="#799fbc" d="M0 151 61 110 82 128 112 114 146 140 189 92 202 96 232 59 295 142 412 126 464 82 500 110V285H0Z"/>
   <path fill="#fffcf0" d="M0 151 61 110 82 128 112 114 146 140 107 126 91 140 60 119 47 136 48 128ZM146 140 189 92 202 96 232 59 295 142 245 100 233 77 221 106 216 96 183 128 193 106ZM412 126 464 82 500 110 462 94 458 104 451 100Z"/>
   <path fill="#466c8a" d="M0 175 73 148 130 186 238 125 322 192 500 130V285H0Z"/>
   <path fill="#254763" d="M0 222 69 191 182 238 267 191 345 222 500 170V285H0Z"/>
   <path fill="#112a40" d="M0 220 43 205 51 192 80 187 95 165 156 160 140 180 147 190 128 208 164 237 179 231 236 285H0Z"/>
   <path fill="#365771" d="M0 220 43 205 51 192 80 187 95 165 156 160 105 174 91 197 66 199 45 227 47 212Z"/>
   <g fill="#102438">
    <path d="M112 126l16 1 5 29 6 2v4h-12l-6-24-9 22 5 1v3h-13z"/>
    <path d="M111 105q1-8 11-8l6 4 4 24-19 6-5-8z"/>
    <circle cx="122" cy="91" r="7"/>
    <path fill="#d84319" d="M114 91a7 7 0 0 1 15-2l5 1-19 3Z"/>
    <rect x="100" y="99" width="13" height="25" rx="5" fill="#ef501c" transform="rotate(10 106 111)"/>
    <path d="m124 104 9 10 10-3" fill="none" stroke="#102438" stroke-width="5" stroke-linecap="round"/>
    <path d="m144 107 4 54" stroke="#102438" stroke-width="2"/>
   </g>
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
