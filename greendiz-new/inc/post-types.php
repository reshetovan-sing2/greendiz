<?php
/**
 * Custom Post Types, Taxonomies & ACF Options Page.
 *
 * Preserves the exact /portfolio/ archive and /portfolio/{slug}/ permalink
 * structure from the live site so zero URLs break during theme migration.
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register Portfolio CPT and Portfolio Category taxonomy.
 */
function greendiz_register_post_types(): void {
	if ( ! post_type_exists( 'portfolio' ) ) {
		register_post_type(
			'portfolio',
			array(
				'labels'             => array(
					'name'               => 'Портфолио',
					'singular_name'      => 'Кейс',
					'menu_name'          => 'Портфолио',
					'all_items'          => 'Все кейсы',
					'add_new'            => 'Добавить кейс',
					'add_new_item'       => 'Добавить новый кейс',
					'edit_item'          => 'Редактировать кейс',
					'new_item'           => 'Новый кейс',
					'view_item'          => 'Посмотреть кейс',
					'search_items'       => 'Поиск кейсов',
					'not_found'          => 'Кейсы не найдены',
					'not_found_in_trash' => 'В корзине кейсов нет',
					'archives'           => 'Портфолио',
				),
				'public'             => true,
				'publicly_queryable' => true,
				'show_ui'            => true,
				'show_in_menu'       => true,
				'show_in_nav_menus'  => true,
				'show_in_rest'       => true,
				'has_archive'        => 'portfolio',
				'hierarchical'       => false,
				'menu_position'      => 5,
				'menu_icon'          => 'dashicons-screenoptions',
				'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'page-attributes' ),
				'rewrite'            => array(
					'slug'       => 'portfolio',
					'with_front' => false,
					'feeds'      => false,
					'pages'      => true,
				),
				'query_var'          => 'portfolio',
				'can_export'         => true,
			)
		);
	}

	if ( ! taxonomy_exists( 'portfolio_category' ) ) {
		register_taxonomy(
			'portfolio_category',
			array( 'portfolio' ),
			array(
				'labels'            => array(
					'name'          => 'Категории портфолио',
					'singular_name' => 'Категория портфолио',
					'search_items'  => 'Поиск категорий',
					'all_items'     => 'Все категории',
					'edit_item'     => 'Редактировать категорию',
					'add_new_item'  => 'Добавить категорию',
					'menu_name'     => 'Категории',
				),
				'public'            => true,
				'hierarchical'      => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array(
					'slug'       => 'portfolio-category',
					'with_front' => false,
				),
			)
		);
	}
}
add_action( 'init', 'greendiz_register_post_types', 10 );

/**
 * Register ACF Pro Options Page for site-wide Contacts, Legal docs, and SEO/GEO profile.
 */
function greendiz_register_acf_options(): void {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title' => 'Настройки сайта и контакты',
			'menu_title' => 'Контакты и настройки',
			'menu_slug'  => 'greendiz-settings',
			'capability' => 'edit_pages',
			'redirect'   => false,
			'icon_url'   => 'dashicons-admin-generic',
			'position'   => 25,
		)
	);
}
add_action( 'acf/init', 'greendiz_register_acf_options' );

/**
 * Flush GEO /llms.txt transient cache whenever posts or ACF options are saved.
 */
function greendiz_clear_llms_cache(): void {
	delete_transient( 'greendiz_llms_txt_v1' );
}
add_action( 'save_post', 'greendiz_clear_llms_cache' );
add_action( 'acf/save_post', 'greendiz_clear_llms_cache' );
