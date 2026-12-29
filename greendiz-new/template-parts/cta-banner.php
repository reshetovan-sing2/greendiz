<?php
/**
 * Reusable Electric-Blue CTA Banner.
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

$heading     = isset( $args['heading'] ) && '' !== $args['heading'] ? (string) $args['heading'] : 'Есть задача на сайт или редизайн?';
$text        = isset( $args['text'] ) && '' !== $args['text'] ? (string) $args['text'] : 'Напишите пару строк о проекте — посмотрю текущий сайт или наброски и предложу понятный план запуска.';
$button_text = isset( $args['button_text'] ) && '' !== $args['button_text'] ? (string) $args['button_text'] : 'Обсудить проект';
$raw_classes = isset( $args['class'] ) ? preg_split( '/\s+/', trim( (string) $args['class'] ) ) : array();
$clean_cls   = is_array( $raw_classes ) ? array_filter( array_map( 'sanitize_html_class', $raw_classes ) ) : array();
$extra_class = ! empty( $clean_cls ) ? ' ' . implode( ' ', $clean_cls ) : '';
$cta_id      = isset( $args['id'] ) ? sanitize_html_class( (string) $args['id'] ) : 'section-cta-title';
$custom_url  = isset( $args['url'] ) && '' !== trim( (string) $args['url'] ) ? greendiz_safe_url( (string) $args['url'] ) : '';
$cta_url     = '' !== $custom_url ? $custom_url : greendiz_get_url( 'contacts' );
?>
<section class="article-cta<?php echo esc_attr( $extra_class ); ?>" aria-labelledby="<?php echo esc_attr( $cta_id ); ?>">
 <div>
  <h2 id="<?php echo esc_attr( $cta_id ); ?>"><?php echo esc_html( $heading ); ?></h2>
  <p><?php echo esc_html( $text ); ?></p>
 </div>
 <div class="article-cta-actions">
  <a class="pill"<?php echo '' === $custom_url ? ' data-project-contact' : ''; ?> href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $button_text ); ?><svg aria-hidden="true"><use href="#diagonal"/></svg></a>
 </div>
</section>
