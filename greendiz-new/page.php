<?php
/**
 * Universal WordPress Page Template (legal documents, sitemap, working terms, service pages).
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$page_id      = get_the_ID();
	$lead         = greendiz_first_non_empty(
		array(
			greendiz_field( 'post_lead', $page_id, '' ),
			greendiz_field( 'page_lead', $page_id, '' ),
		),
		''
	);
	$show_updated = (bool) greendiz_field( 'page_show_updated', $page_id, true );
	$host         = wp_parse_url( home_url( '/' ), PHP_URL_HOST ) ?: 'greendiz.ru';
	$ctor         = greendiz_get_construktor_parts( $page_id );
	?>
<main id="generic-page" class="wrap">
 <?php
 get_template_part(
 	'template-parts/breadcrumbs',
 	null,
 	array(
 		'items' => array(
 			array(
 				'label' => 'Главная',
 				'url'   => home_url( '/' ),
 			),
 		),
 	)
 );
 ?>

 <header class="page-generic-head">
  <h1><?php the_title(); ?></h1>
  <?php if ( '' !== $lead ) : ?>
   <p class="page-generic-lead"><?php echo esc_html( $lead ); ?></p>
  <?php endif; ?>
  <?php if ( $show_updated ) : ?>
   <p class="page-generic-meta">Обновлено <?php echo esc_html( get_the_modified_date( 'j F Y' ) ); ?> · <?php echo esc_html( $host ); ?></p>
  <?php endif; ?>
 </header>

 <article class="page-generic-body">
  <div class="article-prose page-prose">
   <?php
   $raw_page_body = trim( (string) get_the_content( null, false, $page_id ) );
   $page_html     = '' !== $raw_page_body ? (string) apply_filters( 'the_content', $raw_page_body ) : '';
   if ( '' !== trim( $ctor['html'] ) ) {
   	$page_html = trim( $page_html . "\n" . do_shortcode( wp_kses_post( $ctor['html'] ) ) );
   }
   echo greendiz_wrap_prose_tables( $page_html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped/filtered via the_content and wp_kses_post.
   ?>
  </div>
  <?php if ( ! empty( $ctor['faq'] ) ) : ?>
   <section class="article-faq-section" id="page-faq" aria-labelledby="page-faq-title">
    <h2 id="page-faq-title">Частые вопросы</h2>
    <div class="article-faq accordion">
     <?php foreach ( $ctor['faq'] as $item ) : ?>
      <?php if ( ! empty( $item['question'] ) ) : ?>
       <details>
        <summary><?php echo esc_html( $item['question'] ); ?></summary>
        <div class="disclosure-body"><?php echo wp_kses_post( $item['answer'] ); ?></div>
       </details>
      <?php endif; ?>
     <?php endforeach; ?>
    </div>
   </section>
  <?php endif; ?>
 </article>
</main>
	<?php
endwhile;

get_footer();
