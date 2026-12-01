<div <?php qode_framework_class_attribute( $holder_classes ); ?>>
	<div class="qodef-m-info">
        <div class="qodef-location-svg-holder">
            <svg  xmlns="http://www.w3.org/2000/svg" width="40.125" height="65.8064" viewBox="0 0 40.125 65.8064"><defs><style>.svg-pin{fill:#897bec;}</style></defs><path class="svg-pin" d="M18.03,64.0771c1.125,2.3086,2.9365,2.3086,4.0576-.0175,4.8008-9.93,16.4648-36.1783,16.831-37.2066l.0606-.1611a19.8121,19.8121,0,0,0,1.1455-6.6245,20.0625,20.0625,0,1,0-40.125,0,20.3623,20.3623,0,0,0,.5869,4.7539l.0186.0957C1.12,26.97,13.15,53.9673,18.03,64.0771Zm2.0371-55.32A11.3186,11.3186,0,1,1,8.7441,20.0674,11.3194,11.3194,0,0,1,20.0674,8.7568Z"/></svg>
        </div>
		<?php becca_core_template_part( 'shortcodes/info-location', 'templates/parts/title', '', $params ); ?>
		<?php becca_core_template_part( 'shortcodes/info-location', 'templates/parts/text', '', $params ); ?>
        <?php becca_core_template_part( 'shortcodes/info-location', 'templates/parts/link', '', $params ); ?>
	</div>
</div>
