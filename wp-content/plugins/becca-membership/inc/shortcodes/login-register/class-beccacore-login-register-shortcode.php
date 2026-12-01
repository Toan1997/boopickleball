<?php

if ( ! function_exists( 'becca_core_add_login_register_shortcode' ) ) {
    /**
     * Function that add shortcode into shortcodes list for registration
     *
     * @param array $shortcodes
     *
     * @return array
     */
    function becca_core_add_login_register_shortcode( $shortcodes ) {
        $shortcodes[] = 'BeccaCore_Login_Register_Shortcode';

        return $shortcodes;
    }

    add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_login_register_shortcode' );
}

if ( class_exists( 'BeccaCore_Shortcode' ) ) {
    class BeccaCore_Login_Register_Shortcode extends BeccaCore_Shortcode {

        public function map_shortcode() {
            $this->set_shortcode_path( BECCA_MEMBERSHIP_SHORTCODES_URL_PATH . '/login-register' );
            $this->set_base( 'becca_core_login_register' );
            $this->set_name( esc_html__( 'Login / Register', 'becca-core' ) );
            $this->set_description( esc_html__( 'Shortcode that displays Login or Register form.', 'becca-core' ) );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'custom_class',
                    'title'      => esc_html__( 'Custom Class', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'hidden',
                    'name'          => 'is_widget',
                    'title'         => esc_html__( 'Is Widget', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'yes_no', false ),
                    'default_value' => 'yes',
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'show_form',
                    'title'         => esc_html__( 'Show Form', 'becca-core' ),
                    'options'       => array(
                        'login'    => esc_html__( 'Login', 'becca-core' ),
                        'register' => esc_html__( 'Register', 'becca-core' ),
                    ),
                    'default_value' => 'login',
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'text',
                    'name'          => 'register_heading',
                    'title'         => esc_html__( 'Register Heading', 'becca-core' ),
                    'default_value' => esc_html__( 'Sign in Today, and Create Magic', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'text',
                    'name'          => 'login_heading',
                    'title'         => esc_html__( 'Login Heading', 'becca-core' ),
                    'default_value' => esc_html__( 'Log in to your account', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'use_full_width',
                    'title'         => esc_html__( 'Use Full Width', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'yes_no', false ),
                    'default_value' => 'yes',
                    'group'         => esc_html__( 'Content Style', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'hide_info_text',
                    'title'         => esc_html__( 'Hide Info Text', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'yes_no', false ),
                    'default_value' => 'yes',
                    'group'         => esc_html__( 'Content Style', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'holder_background',
                    'title'      => esc_html__( 'Holder Background', 'becca-core' ),
                    'group'      => esc_html__( 'Content Style', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'background_blur',
                    'title'         => esc_html__( 'Background Blur', 'becca-core' ),
                    'description'   => esc_html__( 'In order for backdrop filter to work, you need to set background color with transparency.', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'yes_no', false ),
                    'default_value' => 'yes',
                    'group'         => esc_html__( 'Content Style', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'border_radius',
                    'title'         => esc_html__( 'Border Radius', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'yes_no', false ),
                    'default_value' => 'yes',
                    'group'         => esc_html__( 'Content Style', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'show_border',
                    'title'         => esc_html__( 'Show Border', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'yes_no', false ),
                    'default_value' => 'yes',
                    'group'         => esc_html__( 'Content Style', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'border_color',
                    'title'      => esc_html__( 'Border Color', 'becca-core' ),
                    'group'      => esc_html__( 'Content Style', 'becca-core' ),
                    'dependency' => array(
                        'show' => array(
                            'show_border' => array(
                                'values'        => 'yes',
                                'default_value' => 'yes',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'box_shadow',
                    'title'         => esc_html__( 'Box Shadow', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'yes_no', false ),
                    'default_value' => 'yes',
                    'group'         => esc_html__( 'Content Style', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'box_shadow_color',
                    'title'      => esc_html__( 'Box Shadow Color', 'becca-core' ),
                    'group'      => esc_html__( 'Content Style', 'becca-core' ),
                    'dependency' => array(
                        'show' => array(
                            'box_shadow' => array(
                                'values'        => 'yes',
                                'default_value' => 'yes',
                            ),
                        ),
                    ),
                )
            );
        }

        public function render( $options, $content = null ) {
            parent::render( $options );
            $atts = $this->get_atts();

            $atts['holder_classes'] = $this->get_holder_classes( $atts );
            $atts['holder_styles']  = $this->get_holder_styles( $atts );

            return becca_membership_get_template_part( 'shortcodes/login-register', 'templates/login-register', '', $atts );
        }

        private function get_holder_classes( $atts ) {
            $holder_classes = $this->init_holder_classes();

            $holder_classes[] = 'qodef-login-register';
            $holder_classes[] = ! empty( $atts['show_form'] ) ? 'qodef-show-form--' . $atts['show_form'] : '';
            $holder_classes[] = ! empty( $atts['hide_info_text'] ) ? 'qodef-info-text--' . $atts['hide_info_text'] : '';
            $holder_classes[] = ! empty( $atts['use_full_width'] ) ? 'qodef-use-full-width--' . $atts['use_full_width'] : '';
            $holder_classes[] = ! empty( $atts['background_blur'] ) ? 'qodef-background-blur--' . $atts['background_blur'] : '';
            $holder_classes[] = ! empty( $atts['border_radius'] ) ? 'qodef-border-radius--' . $atts['border_radius'] : '';
            $holder_classes[] = ! empty( $atts['show_border'] ) ? 'qodef-border--' . $atts['show_border'] : '';
            $holder_classes[] = ! empty( $atts['box_shadow'] ) ? 'qodef-box-shadow--' . $atts['box_shadow'] : '';

            return implode( ' ', $holder_classes );
        }

        private function get_holder_styles( $atts ) {
            $styles = array();

            if ( ! empty( $atts['holder_background'] ) ) {
                $styles[] = 'background-color: ' . $atts['holder_background'];
            }

            if ( ! empty( $atts['border_color'] ) ) {
                $styles[] = 'border-color: ' . $atts['border_color'];
            }

            if ( ! empty( $atts['box_shadow_color'] ) ) {
                $styles[] = '--qode-box-shadow-color: ' . $atts['box_shadow_color'];
            }

            return $styles;
        }
    }
}
