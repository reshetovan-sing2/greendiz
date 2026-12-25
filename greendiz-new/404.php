<?php
/**
 * 404 Not Found Template with Interactive Cursor-Tracking Cat.
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="notfound-page" class="wrap">
 <section class="stage-404" aria-labelledby="title-404">
  <div class="hero-digits" id="hero-digits">
   <span class="digit left" aria-hidden="true">4</span>

   <button type="button" class="cat-zero" id="cat-zero" aria-label="Погладить кота">
    <span class="cat-ring" aria-hidden="true"></span>
    <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
     <defs>
      <clipPath id="nf-circle-clip">
       <circle cx="100" cy="100" r="98"/>
      </clipPath>
     </defs>
     <g clip-path="url(#nf-circle-clip)">
      <g class="cat-body-group">
       <path d="M40 204 C44 156, 66 138, 100 138 C134 138, 156 156, 160 204 Z" fill="#161615"/>
       <path d="M74 142 C82 158, 86 180, 84 204 L116 204 C114 180, 118 158, 126 142 Z" fill="#FFFDF8"/>
       <path d="M56 88 L64 46 Q66 40 72 44 L94 64 Z" fill="#161615"/>
       <path d="M144 88 L136 46 Q134 40 128 44 L106 64 Z" fill="#161615"/>
       <path d="M64 78 L69 55 L85 68 Z" fill="#969391"/>
       <path d="M136 78 L131 55 L115 68 Z" fill="#969391"/>
       <ellipse cx="100" cy="108" rx="46" ry="42" fill="#FFFDF8"/>
       <path d="M54 106 C52 74, 70 60, 100 60 C130 60, 148 74, 146 106 C140 120, 116 116, 106 98 L100 84 L94 98 C84 116, 60 120, 54 106 Z" fill="#161615"/>
       <g class="cat-eyes-open">
        <circle cx="81" cy="104" r="9.5" fill="#FFFDF8"/>
        <circle cx="119" cy="104" r="9.5" fill="#FFFDF8"/>
        <g id="nf-pupils">
         <circle cx="81" cy="104" r="5.2" fill="#161615"/>
         <circle cx="119" cy="104" r="5.2" fill="#161615"/>
         <circle cx="83" cy="102" r="1.7" fill="#FFFDF8"/>
         <circle cx="121" cy="102" r="1.7" fill="#FFFDF8"/>
        </g>
       </g>
       <g class="cat-eyes-happy" fill="none" stroke="#FFFDF8" stroke-width="3.4" stroke-linecap="round">
        <path d="M72 106 Q81 96 90 106"/>
        <path d="M110 106 Q119 96 128 106"/>
       </g>
       <polygon points="95,118 105,118 100,124" fill="#161615"/>
       <path d="M100 124 V128 M84 129 Q92 137 100 128 Q108 137 116 129" fill="none" stroke="#161615" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
       <g stroke="#504E49" stroke-width="1.5" stroke-linecap="round" opacity=".75">
        <line x1="42" y1="114" x2="66" y2="117"/>
        <line x1="40" y1="124" x2="65" y2="124"/>
        <line x1="158" y1="114" x2="134" y2="117"/>
        <line x1="160" y1="124" x2="135" y2="124"/>
       </g>
      </g>
     </g>
    </svg>
   </button>

   <span class="digit right" aria-hidden="true">4</span>

   <div class="cat-bubble" aria-hidden="true">
    <span>кажется, я смахнул эту страницу со стола</span>
    <svg viewBox="0 0 80 36" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
     <path d="M72 6 C54 24, 30 26, 8 20"/>
     <path d="M16 14 6 20l9 8"/>
    </svg>
   </div>
  </div>

  <div class="copy-404">
   <h1 id="title-404">Такой страницы нет</h1>
   <p>Возможно, ссылка устарела или в адресе закралась опечатка. На главной всё на месте — проекты, статьи и контакты.</p>
  </div>

  <div class="actions-404">
   <a class="pill" href="<?php echo esc_url( home_url( '/' ) ); ?>">
    На главную
    <svg aria-hidden="true"><use href="#diagonal"/></svg>
   </a>
   <a class="ghost-link" href="<?php echo esc_url( greendiz_get_url( 'portfolio' ) ); ?>">Портфолио</a>
   <a class="ghost-link" href="<?php echo esc_url( greendiz_get_url( 'blog' ) ); ?>">Статьи</a>
   <a class="ghost-link" href="<?php echo esc_url( greendiz_get_url( 'contacts' ) ); ?>">Контакты</a>
  </div>

  <span class="pet-hint" id="pet-hint" aria-live="polite">Кот следит за курсором — а если на него нажать, замурчит</span>
 </section>
</main>
<?php
get_footer();
