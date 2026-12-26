<?php
/**
 * Case Study Template: Ветрено (глэмпинг на берегу Рыбинского моря).
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

$case_id        = isset( $case_id ) ? (int) $case_id : get_the_ID();
$vetreno_images = GREENDIZ_URI . '/assets/images/cases/vetreno/';
$theme_images   = GREENDIZ_URI . '/assets/images/';
$vetreno_url    = 'https://vetrenocamp.ru';

/**
 * Слайдер «Лето / Зима + живые баннеры акций».
 * Чтобы заменить сезонные кадры на новые (например, с vetrenocamp.ru/ny2027/),
 * достаточно обновить два пути `summer_img` и `winter_img` ниже.
 */
$vetreno_season = array(
	'summer_img'   => $theme_images . 'vetreno-cover.webp',
	'summer_alt'   => 'Летняя версия сайта «Ветрено» — глэмпинг на берегу Рыбинского моря',
	'summer_badge' => 'Лето · Май–Сентябрь',
	'summer_promo' => 'Семейный лагерь, сапы и навигация метеора',
	'summer_title' => 'Лето на первой линии Рыбинского моря',
	'summer_note'  => 'Пляж, сафари-тенты, прокат каяков и простор 23 га',
	'winter_img'   => $theme_images . 'vetreno-sphere.webp',
	'winter_alt'   => 'Зимняя версия сайта «Ветрено» — всесезонные сферы с камином и акцией',
	'winter_badge' => 'Зима · 31 дек – 10 янв',
	'winter_promo' => 'Новогодний заезд: −50% на ночь с 30 декабря и ранний заезд',
	'winter_title' => 'Зимний берег, камин и купель фурако',
	'winter_note'  => 'Всесезонные сферы с панорамным видом и зимняя программа',
);

$related_ids = get_posts(
	array(
		'post_type'      => 'portfolio',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'post__not_in'   => array( $case_id ),
		'fields'         => 'ids',
		'no_found_rows'  => true,
	)
);
?>
<main class="vetreno-case">
	<!-- 1. HERO -->
	<section class="wrap vetreno-hero" aria-labelledby="case-title">
		<div class="case-crumb">
			<a class="case-back" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>">
				<svg aria-hidden="true"><use href="#chevron"/></svg>
				<span>Все проекты</span>
			</a>
			<div class="case-crumb-meta">
				<span class="case-type">Многостраничник</span>
				<span class="case-type">Бронирование</span>
			</div>
		</div>

		<div class="vetreno-hero-grid">
			<div class="vetreno-hero-copy">
				<img class="vetreno-logo" src="<?php echo esc_url( $vetreno_images . 'logo.svg' ); ?>" alt="Логотип природного комплекса «Ветрено»" width="160" height="44" decoding="async">
				<h1 id="case-title">Ветрено</h1>
				<p class="vetreno-subtitle">глэмпинг на берегу Рыбинского моря</p>
				<p class="vetreno-lead">
					Многостраничный сайт для всесезонного природного комплекса на 23 гектарах: понятная структура проживания,
					допродажа бани, проката и событий и короткий путь гостя до онлайн-бронирования — с возможностью самостоятельно обновлять сезонные фото и акции.
				</p>
				<div class="vetreno-hero-actions">
					<a class="pill" href="#task">Смотреть разбор</a>
					<a class="section-link" href="<?php echo esc_url( $vetreno_url ); ?>" target="_blank" rel="noopener noreferrer">
						<span>vetrenocamp.ru</span>
						<svg aria-hidden="true"><use href="#diagonal"/></svg>
					</a>
				</div>
			</div>

			<!-- Интерактив 1: Переключатель Десктоп / Смартфон -->
			<div class="vetreno-device-stage">
				<div class="vetreno-device-bar">
					<span class="vetreno-kicker">Главная страница</span>
					<div class="vetreno-segmented" role="tablist" aria-label="Формат предпросмотра главной">
						<button type="button" role="tab" class="vetreno-seg-btn is-active" data-device="desktop" aria-selected="true">Десктоп</button>
						<button type="button" role="tab" class="vetreno-seg-btn" data-device="mobile" aria-selected="false">Смартфон</button>
					</div>
				</div>

				<figure class="vetreno-device-frame is-desktop" data-device-panel="desktop">
					<div class="vetreno-browser-chrome" aria-hidden="true">
						<span></span><span></span><span></span>
						<span class="vetreno-browser-url">vetrenocamp.ru</span>
					</div>
					<img
						src="<?php echo esc_url( $vetreno_images . 'main_desc.webp' ); ?>"
						alt="Десктопная версия главной страницы «Ветрено»"
						data-viewer-caption="Главная страница «Ветрено» — десктопная версия"
						fetchpriority="high"
						decoding="async"
					>
				</figure>

				<figure class="vetreno-device-frame is-mobile" data-device-panel="mobile" hidden>
					<div class="vetreno-phone-notch" aria-hidden="true"></div>
					<img
						src="<?php echo esc_url( $vetreno_images . 'main_mob.webp' ); ?>"
						alt="Мобильная версия главной страницы «Ветрено»"
						data-viewer-caption="Главная страница «Ветрено» — мобильная версия"
						loading="lazy"
						decoding="async"
					>
				</figure>
			</div>
		</div>

		<dl class="vetreno-facts">
			<div>
				<dt>Что сделано</dt>
				<dd>UX-архитектура, дизайн, адаптивная вёрстка и интеграция с WordPress</dd>
			</div>
			<div>
				<dt>Формат</dt>
				<dd>Многостраничный сайт природного комплекса</dd>
			</div>
			<div>
				<dt>Ключевая интеграция</dt>
				<dd>Онлайн-бронирование и самостоятельное управление акциями в CMS</dd>
			</div>
			<div>
				<dt>Проект в сети</dt>
				<dd>
					<a href="<?php echo esc_url( $vetreno_url ); ?>" target="_blank" rel="noopener noreferrer">
						vetrenocamp.ru
						<svg aria-hidden="true"><use href="#diagonal"/></svg>
					</a>
				</dd>
			</div>
		</dl>
	</section>

	<!-- 2. ЗАДАЧА И МАСШТАБ -->
	<section class="section wrap vetreno-task" id="task" aria-labelledby="task-title">
		<div class="vetreno-task-grid">
			<div class="vetreno-task-head">
				<span class="vetreno-kicker">Задача</span>
				<h2 id="task-title">Упаковать 23 гектара и десятки услуг в короткий путь до брони</h2>
			</div>
			<div class="vetreno-task-body">
				<p>
					Природный комплекс «Ветрено» расположен на слиянии реки Сить и Рыбинского водохранилища. Здесь одновременно работают
					панорамные сферы и лоджи, коттеджи, сафари-тенты, кемпинг и стоянки для автодомов, а рядом — банный комплекс с купелью фурако,
					кафе WindPoint, прокат инвентаря, семейный лагерь и круглогодичные фестивали.
				</p>
				<p>
					Без ясной архитектуры такой объём предложений перегружает гостя. Задача была двойной: передать масштаб и атмосферу места с первого экрана
					и развести сценарии так, чтобы каждый гость за пару кликов находил свой формат отдыха и переходил к прямому бронированию.
				</p>
				<ul class="vetreno-metrics" aria-label="Масштаб проекта в цифрах">
					<li>
						<strong>23 га</strong>
						<span>территория на берегу Рыбинского моря</span>
					</li>
					<li>
						<strong>5</strong>
						<span>форматов проживания: от палаток до VIP-сфер</span>
					</li>
					<li>
						<strong>4 сезона</strong>
						<span>живая смена фото и баннеров акций</span>
					</li>
					<li>
						<strong>3 клика</strong>
						<span>короткий путь гостя до бронирования</span>
					</li>
				</ul>
			</div>
		</div>
	</section>

	<!-- 3. ИНТЕРАКТИВ 2: ВСЕСЕЗОННОСТЬ И ЖИВЫЕ АКЦИИ -->
	<section class="section wrap vetreno-season" id="season" aria-labelledby="season-title">
		<div class="vetreno-block-head">
			<div>
				<span class="vetreno-kicker">Всесезонность и управление акциями</span>
				<h2 id="season-title">Один сайт — разные сезоны и живые спецпредложения</h2>
				<p class="vetreno-block-lead">
					Потяните шторку: команда «Ветрено» сама меняет сезонные фотографии и плашки акций в WordPress под лето, зиму и праздники —
					сайт остаётся актуальным круглый год без участия разработчика.
				</p>
			</div>
			<div class="vetreno-segmented" role="group" aria-label="Быстрый выбор сезона">
				<button type="button" class="vetreno-seg-btn" data-season-pos="92">Лето</button>
				<button type="button" class="vetreno-seg-btn is-active" data-season-pos="50">50 / 50</button>
				<button type="button" class="vetreno-seg-btn" data-season-pos="8">Зима</button>
			</div>
		</div>

		<div class="vetreno-compare" id="vetreno-season-compare" style="--pos: 50%;">
			<!-- Зимний слой (базовый, справа) -->
			<div class="vetreno-compare-layer is-winter">
				<img src="<?php echo esc_url( $vetreno_season['winter_img'] ); ?>" alt="<?php echo esc_attr( $vetreno_season['winter_alt'] ); ?>" loading="lazy" decoding="async">
				<div class="vetreno-compare-overlay is-right">
					<div class="vetreno-promo-pill is-winter">
						<strong><?php echo esc_html( $vetreno_season['winter_badge'] ); ?></strong>
						<span><?php echo esc_html( $vetreno_season['winter_promo'] ); ?></span>
					</div>
					<div class="vetreno-compare-caption">
						<h3><?php echo esc_html( $vetreno_season['winter_title'] ); ?></h3>
						<p><?php echo esc_html( $vetreno_season['winter_note'] ); ?></p>
					</div>
				</div>
			</div>

			<!-- Летний слой (верхний, слева) -->
			<div class="vetreno-compare-layer is-summer">
				<img src="<?php echo esc_url( $vetreno_season['summer_img'] ); ?>" alt="<?php echo esc_attr( $vetreno_season['summer_alt'] ); ?>" loading="lazy" decoding="async">
				<div class="vetreno-compare-overlay is-left">
					<div class="vetreno-promo-pill is-summer">
						<strong><?php echo esc_html( $vetreno_season['summer_badge'] ); ?></strong>
						<span><?php echo esc_html( $vetreno_season['summer_promo'] ); ?></span>
					</div>
					<div class="vetreno-compare-caption">
						<h3><?php echo esc_html( $vetreno_season['summer_title'] ); ?></h3>
						<p><?php echo esc_html( $vetreno_season['summer_note'] ); ?></p>
					</div>
				</div>
			</div>

			<div class="vetreno-compare-divider" aria-hidden="true">
				<span class="vetreno-compare-handle">⇄</span>
			</div>

			<input
				type="range"
				id="vetreno-season-range"
				class="vetreno-compare-range"
				min="0"
				max="100"
				value="50"
				aria-label="Сравнение летней и зимней подачи сайта «Ветрено»"
			>
		</div>

		<p class="vetreno-compare-status" id="vetreno-season-status" aria-live="polite">
			Сравнение подачи: лето слева, зима справа (50 / 50)
		</p>
	</section>

	<!-- 4. ИНТЕРАКТИВ 3: ИНТЕРАКТИВНАЯ КАРТА САЙТА «ПУТЬ ГОСТЯ» -->
	<section class="section wrap vetreno-architecture" id="architecture" aria-labelledby="architecture-title">
		<div class="vetreno-block-head">
			<div>
				<span class="vetreno-kicker">UX-архитектура</span>
				<h2 id="architecture-title">Как разные гости находят своё на 23 гектарах</h2>
				<p class="vetreno-block-lead">
					Выберите сценарий гостя — карта сайта подсветит, как структура отсекает лишнее и ведёт человека к бронированию за 3–4 шага.
				</p>
			</div>
		</div>

		<div class="vetreno-persona-bar" role="tablist" aria-label="Сценарии гостей">
			<button type="button" role="tab" class="vetreno-persona-btn is-active" data-persona="couple" aria-selected="true">Пара в сферу</button>
			<button type="button" role="tab" class="vetreno-persona-btn" data-persona="family" aria-selected="false">Семья с детьми</button>
			<button type="button" role="tab" class="vetreno-persona-btn" data-persona="camp" aria-selected="false">Кемпинг / автодом</button>
			<button type="button" role="tab" class="vetreno-persona-btn" data-persona="event" aria-selected="false">Праздник / фестиваль</button>
		</div>

		<div class="vetreno-sitemap" id="vetreno-sitemap">
			<div class="vetreno-sitemap-col">
				<h3>01 · Вход</h3>
				<ul>
					<li data-node="home">Главная</li>
					<li data-node="about">О проекте и 23 га</li>
					<li data-node="infra">Инфраструктура</li>
					<li data-node="faq">Ответы на вопросы</li>
				</ul>
			</div>
			<div class="vetreno-sitemap-col">
				<h3>02 · Проживание</h3>
				<ul>
					<li data-node="glamping">Глэмпинг (сферы, лоджи)</li>
					<li data-node="cottages">Коттеджи и номера</li>
					<li data-node="camping">Кемпинг и автодома</li>
				</ul>
			</div>
			<div class="vetreno-sitemap-col">
				<h3>03 · Услуги</h3>
				<ul>
					<li data-node="spa">Баня и купель СПА</li>
					<li data-node="food">Питание (WindPoint)</li>
					<li data-node="rental">Прокат инвентаря</li>
					<li data-node="party">Организация праздника</li>
				</ul>
			</div>
			<div class="vetreno-sitemap-col">
				<h3>04 · Мероприятия</h3>
				<ul>
					<li data-node="camp-event">Семейный лагерь</li>
					<li data-node="workshops">Мастер-классы</li>
					<li data-node="festival">Фестивали</li>
					<li data-node="newyear">Новый год</li>
				</ul>
			</div>
			<div class="vetreno-sitemap-col">
				<h3>05 · Конверсия</h3>
				<ul>
					<li data-node="promo">Акции</li>
					<li data-node="booking">Онлайн-бронирование</li>
					<li data-node="contacts">Контакты и маршрут</li>
				</ul>
			</div>
		</div>

		<div class="vetreno-route-summary" aria-live="polite">
			<div>
				<p class="vetreno-route-path" id="vetreno-route-path">
					Главная → Глэмпинг (сферы и лоджи) → Баня и купель СПА → Онлайн-бронирование
				</p>
				<p class="vetreno-route-insight" id="vetreno-route-insight">
					Пара сразу видит панорамные сферы и романтические допуслуги (баня с купелью) без лишнего шума про кемпинг и корпоративы.
				</p>
			</div>
			<span class="vetreno-route-badge" id="vetreno-route-badge">+ средний чек</span>
		</div>
	</section>

	<!-- 5. ДИЗАЙН В ДЕТАЛЯХ: 01–04 (ПАРЫ ЭКРАНОВ С ЛАЙТБОКСОМ) -->
	<section class="section wrap vetreno-approach" id="approach" aria-labelledby="approach-title">
		<div class="vetreno-block-head">
			<div>
				<span class="vetreno-kicker">Дизайн в деталях</span>
				<h2 id="approach-title">Ключевые экраны: атмосфера, выбор и конверсия</h2>
				<p class="vetreno-block-lead">
					Нажмите на любой экран, чтобы рассмотреть детали в полном размере.
				</p>
			</div>
		</div>

		<ol class="vetreno-stories">
			<li class="vetreno-story">
				<div class="vetreno-story-text">
					<span class="vetreno-story-num">01</span>
					<h3>Масштаб 23 га с первого экрана</h3>
					<p>
						Крупная панорамная фотография берега, чистая навигация и быстрый переход к подбору дат —
						гость с первых секунд чувствует простор Рыбинского моря и видит, как забронировать поездку.
					</p>
				</div>
				<div class="vetreno-pair">
					<figure class="vetreno-shot">
						<img src="<?php echo esc_url( $theme_images . 'vetreno-cover.webp' ); ?>" alt="Обложка и первый экран сайта «Ветрено»" data-viewer-caption="01 · Первый экран и подача атмосферы берега" loading="lazy" decoding="async">
					</figure>
					<figure class="vetreno-shot">
						<img src="<?php echo esc_url( $vetreno_images . 'img_5.webp' ); ?>" alt="Экран о комплексе и инфраструктуре «Ветрено»" data-viewer-caption="01 · Инфраструктура и территория 23 га" loading="lazy" decoding="async">
					</figure>
				</div>
			</li>

			<li class="vetreno-story">
				<div class="vetreno-story-text">
					<span class="vetreno-story-num">02</span>
					<h3>Проживание без путаницы</h3>
					<p>
						Сферы, лоджи, коттеджи и кемпинг разнесены по единой сетке карточек: вместимость, комплектация,
						видовые фото и прямая кнопка выбора дат разгружают менеджеров от однотипных звонков.
					</p>
				</div>
				<div class="vetreno-pair">
					<figure class="vetreno-shot">
						<img src="<?php echo esc_url( $theme_images . 'vetreno-sphere.webp' ); ?>" alt="Страница проживания в панорамных сферах «Ветрено»" data-viewer-caption="02 · Глэмпинг: всесезонные панорамные сферы" loading="lazy" decoding="async">
					</figure>
					<figure class="vetreno-shot">
						<img src="<?php echo esc_url( $theme_images . 'vetreno-lodge.webp' ); ?>" alt="Страница деревянных лоджей и коттеджей «Ветрено»" data-viewer-caption="02 · Лоджи и коттеджи с террасами у берега" loading="lazy" decoding="async">
					</figure>
				</div>
			</li>

			<li class="vetreno-story">
				<div class="vetreno-story-text">
					<span class="vetreno-story-num">03</span>
					<h3>Досуг, баня и события для роста среднего чека</h3>
					<p>
						Баня с купелью фурако, прокат сапов и каяков, кафе и афиша мероприятий оформлены на том же визуальном уровне,
						что и проживание — гость планирует дополнительные услуги ещё до заезда.
					</p>
				</div>
				<div class="vetreno-pair">
					<figure class="vetreno-shot">
						<img src="<?php echo esc_url( $theme_images . 'vetreno-rental.webp' ); ?>" alt="Раздел услуг и проката инвентаря «Ветрено»" data-viewer-caption="03 · Услуги, баня и прокат инвентаря" loading="lazy" decoding="async">
					</figure>
					<figure class="vetreno-shot">
						<img src="<?php echo esc_url( $theme_images . 'vetreno-entertainment.webp' ); ?>" alt="Раздел мероприятий и развлечений «Ветрено»" data-viewer-caption="03 · Семейный лагерь, фестивали и досуг" loading="lazy" decoding="async">
					</figure>
				</div>
			</li>

			<li class="vetreno-story">
				<div class="vetreno-story-text">
					<span class="vetreno-story-num">04</span>
					<h3>Бронирование и мобильный опыт</h3>
					<p>
						Модуль онлайн-бронирования встроен в визуальную систему сайта, а мобильная вёрстка позволяет
						проверить свободные даты и оформить прямую бронь без комиссий агрегаторов.
					</p>
				</div>
				<div class="vetreno-pair">
					<figure class="vetreno-shot">
						<img src="<?php echo esc_url( $theme_images . 'vetreno-booking.webp' ); ?>" alt="Экран модуля онлайн-бронирования «Ветрено»" data-viewer-caption="04 · Онлайн-бронирование на сайте" loading="lazy" decoding="async">
					</figure>
					<figure class="vetreno-shot">
						<img src="<?php echo esc_url( $vetreno_images . 'img_1.webp' ); ?>" alt="Мобильная версия страниц «Ветрено»" data-viewer-caption="04 · Адаптивные мобильные экраны" loading="lazy" decoding="async">
					</figure>
				</div>
			</li>
		</ol>
	</section>

	<!-- 6. ИНТЕРАКТИВ 4: КОНТРАСТНАЯ ВИТРИНА РАЗДЕЛОВ С ТАБАМИ -->
	<section class="section wrap vetreno-showcase-wrap" id="screens" aria-labelledby="screens-title">
		<div class="vetreno-showcase">
			<div class="vetreno-showcase-head">
				<span class="vetreno-kicker">Внутренние страницы</span>
				<h2 id="screens-title">Витрина ключевых разделов сайта</h2>
			</div>

			<div class="vetreno-tabs" id="vetreno-showcase-tabs" role="tablist" aria-label="Разделы сайта «Ветрено»">
				<button type="button" role="tab" id="tab-stay" aria-controls="panel-stay" aria-selected="true" class="vetreno-tab is-active" data-tab="stay">01 · Проживание</button>
				<button type="button" role="tab" id="tab-services" aria-controls="panel-services" aria-selected="false" class="vetreno-tab" data-tab="services">02 · Услуги и прокат</button>
				<button type="button" role="tab" id="tab-events" aria-controls="panel-events" aria-selected="false" class="vetreno-tab" data-tab="events">03 · Мероприятия</button>
				<button type="button" role="tab" id="tab-booking" aria-controls="panel-booking" aria-selected="false" class="vetreno-tab" data-tab="booking">04 · Бронирование</button>
			</div>

			<div class="vetreno-panels">
				<div id="panel-stay" role="tabpanel" aria-labelledby="tab-stay" class="vetreno-panel is-active" data-panel="stay">
					<div class="vetreno-panel-copy">
						<h3>Сравнение всех 5 форматов размещения</h3>
						<p>Единая структура карточек и страниц домиков помогает быстро выбрать вариант под компанию и бюджет — без переписки с администратором.</p>
					</div>
					<div class="vetreno-panel-shots">
						<figure class="vetreno-shot">
							<img src="<?php echo esc_url( $vetreno_images . 'img_2.webp' ); ?>" alt="Каталог проживания «Ветрено»" data-viewer-caption="Раздел «Проживание» — каталог форматов" loading="lazy" decoding="async">
						</figure>
						<figure class="vetreno-shot">
							<img src="<?php echo esc_url( $vetreno_images . 'img_3.webp' ); ?>" alt="Страница варианта размещения «Ветрено»" data-viewer-caption="Раздел «Проживание» — детальная карточка" loading="lazy" decoding="async">
						</figure>
					</div>
				</div>

				<div id="panel-services" role="tabpanel" aria-labelledby="tab-services" class="vetreno-panel" data-panel="services" hidden>
					<div class="vetreno-panel-copy">
						<h3>Баня, питание и прокат в сценарии отдыха</h3>
						<p>Услуги поданы как готовые идеи досуга: панорамная баня, купель фурако, кафе WindPoint, прокат сапов и каяков работают на рост среднего чека.</p>
					</div>
					<div class="vetreno-panel-shots">
						<figure class="vetreno-shot">
							<img src="<?php echo esc_url( $vetreno_images . 'img_4.webp' ); ?>" alt="Раздел услуг и СПА «Ветрено»" data-viewer-caption="Раздел «Услуги» — баня, СПА и питание" loading="lazy" decoding="async">
						</figure>
						<figure class="vetreno-shot">
							<img src="<?php echo esc_url( $vetreno_images . 'img_6.webp' ); ?>" alt="Дополнительные услуги и прокат «Ветрено»" data-viewer-caption="Раздел «Услуги» — прокат и инфраструктура" loading="lazy" decoding="async">
						</figure>
					</div>
				</div>

				<div id="panel-events" role="tabpanel" aria-labelledby="tab-events" class="vetreno-panel" data-panel="events" hidden>
					<div class="vetreno-panel-copy">
						<h3>Афиша, закрывающая низкий сезон</h3>
						<p>Семейный лагерь, мастер-классы, фестивали и новогодние заезды собраны в понятный календарь событий, который приводит повторных гостей.</p>
					</div>
					<div class="vetreno-panel-shots">
						<figure class="vetreno-shot">
							<img src="<?php echo esc_url( $vetreno_images . 'img_7.webp' ); ?>" alt="Страница мероприятий и фестивалей «Ветрено»" data-viewer-caption="Раздел «Мероприятия» — афиша и программы" loading="lazy" decoding="async">
						</figure>
						<figure class="vetreno-shot">
							<img src="<?php echo esc_url( $vetreno_images . 'img_9.webp' ); ?>" alt="Сезонные события и акции «Ветрено»" data-viewer-caption="Раздел «Мероприятия» — сезонные предложения" loading="lazy" decoding="async">
						</figure>
					</div>
				</div>

				<div id="panel-booking" role="tabpanel" aria-labelledby="tab-booking" class="vetreno-panel" data-panel="booking" hidden>
					<div class="vetreno-panel-copy">
						<h3>Прямые бронирования без комиссий агрегаторов</h3>
						<p>Сквозные кнопки бронирования в шапке и карточках ведут сразу в подбор дат — путь гостя от знакомства до заявки максимально короткий.</p>
					</div>
					<div class="vetreno-panel-shots">
						<figure class="vetreno-shot">
							<img src="<?php echo esc_url( $vetreno_images . 'img_8.webp' ); ?>" alt="Экран бронирования и контактов «Ветрено»" data-viewer-caption="Раздел «Бронирование» — подбор дат и оформление" loading="lazy" decoding="async">
						</figure>
						<figure class="vetreno-shot">
							<img src="<?php echo esc_url( $vetreno_images . 'main_mob.webp' ); ?>" alt="Мобильное бронирование на сайте «Ветрено»" data-viewer-caption="Мобильный сценарий бронирования" loading="lazy" decoding="async">
						</figure>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 7. ВИЗУАЛЬНАЯ СИСТЕМА + ОТЗЫВ КЛИЕНТА -->
	<section class="section wrap vetreno-visual" id="visual" aria-labelledby="visual-title">
		<div class="vetreno-visual-grid">
			<div class="vetreno-palette-card">
				<span class="vetreno-kicker">Визуальная система</span>
				<h2 id="visual-title">Палитра воздуха, воды и дерева</h2>
				<p>
					Светлая воздушная база не спорит с природной фотографией, а глубокий морской графит и тёплый акцент дерева
					держат высокий контраст для цен, дат и кнопок бронирования.
				</p>
				<ul class="vetreno-swatches">
					<li>
						<span class="vetreno-swatch" style="background:#ECF4FA;"></span>
						<strong>Воздух и небо</strong>
						<code>#ECF4FA</code>
					</li>
					<li>
						<span class="vetreno-swatch" style="background:#15222E;"></span>
						<strong>Морской графит</strong>
						<code>#15222E</code>
					</li>
					<li>
						<span class="vetreno-swatch" style="background:#1D5B79;"></span>
						<strong>Глубина моря</strong>
						<code>#1D5B79</code>
					</li>
					<li>
						<span class="vetreno-swatch" style="background:#C48349;"></span>
						<strong>Тёплое дерево</strong>
						<code>#C48349</code>
					</li>
				</ul>
			</div>

			<figure class="vetreno-review-card">
				<span class="vetreno-kicker">Отзыв клиента</span>
				<blockquote>
					«Когда мы задумались о сайте, главной целью было показать масштаб нашего проекта и сделать путь гостя от выбора домика до бронирования максимально простым. У нас огромная территория в 23 гектара, множество вариантов проживания и десятки услуг — всё это нужно было упаковать в понятную и красивую структуру. Сайт получился живым, эстетичным и коммерчески эффективным.»
				</blockquote>
				<figcaption>
					<strong>Ксения Р.</strong>
					<span>управляющая компанией «Ветрено»</span>
				</figcaption>
			</figure>
		</div>
	</section>

	<!-- 8. CTA (#contacts из footer.php) -->
	<section class="wrap" aria-label="Подход к работе">
		<article class="specialty" aria-labelledby="specialty-title">
			<div class="specialty-heading">
				<h3 id="specialty-title">Такая же проработка<br>для вашего сайта</h3>
			</div>
			<div class="specialty-copy">
				<p>Упакую сложный многоуслуговый бизнес в ясную структуру, продумаю путь клиента до заявки и соберу гибкий сайт на WordPress, которым удобно управлять самостоятельно.</p>
				<ul>
					<li>Понятная архитектура без потери масштаба</li>
					<li>Интеграция бронирования, форм и акций</li>
					<li>Адаптивность и проверка на телефонах и ПК</li>
				</ul>
			</div>
			<a class="pill" href="#contacts">Обсудить задачу <svg aria-hidden="true"><use href="#diagonal"/></svg></a>
		</article>
	</section>

	<!-- 9. ДРУГИЕ ПРОЕКТЫ -->
	<?php if ( $related_ids ) : ?>
		<section class="section wrap" id="more" aria-labelledby="more-title">
			<div class="section-head">
				<h2 id="more-title">Другие проекты</h2>
				<a class="section-link" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>">Все проекты</a>
			</div>
			<div class="case-more-grid">
				<?php foreach ( $related_ids as $rel_id ) : ?>
					<?php get_template_part( 'template-parts/case-card', null, array( 'post_id' => (int) $rel_id ) ); ?>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>
</main>

<dialog id="viewer" class="vetreno-viewer" aria-label="Просмотр экранов">
	<img alt="">
	<div>
		<button type="button" data-viewer-prev aria-label="Предыдущий экран">←</button>
		<span aria-live="polite"></span>
		<button type="button" data-viewer-next aria-label="Следующий экран">→</button>
		<button type="button" data-viewer-close aria-label="Закрыть">×</button>
	</div>
</dialog>
