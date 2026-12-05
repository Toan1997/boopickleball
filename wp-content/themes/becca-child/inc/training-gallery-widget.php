<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Boopickleball_Training_Gallery_Widget extends \Elementor\Widget_Base {
	public function get_name() {
		return 'boopickleball-training-gallery';
	}

	public function get_title() {
		return 'Boopickleball Gallery';
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_script_depends() {
		return array( 'boopickleball-photo-viewer', 'boopickleball-reviews' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'gallery', array( 'label' => 'Gallery' ) );
		$this->add_control(
			'gallery_source',
			array(
				'label'   => 'Gallery',
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'training',
				'options' => array(
					'training'   => 'Pro Player Collab Gallery',
					'activities' => 'Activities',
					'feedback'   => 'Player Feedback',
					'custom'     => 'Custom Gallery',
				),
			)
		);
		$this->add_control(
			'custom_gallery_images',
			array(
				'label'     => 'Gallery images',
				'type'      => \Elementor\Controls_Manager::GALLERY,
				'default'   => array(),
				'condition' => array( 'gallery_source' => 'custom' ),
			)
		);
		$this->add_control(
			'custom_gallery_layout',
			array(
				'label'     => 'Layout',
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'grid',
				'options'   => array( 'grid' => 'Grid', 'slider' => 'Slider' ),
				'condition' => array( 'gallery_source' => 'custom' ),
			)
		);
		$this->add_control(
			'gallery_title',
			array(
				'label'       => 'Gallery title',
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			)
		);
		$slider_conditions = array(
			'relation' => 'or',
			'terms'    => array(
				array( 'name' => 'gallery_source', 'operator' => 'in', 'value' => array( 'activities', 'feedback' ) ),
				array(
					'relation' => 'and',
					'terms'    => array(
						array( 'name' => 'gallery_source', 'operator' => '===', 'value' => 'custom' ),
						array( 'name' => 'custom_gallery_layout', 'operator' => '===', 'value' => 'slider' ),
					),
				),
			),
		);
		$this->add_control(
			'gallery_autoplay',
			array(
				'label'        => 'Autoplay photos',
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'conditions'   => $slider_conditions,
			)
		);
		$this->add_control(
			'gallery_autoplay_seconds',
			array(
				'label'      => 'Slide interval (seconds)',
				'type'       => \Elementor\Controls_Manager::NUMBER,
				'default'    => 5,
				'min'        => 1,
				'max'        => 120,
				'step'       => 1,
				'conditions' => array(
					'relation' => 'and',
					'terms'    => array(
						array( 'name' => 'gallery_autoplay', 'operator' => '===', 'value' => 'yes' ),
						$slider_conditions,
					),
				),
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$source = $this->get_settings_for_display( 'gallery_source' );

		if ( 'custom' === $source ) {
			$this->render_custom_gallery();
			return;
		}

		$attributes = array(
			'title'    => $this->get_settings_for_display( 'gallery_title' ),
			'autoplay' => $this->get_settings_for_display( 'gallery_autoplay' ),
			'interval' => $this->get_settings_for_display( 'gallery_autoplay_seconds' ),
		);
		$renderers  = array(
			'training'   => 'bp_training_gallery_shortcode',
			'activities' => 'bp_activities_gallery_shortcode',
			'feedback'   => 'bp_player_feedback_gallery_shortcode',
		);
		$render     = $renderers[ $source ] ?? $renderers['training'];
		echo $render( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	private function render_custom_gallery() {
		$settings = $this->get_settings_for_display();
		$photos   = array();
		$slider   = 'slider' === $settings['custom_gallery_layout'];
		$size     = $slider ? 'large' : 'medium_large';

		foreach ( $settings['custom_gallery_images'] as $item ) {
			$id = absint( $item['id'] ?? 0 );
			if ( ! $id || isset( $photos[ $id ] ) || ! wp_attachment_is_image( $id ) ) {
				continue;
			}

			$full  = wp_get_attachment_image_url( $id, 'full' );
			$image = wp_get_attachment_image( $id, $size, false, array( 'loading' => 'lazy', 'decoding' => 'async' ) );
			if ( $full && $image ) {
				$photos[ $id ] = array( 'full' => $full, 'image' => $image );
			}
		}

		if ( ! $photos ) {
			if ( \Elementor\Plugin::instance()->editor->is_edit_mode() ) {
				echo '<p>Select Gallery images to display this gallery.</p>';
			}
			return;
		}

		$title       = trim( $settings['gallery_title'] );
		$gallery_id  = wp_unique_id( 'bp-custom-gallery-' );
		$many_photos = count( $photos ) > 1;
		?>
		<section class="bp-row bp-custom-gallery" aria-labelledby="<?php echo esc_attr( $gallery_id ); ?>">
			<h2 id="<?php echo esc_attr( $gallery_id ); ?>"><?php echo esc_html( '' === $title ? 'Photo Gallery' : $title ); ?></h2>
			<?php if ( $slider ) : ?>
				<div class="bp-gallery-slider" data-gallery-autoplay="<?php echo $many_photos && 'yes' === $settings['gallery_autoplay'] ? 'yes' : ''; ?>" data-gallery-interval="<?php echo esc_attr( bp_gallery_autoplay_seconds( $settings['gallery_autoplay_seconds'] ) ); ?>">
			<?php endif; ?>
			<div class="<?php echo $slider ? 'bp-gallery-track' : 'bp-collab-photos'; ?>" <?php if ( $slider && $many_photos ) : ?>tabindex="0" role="group" aria-label="Gallery photos"<?php endif; ?>>
				<?php foreach ( array_values( $photos ) as $index => $photo ) : ?>
					<a class="<?php echo $slider ? 'bp-gallery-slide' : 'bp-collab-photo'; ?>" href="<?php echo esc_url( $photo['full'] ); ?>" data-bp-lightbox="<?php echo esc_url( $photo['full'] ); ?>" data-elementor-open-lightbox="no" aria-label="<?php echo esc_attr( sprintf( 'View photo %d', $index + 1 ) ); ?>">
						<?php echo $photo['image']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endforeach; ?>
			</div>
			<?php if ( $slider ) : ?>
					<?php if ( $many_photos ) : ?>
						<div class="bp-gallery-controls" data-gallery-controls>
							<button type="button" class="bp-gallery-arrow" data-gallery-prev aria-label="Previous photos">&#8592;</button>
							<button type="button" class="bp-gallery-arrow" data-gallery-next aria-label="Next photos">&#8594;</button>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</section>
		<?php
	}
}
