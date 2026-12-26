<?php
/**
 * Theme Template Helpers: Contacts, Page URLs, TOC Parser, Reading Time,
 * Original ACF Field Adapters (zero data loss), and Pluralization.
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

/**
 * Resolve a raw ACF image field value (array, attachment ID, or URL string) into a URL.
 *
 * @param mixed  $raw  ACF image value.
 * @param string $size Preferred WordPress image size.
 * @return string
 */
function greendiz_resolve_image_url( $raw, string $size = 'large' ): string {
	if ( is_string( $raw ) && '' !== trim( $raw ) ) {
		if ( is_numeric( $raw ) ) {
			$url = wp_get_attachment_image_url( (int) $raw, $size );
			return $url ? (string) $url : '';
		}
		return trim( $raw );
	}
	if ( is_int( $raw ) && $raw > 0 ) {
		$url = wp_get_attachment_image_url( $raw, $size );
		return $url ? (string) $url : '';
	}
	if ( is_array( $raw ) ) {
		if ( ! empty( $raw['sizes'][ $size ] ) ) {
			return (string) $raw['sizes'][ $size ];
		}
		if ( ! empty( $raw['url'] ) ) {
			return (string) $raw['url'];
		}
		if ( ! empty( $raw['ID'] ) ) {
			$url = wp_get_attachment_image_url( (int) $raw['ID'], $size );
			return $url ? (string) $url : '';
		}
	}
	return '';
}

/**
 * Normalize a Telegram value (either URL or @handle) into [url, handle].
 *
 * @param string $raw_url    Stored URL or handle.
 * @param string $raw_handle Optional explicit handle.
 * @return array{url: string, handle: string}
 */
function greendiz_normalize_telegram( string $raw_url, string $raw_handle = '' ): array {
	$val    = trim( $raw_url );
	$handle = trim( $raw_handle );
	$url    = '';

	if ( '' !== $val ) {
		if ( str_starts_with( $val, 'http://' ) || str_starts_with( $val, 'https://' ) ) {
			$url = $val;
			if ( '' === $handle && preg_match( '#t\.me/([A-Za-z0-9_]+)#i', $val, $m ) ) {
				$handle = '@' . $m[1];
			}
		} else {
			$clean = ltrim( $val, '@' );
			if ( '' !== $clean ) {
				$url = 'https://t.me/' . $clean;
				if ( '' === $handle ) {
					$handle = '@' . $clean;
				}
			}
		}
	}

	return array(
		'url'    => $url,
		'handle' => $handle,
	);
}

/**
 * Pick the first non-empty string value from an ordered list of candidates.
 *
 * @param array<int, mixed> $candidates Candidate values.
 * @param string            $default    Fallback value.
 * @return string
 */
function greendiz_first_non_empty( array $candidates, string $default = '' ): string {
	foreach ( $candidates as $value ) {
		$str = trim( (string) $value );
		if ( '' !== $str ) {
			return $str;
		}
	}
	return $default;
}

/**
 * Get site-wide contacts and GEO profile from ACF Options, automatically falling back
 * to previously saved contact fields on the Contacts page or Front Page.
 *
 * @return array<string, mixed>
 */
function greendiz_get_settings(): array {
	static $cache = null;
	if ( is_array( $cache ) ) {
		return $cache;
	}

	$contact_id = greendiz_get_page_id_by_template( 'page-contact.php' );
	$front_id   = (int) get_option( 'page_on_front' );
	if ( $front_id <= 0 ) {
		$front_id = greendiz_get_page_id_by_template( 'page-front.php' );
	}

	$raw_tg = greendiz_first_non_empty(
		array(
			greendiz_field( 'gd_telegram_url', 'option', '' ),
			$contact_id ? greendiz_field( 'telegram', $contact_id, '' ) : '',
			$front_id ? greendiz_field( 'telegram', $front_id, '' ) : '',
		),
		'https://t.me/Greendiz_Ru'
	);
	$tg     = greendiz_normalize_telegram(
		$raw_tg,
		(string) greendiz_field( 'gd_telegram_handle', 'option', '' )
	);

	$max_url = greendiz_first_non_empty(
		array(
			greendiz_field( 'gd_max_url', 'option', '' ),
			$contact_id ? greendiz_field( 'max', $contact_id, '' ) : '',
			$front_id ? greendiz_field( 'max', $front_id, '' ) : '',
		),
		''
	);

	$email = sanitize_email(
		greendiz_first_non_empty(
			array(
				greendiz_field( 'gd_email', 'option', '' ),
				$contact_id ? greendiz_field( 'email', $contact_id, '' ) : '',
				$front_id ? greendiz_field( 'email', $front_id, '' ) : '',
			),
			'info@greendiz.ru'
		)
	);

	$phone = greendiz_first_non_empty(
		array(
			greendiz_field( 'gd_phone', 'option', '' ),
			$contact_id ? greendiz_field( 'phone', $contact_id, '' ) : '',
			$front_id ? greendiz_field( 'phone', $front_id, '' ) : '',
		),
		''
	);

	$phone_raw_href = greendiz_first_non_empty(
		array(
			greendiz_field( 'gd_phone_href', 'option', '' ),
			$contact_id ? greendiz_field( 'phone_link', $contact_id, '' ) : '',
			$phone,
		),
		''
	);
	$phone_href     = preg_replace( '/[^0-9+]/', '', $phone_raw_href ) ?? '';

	$behance_url = greendiz_first_non_empty(
		array(
			greendiz_field( 'gd_behance_url', 'option', '' ),
			$front_id ? greendiz_field( 'behance', $front_id, '' ) : '',
		),
		''
	);
	$dribbble_url = greendiz_first_non_empty(
		array(
			greendiz_field( 'gd_dribbble_url', 'option', '' ),
			$front_id ? greendiz_field( 'dribbble', $front_id, '' ) : '',
		),
		''
	);
	$vk_url = greendiz_first_non_empty(
		array(
			greendiz_field( 'gd_vk_url', 'option', '' ),
			$front_id ? greendiz_field( 'vk', $front_id, '' ) : '',
		),
		''
	);

	$knows_raw = (string) greendiz_field(
		'gd_knows_about',
		'option',
		"Веб-дизайн\nUX/UI проектирование\nРазработка сайтов на WordPress\nЛендинги под ключ\nВеб-приложения\nСайты для психологов"
	);
	$knows     = array_values(
		array_filter(
			array_map( 'trim', preg_split( '/\r\n|\r|\n/', $knows_raw ) ?: array() )
		)
	);

	$privacy_default  = get_privacy_policy_url() ?: home_url( '/privacy-policy/' );
	$privacy_url      = (string) greendiz_field( 'gd_privacy_policy_url', 'option', $privacy_default );
	$analytics_url    = (string) greendiz_field( 'gd_analytics_consent_url', 'option', home_url( '/analytics-consent/' ) );
	$ym_id            = preg_replace( '/\D+/', '', (string) greendiz_field( 'gd_yandex_metrika_id', 'option', '' ) ) ?? '';

	$cache = array(
		'availability_open'     => (bool) greendiz_field( 'gd_availability_open', 'option', true ),
		'availability_text'     => (string) greendiz_field( 'gd_availability_text', 'option', 'Доступна для новых проектов' ),
		'telegram_url'          => $tg['url'],
		'telegram_handle'       => '' !== $tg['handle'] ? $tg['handle'] : '@Greendiz_Ru',
		'max_url'               => $max_url,
		'max_label'             => (string) greendiz_field( 'gd_max_label', 'option', 'Если удобнее общаться в MAX' ),
		'email'                 => $email,
		'phone'                 => $phone,
		'phone_href'            => $phone_href,
		'behance_url'           => $behance_url,
		'dribbble_url'          => $dribbble_url,
		'vk_url'                => $vk_url,
		'city_timezone'         => (string) greendiz_field( 'gd_city_timezone', 'option', 'Москва (UTC+3) · удалённо по всему миру' ),
		'privacy_policy_url'    => '' !== $privacy_url ? $privacy_url : $privacy_default,
		'analytics_consent_url' => '' !== $analytics_url ? $analytics_url : home_url( '/analytics-consent/' ),
		'yandex_metrika_id'     => $ym_id,
		'operator_info'         => (string) greendiz_field( 'gd_operator_info', 'option', '' ),
		'person_name'           => (string) greendiz_field( 'gd_person_name', 'option', 'Анастасия Гриндиз' ),
		'person_job'            => (string) greendiz_field( 'gd_person_job', 'option', 'Веб-дизайнер и разработчик сайтов на WordPress' ),
		'person_bio'            => (string) greendiz_field( 'gd_person_bio', 'option', 'Проектирую интерфейсы и разрабатываю сайты на WordPress под ключ: дизайн, тексты, чистая вёрстка, SEO и запуск в одних руках.' ),
		'knows_about'           => $knows,
	);

	return $cache;
}

/**
 * Find the first published page assigned to a specific template file.
 *
 * @param string $template_file Template filename (e.g. 'page-contact.php').
 * @return int Page ID or 0.
 */
function greendiz_get_page_id_by_template( string $template_file ): int {
	static $map = array();
	if ( isset( $map[ $template_file ] ) ) {
		return $map[ $template_file ];
	}

	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Cached per-request single template lookup.
			'meta_key'       => '_wp_page_template',
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'meta_value'     => $template_file,
		)
	);

	$map[ $template_file ] = ! empty( $pages ) ? (int) $pages[0] : 0;
	return $map[ $template_file ];
}

/**
 * Resolve key site URLs dynamically without breaking existing WordPress slugs.
 *
 * @param string $key Key: 'home', 'portfolio', 'blog', 'price', 'faq', 'contacts', 'sitemap'.
 * @return string
 */
function greendiz_get_url( string $key ): string {
	switch ( $key ) {
		case 'portfolio':
			$url = get_post_type_archive_link( 'portfolio' );
			return $url ? $url : home_url( '/portfolio/' );

		case 'blog':
			$posts_page = (int) get_option( 'page_for_posts' );
			return $posts_page ? (string) get_permalink( $posts_page ) : home_url( '/blog/' );

		case 'price':
			$id = greendiz_get_page_id_by_template( 'page-price.php' );
			if ( $id ) {
				return (string) get_permalink( $id );
			}
			$page = get_page_by_path( 'price' );
			return $page ? (string) get_permalink( $page ) : home_url( '/price/' );

		case 'faq':
			$id = greendiz_get_page_id_by_template( 'page-faq.php' );
			return $id ? (string) get_permalink( $id ) : home_url( '/faq/' );

		case 'contacts':
			$id = greendiz_get_page_id_by_template( 'page-contact.php' );
			return $id ? (string) get_permalink( $id ) : home_url( '/contacts/' );

		case 'sitemap':
			$page = get_page_by_path( 'karta-sajta' );
			if ( ! $page ) {
				$page = get_page_by_path( 'sitemap' );
			}
			return $page ? (string) get_permalink( $page ) : home_url( '/sitemap_index.xml' );

		default:
			return home_url( '/' );
	}
}

/**
 * Russian numeral pluralization helper.
 *
 * @param int    $count Count value.
 * @param string $one   1 проект.
 * @param string $few   2 проекта.
 * @param string $many  5 проектов.
 * @return string
 */
function greendiz_plural( int $count, string $one, string $few, string $many ): string {
	$n  = abs( $count ) % 100;
	$n1 = $n % 10;
	if ( $n > 10 && $n < 20 ) {
		$word = $many;
	} elseif ( $n1 > 1 && $n1 < 5 ) {
		$word = $few;
	} elseif ( 1 === $n1 ) {
		$word = $one;
	} else {
		$word = $many;
	}
	return $count . ' ' . $word;
}

/**
 * Estimate reading time in Russian from post HTML content.
 *
 * @param string $content Rendered post HTML.
 * @param bool   $short   When true, returns "5 мин" (for cards) instead of "5 мин чтения".
 * @return string
 */
function greendiz_reading_time( string $content, bool $short = false ): string {
	$text  = wp_strip_all_tags( $content );
	$words = preg_split( '/\s+/u', trim( $text ) );
	$count = is_array( $words ) && '' !== trim( $text ) ? count( $words ) : 0;
	$mins  = max( 1, (int) ceil( $count / 190 ) );
	return $short ? $mins . ' мин' : $mins . ' мин чтения';
}

/**
 * Wrap bare <table> elements inside prose HTML with <div class="table-wrap"> so
 * TinyMCE/ACF tables inherit rounded card clipping and horizontal scrolling on mobile.
 * Tables already inside .table-wrap or Gutenberg .wp-block-table are left untouched.
 *
 * @param string $html Rendered HTML content.
 * @return string
 */
function greendiz_wrap_prose_tables( string $html ): string {
	if ( false === stripos( $html, '<table' ) ) {
		return $html;
	}

	$wrapped = preg_replace_callback(
		'/<div\b[^>]*class=["\'][^"\']*\btable-wrap\b[^"\']*["\'][^>]*>\s*<table\b[^>]*>.*?<\/table>\s*<\/div>|<figure\b[^>]*class=["\'][^"\']*\bwp-block-table\b[^"\']*["\'][^>]*>.*?<\/figure>|(<table\b[^>]*>.*?<\/table>)/is',
		static function ( array $matches ): string {
			if ( ! empty( $matches[1] ) ) {
				return '<div class="table-wrap">' . $matches[1] . '</div>';
			}
			return $matches[0];
		},
		$html
	);

	return is_string( $wrapped ) ? $wrapped : $html;
}

/**
 * Parse <h2> headings inside article HTML, inject deterministic IDs, wrap bare tables,
 * and return TOC items.
 *
 * @param string $html Rendered post content.
 * @return array{content: string, toc: array<int, array{id: string, title: string}>}
 */
function greendiz_extract_article_toc( string $html ): array {
	$toc   = array();
	$index = 0;

	$updated = preg_replace_callback(
		'/<h2([^>]*)>(.*?)<\/h2>/is',
		static function ( array $matches ) use ( &$toc, &$index ): string {
			$attrs = $matches[1];
			$inner = $matches[2];
			$title = trim( wp_strip_all_tags( html_entity_decode( $inner, ENT_QUOTES, 'UTF-8' ) ) );
			if ( '' === $title ) {
				return $matches[0];
			}

			++$index;
			if ( preg_match( '/\bid=["\']([^"\']+)["\']/i', $attrs, $id_match ) ) {
				$id = sanitize_html_class( $id_match[1] );
			} else {
				$id    = 'section-' . $index;
				$attrs = rtrim( $attrs ) . ' id="' . esc_attr( $id ) . '"';
			}

			$toc[] = array(
				'id'    => $id,
				'title' => $title,
			);

			return '<h2' . $attrs . '>' . $inner . '</h2>';
		},
		$html
	);

	$content = is_string( $updated ) ? $updated : $html;

	return array(
		'content' => greendiz_wrap_prose_tables( $content ),
		'toc'     => $toc,
	);
}

/**
 * Retrieve author portrait URL directly from bundled theme assets.
 *
 * @return string
 */
function greendiz_get_author_photo_url(): string {
	return GREENDIZ_URI . '/assets/images/portrait.webp';
}

/**
 * Resolve a portfolio case URL by slug (with clean /portfolio/<slug>/ fallback).
 *
 * @param string $slug Portfolio post slug.
 * @return string
 */
function greendiz_get_case_url_by_slug( string $slug ): string {
	$slug = sanitize_title( $slug );
	$post = get_page_by_path( $slug, OBJECT, 'portfolio' );
	if ( $post instanceof WP_Post && 'publish' === $post->post_status ) {
		return (string) get_permalink( $post->ID );
	}
	return home_url( '/portfolio/' . $slug . '/' );
}

function greendiz_project_cards(): array {
	return array(
		'redexpress' => array(
			'id'          => 'redexpress',
			'name'        => 'RedExpress',
			'title'       => 'Лендинг и презентация',
			'type'        => 'Лендинг',
			'domain'      => 'redexpress.ru',
			'lead'        => 'Доставка для интернет-магазинов',
			'description' => 'Лендинг и презентация курьерской службы. На примере заказа двух пар кроссовок показываем, как работают примерка, оплата и возврат.',
		),
		'vdoh' => array(
			'id'          => 'vdoh',
			'name'        => 'Вдох',
			'title'       => 'Веб-приложение',
			'type'        => 'Веб-приложение',
			'domain'      => 'vdoh-s-kotom.ru',
			'lead'        => 'Практики саморегуляции и дневник настроения',
			'description' => 'Практики саморегуляции: дыхательные упражнения, распознавание эмоций и дневник настроения.',
		),
		'yves-rocher' => array(
			'id'          => 'yves-rocher',
			'name'        => 'Yves Rocher',
			'title'       => 'Лендинг и рассылки',
			'type'        => 'Лендинг',
			'domain'      => 'yves-rocher.kz',
			'lead'        => 'Клуб привилегий Privée',
			'description' => 'Клуб привилегий Privée: промо-лендинг, серия email-рассылок и переход от печатных каталогов к онлайну.',
		),
		'vetreno' => array(
			'id'          => 'vetreno',
			'name'        => 'Ветрено',
			'title'       => 'Многостраничный сайт',
			'type'        => 'Сайт',
			'domain'      => 'vetreno.ru',
			'lead'        => 'Глэмпинг на берегу Рыбинского моря',
			'description' => 'Многостраничный сайт глэмпинга на берегу Рыбинского моря: выбор домиков, проверка свободных дат и обзор развлечений.',
		),
		'alpuzunkol' => array(
			'id'          => 'alpuzunkol',
			'name'        => 'Узункол',
			'title'       => 'Брендинг и сайт',
			'type'        => 'Сайт',
			'domain'      => 'alpuzunkol.ru',
			'lead'        => 'Альплагерь в горах Кавказа',
			'description' => 'Фирменный стиль и сайт альплагеря «Узункол» с маршрутами для туристов, учебными сменами для альпинистов и вариантами проживания.',
		),
		'paymo' => array(
			'id'          => 'paymo',
			'name'        => 'PAYMO',
			'type'        => 'Брендинг',
			'description' => 'Фирменный стиль и презентация PAYMO для интернет-магазинов, которые подключают приём платежей на сайте.',
		),
	);
}

function greendiz_project_cover_url( string $slug ): string {
	$path = '/assets/images/' . sanitize_key( $slug ) . '-cover.webp';
	$url  = GREENDIZ_URI . $path;
	return is_file( GREENDIZ_DIR . $path ) ? add_query_arg( 'ver', filemtime( GREENDIZ_DIR . $path ), $url ) : $url;
}

function greendiz_project_card( int $post_id ): array {
	$slug = (string) get_post_field( 'post_name', $post_id );
	return greendiz_project_cards()[ 'uzunkol' === $slug ? 'alpuzunkol' : $slug ] ?? array();
}

/**
 * Retrieve card cover URL & alt for a portfolio case ID, supporting original `card_img`,
 * `case_card_image`, featured image, and bundled theme covers.
 *
 * @param int $post_id Portfolio post ID.
 * @return array{url: string, alt: string, width: int, height: int}
 */
function greendiz_get_case_cover( int $post_id ): array {
	$card = greendiz_project_card( $post_id );
	if ( $card ) {
		return array(
			'url'    => greendiz_project_cover_url( $card['id'] ),
			'alt'    => $card['name'],
			'width'  => 775,
			'height' => 558,
		);
	}

	// 1. Original ACF field `card_img` (return_format: url, array, or ID).
	$raw_card = greendiz_field( 'card_img', $post_id, '' );
	if ( ! empty( $raw_card ) ) {
		$card_url = greendiz_resolve_image_url( $raw_card, 'greendiz-card' );
		if ( '' !== $card_url ) {
			return array(
				'url'    => $card_url,
				'alt'    => get_the_title( $post_id ),
				'width'  => 775,
				'height' => 558,
			);
		}
	}

	// 2. Fallback `case_card_image` or WordPress Featured Image.
	$raw_img = greendiz_field( 'case_card_image', $post_id, 0 );
	$img_id  = is_array( $raw_img ) ? (int) ( $raw_img['ID'] ?? 0 ) : (int) $raw_img;
	if ( ! $img_id ) {
		$img_id = (int) get_post_thumbnail_id( $post_id );
	}
	if ( $img_id ) {
		$src = wp_get_attachment_image_src( $img_id, 'greendiz-card' );
		$alt = (string) get_post_meta( $img_id, '_wp_attachment_image_alt', true );
		if ( is_array( $src ) && ! empty( $src[0] ) ) {
			return array(
				'url'    => (string) $src[0],
				'alt'    => '' !== $alt ? $alt : get_the_title( $post_id ),
				'width'  => (int) $src[1],
				'height' => (int) $src[2],
			);
		}
	}

	return array(
		'url'    => GREENDIZ_URI . '/assets/images/vetreno-cover.webp',
		'alt'    => get_the_title( $post_id ),
		'width'  => 775,
		'height' => 558,
	);
}

/**
 * Get normalized deliverables string for a portfolio case (original `tegi` repeater or `case_deliverables`).
 *
 * @param int $case_id Portfolio post ID.
 * @return string
 */
function greendiz_get_case_deliverables( int $case_id ): string {
	$tags = greendiz_field( 'tegi', $case_id, array() );
	if ( is_array( $tags ) && ! empty( $tags ) ) {
		$labels = array();
		foreach ( $tags as $row ) {
			if ( is_array( $row ) && ! empty( $row['item'] ) ) {
				$labels[] = trim( (string) $row['item'] );
			} elseif ( is_string( $row ) && '' !== trim( $row ) ) {
				$labels[] = trim( $row );
			}
		}
		if ( ! empty( $labels ) ) {
			return implode( ' · ', $labels );
		}
	}
	return (string) greendiz_field( 'case_deliverables', $case_id, '' );
}

/**
 * Retrieve a normalized client review from a single portfolio case.
 * Reads original `otzyv` group (`otzyv`, `fio`, `dolzhnost`, `foto`) first,
 * with seamless fallback to `case_review` and bundled theme avatars.
 *
 * @param int $case_id Portfolio post ID.
 * @return array{text: string, author_name: string, author_role: string, photo_url: string}|null
 */
function greendiz_get_case_review( int $case_id ): ?array {
	$bundled_avatars = array(
		'vetreno'      => 'review-ksenia.webp',
		'yves-rocher'  => 'review-anna.webp',
		'alpuzunkol'   => 'review-bashir.jpg',
		'uzunkol'      => 'review-bashir.jpg',
		'gipnopro'     => 'review-olga.jpg',
		'my-valuer-ru' => 'review-konstantin.jpg',
	);

	$text        = '';
	$author_name = '';
	$author_role = '';
	$photo_raw   = null;

	// 1. Original ACF group `otzyv` (`otzyv`, `fio`, `dolzhnost`, `foto`).
	$orig = greendiz_field( 'otzyv', $case_id, array() );
	if ( is_array( $orig ) && ! empty( $orig['otzyv'] ) ) {
		$text        = trim( (string) $orig['otzyv'] );
		$author_name = trim( (string) ( $orig['fio'] ?? '' ) );
		$author_role = trim( (string) ( $orig['dolzhnost'] ?? '' ) );
		$photo_raw   = $orig['foto'] ?? null;
	}

	// 2. Fallback to `case_review` group if saved under previous theme field names.
	if ( '' === $text ) {
		$alt = greendiz_field( 'case_review', $case_id, array() );
		if ( is_array( $alt ) && ! empty( $alt['text'] ) ) {
			$text        = trim( (string) $alt['text'] );
			$author_name = trim( (string) ( $alt['author_name'] ?? '' ) );
			$author_role = trim( (string) ( $alt['author_role'] ?? '' ) );
			$photo_raw   = $alt['author_photo'] ?? null;
		}
	}

	if ( '' === $text ) {
		return null;
	}

	$photo_url = greendiz_resolve_image_url( $photo_raw, 'greendiz-avatar' );
	if ( '' === $photo_url ) {
		$slug = (string) get_post_field( 'post_name', $case_id );
		if ( isset( $bundled_avatars[ $slug ] ) ) {
			$photo_url = GREENDIZ_URI . '/assets/images/' . $bundled_avatars[ $slug ];
		}
	}

	return array(
		'text'        => $text,
		'author_name' => $author_name,
		'author_role' => $author_role,
		'photo_url'   => $photo_url,
	);
}

/**
 * Default bundled reviews with theme-hosted avatars (used when ACF reviews are not yet populated).
 *
 * @return array<int, array<string, string>>
 */
function greendiz_get_default_reviews(): array {
	$img = GREENDIZ_URI . '/assets/images';
	return array(
		array(
			'text'        => 'Когда мы задумались о сайте, главной целью было показать масштаб нашего проекта и сделать путь гостя от выбора домика до бронирования максимально простым. У нас огромная территория в 23 гектара, множество вариантов проживания и десятки услуг — всё это нужно было упаковать в понятную и красивую структуру. Сайт получился живым, эстетичным и коммерчески эффективным.',
			'author_name' => 'Ксения Р.',
			'author_role' => 'Управляющая компанией',
			'photo_url'   => $img . '/review-ksenia.webp',
			'case_title'  => 'Ветрено',
			'case_url'    => greendiz_get_case_url_by_slug( 'vetreno' ),
		),
		array(
			'text'        => 'Перед нами стояла задача связать онлайн-скидки и наши традиционные печатные каталоги в единую визуальную экосистему. За 2 года мы успешно выпустили 8 каталогов, запустили удобный хаб промокодов на сайте. Дизайнер прекрасно чувствует гайдлайны крупного международного бренда, соблюдает дедлайны и одинаково круто работает как со сложной веб-версткой, так и с допечатной подготовкой полиграфии.',
			'author_name' => 'Анна Ч.',
			'author_role' => 'Маркетинг-директор',
			'photo_url'   => $img . '/review-anna.webp',
			'case_title'  => 'Yves Rocher',
			'case_url'    => greendiz_get_case_url_by_slug( 'yves-rocher' ),
		),
		array(
			'text'        => 'Старый сайт морально устарел, но не было четкого понимания, каким должен быть новый. Настя полностью взяла на себя инициативу, задала много вопросов, сама сформировала структуру, написала тексты и даже сама фотографировала горы и территорию альплагеря. Все технические моменты решались без моего участия, а там, где оно требовалось, помогала и подсказывала. Результатом доволен!',
			'author_name' => 'Башир Х.',
			'author_role' => 'Маркетинг-директор',
			'photo_url'   => $img . '/review-bashir.jpg',
			'case_title'  => 'Узункол',
			'case_url'    => greendiz_get_case_url_by_slug( 'alpuzunkol' ),
		),
		array(
			'text'        => 'Когда встал вопрос о редизайне, было важно создать современный, но при этом спокойный и располагающий к доверию ресурс — ведь это сайт психолога, и первое впечатление здесь имеет огромное значение. Настя помогла определиться со структурой, продумала удобное разделение по услугам и кабинетам, организовала блог для SEO-продвижения. Получился действительно комфортный и удобный сайт.',
			'author_name' => 'Ольга Филатова',
			'author_role' => 'Клинический психолог',
			'photo_url'   => $img . '/review-olga.jpg',
			'case_title'  => 'Проект',
			'case_url'    => greendiz_get_case_url_by_slug( 'gipnopro' ),
		),
		array(
			'text'        => 'Удалось сделать сложную юридическую тему понятной для каждого. Сайт выглядит профессионально, строго, но дружелюбно. Главным козырем на страницах стала инфографика со статистикой Росреестра — это сразу снимает вопросы о целесообразности работы. Разделение форм на быструю и подробную анкету помогло охватить всех клиентов, а блок FAQ закрывает возражения еще до первого контакта.',
			'author_name' => 'Константин Г.',
			'author_role' => 'Индивидуальный предприниматель',
			'photo_url'   => $img . '/review-konstantin.jpg',
			'case_title'  => 'Проект',
			'case_url'    => greendiz_get_case_url_by_slug( 'my-valuer-ru' ),
		),
	);
}

/**
 * Fetch reviews from selected portfolio case IDs (for front page review stack).
 *
 * @param array<int, mixed> $case_ids Portfolio post IDs or WP_Post objects.
 * @return array<int, array<string, string>>
 */
function greendiz_collect_case_reviews( array $case_ids ): array {
	$reviews = array();
	foreach ( $case_ids as $raw_id ) {
		$case_id = $raw_id instanceof WP_Post ? (int) $raw_id->ID : (int) $raw_id;
		if ( $case_id <= 0 || 'publish' !== get_post_status( $case_id ) ) {
			continue;
		}
		$review = greendiz_get_case_review( $case_id );
		if ( null === $review ) {
			continue;
		}
		$reviews[] = array(
			'text'        => $review['text'],
			'author_name' => $review['author_name'],
			'author_role' => $review['author_role'],
			'photo_url'   => $review['photo_url'],
			'case_title'  => get_the_title( $case_id ),
			'case_url'    => (string) get_permalink( $case_id ),
		);
	}
	return $reviews;
}

/**
 * Retrieve normalized FAQ sections for a FAQ page (`page-faq.php`).
 * Reads original `faq` nested repeater (`vopros` + `faq_list` -> `vopros` / `otvet`) first,
 * falling back to `faq_sections`.
 *
 * @param int $page_id FAQ page ID.
 * @return array<int, array{title: string, description: string, slug: string, items: array<int, array{question: string, answer: string}>}>
 */
function greendiz_get_faq_sections( int $page_id ): array {
	$sections = array();

	// 1. Original ACF nested repeater `faq`.
	$raw_orig = greendiz_field( 'faq', $page_id, array() );
	if ( empty( $raw_orig ) || ! is_array( $raw_orig ) ) {
		$raw_orig = greendiz_field( 'field_69c1ae9ae534e', $page_id, array() );
	}
	if ( is_array( $raw_orig ) && ! empty( $raw_orig ) ) {
		foreach ( $raw_orig as $idx => $sec ) {
			if ( ! is_array( $sec ) ) {
				continue;
			}
			$title     = trim( (string) ( $sec['vopros'] ?? ( $sec['field_69c1ae9b06b45'] ?? '' ) ) );
			$raw_items = isset( $sec['faq_list'] ) && is_array( $sec['faq_list'] )
				? $sec['faq_list']
				: ( isset( $sec['field_69c1ae9ae5384'] ) && is_array( $sec['field_69c1ae9ae5384'] ) ? $sec['field_69c1ae9ae5384'] : array() );
			$items     = array();
			foreach ( $raw_items as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$q = trim( (string) ( $row['vopros'] ?? ( $row['field_69c1ae9b091bf'] ?? '' ) ) );
				$a = (string) ( $row['otvet'] ?? ( $row['field_69c1ae9b091f7'] ?? '' ) );
				if ( '' !== $q ) {
					$items[] = array(
						'question' => $q,
						'answer'   => $a,
					);
				}
			}
			if ( '' !== $title && ! empty( $items ) ) {
				$sections[] = array(
					'title'       => $title,
					'description' => '',
					'slug'        => 'sec-' . ( $idx + 1 ),
					'items'       => $items,
				);
			}
		}
	}

	// 1b. Direct wp_postmeta fallback for nested `faq` repeater (if ACF group is inactive or template slug changed).
	if ( empty( $sections ) ) {
		$sec_count = (int) get_post_meta( $page_id, 'faq', true );
		if ( $sec_count > 0 ) {
			for ( $i = 0; $i < $sec_count; $i++ ) {
				$title      = trim( (string) get_post_meta( $page_id, 'faq_' . $i . '_vopros', true ) );
				$item_count = (int) get_post_meta( $page_id, 'faq_' . $i . '_faq_list', true );
				$items      = array();
				for ( $j = 0; $j < $item_count; $j++ ) {
					$q = trim( (string) get_post_meta( $page_id, 'faq_' . $i . '_faq_list_' . $j . '_vopros', true ) );
					$a = (string) get_post_meta( $page_id, 'faq_' . $i . '_faq_list_' . $j . '_otvet', true );
					if ( '' !== $q ) {
						$items[] = array(
							'question' => $q,
							'answer'   => greendiz_format_wysiwyg( $a ),
						);
					}
				}
				if ( '' !== $title && ! empty( $items ) ) {
					$sections[] = array(
						'title'       => $title,
						'description' => '',
						'slug'        => 'sec-' . ( $i + 1 ),
						'items'       => $items,
					);
				}
			}
		}
	}

	// 2. Fallback to `faq_sections` if populated under previous names.
	if ( empty( $sections ) ) {
		$raw_alt = greendiz_field( 'faq_sections', $page_id, array() );
		if ( is_array( $raw_alt ) ) {
			foreach ( $raw_alt as $idx => $sec ) {
				if ( ! is_array( $sec ) ) {
					continue;
				}
				$title     = trim( (string) ( $sec['title'] ?? '' ) );
				$desc      = trim( (string) ( $sec['description'] ?? '' ) );
				$slug      = ! empty( $sec['slug'] ) ? sanitize_key( (string) $sec['slug'] ) : 'sec-' . ( $idx + 1 );
				$raw_items = isset( $sec['items'] ) && is_array( $sec['items'] ) ? $sec['items'] : array();
				$items     = array();
				foreach ( $raw_items as $row ) {
					$q = trim( (string) ( $row['question'] ?? '' ) );
					$a = (string) ( $row['answer'] ?? '' );
					if ( '' !== $q ) {
						$items[] = array(
							'question' => $q,
							'answer'   => $a,
						);
					}
				}
				if ( '' !== $title && ! empty( $items ) ) {
					$sections[] = array(
						'title'       => $title,
						'description' => $desc,
						'slug'        => $slug,
						'items'       => $items,
					);
				}
			}
		}
	}

	return $sections;
}

/**
 * Retrieve normalized front-page FAQ items (original `faq` repeater -> `front_faq` -> FAQ page -> defaults).
 *
 * @param int $front_id Front page ID.
 * @return array<int, array{question: string, answer: string}>
 */
function greendiz_get_front_faq( int $front_id ): array {
	$items = array();

	// 1. Original homepage `faq` repeater (`vopros`, `otvet`).
	$orig = greendiz_field( 'faq', $front_id, array() );
	if ( is_array( $orig ) && ! empty( $orig ) ) {
		foreach ( $orig as $row ) {
			$q = trim( (string) ( $row['vopros'] ?? '' ) );
			$a = (string) ( $row['otvet'] ?? '' );
			if ( '' !== $q ) {
				$items[] = array(
					'question' => $q,
					'answer'   => $a,
				);
			}
		}
	}

	// 2. Fallback `front_faq` (`question`, `answer`).
	if ( empty( $items ) ) {
		$alt = greendiz_field( 'front_faq', $front_id, array() );
		if ( is_array( $alt ) ) {
			foreach ( $alt as $row ) {
				$q = trim( (string) ( $row['question'] ?? '' ) );
				$a = (string) ( $row['answer'] ?? '' );
				if ( '' !== $q ) {
					$items[] = array(
						'question' => $q,
						'answer'   => $a,
					);
				}
			}
		}
	}

	// 3. Fallback: first 5 questions from the FAQ page.
	if ( empty( $items ) ) {
		$faq_page_id = greendiz_get_page_id_by_template( 'page-faq.php' );
		if ( $faq_page_id ) {
			foreach ( greendiz_get_faq_sections( $faq_page_id ) as $sec ) {
				foreach ( $sec['items'] as $faq_item ) {
					$items[] = $faq_item;
					if ( count( $items ) >= 5 ) {
						break 2;
					}
				}
			}
		}
	}

	return $items;
}

/**
 * Format raw WYSIWYG HTML stored directly in wp_postmeta so paragraphs and shortcodes
 * render identically to ACF's formatted output.
 *
 * @param string $raw Raw meta HTML string.
 * @return string
 */
function greendiz_format_wysiwyg( string $raw ): string {
	$raw = trim( $raw );
	if ( '' === $raw ) {
		return '';
	}
	if ( has_filter( 'acf_the_content' ) ) {
		return (string) apply_filters( 'acf_the_content', $raw );
	}
	return wpautop( shortcode_unautop( do_shortcode( wptexturize( $raw ) ) ) );
}

/**
 * Extract HTML text blocks and FAQ pairs from the original `construktor` flexible content field
 * (plus fallback `post_faq`) used on blog posts and standard pages.
 *
 * Supports both formatted ACF arrays and direct `wp_postmeta` reads (`construktor_0_text`,
 * `construktor_1_voprosotvet_0_vopros`, etc.) so saved article content still renders even if
 * the ACF field group definition is inactive or has not been re-imported yet.
 *
 * @param int $post_id Post or Page ID.
 * @return array{html: string, faq: array<int, array{question: string, answer: string}>}
 */
function greendiz_get_construktor_parts( int $post_id ): array {
	$html_parts = array();
	$faq_items  = array();

	$blocks = greendiz_field( 'construktor', $post_id, array() );
	if ( empty( $blocks ) ) {
		$blocks = greendiz_field( 'field_6a9077fe02d6d', $post_id, array() );
	}

	if ( is_array( $blocks ) && ! empty( $blocks ) ) {
		foreach ( array_values( $blocks ) as $idx => $block ) {
			if ( is_array( $block ) ) {
				$layout = (string) ( $block['acf_fc_layout'] ?? '' );
				if ( 'faq' === $layout ) {
					$rows = $block['voprosotvet'] ?? ( $block['field_6a9078bbab856'] ?? array() );
					if ( is_array( $rows ) ) {
						foreach ( $rows as $row ) {
							if ( ! is_array( $row ) ) {
								continue;
							}
							$q = trim( (string) ( $row['vopros'] ?? ( $row['field_6a90783d02d71'] ?? '' ) ) );
							$a = (string) ( $row['otvet'] ?? ( $row['field_6a90785a02d72'] ?? '' ) );
							if ( '' !== $q ) {
								$faq_items[] = array(
									'question' => $q,
									'answer'   => $a,
								);
							}
						}
					}
				} else {
					$chunk = '';
					if ( ! empty( $block['text'] ) && is_string( $block['text'] ) ) {
						$chunk = $block['text'];
					} elseif ( ! empty( $block['field_6a90782002d6e'] ) && is_string( $block['field_6a90782002d6e'] ) ) {
						$chunk = $block['field_6a90782002d6e'];
					} else {
						foreach ( $block as $sub_key => $sub_val ) {
							if ( 'acf_fc_layout' !== $sub_key && is_string( $sub_val ) && '' !== trim( $sub_val ) ) {
								$chunk = $sub_val;
								break;
							}
						}
					}
					if ( '' !== trim( $chunk ) ) {
						$html_parts[] = $chunk;
					}
				}
			} elseif ( is_string( $block ) ) {
				// ACF returned raw unformatted flexible-content layout names (e.g. ['text', 'faq']).
				if ( 'text' === $block ) {
					$raw_text = (string) get_post_meta( $post_id, 'construktor_' . $idx . '_text', true );
					if ( '' !== trim( $raw_text ) ) {
						$html_parts[] = greendiz_format_wysiwyg( $raw_text );
					}
				} elseif ( 'faq' === $block ) {
					$faq_count = (int) get_post_meta( $post_id, 'construktor_' . $idx . '_voprosotvet', true );
					for ( $j = 0; $j < $faq_count; $j++ ) {
						$q = trim( (string) get_post_meta( $post_id, 'construktor_' . $idx . '_voprosotvet_' . $j . '_vopros', true ) );
						$a = (string) get_post_meta( $post_id, 'construktor_' . $idx . '_voprosotvet_' . $j . '_otvet', true );
						if ( '' !== $q ) {
							$faq_items[] = array(
								'question' => $q,
								'answer'   => greendiz_format_wysiwyg( $a ),
							);
						}
					}
				}
			}
		}
	}

	// Direct wp_postmeta fallback when ACF get_field() returned empty or inactive.
	if ( empty( $html_parts ) && empty( $faq_items ) ) {
		$raw_layouts = get_post_meta( $post_id, 'construktor', true );
		if ( is_string( $raw_layouts ) && '' !== $raw_layouts ) {
			$raw_layouts = maybe_unserialize( $raw_layouts );
		}

		if ( is_array( $raw_layouts ) && ! empty( $raw_layouts ) ) {
			foreach ( array_values( $raw_layouts ) as $idx => $layout_name ) {
				$layout_name = (string) $layout_name;
				if ( 'faq' === $layout_name ) {
					$faq_count = (int) get_post_meta( $post_id, 'construktor_' . $idx . '_voprosotvet', true );
					for ( $j = 0; $j < $faq_count; $j++ ) {
						$q = trim( (string) get_post_meta( $post_id, 'construktor_' . $idx . '_voprosotvet_' . $j . '_vopros', true ) );
						$a = (string) get_post_meta( $post_id, 'construktor_' . $idx . '_voprosotvet_' . $j . '_otvet', true );
						if ( '' !== $q ) {
							$faq_items[] = array(
								'question' => $q,
								'answer'   => greendiz_format_wysiwyg( $a ),
							);
						}
					}
				} else {
					$raw_text = (string) get_post_meta( $post_id, 'construktor_' . $idx . '_text', true );
					if ( '' !== trim( $raw_text ) ) {
						$html_parts[] = greendiz_format_wysiwyg( $raw_text );
					}
				}
			}
		} else {
			// Last-resort scan for construktor_{N}_text keys if parent meta row was cleared.
			$all_meta = get_post_meta( $post_id );
			if ( is_array( $all_meta ) ) {
				$indexed_texts = array();
				foreach ( $all_meta as $meta_key => $meta_vals ) {
					if ( preg_match( '/^construktor_(\d+)_text$/', (string) $meta_key, $m ) && ! empty( $meta_vals[0] ) ) {
						$indexed_texts[ (int) $m[1] ] = (string) $meta_vals[0];
					}
				}
				if ( ! empty( $indexed_texts ) ) {
					ksort( $indexed_texts, SORT_NUMERIC );
					foreach ( $indexed_texts as $raw_text ) {
						if ( '' !== trim( $raw_text ) ) {
							$html_parts[] = greendiz_format_wysiwyg( $raw_text );
						}
					}
				}
			}
		}
	}

	if ( empty( $faq_items ) ) {
		$legacy_faq = greendiz_field( 'post_faq', $post_id, array() );
		if ( is_array( $legacy_faq ) ) {
			foreach ( $legacy_faq as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$q = trim( (string) ( $row['question'] ?? '' ) );
				$a = (string) ( $row['answer'] ?? '' );
				if ( '' !== $q ) {
					$faq_items[] = array(
						'question' => $q,
						'answer'   => $a,
					);
				}
			}
		}
	}

	return array(
		'html' => implode( "\n", $html_parts ),
		'faq'  => $faq_items,
	);
}

/**
 * Read a flat ACF repeater reliably via ACF or direct wp_postmeta fallback
 * (works even if seeded meta exists before ACF JSON field groups are imported).
 *
 * @param string             $field_name Repeater field name.
 * @param int                $post_id    Post or page ID.
 * @param array<int, string> $sub_keys   Sub-field names to extract per row.
 * @return array<int, array<string, string>>
 */
function greendiz_get_repeater_rows( string $field_name, int $post_id, array $sub_keys ): array {
	$rows = array();
	$raw  = greendiz_field( $field_name, $post_id, array() );

	if ( is_array( $raw ) && ! empty( $raw ) ) {
		foreach ( $raw as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$normalized = array();
			$has_value  = false;
			foreach ( $sub_keys as $sub ) {
				$val                = trim( (string) ( $item[ $sub ] ?? '' ) );
				$normalized[ $sub ] = $val;
				if ( '' !== $val ) {
					$has_value = true;
				}
			}
			if ( $has_value ) {
				$rows[] = $normalized;
			}
		}
		if ( ! empty( $rows ) ) {
			return $rows;
		}
	}

	$count = (int) get_post_meta( $post_id, $field_name, true );
	if ( $count > 0 ) {
		for ( $i = 0; $i < $count; $i++ ) {
			$normalized = array();
			$has_value  = false;
			foreach ( $sub_keys as $sub ) {
				$val                = trim( (string) get_post_meta( $post_id, $field_name . '_' . $i . '_' . $sub, true ) );
				$normalized[ $sub ] = $val;
				if ( '' !== $val ) {
					$has_value = true;
				}
			}
			if ( $has_value ) {
				$rows[] = $normalized;
			}
		}
	}

	return $rows;
}

/**
 * Retrieve FAQ pairs for the Pricing page (`page-price.php`) for template rendering and FAQPage JSON-LD.
 *
 * @param int $page_id Pricing page ID.
 * @return array<int, array{question: string, answer: string}>
 */
function greendiz_get_price_faq( int $page_id ): array {
	$rows  = greendiz_get_repeater_rows( 'price_faq', $page_id, array( 'question', 'answer' ) );
	$items = array();
	foreach ( $rows as $row ) {
		if ( '' !== $row['question'] && '' !== $row['answer'] ) {
			$items[] = array(
				'question' => $row['question'],
				'answer'   => $row['answer'],
			);
		}
	}
	return $items;
}


function greendiz_contact_prompts( int $page_id ): array {
	$what_raw = (string) greendiz_field(
		'contact_what_to_write',
		$page_id,
		"Чем вы занимаетесь и кто ваши клиенты\nКакую задачу должен решать сайт — запись, заказы, заявки или презентация\nСсылку на текущий сайт или примеры, если они есть"
	);
	return array_values(
		array_filter(
			array_map( 'trim', preg_split( '/\r\n|\r|\n/', $what_raw ) ?: array() )
		)
	);
}
