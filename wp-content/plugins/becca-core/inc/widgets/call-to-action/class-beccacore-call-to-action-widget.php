<?php

if ( ! function_exists( 'becca_core_add_call_to_action_widget' ) ) {
	/**
	 * function that add widget into widgets list for registration
	 *
	 * @param array $widgets
	 *
	 * @return array
	 */
	function becca_core_add_call_to_action_widget( $widgets ) {
		$widgets[] = 'BeccaCore_Call_To_Action_Widget';

		return $widgets;
	}

	add_filter( 'becca_core_filter_register_widgets', 'becca_core_add_call_to_action_widget' );
}

if ( class_exists( 'QodeFrameworkWidget' ) ) {
	class BeccaCore_Call_To_Action_Widget extends QodeFrameworkWidget {

		public function map_widget() {
			$this->set_base( 'becca_call_to_action' );
			$this->set_name( esc_html__( 'Becca Call To Action', 'becca-core' ) );
			$this->set_description( esc_html__( 'Add a call to action element into widget areas', 'becca-core' ) );
			$this->set_widget_option(
				array(
					'field_type' => 'text',
					'name'       => 'custom_class',
					'title'      => esc_html__( 'Custom Class', 'becca-core' ),
				)
			);
			$this->set_widget_option(
				array(
					'field_type' => 'image',
					'name'       => 'image',
					'title'      => esc_html__( 'Image', 'becca-core' ),
				)
			);
			$this->set_widget_option(
				array(
					'field_type' => 'text',
					'name'       => 'text',
					'title'      => esc_html__( 'Text', 'becca-core' ),
				)
			);
            $this->set_widget_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'text_color',
                    'title'      => esc_html__( 'Text Color', 'becca-core' ),
                )
            );
            $this->set_widget_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'text_hover_color',
                    'title'      => esc_html__( 'Text Hover Color', 'becca-core' ),
                )
            );
			$this->set_widget_option(
				array(
					'field_type' => 'text',
					'name'       => 'link',
					'title'      => esc_html__( 'Link', 'becca-core' ),
				)
			);
			$this->set_widget_option(
				array(
					'field_type'    => 'select',
					'name'          => 'link_target',
					'title'         => esc_html__( 'Link Target', 'becca-core' ),
					'options'       => becca_core_get_select_type_options_pool( 'link_target' ),
					'default_value' => '_self',
				)
			);
		}

		public function render( $atts ) {
			$text_styles  = array();

			if ( '' !== $atts['text_color'] ) {
				$text_styles[] = '--text-color: ' . esc_attr( $atts['text_color'] );
			}
			if ( '' !== $atts['text_hover_color'] ) {
				$text_styles[] = '--text-hover-color: ' . esc_attr( $atts['text_hover_color'] );
			}

			if ( '' !== $atts['custom_class'] ) {
				$custom_class =  esc_attr($atts['custom_class']);
			}

			if ( ! empty( $atts['text'] ) ) { ?>
				<div class="qodef-call-to-action-widget <?php echo esc_attr($custom_class) ?>">
                    <div class="qodef-m-holder">
                        <?php if ( ! empty( $atts['image'] ) ) { ?>
                            <?php echo wp_get_attachment_image( $atts['image'], 'full' ); ?>
                        <?php } ?>
                        <?php if ( ! empty( $atts['link'] ) ) { ?>
                            <a href="<?php echo esc_url( $atts['link'] ); ?>" target="<?php echo esc_attr( $atts['link_target'] ); ?>">
                        <?php } ?>
                                <?php if ( isset( $atts['text'] ) && ! empty( $atts['text'] ) ) { ?>
                                    <span class="qodef-m-text-holder" <?php qode_framework_inline_style( $text_styles ); ?>>
                                        <span class="qodef-m-text"><?php echo esc_html( $atts['text'] ); ?></span>
                                        <span class="qodef-m-icon"><?php becca_core_render_svg_icon( 'button-arrow' ); ?></span>
                                    </span>
                                <?php } ?>
                        <?php if ( ! empty( $atts['link'] ) ) { ?>
                            </a>
                        <?php } ?>
                    </div>
				</div>
				<?php
			}
		}
	}
}
