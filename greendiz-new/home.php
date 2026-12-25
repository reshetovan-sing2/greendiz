<?php
/**
 * Blog / Articles Archive Template (home.php, archive.php, index.php).
 *
 * Matches the approved blog.html editorial sketch: sticky sidebar filters with
 * .filter-label active dots, optional full-width featured lead card on unfiltered
 * page 1, clean 2-column .blog-card grid without dates, and sketch pagination.
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

get_header();

global $wp_query;

$categories     = get_categories( array( 'hide_empty' => true ) );
$blog_url       = greendiz_get_url( 'blog' );
$is_cat_archive = is_category();
$is_tag_archive = is_tag();
$is_search_view = is_search();
$current_cat_id = $is_cat_archive ? get_queried_object_id() : 0;
$search_query   = get_search_query();
$has_filters    = $is_cat_archive || $is_tag_archive || $is_search_view;
$current_page   = max( 1, (int) get_query_var( 'paged', 1 ) );
$total_pages    = max( 1, (int) $wp_query->max_num_pages );

$archive_title = 'Статьи';
$archive_lead  = 'Практические разборы о структуре сайтов, интерфейсах, подготовке материалов и спокойном запуске проектов без лишнего шума.';

if ( $is_cat_archive ) {
	$archive_title = single_cat_title( '', false );
	$cat_desc      = wp_strip_all_tags( category_description() );
	if ( '' !== $cat_desc ) {
		$archive_lead = $cat_desc;
	}
} elseif ( $is_tag_archive ) {
	$archive_title = single_tag_title( '', false );
} elseif ( $is_search_view ) {
	$archive_title = 'Поиск: «' . $search_query . '»';
}

$total_posts = (int) $wp_query->found_posts;
$count_label = greendiz_plural( $total_posts, 'статья', 'статьи', 'статей' );
if ( $has_filters ) {
	$count_label = 'Найдено: ' . $count_label;
}

$crumbs = array(
	array(
		'label' => 'Главная',
		'url'   => home_url( '/' ),
	),
);
if ( $has_filters ) {
	$crumbs[] = array(
		'label' => 'Статьи',
		'url'   => $blog_url,
	);
}
?>
<main>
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
  <aside class="editorial-sidebar" aria-label="Фильтры статей">
   <div class="sidebar-sticky">
    <?php if ( ! empty( $categories ) ) : ?>
     <div class="sidebar-group">
      <h2 class="sidebar-heading">Рубрики</h2>
      <ul class="filter-list">
       <li>
        <a class="filter-btn<?php echo 0 === $current_cat_id && ! $is_search_view && ! $is_tag_archive ? ' is-active' : ''; ?>" href="<?php echo esc_url( $blog_url ); ?>"<?php echo 0 === $current_cat_id && ! $is_search_view && ! $is_tag_archive ? ' aria-current="page"' : ''; ?>>
         <span class="filter-label">Все статьи</span>
         <span class="filter-count"><?php echo esc_html( (string) wp_count_posts( 'post' )->publish ); ?></span>
        </a>
       </li>
       <?php foreach ( $categories as $cat ) : ?>
        <?php $is_current_cat = (int) $cat->term_id === $current_cat_id; ?>
        <li>
         <a class="filter-btn<?php echo $is_current_cat ? ' is-active' : ''; ?>" href="<?php echo esc_url( (string) get_category_link( $cat->term_id ) ); ?>"<?php echo $is_current_cat ? ' aria-current="page"' : ''; ?>>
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
      <label for="wp-blog-search" class="sr-only">Поиск по статьям</label>
      <svg class="sidebar-search-icon" aria-hidden="true"><use href="#search"/></svg>
      <input id="wp-blog-search" type="search" name="s" value="<?php echo esc_attr( $search_query ); ?>" placeholder="Поиск по статьям..." autocomplete="off">
      <input type="hidden" name="post_type" value="post">
     </form>
    </div>

    <?php if ( $has_filters ) : ?>
     <a href="<?php echo esc_url( $blog_url ); ?>" class="sidebar-reset">Сбросить фильтры</a>
    <?php endif; ?>
   </div>
  </aside>

  <section class="editorial-main" aria-labelledby="blog-title">
   <header class="blog-head">
    <div class="blog-head-row">
     <h1 id="blog-title" class="page-title"><?php echo esc_html( $archive_title ); ?></h1>
     <span class="blog-count"><?php echo esc_html( $count_label ); ?></span>
    </div>
    <?php if ( '' !== $archive_lead ) : ?>
     <p class="blog-lead"><?php echo esc_html( $archive_lead ); ?></p>
    <?php endif; ?>
   </header>

   <?php if ( have_posts() ) : ?>
    <div class="blog-grid">
     <?php
     $card_index = 0;
     while ( have_posts() ) :
     	the_post();
     	$pid              = get_the_ID();
     	$post_cats        = get_the_category( $pid );
     	$cat_label        = ! empty( $post_cats ) ? $post_cats[0]->name : 'Статья';
     	$construktor      = greendiz_get_construktor_parts( $pid );
     	$raw_post_content = (string) get_post_field( 'post_content', $pid );
     	$full_content     = trim( $raw_post_content . "\n" . $construktor['html'] );
     	$excerpt          = (string) greendiz_field( 'post_lead', $pid, '' );
     	if ( '' === $excerpt ) {
     		$excerpt = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $pid ) ), 22, '…' );
     	}
     	if ( '' === $excerpt && '' !== $construktor['html'] ) {
     		$excerpt = wp_trim_words( wp_strip_all_tags( $construktor['html'] ), 22, '…' );
     	}
     	$read_time = (string) greendiz_field( 'post_reading_time', $pid, '' );
     	if ( '' === $read_time ) {
     		$read_time = greendiz_reading_time( $full_content, true );
     	} else {
     		$read_time = trim( (string) preg_replace( '/\s+чтения$/u', '', $read_time ) );
     	}
     	$is_featured = ! $has_filters && 1 === $current_page && 0 === $card_index && has_post_thumbnail( $pid );
     	++$card_index;
     	?>
      <article class="blog-card<?php echo $is_featured ? ' blog-card--featured' : ''; ?>">
       <a class="blog-card-link" href="<?php the_permalink(); ?>">
        <?php if ( $is_featured ) : ?>
         <div class="blog-card-media">
          <?php
          the_post_thumbnail(
          	'large',
          	array(
          		'loading'  => 'eager',
          		'decoding' => 'async',
          	)
          );
          ?>
         </div>
        <?php endif; ?>
        <div class="blog-card-body">
         <div class="blog-card-meta-row">
          <div class="blog-card-meta">
           <span class="blog-card-cat"><?php echo esc_html( $cat_label ); ?></span>
           <span class="blog-card-time"><?php echo esc_html( $read_time ); ?></span>
          </div>
          <svg aria-hidden="true"><use href="#diagonal"/></svg>
         </div>
         <h2 class="blog-card-title"><?php the_title(); ?></h2>
         <?php if ( '' !== $excerpt ) : ?>
          <p class="blog-card-excerpt"><?php echo esc_html( $excerpt ); ?></p>
         <?php endif; ?>
        </div>
       </a>
      </article>
     <?php endwhile; ?>
    </div>

    <?php if ( $total_pages > 1 ) : ?>
     <nav class="pagination" aria-label="Навигация по страницам">
      <?php if ( $current_page > 1 ) : ?>
       <a class="page-step" href="<?php echo esc_url( (string) get_pagenum_link( $current_page - 1 ) ); ?>">← Назад</a>
      <?php else : ?>
       <span class="page-step is-disabled" aria-disabled="true">← Назад</span>
      <?php endif; ?>

      <div class="page-numbers">
       <?php for ( $i = 1; $i <= $total_pages; $i++ ) : ?>
        <?php if ( $i === $current_page ) : ?>
         <span class="page-num is-current" aria-current="page" aria-label="<?php echo esc_attr( 'Страница ' . $i ); ?>"><?php echo esc_html( (string) $i ); ?></span>
        <?php else : ?>
         <a class="page-num" href="<?php echo esc_url( (string) get_pagenum_link( $i ) ); ?>" aria-label="<?php echo esc_attr( 'Страница ' . $i ); ?>"><?php echo esc_html( (string) $i ); ?></a>
        <?php endif; ?>
       <?php endfor; ?>
      </div>

      <?php if ( $current_page < $total_pages ) : ?>
       <a class="page-step" href="<?php echo esc_url( (string) get_pagenum_link( $current_page + 1 ) ); ?>">Вперёд →</a>
      <?php else : ?>
       <span class="page-step is-disabled" aria-disabled="true">Вперёд →</span>
      <?php endif; ?>
     </nav>
    <?php endif; ?>
   <?php else : ?>
    <div class="blog-empty">
     <h2>По этому запросу ничего не нашлось</h2>
     <p>Попробуйте изменить формулировку поиска или выберите другую рубрику в фильтрах слева.</p>
     <a href="<?php echo esc_url( $blog_url ); ?>" class="pill">Показать все статьи</a>
    </div>
   <?php endif; ?>
  </section>
 </div>
</main>
<?php
get_footer();
