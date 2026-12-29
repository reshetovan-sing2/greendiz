<?php
/**
 * Related reading, shared by the first server render and subsequent batches.
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

/**
 * Use the same labels, summary and reading time in archives and REST batches.
 */
function greendiz_article_card_data( int $id ): array {
	$type = get_post_type( $id );
	if ( 'post' === $type ) {
		$categories = get_the_category( $id );
		$label      = $categories[0]->name ?? 'Статья';
	} else {
		$label = get_post_type_object( $type )->labels->singular_name ?? 'Материал';
	}

	if ( post_password_required( $id ) ) {
		return array( $label, '', '' );
	}
	$excerpt = (string) greendiz_field( 'post_lead', $id, '' );
	if ( '' === $excerpt ) {
		$excerpt = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $id ) ), 22, '…' );
	}

	$read_time = (string) greendiz_field( 'post_reading_time', $id, '' );
	if ( '' === $excerpt || '' === $read_time ) {
		$parts = greendiz_get_construktor_parts( $id );
		if ( '' === $excerpt ) {
			$excerpt = wp_trim_words( wp_strip_all_tags( $parts['html'] ), 22, '…' );
		}
		if ( '' === $read_time ) {
			$content = trim( (string) get_post_field( 'post_content', $id ) . "\n" . $parts['html'] );
			$read_time = greendiz_reading_time( $content, true );
		}
	}
	return array( $label, $excerpt, trim( (string) preg_replace( '/\s+чтения$/u', '', $read_time ) ) );
}

function greendiz_related_articles( int $source, int $seed, int $page = 1 ): array {
	$size  = 3;
	$terms = wp_get_object_terms( $source, array( 'category', 'post_tag' ), array( 'fields' => 'tt_ids' ) );
	$ids   = is_wp_error( $terms ) ? array() : wp_parse_id_list( $terms );

	// Count matches without filtering out the zero-match fallback or duplicating posts.
	// A fixed shuffle for this visit keeps ties in the same order on successive pages.
	$query = new WP_Query();
	$order = static function ( $orderby, $current ) use ( $query, $ids, $seed ) {
		global $wpdb;
		if ( $current !== $query ) {
			return $orderby;
		}
		$rank = '';
		if ( $ids ) {
			$terms = implode( ',', $ids );
			$rank  = "(SELECT COUNT(*) FROM {$wpdb->term_relationships} tr
				WHERE tr.object_id = {$wpdb->posts}.ID AND tr.term_taxonomy_id IN ($terms)) DESC, ";
		}
		return $rank . "MOD({$wpdb->posts}.ID * $seed, 1000003), {$wpdb->posts}.ID";
	};

	add_filter( 'posts_orderby', $order, 10, 2 );
	try {
		$posts = $query->query( array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'has_password'        => false,
			'post__not_in'        => array( $source ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'posts_per_page'      => $size + 1,
			'offset'              => ( $page - 1 ) * $size,
		) );
	} finally {
		remove_filter( 'posts_orderby', $order );
	}

	return array(
		'posts' => array_slice( $posts, 0, $size ),
		'more'  => count( $posts ) > $size,
	);
}

function greendiz_more_articles( WP_REST_Request $request ) {
	$source = get_post( (int) $request['id'] );
	if ( ! $source || 'post' !== $source->post_type || 'publish' !== $source->post_status || $source->post_password ) {
		return new WP_Error( 'missing_article', 'Статья недоступна.', array( 'status' => 404 ) );
	}

	$batch = greendiz_related_articles( $source->ID, (int) $request['seed'], (int) $request['page'] );
	ob_start();
	get_template_part( 'template-parts/related-articles', null, $batch );
	return rest_ensure_response( array(
		'html' => ob_get_clean(),
		'more' => $batch['more'],
	) );
}

add_action( 'rest_api_init', static function () {
	register_rest_route( 'greendiz/v1', '/articles/(?P<id>[1-9]\d*)/related', array(
		'methods'             => WP_REST_Server::READABLE,
		'permission_callback' => '__return_true',
		'callback'            => 'greendiz_more_articles',
		'args'                => array(
			'seed' => array( 'required' => true, 'type' => 'integer', 'minimum' => 1, 'maximum' => 1000002 ),
			'page' => array( 'required' => true, 'type' => 'integer', 'minimum' => 2, 'maximum' => 1000000 ),
		),
	) );
} );
