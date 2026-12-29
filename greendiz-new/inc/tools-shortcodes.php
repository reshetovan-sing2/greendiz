<?php
/**
 * Modular Interactive Browser Tools Shortcodes (Zero-Backend, Zero-PII).
 *
 * Registers 5 shortcodes:
 *  - [gd_tool_brief]       — Генератор простого брифа на разработку сайта за 5 минут
 *  - [gd_tool_readiness]   — Диагностика готовности сайта к запуску или редизайну
 *  - [gd_tool_ai_checker]  — Чекер типичных проблем сайта из нейросети (Lovable, Bolt, v0)
 *  - [gd_tool_152fz]       — Чек-лист юридико-технической готовности сайта в РФ (152-ФЗ)
 *  - [gd_tool_roi]         — Калькулятор окупаемости сайта (новый сайт и редизайн «было / стало»)
 *
 * Assets (assets/css/tools.css and assets/js/tools.js) are enqueued STRICTLY on pages
 * that contain one of these shortcodes so the rest of the site loads zero extra bytes.
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registry of all 5 modular interactive tools.
 *
 * @return array<string, array{shortcode: string, data_attr: string, name: string, description: string, aria_label: string}>
 */
function greendiz_get_tools_registry(): array {
	return array(
		'brief'      => array(
			'shortcode'   => 'gd_tool_brief',
			'data_attr'   => 'brief',
			'name'        => 'Генератор простого брифа на разработку сайта за 5 минут',
			'description' => 'Соберите понятный бриф на создание или редизайн сайта за 5 минут без технических терминов. Работает локально в браузере, результат можно скопировать или скачать в TXT.',
			'aria_label'  => 'Интерактивный генератор брифа на разработку сайта',
		),
		'readiness'  => array(
			'shortcode'   => 'gd_tool_readiness',
			'data_attr'   => 'readiness',
			'name'        => 'Диагностика готовности сайта к запуску или редизайну',
			'description' => 'Пройдите 18 пунктов проверки за 5 минут: индекс готовности по 5 блокам и готовый список, что исправить до запуска рекламы или редизайна. Без регистрации.',
			'aria_label'  => 'Интерактивная диагностика готовности сайта',
		),
		'ai-checker' => array(
			'shortcode'   => 'gd_tool_ai_checker',
			'data_attr'   => 'ai-checker',
			'name'        => 'Чекер типичных проблем сайта, собранного в нейросети (Lovable, Bolt, v0)',
			'description' => 'Интерактивная проверка ИИ-сайта перед запуском в России: доступность без VPN, индексация SPA, формы заявок, безопасность базы Supabase и требования законов РФ.',
			'aria_label'  => 'Интерактивный чекер проблем сайта из нейросети',
		),
		'152fz'      => array(
			'shortcode'   => 'gd_tool_152fz',
			'data_attr'   => '152fz',
			'name'        => 'Чек-лист юридико-технической готовности сайта в РФ (152-ФЗ, cookies, реквизиты)',
			'description' => 'Отметьте, какие функции есть на вашем сайте, и получите персональный список технических проверок по 152-ФЗ, cookies, зарубежным скриптам и ст. 13.55 КоАП РФ. Без регистрации.',
			'aria_label'  => 'Интерактивный чек-лист готовности сайта по 152-ФЗ',
		),
		'roi'        => array(
			'shortcode'   => 'gd_tool_roi',
			'data_attr'   => 'roi',
			'name'        => 'Калькулятор окупаемости сайта: срок возврата инвестиций и прогноз на 12 месяцев',
			'description' => 'Рассчитайте срок окупаемости нового сайта или редизайна в режиме «было / стало» по трафику, конверсии, среднему чеку, марже и расходам. Работает локально в браузере без регистрации.',
			'aria_label'  => 'Интерактивный калькулятор окупаемости сайта',
		),
	);
}

/**
 * Resolve an existing published blog post URL by slug, falling back to canonical path.
 *
 * @param string $slug          Post slug.
 * @param string $fallback_path Fallback relative path if not yet published.
 * @return string
 */
function greendiz_tool_resolve_post_url( string $slug, string $fallback_path ): string {
	$post = get_page_by_path( $slug, OBJECT, 'post' );
	if ( $post instanceof WP_Post && 'publish' === $post->post_status ) {
		return (string) get_permalink( $post->ID );
	}
	return home_url( $fallback_path );
}

/**
 * Build runtime URL map injected before tools.js so internal links always match real WP permalinks.
 *
 * @return array<string, string>
 */
function greendiz_get_tools_runtime_config(): array {
	return array(
		'contactsUrl'      => greendiz_get_url( 'contacts' ),
		'portfolioUrl'     => greendiz_get_url( 'portfolio' ),
		'priceUrl'         => greendiz_get_url( 'price' ),
		'blogUrl'          => greendiz_get_url( 'blog' ),
		'redesignUrl'      => greendiz_tool_resolve_post_url(
			'redizajn-sajta-kogda-pora-menyat-i-kak-ne-poteryat-poziczii-v-seo',
			'/blog/dizajn/redizajn-sajta-kogda-pora-menyat-i-kak-ne-poteryat-poziczii-v-seo/'
		),
		'update2027Url'    => greendiz_tool_resolve_post_url(
			'chto-obnovit-na-sajte-v-yanvare-2027',
			'/blog/prodvizhenie/chto-obnovit-na-sajte-v-yanvare-2027/'
		),
		'siteReadyUrl'     => greendiz_tool_resolve_post_url(
			'sajt-gotov-chto-dalshe',
			'/blog/prodvizhenie/sajt-gotov-chto-dalshe/'
		),
		'aiVisibilityUrl'  => greendiz_tool_resolve_post_url(
			'pochemu-sajt-ot-nejroseti-ne-viden-v-poiske',
			'/blog/iskusstvennyj-intellekt-ai/pochemu-sajt-ot-nejroseti-ne-viden-v-poiske/'
		),
		'aiLeadsUrl'       => greendiz_tool_resolve_post_url(
			'sayt-na-ii-bez-zayavok',
			'/blog/iskusstvennyj-intellekt-ai/sayt-na-ii-bez-zayavok/'
		),
		'vibecodingUrl'    => greendiz_tool_resolve_post_url(
			'vajbkoding-vs-razrabotka-sajta-na-zakaz-v-2026',
			'/blog/razrabotka/vajbkoding-vs-razrabotka-sajta-na-zakaz-v-2026/'
		),
		'briefUrl'         => greendiz_tool_resolve_post_url(
			'brief-generator',
			'/blog/instrumenty/brief-generator/'
		),
	);
}

/**
 * Detect whether a given post contains one of the 5 Greendiz tool shortcodes.
 *
 * @param int $post_id Post ID.
 * @return array{key: string, shortcode: string, data_attr: string, name: string, description: string, aria_label: string}|null
 */
function greendiz_detect_post_tool( int $post_id ): ?array {
	if ( $post_id <= 0 ) {
		return null;
	}

	$content = (string) get_post_field( 'post_content', $post_id );
	if ( function_exists( 'greendiz_get_construktor_parts' ) ) {
		$ctor = greendiz_get_construktor_parts( $post_id );
		if ( '' !== trim( $ctor['html'] ) ) {
			$content .= "\n" . $ctor['html'];
		}
	}

	if ( '' === $content ) {
		return null;
	}

	foreach ( greendiz_get_tools_registry() as $key => $meta ) {
		if ( has_shortcode( $content, $meta['shortcode'] ) ) {
			return array_merge( array( 'key' => $key ), $meta );
		}
	}

	return null;
}

/**
 * Register tool CSS/JS assets and conditionally enqueue them in <head> when a singular post
 * already contains a tool shortcode (prevents FOUC while keeping all other pages untouched).
 */
function greendiz_register_tools_assets(): void {
	$css_path = GREENDIZ_DIR . '/assets/css/tools.css';
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : GREENDIZ_VERSION;

	wp_register_style(
		'greendiz-tools',
		GREENDIZ_URI . '/assets/css/tools.css',
		array( 'greendiz-main' ),
		$css_ver
	);

	$js_path = GREENDIZ_DIR . '/assets/js/tools.js';
	$js_ver  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : GREENDIZ_VERSION;

	wp_register_script(
		'greendiz-tools',
		GREENDIZ_URI . '/assets/js/tools.js',
		array(),
		$js_ver,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_singular( array( 'post', 'page' ) ) && null !== greendiz_detect_post_tool( get_queried_object_id() ) ) {
		greendiz_enqueue_tools_assets();
	}
}
add_action( 'wp_enqueue_scripts', 'greendiz_register_tools_assets', 20 );

/**
 * Enqueue tool style, script, and runtime URL config (idempotent).
 */
function greendiz_enqueue_tools_assets(): void {
	static $localized = false;

	wp_enqueue_style( 'greendiz-tools' );
	wp_enqueue_script( 'greendiz-tools' );

	if ( ! $localized ) {
		$localized = true;
		wp_add_inline_script(
			'greendiz-tools',
			'window.greendizToolsConfig = ' . wp_json_encode( greendiz_get_tools_runtime_config(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . ';',
			'before'
		);
	}
}

/**
 * Render a tool mount container and enqueue assets strictly when the shortcode is rendered.
 *
 * @param string $tool_key Registry key: 'brief', 'readiness', 'ai-checker', '152fz', or 'roi'.
 * @return string
 */
function greendiz_render_tool_shortcode( string $tool_key ): string {
	$registry = greendiz_get_tools_registry();
	if ( ! isset( $registry[ $tool_key ] ) ) {
		return '';
	}

	greendiz_enqueue_tools_assets();
	$meta = $registry[ $tool_key ];

	return sprintf(
		'<section id="tool-widget" class="gd-tool-mount ym-hide-content" data-gd-tool="%1$s" aria-label="%2$s"><noscript><p class="gd-noscript">Для работы интерактивного инструмента включите JavaScript в браузере. Все расчёты выполняются локально и не передаются на сервер.</p></noscript></section>',
		esc_attr( $meta['data_attr'] ),
		esc_attr( $meta['aria_label'] )
	);
}

/**
 * Register all 5 modular tool shortcodes on init.
 */
function greendiz_register_tool_shortcodes(): void {
	add_shortcode(
		'gd_tool_brief',
		static function (): string {
			return greendiz_render_tool_shortcode( 'brief' );
		}
	);
	add_shortcode(
		'gd_tool_readiness',
		static function (): string {
			return greendiz_render_tool_shortcode( 'readiness' );
		}
	);
	add_shortcode(
		'gd_tool_ai_checker',
		static function (): string {
			return greendiz_render_tool_shortcode( 'ai-checker' );
		}
	);
	add_shortcode(
		'gd_tool_152fz',
		static function (): string {
			return greendiz_render_tool_shortcode( '152fz' );
		}
	);
	add_shortcode(
		'gd_tool_roi',
		static function (): string {
			return greendiz_render_tool_shortcode( 'roi' );
		}
	);
}
add_action( 'init', 'greendiz_register_tool_shortcodes' );
