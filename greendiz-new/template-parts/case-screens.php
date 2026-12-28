<?php
/** Additional scenes for the shared preview. Only the active slide receives src. */
defined( 'ABSPATH' ) || exit;

$slugs = $args['slugs'];
$image = static function ( string $path, string $alt, int $width, int $height, string $class = '' ): void {
	printf(
		'<img class="%s" data-preview-src="%s" alt="%s" width="%d" height="%d" decoding="async">',
		esc_attr( $class ),
		esc_url( GREENDIZ_URI . '/assets/images/' . $path . '.webp' ),
		esc_attr( $alt ),
		$width,
		$height
	);
};
?>
<?php if ( in_array( 'paycards', $slugs, true ) ) : ?>
 <div class="screen-deck" data-scene="paycards" hidden>
  <button type="button" class="screen-scan" data-label="Сканер" data-caption="Нажмите на телефон, чтобы отсканировать тестовую карту. Камера не понадобится." aria-label="Сканировать тестовую карту" aria-pressed="false">
   <?php $image( 'cases/paycards/screen-1', 'Карта в рамке сканера', 648, 1323 ); ?>
   <?php $image( 'cases/paycards/screen-2', 'Проверка распознанных реквизитов', 648, 1323, 'scan-result' ); ?>
   <span class="scan-line"></span>
  </button>
  <div data-label="Лендинг" data-caption="На первом экране лендинга показала, как вместо ввода шестнадцати цифр покупатель наводит камеру на карту." hidden>
   <?php $image( 'cases/paycards/desktop', 'Лендинг Pay.Cards', 1920, 1080 ); ?>
  </div>
  <div data-label="Слайды" data-caption="Для банков и разработчиков разложила оплату по шагам. На этом слайде видно, как камера считывает данные карты." hidden>
   <?php $image( 'cases/paycards/slide-1', 'Слайд о распознавании карты', 1920, 1080 ); ?>
  </div>
 </div>
<?php endif; ?>
<?php if ( in_array( 'paymo', $slugs, true ) ) : ?>
 <div class="screen-deck" data-scene="paymo" hidden>
  <button type="button" class="screen-insert" data-label="Визитка" data-caption="Для небольшого тиража придумала визитку с вкладышем. Нажмите на визитку и посмотрите, как растёт график." aria-label="Выдвинуть вкладыш визитки" aria-pressed="false">
   <?php $image( 'cases/paymo/insert', '', 771, 424, 'insert' ); ?>
   <span></span>
   <?php $image( 'cases/paymo/sleeve', 'Обложка визитки PAYMO', 780, 432, 'sleeve' ); ?>
  </button>
  <div data-label="Буклет" data-caption="В буклете PAYMO.Air показала, что увидит покупатель, когда перейдёт из интернет-магазина к оплате." hidden>
   <?php $image( 'cases/paymo/air-6-7', 'Разворот буклета с платёжными страницами', 2480, 874 ); ?>
  </div>
  <div data-label="Стенд" data-caption="Для ECOM Expo увеличила кассовый чек до высоты стенда. Вместо списка покупок на нём напечатаны услуги PAYMO." hidden>
   <?php $image( 'cases/paymo/expo', 'Выставочный стенд PAYMO с кассовым чеком', 2400, 1098 ); ?>
  </div>
 </div>
<?php endif; ?>
<?php if ( in_array( 'payberry', $slugs, true ) ) : ?>
 <div class="screen-deck" data-scene="payberry" hidden>
  <div data-label="Заказ" data-caption="Продавец собирает заказ на телефоне. Он может добавить упаковку и доставку, а рядом с кнопкой оплаты сразу видит итоговую сумму.">
   <?php $image( 'cases/payberry/phone0', 'Состав заказа в приложении PayBerry', 700, 1396 ); ?>
  </div>
  <div data-label="Подпись" data-caption="Теперь телефон переходит покупателю. На экране остались только данные его заказа и поле для подписи." hidden>
   <?php $image( 'cases/payberry/phone1', 'Подпись покупателя', 700, 1396 ); ?>
  </div>
  <div data-label="Чек" data-caption="После оплаты покупатель выбирает, как получить чек. Для этого продавцу не нужен переносной принтер." hidden>
   <?php $image( 'cases/payberry/phone2', 'Способы отправки чека', 700, 1396 ); ?>
  </div>
 </div>
<?php endif; ?>
<?php if ( in_array( 'valuer', $slugs, true ) ) : ?>
 <div class="screen-deck" data-scene="valuer" hidden>
  <div class="screen-pair" data-label="Сайт" data-caption="На главной собственник выбирает услугу и может сразу подать заявку. Рядом с первым экраном показана мобильная версия.">
   <?php $image( 'valuer/main_desc', 'Главная страница «Мой оценщик»', 937, 3928 ); ?>
   <?php $image( 'valuer/img_0', 'Главная на телефоне', 567, 1159 ); ?>
  </div>
  <div data-label="Данные" data-caption="Насколько может снизиться кадастровая стоимость? Чтобы собственник мог сравнить результаты за несколько лет, собрала статистику Росреестра на одном графике." hidden>
   <?php $image( 'valuer/reduction', 'Снижение кадастровой стоимости по годам', 824, 340 ); ?>
  </div>
  <div data-label="Этапы" data-caption="На телефоне шесть этапов работы идут сверху вниз. Рядом с каждым шагом указан срок." hidden>
   <?php $image( 'valuer/img_1', 'Этапы работы оценщика на телефоне', 567, 1159, 'screen-phone' ); ?>
  </div>
 </div>
<?php endif; ?>
<?php
// Cases without a bespoke template can use the existing ACF screens or their thumbnail.
foreach ( array_diff( $slugs, array_keys( greendiz_card_seeds() ) ) as $case_id => $slug ) :
	$screens = greendiz_field( 'case_screens', (int) $case_id, array() );
	$slides  = array();
	foreach ( (array) $screens as $screen ) {
		$url = greendiz_resolve_image_url( $screen['image'] ?? null );
		if ( $url ) {
			$slides[] = array(
				'url'     => $url,
				'label'   => ! empty( $screen['label'] ) ? $screen['label'] : 'Экран ' . ( count( $slides ) + 1 ),
				'caption' => wp_strip_all_tags( $screen['caption'] ?? '' ),
			);
		}
	}
	if ( ! $slides ) {
		$cover = greendiz_get_case_cover( (int) $case_id );
		if ( ! $cover['url'] ) {
			continue;
		}
		$slides[] = array( 'url' => $cover['url'], 'label' => get_the_title( $case_id ), 'caption' => '' );
	}
	?>
 <div class="screen-deck" data-scene="<?php echo esc_attr( $slug ); ?>" hidden>
  <?php foreach ( $slides as $slide ) : ?>
   <div data-label="<?php echo esc_attr( $slide['label'] ); ?>" data-caption="<?php echo esc_attr( $slide['caption'] ); ?>" hidden>
    <img data-preview-src="<?php echo esc_url( $slide['url'] ); ?>" alt="<?php echo esc_attr( $slide['label'] ); ?>" decoding="async">
   </div>
  <?php endforeach; ?>
 </div>
<?php endforeach; ?>
