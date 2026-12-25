<?php
/**
 * Template Name: Контакты
 *
 * Matches the Greendiz Contacts sketch 1:1 while pulling channels from ACF Options
 * (`greendiz-settings`) and editable copy from ACF page fields.
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

get_header();

$page_id  = get_queried_object_id();
$settings = greendiz_get_settings();

$lead          = (string) greendiz_field( 'contact_lead', $page_id, 'Напишите в удобный мессенджер или на почту — обсудим задачу, сроки и формат работы без анкет и лишних созвонов.' );
$schedule      = (string) greendiz_field( 'contact_schedule', $page_id, 'Пн–Пт, 10:00–19:00 МСК' );
$geography     = (string) greendiz_field( 'contact_geography', $page_id, 'Удалённо по всему миру' );
$author_role   = (string) greendiz_field( 'contact_author_role', $page_id, 'Веб-дизайнер и разработчик · с 2013 года' );
$what_raw      = (string) greendiz_field(
	'contact_what_to_write',
	$page_id,
	"Чем вы занимаетесь и кто ваши клиенты\nКакую задачу должен решать сайт — запись, заказы, заявки или презентация\nСсылку на текущий сайт или примеры, если они есть"
);
$what_items    = array_values(
	array_filter(
		array_map( 'trim', preg_split( '/\r\n|\r|\n/', $what_raw ) ?: array() )
	)
);
$author_note   = (string) greendiz_field( 'contact_author_note', $page_id, 'Идеальное ТЗ не нужно — достаточно пары абзацев своими словами.' );
$steps_heading = (string) greendiz_field( 'contact_steps_heading', $page_id, 'Как проходит первый шаг' );
$steps_note    = (string) greendiz_field( 'contact_steps_note', $page_id, 'спокойно и по делу' );
$steps         = greendiz_field( 'contact_steps', $page_id, array() );

if ( ! is_array( $steps ) || empty( $steps ) ) {
	$steps = array(
		array(
			'title' => 'Знакомимся с задачей',
			'text'  => 'Вы пишете в Telegram, MAX или на почту. Если сайт уже есть — посмотрю его до разговора и отмечу, что можно улучшить.',
		),
		array(
			'title' => 'Короткий созвон или переписка',
			'text'  => 'За 15–20 минут уточняем цели, состав страниц и готовые материалы — без анкет на десять листов.',
		),
		array(
			'title' => 'План, сроки и смета',
			'text'  => 'Присылаю понятное предложение с этапами и фиксированной стоимостью. Если всё подходит — бронируем дату старта.',
		),
	);
}

$tg_sub = '' !== $settings['telegram_handle']
	? $settings['telegram_handle'] . ' · переписка, ссылки и голосовые'
	: 'Переписка, ссылки и голосовые';
?>
<main id="contacts-page" class="wrap">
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

 <section class="contact-head" aria-labelledby="contacts-title">
  <h1 id="contacts-title"><?php the_title(); ?></h1>
  <?php if ( '' !== $lead ) : ?>
   <p class="contact-lead"><?php echo esc_html( $lead ); ?></p>
  <?php endif; ?>
 </section>

 <section class="contact-main" aria-label="Способы связи и информация о работе">
  <div class="channels-list">
   <?php if ( ! empty( $settings['telegram_url'] ) ) : ?>
    <a class="channel-row" href="<?php echo greendiz_safe_url( $settings['telegram_url'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" target="_blank" rel="noopener noreferrer">
     <div class="channel-info">
      <div class="channel-title-line">
       <span class="channel-name">Telegram</span>
       <span class="channel-pill">Быстрее всего</span>
      </div>
      <span class="channel-sub"><?php echo esc_html( $tg_sub ); ?></span>
     </div>
     <span class="channel-circle" aria-hidden="true">
      <svg><use href="#diagonal"/></svg>
     </span>
    </a>
   <?php endif; ?>

   <?php if ( ! empty( $settings['max_url'] ) ) : ?>
    <a class="channel-row" href="<?php echo greendiz_safe_url( $settings['max_url'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" target="_blank" rel="noopener noreferrer">
     <div class="channel-info">
      <div class="channel-title-line">
       <span class="channel-name">MAX</span>
      </div>
      <span class="channel-sub"><?php echo esc_html( $settings['max_label'] ); ?></span>
     </div>
     <span class="channel-circle" aria-hidden="true">
      <svg><use href="#diagonal"/></svg>
     </span>
    </a>
   <?php endif; ?>

   <?php if ( ! empty( $settings['email'] ) ) : ?>
    <div class="channel-row is-email">
     <div class="channel-info">
      <div class="channel-title-line">
       <a class="channel-name channel-email-link" href="<?php echo esc_url( 'mailto:' . $settings['email'], array( 'mailto' ) ); ?>"><?php echo esc_html( $settings['email'] ); ?></a>
      </div>
      <span class="channel-sub">Для брифов, файлов и документов</span>
     </div>
     <div class="channel-actions">
      <button type="button" class="copy-chip" id="copy-email" data-copy-email="<?php echo esc_attr( $settings['email'] ); ?>">Скопировать</button>
     </div>
    </div>
   <?php endif; ?>
  </div>

  <aside class="contact-info-card" aria-label="О работе и первом сообщении">
   <div class="contact-author-top">
    <span class="contact-author-avatar">
     <img src="<?php echo esc_url( greendiz_get_author_photo_url() ); ?>" width="74" height="74" alt="<?php echo esc_attr( $settings['person_name'] ); ?>" loading="lazy" decoding="async">
    </span>
    <div class="contact-author-meta">
     <strong><?php echo esc_html( $settings['person_name'] ); ?></strong>
     <span><?php echo esc_html( $author_role ); ?></span>
    </div>
   </div>

   <dl class="contact-author-facts">
    <div>
     <dt>На связи</dt>
     <dd><?php echo esc_html( $schedule ); ?></dd>
    </div>
    <div>
     <dt>География</dt>
     <dd><?php echo esc_html( $geography ); ?></dd>
    </div>
   </dl>

   <?php if ( ! empty( $what_items ) ) : ?>
    <div class="contact-what-to-write">
     <h2>Что написать в первом сообщении</h2>
     <ul>
      <?php foreach ( $what_items as $line ) : ?>
       <li><?php echo esc_html( $line ); ?></li>
      <?php endforeach; ?>
     </ul>
    </div>
   <?php endif; ?>

   <?php if ( '' !== $author_note ) : ?>
    <p class="contact-author-note"><?php echo esc_html( $author_note ); ?></p>
   <?php endif; ?>
  </aside>
 </section>

 <?php if ( ! empty( $steps ) ) : ?>
  <section class="steps-section" aria-labelledby="steps-title">
   <div class="steps-head">
    <h2 id="steps-title"><?php echo esc_html( $steps_heading ); ?></h2>
    <?php if ( '' !== $steps_note ) : ?>
     <span class="steps-note"><?php echo esc_html( $steps_note ); ?></span>
    <?php endif; ?>
   </div>
   <div class="steps-grid">
    <?php foreach ( $steps as $i => $step ) : ?>
     <article class="step-item">
      <span class="step-num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
      <h3><?php echo esc_html( (string) ( $step['title'] ?? '' ) ); ?></h3>
      <p><?php echo esc_html( (string) ( $step['text'] ?? '' ) ); ?></p>
     </article>
    <?php endforeach; ?>
   </div>
  </section>
 <?php endif; ?>
</main>

<div id="contact-toast" class="contact-toast" role="status" aria-live="polite" hidden></div>
<?php
get_footer();
