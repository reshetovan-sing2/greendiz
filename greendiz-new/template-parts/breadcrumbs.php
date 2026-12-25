<?php
/**
 * Semantic Breadcrumbs (omits current page per Greendiz design system).
 *
 * Expected $args:
 * - items: array of [ 'label' => string, 'url' => string ]
 * - wrap:  bool (whether to add .wrap class on <nav>, default false)
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

$items = isset( $args['items'] ) && is_array( $args['items'] ) ? $args['items'] : array();
$wrap  = ! empty( $args['wrap'] );

if ( empty( $items ) ) {
	return;
}

$nav_class = $wrap ? 'breadcrumbs wrap' : 'breadcrumbs';
?>
<nav class="<?php echo esc_attr( $nav_class ); ?>" aria-label="Хлебные крошки">
 <ol>
  <?php foreach ( $items as $item ) : ?>
   <?php if ( ! empty( $item['label'] ) && ! empty( $item['url'] ) ) : ?>
    <li><a href="<?php echo esc_url( (string) $item['url'] ); ?>"><?php echo esc_html( (string) $item['label'] ); ?></a></li>
   <?php endif; ?>
  <?php endforeach; ?>
 </ol>
</nav>
<?php
// Output BreadcrumbList JSON-LD only when neither Rank Math nor Yoast SEO is active.
if ( ! greendiz_has_seo_plugin() ) {
	$list_elements = array();
	$position      = 1;
	foreach ( $items as $item ) {
		if ( ! empty( $item['label'] ) && ! empty( $item['url'] ) ) {
			$raw_url  = trim( (string) $item['url'] );
			$item_url = ( str_starts_with( $raw_url, '/' ) && ! str_starts_with( $raw_url, '//' ) )
				? home_url( $raw_url )
				: $raw_url;
			$list_elements[] = array(
				'@type'    => 'ListItem',
				'position' => $position++,
				'name'     => (string) $item['label'],
				'item'     => $item_url,
			);
		}
	}
	if ( ! empty( $list_elements ) ) {
		$schema = array(
			'@context'        => 'https://schema.org',
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $list_elements,
		);
		echo '<script type="application/ld+json">' . greendiz_json_ld_encode( $schema ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Encoded safely with HEX tag escaping.
	}
}
