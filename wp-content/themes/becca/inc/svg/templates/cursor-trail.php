<?php
	$id = uniqid();
	$gradient_id = esc_attr( $class ) . '-gradient-'. $id;
	$shape_reference_id = 'qodef-circle-reference-'. $id;
?>
<svg class="<?php echo esc_attr( $class ); ?>" width="100px" height="100px" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
	<defs>

		<g id="<?php echo esc_attr( $shape_reference_id ); ?>">
			<circle cx="50" cy="50" r="50"></circle>
		</g>

		<filter id="qodef-cursor-blend">
			<feGaussianBlur in="SourceGraphic" stdDeviation="10" result="blur"></feGaussianBlur>
			<feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 15 -5" result="goo"></feColorMatrix>
		</filter>

		<linearGradient id="<?php echo esc_attr( $gradient_id ); ?>">
			<stop offset="0%" class="qodef--gradient-stop-1"></stop>
			<stop offset="100%" class="qodef--gradient-stop-2"></stop>
		</linearGradient>
	</defs>

	<g class="qodef-circles-holder" fill="url(#<?php echo esc_attr( $gradient_id ); ?>)">
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>

		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>

		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>

		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
		<g class="qodef-circle"><use xlink:href="#<?php echo esc_attr( $shape_reference_id );?>"></use></g>
	</g>
</svg>
