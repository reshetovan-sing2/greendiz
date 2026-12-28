<?php
defined( 'ABSPATH' ) || exit;

// An explicitly empty ACF field must override all older sources.
function greendiz_get_case_review( int $case_id ): ?array {
	if ( metadata_exists( 'post', $case_id, 'otzyv_otzyv' ) ) {
		$prefix = 'otzyv_';
		$keys   = array( 'otzyv', 'fio', 'dolzhnost', 'foto' );
	} elseif ( metadata_exists( 'post', $case_id, 'case_review_text' ) ) {
		$prefix = 'case_review_';
		$keys   = array( 'text', 'author_name', 'author_role', 'author_photo' );
	} else {
		$slug = (string) get_post_field( 'post_name', $case_id );
		$aliases = array( 'my-valuer-ru' => 'valuer', 'uzunkol' => 'alpuzunkol' );
		return greendiz_legacy_reviews()[ $aliases[ $slug ] ?? $slug ] ?? null;
	}

	$text = trim( (string) get_post_meta( $case_id, $prefix . $keys[0], true ) );
	if ( '' === $text ) {
		return null;
	}
	return array(
		'text'        => $text,
		'author_name' => trim( (string) get_post_meta( $case_id, $prefix . $keys[1], true ) ),
		'author_role' => trim( (string) get_post_meta( $case_id, $prefix . $keys[2], true ) ),
		'photo_url'   => greendiz_resolve_image_url( get_post_meta( $case_id, $prefix . $keys[3], true ), 'greendiz-avatar' ),
	);
}

// Prefill the exported ACF group only until its first save. Never write on a page view.
add_filter( 'acf/load_value/key=field_6a6a8359ea259', static function ( $value, $post_id ) {
	if ( ! is_numeric( $post_id ) || 'portfolio' !== get_post_type( $post_id )
		|| metadata_exists( 'post', $post_id, 'otzyv_otzyv' ) ) {
		return $value;
	}
	$review = greendiz_get_case_review( (int) $post_id );
	if ( ! $review ) {
		return $value;
	}
	$value = (array) $value;
	$value['field_6a6a836dea25a'] = $review['text'];
	$value['field_6a6a837aea25b'] = $review['author_name'];
	$value['field_6a6a8383ea25c'] = $review['author_role'];
	$value['field_6a6a838dea25d'] = get_post_meta( $post_id, 'case_review_author_photo', true );
	return $value;
}, 20, 2 );

add_filter( 'acf/prepare_field/key=field_6a6a838dea25d', static function ( $field ) {
	$id = acf_get_form_data( 'post_id' );
	if ( is_array( $field ) && is_numeric( $id ) && empty( $field['value'] )
		&& ! metadata_exists( 'post', $id, 'otzyv_otzyv' ) ) {
		$review = greendiz_get_case_review( (int) $id );
		if ( ! empty( $review['photo_url'] ) ) {
			$field['instructions'] = 'Сейчас фото берётся из темы. Чтобы сохранить фото в отзыве, выберите его в медиатеке. С пустым полем отзыв сохранится без фотографии.';
		}
	}
	return $field;
} );

function greendiz_legacy_reviews(): array {
	$img = GREENDIZ_URI . '/assets/images';
	return array(
		'vetreno' => array(
			'text'        => 'Когда мы задумались о сайте, главной целью было показать масштаб нашего проекта и сделать путь гостя от выбора домика до бронирования максимально простым. У нас огромная территория в 23 гектара, множество вариантов проживания и десятки услуг — всё это нужно было упаковать в понятную и красивую структуру. Сайт получился живым, эстетичным и коммерчески эффективным.',
			'author_name' => 'Ксения Р.',
			'author_role' => 'Управляющая компанией',
			'photo_url'   => $img . '/review-ksenia.webp',
		),
		'yves-rocher' => array(
			'text'        => 'Перед нами стояла задача связать онлайн-скидки и наши традиционные печатные каталоги в единую визуальную экосистему. За 2 года мы успешно выпустили 8 каталогов, запустили удобный хаб промокодов на сайте. Дизайнер прекрасно чувствует гайдлайны крупного международного бренда, соблюдает дедлайны и одинаково круто работает как со сложной веб-версткой, так и с допечатной подготовкой полиграфии.',
			'author_name' => 'Анна Ч.',
			'author_role' => 'Маркетинг-директор',
			'photo_url'   => $img . '/review-anna.webp',
		),
		'alpuzunkol' => array(
			'text'        => 'Старый сайт морально устарел, но не было четкого понимания, каким должен быть новый. Настя полностью взяла на себя инициативу, задала много вопросов, сама сформировала структуру, написала тексты и даже сама фотографировала горы и территорию альплагеря. Все технические моменты решались без моего участия, а там, где оно требовалось, помогала и подсказывала. Результатом доволен!',
			'author_name' => 'Башир Х.',
			'author_role' => 'Маркетинг-директор',
			'photo_url'   => $img . '/cases/uzunkol/bashir.jpg',
		),
		'valuer' => array(
			'text'        => 'Удалось сделать сложную юридическую тему понятной для каждого. Сайт выглядит профессионально, строго, но дружелюбно. Главным козырем на страницах стала инфографика со статистикой Росреестра — это сразу снимает вопросы о целесообразности работы. Разделение форм на быструю и подробную анкету помогло охватить абсолютно всех клиентов, а блок FAQ закрывает возражения еще до первого контакта. Получил отличный готовый инструмент для продаж.',
			'author_name' => 'Константин Г.',
			'author_role' => 'Индивидуальный предприниматель',
			'photo_url'   => $img . '/review-konstantin.jpg',
		),
	);
}
