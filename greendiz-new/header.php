<?php
/**
 * Site Header & Fullscreen Navigation Dialog.
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

$settings        = greendiz_get_settings();
$is_front        = is_front_page();
$is_404          = is_404();
$home_url        = home_url( '/' );
$portfolio_url   = greendiz_get_url( 'portfolio' );
$price_url       = greendiz_get_url( 'price' );
$blog_url        = greendiz_get_url( 'blog' );
$faq_url         = greendiz_get_url( 'faq' );
$contacts_url    = greendiz_get_url( 'contacts' );
$header_class    = $is_front ? 'wrap' : 'wrap header-inner';
$extra_body_cls  = $is_404 ? array( 'page-404-body' ) : array();
$services_anchor = $is_front ? '#services' : $home_url . '#services';
$about_anchor    = $is_front ? '#about' : $home_url . '#about';
$reviews_anchor  = $is_front ? '#reviews' : $home_url . '#reviews';
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#F4EFE6">
<?php if ( ! has_site_icon() ) : ?>
<link rel="icon" href="<?php echo esc_url( GREENDIZ_URI . '/assets/images/favicon.svg' ); ?>">
<?php endif; ?>
<?php wp_head(); ?>
</head>
<body id="top" <?php body_class( $extra_body_cls ); ?>>
<?php wp_body_open(); ?>

<svg width="0" height="0" style="position:absolute" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
 <defs>
  <symbol id="diagonal" viewBox="0 0 24 24"><path d="M4 20 20 4M5 4h15v15" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linejoin="round"/></symbol>
  <symbol id="arrow-down" viewBox="0 0 24 24"><path d="M12 4v16m0 0-6-6m6 6 6-6" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="chevron" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="cross" viewBox="0 0 24 24"><path d="M5 5l14 14M19 5 5 19" stroke="currentColor" stroke-width="2"/></symbol>
  <symbol id="search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.8" fill="none"/><path d="M16 16l4.5 4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
 </defs>
</svg>

<header class="<?php echo esc_attr( $header_class ); ?>">
 <a class="brand" href="<?php echo esc_url( $home_url ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ', на главную' ); ?>">greendiz</a>
 <?php if ( '' !== $settings['availability_text'] ) : ?>
  <span class="availability<?php echo $settings['availability_open'] ? '' : ' is-busy'; ?>"><?php echo esc_html( $settings['availability_text'] ); ?></span>
 <?php endif; ?>
<?php if ( is_page_template( 'page-contact.php' ) ) : ?>
 <a class="contact-link" href="<?php echo esc_url( $portfolio_url ); ?>">Портфолио</a>
<?php else : ?>
 <a data-project-contact class="contact-link<?php echo $is_front ? '' : ' contact-cta'; ?>" href="<?php echo esc_url( $is_front ? '#contacts' : $contacts_url ); ?>">Обсудить проект</a>
<?php endif; ?>
 <div class="menu-slot">
  <details class="menu-fallback">
   <summary class="menu-toggle" aria-label="Меню"><i></i><i></i></summary>
    <nav aria-label="Навигация">
     <div class="menu-main">
      <a href="<?php echo esc_url( $portfolio_url ); ?>"<?php echo ( is_post_type_archive( 'portfolio' ) || is_singular( 'portfolio' ) ) ? ' aria-current="page"' : ''; ?>><span>Проекты</span></a>
      <a href="<?php echo esc_url( $services_anchor ); ?>"><span>Услуги</span></a>
      <a href="<?php echo esc_url( $about_anchor ); ?>"><span>Обо мне</span></a>
     </div>
     <div class="menu-more">
      <a href="<?php echo esc_url( $price_url ); ?>"<?php echo ( is_page_template( 'page-price.php' ) || is_page( 'price' ) ) ? ' aria-current="page"' : ''; ?>><span>Стоимость</span></a>
      <a href="<?php echo esc_url( $reviews_anchor ); ?>"><span>Отзывы</span></a>
      <a href="<?php echo esc_url( $faq_url ); ?>"<?php echo is_page_template( 'page-faq.php' ) ? ' aria-current="page"' : ''; ?>><span>FAQ</span></a>
      <a href="<?php echo esc_url( $blog_url ); ?>"<?php echo ( is_home() || is_singular( 'post' ) || is_category() || is_tag() ) ? ' aria-current="page"' : ''; ?>><span>Статьи</span></a>
      <a href="<?php echo esc_url( $contacts_url ); ?>"<?php echo is_page_template( 'page-contact.php' ) ? ' aria-current="page"' : ''; ?>><span>Контакты</span></a>
     </div>
    </nav>
  </details>
  <button type="button" hidden class="menu menu-toggle" aria-controls="nav" aria-expanded="false" aria-label="Меню"><i></i><i></i></button>
 </div>
</header>

<dialog id="nav" aria-label="Меню сайта">
 <div class="menu-page">
  <div class="menu-top">
   <a href="<?php echo esc_url( $home_url ); ?>" class="brand">greendiz</a>
   <?php if ( '' !== $settings['availability_text'] ) : ?>
    <span class="availability<?php echo $settings['availability_open'] ? '' : ' is-busy'; ?>"><?php echo esc_html( $settings['availability_text'] ); ?></span>
   <?php endif; ?>
   <button type="button" class="menu-dismiss menu-toggle" aria-label="Закрыть меню" autofocus><i></i><i></i></button>
  </div>
  <div class="menu-foot">
   <span><?php echo esc_html( $settings['person_name'] ); ?> · дизайн и веб-разработка</span>
   <div>
    <?php if ( ! empty( $settings['telegram_url'] ) ) : ?>
     <a href="<?php echo greendiz_safe_url( $settings['telegram_url'] ); ?>" target="_blank" rel="noopener noreferrer">Telegram</a>
    <?php endif; ?>
    <?php if ( ! empty( $settings['max_url'] ) ) : ?>
     <a href="<?php echo greendiz_safe_url( $settings['max_url'] ); ?>" target="_blank" rel="noopener noreferrer">MAX</a>
    <?php else : ?>
     <a href="<?php echo esc_url( $contacts_url ); ?>">MAX</a>
    <?php endif; ?>
    <?php if ( ! empty( $settings['email'] ) ) : ?>
     <a href="<?php echo esc_url( 'mailto:' . $settings['email'], array( 'mailto' ) ); ?>">Почта</a>
    <?php endif; ?>
   </div>
  </div>
 </div>
</dialog>
