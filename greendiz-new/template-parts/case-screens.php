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
  <div class="paymo-booklet" data-label="Буклет" data-caption="В буклете PAYMO.Air я представила платформу и показала, как покупатель выбирает способ оплаты в интернет-магазине." hidden>
   <div><?php $image( 'cases/paymo/air-2-3', 'Возможности платёжной платформы PAYMO', 2480, 874 ); ?></div>
   <div><?php $image( 'cases/paymo/air-6-7', 'Разворот буклета с платёжными страницами', 2480, 874 ); ?></div>
  </div>
  <div class="paymo-expo" data-label="Стенд" data-caption="Для ECOM Expo увеличила кассовый чек до высоты стенда. Вместо списка покупок на нём напечатаны услуги PAYMO." hidden>
   <?php $image( 'cases/paymo/expo', 'Выставочный стенд PAYMO с кассовым чеком', 2400, 1098 ); ?>
  </div>
 </div>
<?php endif; ?>
<?php if ( in_array( 'payberry', $slugs, true ) ) : ?>
 <div class="berry-preview" data-scene="payberry" hidden>
  <div class="berry-bouquet" data-label="Заказ" data-caption="Курьер привёз тюльпаны. Вместе с упаковкой и доставкой вышло 1 250 ₽. Как принять оплату у двери?">
   <?php $image( 'cases/payberry/flowers', '', 1983, 793 ); ?>
   <?php $image( 'cases/payberry/phone0', 'Заказ № 009 в приложении PayBerry на 1 250 ₽', 700, 1396 ); ?>
  </div>
  <button type="button" class="berry-payment" data-label="Оплата" data-caption="На лендинге можно попробовать терминал в работе. Нажмите на карту, чтобы оплатить букет в демоверсии." aria-pressed="false" hidden>
   <span class="berry-device">
    <img data-preview-src="<?php echo esc_url( GREENDIZ_URI . '/assets/images/cases/payberry/card.svg' ); ?>" alt="" width="1026" height="648" decoding="async">
    <?php $image( 'cases/payberry/reader', '', 663, 973 ); ?>
    <?php $image( 'cases/payberry/paid', '', 663, 973, 'berry-paid' ); ?>
   </span>
   <span class="berry-action"><span>Вставить карту</span><span>Вернуть карту</span></span>
  </button>
  <div class="berry-report" data-label="Отчёт" data-caption="В отчёте видны выручка, число продаж и средний чек за смену. Открыв операцию, можно проверить статус оплаты и состав заказа." hidden>
   <?php $image( 'cases/payberry/sales', 'Отчёт магазина за день с девятью продажами', 1958, 1365 ); ?>
   <?php $image( 'cases/payberry/opened-small', 'Оплаченный заказ № 009 с букетом, упаковкой и доставкой', 848, 1421 ); ?>
  </div>
 </div>
<?php endif; ?>
<?php if ( in_array( 'valuer', $slugs, true ) ) : ?>
 <div class="valuer-scene" data-scene="valuer" hidden>
  <div class="valuer-site" data-label="Сайт" data-caption="С главной страницы можно выбрать услугу и сразу оставить заявку на бесплатный расчёт.">
   <div><?php $image( 'cases/valuer/main_desc', 'Главная страница «Мой оценщик»', 937, 3928 ); ?></div>
   <?php $image( 'cases/valuer/img_0', 'Главная на телефоне', 567, 1159 ); ?>
  </div>
  <div class="valuer-phones" data-label="Данные" data-caption="Два графика показывают, насколько снижалась стоимость и как часто решение принимали в пользу собственника." hidden>
   <?php $image( 'cases/valuer/img_3', 'Снижение кадастровой стоимости по годам', 567, 1159 ); ?>
   <?php $image( 'cases/valuer/img_4', 'Решения в пользу собственников по годам', 567, 1159 ); ?>
  </div>
  <div class="valuer-phones" data-label="Этапы" data-caption="Собственник выбирает услугу в меню и видит шесть этапов работы со сроками для каждого шага." hidden>
   <?php $image( 'cases/valuer/img_2', 'Меню услуг оценщика', 567, 1159 ); ?>
   <?php $image( 'cases/valuer/img_1', 'Шесть этапов работы оценщика', 567, 1159 ); ?>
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
