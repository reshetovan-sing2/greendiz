<?php
/**
 * Site Footer, Legal Documents Popover & Cookie Preferences Dialog.
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

$settings      = greendiz_get_settings();
$is_front      = is_front_page();
$is_contacts   = is_page_template( 'page-contact.php' );
$is_price      = is_page_template( 'page-price.php' );
$is_404        = is_404();
$portfolio_url = greendiz_get_url( 'portfolio' );
$blog_url      = greendiz_get_url( 'blog' );
$faq_url       = greendiz_get_url( 'faq' );
$contacts_url  = greendiz_get_url( 'contacts' );
$sitemap_url   = greendiz_get_url( 'sitemap' );

$footer_classes = array();
if ( ! $is_front ) {
	$footer_classes[] = 'footer-inner';
}
if ( $is_contacts || $is_price || $is_404 ) {
	$footer_classes[] = 'footer-contacts';
}
if ( $is_404 ) {
	$footer_classes[] = 'footer-404';
}
$footer_class_attr = implode( ' ', $footer_classes );

$telegram_href = ! empty( $settings['telegram_url'] ) ? greendiz_safe_url( $settings['telegram_url'] ) : esc_url( $contacts_url );
$max_href      = ! empty( $settings['max_url'] ) ? greendiz_safe_url( $settings['max_url'] ) : esc_url( $contacts_url );
$email_href    = ! empty( $settings['email'] ) ? esc_url( 'mailto:' . $settings['email'], array( 'mailto' ) ) : esc_url( $contacts_url );
$current_year  = (string) gmdate( 'Y' );
?>
<footer id="contacts"<?php echo '' !== $footer_class_attr ? ' class="' . esc_attr( $footer_class_attr ) . '"' : ''; ?> tabindex="-1">
 <div class="wrap">
  <?php if ( $is_front ) : ?>
   <h2>Рассказать <span>о задаче</span></h2>
   <div class="channels">
    <a class="pill" href="<?php echo $telegram_href; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped via greendiz_safe_url/esc_url. ?>"<?php echo ! empty( $settings['telegram_url'] ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>Telegram<svg aria-hidden="true"><use href="#diagonal"/></svg></a>
    <a class="pill" href="<?php echo $max_href; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"<?php echo ! empty( $settings['max_url'] ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>MAX<svg aria-hidden="true"><use href="#diagonal"/></svg></a>
    <a class="pill" href="<?php echo $email_href; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>">Почта<svg aria-hidden="true"><use href="#diagonal"/></svg></a>
   </div>
  <?php elseif ( ! $is_contacts && ! $is_price && ! $is_404 ) : ?>
   <div class="footer-cta-row">
    <h2>Рассказать <span>о задаче</span></h2>
    <div class="channels">
     <a class="pill" href="<?php echo $telegram_href; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"<?php echo ! empty( $settings['telegram_url'] ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>Telegram<svg aria-hidden="true"><use href="#diagonal"/></svg></a>
     <a class="pill" href="<?php echo $max_href; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"<?php echo ! empty( $settings['max_url'] ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>MAX<svg aria-hidden="true"><use href="#diagonal"/></svg></a>
     <a class="pill" href="<?php echo $email_href; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>">Почта<svg aria-hidden="true"><use href="#diagonal"/></svg></a>
    </div>
   </div>
  <?php endif; ?>

  <nav class="foot-links" aria-label="Навигация в подвале">
   <a href="<?php echo esc_url( $portfolio_url ); ?>"<?php echo ( is_post_type_archive( 'portfolio' ) || is_singular( 'portfolio' ) ) ? ' aria-current="page"' : ''; ?>>Портфолио</a>
   <a href="<?php echo esc_url( $faq_url ); ?>"<?php echo is_page_template( 'page-faq.php' ) ? ' aria-current="page"' : ''; ?>>FAQ</a>
   <a href="<?php echo esc_url( $blog_url ); ?>"<?php echo ( is_home() || is_singular( 'post' ) || is_category() || is_tag() ) ? ' aria-current="page"' : ''; ?>>Статьи</a>
   <a href="<?php echo esc_url( $sitemap_url ); ?>">Карта сайта</a>
   <a href="<?php echo esc_url( $contacts_url ); ?>"<?php echo $is_contacts ? ' aria-current="page"' : ''; ?>>Контакты</a>
  </nav>

  <div class="fineprint">
   <span>© 2013–<?php echo esc_html( $current_year ); ?> · <?php echo esc_html( wp_parse_url( home_url( '/' ), PHP_URL_HOST ) ?: 'greendiz.ru' ); ?><?php echo '' !== $settings['operator_info'] ? ' · ' . esc_html( $settings['operator_info'] ) : ''; ?></span>
   <details class="legal">
    <summary id="legal-toggle" aria-controls="documents">Юридическая информация</summary>
    <div id="documents" role="region" aria-labelledby="documents-title">
     <button type="button" class="close circle" hidden aria-label="Закрыть"><svg aria-hidden="true"><use href="#cross"/></svg></button>
     <h3 id="documents-title">Юридическая информация</h3>
     <div class="documents-list">
      <a href="<?php echo esc_url( $settings['privacy_policy_url'] ); ?>">Политика обработки персональных данных</a>
      <a href="<?php echo esc_url( $settings['analytics_consent_url'] ); ?>">Согласие на веб-аналитику</a>
     </div>
     <button type="button" class="pill" id="preferences" hidden aria-haspopup="dialog" aria-controls="cookies">Настройки cookie</button>
    </div>
   </details>
  </div>
 </div>
</footer>

<?php $prompts = greendiz_contact_prompts( greendiz_get_page_id_by_template( 'page-contact.php' ) ); ?>
<dialog id="project-contact" aria-labelledby="project-contact-title" data-contact-url="<?php echo esc_url( $contacts_url ); ?>">
 <div class="project-contact-body">
  <button type="button" class="circle" aria-label="Закрыть" autofocus><svg aria-hidden="true"><use href="#cross"/></svg></button>
  <h2 id="project-contact-title">Обсудить проект</h2>
  <div class="project-channels">
   <?php if ( ! empty( $settings['telegram_url'] ) ) : ?>
    <a class="pill" href="<?php echo $telegram_href; ?>" target="_blank" rel="noopener noreferrer">Telegram<svg aria-hidden="true"><use href="#diagonal"/></svg></a>
   <?php endif; ?>
   <?php if ( ! empty( $settings['max_url'] ) ) : ?>
    <a class="pill" href="<?php echo $max_href; ?>" target="_blank" rel="noopener noreferrer">MAX<svg aria-hidden="true"><use href="#diagonal"/></svg></a>
   <?php endif; ?>
   <?php if ( ! empty( $settings['email'] ) ) : ?>
    <a class="project-email" href="<?php echo $email_href; ?>"><?php echo esc_html( $settings['email'] ); ?></a>
   <?php endif; ?>
  </div>
  <?php if ( $prompts ) : ?>
   <h3>Что написать в первом сообщении</h3>
   <ul>
    <?php foreach ( $prompts as $prompt ) : ?>
     <li><?php echo esc_html( $prompt ); ?></li>
    <?php endforeach; ?>
   </ul>
  <?php endif; ?>
 </div>
</dialog>

<dialog id="cookies" aria-labelledby="cookie-title">
 <button type="button" class="close circle" aria-label="Закрыть"><svg aria-hidden="true"><use href="#cross"/></svg></button>
 <h2 id="cookie-title">Настройки cookie</h2>
 <p>Выберите, какие файлы cookie можно использовать. Выбор сохраняется на 6 месяцев. Его можно изменить в любое время.</p>
 <div class="cookie-row">
  <div><span id="essential-name">Необходимые cookie</span><p id="essential-info">Обеспечивают базовую работу интерфейса и сохранение вашего выбора.</p></div>
  <button type="button" role="switch" aria-checked="true" aria-labelledby="essential-name" aria-describedby="essential-info" disabled></button>
 </div>
 <div class="cookie-row">
  <div><span id="analytics-name">Аналитические cookie</span><p id="analytics-info">Яндекс.Метрика и Вебвизор помогают анализировать посещаемость и записывают действия на страницах сайта.</p></div>
  <button type="button" id="analytics" role="switch" aria-checked="false" aria-labelledby="analytics-name" aria-describedby="analytics-info"></button>
 </div>
 <p class="cookie-banner-links"><a href="<?php echo esc_url( $settings['analytics_consent_url'] ); ?>">Согласие на аналитику</a> · <a href="<?php echo esc_url( $settings['privacy_policy_url'] ); ?>">Политика обработки данных</a></p>
 <button type="button" class="pill" id="save-cookies">Сохранить настройки</button>
</dialog>

<aside id="cookie-banner" class="cookie-banner" role="region" aria-label="Уведомление о cookie"
 data-ym-id="<?php echo esc_attr( $settings['yandex_metrika_id'] ); ?>"
 data-endpoint="<?php echo esc_url( rest_url( 'greendiz/v1/consent' ) ); ?>"
 data-version="<?php echo esc_attr( greendiz_consent_version() ); ?>" hidden>
 <p class="cookie-banner-text">Сайт использует cookie и Яндекс.Метрику</p>
 <p class="cookie-banner-links"><a href="<?php echo esc_url( $settings['analytics_consent_url'] ); ?>">Согласие</a> · <a href="<?php echo esc_url( $settings['privacy_policy_url'] ); ?>">Политика</a></p>
 <p id="cookie-notice" role="status" hidden></p>
 <div class="cookie-banner-actions">
  <button type="button" class="cookie-btn cookie-btn-accept" data-cookie-accept>Принять</button>
  <button type="button" class="cookie-btn cookie-btn-decline" data-cookie-decline>Отказаться</button>
 </div>
</aside>

<?php wp_footer(); ?>
</body>
</html>
