<?php
defined( 'ABSPATH' ) || exit;

function greendiz_card_seeds(): array {
	return array(
		'redexpress' => array(
			'summary'     => 'Покупка, примерка и возврат на примере пары кроссовок',
			'name'        => 'RedExpress',
			'title'       => 'Лендинг и презентация',
			'domain'      => 'redexpress.ru',
			'lead'        => 'Доставка для интернет-магазинов',
			'description' => 'Лендинг и презентация курьерской службы. На примере заказа двух пар кроссовок показываем, как работают примерка, оплата и возврат.',
		),
		'vdoh' => array(
			'summary'     => 'Дыхательные практики и дневник настроения',
			'name'        => 'Вдох',
			'title'       => 'Веб-приложение',
			'domain'      => 'vdoh-s-kotom.ru',
			'lead'        => 'Практики саморегуляции и дневник настроения',
			'description' => 'Практики саморегуляции: дыхательные упражнения, распознавание эмоций и дневник настроения.',
		),
		'yves-rocher' => array(
			'summary'     => 'Клуб Privée переходит из печатного каталога в онлайн',
			'name'        => 'Yves Rocher',
			'title'       => 'Лендинг и рассылки',
			'domain'      => 'yves-rocher.kz',
			'lead'        => 'Клуб привилегий Privée',
			'description' => 'Клуб привилегий Privée: промо-лендинг, серия email-рассылок и переход от печатных каталогов к онлайну.',
		),
		'vetreno' => array(
			'summary'     => 'Выбор домика и бронирование на Рыбинском море',
			'name'        => 'Ветрено',
			'title'       => 'Многостраничный сайт',
			'domain'      => 'vetreno.ru',
			'lead'        => 'Глэмпинг на берегу Рыбинского моря',
			'description' => 'Многостраничный сайт глэмпинга на берегу Рыбинского моря: выбор домиков, проверка свободных дат и обзор развлечений.',
		),
		'alpuzunkol' => array(
			'summary'     => 'Маршруты, учебные смены и жильё в альплагере',
			'name'        => 'Узункол',
			'title'       => 'Брендинг и сайт',
			'domain'      => 'alpuzunkol.ru',
			'lead'        => 'Альплагерь в горах Кавказа',
			'description' => 'Фирменный стиль и сайт альплагеря «Узункол» с маршрутами для туристов, учебными сменами для альпинистов и вариантами проживания.',
		),
		'paycards' => array(
			'summary'     => 'Сканирование карты для оплаты в приложении',
			'title'       => 'Интерфейс и лендинг',
			'lead'        => 'Оплата картой без ручного ввода реквизитов',
			'description' => 'Сканирование карты для оплаты в приложении, лендинг и презентация для партнёров.',
		),
		'payberry' => array(
			'summary'     => 'Оплата картой у двери покупателя',
			'title'       => 'Лендинг и приложение',
			'lead'        => 'Карманный терминал для курьера',
			'description' => 'Лендинг и интерфейс приёма оплаты картой при доставке заказа.',
		),
		'valuer' => array(
			'summary'     => 'Пересмотр кадастровой стоимости недвижимости',
			'title'       => 'Сайт и фирменный стиль',
			'lead'        => 'Как понять, стоит ли оспаривать оценку недвижимости',
			'description' => 'Сайт об оценке недвижимости и пересмотре кадастровой стоимости.',
		),
		'paymo' => array(
			'summary'     => 'Фирменный стиль сервиса интернет-платежей',
			'title'       => 'Брендинг и графика',
			'lead'        => 'От визитки до стенда на ECOM Expo',
			'name'        => 'PAYMO',
			'description' => 'Фирменный стиль и презентация PAYMO для интернет-магазинов, которые подключают приём платежей на сайте.',
		),
	);
}

function greendiz_case_template_for_slug( string $slug ): string {
	static $available = array();
	$templates = array( 'vdoh', 'vetreno', 'valuer', 'uzunkol', 'paymo', 'redexpress', 'yves-rocher', 'paycards', 'payberry', 'wallet-one' );
	$aliases   = array(
		'alpuzunkol'   => 'uzunkol',
		'my-valuer-ru' => 'valuer',
		'pay-cards'    => 'paycards',
		'pay-berry'    => 'payberry',
	);
	$slug = $aliases[ $slug ] ?? $slug;
	if ( ! in_array( $slug, $templates, true ) ) {
		return '';
	}
	// A partial deployment must fall back consistently in the editor, schema and HTML.
	if ( ! isset( $available[ $slug ] ) ) {
		$dir  = realpath( GREENDIZ_DIR . '/template-parts/cases' );
		$file = $dir ? realpath( $dir . '/case-' . $slug . '.php' ) : false;
		$available[ $slug ] = $file && str_starts_with( $file, $dir . DIRECTORY_SEPARATOR )
			&& is_file( $file ) && is_readable( $file )
			&& is_file( GREENDIZ_DIR . "/assets/css/cases/{$slug}.css" )
			&& is_readable( GREENDIZ_DIR . "/assets/css/cases/{$slug}.css" )
			&& is_file( GREENDIZ_DIR . "/assets/js/cases/{$slug}.js" )
			&& is_readable( GREENDIZ_DIR . "/assets/js/cases/{$slug}.js" );
	}
	return $available[ $slug ] ? $slug : '';
}

function greendiz_case_template( int $id ): string {
	$slug = greendiz_case_template_for_slug( (string) get_post_field( 'post_name', $id ) );
	if ( '' !== $slug ) {
		return $slug;
	}
	$tpl = (string) get_post_meta( $id, 'shablon_stranicy', true );
	if ( '' === $tpl ) {
		$tpl = (string) get_post_meta( $id, 'case_template', true );
		if ( 'custom' === $tpl ) {
			$tpl = (string) get_post_meta( $id, 'case_custom_slug', true );
		}
	}
	return greendiz_case_template_for_slug( $tpl );
}

function greendiz_card_slug( int $id ): string {
	$slug = greendiz_case_template( $id ) ?: (string) get_post_field( 'post_name', $id );
	return 'uzunkol' === $slug ? 'alpuzunkol' : $slug;
}

function greendiz_case_categories( int $id ): array {
	$terms = get_the_terms( $id, 'portfolio_category' );
	return is_array( $terms ) ? wp_list_pluck( $terms, 'name', 'slug' ) : array();
}

function greendiz_case_tags( int $id, string $class = 'case-tags' ): void {
	$categories = greendiz_case_categories( $id );
	if ( ! $categories ) {
		return;
	}
	echo '<div class="' . esc_attr( $class ) . '">';
	foreach ( $categories as $name ) {
		echo '<span>' . esc_html( $name ) . '</span>';
	}
	echo '</div>';
}

function greendiz_card_data( int $id ): array {
	$slug = greendiz_card_slug( $id );
	$data = greendiz_card_seeds()[ $slug ] ?? array();
	foreach ( array( 'title', 'domain', 'lead' ) as $key ) {
		$value = trim( (string) get_post_meta( $id, 'gd_card_' . $key, true ) );
		if ( '' !== $value ) {
			$data[ $key ] = $value;
		}
	}
	$data['id']   = $slug;
	$data['name'] = greendiz_first_non_empty( array(
		get_the_title( $id ),
		get_post_meta( $id, 'gd_card_name', true ),
		$data['name'] ?? '',
	) );
	$data['type'] = implode( ' · ', greendiz_case_categories( $id ) );
	$description = greendiz_first_non_empty( array(
		get_post_field( 'post_excerpt', $id, 'raw' ),
		get_post_meta( $id, 'gd_card_description', true ),
		get_post_meta( $id, 'case_card_description', true ),
		get_post_meta( $id, 'opisanie', true ),
		$data['description'] ?? '',
	) );
	$data['description'] = wp_strip_all_tags( strip_shortcodes( $description ), true );
	return $data;
}

function greendiz_portfolio_projects(): array {
	return get_posts(
		array(
			'post_type'      => 'portfolio',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC', 'ID' => 'DESC' ),
			'no_found_rows'  => true,
		)
	);
}

function greendiz_related_project_ids( int $current ): array {
	$ids   = array_map( 'intval', wp_list_pluck( greendiz_portfolio_projects(), 'ID' ) );
	$index = array_search( $current, $ids, true );
	if ( false !== $index ) {
		// Break ties in archive order, starting immediately after the current project.
		$ids = array_merge( array_slice( $ids, $index + 1 ), array_slice( $ids, 0, $index ) );
	}
	$terms  = greendiz_case_categories( $current );
	$scores = array();
	foreach ( $ids as $id ) {
		$scores[ $id ] = count( array_intersect_key( $terms, greendiz_case_categories( $id ) ) );
	}
	arsort( $scores, SORT_NUMERIC );
	return array_keys( $scores );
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

add_filter( 'acf/load_value/key=field_gd_home_projects', static function ( $value, $post_id ) {
	if ( is_numeric( $post_id ) && (int) $post_id === (int) get_option( 'page_on_front' )
		&& ! metadata_exists( 'post', (int) $post_id, 'gd_home_projects' ) ) {
		return greendiz_home_project_ids();
	}
	return $value;
}, 20, 2 );

// Keep the original ACF fields available to the universal template and to the field group editor.
add_filter( 'acf/prepare_field', static function ( $field ) {
	$legacy_keys = array(
		'field_6a620480f21ba',
		'field_6a6204d4f21bd',
		'field_gd_case_type',
		'field_6a6b411192a56',
		'field_gd_case_card_tint',
		'field_6a6204fef21be',
		'field_6a631825ad47e',
		'field_6a620561f21bf',
		'field_6a71b896b947b',
		'field_6a620666f21c0',
		'field_6a69ef2be3699',
		'field_6a69f51f597d2',
		'field_6a69f527597d3',
		'field_gd_case_result',
		'field_gd_case_screens',
		'field_6a71b8b6b947c',
		'field_6a6204a7f21bc',
		'field_6a652502d7432',
	);
	if ( ! is_array( $field ) || ! in_array( $field['key'] ?? '', $legacy_keys, true ) ) {
		return $field;
	}
	$id = acf_get_form_data( 'post_id' );
	if ( ! is_numeric( $id ) ) {
		$id = get_the_ID();
	}
	if ( ! $id || 'portfolio' !== get_post_type( $id ) ) {
		return $field;
	}
	// Keep the template tab and selector reachable when the choice was manual.
	if ( in_array( $field['key'], array( 'field_6a6204a7f21bc', 'field_6a652502d7432' ), true ) ) {
		if ( greendiz_case_template_for_slug( (string) get_post_field( 'post_name', $id ) ) ) {
			return false;
		}
		if ( 'field_6a652502d7432' === $field['key'] ) {
			$field['instructions'] = 'Для новой работы используйте универсальный шаблон. Индивидуальные шаблоны содержат тексты и графику конкретных проектов. Чтобы вернуться к своим полям, выберите default, сохраните запись и откройте её снова.';
		}
		return $field;
	}
	return greendiz_case_template( (int) $id ) ? false : $field;
} );
