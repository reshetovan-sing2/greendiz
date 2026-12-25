<?php
/**
 * Template Name: Частые вопросы (FAQ)
 *
 * Renders sectioned FAQ from ACF `faq_sections` repeater with instant
 * client-side section filter and search, plus automatic FAQPage JSON-LD.
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

get_header();

$page_id  = get_queried_object_id();
$lead     = (string) greendiz_field( 'faq_lead', $page_id, 'Собрала ответы на вопросы, которые чаще всего возникают до старта, во время работы над сайтом и после запуска.' );
$sections = greendiz_get_faq_sections( $page_id );

$total_questions = 0;
foreach ( $sections as $sec ) {
	if ( ! empty( $sec['items'] ) && is_array( $sec['items'] ) ) {
		$total_questions += count( $sec['items'] );
	}
}
?>
<main id="faq-page">
 <?php
 get_template_part(
 	'template-parts/breadcrumbs',
 	null,
 	array(
 		'wrap'  => true,
 		'items' => array(
 			array(
 				'label' => 'Главная',
 				'url'   => home_url( '/' ),
 			),
 		),
 	)
 );
 ?>

 <div class="wrap editorial-layout">
  <aside class="editorial-sidebar" aria-label="Разделы вопросов и поиск">
   <div class="sidebar-sticky">
    <?php if ( ! empty( $sections ) ) : ?>
     <nav class="sidebar-group sidebar-toc sidebar-faq-nav" aria-label="Разделы вопросов">
      <h2 class="sidebar-heading">Разделы</h2>
      <ul class="toc-list" id="wp-faq-toc">
       <?php
       $first_nav_done = false;
       foreach ( $sections as $idx => $sec ) :
       	$sec_title = (string) ( $sec['title'] ?? '' );
       	$sec_items = isset( $sec['items'] ) && is_array( $sec['items'] ) ? $sec['items'] : array();
       	$sec_slug  = ! empty( $sec['slug'] ) ? sanitize_key( (string) $sec['slug'] ) : 'sec-' . ( $idx + 1 );
       	if ( '' === $sec_title || empty( $sec_items ) ) {
       		continue;
       	}
       	$link_class = '';
       	if ( ! $first_nav_done ) {
       		$link_class     = ' class="is-active"';
       		$first_nav_done = true;
       	}
       	?>
        <li>
         <a href="#faq-<?php echo esc_attr( $sec_slug ); ?>"<?php echo $link_class; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $sec_title ); ?></a>
        </li>
       <?php endforeach; ?>
      </ul>
     </nav>
    <?php endif; ?>

    <div class="sidebar-group sidebar-search-group">
     <div class="sidebar-search">
      <label for="wp-faq-search" class="sr-only">Поиск по вопросам</label>
      <svg class="sidebar-search-icon" aria-hidden="true"><use href="#search"/></svg>
      <input id="wp-faq-search" type="search" placeholder="Поиск по вопросам..." autocomplete="off">
      <button type="button" id="wp-faq-search-clear" class="sidebar-search-clear" aria-label="Очистить поиск" hidden>
       <svg aria-hidden="true"><use href="#cross"/></svg>
      </button>
     </div>
    </div>

    <button type="button" id="wp-faq-reset" class="sidebar-reset" hidden>Сбросить поиск</button>
   </div>
  </aside>

  <section class="editorial-main" aria-labelledby="faq-title">
   <header class="blog-head">
    <div class="blog-head-row">
     <h1 id="faq-title" class="page-title"><?php the_title(); ?></h1>
     <span id="wp-faq-count" class="blog-count" aria-live="polite"><?php echo esc_html( greendiz_plural( $total_questions, 'вопрос', 'вопроса', 'вопросов' ) ); ?></span>
    </div>
    <?php if ( '' !== $lead ) : ?>
     <p class="blog-lead"><?php echo esc_html( $lead ); ?></p>
    <?php endif; ?>
   </header>

   <div id="wp-faq-sections" class="faq-groups" aria-live="polite">
    <?php foreach ( $sections as $idx => $sec ) : ?>
     <?php
     $sec_title = (string) ( $sec['title'] ?? '' );
     $sec_desc  = (string) ( $sec['description'] ?? '' );
     $sec_items = isset( $sec['items'] ) && is_array( $sec['items'] ) ? $sec['items'] : array();
     $sec_slug  = ! empty( $sec['slug'] ) ? sanitize_key( (string) $sec['slug'] ) : 'sec-' . ( $idx + 1 );
     if ( '' === $sec_title || empty( $sec_items ) ) {
     	continue;
     }
     ?>
     <section class="faq-group" id="faq-<?php echo esc_attr( $sec_slug ); ?>" data-faq-group="<?php echo esc_attr( $sec_slug ); ?>" aria-labelledby="faq-head-<?php echo esc_attr( $sec_slug ); ?>">
      <div class="faq-group-head">
       <div class="faq-group-title-row">
        <h2 id="faq-head-<?php echo esc_attr( $sec_slug ); ?>" class="faq-group-title"><?php echo esc_html( $sec_title ); ?></h2>
        <span class="faq-group-count"><?php echo esc_html( greendiz_plural( count( $sec_items ), 'вопрос', 'вопроса', 'вопросов' ) ); ?></span>
       </div>
       <?php if ( '' !== $sec_desc ) : ?>
        <p class="faq-group-desc"><?php echo esc_html( $sec_desc ); ?></p>
       <?php endif; ?>
      </div>
      <div class="accordion faq-accordion">
       <?php foreach ( $sec_items as $item ) : ?>
        <?php if ( ! empty( $item['question'] ) ) : ?>
         <details data-faq-item="1">
          <summary><?php echo esc_html( (string) $item['question'] ); ?></summary>
          <div class="disclosure-body"><?php echo wp_kses_post( (string) ( $item['answer'] ?? '' ) ); ?></div>
         </details>
        <?php endif; ?>
       <?php endforeach; ?>
      </div>
     </section>
    <?php endforeach; ?>
   </div>

   <div id="wp-faq-empty" class="blog-empty" hidden>
    <h2>По этому запросу вопросов нет</h2>
    <p>Попробуйте другое слово для поиска или напишите мне напрямую — с радостью отвечу на ваш вопрос.</p>
    <button type="button" id="wp-faq-empty-reset" class="pill">Показать все вопросы</button>
   </div>

   <?php
   get_template_part(
   	'template-parts/cta-banner',
   	null,
   	array(
   		'class'   => 'faq-cta',
   		'id'      => 'faq-cta-title',
   		'heading' => 'Остался свой вопрос?',
   		'text'    => 'Напишите пару строк о задаче — отвечу лично, без автоворонок и навязывания лишних услуг.',
   	)
   );
   ?>
  </section>
 </div>
</main>
<?php
get_footer();
