<?php
defined( 'ABSPATH' ) || exit;
$clip_id = wp_unique_id( 'vdoh-cat-clip-' );
?>
<svg class="vdoh-vis vdoh-vis-cat" viewBox="0 0 240 240">
 <defs><clipPath id="<?php echo esc_attr( $clip_id ); ?>"><circle cx="120" cy="120" r="111"/></clipPath></defs>
 <circle class="vdoh-disc" cx="120" cy="120" r="70"/>
 <circle class="vdoh-guide" cx="120" cy="120" r="112"/>
 <g clip-path="url(#<?php echo esc_attr( $clip_id ); ?>)">
  <g class="vdoh-cat-ch" fill="none" stroke="currentColor" stroke-width="2">
   <g class="ch-body">
    <path class="k" stroke="none" d="M22 210L34 182C48 166 68 156 90 150L96 126H144L150 150C172 156 192 166 206 182L218 210V242H22Z"/>
    <path class="f" stroke="none" d="M94 126H146C148 150 142 196 137 226L136 242H104L103 226C98 196 92 150 94 126Z"/>
   </g>
   <g class="ch-head" transform="translate(0 2)">
    <path d="M91 145C98 163 142 163 149 145C142 156 98 156 91 145Z" fill="#E6DECF" stroke="none"/>
    <g transform="translate(120 85.5) scale(1.45) translate(-120 -105)">
     <g transform="translate(120 108) scale(.97) translate(-120 -105)">
      <g transform="translate(120 0) scale(1.28 1) translate(-120 0)">
       <path d="M90 100L87 71l24 13z" fill="currentColor"/>
       <path d="M150 100l3-29-24 13z" fill="currentColor"/>
       <path d="M93.500 90l-1.500-8 7.500 5zM146.500 90l1.500-8-7.500 5z" fill="#E3A9A2" stroke="none" opacity=".55"/>
       <path d="M87 112c0-22 14-34 33-34s33 12 33 34c0 19-11.500 34.500-33 34.500S87 131 87 112z" fill="currentColor" stroke="none"/>
       <path d="M119 93.500H121C121.500 108 122 116 127 121C132 125 141 125 147 121.500C150 119 152 116 153.200 113C153.400 130 143 148.500 120 148.500C97 148.500 86.600 130 86.800 113C88 116 90 119 93 121.500C99 125 108 125 113 121C118 116 118.500 108 119 93.500z" fill="var(--card)" stroke="none"/>
      </g>
      <g class="cat-eyes">
       <ellipse cx="102" cy="111.300" rx="5.600" ry="5.200" fill="#B79A4C" stroke="none"/>
       <ellipse cx="138" cy="111.300" rx="5.600" ry="5.200" fill="#B79A4C" stroke="none"/>
       <ellipse cx="102.500" cy="112" rx="2.500" ry="3.800" fill="currentColor" stroke="none"/>
       <ellipse cx="137.500" cy="112" rx="2.500" ry="3.800" fill="currentColor" stroke="none"/>
       <path d="M94.600 108.400C94.600 100 109.400 100 109.400 108.400Q102 106.400 94.600 108.400zM130.600 108.400C130.600 100 145.400 100 145.400 108.400Q138 106.400 130.600 108.400z" fill="currentColor" stroke="none"/>
       <circle cx="100.800" cy="112.500" r="1.100" fill="var(--card)" stroke="none"/>
       <circle cx="136.800" cy="112.500" r="1.100" fill="var(--card)" stroke="none"/>
      </g>
      <path class="cat-shut" d="M96 110.500q6 5 12 0M132 110.500q6 5 12 0" stroke="#E6DECF" stroke-width="1.600"/>
      <path d="M115.500 125h9l-4.500 5z" fill="currentColor" stroke-width="1.400"/>
      <path d="M120 130v3M99.500 133.500q10.500 9 20.500-.500 10.500 9.500 20.500 .500" stroke-width="1.600"/>
     </g>
    </g>
   </g>
  </g>
 </g>
</svg>
