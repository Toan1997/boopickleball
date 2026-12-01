<?php

class BeccaCore_Elementor_Section_Handler {
	private static $instance;
	public $sections = array();
	public $columns = array();

	public function __construct() {
		// section extension
		add_action( 'elementor/element/section/_section_responsive/after_section_end', array(
			$this,
			'render_parallax_options'
		), 10, 2 );
		add_action( 'elementor/element/section/_section_responsive/after_section_end', array(
			$this,
			'render_custom_cursor_options'
		), 10, 2 );
		add_action( 'elementor/element/section/_section_responsive/after_section_end', array(
			$this,
			'render_offset_options'
		), 10, 2 );
		add_action( 'elementor/element/section/_section_responsive/after_section_end', array(
			$this,
			'render_grid_options'
		), 10, 2 );
		add_action( 'elementor/element/section/_section_responsive/after_section_end', array(
			$this,
			'render_section_line_animation_options'
		), 10, 2 );
		add_action( 'elementor/element/section/_section_responsive/after_section_end', array(
			$this,
			'render_angled_shape_in_background_options'
		), 10, 2 );
		add_action( 'elementor/element/section/_section_responsive/after_section_end', array(
			$this,
			'render_angled_shape_bottom_in_background_options'
		), 10, 2 );
		add_action( 'elementor/frontend/section/before_render', array( $this, 'section_before_render' ) );
		add_action( 'elementor/frontend/element/before_render', array( $this, 'section_before_render' ) );

		// column extension
		add_action( 'elementor/element/column/_section_responsive/after_section_end', array(
			$this,
			'render_background_text_options'
		), 10, 2 );
		add_action( 'elementor/frontend/column/before_render', array( $this, 'column_before_render' ) );
		add_action( 'elementor/frontend/element/before_render', array( $this, 'column_before_render' ) );

		// common stuff
		add_action( 'elementor/frontend/before_enqueue_styles', array( $this, 'enqueue_styles' ), 9 );
		add_action( 'elementor/frontend/before_enqueue_scripts', array( $this, 'enqueue_scripts' ), 9 );
	}

	/**
	 * @return BeccaCore_Elementor_Section_Handler
	 */
	public static function get_instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	// section extension
	public function render_parallax_options( $section, $args ) {
		$section->start_controls_section(
			'qodef_parallax',
			array(
				'label' => esc_html__( 'Becca Parallax', 'becca-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
			)
		);

		$section->add_control(
			'qodef_parallax_type',
			array(
				'label'       => esc_html__( 'Enable Parallax', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'no',
				'options'     => array(
					'no'       => esc_html__( 'No', 'becca-core' ),
					'parallax' => esc_html__( 'Yes', 'becca-core' ),
				),
				'render_type' => 'template',
			)
		);

		$section->add_control(
			'qodef_parallax_image',
			array(
				'label'       => esc_html__( 'Parallax Background Image', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'condition'   => array(
					'qodef_parallax_type' => 'parallax',
				),
				'render_type' => 'template',
			)
		);

		$section->end_controls_section();
	}

	public function render_custom_cursor_options( $section, $args ) {
		$section->start_controls_section(
			'qodef_custom_cursor',
			array(
				'label' => esc_html__( 'Becca Custom Cursor', 'becca-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
			)
		);

		$section->add_control(
			'qodef_custom_cursor_show',
			array(
				'label'        => esc_html__( 'Show Custom Cursor On This Section', 'becca-core' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'description' => esc_html__('Please note that custom cursor option should be enebled in global or page option','becca-core' ),
				'options'      => array(
					'deactivate' => esc_html__( 'No', 'becca-core' ),
					'activate'   => esc_html__( 'Yes', 'becca-core' ),
				),
				'default'      => 'deactivate',
				'prefix_class' => 'qodef-custom-cursor--',
			)
		);
		$section->end_controls_section();
	}

	public function render_offset_options( $section, $args ) {
		$section->start_controls_section(
			'qodef_offset',
			array(
				'label' => esc_html__( 'Becca Offset Image', 'becca-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
			)
		);

		$section->add_control(
			'qodef_offset_type',
			array(
				'label'       => esc_html__( 'Enable Offset Image', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'no',
				'options'     => array(
					'no'     => esc_html__( 'No', 'becca-core' ),
					'offset' => esc_html__( 'Yes', 'becca-core' ),
				),
				'render_type' => 'template',
			)
		);

		$section->add_control(
			'qodef_offset_image',
			array(
				'label'       => esc_html__( 'Offset Image', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'condition'   => array(
					'qodef_offset_type' => 'offset',
				),
				'render_type' => 'template',
			)
		);

		$section->add_control(
			'qodef_offset_parallax',
			array(
				'label'       => esc_html__( 'Enable Offset Parallax', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'condition'   => array(
					'qodef_offset_type' => 'offset',
				),
				'default'     => 'no',
				'options'     => array(
					'default' => esc_html__( 'Default', 'becca-core' ),
					'no'      => esc_html__( 'No', 'becca-core' ),
					'yes'     => esc_html__( 'Yes', 'becca-core' ),
				),
				'render_type' => 'template',
			)
		);

		$section->add_control(
			'qodef_offset_vertical_anchor',
			array(
				'label'       => esc_html__( 'Offset Image Vertical Anchor', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'top',
				'options'     => array(
					'top'    => esc_html__( 'Top', 'becca-core' ),
					'bottom' => esc_html__( 'Bottom', 'becca-core' ),
				),
				'condition'   => array(
					'qodef_offset_type' => 'offset',
				),
				'render_type' => 'template',
			)
		);

		$section->add_control(
			'qodef_offset_vertical_position',
			array(
				'label'       => esc_html__( 'Offset Image Vertical Position', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '25%',
				'condition'   => array(
					'qodef_offset_type' => 'offset',
				),
				'render_type' => 'template',
			)
		);

		$section->add_control(
			'qodef_offset_horizontal_anchor',
			array(
				'label'       => esc_html__( 'Offset Image Horizontal Anchor', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'left',
				'options'     => array(
					'left'  => esc_html__( 'Left', 'becca-core' ),
					'right' => esc_html__( 'Right', 'becca-core' ),
				),
				'condition'   => array(
					'qodef_offset_type' => 'offset',
				),
				'render_type' => 'template',
			)
		);

		$section->add_control(
			'qodef_offset_horizontal_position',
			array(
				'label'       => esc_html__( 'Offset Image Horizontal Position', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '25%',
				'condition'   => array(
					'qodef_offset_type' => 'offset',
				),
				'render_type' => 'template',
			)
		);

		$section->end_controls_section();
	}

	public function render_grid_options( $section, $args ) {
		$section->start_controls_section(
			'qodef_grid_row',
			array(
				'label' => esc_html__( 'Becca Grid', 'becca-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
			)
		);

		$section->add_control(
			'qodef_enable_grid_row',
			array(
				'label'        => esc_html__( 'Make this row "In Grid"', 'becca-core' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => '',
				'options'      => array(
					''     => esc_html__( 'No', 'becca-core' ),
					'grid' => esc_html__( 'Yes', 'becca-core' ),
				),
				'prefix_class' => 'qodef-elementor-content-',
			)
		);

		$section->add_control(
			'qodef_grid_row_behavior',
			array(
				'label'        => esc_html__( 'Grid Row Behavior', 'becca-core' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => '',
				'options'      => array(
					''      => esc_html__( 'Default', 'becca-core' ),
					'right' => esc_html__( 'Extend Grid Right', 'becca-core' ),
					'left'  => esc_html__( 'Extend Grid Left', 'becca-core' ),
				),
				'condition'    => array(
					'qodef_enable_grid_row' => 'grid',
				),
				'prefix_class' => 'qodef-extended-grid qodef-extended-grid--',
			)
		);

		$section->add_control(
			'qodef_grid_row_behavior_disable_below',
			[
				'label'        => esc_html__( 'Grid Row Behavior Disable Below', 'becca-core' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => '',
				'options'      => [
					''     => esc_html__( 'Default', 'becca-core' ),
					'1440' => esc_html__( 'Screen Size 1440', 'becca-core' ),
					'1366' => esc_html__( 'Screen Size 1366', 'becca-core' ),
					'1024' => esc_html__( 'Screen Size 1024', 'becca-core' ),
					'768'  => esc_html__( 'Screen Size 768', 'becca-core' ),
					'680'  => esc_html__( 'Screen Size 680', 'becca-core' ),
					'480'  => esc_html__( 'Screen Size 480', 'becca-core' ),
				],
				'condition'    => [
					'qodef_enable_grid_row' => 'grid',
				],
				'prefix_class' => 'qodef-extended-grid-disabled--',
			]
		);

		$section->end_controls_section();
	}

	public function render_angled_shape_in_background_options( $section, $args ) {
		$section->start_controls_section(
			'qodef_angled_shape_top',
			[
				'label' => esc_html__( 'Angled Top Shape in Background', 'becca-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
			]
		);

		$section->add_control(
			'qodef_enable_angled_shape_top',
			[
				'label'        => esc_html__( 'Enable Top Shape', 'becca-core' ),
				'type'         => Elementor\Controls_Manager::SELECT,
				'default'      => 'no',
				'options'      => [
					'no'  => esc_html__( 'No', 'becca-core' ),
					'yes' => esc_html__( 'Yes', 'becca-core' ),
				],
				'render_type'  => 'template',
				'prefix_class' => 'qodef-angled-shape-top-'
			]
		);

		$section->add_control(
			'qodef_angled_shape_top_fill',
			[
				'label'       => esc_html__( 'Top Shape Color', 'becca-core' ),
				'type'        => Elementor\Controls_Manager::COLOR,
				'condition'   => [
					'qodef_enable_angled_shape_top' => 'yes'
				],
				'render_type' => 'template'
			]
		);

		$section->add_control(
			'qodef_angled_shape_top_svg_shape',
			array(
				'label'       => esc_html__( 'Top SVG Shape', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'shape-1',
				'options'     => array(
					'shape-1' => esc_html__( 'Shape One', 'becca-core' ),
					'shape-2' => esc_html__( 'Shape Two', 'becca-core' ),
					'shape-3' => esc_html__( 'Shape Three', 'becca-core' ),
					'shape-4' => esc_html__( 'Shape Four', 'becca-core' ),
				),
				'condition'   => array(
					'qodef_enable_angled_shape_top' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$section->end_controls_section();
	}

	public function render_angled_shape_bottom_in_background_options( $section, $args ) {
		$section->start_controls_section(
			'qodef_angled_shape_bottom',
			[
				'label' => esc_html__( 'Angled Bottom Shape in Background', 'becca-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
			]
		);

		$section->add_control(
			'qodef_enable_angled_shape_bottom',
			[
				'label'        => esc_html__( 'Enable Bottom Shape', 'becca-core' ),
				'type'         => Elementor\Controls_Manager::SELECT,
				'default'      => 'no',
				'options'      => [
					'no'  => esc_html__( 'No', 'becca-core' ),
					'yes' => esc_html__( 'Yes', 'becca-core' ),
				],
				'render_type'  => 'template',
				'prefix_class' => 'qodef-angled-shape-bottom-'
			]
		);

		$section->add_control(
			'qodef_angled_shape_bottom_fill',
			[
				'label'       => esc_html__( 'Bottom Shape Color', 'becca-core' ),
				'type'        => Elementor\Controls_Manager::COLOR,
				'condition'   => [
					'qodef_enable_angled_shape_bottom' => 'yes'
				],
				'render_type' => 'template'
			]
		);

		$section->add_control(
			'qodef_angled_shape_bottom_svg_shape',
			array(
				'label'       => esc_html__( 'Bottom SVG Shape', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'shape-1',
				'options'     => array(
					'shape-1' => esc_html__( 'Shape One', 'becca-core' ),
					'shape-2' => esc_html__( 'Shape Two', 'becca-core' ),
					'shape-3' => esc_html__( 'Shape Three', 'becca-core' ),
					'shape-4' => esc_html__( 'Shape Four', 'becca-core' ),
				),
				'condition'   => array(
					'qodef_enable_angled_shape_bottom' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$section->end_controls_section();
	}

	public function render_section_line_animation_options( $section, $args ) {
		$section->start_controls_section(
			'qodef_line',
			[
				'label' => esc_html__( 'Becca Line Animation', 'becca-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
			]
		);

		$section->add_control(
			'qodef_enable_section_line_animation',
			[
				'label'        => esc_html__( 'Enable Line Animation', 'becca-core' ),
				'type'         => Elementor\Controls_Manager::SELECT,
				'default'      => 'no',
				'options'      => [
					'no'  => esc_html__( 'No', 'becca-core' ),
					'yes' => esc_html__( 'Yes', 'becca-core' ),
				],
				'render_type'  => 'template',
				'prefix_class' => 'qodef-section-line-animation-holder-'
			]
		);

		$section->add_control(
			'qodef_line_animation_alignment',
			array(
				'label'        => esc_html__( 'Line Animation Alignment', 'becca-core' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => 'left',
				'options'      => array(
					'left'   => esc_html__( 'Left', 'becca-core' ),
					'right'  => esc_html__( 'Right', 'becca-core' ),
					'center' => esc_html__( 'Center', 'becca-core' ),
				),
				'condition'    => array(
					'qodef_enable_section_line_animation' => 'yes',
				),
				'prefix_class' => 'qodef-line-animation-alignment--',
			)
		);

		$section->add_control(
			'qodef_section_line_animation_svg',
			[
				'label'       => esc_html__( 'SVG', 'becca-core' ),
				'type'        => Elementor\Controls_Manager::TEXTAREA,
				'condition'   => [
					'qodef_enable_section_line_animation' => 'yes'
				],
				'render_type' => 'template'
			]
		);

		$section->add_control(
			'qodef_section_line_animation_fill_color',
			[
				'label'       => esc_html__( 'Fill Color (default is #ffffff)', 'becca-core' ),
				'type'        => Elementor\Controls_Manager::COLOR,
				'default'     => '#ffffff',
				'condition'   => [
					'qodef_enable_section_line_animation' => 'yes'
				],
				'render_type' => 'template'
			]
		);

		$section->add_control(
			'qodef_section_line_drawing_animation_duration',
			[
				'label'       => esc_html__( 'Drawing Animation (in seconds)', 'becca-core' ),
				'type'        => Elementor\Controls_Manager::TEXT,
				'default'     => '1.9',
				'condition'   => [
					'qodef_enable_section_line_animation' => 'yes'
				],
				'render_type' => 'template'
			]
		);

		$section->add_control(
			'qodef_section_line_animation_appear_percentage',
			[
				'label'       => esc_html__( 'Appear Percentage (0.3 -> 30%, max is 1)', 'becca-core' ),
				'type'        => Elementor\Controls_Manager::TEXT,
				'default'     => '0.3',
				'condition'   => [
					'qodef_enable_section_line_animation' => 'yes'
				],
				'render_type' => 'template'
			]
		);

		$section->end_controls_section();
	}

	public function section_before_render( $widget ) {
		$data     = $widget->get_data();
		$type     = isset( $data['elType'] ) ? $data['elType'] : 'section';
		$settings = $data['settings'];

		if ( 'section' === $type ) {
			if ( isset( $settings['qodef_parallax_type'] ) && 'parallax' === $settings['qodef_parallax_type'] ) {
				$parallax_type  = $widget->get_settings_for_display( 'qodef_parallax_type' );
				$parallax_image = $widget->get_settings_for_display( 'qodef_parallax_image' );

				if ( ! in_array( $data['id'], $this->sections, true ) ) {
					$this->sections[ $data['id'] ][] = array(
						'parallax_type'  => $parallax_type,
						'parallax_image' => $parallax_image,
					);
				}
			}

			if ( isset( $settings['qodef_offset_type'] ) && 'offset' === $settings['qodef_offset_type'] ) {
				$offset_type                = $widget->get_settings_for_display( 'qodef_offset_type' );
				$offset_image               = $widget->get_settings_for_display( 'qodef_offset_image' );
				$offset_parallax            = $widget->get_settings_for_display( 'qodef_offset_parallax' );
				$offset_vertical_anchor     = $widget->get_settings_for_display( 'qodef_offset_vertical_anchor' );
				$offset_vertical_position   = $widget->get_settings_for_display( 'qodef_offset_vertical_position' );
				$offset_horizontal_anchor   = $widget->get_settings_for_display( 'qodef_offset_horizontal_anchor' );
				$offset_horizontal_position = $widget->get_settings_for_display( 'qodef_offset_horizontal_position' );

				if ( ! in_array( $data['id'], $this->sections, true ) ) {
					$this->sections[ $data['id'] ][] = array(
						'offset_type'                => $offset_type,
						'offset_image'               => $offset_image,
						'offset_parallax'            => $offset_parallax,
						'offset_vertical_anchor'     => $offset_vertical_anchor,
						'offset_vertical_position'   => $offset_vertical_position,
						'offset_horizontal_anchor'   => $offset_horizontal_anchor,
						'offset_horizontal_position' => $offset_horizontal_position,
					);
				}
			}

			if ( isset( $settings['qodef_section_line_animation_svg'] ) && $settings['qodef_section_line_animation_svg'] !== '' && isset( $settings['qodef_enable_section_line_animation'] ) && $settings['qodef_enable_section_line_animation'] == 'yes' ) {
				$section_line_animation_svg               = $widget->get_settings_for_display( 'qodef_section_line_animation_svg' );
				$section_line_animation_fill_color        = $widget->get_settings_for_display( 'qodef_section_line_animation_fill_color' );
				$section_line_drawing_animation           = $widget->get_settings_for_display( 'qodef_section_line_drawing_animation_duration' );
				$section_line_animation_appear_percentage = $widget->get_settings_for_display( 'qodef_section_line_animation_appear_percentage' );

				if ( ! in_array( $data['id'], $this->sections, true ) ) {
					$this->sections[ $data['id'] ][] = array(
						'section_line_animation_svg'               => $section_line_animation_svg,
						'section_line_animation_fill_color'        => $section_line_animation_fill_color,
						'section_line_drawing_animation_duration'           => $section_line_drawing_animation,
						'section_line_animation_appear_percentage' => $section_line_animation_appear_percentage,
					);
				}
			}

			if ( isset( $settings['qodef_enable_angled_shape_top'] ) && $settings['qodef_enable_angled_shape_top'] == 'yes' ) {
				$angled_shape_top_fill      = $widget->get_settings_for_display( 'qodef_angled_shape_top_fill' );
				$angled_shape_top_svg_shape = $widget->get_settings_for_display( 'qodef_angled_shape_top_svg_shape' );
				$enable_angled_shape_top    = $widget->get_settings_for_display( 'qodef_enable_angled_shape_top' );

				if ( ! in_array( $data['id'], $this->sections, true ) ) {
					$this->sections[ $data['id'] ][] = array(
						'angled_shape_top_fill'      => $angled_shape_top_fill,
						'angled_shape_top_svg_shape' => $angled_shape_top_svg_shape,
						'enable_angled_shape_top'    => $enable_angled_shape_top,
					);
				}
			}

			if ( isset( $settings['qodef_enable_angled_shape_bottom'] ) && $settings['qodef_enable_angled_shape_bottom'] == 'yes' ) {
				$angled_shape_bottom_fill      = $widget->get_settings_for_display( 'qodef_angled_shape_bottom_fill' );
				$angled_shape_bottom_svg_shape = $widget->get_settings_for_display( 'qodef_angled_shape_bottom_svg_shape' );
				$enable_angled_shape_bottom    = $widget->get_settings_for_display( 'qodef_enable_angled_shape_bottom' );

				if ( ! in_array( $data['id'], $this->sections, true ) ) {
					$this->sections[ $data['id'] ][] = array(
						'angled_shape_bottom_fill'      => $angled_shape_bottom_fill,
						'angled_shape_bottom_svg_shape' => $angled_shape_bottom_svg_shape,
						'enable_angled_shape_bottom'    => $enable_angled_shape_bottom,
					);
				}
			}
		}
	}

	// column extension
	public function render_background_text_options( $column, $args ) {
		$column->start_controls_section(
			'qodef_background_text_holder',
			array(
				'label' => esc_html__( 'Becca Core Background Text', 'becca-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
			)
		);

		$column->add_control(
			'qodef_background_text_enable',
			array(
				'label'       => esc_html__( 'Enable Background Text', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'no',
				'options'     => array(
					'no'  => esc_html__( 'No', 'becca-core' ),
					'yes' => esc_html__( 'Yes', 'becca-core' ),
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text',
			array(
				'label'       => esc_html__( 'Text', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_color',
			array(
				'label'       => esc_html__( 'Text Color', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_size',
			array(
				'label'       => esc_html__( 'Text Size (px)', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_size_1440',
			array(
				'label'       => esc_html__( 'Text Size - between 1440 and 1367 (px)', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_size_1366',
			array(
				'label'       => esc_html__( 'Text Size - between 1366 and 1025 (px)', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_size_1024',
			array(
				'label'       => esc_html__( 'Text Size - below 1024 (px)', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_vertical_offset',
			array(
				'label'       => esc_html__( 'Vertical Offset (px)', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_vertical_offset_1440',
			array(
				'label'       => esc_html__( 'Vertical Offset - between 1440 and 1367 (px)', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_vertical_offset_1366',
			array(
				'label'       => esc_html__( 'Vertical Offset - between 1366 and 1025 (px)', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_vertical_offset_1024',
			array(
				'label'       => esc_html__( 'Vertical Offset - below 1024 (px)', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_horizontal_align',
			array(
				'label'       => esc_html__( 'Horizontal Align', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'flex-start',
				'options'     => array(
					'flex-start' => esc_html__( 'Left', 'becca-core' ),
					'center'     => esc_html__( 'Center', 'becca-core' ),
					'flex-end'   => esc_html__( 'Right', 'becca-core' ),
				),
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_vertical_align',
			array(
				'label'       => esc_html__( 'Vertical Align', 'becca-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'flex-start',
				'options'     => array(
					'flex-start' => esc_html__( 'Top', 'becca-core' ),
					'center'     => esc_html__( 'Middle', 'becca-core' ),
					'flex-end'   => esc_html__( 'Bottom', 'becca-core' ),
				),
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->end_controls_section();
	}

	public function column_before_render( $widget ) {
		$data     = $widget->get_data();
		$type     = isset( $data['elType'] ) ? $data['elType'] : 'column';
		$settings = $data['settings'];

		if ( 'column' === $type ) {
			if ( isset( $settings['qodef_background_text_enable'] ) && 'yes' === $settings['qodef_background_text_enable'] ) {
				$background_text                      = $widget->get_settings_for_display( 'qodef_background_text' );
				$background_text_color                = $widget->get_settings_for_display( 'qodef_background_text_color' );
				$background_text_size                 = $widget->get_settings_for_display( 'qodef_background_text_size' );
				$background_text_size_1440            = $widget->get_settings_for_display( 'qodef_background_text_size_1440' );
				$background_text_size_1366            = $widget->get_settings_for_display( 'qodef_background_text_size_1366' );
				$background_text_size_1024            = $widget->get_settings_for_display( 'qodef_background_text_size_1024' );
				$background_text_vertical_offset      = $widget->get_settings_for_display( 'qodef_background_text_vertical_offset' );
				$background_text_vertical_offset_1440 = $widget->get_settings_for_display( 'qodef_background_text_vertical_offset_1440' );
				$background_text_vertical_offset_1366 = $widget->get_settings_for_display( 'qodef_background_text_vertical_offset_1366' );
				$background_text_vertical_offset_1024 = $widget->get_settings_for_display( 'qodef_background_text_vertical_offset_1024' );
				$background_text_horizontal_align     = $widget->get_settings_for_display( 'qodef_background_text_horizontal_align' );
				$background_text_vertical_align       = $widget->get_settings_for_display( 'qodef_background_text_vertical_align' );

				if ( ! in_array( $data['id'], $this->columns, true ) ) {
					$this->columns[ $data['id'] ] = array(
						$background_text,
						$background_text_color,
						$background_text_size,
						$background_text_size_1440,
						$background_text_size_1366,
						$background_text_size_1024,
						$background_text_vertical_offset,
						$background_text_vertical_offset_1440,
						$background_text_vertical_offset_1366,
						$background_text_vertical_offset_1024,
						$background_text_horizontal_align,
						$background_text_vertical_align,
					);
				}

				$widget->add_render_attribute( '_wrapper', 'class', 'qodef-background-text' );
			}
		}
	}

	// common stuff
	public function enqueue_styles() {
		wp_enqueue_style( 'becca-core-elementor', BECCA_CORE_PLUGINS_URL_PATH . '/elementor/assets/css/elementor.min.css' );
	}

	public function enqueue_scripts() {
		wp_enqueue_script( 'becca-core-elementor', BECCA_CORE_PLUGINS_URL_PATH . '/elementor/assets/js/elementor.min.js', array(
			'jquery',
			'elementor-frontend'
		) );

		$elementor_global_vars = array(
			'elementorSectionHandler' => $this->sections,
			'elementorColumnHandler'  => $this->columns,
		);

		wp_localize_script(
			'becca-core-elementor',
			'qodefElementorGlobal',
			array(
				'vars' => $elementor_global_vars,
			)
		);
	}
}

if ( ! function_exists( 'becca_core_init_elementor_section_handler' ) ) {
	/**
	 * Function that initialize main page builder handler
	 */
	function becca_core_init_elementor_section_handler() {
		BeccaCore_Elementor_Section_Handler::get_instance();
	}

	add_action( 'init', 'becca_core_init_elementor_section_handler', 1 );
}
