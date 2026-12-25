<?php
/**
 * Single Article Template (single.php).
 *
 * Matches the approved article.html editorial sketch: sticky sidebar with TOC,
 * Rubrics filter list, and search form; single-line .blog-meta header; rich
 * author byline card; semantic prose; optional ACF FAQ accordion; CTA banner;
 * and full-width 3-column "Читайте также" .article-related grid.
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

get_header();

$settings       = greendiz_get_settings();
$blog_url       = greendiz_get_url( 'blog' );
$all_categories = get_categories( array( 'hide_empty' => true ) );

while ( have_posts() ) :
	the_post();
	$post_id    = get_the_ID();
	$categories = get_the_category( $post_id );
	$primary    = ! empty( $categories ) ? $categories[0] : null;
	$primary_id = $primary ? (int) $primary->term_id : 0;
	$lead       = (string) greendiz_field( 'post_lead', $post_id, '' );
	if ( '' === $lead && has_excerpt( $post_id ) ) {
		$lead = wp_strip_all_tags( get_the_excerpt( $post_id ) );
	}
	$raw_post_body = trim( (string) get_the_content( null, false, $post_id ) );
	if ( '' === $raw_post_body ) {
		$raw_post_body = trim( (string) get_post_field( 'post_content', $post_id ) );
	}
	$raw_content = '' !== $raw_post_body ? (string) apply_filters( 'the_content', $raw_post_body ) : '';
	$ctor        = greendiz_get_construktor_parts( $post_id );
	if ( '' !== trim( $ctor['html'] ) ) {
		$raw_content = trim( $raw_content . "\n" . do_shortcode( wp_kses_post( $ctor['html'] ) ) );
	}
	$parsed    = greendiz_extract_article_toc( $raw_content );
	$content   = $parsed['content'];
	$toc_items = $parsed['toc'];

	$read_time = (string) greendiz_field( 'post_reading_time', $post_id, '' );
	if ( '' === $read_time ) {
		$read_time = greendiz_reading_time( $raw_content );
	}

	$post_faq = $ctor['faq'];
	if ( ! empty( $post_faq ) ) {
		$toc_items[] = array(
			'id'    => 'article-faq',
			'title' => 'Частые вопросы',
		);
	}

	$meta_parts = array();
	if ( $primary ) {
		$meta_parts[] = $primary->name;
	}
	$meta_parts[] = get_the_date( 'j F Y' );
	if ( '' !== $read_time ) {
		$meta_parts[] = $read_time;
	}

	$crumbs = array(
		array(
			'label' => 'Главная',
			'url'   => home_url( '/' ),
		),
		array(
			'label' => 'Статьи',
			'url'   => $blog_url,
		),
	);
	if ( $primary ) {
		$crumbs[] = array(
			'label' => $primary->name,
			'url'   => (string) get_category_link( $primary->term_id ),
		);
	}

	$related_args = array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'post__not_in'   => array( $post_id ),
		'no_found_rows'  => true,
	);
	if ( $primary ) {
		$related_args['cat'] = $primary->term_id;
	}
	$related_posts = get_posts( $related_args );
	if ( count( $related_posts ) < 3 ) {
		$exclude_ids = array_merge( array( $post_id ), wp_list_pluck( $related_posts, 'ID' ) );
		$extra_posts = get_posts(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => 3 - count( $related_posts ),
				'post__not_in'   => $exclude_ids,
				'no_found_rows'  => true,
			)
		);
		$related_posts = array_merge( $related_posts, $extra_posts );
	}
	?>
<main id="article-page">
 <?php
 get_template_part(
 	'template-parts/breadcrumbs',
 	null,
 	array(
 		'wrap'  => true,
 		'items' => $crumbs,
 	)
 );
 ?>

 <div class="wrap editorial-layout">
  <aside class="editorial-sidebar" aria-label="Навигация и фильтры статьи">
   <div class="sidebar-sticky">
    <?php if ( ! empty( $toc_items ) ) : ?>
     <nav class="sidebar-group sidebar-toc" aria-label="Содержание статьи">
      <h2 class="sidebar-heading">В этой статье</h2>
      <ul class="toc-list" id="wp-article-toc">
       <?php foreach ( $toc_items as $idx => $toc ) : ?>
        <li>
         <a href="#<?php echo esc_attr( $toc['id'] ); ?>"<?php echo 0 === $idx ? ' class="is-active"' : ''; ?>><?php echo esc_html( $toc['title'] ); ?></a>
        </li>
       <?php endforeach; ?>
      </ul>
     </nav>
    <?php endif; ?>

    <?php if ( ! empty( $all_categories ) ) : ?>
     <div class="sidebar-group">
      <h2 class="sidebar-heading">Рубрики</h2>
      <ul class="filter-list">
       <li>
        <a class="filter-btn" href="<?php echo esc_url( $blog_url ); ?>">
         <span class="filter-label">Все статьи</span>
         <span class="filter-count"><?php echo esc_html( (string) wp_count_posts( 'post' )->publish ); ?></span>
        </a>
       </li>
       <?php foreach ( $all_categories as $cat ) : ?>
        <?php $is_primary = (int) $cat->term_id === $primary_id; ?>
        <li>
         <a class="filter-btn<?php echo $is_primary ? ' is-active' : ''; ?>" href="<?php echo esc_url( (string) get_category_link( $cat->term_id ) ); ?>"<?php echo $is_primary ? ' aria-current="true"' : ''; ?>>
          <span class="filter-label"><?php echo esc_html( $cat->name ); ?></span>
          <span class="filter-count"><?php echo esc_html( (string) $cat->count ); ?></span>
         </a>
        </li>
       <?php endforeach; ?>
      </ul>
     </div>
    <?php endif; ?>

    <div class="sidebar-group sidebar-search-group">
     <form class="sidebar-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
      <label for="wp-article-search" class="sr-only">Поиск по статьям</label>
      <svg class="sidebar-search-icon" aria-hidden="true"><use href="#search"/></svg>
      <input id="wp-article-search" type="search" name="s" placeholder="Поиск по статьям..." autocomplete="off">
      <input type="hidden" name="post_type" value="post">
     </form>
    </div>
   </div>
  </aside>

  <article class="editorial-main" aria-labelledby="article-title">
   <header class="article-head">
    <p id="article-meta" class="blog-meta"><?php echo esc_html( implode( ' · ', $meta_parts ) ); ?></p>
    <h1 id="article-title" class="page-title"><?php the_title(); ?></h1>

    <?php if ( '' !== $lead ) : ?>
     <p id="article-lead" class="article-lead"><?php echo esc_html( $lead ); ?></p>
    <?php endif; ?>

    <div class="article-byline">
     <div class="article-byline-author">
      <div class="article-byline-avatar">
       <img src="<?php echo esc_url( greendiz_get_author_photo_url() ); ?>" width="112" height="112" alt="<?php echo esc_attr( $settings['person_name'] ); ?>" loading="lazy" decoding="async">
      </div>
      <div class="article-byline-text">
       <strong><?php echo esc_html( $settings['person_name'] ); ?></strong>
       <span><?php echo esc_html( $settings['person_job'] ); ?></span>
      </div>
     </div>
     <a class="article-byline-link" href="<?php echo esc_url( home_url( '/#about' ) ); ?>">Обо мне<svg aria-hidden="true"><use href="#diagonal"/></svg></a>
    </div>
   </header>

   <div class="article-prose">
    <?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered via WordPress `the_content` + safe H2 ID injection. ?>
   </div>

   <?php if ( is_array( $post_faq ) && ! empty( $post_faq ) ) : ?>
    <section id="article-faq" class="article-faq-section" aria-labelledby="article-faq-title">
     <h2 id="article-faq-title">Частые вопросы</h2>
     <div class="accordion article-faq">
      <?php foreach ( $post_faq as $item ) : ?>
       <?php if ( ! empty( $item['question'] ) ) : ?>
        <details>
         <summary><?php echo esc_html( (string) $item['question'] ); ?></summary>
         <div class="disclosure-body"><?php echo wp_kses_post( (string) ( $item['answer'] ?? '' ) ); ?></div>
        </details>
       <?php endif; ?>
      <?php endforeach; ?>
     </div>
    </section>
   <?php endif; ?>

   <?php
   get_template_part(
   	'template-parts/cta-banner',
   	null,
   	array(
   		'id' => 'article-cta-title',
   	)
   );
   ?>
  </article>
 </div>

 <?php if ( ! empty( $related_posts ) ) : ?>
  <section class="article-related wrap" aria-labelledby="related-title">
   <div class="article-related-head">
    <h2 id="related-title">Читайте также</h2>
    <a class="article-related-all" href="<?php echo esc_url( $blog_url ); ?>">Все статьи</a>
   </div>
   <div class="blog-grid article-related-grid">
    <?php foreach ( $related_posts as $rel ) : ?>
     <?php
     $rid          = (int) $rel->ID;
     $rcats        = get_the_category( $rid );
     $rcat         = ! empty( $rcats ) ? $rcats[0]->name : 'Статья';
     $rctor        = greendiz_get_construktor_parts( $rid );
     $rcontent     = trim( (string) get_post_field( 'post_content', $rid ) . "\n" . $rctor['html'] );
     $rexcerpt     = (string) greendiz_field( 'post_lead', $rid, '' );
     if ( '' === $rexcerpt ) {
     	$rexcerpt = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $rid ) ), 22, '…' );
     }
     if ( '' === $rexcerpt && '' !== $rctor['html'] ) {
     	$rexcerpt = wp_trim_words( wp_strip_all_tags( $rctor['html'] ), 22, '…' );
     }
     $rread = (string) greendiz_field( 'post_reading_time', $rid, '' );
     if ( '' === $rread ) {
     	$rread = greendiz_reading_time( $rcontent, true );
     } else {
     	$rread = trim( (string) preg_replace( '/\s+чтения$/u', '', $rread ) );
     }
     ?>
     <article class="blog-card">
      <a class="blog-card-link" href="<?php echo esc_url( (string) get_permalink( $rid ) ); ?>">
       <div class="blog-card-body">
        <div class="blog-card-meta-row">
         <div class="blog-card-meta">
          <span class="blog-card-cat"><?php echo esc_html( $rcat ); ?></span>
          <span class="blog-card-time"><?php echo esc_html( $rread ); ?></span>
         </div>
         <svg aria-hidden="true"><use href="#diagonal"/></svg>
        </div>
        <h3 class="blog-card-title"><?php echo esc_html( get_the_title( $rid ) ); ?></h3>
        <?php if ( '' !== $rexcerpt ) : ?>
         <p class="blog-card-excerpt"><?php echo esc_html( $rexcerpt ); ?></p>
        <?php endif; ?>
       </div>
      </a>
     </article>
    <?php endforeach; ?>
   </div>
  </section>
 <?php endif; ?>
</main>
	<?php
endwhile;

get_footer();
