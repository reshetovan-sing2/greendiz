<?php
defined( 'ABSPATH' ) || exit;

function greendiz_card_seeds(): array {
	return array(
		'redexpress' => array(
			'name'        => 'RedExpress',
			'title'       => 'Лендинг и презентация',
			'type'        => 'Лендинг',
			'domain'      => 'redexpress.ru',
			'lead'        => 'Доставка для интернет-магазинов',
			'description' => 'Лендинг и презентация курьерской службы. На примере заказа двух пар кроссовок показываем, как работают примерка, оплата и возврат.',
		),
		'vdoh' => array(
			'name'        => 'Вдох',
			'title'       => 'Веб-приложение',
			'type'        => 'Веб-приложение',
			'domain'      => 'vdoh-s-kotom.ru',
			'lead'        => 'Практики саморегуляции и дневник настроения',
			'description' => 'Практики саморегуляции: дыхательные упражнения, распознавание эмоций и дневник настроения.',
		),
		'yves-rocher' => array(
			'name'        => 'Yves Rocher',
			'title'       => 'Лендинг и рассылки',
			'type'        => 'Лендинг',
			'domain'      => 'yves-rocher.kz',
			'lead'        => 'Клуб привилегий Privée',
			'description' => 'Клуб привилегий Privée: промо-лендинг, серия email-рассылок и переход от печатных каталогов к онлайну.',
		),
		'vetreno' => array(
			'name'        => 'Ветрено',
			'title'       => 'Многостраничный сайт',
			'type'        => 'Сайт',
			'domain'      => 'vetreno.ru',
			'lead'        => 'Глэмпинг на берегу Рыбинского моря',
			'description' => 'Многостраничный сайт глэмпинга на берегу Рыбинского моря: выбор домиков, проверка свободных дат и обзор развлечений.',
		),
		'alpuzunkol' => array(
			'name'        => 'Узункол',
			'title'       => 'Брендинг и сайт',
			'type'        => 'Сайт',
			'domain'      => 'alpuzunkol.ru',
			'lead'        => 'Альплагерь в горах Кавказа',
			'description' => 'Фирменный стиль и сайт альплагеря «Узункол» с маршрутами для туристов, учебными сменами для альпинистов и вариантами проживания.',
		),
		'paymo' => array(
			'name'        => 'PAYMO',
			'type'        => 'Брендинг',
			'description' => 'Фирменный стиль и презентация PAYMO для интернет-магазинов, которые подключают приём платежей на сайте.',
		),
	);
}

function greendiz_card_slug( int $id ): string {
	$slug = (string) get_post_field( 'post_name', $id );
	return 'uzunkol' === $slug ? 'alpuzunkol' : $slug;
}

function greendiz_card_data( int $id ): array {
	$slug = greendiz_card_slug( $id );
	$data = get_option( 'gd_cards_imported_v1' ) ? array() : ( greendiz_card_seeds()[ $slug ] ?? array() );
	$data['id'] = $slug;
	foreach ( array( 'name', 'type', 'description', 'title', 'domain', 'lead' ) as $key ) {
		if ( metadata_exists( 'post', $id, 'gd_card_' . $key ) ) {
			$data[ $key ] = (string) get_post_meta( $id, 'gd_card_' . $key, true );
		}
	}
	if ( empty( $data['name'] ) ) {
		$data['name'] = get_the_title( $id );
	}
	if ( ! isset( $data['type'] ) ) {
		$terms = get_the_terms( $id, 'portfolio_category' );
		$data['type'] = trim( (string) get_post_meta( $id, 'case_type', true ) );
		if ( '' === $data['type'] && is_array( $terms ) && $terms ) {
			$data['type'] = $terms[0]->name;
		}
	}
	if ( ! isset( $data['description'] ) ) {
		$data['description'] = greendiz_first_non_empty(
			array(
				get_post_meta( $id, 'case_card_description', true ),
				get_post_meta( $id, 'opisanie', true ),
			)
		);
		if ( '' === $data['description'] ) {
			$data['description'] = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $id ) ), 24, '…' );
		}
	}
	$data['description'] = wp_strip_all_tags( $data['description'], true );
	return $data;
}

function greendiz_home_project_ids(): array {
	$front = (int) get_option( 'page_on_front' );
	$ids   = $front ? get_post_meta( $front, 'gd_home_projects', true ) : get_option( 'options_gd_home_projects', array() );
	$saved = $front ? metadata_exists( 'post', $front, 'gd_home_projects' ) : false !== get_option( 'options_gd_home_projects', false );
	if ( ! $saved ) {
		$ids = array();
		foreach ( array( 'vdoh', 'yves-rocher', 'vetreno', 'alpuzunkol' ) as $slug ) {
			$item = get_page_by_path( $slug, OBJECT, 'portfolio' );
			if ( ! $item && 'alpuzunkol' === $slug ) {
				$item = get_page_by_path( 'uzunkol', OBJECT, 'portfolio' );
			}
			if ( $item ) {
				$ids[] = $item->ID;
			}
		}
	}
	$ids = wp_parse_id_list( (array) $ids );
	return array_values( array_filter( $ids, static function ( $id ) {
		return $id && 'portfolio' === get_post_type( $id ) && 'publish' === get_post_status( $id );
	} ) );
}

add_action( 'acf/init', static function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$fields = array();
	foreach ( array(
		'name'        => 'Название на карточке',
		'type'        => 'Тип проекта (шильдик)',
		'description' => 'Описание на карточке',
		'cover'       => 'Обложка',
		'title'       => 'Заголовок превью',
		'domain'      => 'Домен в превью',
		'lead'        => 'Подзаголовок превью',
	) as $key => $label ) {
		$fields[] = array(
			'key'           => 'field_gd_card_' . $key,
			'name'          => 'gd_card_' . $key,
			'label'         => $label,
			'type'          => array( 'cover' => 'image', 'description' => 'textarea' )[ $key ] ?? 'text',
			'return_format' => 'id',
			'rows'          => 3,
			'preview_size'  => 'medium',
		);
	}
	acf_add_local_field_group( array(
		'key'      => 'group_gd_portfolio_card',
		'title'    => 'Карточка проекта',
		'fields'   => $fields,
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'portfolio' ) ) ),
	) );
	$front = (int) get_option( 'page_on_front' );
	acf_add_local_field_group( array(
		'key'      => 'group_gd_home_projects',
		'title'    => 'Проекты на главной',
		'location' => array( array( array(
			'param'    => $front ? 'page' : 'options_page',
			'operator' => '==',
			'value'    => $front ? (string) $front : 'greendiz-settings',
		) ) ),
		'fields'   => array( array(
			'key'           => 'field_gd_home_projects',
			'name'          => 'gd_home_projects',
			'label'         => 'Выбор и порядок проектов',
			'instructions'  => 'Добавьте проекты слева. Перетащите выбранные проекты справа в нужном порядке.',
			'type'          => 'relationship',
			'post_type'     => array( 'portfolio' ),
			'post_status'   => array( 'publish' ),
			'filters'       => array( 'search' ),
			'return_format' => 'id',
		) ),
	) );
}, 15 );

function greendiz_import_card_cover( int $id ): int {
	$slug = greendiz_card_slug( $id );
	if ( ! isset( greendiz_card_seeds()[ $slug ] ) ) {
		foreach ( array( 'card_img', 'case_card_image', '_thumbnail_id' ) as $key ) {
			$raw = get_post_meta( $id, $key, true );
			if ( ! $raw ) {
				continue;
			}
			$image = is_numeric( $raw ) ? (int) $raw : attachment_url_to_postid( greendiz_resolve_image_url( $raw, 'full' ) );
			if ( $image && wp_attachment_is_image( $image ) ) {
				return $image;
			}
		}
		return 0;
	}

	$filename = $slug . '-cover.webp';
	$path     = GREENDIZ_DIR . '/assets/images/' . $filename;
	if ( ! is_readable( $path ) ) {
		return 0;
	}
	$upload = wp_upload_bits( $filename, null, file_get_contents( $path ) );
	if ( $upload['error'] ) {
		return 0;
	}
	$image = wp_insert_attachment( array(
		'post_title'     => get_the_title( $id ) . ' — обложка',
		'post_mime_type' => 'image/webp',
		'post_status'    => 'inherit',
	), $upload['file'], $id, true );
	if ( is_wp_error( $image ) ) {
		wp_delete_file( $upload['file'] );
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $image, wp_generate_attachment_metadata( $image, $upload['file'] ) );
	return (int) $image;
}

add_action( 'admin_init', static function () {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || ! current_user_can( 'upload_files' )
		|| ! function_exists( 'update_field' ) || get_option( 'gd_cards_imported_v1' ) ) {
		return;
	}
	if ( get_transient( 'gd_card_import_lock' ) ) {
		return;
	}
	set_transient( 'gd_card_import_lock', 1, 5 * MINUTE_IN_SECONDS );
	$complete = true;
	$front    = (int) get_option( 'page_on_front' );
	if ( $front ? ! metadata_exists( 'post', $front, 'gd_home_projects' ) : false === get_option( 'options_gd_home_projects', false ) ) {
		$initial = greendiz_home_project_ids();
		if ( $initial && ! update_field( 'field_gd_home_projects', $initial, $front ?: 'option' ) ) {
			$complete = false;
		}
	}
	$ids = get_posts( array(
		'post_type'      => 'portfolio',
		'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
		'posts_per_page' => -1,
		'fields'         => 'ids',
	) );
	foreach ( $ids as $id ) {
		if ( ! current_user_can( 'edit_post', $id ) ) {
			continue;
		}
		$data = greendiz_card_data( $id );
		foreach ( array( 'name', 'type', 'description', 'title', 'domain', 'lead' ) as $key ) {
			if ( ! empty( $data[ $key ] ) && ! metadata_exists( 'post', $id, 'gd_card_' . $key ) ) {
				if ( ! update_field( 'field_gd_card_' . $key, wp_strip_all_tags( $data[ $key ] ), $id ) ) {
					$complete = false;
				}
			}
		}
		if ( ! metadata_exists( 'post', $id, 'gd_card_cover' ) ) {
			$image = greendiz_import_card_cover( $id );
			if ( $image ) {
				if ( ! update_field( 'field_gd_card_cover', $image, $id ) ) {
					$complete = false;
				}
			} elseif ( isset( greendiz_card_seeds()[ $data['id'] ] ) ) {
				$complete = false;
			}
		}
	}
	delete_transient( 'gd_card_import_lock' );
	if ( $complete && $ids ) {
		update_option( 'gd_cards_imported_v1', 1, false );
	}
} );
