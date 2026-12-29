<?php
defined( 'ABSPATH' ) || exit;

$ids = $args['ids'] ?? array();
if ( ! $ids ) {
	return;
}
$slugs   = array_combine( $ids, array_map( 'greendiz_card_slug', $ids ) );
$img_uri = GREENDIZ_URI . '/assets/images';
?>
<dialog id="case" aria-labelledby="case-title" data-hands="<?php echo esc_url( $img_uri . '/hands.webp' ); ?>">
 <div class="preview-bar">
  <button type="button" class="preview-exit"><svg aria-hidden="true"><use href="#chevron"/></svg><?php echo empty( $args['archive'] ) ? 'На главную' : 'В портфолио'; ?></button>
  <button type="button" class="preview-prev" hidden><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M22 12H3m8-8-8 8 8 8" fill="none" stroke="currentColor" stroke-width="1.7"/></svg><span>Предыдущий</span></button>
  <button type="button" class="preview-next" hidden><span>Следующий проект</span><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M2 12h19m-8-8 8 8-8 8" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></button>
  <button type="button" class="case-close circle" aria-label="Закрыть предпросмотр" autofocus><svg aria-hidden="true"><use href="#cross"/></svg></button>
  <svg class="preview-scroll" aria-hidden="true" viewBox="0 0 24 40" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
   <rect x="3" y="1" width="18" height="27" rx="9"/>
   <path d="M12 7v6"/>
   <path class="preview-scroll-arrow" d="M7 33l5 5 5-5"/>
  </svg>
 </div>
 <div class="preview-body">
  <div class="preview-info">
   <div class="preview-kicker"></div>
   <h2 id="case-title"></h2>
   <p class="preview-lead"></p>
   <div class="screen-options" role="tablist" aria-label="Экраны проекта"></div>
   <p class="preview-note" aria-live="polite"></p>
   <a class="preview-link pill" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>">Смотреть кейс<svg aria-hidden="true"><use href="#diagonal"/></svg></a>
  </div>
  <div class="preview-art" id="case-screen" role="tabpanel">
   <?php if ( in_array( 'redexpress', $slugs, true ) ) : ?>
   <div class="rx-preview" data-scene="redexpress" hidden>
    <img data-preview-src="<?php echo esc_url( $img_uri . '/cases/redexpress/desktop.webp' ); ?>" width="1920" height="1340" alt="Первый экран лендинга RedExpress" data-label="Лендинг" data-caption="На первом экране магазин сразу видит предложение — первые 10 отправлений бесплатно." decoding="async">
    <img class="rx-preview-phone" data-preview-src="<?php echo esc_url( $img_uri . '/cases/redexpress/mobile.webp' ); ?>" width="780" height="2071" alt="Мобильная версия лендинга" data-label="Телефон" data-caption="На телефоне под фотографией посылки собраны условия доставки." decoding="async" hidden>
    <div class="rx-preview-stack" data-label="Слайды" data-caption="В презентации объясняем частичный выкуп. Покупатель примеряет две пары, оплачивает одну, а вторую курьер возвращает магазину." hidden>
     <?php foreach ( array( 1, 2, 3 ) as $rx_page ) : ?>
      <img data-preview-src="<?php echo esc_url( $img_uri . '/cases/redexpress/slide-' . $rx_page . '.webp' ); ?>" width="1600" height="900" alt="" decoding="async">
     <?php endforeach; ?>
     <img data-preview-src="<?php echo esc_url( $img_uri . '/cases/redexpress/slide-4.webp' ); ?>" width="1600" height="900" alt="Слайд о примерке и частичном выкупе" decoding="async">
    </div>
   </div>
   <?php endif; ?>
   <?php if ( in_array( 'vetreno', $slugs, true ) ) : ?>
   <div class="lake-scene" data-scene="vetreno" hidden>
    <div class="lake-slide" data-label="Главная" data-caption="Гость сразу видит берег Рыбинского моря и может проверить свободные даты.">
     <img class="wave-lines" data-preview-src="<?php echo esc_url( $img_uri . '/wave-lines.svg' ); ?>" alt="">
     <div class="postcard"><div><img data-preview-src="<?php echo esc_url( $img_uri . '/previews/vetreno-booking.webp' ); ?>" alt="Главная страница глэмпинга с формой бронирования" width="1200" height="760" decoding="async"></div></div>
    </div>
    <div class="lake-slide lake-phones" hidden data-label="Жильё" data-caption="Сфера с купелью или лодж у воды? На первом экране каждого домика — фото, цена и кнопка проверки дат.">
     <div class="lake-stage"><div class="grip"><div class="device"><img data-preview-src="<?php echo esc_url( $img_uri . '/vetreno-sphere.webp' ); ?>" alt="Сфера с купелью" width="678" height="1428" decoding="async"></div></div></div>
     <div class="device"><img data-preview-src="<?php echo esc_url( $img_uri . '/previews/vetreno-lodge.webp' ); ?>" alt="Страница лоджа Панорама Ривер" width="678" height="1428" decoding="async"></div>
    </div>
    <div class="lake-slide lake-phones" hidden data-label="Досуг" data-caption="Карточки развлечений помогают выбрать занятие, а в разделе услуг можно сравнить цены на прокат.">
     <div class="lake-stage"><div class="grip"><div class="device"><img data-preview-src="<?php echo esc_url( $img_uri . '/previews/vetreno-entertainment.webp' ); ?>" alt="Каталог развлечений" width="678" height="1428" decoding="async"></div></div></div>
     <div class="device"><img data-preview-src="<?php echo esc_url( $img_uri . '/previews/vetreno-rental.webp' ); ?>" alt="Услуги и цены на прокат" width="678" height="1428" decoding="async"></div>
    </div>
   </div>
   <?php endif; ?>
   <?php if ( in_array( 'vdoh', $slugs, true ) ) : ?>
   <div class="app-scene" data-scene="vdoh" hidden>
    <img class="app-spark" data-preview-src="<?php echo esc_url( $img_uri . '/app-spark.svg' ); ?>" alt="">
    <div class="app-stage">
     <div class="grip">
      <div class="device">
       <div class="vdoh-slide vdoh-demo" data-label="Дыхание" data-caption="Кот задаёт спокойный темп вдоха и выдоха. Попробуйте ритм и ночную тему прямо здесь.">
        <div class="vdoh-top">
         <div class="vdoh-logo" aria-label="Вдох с котом">
          <svg class="vdoh-logo-mark" viewBox="0 0 90 32" aria-hidden="true">
           <circle cx="16" cy="18" r="11" stroke-dasharray="2 3.76"/>
           <path d="M6.67 12.17L7.9 5.6L11.53 7.95M25.33 12.17L24.1 5.6L20.47 7.95" stroke-width="1.8" stroke-linejoin="round"/>
           <circle class="dot" cx="16" cy="18" r="5.8"/>
           <text class="vdoh-logo-word" x="38" y="18.5">Вдох</text>
           <text class="vdoh-logo-sub" x="38" y="29.6">с котом</text>
          </svg>
         </div>
         <button type="button" class="vdoh-theme-btn" aria-pressed="false" aria-label="Включить ночной режим">
          <svg class="vdoh-theme-ico" viewBox="0 0 24 24" aria-hidden="true">
           <g class="sun"><circle cx="12" cy="12" r="4.2"/><path d="M12 2.2v2.2M12 19.6v2.2M2.2 12h2.2M19.6 12h2.2M5.1 5.1l1.5 1.5M17.4 17.4l1.5 1.5M5.1 18.9l1.5-1.5M17.4 6.6l1.5-1.5"/></g>
           <path class="moon" d="M19.8 14.6A8.2 8.2 0 0 1 9.4 4.2a8.2 8.2 0 1 0 10.4 10.4z"/>
          </svg>
         </button>
        </div>
        <div class="vdoh-heading">
         <div class="vdoh-h">Сделай вдох.</div>
         <span class="vdoh-sub">здесь можно не торопиться<svg viewBox="0 0 190 12" aria-hidden="true"><path d="M3 8c30-5 62-6 94-3s62 3 90-2"/></svg></span>
        </div>
        <div class="vdoh-orb" aria-hidden="true">
         <?php get_template_part( 'template-parts/vdoh-cat' ); ?>
         <svg class="vdoh-vis vdoh-vis-flower" viewBox="0 0 240 240"></svg>
        </div>
        <div class="vdoh-cue" aria-live="off">
         <div class="vdoh-phase">Вдох носом</div>
         <div class="vdoh-count">4</div>
         <div class="vdoh-hint">живот наполняется</div>
        </div>
        <div class="vdoh-controls">
         <button type="button" class="vdoh-play-btn" aria-pressed="true" aria-label="Пауза">
          <svg class="icon-pause" viewBox="0 0 24 24" aria-hidden="true"><rect x="7" y="5.5" width="3.4" height="13" rx="1.2" fill="currentColor"/><rect x="13.6" y="5.5" width="3.4" height="13" rx="1.2" fill="currentColor"/></svg>
          <svg class="icon-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.5 5.8 18.5 12l-10 6.2Z" fill="currentColor"/></svg>
         </button>
        </div>
       </div>
       <img class="vdoh-slide" hidden data-label="Практики" data-caption="Формат каждой практики подобран под её задачу. Работа с мыслями и вниманием, телесные и письменные практики. У каждой — свой образ и понятное действие." data-preview-src="<?php echo esc_url( $img_uri . '/vdoh-practices.webp' ); ?>" alt="Практики" width="678" height="1428" decoding="async">
       <img class="vdoh-slide" hidden data-label="Зарядка" data-caption="Зарядка с котом: авторские иллюстрации, таймер и два комплекса на 10 и 18 минут, чтобы сбросить напряжение в теле." data-preview-src="<?php echo esc_url( $img_uri . '/vdoh-warmup.webp' ); ?>" alt="Зарядка с котом" width="678" height="1428" decoding="async">
       <img class="vdoh-slide" hidden data-label="Дневник" data-caption="Дневник настроения, история тестов, статистика и заметки. Данные можно перенести или удалить." data-preview-src="<?php echo esc_url( $img_uri . '/vdoh-cabinet.webp' ); ?>" alt="Дневник" width="678" height="1428" decoding="async">
      </div>
     </div>
    </div>
   </div>
   <?php endif; ?>
   <?php if ( in_array( 'alpuzunkol', $slugs, true ) ) : ?>
   <div class="alpine-scene" data-scene="alpuzunkol" hidden>
    <div class="alpine-slide" data-label="Главная" data-caption="С главной страницы альпинисты переходят к учебным сменам и маршрутам, а туристы — к экскурсиям.">
     <div class="postcard"><div><img data-preview-src="<?php echo esc_url( $img_uri . '/previews/alpuzunkol-desktop.webp' ); ?>" alt="Главная страница альплагеря «Узункол»" width="1200" height="760" decoding="async"></div></div>
     <img class="alpine-mobile" data-preview-src="<?php echo esc_url( $img_uri . '/cards/camp.webp' ); ?>" alt="Мобильная версия главной страницы" width="480" height="870" decoding="async">
    </div>
    <div class="alpine-slide" hidden data-label="Жильё" data-caption="В карточке коттеджа видны вместимость, цена за сутки и условия проживания.">
     <div class="app-stage"><div class="grip"><div class="device"><img data-preview-src="<?php echo esc_url( $img_uri . '/previews/alpuzunkol-lodging.webp' ); ?>" alt="Проживание в коттеджах" width="678" height="1428" decoding="async"></div></div></div>
    </div>
    <div class="alpine-slide" hidden data-label="Услуги" data-caption="В дороге удобно проверить, как организовано питание в лагере и где после похода принять горячий душ.">
     <img data-preview-src="<?php echo esc_url( $img_uri . '/alpuzunkol-dining.webp' ); ?>" alt="Питание в лагере" width="644" height="1078" decoding="async">
     <img data-preview-src="<?php echo esc_url( $img_uri . '/previews/alpuzunkol-bath.webp' ); ?>" alt="Баня и горячий душ" width="624" height="1046" decoding="async">
    </div>
   </div>
   <?php endif; ?>
   <?php if ( in_array( 'yves-rocher', $slugs, true ) ) : ?>
   <div class="rose-scene" data-scene="yves-rocher" hidden>
    <div class="rose-slide" data-label="Лендинг" data-caption="На одной странице участники клуба находят промокоды, подарки и специальные предложения.">
     <div class="rose-paper"><div class="rose-image"><img data-preview-src="<?php echo esc_url( $img_uri . '/yves-rocher-landing.webp' ); ?>" alt="Лендинг клуба Privée" width="1200" height="784" decoding="async"></div></div>
    </div>
    <div class="rose-slide rose-phones" hidden data-label="Телефон" data-caption="Выберите экран, чтобы рассмотреть предложения клуба на телефоне.">
     <button type="button" aria-label="Клуб Privée и промокод на скидку" aria-pressed="true"><img data-preview-src="<?php echo esc_url( $img_uri . '/cases/yves-rocher/phone-privee.webp' ); ?>" alt="" width="542" height="1090" decoding="async"></button>
     <button type="button" aria-label="Скидка в зависимости от количества товаров" aria-pressed="false"><img data-preview-src="<?php echo esc_url( $img_uri . '/cases/yves-rocher/phone-offer.webp' ); ?>" alt="" width="542" height="1090" decoding="async"></button>
     <button type="button" aria-label="Хиты лета — третий товар в подарок" aria-pressed="false"><img data-preview-src="<?php echo esc_url( $img_uri . '/cases/yves-rocher/phone-summer.webp' ); ?>" alt="" width="542" height="1090" decoding="async"></button>
    </div>
    <div class="rose-slide rose-mail" hidden data-label="Письма" data-caption="Четыре письма для участников клуба. Выберите письмо, чтобы вывести его на передний план.">
     <button type="button" aria-label="Письмо о парфюмерии" aria-pressed="false"><img data-preview-src="<?php echo esc_url( $img_uri . '/yves-rocher-email-perfume.webp' ); ?>" alt="" width="542" height="1084" decoding="async"></button>
     <button type="button" aria-label="Письмо об уходе за телом" aria-pressed="true"><img data-preview-src="<?php echo esc_url( $img_uri . '/yves-rocher-email-body.webp' ); ?>" alt="" width="542" height="1084" decoding="async"></button>
     <button type="button" aria-label="Письмо о весенних ароматах" aria-pressed="false"><img data-preview-src="<?php echo esc_url( $img_uri . '/yves-rocher-email-spring.webp' ); ?>" alt="" width="542" height="1084" decoding="async"></button>
     <button type="button" aria-label="Письмо о подарках" aria-pressed="false"><img data-preview-src="<?php echo esc_url( $img_uri . '/yves-rocher-email-gifts.webp' ); ?>" alt="" width="542" height="1084" decoding="async"></button>
    </div>
    <div class="rose-slide rose-print" hidden data-label="Каталог" data-caption="За два года я подготовила восемь печатных каталогов. На лендинге объяснила, как теперь получать предложения онлайн.">
     <img class="rose-catalog" data-preview-src="<?php echo esc_url( $img_uri . '/yves-rocher-catalog.webp' ); ?>" alt="Разворот печатного каталога Yves Rocher формата А6" width="1152" height="864" decoding="async">
    </div>
   </div>
   <?php endif; ?>
   <?php get_template_part( 'template-parts/case-screens', null, array( 'slugs' => $slugs ) ); ?>
  </div>
 </div>
</dialog>
