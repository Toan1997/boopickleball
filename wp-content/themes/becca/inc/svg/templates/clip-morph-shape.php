<svg class="<?php echo esc_attr( $class ); ?>" xmlns="http://www.w3.org/2000/svg" width="500" height="500" viewBox="0 0 500 500">
   <?php
    $uniqueId = 'qodef-' . wp_unique_id(). '-'. mt_rand(0, 1000) ;

    $d1 = 'M 162 62 C 210 36 228 17 351 61 C 469 108 486 118 485 198 C 469 394 459 364 323 405 C 161 443 165 457 82 341 C 2 204 69 118 162 62 Z';
    $d2 = 'M 162 62 C 184 52 343 55 352 59 C 408 82 476 126 485 198 C 490 244 512 422 323 405 C 154 397 130 400 82 341 C 41 281 1 120 162 62 Z';
   ?>
    <clipPath id="<?php echo esc_attr( $uniqueId ) ?>" clipPathUnits="objectBoundingBox">
	    <path d= "<?php echo esc_attr( $d1 ); ?>"/>
	    <path d= "<?php echo esc_attr( $d2 ); ?>"/>
    </clipPath>
</svg>
