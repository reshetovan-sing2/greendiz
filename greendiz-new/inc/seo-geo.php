<?php
/**
 * SEO, GEO (Generative Engine Optimization) & Yoast / Rank Math Compatibility.
 *
 * - Never duplicates <title>, meta description, canonical, or OG tags when Yoast SEO or Rank Math SEO is active.
 * - Integrates Person, Service, FAQPage, CreativeWork + Review, and BreadcrumbList schemas cleanly
 *   with Rank Math's @graph filter (`rank_math/json_ld`) or outputs safe standalone JSON-LD when needed.
 * - Serves a dynamic, cached `/llms.txt` Markdown brief for AI search crawlers (GEO).
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

function greendiz_redirect_portfolio_category(): void {
	if ( is_feed() || ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) {
		return;
	}

	if ( ! is_tax( 'portfolio_category' ) ) {
		// WordPress clears the taxonomy flag for out-of-range archive pages.
		if ( ! is_404() || (int) get_query_var( 'paged' ) < 2 ) {
			return;
		}
		$slug = get_query_var( 'portfolio_category' );
		if ( ! is_string( $slug ) || '' === $slug || ! get_term_by( 'slug', $slug, 'portfolio_category' ) ) {
			return;
		}
	}

	if ( wp_safe_redirect( greendiz_get_url( 'portfolio' ), 301 ) ) {
		exit;
	}
}
add_action( 'template_redirect', 'greendiz_redirect_portfolio_category', 1 );

add_filter( 'wp_sitemaps_taxonomies', static function ( array $taxonomies ): array {
	unset( $taxonomies['portfolio_category'] );
	return $taxonomies;
} );

function greendiz_exclude_portfolio_category_sitemap( $excluded, $taxonomy ): bool {
	return 'portfolio_category' === $taxonomy || $excluded;
}
add_filter( 'rank_math/sitemap/exclude_taxonomy', 'greendiz_exclude_portfolio_category_sitemap', 10, 2 );
add_filter( 'wpseo_sitemap_exclude_taxonomy', 'greendiz_exclude_portfolio_category_sitemap', 10, 2 );

/**
 * Detect whether Yoast SEO or Rank Math SEO is currently active.
 */
function greendiz_has_seo_plugin(): bool {
	return defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' );
}

/**
 * Output fallback SEO meta / OpenGraph / Twitter cards ONLY if neither Yoast nor Rank Math is active.
 */
function greendiz_fallback_seo_meta(): void {
	if ( greendiz_has_seo_plugin() ) {
		return;
	}

	$settings = greendiz_get_settings();
	$site_url = home_url( '/' );
	$title    = wp_get_document_title();
	$desc     = $settings['person_bio'];
	$og_type  = 'website';
	$canonical = $site_url;
	$image    = greendiz_get_author_photo_url();

	if ( is_404() || is_search() ) {
		echo '<meta name="robots" content="noindex, follow">' . "\n";
	}

	if ( is_singular() ) {
		$post_id   = get_queried_object_id();
		$canonical = (string) get_permalink( $post_id );
		$excerpt   = has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : '';
		if ( is_singular( 'portfolio' ) ) {
			$excerpt = greendiz_card_data( $post_id )['description'];
			$cover   = greendiz_get_case_cover( $post_id );
			$image   = $cover['url'] ?: $image;
		}
		if ( '' === $excerpt && is_singular( 'post' ) ) {
			$excerpt = (string) greendiz_field( 'post_lead', $post_id, '' );
		}
		if ( '' === $excerpt && is_page_template( 'page-price.php' ) ) {
			$excerpt = (string) greendiz_field( 'price_hero_text', $post_id, '' );
		}
		if ( '' !== $excerpt ) {
			$desc = wp_trim_words( wp_strip_all_tags( $excerpt ), 26, '…' );
		}
		if ( is_singular( 'post' ) ) {
			$og_type = 'article';
		}
		if ( has_post_thumbnail( $post_id ) ) {
			$thumb = wp_get_attachment_image_url( get_post_thumbnail_id( $post_id ), 'large' );
			if ( $thumb ) {
				$image = $thumb;
			}
		}
	} elseif ( is_post_type_archive( 'portfolio' ) ) {
		$canonical = greendiz_get_url( 'portfolio' );
		$desc      = 'Портфолио Анастасии Гриндиз — сайты на WordPress, лендинги, веб-приложения, брендинг и проекты для психологов.';
	} elseif ( is_home() ) {
		$canonical = greendiz_get_url( 'blog' );
		$desc      = 'Практические статьи о структуре сайтов, дизайне интерфейсов, WordPress, SEO и запуске проектов.';
	}

	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	if ( ! is_404() && ! is_search() ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );
	}
	printf( '<meta property="og:locale" content="ru_RU">' . "\n" );
	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $og_type ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $canonical ) );
	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	}
	printf( '<meta name="twitter:card" content="summary_large_image">' . "\n" );
	printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $desc ) );
}
add_action( 'wp_head', 'greendiz_fallback_seo_meta', 4 );

/**
 * Build the authoritative Person + Service schema entities (GEO + E-E-A-T).
 *
 * @return array<string, array<string, mixed>>
 */
function greendiz_build_core_entities(): array {
	$settings = greendiz_get_settings();
	$home     = trailingslashit( home_url( '/' ) );
	$same_as  = array_values(
		array_filter(
			array(
				$settings['telegram_url'],
				$settings['behance_url'],
				$settings['dribbble_url'],
				$settings['vk_url'],
			)
		)
	);

	$person = array(
		'@type'       => 'Person',
		'@id'         => $home . '#person',
		'name'        => $settings['person_name'],
		'jobTitle'    => $settings['person_job'],
		'description' => $settings['person_bio'],
		'url'         => $home,
		'image'       => greendiz_get_author_photo_url(),
		'knowsAbout'  => $settings['knows_about'],
	);
	if ( ! empty( $settings['email'] ) ) {
		$person['email'] = 'mailto:' . $settings['email'];
	}
	if ( ! empty( $same_as ) ) {
		$person['sameAs'] = $same_as;
	}

	$service = array(
		'@type'       => 'Service',
		'@id'         => $home . '#service',
		'name'        => $settings['person_name'] . ' — дизайн и разработка сайтов',
		'url'         => $home,
		'description' => $settings['person_bio'],
		'provider'    => array( '@id' => $home . '#person' ),
		'serviceType' => 'Дизайн и разработка сайтов',
		'areaServed'  => array(
			'@type' => 'Country',
			'name'  => 'Россия',
		),
	);

	return array(
		'greendizPerson'  => $person,
		'greendizService' => $service,
	);
}

/**
 * Collect FAQPage items for the current view (page-faq.php, front-page, or single post post_faq).
 *
 * @return array<int, array<string, mixed>>
 */
function greendiz_collect_current_faq_entities(): array {
	$pairs = array();

	if ( is_page_template( 'page-faq.php' ) ) {
		foreach ( greendiz_get_faq_sections( get_queried_object_id() ) as $sec ) {
			foreach ( $sec['items'] as $item ) {
				if ( ! empty( $item['question'] ) && ! empty( $item['answer'] ) ) {
					$pairs[] = array(
						'q' => wp_strip_all_tags( $item['question'] ),
						'a' => trim( wp_strip_all_tags( $item['answer'] ) ),
					);
				}
			}
		}
	} elseif ( is_page_template( 'page-price.php' ) ) {
		foreach ( greendiz_get_price_faq( get_queried_object_id() ) as $item ) {
			if ( ! empty( $item['question'] ) && ! empty( $item['answer'] ) ) {
				$pairs[] = array(
					'q' => wp_strip_all_tags( $item['question'] ),
					'a' => trim( wp_strip_all_tags( $item['answer'] ) ),
				);
			}
		}
	} elseif ( is_front_page() ) {
		foreach ( greendiz_get_front_faq( get_queried_object_id() ) as $item ) {
			if ( ! empty( $item['question'] ) && ! empty( $item['answer'] ) ) {
				$pairs[] = array(
					'q' => wp_strip_all_tags( $item['question'] ),
					'a' => trim( wp_strip_all_tags( $item['answer'] ) ),
				);
			}
		}
	} elseif ( is_singular( array( 'post', 'page' ) ) ) {
		$ctor = greendiz_get_construktor_parts( get_queried_object_id() );
		foreach ( $ctor['faq'] as $item ) {
			if ( ! empty( $item['question'] ) && ! empty( $item['answer'] ) ) {
				$pairs[] = array(
					'q' => wp_strip_all_tags( $item['question'] ),
					'a' => trim( wp_strip_all_tags( $item['answer'] ) ),
				);
			}
		}
	}

	$entities = array();
	foreach ( $pairs as $pair ) {
		if ( ! preg_match( '/\S/u', html_entity_decode( $pair['q'], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) )
			|| ! preg_match( '/\S/u', html_entity_decode( $pair['a'], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) ) {
			continue;
		}
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => $pair['q'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $pair['a'],
			),
		);
	}
	return $entities;
}

/**
 * Build CreativeWork + Review schema for single portfolio case studies.
 *
 * @param int $post_id Case post ID.
 * @return array<string, mixed>
 */
function greendiz_build_case_schema( int $post_id ): array {
	$home  = trailingslashit( home_url( '/' ) );
	$cover = greendiz_get_case_cover( $post_id );
	$card  = greendiz_card_data( $post_id );
	$name  = $card['name'];
	$lead  = $card['description'];
	if ( ! greendiz_case_template( $post_id ) ) {
		$name = greendiz_first_non_empty( array(
			greendiz_field( 'zagolovok', $post_id, '' ),
			greendiz_field( 'case_h1', $post_id, '' ),
		), $name );
		$lead = greendiz_first_non_empty( array(
			greendiz_field( 'opisanie_full', $post_id, '' ),
			greendiz_field( 'case_lead', $post_id, '' ),
		), $lead );
	}

	$schema = array(
		'@type'         => 'CreativeWork',
		'@id'           => trailingslashit( (string) get_permalink( $post_id ) ) . '#case',
		'name'          => $name,
		'url'           => (string) get_permalink( $post_id ),
		'description'   => wp_strip_all_tags( $lead ),
		'image'         => $cover['url'],
		'creator'       => array( '@id' => $home . '#person' ),
		'datePublished' => get_the_date( DATE_W3C, $post_id ),
		'dateModified'  => get_the_modified_date( DATE_W3C, $post_id ),
		'inLanguage'    => 'ru-RU',
	);

	if ( '' !== $card['type'] ) {
		$schema['keywords'] = array_values( greendiz_case_categories( $post_id ) );
	}
	$schema = array_filter( $schema, static fn( $value ) => '' !== $value );
	$review = greendiz_get_case_review( $post_id );
	if ( null !== $review && '' !== $review['text'] && '' !== $review['author_name'] ) {
		$author = array(
			'@type' => 'Person',
			'name'  => wp_strip_all_tags( $review['author_name'] ),
		);
		if ( '' !== $review['author_role'] ) {
			$author['jobTitle'] = wp_strip_all_tags( $review['author_role'] );
		}
		// Rank Math drops a single unrated review object. Keep textual reviews as a list.
		$schema['review'] = array(
			array(
				'@type'      => 'Review',
				'author'     => $author,
				'reviewBody' => wp_strip_all_tags( $review['text'] ),
			),
		);
	}

	return $schema;
}

/**
 * Build valid WebApplication schema for posts/pages containing a Greendiz interactive tool shortcode.
 * Strictly omits aggregateRating per SEO/GEO guidelines.
 *
 * @param int $post_id Post ID.
 * @return array<string, mixed>|null
 */
function greendiz_build_tool_schema( int $post_id ): ?array {
	if ( ! function_exists( 'greendiz_detect_post_tool' ) ) {
		return null;
	}
	$tool = greendiz_detect_post_tool( $post_id );
	if ( null === $tool ) {
		return null;
	}

	$home = trailingslashit( home_url( '/' ) );
	$url  = (string) get_permalink( $post_id );
	$desc = (string) greendiz_field( 'post_lead', $post_id, '' );
	if ( '' === trim( $desc ) ) {
		$desc = $tool['description'];
	}

	return array(
		'@type'               => 'WebApplication',
		'@id'                 => trailingslashit( $url ) . '#webapp',
		'name'                => $tool['name'],
		'url'                 => $url,
		'description'         => wp_strip_all_tags( $desc ),
		'applicationCategory' => 'BusinessApplication',
		'operatingSystem'     => 'All',
		'inLanguage'          => 'ru-RU',
		'isAccessibleForFree' => true,
		'offers'              => array(
			'@type'         => 'Offer',
			'price'         => '0',
			'priceCurrency' => 'RUB',
		),
		'creator'             => array( '@id' => $home . '#person' ),
	);
}

/**
 * Inject Greendiz GEO/SEO entities directly into Rank Math's @graph when Rank Math is active.
 *
 * @param array<string, mixed> $data Rank Math JSON-LD graph.
 * @return array<string, mixed>
 */
function greendiz_extend_rank_math_schema( array $data ): array {
	// Keep Rank Math's publisher references and metadata on the same graph node.
	foreach ( greendiz_build_core_entities() as $key => $entity ) {
		foreach ( $data as $existing_key => $node ) {
			if ( ( $node['@id'] ?? '' ) === $entity['@id'] ) {
				$key    = $existing_key;
				$entity = array_replace( $node, $entity );
				break;
			}
		}
		if ( 'Person' === $entity['@type'] ) {
			unset( $entity['logo'] );
		}
		$data[ $key ] = $entity;
	}

	// The posts index may contain just the home crumb. Respect complete plugin trails.
	if ( is_home() && ! is_front_page() ) {
		foreach ( $data as $key => $node ) {
			if ( 'BreadcrumbList' !== ( $node['@type'] ?? '' ) || ! is_array( $node['itemListElement'] ?? null ) || 1 !== count( $node['itemListElement'] ) ) {
				continue;
			}
			$first = reset( $node['itemListElement'] );
			$url   = $first['item']['@id'] ?? $first['item'] ?? '';
			if ( is_string( $url ) && untrailingslashit( $url ) === untrailingslashit( home_url( '/' ) ) ) {
				$data[ $key ]['itemListElement'][] = array(
					'@type'    => 'ListItem',
					'position' => 2,
					'item'     => array(
						'@id'  => greendiz_get_url( 'blog' ),
						'name' => 'Статьи',
					),
				);
			}
		}
	}

	$faq_items = greendiz_collect_current_faq_entities();
	if ( ! empty( $faq_items ) ) {
		$data['greendizFaq'] = array(
			'@type'      => 'FAQPage',
			'mainEntity' => $faq_items,
		);
	}

	if ( is_singular( 'portfolio' ) ) {
		$data['greendizCase'] = greendiz_build_case_schema( get_queried_object_id() );
	} elseif ( is_singular( array( 'post', 'page' ) ) ) {
		$tool_schema = greendiz_build_tool_schema( get_queried_object_id() );
		if ( null !== $tool_schema ) {
			// Rank Math serializes true as the string "1". The zero-price Offer remains.
			unset( $tool_schema['isAccessibleForFree'] );
			$data['greendizTool'] = $tool_schema;
		}
	}

	return $data;
}
add_filter( 'rank_math/json_ld', 'greendiz_extend_rank_math_schema', 99 );

/**
 * Output standalone structured JSON-LD when Rank Math is not active (works alongside Yoast or standalone).
 */
function greendiz_output_standalone_schema(): void {
	if ( defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}

	$graph    = array();
	$entities = greendiz_build_core_entities();

	if ( is_front_page() || ! defined( 'WPSEO_VERSION' ) ) {
		$graph[] = $entities['greendizPerson'];
		$graph[] = $entities['greendizService'];
	}

	$faq_items = greendiz_collect_current_faq_entities();
	if ( ! empty( $faq_items ) ) {
		$graph[] = array(
			'@type'      => 'FAQPage',
			'mainEntity' => $faq_items,
		);
	}

	if ( is_singular( 'portfolio' ) ) {
		$graph[] = greendiz_build_case_schema( get_queried_object_id() );
	} elseif ( is_singular( array( 'post', 'page' ) ) ) {
		$tool_schema = greendiz_build_tool_schema( get_queried_object_id() );
		if ( null !== $tool_schema ) {
			$graph[] = $tool_schema;
		}
	}

	if ( empty( $graph ) ) {
		return;
	}

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo '<script type="application/ld+json">' . greendiz_json_ld_encode( $payload ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Encoded via greendiz_json_ld_encode with HEX tag escaping.
}
add_action( 'wp_head', 'greendiz_output_standalone_schema', 20 );

/**
 * Register virtual /llms.txt rewrite rule for Generative Engine Optimization (GEO).
 */
function greendiz_register_llms_rewrite(): void {
	add_rewrite_rule( '^llms\.txt$', 'index.php?greendiz_llms=1', 'top' );
}
add_action( 'init', 'greendiz_register_llms_rewrite' );

/**
 * Whitelist custom query var for /llms.txt.
 *
 * @param array<int, string> $vars Query vars.
 * @return array<int, string>
 */
function greendiz_llms_query_var( array $vars ): array {
	$vars[] = 'greendiz_llms';
	return $vars;
}
add_filter( 'query_vars', 'greendiz_llms_query_var' );

/**
 * Serve dynamic Markdown /llms.txt summary for AI crawlers and LLMs.
 */
function greendiz_serve_llms_txt(): void {
	if ( '1' !== (string) get_query_var( 'greendiz_llms' ) ) {
		return;
	}

	$cached = get_transient( 'greendiz_llms_txt_v1' );
	if ( false === $cached || ! is_string( $cached ) ) {
		$settings = greendiz_get_settings();
		$lines    = array();
		$lines[]  = '# ' . $settings['person_name'] . ' (' . wp_parse_url( home_url( '/' ), PHP_URL_HOST ) . ')';
		$lines[]  = '';
		$lines[]  = '> ' . $settings['person_bio'];
		$lines[]  = '';
		$lines[]  = '## Основные разделы';
		$lines[]  = '- [Главная](' . home_url( '/' ) . ')';
		$lines[]  = '- [Портфолио](' . greendiz_get_url( 'portfolio' ) . ')';
		$lines[]  = '- [Стоимость и форматы работы](' . greendiz_get_url( 'price' ) . ')';
		$lines[]  = '- [Частые вопросы (FAQ)](' . greendiz_get_url( 'faq' ) . ')';
		$lines[]  = '- [Статьи](' . greendiz_get_url( 'blog' ) . ')';
		$lines[]  = '- [Контакты](' . greendiz_get_url( 'contacts' ) . ')';
		$lines[]  = '';

		if ( ! empty( $settings['knows_about'] ) ) {
			$lines[] = '## Услуги и специализация';
			foreach ( $settings['knows_about'] as $topic ) {
				$lines[] = '- ' . $topic;
			}
			$lines[] = '';
		}

		$cases = get_posts(
			array(
				'post_type'      => 'portfolio',
				'post_status'    => 'publish',
				'posts_per_page' => 12,
				'no_found_rows'  => true,
			)
		);
		if ( ! empty( $cases ) ) {
			$lines[] = '## Избранные кейсы';
			foreach ( $cases as $case_post ) {
				$desc    = greendiz_card_data( $case_post->ID )['description'];
				$suffix  = '' !== $desc ? ': ' . $desc : '';
				$lines[] = '- [' . get_the_title( $case_post->ID ) . '](' . get_permalink( $case_post->ID ) . ')' . $suffix;
			}
			$lines[] = '';
		}

		$tools_cat = get_term_by( 'slug', 'instrumenty', 'category' );
		if ( $tools_cat instanceof WP_Term ) {
			$tool_posts = get_posts(
				array(
					'post_type'      => 'post',
					'post_status'    => 'publish',
					'cat'            => (int) $tools_cat->term_id,
					'posts_per_page' => 10,
					'no_found_rows'  => true,
				)
			);
			if ( ! empty( $tool_posts ) ) {
				$lines[] = '## Интерактивные инструменты (локально в браузере)';
				foreach ( $tool_posts as $tp ) {
					$lines[] = '- [' . get_the_title( $tp->ID ) . '](' . get_permalink( $tp->ID ) . ')';
				}
				$lines[] = '';
			}
		}

		$articles = get_posts(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => 12,
				'no_found_rows'  => true,
			)
		);
		if ( ! empty( $articles ) ) {
			$lines[] = '## Статьи';
			foreach ( $articles as $article_post ) {
				$lines[] = '- [' . get_the_title( $article_post->ID ) . '](' . get_permalink( $article_post->ID ) . ')';
			}
			$lines[] = '';
		}

		$lines[] = '## Контакты';
		if ( ! empty( $settings['email'] ) ) {
			$lines[] = '- Email: ' . $settings['email'];
		}
		if ( ! empty( $settings['telegram_url'] ) ) {
			$lines[] = '- Telegram: ' . $settings['telegram_url'];
		}
		if ( ! empty( $settings['city_timezone'] ) ) {
			$lines[] = '- Локация: ' . $settings['city_timezone'];
		}

		$cached = implode( "\n", $lines ) . "\n";
		set_transient( 'greendiz_llms_txt_v1', $cached, HOUR_IN_SECONDS );
	}

	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	echo $cached; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Plain text UTF-8 Markdown response.
	exit;
}
add_action( 'template_redirect', 'greendiz_serve_llms_txt', 2 );