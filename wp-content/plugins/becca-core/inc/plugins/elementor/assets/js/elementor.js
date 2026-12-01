(function ($) {
	'use strict';

	$( window ).on(
		'elementor/frontend/init',
		function () {
			// shortcodes
			qodefElementorShortcodes.init();

			// section extension
			qodefElementorSection.init();
			elementorSection.init();

			// column extension
			qodefElementorColumn.init();
			elementorColumn.init();
		}
	);

	// shortcodes
	var qodefElementorShortcodes = {
		init           : function () {
			var isEditMode = Boolean( elementorFrontend.isEditMode() );

			if (isEditMode) {
				for (var key in qodefCore.shortcodes) {
					for (var keyChild in qodefCore.shortcodes[key]) {
						qodefElementorShortcodes.reInitShortcode( key, keyChild );
					}
				}
			}
		},
		reInitShortcode: function (key, keyChild) {
			elementorFrontend.hooks.addAction(
				'frontend/element_ready/' + key + '.default',
				function (e) {

					// check if object doesn't exist and print the module where is the error
					if (typeof qodefCore.shortcodes[key][keyChild] === 'undefined') {
						console.log( keyChild );
					} else if (typeof qodefCore.shortcodes[key][keyChild].initSlider === 'function' && e.find( '.qodef-instagram-swiper-container' ).length) {
						qodefCore.shortcodes[key][keyChild].initSlider( e.find( '.qodef-instagram-swiper-container' ), false );
					} else if (typeof qodefCore.shortcodes[key][keyChild].initSlider === 'function' && e.find( '.qodef-swiper-container' ).length) {
						qodefCore.shortcodes[key][keyChild].initSlider( e.find( '.qodef-swiper-container' ) );
					} else if (typeof qodefCore.shortcodes[key][keyChild].initPopup === 'function' && e.find( '.qodef-magnific-popup' ).length) {
						qodefCore.shortcodes[key][keyChild].initPopup( e.find( '.qodef-magnific-popup' ) );
					} else if (typeof qodefCore.shortcodes[key][keyChild].initItem === 'function' && e.find( '.qodef-shortcode' ).length) {
						qodefCore.shortcodes[key][keyChild].initItem( e.find( '.qodef-shortcode' ) );
					} else {
						qodefCore.shortcodes[key][keyChild].init();
					}
				}
			);
		}
	};

	// section extension
	var qodefElementorSection = {
		init: function () {
			elementorFrontend.hooks.addAction( 'frontend/element_ready/section', elementorSection.init );
		}
	};

	var elementorSection = {
		init          : function ($scope) {
			var $target     = $scope,
				isEditMode  = Boolean( elementorFrontend.isEditMode() ),
				settings    = [],
				sectionData = {};

			if (isEditMode && typeof $scope !== 'undefined') {

				// generate options when in admin
				var editorElements = window.elementor.elements,
					sectionId      = $target.data( 'id' ),
					isInnerSection = $target.hasClass( 'elementor-inner-section' );

				$.each(
					editorElements.models,
					function (index, object) {

						if ( sectionId == object.id ) {
							sectionData = object.attributes.settings.attributes;
						} else if ( isInnerSection && typeof object.attributes.elements.models !== 'undefined' && object.attributes.elements.models.length ) {

							$.each(
								object.attributes.elements.models,
								function ( index, innerObject ) {

									if ( typeof innerObject.attributes.elements.models[0] !== 'undefined' && typeof innerObject.attributes.elements.models[0].attributes.settings.attributes !== 'undefined' && sectionId == innerObject.attributes.elements.models[0].attributes.id ) {
										sectionData = innerObject.attributes.elements.models[0].attributes.settings.attributes;
									}
								}
							);
						}
					}
				);

				// parallax options
				if (typeof sectionData.qodef_parallax_type !== 'undefined') {
					settings['enable_parallax'] = sectionData.qodef_parallax_type;
				}

				if (typeof sectionData.qodef_parallax_image !== 'undefined' && sectionData.qodef_parallax_image['url']) {
					settings['parallax_image_url'] = sectionData.qodef_parallax_image['url'];
				}

				// offset options
				if (typeof sectionData.qodef_offset_type !== 'undefined') {
					settings['enable_offset'] = sectionData.qodef_offset_type;
				}

				if (typeof sectionData.qodef_offset_image !== 'undefined' && sectionData.qodef_offset_image['url']) {
					settings['offset_image_url'] = sectionData.qodef_offset_image['url'];
				}

				if (typeof sectionData.qodef_offset_parallax !== 'undefined') {
					settings['offset_parallax'] = sectionData.qodef_offset_parallax;
				}

				if (typeof sectionData.qodef_offset_vertical_anchor !== 'undefined') {
					settings['offset_vertical_anchor'] = sectionData.qodef_offset_vertical_anchor;
				}

				if (typeof sectionData.qodef_offset_vertical_position !== 'undefined') {
					settings['offset_vertical_position'] = sectionData.qodef_offset_vertical_position;
				}

				if (typeof sectionData.qodef_offset_horizontal_anchor !== 'undefined') {
					settings['offset_horizontal_anchor'] = sectionData.qodef_offset_horizontal_anchor;
				}

				if (typeof sectionData.qodef_offset_horizontal_position !== 'undefined') {
					settings['offset_horizontal_position'] = sectionData.qodef_offset_horizontal_position;
				}

				// Line animations
				if ( typeof sectionData.qodef_enable_section_line_animation !== 'undefined' ) {
					settings['enable_section_line_animation'] = sectionData.qodef_enable_section_line_animation;
				}

				if ( typeof sectionData.qodef_section_line_animation_svg !== 'undefined' ) {
					settings['section_line_animation_svg'] = sectionData.qodef_section_line_animation_svg;
				}

				if ( typeof sectionData.qodef_section_line_animation_fill_color !== 'undefined' ) {
					settings['section_line_animation_fill_color'] = sectionData.qodef_section_line_animation_fill_color;
				}

				if ( typeof sectionData.qodef_section_line_drawing_animation_duration !== 'undefined' ) {
					settings['section_line_drawing_animation'] = sectionData.qodef_section_line_drawing_animation_duration;
				}

				if ( typeof sectionData.qodef_section_line_animation_appear_percentage !== 'undefined' ) {
					settings['section_line_animation_appear_percentage'] = sectionData.qodef_section_line_animation_appear_percentage;
				}

				// angled shape
				if( typeof sectionData.qodef_enable_angled_shape_top !== 'undefined' ){
					settings['enable_angled_shape_top'] = sectionData.qodef_enable_angled_shape_top;
				}

				if( typeof sectionData.qodef_angled_shape_top_fill !== 'undefined' ){
					settings['angled_shape_top_fill'] = sectionData.qodef_angled_shape_top_fill;
				}

				if (typeof sectionData.qodef_angled_shape_top_svg_shape !== 'undefined') {
					settings['angled_shape_top_svg_shape'] = sectionData.qodef_angled_shape_top_svg_shape;
				}

				// angled shape bottom
				if( typeof sectionData.qodef_enable_angled_shape_bottom !== 'undefined' ){
					settings['enable_angled_shape_bottom'] = sectionData.qodef_enable_angled_shape_bottom;
				}

				if( typeof sectionData.qodef_angled_shape_bottom_fill !== 'undefined' ){
					settings['angled_shape_bottom_fill'] = sectionData.qodef_angled_shape_bottom_fill;
				}

				if (typeof sectionData.qodef_angled_shape_bottom_svg_shape !== 'undefined') {
					settings['angled_shape_bottom_svg_shape'] = sectionData.qodef_angled_shape_bottom_svg_shape;
				}

				// generate output backend
				if (typeof $target !== 'undefined') {
					elementorSection.generateOutput( $target, settings );
				}
			} else {

				// generate options when in frontend using global js variable
				var sectionHandlerData = qodefElementorGlobal.vars.elementorSectionHandler;

				$.each(
					sectionHandlerData,
					function (index, properties) {

						properties.forEach(
							function (property) {

								if (typeof property['parallax_type'] !== 'undefined' && property['parallax_type'] === 'parallax') {

									$target                        = $( '[data-id="' + index + '"]' );
									settings['parallax_type']      = property['parallax_type'];
									settings['parallax_image_url'] = property['parallax_image']['url'];

									if (typeof settings['parallax_image_url'] !== 'undefined') {
										settings['enable_parallax'] = 'parallax';
									}
								}

								if (typeof property['offset_type'] !== 'undefined' && property['offset_type'] === 'offset') {

									$target                                = $( '[data-id="' + index + '"]' );
									settings['offset_type']                = property['offset_type'];
									settings['offset_image_url']           = property['offset_image']['url'];
									settings['offset_parallax']            = property['offset_parallax'];
									settings['offset_vertical_anchor']     = property['offset_vertical_anchor'];
									settings['offset_vertical_position']   = property['offset_vertical_position'];
									settings['offset_horizontal_anchor']   = property['offset_horizontal_anchor'];
									settings['offset_horizontal_position'] = property['offset_horizontal_position'];

									if (typeof settings['offset_image_url'] !== 'undefined') {
										settings['enable_offset'] = 'offset';
									}
								}

								// line animation
								if ( typeof property['section_line_animation_svg'] !== 'undefined' && property['section_line_animation_svg'] !== '' ) {

									$target                                     		 = $( '[data-id="' + index + '"]' );
									settings['section_line_animation_svg']               = property['section_line_animation_svg'];
									settings['section_line_animation_fill_color']        = property['section_line_animation_fill_color'];
									settings['section_line_drawing_animation_duration'] 			 = property['section_line_drawing_animation_duration'];
									settings['section_line_animation_appear_percentage'] = property['section_line_animation_appear_percentage'];

									if ( typeof settings['section_line_animation_svg'] !== 'undefined' ) {
										settings['enable_section_line_animation'] = 'yes';
									}
								}

								// angled shape
								if (typeof property['enable_angled_shape_top'] !== 'undefined' && property['enable_angled_shape_top'] === 'yes') {

									$target                                = $( '[data-id="' + index + '"]' );
									settings['enable_angled_shape_top']    = property['enable_angled_shape_top'];
									settings['angled_shape_top_fill']      = property['angled_shape_top_fill'];
									settings['angled_shape_top_svg_shape'] = property['angled_shape_top_svg_shape'];

									if (typeof settings['enable_angled_shape_top'] !== 'undefined') {
										settings['enable_angled_shape_top'] = 'yes';
									}
								}

								// angled shape bottom
								if (typeof property['enable_angled_shape_bottom'] !== 'undefined' && property['enable_angled_shape_bottom'] === 'yes') {

									$target                                	  = $( '[data-id="' + index + '"]' );
									settings['enable_angled_shape_bottom']    = property['enable_angled_shape_bottom'];
									settings['angled_shape_bottom_fill']      = property['angled_shape_bottom_fill'];
									settings['angled_shape_bottom_svg_shape'] = property['angled_shape_bottom_svg_shape'];

									if (typeof settings['enable_angled_shape_bottom'] !== 'undefined') {
										settings['enable_angled_shape_bottom'] = 'yes';
									}
								}
							}
						);

						// generate output frontend
						if (typeof $target !== 'undefined' && ! $target.hasClass( 'qodef-parallax--init' ) ) {
							elementorSection.generateOutput( $target, settings );

							settings = [];
							$target.addClass( 'qodef-parallax--init' )
						}
					}
				);
			}
		},
		generateOutput: function ($target, settings) {

			if (typeof settings['enable_parallax'] !== 'undefined' && settings['enable_parallax'] === 'parallax' && typeof settings['parallax_image_url'] !== 'undefined') {

				$( '.qodef-parallax-row-holder', $target ).remove();
				$target.removeClass( 'qodef-parallax qodef--parallax-row' );
				$target.addClass( 'qodef-parallax qodef--parallax-row' );

				$( '<div class="qodef-parallax-row-holder"><div class="qodef-parallax-img-holder"><div class="qodef-parallax-img-wrapper"><img class="qodef-parallax-img" src="' + settings['parallax_image_url'] + '" alt="Parallax Image"></div></div></div>' ).prependTo( $target );

				// wait for image src to be loaded
				var newImg    = new Image;
				newImg.onload = function () {
					$target.find( 'img.qodef-parallax-img' ).attr( 'src', this.src );
				};

				newImg.src = settings['parallax_image_url'];
				qodefCore.qodefParallaxBackground.init();
			}

			if (typeof settings['enable_angled_shape_top'] !== 'undefined' && settings['enable_angled_shape_top'] !== 'no') {

				$( '.qodef-angled-shape-inner', $target ).remove();
				$target.css({'overflow':'visible'});

				if( typeof settings['enable_angled_shape_top'] !== 'undefined' && settings['enable_angled_shape_top'] !== 'no' ){
					var $layout = null;
					var $fill = '#eaeaea';

					var shape = '';
					var shapeInnerClass = 'qodef-angled-shape-inner';

					if ( settings['angled_shape_top_svg_shape'] === 'shape-1' ) {
						shape = '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"preserveAspectRatio="none" width="100%" height="143" viewBox="0 0 1920 143"><polygon points="1920 143 0 143 0 0 1920 143"/></svg>';
						shapeInnerClass += ' qodef--shape-one';
					} else if ( settings['angled_shape_top_svg_shape'] === 'shape-2' ) {
						shape = '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" preserveAspectRatio="none" width="100%" height="126" viewBox="0 0 1920 126"><path d="M0,126H1920v-34s-222-87-615-92c-137.9925-1.7556-310.6066,5.84-475,30-152.4233,22.4013-305.9438,55.9936-464,74-79,9-330,8-366-5Z"/></svg>';
						shapeInnerClass += ' qodef--shape-two';
					} else if ( settings['angled_shape_top_svg_shape'] === 'shape-3' ) {
						shape = '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" preserveAspectRatio="none" width="100%" height="110px" viewBox="0 0 110 110" enable-background="new 0 0 100% 110" xml:space="preserve"><polygon points="0,110 55,0 110,110"></polygon></svg>';
						shapeInnerClass += ' qodef--shape-three';
					} else if ( settings['angled_shape_top_svg_shape'] === 'shape-4' ) {
						shape = '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" preserveAspectRatio="none" width="100%" height="337" viewBox="0 0 1800 337"><path d="M0,0V287.2361c0,27.5,18.5,51.5,50,50l1700-260c30-4,50-22.5,50-50V0Z"/></svg>';
						shapeInnerClass += ' qodef--shape-four';
					}

					if( typeof settings['angled_shape_top_fill'] !== 'undefined' && settings['angled_shape_top_fill'] !== '' ) {
						$fill = settings['angled_shape_top_fill'];
					}

					$layout = $(
						'<div class="'+ shapeInnerClass +'" style="color: ' + $fill + '">' +
						shape +
						'</div>' ).prependTo( $target );
				}
			}

			if (typeof settings['enable_angled_shape_bottom'] !== 'undefined' && settings['enable_angled_shape_bottom'] !== 'no') {

				$( '.qodef-angled-shape-inner-bottom', $target ).remove();
				$target.css({'overflow':'visible'});

				if( typeof settings['enable_angled_shape_bottom'] !== 'undefined' && settings['enable_angled_shape_bottom'] !== 'no' ){
					var $layout = null;
					var $fill = '#eaeaea';

					var shape = '';
					var shapeInnerClass = 'qodef-angled-shape-inner-bottom';

					if ( settings['angled_shape_bottom_svg_shape'] === 'shape-1' ) {
						shape = '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" preserveAspectRatio="none" width="100%" height="143" viewBox="0 0 1920 143"><polygon points="1920 143 0 143 0 0 1920 143"/></svg>';
						shapeInnerClass += ' qodef--shape-one';
					} else if ( settings['angled_shape_bottom_svg_shape'] === 'shape-2' ) {
						shape = '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" preserveAspectRatio="none" width="100%" height="126" viewBox="0 0 1920 126"><path d="M0,126H1920v-34s-222-87-615-92c-137.9925-1.7556-310.6066,5.84-475,30-152.4233,22.4013-305.9438,55.9936-464,74-79,9-330,8-366-5Z"/></svg>';
						shapeInnerClass += ' qodef--shape-two';
					} else if ( settings['angled_shape_bottom_svg_shape'] === 'shape-3' ) {
						shape = '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" preserveAspectRatio="none" width="100%" height="110px" viewBox="0 0 110 110" enable-background="new 0 0 100% 110" xml:space="preserve"><polygon points="0,110 55,0 110,110"></polygon></svg>';
						shapeInnerClass += ' qodef--shape-three';
					} else if ( settings['angled_shape_bottom_svg_shape'] === 'shape-4' ) {
						shape = '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" preserveAspectRatio="none" width="100%" height="337" viewBox="0 0 1800 337"><path d="M0,0V287.2361c0,27.5,18.5,51.5,50,50l1700-260c30-4,50-22.5,50-50V0Z"/></svg>';
						shapeInnerClass += ' qodef--shape-four';
					}

					if( typeof settings['angled_shape_bottom_fill'] !== 'undefined' && settings['angled_shape_bottom_fill'] !== '' ) {
						$fill = settings['angled_shape_bottom_fill'];
					}

					$layout = $(
						'<div class="'+ shapeInnerClass +'" style="color: ' + $fill + '">' +
						shape +
						'</div>' ).prependTo( $target );
				}
			}

			if (typeof settings['enable_offset'] !== 'undefined' && settings['enable_offset'] === 'offset' && typeof settings['offset_image_url'] !== 'undefined') {

				$( '.qodef-offset-image-holder', $target ).remove();
				$target.removeClass( 'qodef-offset-image' );

				var $parallaxClass = '';
				if (typeof settings['offset_parallax'] !== 'undefined' && settings['offset_parallax'] === 'yes' ) {
					$parallaxClass = ' qodef-parallax-item';
				}

				$target.addClass( 'qodef-offset-image' );

				$( '<div class="qodef-offset-image-holder" style="position: absolute; z-index: 5; ' + settings['offset_vertical_anchor'] + ':' + settings['offset_vertical_position'] + ';' + settings['offset_horizontal_anchor'] + ':' + settings['offset_horizontal_position'] + '"><div class="qodef-offset-image-wrapper' + $parallaxClass + '"><img src="' + settings['offset_image_url'] + '" alt="Offset Image"></div></div>' ).prependTo( $target );
			}

			// Line animation
			if ( typeof settings['section_line_animation_svg'] !== 'undefined' && settings['section_line_animation_svg'] !== '' && settings['enable_section_line_animation'] === 'yes' ) {

				$(
					'.qodef-section-line-animation',
					$target
				).remove();
				//$target.css( { 'overflow': 'visible' } );

				var $layout = null;

				$(
					'.qodef-parallax-img-holder',
					$target
				).remove();
				$target.removeClass( 'qodef-parallax qodef--parallax-row' );
				//$target.css( { 'overflow': 'hidden' } );

				$layout = $( '<div class="qodef-section-line-animation" data-viewport-offset="' + settings['section_line_animation_appear_percentage'] + '" data-drawing-animation="' + settings['section_line_drawing_animation_duration'] + '"><span class="qodef-section-line-animation-inner" style = "color:' + settings['section_line_animation_fill_color'] + ';">' + settings['section_line_animation_svg'] + '</span></div>' ).prependTo( $target );

				qodefCore.qodefSectionLineAnimation.init();
			}
		}
	};

	// column extension
	var qodefElementorColumn = {
		init: function () {
			elementorFrontend.hooks.addAction( 'frontend/element_ready/column', elementorColumn.init );
		}
	};

	var elementorColumn = {
		init          : function ($scope) {
			var $target    = $scope,
				isEditMode = Boolean( elementorFrontend.isEditMode() ),
				settings   = [],
				columnData = {};

			if (isEditMode && typeof $scope !== 'undefined') {

				// generate options when in admin
				var editorElements = window.elementor.elements,
					columnId       = $target.data( 'id' );

				if ( ! editorElements.models) {
					return false;
				}

				$.each(
					editorElements.models,
					function (index, object) {
						$.each(
							object.attributes.elements.models,
							function (index, object) {
								if (columnId == object.id) {
									columnData = object.attributes.settings.attributes;
								}
							}
						);
					}
				);

				// background text options
				if (typeof columnData.qodef_background_text_enable !== 'undefined' && columnData.qodef_background_text_enable.length) {
					settings['background_text_enable'] = columnData.qodef_background_text_enable;
				}

				if (typeof columnData.qodef_background_text !== 'undefined' && columnData.qodef_background_text.length) {
					settings['background_text'] = columnData.qodef_background_text;
				}

				if (typeof columnData.qodef_background_text_color !== 'undefined' && columnData.qodef_background_text_color.length) {
					settings['background_text_color'] = columnData.qodef_background_text_color;
				}

				if (typeof columnData.qodef_background_text_size !== 'undefined' && columnData.qodef_background_text_size.length) {
					settings['background_text_size'] = columnData.qodef_background_text_size;
				}

				if (typeof columnData.qodef_background_text_size_1440 !== 'undefined' && columnData.qodef_background_text_size_1440.length) {
					settings['background_text_size_1440'] = columnData.qodef_background_text_size_1440;
				}

				if (typeof columnData.qodef_background_text_size_1366 !== 'undefined' && columnData.qodef_background_text_size_1366.length) {
					settings['background_text_size_1366'] = columnData.qodef_background_text_size_1366;
				}

				if (typeof columnData.qodef_background_text_size_1024 !== 'undefined' && columnData.qodef_background_text_size_1024.length) {
					settings['background_text_size_1024'] = columnData.qodef_background_text_size_1024;
				}

				if (typeof columnData.qodef_background_text_vertical_offset !== 'undefined' && columnData.qodef_background_text_vertical_offset.length) {
					settings['background_text_vertical_offset'] = columnData.qodef_background_text_vertical_offset;
				}

				if (typeof columnData.qodef_background_text_vertical_offset_1440 !== 'undefined' && columnData.qodef_background_text_vertical_offset_1440.length) {
					settings['background_text_vertical_offset_1440'] = columnData.qodef_background_text_vertical_offset_1440;
				}

				if (typeof columnData.qodef_background_text_vertical_offset_1366 !== 'undefined' && columnData.qodef_background_text_vertical_offset_1366.length) {
					settings['background_text_vertical_offset_1366'] = columnData.qodef_background_text_vertical_offset_1366;
				}

				if (typeof columnData.qodef_background_text_vertical_offset_1024 !== 'undefined' && columnData.qodef_background_text_vertical_offset_1024.length) {
					settings['background_text_vertical_offset_1024'] = columnData.qodef_background_text_vertical_offset_1024;
				}

				if (typeof columnData.qodef_background_text_horizontal_align !== 'undefined' && columnData.qodef_background_text_horizontal_align.length) {
					settings['background_text_horizontal_align'] = columnData.qodef_background_text_horizontal_align;
				}

				if (typeof columnData.qodef_background_text_vertical_align !== 'undefined' && columnData.qodef_background_text_vertical_align.length) {
					settings['background_text_vertical_align'] = columnData.qodef_background_text_vertical_align;
				}
			} else {

				// generate options when in frontend using global js variable
				var columnHandlerData = qodefElementorGlobal.vars.elementorColumnHandler;

				$.each(
					columnHandlerData,
					function (index, property) {
						$target = $( '[data-id="' + index + '"]' );

						settings['background_text']                      = property[0];
						settings['background_text_color']                = property[1];
						settings['background_text_size']                 = property[2];
						settings['background_text_size_1440']            = property[3];
						settings['background_text_size_1366']            = property[4];
						settings['background_text_size_1024']            = property[5];
						settings['background_text_vertical_offset']      = property[6];
						settings['background_text_vertical_offset_1440'] = property[7];
						settings['background_text_vertical_offset_1366'] = property[8];
						settings['background_text_vertical_offset_1024'] = property[9];
						settings['background_text_horizontal_align']     = property[10];
						settings['background_text_vertical_align']       = property[11];

						if (typeof settings['background_text'] !== 'undefined') {
							settings['background_text_enable'] = 'yes';
						}

						// generate output frontend
						if (typeof $target !== 'undefined' && $target.length) {
							elementorColumn.generateOutput( $target, settings );
						}
					}
				);
			}

			// generate output
			if (typeof $target !== 'undefined') {
				elementorColumn.generateOutput( $target, settings );
			}
		},
		generateOutput: function ($target, settings) {

			if (typeof settings['background_text_enable'] !== 'undefined' && settings['background_text_enable'] == 'yes' && typeof settings['background_text'] !== 'undefined') {

				$( '.qodef-m-background-text-holder', $target ).remove();
				$target.removeClass( 'qodef-background-text' );
				$target.addClass( 'qodef-background-text' );

				$( '<div class="qodef-m-background-text-holder"><span class="qodef-m-background-text">' + settings['background_text'] + '</span></div>' ).prependTo( $target );

				$target.find( '.qodef-m-background-text' ).css(
					{
						'color': settings['background_text_color'],
					}
				);

				$target.find( '.qodef-m-background-text-holder' ).css(
					{
						'justify-content': settings['background_text_horizontal_align'],
						'align-items'    : settings['background_text_vertical_align'],
					}
				);

				$target.find( '.qodef-m-background-text' ).attr( 'data-size-3840', settings['background_text_size'] );
				$target.find( '.qodef-m-background-text' ).attr( 'data-size-1440', settings['background_text_size_1440'] );
				$target.find( '.qodef-m-background-text' ).attr( 'data-size-1366', settings['background_text_size_1366'] );
				$target.find( '.qodef-m-background-text' ).attr( 'data-size-1024', settings['background_text_size_1024'] );
				$target.find( '.qodef-m-background-text' ).attr( 'data-vertical-offset-3840', settings['background_text_vertical_offset'] );
				$target.find( '.qodef-m-background-text' ).attr( 'data-vertical-offset-1440', settings['background_text_vertical_offset_1440'] );
				$target.find( '.qodef-m-background-text' ).attr( 'data-vertical-offset-1366', settings['background_text_vertical_offset_1366'] );
				$target.find( '.qodef-m-background-text' ).attr( 'data-vertical-offset-1024', settings['background_text_vertical_offset_1024'] );

				// call function to handle font size and top offset
				qodefBackgroundText.init();
			}
		},
	};

})( jQuery );
