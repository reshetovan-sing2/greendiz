<?php
/**
 * Template Name: Стоимость
 *
 * Dedicated Pricing & Work Formats page template (`page-price.php`).
 * All copy is stored in ACF fields (`group_gd_price`) — editable directly in wp-admin
 * and populated cleanly via the standalone one-time `greendiz-price-seeder` plugin.
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

get_header();

$settings = greendiz_get_settings();
$page_id  = get_queried_object_id();

// 1. Hero.
$hero_h1        = greendiz_first_non_empty( array( greendiz_field( 'price_h1', $page_id, '' ) ), get_the_title( $page_id ) );
$hero_text      = (string) greendiz_field( 'price_hero_text', $page_id, '' );
$hero_cta_label = trim( (string) greendiz_field( 'price_hero_cta_label', $page_id, '' ) );
$hero_cta_note  = trim( (string) greendiz_field( 'price_hero_cta_note', $page_id, '' ) );

// 2. Helping practices notice.
$psy_show_raw   = greendiz_field( 'price_psy_show', $page_id, '' );
$psy_title      = trim( (string) greendiz_field( 'price_psy_title', $page_id, '' ) );
$psy_text       = trim( (string) greendiz_field( 'price_psy_text', $page_id, '' ) );
$psy_link_label = trim( (string) greendiz_field( 'price_psy_link_label', $page_id, '' ) );
$psy_link_url   = trim( (string) greendiz_field( 'price_psy_link_url', $page_id, '' ) );
$psy_enabled    = ( '' === $psy_show_raw || (bool) $psy_show_raw ) && ( '' !== $psy_title || '' !== $psy_text );

// 3. Pricing factors.
$factors_heading = trim( (string) greendiz_field( 'price_factors_heading', $page_id, '' ) );
$factors_lead    = trim( (string) greendiz_field( 'price_factors_lead', $page_id, '' ) );
$factors         = greendiz_get_repeater_rows( 'price_factors', $page_id, array( 'title', 'text' ) );

// 4. Work formats accordion.
$formats_heading = trim( (string) greendiz_field( 'price_formats_heading', $page_id, '' ) );
$formats_note    = trim( (string) greendiz_field( 'price_formats_note', $page_id, '' ) );
$formats         = greendiz_get_repeater_rows( 'price_formats', $page_id, array( 'title', 'text' ) );

// 5. Calculation process & start options.
$process_heading = trim( (string) greendiz_field( 'price_process_heading', $page_id, '' ) );
$process_note    = trim( (string) greendiz_field( 'price_process_note', $page_id, '' ) );
$steps           = greendiz_get_repeater_rows( 'price_steps', $page_id, array( 'title', 'text' ) );
$start_heading   = trim( (string) greendiz_field( 'price_start_heading', $page_id, '' ) );
$start_options   = greendiz_get_repeater_rows( 'price_start_options', $page_id, array( 'title', 'text' ) );

// 6. FAQ accordion (also automatically injected into FAQPage JSON-LD in inc/seo-geo.php).
$faq_heading = trim( (string) greendiz_field( 'price_faq_heading', $page_id, '' ) );
$faq_note    = trim( (string) greendiz_field( 'price_faq_note', $page_id, '' ) );
$faq_items   = greendiz_get_price_faq( $page_id );

// 7. Final contact CTA block.
$cta_heading = trim( (string) greendiz_field( 'price_cta_heading', $page_id, '' ) );
$cta_text    = trim( (string) greendiz_field( 'price_cta_text', $page_id, '' ) );
$cta_caption = trim( (string) greendiz_field( 'price_cta_caption', $page_id, '' ) );

$contacts_url  = greendiz_get_url( 'contacts' );
$telegram_href = ! empty( $settings['telegram_url'] ) ? greendiz_safe_url( $settings['telegram_url'] ) : esc_url( $contacts_url );
$email_href    = ! empty( $settings['email'] ) ? esc_url( 'mailto:' . $settings['email'], array( 'mailto' ) ) : esc_url( $contacts_url );
?>
<main id="price-page" class="wrap">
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

 <section class="price-hero" aria-labelledby="price-title">
  <h1 id="price-title"><?php echo esc_html( $hero_h1 ); ?></h1>
  <?php if ( '' !== trim( $hero_text ) || '' !== $hero_cta_label ) : ?>
   <div class="price-hero-body">
    <?php if ( '' !== trim( $hero_text ) ) : ?>
     <div class="price-hero-text">
      <?php echo wp_kses_post( greendiz_format_wysiwyg( $hero_text ) ); ?>
     </div>
    <?php endif; ?>
    <?php if ( '' !== $hero_cta_label ) : ?>
     <div class="price-hero-cta">
      <a class="pill" href="#price-contact"><?php echo esc_html( $hero_cta_label ); ?><svg aria-hidden="true"><use href="#arrow-down"/></svg></a>
      <?php if ( '' !== $hero_cta_note ) : ?>
       <p class="price-cta-note"><?php echo esc_html( $hero_cta_note ); ?></p>
      <?php endif; ?>
     </div>
    <?php endif; ?>
   </div>
  <?php endif; ?>
 </section>

 <?php if ( $psy_enabled ) : ?>
  <aside class="price-psy" aria-labelledby="price-psy-title">
   <div class="price-psy-copy">
    <?php if ( '' !== $psy_title ) : ?>
     <h2 id="price-psy-title"><?php echo esc_html( $psy_title ); ?></h2>
    <?php endif; ?>
    <?php if ( '' !== $psy_text ) : ?>
     <p><?php echo esc_html( $psy_text ); ?></p>
    <?php endif; ?>
   </div>
   <?php if ( '' !== $psy_link_label && '' !== $psy_link_url ) : ?>
    <a class="price-psy-link" href="<?php echo greendiz_safe_url( $psy_link_url ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped via greendiz_safe_url. ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $psy_link_label ); ?><svg aria-hidden="true"><use href="#diagonal"/></svg></a>
   <?php endif; ?>
  </aside>
 <?php endif; ?>

 <?php if ( ! empty( $factors ) ) : ?>
  <section class="price-section" aria-labelledby="price-factors-title">
   <div class="price-section-head">
    <?php if ( '' !== $factors_heading ) : ?>
     <h2 id="price-factors-title"><?php echo esc_html( $factors_heading ); ?></h2>
    <?php endif; ?>
    <?php if ( '' !== $factors_lead ) : ?>
     <p class="price-section-lead"><?php echo esc_html( $factors_lead ); ?></p>
    <?php endif; ?>
   </div>
   <ol class="price-factors-list">
    <?php foreach ( $factors as $i => $factor ) : ?>
     <?php if ( '' === $factor['title'] && '' === $factor['text'] ) : ?>
      <?php continue; ?>
     <?php endif; ?>
     <li>
      <span class="price-factor-num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
      <?php if ( '' !== $factor['title'] ) : ?>
       <h3><?php echo esc_html( $factor['title'] ); ?></h3>
      <?php endif; ?>
      <?php if ( '' !== $factor['text'] ) : ?>
       <p><?php echo esc_html( $factor['text'] ); ?></p>
      <?php endif; ?>
     </li>
    <?php endforeach; ?>
   </ol>
  </section>
 <?php endif; ?>

 <?php if ( ! empty( $formats ) ) : ?>
  <section class="price-section" aria-labelledby="price-formats-title">
   <div class="steps-head">
    <?php if ( '' !== $formats_heading ) : ?>
     <h2 id="price-formats-title"><?php echo esc_html( $formats_heading ); ?></h2>
    <?php endif; ?>
    <?php if ( '' !== $formats_note ) : ?>
     <span class="steps-note"><?php echo esc_html( $formats_note ); ?></span>
    <?php endif; ?>
   </div>
   <div class="accordion price-formats-accordion">
    <?php foreach ( $formats as $idx => $format ) : ?>
     <?php if ( '' === $format['title'] ) : ?>
      <?php continue; ?>
     <?php endif; ?>
     <details<?php echo 0 === $idx ? ' open' : ''; ?>>
      <summary><?php echo esc_html( $format['title'] ); ?></summary>
      <div class="disclosure-body">
       <?php echo wp_kses_post( greendiz_format_wysiwyg( $format['text'] ) ); ?>
      </div>
     </details>
    <?php endforeach; ?>
   </div>
  </section>
 <?php endif; ?>

 <?php if ( ! empty( $steps ) || ! empty( $start_options ) ) : ?>
  <section class="price-section" aria-labelledby="price-process-title">
   <div class="steps-head">
    <?php if ( '' !== $process_heading ) : ?>
     <h2 id="price-process-title"><?php echo esc_html( $process_heading ); ?></h2>
    <?php endif; ?>
    <?php if ( '' !== $process_note ) : ?>
     <span class="steps-note"><?php echo esc_html( $process_note ); ?></span>
    <?php endif; ?>
   </div>
   <?php if ( ! empty( $steps ) ) : ?>
    <div class="steps-grid">
     <?php foreach ( $steps as $i => $step ) : ?>
      <?php if ( '' === $step['title'] && '' === $step['text'] ) : ?>
       <?php continue; ?>
      <?php endif; ?>
      <article class="step-item">
       <span class="step-num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
       <?php if ( '' !== $step['title'] ) : ?>
        <h3><?php echo esc_html( $step['title'] ); ?></h3>
       <?php endif; ?>
       <?php if ( '' !== $step['text'] ) : ?>
        <p><?php echo esc_html( $step['text'] ); ?></p>
       <?php endif; ?>
      </article>
     <?php endforeach; ?>
    </div>
   <?php endif; ?>

   <?php if ( ! empty( $start_options ) ) : ?>
    <div class="price-start-options">
     <?php if ( '' !== $start_heading ) : ?>
      <h3 class="price-start-heading"><?php echo esc_html( $start_heading ); ?></h3>
     <?php endif; ?>
     <div class="price-start-grid">
      <?php foreach ( $start_options as $option ) : ?>
       <?php if ( '' === $option['title'] && '' === $option['text'] ) : ?>
        <?php continue; ?>
       <?php endif; ?>
       <article class="price-start-card">
        <?php if ( '' !== $option['title'] ) : ?>
         <h4><?php echo esc_html( $option['title'] ); ?></h4>
        <?php endif; ?>
        <?php if ( '' !== $option['text'] ) : ?>
         <p><?php echo esc_html( $option['text'] ); ?></p>
        <?php endif; ?>
       </article>
      <?php endforeach; ?>
     </div>
    </div>
   <?php endif; ?>
  </section>
 <?php endif; ?>

 <?php if ( ! empty( $faq_items ) ) : ?>
  <section class="price-section price-faq-layout" aria-labelledby="price-faq-title">
   <div class="price-faq-head">
    <?php if ( '' !== $faq_heading ) : ?>
     <h2 id="price-faq-title"><?php echo esc_html( $faq_heading ); ?></h2>
    <?php endif; ?>
    <?php if ( '' !== $faq_note ) : ?>
     <span class="steps-note"><?php echo esc_html( $faq_note ); ?></span>
    <?php endif; ?>
   </div>
   <div class="accordion price-faq-accordion">
    <?php foreach ( $faq_items as $item ) : ?>
     <details>
      <summary><?php echo esc_html( $item['question'] ); ?></summary>
      <div class="disclosure-body">
       <?php echo wp_kses_post( greendiz_format_wysiwyg( $item['answer'] ) ); ?>
      </div>
     </details>
    <?php endforeach; ?>
   </div>
  </section>
 <?php endif; ?>

 <?php if ( '' !== $cta_heading || '' !== $cta_text ) : ?>
  <section id="price-contact" class="price-cta" aria-labelledby="price-cta-title">
   <div class="price-cta-copy">
    <?php if ( '' !== $cta_heading ) : ?>
     <h2 id="price-cta-title"><?php echo esc_html( $cta_heading ); ?></h2>
    <?php endif; ?>
    <?php if ( '' !== $cta_text ) : ?>
     <p><?php echo esc_html( $cta_text ); ?></p>
    <?php endif; ?>
   </div>
   <div class="price-cta-side">
    <div class="price-cta-actions">
     <a class="pill" href="<?php echo $telegram_href; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped via greendiz_safe_url/esc_url. ?>"<?php echo ! empty( $settings['telegram_url'] ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>Написать в Telegram<svg aria-hidden="true"><use href="#diagonal"/></svg></a>
     <a class="pill is-outline" href="<?php echo $email_href; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>">Написать на почту<svg aria-hidden="true"><use href="#diagonal"/></svg></a>
    </div>
    <?php if ( '' !== $cta_caption ) : ?>
     <p class="price-cta-caption"><?php echo esc_html( $cta_caption ); ?></p>
    <?php endif; ?>
   </div>
  </section>
 <?php endif; ?>
</main>
<?php
get_footer();
