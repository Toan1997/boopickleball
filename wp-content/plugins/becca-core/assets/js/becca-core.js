(function ( $ ) {
	'use strict';

	// This case is important when theme is not active
	if ( typeof qodef !== 'object' ) {
		window.qodef = {};
	}

	window.qodefCore                = {};
	qodefCore.shortcodes            = {};
	qodefCore.listShortcodesScripts = {
		qodefSwiper: qodef.qodefSwiper,
		qodefPagination: qodef.qodefPagination,
		qodefFilter: qodef.qodefFilter,
		qodefMasonryLayout: qodef.qodefMasonryLayout,
		qodefJustifiedGallery: qodef.qodefJustifiedGallery,
		qodefCustomCursor: qodefCore.qodefCustomCursor,
	};

	qodefCore.body         = $( 'body' );
	qodefCore.html         = $( 'html' );
	qodefCore.windowWidth  = $( window ).width();
	qodefCore.windowHeight = $( window ).height();
	qodefCore.scroll       = 0;

	$( document ).ready(
		function () {
			qodefCore.scroll = $( window ).scrollTop();
			qodefInlinePageStyle.init();
		}
	);

	$( window ).resize(
		function () {
			qodefCore.windowWidth  = $( window ).width();
			qodefCore.windowHeight = $( window ).height();
		}
	);

	$( window ).scroll(
		function () {
			qodefCore.scroll = $( window ).scrollTop();
		}
	);

	$( window ).load(
		function () {
			qodefParallaxItem.init();
			qodefCursorTrail.init();
		}
	);

	/**
	 * Check element to be in the viewport
	 */
	/**
	 * Check element to be in the viewport
	 */
	var qodefIsInViewport = {
		check: function ($element, callback, onlyOnce, callbackOnExit) {
			if ($element.length) {
				var offset = typeof $element.data('viewport-offset') !== 'undefined' ? $element.data('viewport-offset') : 0.15; // When item is 15% in the viewport

				var observer = new IntersectionObserver(
					function (entries) {
						// isIntersecting is true when element and viewport are overlapping
						// isIntersecting is false when element and viewport don't overlap
						if (entries[0].isIntersecting === true) {
							callback.call($element);

							// Stop watching the element when it's initialize
							if (onlyOnce !== false) {
								observer.disconnect();
							}
						} else if (callbackOnExit && onlyOnce === false) {
							callbackOnExit.call($element);
						}
					},
					{threshold: [offset]}
				);

				observer.observe($element[0]);
			}
		},
	};

	qodefCore.qodefIsInViewport = qodefIsInViewport;

	var qodefScroll = {
		disable: function () {
			if ( window.addEventListener ) {
				window.addEventListener(
					'wheel',
					qodefScroll.preventDefaultValue,
					{ passive: false }
				);
			}

			// window.onmousewheel = document.onmousewheel = qodefScroll.preventDefaultValue;
			document.onkeydown = qodefScroll.keyDown;
		},
		enable: function () {
			if ( window.removeEventListener ) {
				window.removeEventListener(
					'wheel',
					qodefScroll.preventDefaultValue,
					{ passive: false }
				);
			}
			window.onmousewheel = document.onmousewheel = document.onkeydown = null;
		},
		preventDefaultValue: function ( e ) {
			e = e || window.event;
			if ( e.preventDefault ) {
				e.preventDefault();
			}
			e.returnValue = false;
		},
		keyDown: function ( e ) {
			var keys = [37, 38, 39, 40];
			for ( var i = keys.length; i--; ) {
				if ( e.keyCode === keys[i] ) {
					qodefScroll.preventDefaultValue( e );
					return;
				}
			}
		}
	};

	qodefCore.qodefScroll = qodefScroll;

	var qodefPerfectScrollbar = {
		init: function ( $holder ) {
			if ( $holder.length ) {
				qodefPerfectScrollbar.qodefInitScroll( $holder );
			}
		},
		qodefInitScroll: function ( $holder ) {
			var $defaultParams = {
				wheelSpeed: 0.6,
				suppressScrollX: true
			};

			var $ps = new PerfectScrollbar(
				$holder[0],
				$defaultParams
			);

			$( window ).resize(
				function () {
					$ps.update();
				}
			);
		}
	};

	qodefCore.qodefPerfectScrollbar = qodefPerfectScrollbar;

	var qodefInlinePageStyle = {
		init: function () {
			this.holder = $( '#becca-core-page-inline-style' );

			if ( this.holder.length ) {
				var style = this.holder.data( 'style' );

				if ( style.length ) {
					$( 'head' ).append( '<style type="text/css">' + style + '</style>' );
				}
			}
		}
	};

	/**
	 * Init parallax item
	 */
	var qodefParallaxItem = {
		init: function () {
			var $items = $( '.qodef-parallax-item' );

			if ( $items.length ) {
				$items.each(
					function () {
						var $currentItem = $( this ),
							$y           = Math.floor( Math.random() * (-100 - (-25)) + (-25) );

						if ( $currentItem.hasClass( 'qodef-grid-item' ) ) {
							$currentItem.children( '.qodef-e-inner' ).attr(
								'data-parallax',
								'{"y": ' + $y + ', "smoothness": ' + '30' + '}'
							);
						} else {
							$currentItem.attr(
								'data-parallax',
								'{"y": ' + $y + ', "smoothness": ' + '30' + '}'
							);
						}
					}
				);
			}

			qodefParallaxItem.initParallax();
		},
		initParallax: function () {
			var parallaxInstances = $( '[data-parallax]' );

			if ( parallaxInstances.length && ! qodefCore.html.hasClass( 'touchevents' ) && typeof ParallaxScroll === 'object' ) {
				ParallaxScroll.init(); //initialization removed from plugin js file to have it run only on non-touch devices
			}
		},
	};

	qodefCore.qodefParallaxItem = qodefParallaxItem;

	/**
	 * Init Section Line Animation
	 */
	var qodefSectionLineAnimation = {
		init: function () {
			this.holder = $( '.qodef-section-line-animation' );

			if ( this.holder.length ) {
				this.holder.each(
					function () {
						var $thisHolder = $( this );

						setTimeout(
							function () {
								qodefSectionLineAnimation.initItem( $thisHolder );
							},
							50
						);
					}
				);
			}
		},
		initItem: function ( $holder ) {
			var $animationLinePath    = $holder.find( 'svg path' ),
				$pathLength  = $animationLinePath[0].getTotalLength() + 10,
				$lineDrawingAnimationDuration = typeof $holder.data( 'drawing-animation' ) !== 'undefined' ? $holder.data( 'drawing-animation' ) : 1;

			$animationLinePath.attr(
				'style',
				'stroke-dasharray:' + $pathLength + ';' + 'stroke-dashoffset:' + $pathLength
			);
			$holder.addClass( 'qodef--appeared' );

			var tl = gsap.timeline(
				{
					paused: true,
				}
			);

			tl.fromTo(
				$animationLinePath,
				{
					strokeDashoffset: $pathLength
				},
				{
					strokeDashoffset: '0',
					duration: $lineDrawingAnimationDuration,
					// duration: 2.7,
					ease:'power1.inOut'
				}
			);

			qodefCore.qodefIsInViewport.check(
				$holder,
				function () {
					tl.play();
				},
			);
		},
	};

	qodefCore.qodefSectionLineAnimation = qodefSectionLineAnimation;

	/**
	 * Init Section Line Animation
	 */
	var qodefCursorTrail = {
		init: function () {
			this.holder = $( '.qodef--has-cursor-trail-effect, .elementor-element.elementor-widget-becca_core_cursor_trail_section, rs-module .qodef-cursor-trail-section' );

			if ( this.holder.length && ! qodefCore.html.hasClass( 'touchevents' )) {
				this.holder.each(
					function () {
						let $thisHolder = $( this );

						qodefCursorTrail.checkHTML( $thisHolder );
					}
				);
			}
		},
		checkHTML: function ( $holder, isInPreloader = false ) {
			let isSafari = qodefCore.body.hasClass('qodef-browser--safari');

			let $blendFilter = '<svg class="qodef-goo">' +
				'<defs>' +
				'<filter id="qodef-goo">' +
				'<feGaussianBlur in="SourceGraphic" stdDeviation="10" result="blur"></feGaussianBlur>' +
				'<feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 15 -5" result="goo"></feColorMatrix>' +
				'</filter>' +
				'</defs>' +
				'</svg>';

			if ( ! $( '#qodef-goo' ).length ) {
				qodefCore.body.prepend( $blendFilter );
			}

			qodefCursorTrail.initEffect( $holder , isSafari, isInPreloader);
		},
		initEffect: function ( $holder, isSafari, isInPreloader ) {
			let $cursorHolder          = $holder.find( '.qodef-cursor-holder' ),
				cursorHolderOffsetLeft = $cursorHolder.offset().left,
				cursorHolderOffsetTop  = $cursorHolder.offset().top,

				isInRev = $holder.closest( 'rs-layer' ).length,
				$eventsHolder          = $holder.hasClass( 'elementor-widget-becca_core_cursor_trail_section' ) ||  isInRev ? $holder.closest( '.elementor-column' ) : $holder,

				$svg                   = $cursorHolder.find( 'svg' ),
				circles                = $svg.find( '.qodef-circle' ),
				currentPoints          = [],

				minDeltaSmoothness     = isSafari ? .06 : .04,//limit delta of safari, because blend filter can not be used
				maxDeltaSmoothness     = isSafari ? .1  : .15,
				circlesSmoothness      = [];


			let gradientTl = $holder.find('.qodef--color-animation').length ? qodefCore.qodefCustomCursor.animateGradient( $cursorHolder ) : null;

			let	predefinedTl;

			const lerp = ( x, y, a ) => x * (1 - a) + y * a;

			const targetPoint = { x: 0 , y: 0 };

			if (isInPreloader) {
				targetPoint.x = qodefCore.windowWidth/2;
				targetPoint.y = qodefCore.windowHeight/2;//to be above letters
			};


			// get a function that, when fed an index value, will return a value according to the configuration options
			let distributor = gsap.utils.distribute(
				{

					// the base value to start from (default:0)
					base: minDeltaSmoothness,

					// total amount to distribute across the targets (this amount gets added to the "base" when returned)
					amount: maxDeltaSmoothness - minDeltaSmoothness,

					// distributes based on an ease curve!
					ease: 'power3.in'
				}
			);

			// get an array of all the elements with the class ".box" applied
			let targets = gsap.utils.toArray( circles );

			circles.each(
				function ( i ) {
					currentPoints[i]     = { x: targetPoint.x, y: targetPoint.y };
					circlesSmoothness[i] = distributor(
						i,
						targets[i],
						targets
					);
				}
			);

			function animateDot() {
				circles.each(
					function ( i, e ) {
						currentPoints[i].x = lerp(
							currentPoints[i].x,
							targetPoint.x,
							circlesSmoothness[i]
						);
						currentPoints[i].y = lerp(
							currentPoints[i].y,
							targetPoint.y,
							circlesSmoothness[i]
						);

						$( e ).css(
							'--x',
							currentPoints[i].x
						);
						$( e ).css(
							'--y',
							currentPoints[i].y
						);
					}
				);

				requestAnimationFrame( animateDot );

			}

			animateDot();

			if( !isInPreloader ){
				$eventsHolder.on(
					'mousemove',
					function ( e ) {
						const { clientX, clientY } = e;

						targetPoint.x = clientX - cursorHolderOffsetLeft;
						targetPoint.y = clientY - cursorHolderOffsetTop + qodefCore.scroll;
					}
				);

				$eventsHolder.on(
					'mouseenter',
					function () {
						gsap.to(
							$svg,
							{
								opacity: 1,
								scale: 1,
								duration: .3,
								onStart: ()=>{
									gradientTl && gradientTl.play(0);
								},
							}
						);
					}
				);

				$eventsHolder.on(
					'mouseleave',
					function () {
						gsap.to(
							$svg,
							{
								opacity: 0,
								scale: .95,
								duration: .2,
								onComplete: ()=>
								{
									gradientTl && gradientTl.pause(0);
								}
							}
						);
					}
				);
			} else {

				gradientTl = qodefCore.qodefCustomCursor.animateGradient( $cursorHolder );

				let maxXMove = qodefCore.windowWidth / 5,
					maxYMove = qodefCore.windowHeight / 3;

				predefinedTl = gsap.timeline(
					{
						paused: true,
						repeat: -1,
						repeatDelay: 2,
						onStart: ()=>{
							gradientTl.play(0);
						}
					}
				)

				.to(
					targetPoint, {
						x: `-=${maxXMove}`,
						duration: .6,
					}
				)
				.to(
					targetPoint, {
						y: `+=${maxYMove}`,
						duration: .9,
					},
					'<+.2'
				)
				.to(
					targetPoint, {
						x: `+=${maxXMove * 2}`,
						duration: 1.1,
					},
					'>-.15'
				)
				.to(
					targetPoint, {
						y: `-=${maxYMove * 2}`,
						duration: 1.2,
					},
					'>-.3'
				)
				.to(
					targetPoint, {
						x: `-=${maxXMove * 2}`,
						y: `+=${maxYMove * .3}`,
						duration: 1.1,
					},
					'>-.22'
				)
				.to(
					targetPoint, {
						y: `+=${maxYMove * .7}`,
						x: `+=${maxXMove * 1}`,
						duration: .9,
					},
					'>-.22'
				)

				predefinedTl.timeScale(1.1);
			}

			return { predefinedTl, gradientTl};
		},
	};

	qodefCore.qodefCursorTrail = qodefCursorTrail;

})( jQuery );

(function ( $ ) {
	'use strict';

	$( document ).ready(
		function () {
			qodefBackToTop.init();
		}
	);

	var qodefBackToTop = {
		init: function () {
			this.holder = $( '#qodef-back-to-top' );

			if ( this.holder.length ) {
				// Scroll To Top
				this.holder.on(
					'click',
					function ( e ) {
						e.preventDefault();
						qodefBackToTop.animateScrollToTop();
					}
				);

				qodefBackToTop.showHideBackToTop();
			}
		},
		animateScrollToTop: function () {
			var startPos = qodef.scroll,
				newPos   = qodef.scroll,
				step     = .9,
				animationFrameId;

			var startAnimation = function () {
				if ( newPos === 0 ) {
					return;
				}

				newPos < 0.0001 ? newPos = 0 : null;

				var ease = qodefBackToTop.easingFunction( (startPos - newPos) / startPos );
				$( 'html, body' ).scrollTop( startPos - (startPos - newPos) * ease );
				newPos = newPos * step;

				animationFrameId = requestAnimationFrame( startAnimation );
			};

			startAnimation();

			$( window ).one(
				'wheel touchstart',
				function () {
					cancelAnimationFrame( animationFrameId );
				}
			);
		},
		easingFunction: function ( n ) {
			return 0 == n ? 0 : Math.pow( 1024, n - 1 );
		},
		showHideBackToTop: function () {
			$( window ).scroll(
				function () {
					var $thisItem = $( this ),
						b         = $thisItem.scrollTop(),
						c         = $thisItem.height(),
						d;

					if ( b > 0 ) {
						d = b + c / 2;
					} else {
						d = 1;
					}

					if ( d < 1e3 ) {
						qodefBackToTop.addClass( 'off' );
					} else {
						qodefBackToTop.addClass( 'on' );
					}
				}
			);
		},
		addClass: function ( a ) {
			this.holder.removeClass( 'qodef--off qodef--on' );

			if ( a === 'on' ) {
				this.holder.addClass( 'qodef--on' );
			} else {
				this.holder.addClass( 'qodef--off' );
			}
		}
	};

})( jQuery );

(function ($) {
	"use strict";

	$( window ).on(
		'load',
		function () {
			qodefBackgroundText.init();
		}
	);

	$( window ).resize(
		function () {
			qodefBackgroundText.init();
		}
	);

	var qodefBackgroundText = {
		init                    : function () {
			var $holder = $( '.qodef-background-text' );

			if ($holder.length) {
				$holder.each(
					function () {
						qodefBackgroundText.responsiveOutputHandler( $( this ) );
					}
				);
			}
		},
		responsiveOutputHandler : function ($holder) {
			var breakpoints = {
				3840: 1441,
				1440: 1367,
				1366: 1025,
				1024: 1
			};

			$.each(
				breakpoints,
				function (max, min) {
					if (qodef.windowWidth <= max && qodef.windowWidth >= min) {
						qodefBackgroundText.generateResponsiveOutput( $holder, max );
					}
				}
			);
		},
		generateResponsiveOutput: function ($holder, width) {
			var $textHolder = $holder.find( '.qodef-m-background-text' );

			if ($textHolder.length) {
				$textHolder.css(
					{
						'font-size': $textHolder.data( 'size-' + width ) + 'px',
						'top'      : $textHolder.data( 'vertical-offset-' + width ) + 'px',
					}
				);
			}
		},
	};

	window.qodefBackgroundText = qodefBackgroundText;
})( jQuery );

(function ( $ ) {
	'use strict';

	$( document ).ready(
		function () {
			qodefCustomCursor.init();
		}
	);

	$( window ).on(
		'elementor/frontend/init',
		function () {
			qodefCustomCursor.init();
		}
	);

	let qodefCustomCursor = {
		init: function () {
			this.holder = $( '#qodef-custom-cursor-holder' );
			this.animationIsActive = false;

			if ( this.holder.length ) {
				this.holder.each(
					function () {
						let cursor = $( this ),
							isFullPageCursor = qodefCore.body.hasClass('qodef--cursor--whole-page');


						if ( qodef.html.hasClass( 'no-touchevents' ) && ! qodef.html.hasClass( 'elementor-html' ) ) {
							qodefCustomCursor.moveCursor( cursor );
							qodefCustomCursor.activateCursor( cursor, isFullPageCursor );

							cursor.addClass( 'qodef-custom-cursor-visible' );
						}
					}
				);
			}
		},
		moveCursor: function ( cursor ) {

			const lerp = ( x, y, a ) => x * (1 - a) + y * a;

			const targetPoint  = { x: 0, y: 0 };

			let gradientTl = qodefCore.body.hasClass('qodef-custom-cursor--animated') ? qodefCustomCursor.animateGradient( cursor ) : null;

			let moveCursorReq;

			let $svg               = cursor.find( 'svg' ),
				circles            = $svg.find( '.qodef-circle' ),
				currentPoints      = [],

				isSafari           = qodefCore.body.hasClass( 'qodef-browser--safari' ),
				minDeltaSmoothness = isSafari ? .07 : .04,//limit delta of safari, because blend filter can not be used
				maxDeltaSmoothness = isSafari ? .1 : .15,
				circlesSmoothness  = [];

			// get a function that, when fed an index value, will return a value according to the configuration options
			let distributor = gsap.utils.distribute(
				{

					// the base value to start from (default:0)
					base: minDeltaSmoothness,

					// total amount to distribute across the targets (this amount gets added to the "base" when returned)
					amount: maxDeltaSmoothness - minDeltaSmoothness,

					// distributes based on an ease curve!
					ease: 'power3.in'
				}
			);

			// get an array of all the elements with the class ".box" applied
			let targets = gsap.utils.toArray( circles );

			circles.each(
				function ( i ) {
					currentPoints[i]     = { x: targetPoint.x, y: targetPoint.y };
					circlesSmoothness[i] = distributor(
						i,
						targets[i],
						targets
					);
				}
			);

			let transformCursor = function () {
				circles.each(
					function ( i, e ) {
						currentPoints[i].x = lerp(
							currentPoints[i].x,
							targetPoint.x,
							circlesSmoothness[i]
						);
						currentPoints[i].y = lerp(
							currentPoints[i].y,
							targetPoint.y,
							circlesSmoothness[i]
						);

						$( e ).css(
							{
								'--x': currentPoints[i].x,
								'--y': currentPoints[i].y,
							}
						);

						let dx = targetPoint.x - currentPoints[i].x;
						let dy = targetPoint.y - currentPoints[i].y;

						if ( Math.abs( dx ) < 1 ) {
							currentPoints[i].x = targetPoint.x;
						}

						if ( Math.abs( dy ) < 1 ) {
							currentPoints[i].y = targetPoint.y;
						}
					}
				);

				moveCursorReq = requestAnimationFrame( transformCursor );
			};

			qodefCustomCursor.startAnimation = () => {
				// console.log( 'start animation' );

				if( !qodefCustomCursor.animationIsActive ){
					transformCursor();
					qodefCustomCursor.holder.addClass( 'qodef--active' );
					gradientTl && gradientTl.resume();

					qodefCustomCursor.animationIsActive = true;
				}
			};

			qodefCustomCursor.stopAnimation = () => {
				// console.log( 'stop animation' );

				if ( this.animationIsActive ){

					qodefCustomCursor.holder.removeClass( 'qodef--active' );
					cancelAnimationFrame( moveCursorReq );
					gradientTl && gradientTl.pause();

					qodefCustomCursor.animationIsActive = false;
				}
			};

			let handleMove = function ( e ) {
				targetPoint.x = e.clientX,
					targetPoint.y = e.clientY;
			};

			$( window ).on(
				'pointermove',
				handleMove
			);
		},
		activateCursor: function (cursor, isFullPageCursor) {

			if (!isFullPageCursor){
				let activateItems = '.qodef-custom-cursor--activate';
				let deactivateItems = '.qodef-custom-cursor--deactivate, #qodef-page-footer';

				$( document ).on(
					'mouseenter',
					activateItems,
					qodefCustomCursor.startAnimation,
				);

				$( document ).on(
					'mouseenter',
					deactivateItems,
					qodefCustomCursor.stopAnimation,
				);

			} else {
				qodefCustomCursor.startAnimation();
			}
		},
		animateGradient: function( cursor ) {
			let gradientColor3 = cursor.css('--qode-gradient-color-3'),
				gradientColor4 = cursor.css('--qode-gradient-color-4');

			let gradientTl = gsap.timeline(
				{
					paused: true,
					repeat: -1,
					yoyo: true,
				}
			)

			gradientTl
			.to(
				cursor,
				{
					'--qodef--gradient-color-stop-1' : gradientColor3,
					duration: 1.7,
				},
				'+=1'
			)
			.to(
				cursor,
				{
					'--qodef--gradient-color-stop-2' : gradientColor4,
					duration: 1.7,
				},
				'<+.5'
			)

			return gradientTl;
		},
	};

	qodefCore.qodefCustomCursor = qodefCustomCursor;

})( jQuery );

(function ( $ ) {
	'use strict';

	$( window ).on(
		'load',
		function () {
			qodefUncoverFooter.init();
		}
	);

	var qodefUncoverFooter = {
		holder: '',
		init: function () {
			this.holder = $( '#qodef-page-footer.qodef--uncover' );

			if ( this.holder.length && ! qodefCore.html.hasClass( 'touchevents' ) ) {
				qodefUncoverFooter.addClass();
				qodefUncoverFooter.setHeight( this.holder );

				$( window ).resize(
					function () {
						qodefUncoverFooter.setHeight( qodefUncoverFooter.holder );
					}
				);
			}
		},
		setHeight: function ( $holder ) {
			$holder.css( 'height', 'auto' );

			var footerHeight = $holder.outerHeight();

			if ( footerHeight > 0 ) {
				$( '#qodef-page-outer' ).css(
					{
						'margin-bottom': footerHeight,
						'background-color': qodefCore.body.css( 'backgroundColor' )
					}
				);

				$holder.css( 'height', footerHeight );
			}
		},
		addClass: function () {
			qodefCore.body.addClass( 'qodef-page-footer--uncover' );
		}
	};

})( jQuery );

(function ( $ ) {
	'use strict';

	$( document ).ready(
		function () {
			qodefFullscreenMenu.init();
		}
	);

	$( window ).on(
		'resize',
		function () {
			qodefFullscreenMenu.handleHeaderWidth( 'resize' );
		}
	);

	var qodefFullscreenMenu = {
		init: function () {
			var $fullscreenMenuOpener = $( 'a.qodef-fullscreen-menu-opener' ),
				$menuItems            = $( '#qodef-fullscreen-area nav ul li a' );

			if ( $fullscreenMenuOpener.length ) {
				// prevent header changing width when fullscreen menu is open
				qodefFullscreenMenu.handleHeaderWidth( 'init' );

				// open popup menu
				$fullscreenMenuOpener.on(
					'click',
					function ( e ) {
						e.preventDefault();
						var $thisOpener = $( this );

						if ( ! qodefCore.body.hasClass( 'qodef-fullscreen-menu--opened' ) ) {
							qodefFullscreenMenu.openFullscreen( $thisOpener );

							$( document ).keyup(
								function ( e ) {
									if ( e.keyCode === 27 ) {
										qodefFullscreenMenu.closeFullscreen( $thisOpener );
									}
								}
							);
						} else {
							qodefFullscreenMenu.closeFullscreen( $thisOpener );
						}
					}
				);

				// open dropdowns
				$menuItems.on(
					'tap click',
					function ( e ) {
						var $thisItem = $( this );

						if ( $thisItem.parent().hasClass( 'menu-item-has-children' ) ) {
							e.preventDefault();
							qodefFullscreenMenu.clickItemWithChild( $thisItem );
						} else if ( $thisItem.attr( 'href' ) !== 'http://#' && $thisItem.attr( 'href' ) !== '#' ) {
							qodefFullscreenMenu.closeFullscreen( $fullscreenMenuOpener );
						}
					}
				);
			}
		},
		openFullscreen: function ( $opener ) {
			$opener.addClass( 'qodef--opened' );
			qodefCore.body.removeClass( 'qodef-fullscreen-menu-animate--out' ).addClass( 'qodef-fullscreen-menu--opened qodef-fullscreen-menu-animate--in' );
			qodefCore.qodefScroll.disable();
		},
		closeFullscreen: function ( $opener ) {
			$opener.removeClass( 'qodef--opened' );
			qodefCore.body.removeClass( 'qodef-fullscreen-menu--opened qodef-fullscreen-menu-animate--in' ).addClass( 'qodef-fullscreen-menu-animate--out' );
			qodefCore.qodefScroll.enable();
			$( 'nav.qodef-fullscreen-menu ul.sub_menu' ).slideUp( 200 );
		},
		clickItemWithChild: function ( thisItem ) {
			var $thisItemParent  = thisItem.parent(),
				$thisItemSubMenu = $thisItemParent.find( '.sub-menu' ).first();

			if ( $thisItemSubMenu.is( ':visible' ) ) {
				$thisItemSubMenu.slideUp( 300 );
				$thisItemParent.removeClass( 'qodef--opened' );
			} else {
				$thisItemSubMenu.slideDown( 300 );
				$thisItemParent.addClass( 'qodef--opened' ).siblings().find( '.sub-menu' ).slideUp( 400 );
			}
		},
		handleHeaderWidth: function ( state ) {
			var $header               = $( '#qodef-page-header' );
			var $fullscreenMenuOpener = $( 'a.qodef-fullscreen-menu-opener' );

			if ( $header.length && $fullscreenMenuOpener.length ) {
				// if desktop device
				if ( qodefCore.windowWidth > 1024 ) {
					// if page height is greater than window height, scroll bar is visible
					if ( qodefCore.body.height() > qodefCore.windowHeight ) {
						// on resize reset previously set inline width
						if ( 'resize' === state ) {
							$header.css( { 'width': '' } );
						}
						$header.width( $header.width() );
					}
				} else {
					// reset previously set inline width
					$header.css( { 'width': '' } );
				}
			}
		}
	};

})( jQuery );

(function ( $ ) {
	'use strict';

	$( document ).ready(
		function () {
			qodefHeaderScrollAppearance.init();
			qodefHeaderTopMessageClose.init();
		}
	);

	var qodefHeaderScrollAppearance = {
		appearanceType: function () {
			return qodefCore.body.attr( 'class' ).indexOf( 'qodef-header-appearance--' ) !== -1 ? qodefCore.body.attr( 'class' ).match( /qodef-header-appearance--([\w]+)/ )[1] : '';
		},
		init: function () {
			var appearanceType = this.appearanceType();

			if ( appearanceType !== '' && appearanceType !== 'none' ) {
				qodefCore[appearanceType + 'HeaderAppearance']();
			}
		}
	};


	var qodefHeaderTopMessageClose = {
		init: function () {
			var closeMessage = $('.qodef-close-message');
			var messageHolder = $('#qodef-top-message-holder');
			closeMessage.click(function () {
				//messageHolder.addClass('qodef-close-message');
				setTimeout(300, messageHolder.addClass('qodef-close-message'));
				messageHolder.slideUp('fast');
			});
		}
	}

})( jQuery );

(function ( $ ) {
	'use strict';

	$( document ).ready(
	    function () {
            qodefMobileHeaderAppearance.init();
        }
	);

	/*
	 **	Init mobile header functionality
	 */
	var qodefMobileHeaderAppearance = {
		init: function () {
			if ( qodefCore.body.hasClass( 'qodef-mobile-header-appearance--sticky' ) ) {

				var docYScroll1   = qodefCore.scroll,
					displayAmount = qodefGlobal.vars.mobileHeaderHeight + qodefGlobal.vars.adminBarHeight,
					$pageOuter    = $( '#qodef-page-outer' );

				qodefMobileHeaderAppearance.showHideMobileHeader( docYScroll1, displayAmount, $pageOuter );

				$( window ).scroll(
				    function () {
                        qodefMobileHeaderAppearance.showHideMobileHeader( docYScroll1, displayAmount, $pageOuter );
                        docYScroll1 = qodefCore.scroll;
                    }
				);

				$( window ).resize(
				    function () {
                        $pageOuter.css( 'padding-top', 0 );
                        qodefMobileHeaderAppearance.showHideMobileHeader( docYScroll1, displayAmount, $pageOuter );
                    }
				);
			}
		},
		showHideMobileHeader: function ( docYScroll1, displayAmount, $pageOuter ) {
			if ( qodefCore.windowWidth <= 1024 ) {
				if ( qodefCore.scroll > displayAmount * 2 ) {
					//set header to be fixed
					qodefCore.body.addClass( 'qodef-mobile-header--sticky' );

					//add transition to it
					setTimeout(
						function () {
							qodefCore.body.addClass( 'qodef-mobile-header--sticky-animation' );
						},
						300
					); //300 is duration of sticky header animation

					//add padding to content so there is no 'jumping'
					$pageOuter.css( 'padding-top', qodefGlobal.vars.mobileHeaderHeight );
				} else {
					//unset fixed header
					qodefCore.body.removeClass( 'qodef-mobile-header--sticky' );

					//remove transition
					setTimeout(
						function () {
							qodefCore.body.removeClass( 'qodef-mobile-header--sticky-animation' );
						},
						300
					); //300 is duration of sticky header animation

					//remove padding from content since header is not fixed anymore
					$pageOuter.css( 'padding-top', 0 );
				}

				if ( (qodefCore.scroll > docYScroll1 && qodefCore.scroll > displayAmount) || (qodefCore.scroll < displayAmount * 3) ) {
					//show sticky header
					qodefCore.body.removeClass( 'qodef-mobile-header--sticky-display' );
				} else {
					//hide sticky header
					qodefCore.body.addClass( 'qodef-mobile-header--sticky-display' );
				}
			}
		}
	};

})( jQuery );

(function ( $ ) {
	'use strict';

	$( document ).ready(
		function () {
			qodefNavMenu.init();
		}
	);

	var qodefNavMenu = {
		init: function () {
			qodefNavMenu.dropdownBehavior();
			qodefNavMenu.wideDropdownPosition();
			qodefNavMenu.dropdownPosition();
		},
		dropdownBehavior: function () {
			var $menuItems = $( '.qodef-header-navigation > ul > li' );

			$menuItems.each(
				function () {
					var $thisItem = $( this );

					if ( $thisItem.find( '.qodef-drop-down-second' ).length ) {
						qodef.qodefWaitForImages.check(
							$thisItem,
							function () {
								var $dropdownHolder      = $thisItem.find( '.qodef-drop-down-second' ),
									$dropdownMenuItem    = $dropdownHolder.find( '.qodef-drop-down-second-inner ul' ),
									dropDownHolderHeight = $dropdownMenuItem.outerHeight();

								if ( navigator.userAgent.match( /(iPod|iPhone|iPad)/ ) ) {
									$thisItem.on(
										'touchstart mouseenter',
										function () {
											$dropdownHolder.css(
												{
													'height': dropDownHolderHeight,
													'overflow': 'visible',
													'visibility': 'visible',
													'opacity': '1',
												}
											);
										}
									).on(
										'mouseleave',
										function () {
											$dropdownHolder.css(
												{
													'height': '0px',
													'overflow': 'hidden',
													'visibility': 'hidden',
													'opacity': '0',
												}
											);
										}
									);
								} else {
									if ( qodefCore.body.hasClass( 'qodef-drop-down-second--animate-height' ) ) {
										var animateConfig = {
											interval: 0,
											over: function () {
												setTimeout(
													function () {
														$dropdownHolder.addClass( 'qodef-drop-down--start' ).css(
															{
																'visibility': 'visible',
																'height': '0',
																'opacity': '1',
															}
														);
														$dropdownHolder.stop().animate(
															{
																'height': dropDownHolderHeight,
															},
															400,
															'linear',
															function () {
																$dropdownHolder.css( 'overflow', 'visible' );
															}
														);
													},
													100
												);
											},
											timeout: 100,
											out: function () {
												$dropdownHolder.stop().animate(
													{
														'height': '0',
														'opacity': 0,
													},
													100,
													function () {
														$dropdownHolder.css(
															{
																'overflow': 'hidden',
																'visibility': 'hidden',
															}
														);
													}
												);

												$dropdownHolder.removeClass( 'qodef-drop-down--start' );
											}
										};

										$thisItem.hoverIntent( animateConfig );
									} else {
										var config = {
											interval: 0,
											over: function () {
												setTimeout(
													function () {
														$dropdownHolder.addClass( 'qodef-drop-down--start' ).stop().css( { 'height': dropDownHolderHeight } );
													},
													150
												);
											},
											timeout: 150,
											out: function () {
												$dropdownHolder.stop().css( { 'height': '0' } ).removeClass( 'qodef-drop-down--start' );
											}
										};

										$thisItem.hoverIntent( config );
									}
								}
							}
						);
					}
				}
			);
		},
		wideDropdownPosition: function () {
			var $menuItems = $( '.qodef-header-navigation > ul > li.qodef-menu-item--wide' );

			if ( $menuItems.length ) {
				$menuItems.each(
					function () {
						var $menuItem        = $( this );
						var $menuItemSubMenu = $menuItem.find( '.qodef-drop-down-second' );

						if ( $menuItemSubMenu.length ) {
							$menuItemSubMenu.css( 'left', 0 );

							var leftPosition = $menuItemSubMenu.offset().left;

							if ( qodefCore.body.hasClass( 'qodef--boxed' ) ) {
								//boxed layout case
								var boxedWidth = $( '.qodef--boxed #qodef-page-wrapper' ).outerWidth();
								leftPosition   = leftPosition - (qodefCore.windowWidth - boxedWidth) / 2;
								$menuItemSubMenu.css( { 'left': -leftPosition, 'width': boxedWidth } );

							} else if ( qodefCore.body.hasClass( 'qodef-drop-down-second--full-width' ) ) {
								//wide dropdown full width case
								$menuItemSubMenu.css( { 'left': -leftPosition, 'width': qodefCore.windowWidth } );
							} else {
								//wide dropdown in grid case
								$menuItemSubMenu.css( { 'left': -leftPosition + (qodefCore.windowWidth - $menuItemSubMenu.width()) / 2 } );
							}
						}
					}
				);
			}
		},
		dropdownPosition: function () {
			var $menuItems = $( '.qodef-header-navigation > ul > li.qodef-menu-item--narrow.menu-item-has-children' );

			if ( $menuItems.length ) {
				$menuItems.each(
					function () {
						var $thisItem         = $( this ),
							menuItemPosition  = $thisItem.offset().left,
							$dropdownHolder   = $thisItem.find( '.qodef-drop-down-second' ),
							$dropdownMenuItem = $dropdownHolder.find( '.qodef-drop-down-second-inner ul' ),
							dropdownMenuWidth = $dropdownMenuItem.outerWidth(),
							menuItemFromLeft  = $( window ).width() - menuItemPosition;

						if ( qodef.body.hasClass( 'qodef--boxed' ) ) {
							//boxed layout case
							var boxedWidth   = $( '.qodef--boxed #qodef-page-wrapper' ).outerWidth();
							menuItemFromLeft = boxedWidth - menuItemPosition;
						}

						var dropDownMenuFromLeft;

						if ( $thisItem.find( 'li.menu-item-has-children' ).length > 0 ) {
							dropDownMenuFromLeft = menuItemFromLeft - dropdownMenuWidth;
						}

						$dropdownHolder.removeClass( 'qodef-drop-down--right' );
						$dropdownMenuItem.removeClass( 'qodef-drop-down--right' );
						if ( menuItemFromLeft < dropdownMenuWidth || dropDownMenuFromLeft < dropdownMenuWidth ) {
							$dropdownHolder.addClass( 'qodef-drop-down--right' );
							$dropdownMenuItem.addClass( 'qodef-drop-down--right' );
						}
					}
				);
			}
		}
	};

})( jQuery );

(function ( $ ) {
	'use strict';

	$( window ).on(
		'load',
		function () {
			qodefParallaxBackground.init();
		}
	);

	/**
	 * Init global parallax background functionality
	 */
	var qodefParallaxBackground = {
		init: function ( settings ) {
			this.$sections = $( '.qodef-parallax' );

			// Allow overriding the default config
			$.extend(
				this.$sections,
				settings
			);

			if ( this.$sections.length ) {
				this.$sections.each(
					function () {
						if (!$( this ).hasClass('qodef-parallax--init')){//added from elementor js
							qodefParallaxBackground.ready($( this ));
						}
					}
				);
			}
		},
		ready: function ( $section ) {
			qodef.qodefWaitForImages.check(
				$section,
				function () {
					qodefParallaxBackground.animateParallax( $section );
				}
			);
		},
		animateParallax: function ( $section ) {
			var $parallaxHolder = $section.find('.qodef-parallax-row-holder'),
				$parallaxHolderInner = $section.find('.qodef-parallax-img-holder');

			if (! qodefCore.html.hasClass( 'touchevents' )){

				var maxY =  $parallaxHolderInner.outerHeight() - $parallaxHolder.outerHeight();

				gsap.registerPlugin(ScrollTrigger);

				gsap.to(
					$parallaxHolderInner,
					{
						opacity: 1,
					}
				)

				const tl = gsap.timeline({
					scrollTrigger: {
						trigger: $section,
						scrub: 1.5,
						start: () => {
							return "top bottom"
						},
						end: () => {
							return "bottom top";
						},
						// markers: true,
					}
				});

				tl.to(
					$parallaxHolderInner,
					{
						y: -maxY,
					}
				)
			}
		}
	};

	qodefCore.qodefParallaxBackground = qodefParallaxBackground;

})( jQuery );

(function ( $ ) {
	'use strict';

	$( document ).ready(
		function () {
			qodefReview.init();
		}
	);

	var qodefReview = {
		init: function () {
			var ratingHolder = $( '#qodef-page-comments-form .qodef-rating-inner' );

			var addActive = function ( stars, ratingValue ) {
				for ( var i = 0; i < stars.length; i++ ) {
					var star = stars[i];

					if ( i < ratingValue ) {
						$( star ).addClass( 'active' );
					} else {
						$( star ).removeClass( 'active' );
					}
				}
			};

			ratingHolder.each(
				function () {
					var thisHolder  = $( this ),
						ratingInput = thisHolder.find( '.qodef-rating' ),
						ratingValue = ratingInput.val(),
						stars       = thisHolder.find( '.qodef-star-rating' );

					addActive( stars, ratingValue );

					stars.on(
						'click',
						function () {
							ratingInput.val( $( this ).data( 'value' ) ).trigger( 'change' );
						}
					);

					ratingInput.change(
						function () {
							ratingValue = ratingInput.val();

							addActive( stars, ratingValue );
						}
					);
				}
			);
		}
	};

})( jQuery );

(function ( $ ) {
	'use strict';

	$( document ).ready(
		function () {
			qodefSideArea.init();
		}
	);

	var qodefSideArea = {
		init: function () {
			var $sideAreaOpener = $( 'a.qodef-side-area-opener' ),
				$sideAreaClose  = $( '#qodef-side-area-close' ),
				$sideArea       = $( '#qodef-side-area' );

			qodefSideArea.openerHoverColor( $sideAreaOpener );

			// Open Side Area
			$sideAreaOpener.on(
				'click',
				function ( e ) {
					e.preventDefault();

					if ( ! qodefCore.body.hasClass( 'qodef-side-area--opened' ) ) {
						qodefSideArea.openSideArea();

						$( document ).keyup(
							function ( e ) {
								if ( e.keyCode === 27 ) {
									qodefSideArea.closeSideArea();
								}
							}
						);
					} else {
						qodefSideArea.closeSideArea();
					}
				}
			);

			$sideAreaClose.on(
				'click',
				function ( e ) {
					e.preventDefault();
					qodefSideArea.closeSideArea();
				}
			);

			if ( $sideArea.length && typeof qodefCore.qodefPerfectScrollbar === 'object' ) {
				qodefCore.qodefPerfectScrollbar.init( $sideArea );
			}
		},
		openSideArea: function () {
			var $wrapper      = $( '#qodef-page-wrapper' );
			var currentScroll = $( window ).scrollTop();

			$( '.qodef-side-area-cover' ).remove();
			$wrapper.prepend( '<div class="qodef-side-area-cover"/>' );
			qodefCore.body.removeClass( 'qodef-side-area-animate--out' ).addClass( 'qodef-side-area--opened qodef-side-area-animate--in' );

			$( '.qodef-side-area-cover' ).on(
				'click',
				function ( e ) {
					e.preventDefault();
					qodefSideArea.closeSideArea();
				}
			);

			$( window ).scroll(
				function () {
					if ( Math.abs( qodefCore.scroll - currentScroll ) > 400 ) {
						qodefSideArea.closeSideArea();
					}
				}
			);
		},
		closeSideArea: function () {
			qodefCore.body.removeClass( 'qodef-side-area--opened qodef-side-area-animate--in' ).addClass( 'qodef-side-area-animate--out' );
		},
		openerHoverColor: function ( $opener ) {
			if ( typeof $opener.data( 'hover-color' ) !== 'undefined' ) {
				var hoverColor    = $opener.data( 'hover-color' );
				var originalColor = $opener.css( 'color' );

				$opener.on(
					'mouseenter',
					function () {
						$opener.css( 'color', hoverColor );
					}
				).on(
					'mouseleave',
					function () {
						$opener.css( 'color', originalColor );
					}
				);
			}
		}
	};

})( jQuery );

(function ( $ ) {
	'use strict';

	$( document ).ready(
		function() {
			qodefSpinner.init();
		}
	);

	$( window ).on(
		'load',
		function () {
			qodefSpinner.windowLoaded = true;

			if (document.visibilityState === 'visible') {
				qodefSpinner.fadeOutLoader();
			} else {
				document.addEventListener("visibilitychange", function() {
					if (document.visibilityState === 'visible') {
						qodefSpinner.fadeOutLoader();
					}
				});
			}
		}
	);

	$( window ).on(
		'elementor/frontend/init',
		function () {
			var isEditMode = Boolean( elementorFrontend.isEditMode() );

			if ( isEditMode ) {
				qodefSpinner.init( isEditMode );
			}
		}
	);

	var qodefSpinner = {
		holder: '',
		windowLoaded: false,
		init: function ( isEditMode ) {
			this.holder = $( '#qodef-page-spinner:not(.qodef--custom-spinner):not(.qodef-layout--textual)' );

			if ( this.holder.length ) {
				qodefSpinner.animateSpinner( isEditMode );
				qodefSpinner.fadeOutAnimation();
			}
		},
		animateSpinner: function ( isEditMode ) {

			if ( isEditMode ) {
				qodefSpinner.fadeOutLoader();
			}
		},
		fadeOutLoader: function ( speed, delay, easing ) {
			var $holder = qodefSpinner.holder.length ? qodefSpinner.holder : $( '#qodef-page-spinner:not(.qodef--custom-spinner):not(.qodef-layout--textual)' );

			speed  = speed ? speed : 600;
			delay  = delay ? delay : 0;
			easing = easing ? easing : 'swing';

			$holder.delay( delay ).fadeOut( speed, easing );

			$( window ).on(
				'bind',
				'pageshow',
				function ( event ) {
					if ( event.originalEvent.persisted ) {
						$holder.fadeOut( speed, easing );
					}
				}
			);
		},
		fadeOutAnimation: function () {

			// Check for fade out animation
			if ( qodefCore.body.hasClass( 'qodef-spinner--fade-out' ) ) {
				var $pageHolder = $( '#qodef-page-wrapper' ),
					$linkItems  = $( 'a' );

				// If back button is pressed, then show content to avoid state where content is on display:none
				window.addEventListener(
					'pageshow',
					function ( event ) {
						var historyPath = event.persisted || (typeof window.performance !== 'undefined' && window.performance.navigation.type === 2);
						if ( historyPath && ! $pageHolder.is( ':visible' ) ) {
							$pageHolder.show();
						}
					}
				);

				$linkItems.on(
					'click',
					function ( e ) {
						var $clickedLink = $( this );

						if (
							e.which === 1 && // check if the left mouse button has been pressed
							$clickedLink.attr( 'href' ).indexOf( window.location.host ) >= 0 && // check if the link is to the same domain
							! $clickedLink.hasClass( 'remove' ) && // check is WooCommerce remove link
							$clickedLink.parent( '.product-remove' ).length <= 0 && // check is WooCommerce remove link
							$clickedLink.parents( '.woocommerce-product-gallery__image' ).length <= 0 && // check is product gallery link
							typeof $clickedLink.data( 'rel' ) === 'undefined' && // check pretty photo link
							typeof $clickedLink.attr( 'rel' ) === 'undefined' && // check VC pretty photo link
							! $clickedLink.hasClass( 'lightbox-active' ) && // check is lightbox plugin active
							(typeof $clickedLink.attr( 'target' ) === 'undefined' || $clickedLink.attr( 'target' ) === '_self') && // check if the link opens in the same window
							$clickedLink.attr( 'href' ).split( '#' )[0] !== window.location.href.split( '#' )[0] // check if it is an anchor aiming for a different page
						) {
							e.preventDefault();

							$pageHolder.fadeOut(
								600,
								'easeOutSine',
								function () {
									window.location = $clickedLink.attr( 'href' );
								}
							);
						}
					}
				);
			}
		}
	};

	qodefCore.qodefSpinner = qodefSpinner;

})( jQuery );

(function ( $ ) {
    'use strict';

    var shortcode = 'masterds_core_portfolio_list';

    qodefCore.shortcodes[shortcode] = {};

    if ( typeof qodefCore.listShortcodesScripts === 'object' ) {
        $.each(
            qodefCore.listShortcodesScripts,
            function ( key, value ) {
                qodefCore.shortcodes[shortcode][key] = value;
            }
        );
    }

    $( document ).on(
        'masterds_theme_trigger_get_new_posts',
        function ( e, $holder, response, nextPage ) {
            if ( $holder.hasClass( 'qodef-portfolio-list' ) ) {
                qodefPortfolioListFilter.init(
                    $holder,
                    response,
                    nextPage
                );
            }
        }
    );

    $( window ).on(
        'load',
        function () {
            qodefPortfolioListFilter.init();
        }
    );

    var qodefPortfolioListFilter = {
        init: function () {
            var $portfolioList = $( '.qodef-portfolio-list:not(.single-portfolio-item)' );

            if ( $portfolioList.length ) {
                $portfolioList.each(
                    function () {
                        var $thisProductList = $( this ),
                            $fields          = [];

                        $fields.$orderbyFields       = $portfolioList.find( '.qodef-ordering-filter-link' );
                        $fields.orderbyFieldsExists  = $fields.$orderbyFields.length;
                        $fields.$categoryFields      = $portfolioList.find( '.qodef-category-filter-link' );
                        $fields.categoryFieldsExists = $fields.$categoryFields.length;

                        qodefPortfolioListFilter.initFilter(
                            $thisProductList,
                            $fields
                        );
                    }
                );
            }
        },
        initFilter: function ( $list, $fields ) {
            var links = $list.find( '.qodef-category-filter-link, .qodef-ordering-filter-link' );

            links.on(
                'click',
                function ( e ) {
                    e.preventDefault();
                    e.stopPropagation();

                    var clickedLink = $( this );
                    if ( ! clickedLink.hasClass( 'qodef--active' ) ) {

                        clickedLink.addClass( 'qodef--active' );
                        clickedLink.parent().siblings().find( 'a' ).removeClass( 'qodef--active' );

                        var clikedLinkText = clickedLink.text();
                        var filterCurrent  = clickedLink.parent().parent().parent().parent().prev().find( '.qodef-filter-title.qodef-current' );

                        filterCurrent.text( clikedLinkText );


                        var options    = $list.data( 'options' ),
                            newOptions = {};

                        if ( $fields.orderbyFieldsExists ) {
                            $fields.$orderbyFields.each( function () {
                                if ( $( this ).hasClass( 'qodef--active' ) ) {
                                    var orderKey = 'order_by',
                                        value    = $( this ).data( 'ordering' );

                                    if ( typeof value !== 'undefined' && value !== '' ) {
                                        newOptions[orderKey] = value;
                                    } else {
                                        newOptions[orderKey] = '';
                                    }
                                }
                            } );
                        }

                        if ( $fields.categoryFieldsExists ) {
                            $fields.$categoryFields.each( function () {
                                if ( $( this ).hasClass( 'qodef--active' ) ) {
                                    var categoryKey = 'category',
                                        value       = $( this ).data( 'category' );

                                    if ( typeof value !== 'undefined' && value !== '' ) {
                                        newOptions[categoryKey] = value;
                                    } else {
                                        newOptions[categoryKey] = '';
                                    }
                                }
                            } );
                        }

                        var additional = qodefPortfolioListFilter.createAdditionalQuery( newOptions );

                        $.each(
                            additional,
                            function ( key, value ) {
                                options[key] = value;
                            }
                        );

                        $list.data(
                            'options',
                            options
                        );

                        qodef.body.trigger(
                            'masterds_theme_trigger_load_more',
                            [$list, 1]
                        );

                    }

                }
            );
        },
        createAdditionalQuery: function ( newOptions ) {
            var addQuery        = {},
                taxQueryOptions = {},
                categories      = $( '.qodef-category-filter-link' );

            addQuery.additional_query_args           = {};
            addQuery.additional_query_args.tax_query = [];

            if ( typeof newOptions === 'object' ) {
                $.each(
                    newOptions,
                    function ( key, value ) {

                        switch (key) {
                            case 'order_by':
                                addQuery.orderby = newOptions.order_by;
                                break;
                            case 'category':
                                taxQueryOptions = {
                                    0: {
                                        taxonomy: 'category',
                                        field: typeof value === 'number' ? 'term_id' : 'slug',
                                        terms: value,
                                    }
                                };
                        }
                    }
                );

                if ( categories.length && taxQueryOptions[0].terms.length > 0 ) {
                    addQuery.additional_query_args = {
                        tax_query: taxQueryOptions,
                    };
                }
            }

            return addQuery;
        },
    };

    qodefCore.shortcodes[shortcode].qodefResizeIframes  = qodef.qodefResizeIframes;
    qodefCore.shortcodes[shortcode].qodefPortfolioListFilter = qodefPortfolioListFilter;

})( jQuery );

(function ( $ ) {
	'use strict';

	$( document ).ready( function () {
		$( '.qodef-portfolio .qodef-e-media a' ).removeAttr( 'title' );
		$( '.qodef-portfolio .swiper-slide' ).removeAttr( 'title' );
		qodefPortfolioSingleFollow().init();
	} );

	var qodefPortfolioSingleFollow = function () {
		var info = $( ' .qodef-portfolio-single .qodef-ps-info-sticky-holder' );

		if ( info.length ) {
			var infoHolder        = info,
				infoHolderOffset  = infoHolder.offset().top,
				infoHolderHeight  = infoHolder.height(),
				mediaHolder       = $( '.qodef-ps-image-holder' ),
				mediaHolderHeight = mediaHolder.height(),
				header            = $( '.header-appear, .qodef-fixed-wrapper' ),
				headerHeight      = (header.length) ? header.height() : 0,
				constant          = 30; //30 to prevent mispositioned
		}

		var infoHolderPosition = function () {

			if ( info.length && mediaHolderHeight >= infoHolderHeight ) {
				if ( qodef.scroll >= infoHolderOffset - headerHeight - qodefGlobal.vars.adminBarHeight - constant ) {

					var marginTop = qodef.scroll - infoHolderOffset + qodefGlobal.vars.adminBarHeight + headerHeight + constant;
					// if scroll is initially positioned below mediaHolderHeight
					if ( marginTop + infoHolderHeight > mediaHolderHeight ) {
						marginTop = mediaHolderHeight - infoHolderHeight + constant;
					}
					info.stop().animate( {
						marginTop: marginTop
					} );
				}
			}
		};

		var recalculateInfoHolderPosition = function () {
			if ( info.length && mediaHolderHeight >= infoHolderHeight ) {

				//Calculate header height if header appears
				if ( qodef.scroll > 0 && header.length ) {
					headerHeight = header.height();
				}

				var headerMixin = headerHeight + qodefGlobal.vars.adminBarHeight + constant;
				if ( qodef.scroll >= infoHolderOffset - headerMixin ) {

					if ( qodef.scroll + infoHolderHeight + headerMixin + 2 * constant < infoHolderOffset + mediaHolderHeight ) {

						info.stop().animate( {
							marginTop: (qodef.scroll - infoHolderOffset + headerMixin + 2 * constant)
						} );
						//Reset header height
						headerHeight = 0;
					} else {
						info.stop().animate( {
							marginTop: mediaHolderHeight - infoHolderHeight
						} );
					}
				} else {
					info.stop().animate( {
						marginTop: 0
					} );
				}

			}
		};

		return {
			init: function () {
				infoHolderPosition();
				$( window ).scroll( function () {
					recalculateInfoHolderPosition();
				} );
			}
		};
	};

})( jQuery );

(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_accordion = {};

	$( document ).ready(
		function () {
			qodefAccordion.init();
		}
	);

	var qodefAccordion = {
		init: function () {
			var $holder = $( '.qodef-accordion' );

			if ( $holder.length ) {
				$holder.each(
					function () {
						qodefAccordion.initItem( $( this ) );
					}
				);
			}
		},
		initItem: function ( $currentItem ) {
			if ( $currentItem.hasClass( 'qodef-behavior--accordion' ) ) {
				qodefAccordion.initAccordion( $currentItem );
			}

			if ( $currentItem.hasClass( 'qodef-behavior--toggle' ) ) {
				qodefAccordion.initToggle( $currentItem );
			}

			$currentItem.addClass( 'qodef--init' );
		},
		initAccordion: function ( $accordion ) {
			$accordion.accordion(
				{
					animate: 'swing',
					collapsible: true,
					active: 0,
					icons: '',
					heightStyle: 'content',
				}
			);
		},
		initToggle: function ( $toggle ) {
			var $toggleAccordionTitle = $toggle.find( '.qodef-accordion-title' );

			$toggleAccordionTitle.off().on(
				'mouseenter',
				function () {
					$( this ).addClass( 'ui-state-hover' );
				}
			).on(
				'mouseleave',
				function () {
					$( this ).removeClass( 'ui-state-hover' );
				}
			).on(
				'click',
				function ( e ) {
					e.preventDefault();
					e.stopImmediatePropagation();

					var $thisTitle = $( this );

					if ( $thisTitle.hasClass( 'ui-state-active' ) ) {
						$thisTitle.removeClass( 'ui-state-active' );
						$thisTitle.next().removeClass( 'ui-accordion-content-active' ).slideUp( 300 );
					} else {
						$thisTitle.addClass( 'ui-state-active' );
						$thisTitle.next().addClass( 'ui-accordion-content-active' ).slideDown( 400 );
					}
				}
			);
		}
	};

	qodefCore.shortcodes.becca_core_accordion.qodefAccordion = qodefAccordion;

})( jQuery );

(function ($) {
	'use strict';

	qodefCore.shortcodes.becca_core_advanced_toggle = {};

	$( document ).ready(
		function () {
			qodefAdvancedToggle.init();
		}
	);

	var qodefAdvancedToggle = {
		init: function () {
			var $holder = $( '.qodef-advanced-toggle' );

			if ( $holder.length ) {
				$holder.each(
					function () {
						var $thisHolder = $( this );

						qodefAdvancedToggle.initItem( $thisHolder );
					}
				);
			}
		},
		initItem: function ( $holder ) {
			var $switcher     = $holder.find( '> .qodef-m-switcher input[type=checkbox]' ),
				$mainHolder   = $holder.find( '> .qodef-m-content' ),
				$firstHolder  = $mainHolder.find( '> .qodef-e-content-holder' ).first(),
				$secondHolder = $mainHolder.find( '> .qodef-e-content-holder' ).last(),
				firstHeight   = $firstHolder.outerHeight(),
				secondHeight  = $secondHolder.outerHeight(),
				height        = firstHeight > secondHeight ? firstHeight : secondHeight;

			$mainHolder.height( height );

			$secondHolder.addClass( 'qodef--active' );

			$switcher.on(
				'change',
				function( e ) {
					var checked = $switcher.is( ':checked' );

					if ( checked ) {
						$secondHolder.removeClass( 'qodef--active' );
						$firstHolder.addClass( 'qodef--active' );
					} else {
						$firstHolder.removeClass( 'qodef--active' );
						$secondHolder.addClass( 'qodef--active' );
					}
				}
			)
		}
	};

	qodefCore.shortcodes.becca_core_advanced_toggle.qodefAdvancedToggle = qodefAdvancedToggle;

})( jQuery );

(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_button = {};

	$( document ).ready(
		function () {
			qodefButton.init();
		}
	);

	var qodefButton = {
		init: function () {
			this.buttons = $( '.qodef-button' );

			if ( this.buttons.length ) {
				this.buttons.each(
					function () {
						qodefButton.initItem( $( this ) );
					}
				);
			}
		},
		initItem: function ( $currentItem ) {
			qodefButton.buttonHoverColor( $currentItem );
			qodefButton.buttonHoverBgColor( $currentItem );
			qodefButton.buttonHoverBorderColor( $currentItem );
		},
		buttonHoverColor: function ( $button ) {
			if ( typeof $button.data( 'hover-color' ) !== 'undefined' ) {
				var hoverColor    = $button.data( 'hover-color' );
				var originalColor = $button.css( 'color' );

				$button.on(
					'mouseenter touchstart',
					function () {
						qodefButton.changeColor( $button, 'color', hoverColor );
					}
				);
				$button.on(
					'mouseleave touchend',
					function () {
						qodefButton.changeColor( $button, 'color', originalColor );
					}
				);
			}
		},
		buttonHoverBgColor: function ( $button ) {
			if ( typeof $button.data( 'hover-background-color' ) !== 'undefined' ) {
				var hoverBackgroundColor    = $button.data( 'hover-background-color' );
				var originalBackgroundColor = $button.css( 'background-color' );

				$button.on(
					'mouseenter touchstart',
					function () {
						qodefButton.changeColor( $button, 'background-color', hoverBackgroundColor );
					}
				);
				$button.on(
					'mouseleave touchend',
					function () {
						qodefButton.changeColor( $button, 'background-color', originalBackgroundColor );
					}
				);
			}
		},
		buttonHoverBorderColor: function ( $button ) {
			if ( typeof $button.data( 'hover-border-color' ) !== 'undefined' ) {
				var hoverBorderColor    = $button.data( 'hover-border-color' );
				var originalBorderColor = $button.css( 'borderTopColor' );

				$button.on(
					'mouseenter touchstart',
					function () {
						qodefButton.changeColor( $button, 'border-color', hoverBorderColor );
					}
				);
				$button.on(
					'mouseleave touchend',
					function () {
						qodefButton.changeColor( $button, 'border-color', originalBorderColor );
					}
				);
			}
		},
		changeColor: function ( $button, cssProperty, color ) {
			$button.css( cssProperty, color );
		}
	};

	qodefCore.shortcodes.becca_core_button.qodefButton = qodefButton;

})( jQuery );

(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_countdown = {};

	$( document ).ready(
		function () {
			qodefCountdown.init();
		}
	);

	var qodefCountdown = {
		init: function () {
			this.countdowns = $( '.qodef-countdown' );

			if ( this.countdowns.length ) {
				this.countdowns.each(
					function () {
						qodefCountdown.initItem( $( this ) );
					}
				);
			}
		},
		initItem: function ( $currentItem ) {
			var $countdownElement = $currentItem.find( '.qodef-m-date' ),
				dateFormats       = ['week', 'day', 'hour', 'minute', 'second'],
				options           = qodefCountdown.generateOptions( $currentItem, dateFormats );

			qodefCountdown.initCountdown( $countdownElement, options, dateFormats );
		},
		generateOptions: function ( $countdown, dateFormats ) {
			var options = {};

			options.date = typeof $countdown.data( 'date' ) !== 'undefined' ? $countdown.data( 'date' ) : null;

			for ( var i = 0; i < dateFormats.length; i++ ) {
				var label       = dateFormats[i] + 'Label',
					labelPlural = dateFormats[i] + 'LabelPlural';

				options[label]       = typeof $countdown.data( dateFormats[i] + '-label' ) !== 'undefined' ? $countdown.data( dateFormats[i] + '-label' ) : '';
				options[labelPlural] = typeof $countdown.data( dateFormats[i] + '-label-plural' ) !== 'undefined' ? $countdown.data( dateFormats[i] + '-label-plural' ) : '';
			}

			return options;
		},
		initCountdown: function ( $countdownElement, options, dateFormats ) {
			var countDownDate = new Date( options.date ).getTime();

			// Update the count down every 1 second
			var x = setInterval(
				function () {

					// Get today's date and time
					var now = new Date().getTime();

					// Find the distance between now and the count down date
					var distance = countDownDate - now;

					// Time calculations for days, hours, minutes and seconds
					this.weeks   = Math.floor( distance / (1000 * 60 * 60 * 24 * 7) );
					this.days    = Math.floor( (distance % (1000 * 60 * 60 * 24 * 7)) / (1000 * 60 * 60 * 24) );
					this.hours   = Math.floor( (distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60) );
					this.minutes = Math.floor( (distance % (1000 * 60 * 60)) / (1000 * 60) );
					this.seconds = Math.floor( (distance % (1000 * 60)) / 1000 );

					for ( var i = 0; i < dateFormats.length; i++ ) {
						var dateName = dateFormats[i] + 's';
						qodefCountdown.initiateDate( $countdownElement, this[dateName], dateFormats[i], options );
					}

					// If the count down is finished, write some text
					if ( distance < 0 ) {
						clearInterval( x );
						qodefCountdown.afterClearInterval( $countdownElement, dateFormats, options );
					}
				},
				1000
			);
		},
		initiateDate: function ( $countdownElement, date, dateFormat, options ) {
			var $holder = $countdownElement.find( '.qodef-' + dateFormat + 's' );

			$holder.find( '.qodef-label' ).html( ( 1 === date ) ? options[dateFormat + 'Label'] : options[dateFormat + 'LabelPlural'] );

			date = (date < 10) ? '0' + date : date;

			$holder.find( '.qodef-digit' ).html( date );
		},
		afterClearInterval: function( $countdownElement, dateFormats, options ) {
			for ( var i = 0; i < dateFormats.length; i++ ) {
				var $holder = $countdownElement.find( '.qodef-' + dateFormats[i] + 's' );

				$holder.find( '.qodef-label' ).html( options[dateFormats[i] + 'LabelPlural'] );
				$holder.find( '.qodef-digit' ).html( '00' );
			}
		}
	};

	qodefCore.shortcodes.becca_core_countdown.qodefCountdown = qodefCountdown;

})( jQuery );

(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_counter = {};

	$(window).load(
		function () {
			qodefCounter.init();
		}
	);

	var qodefCounter = {
		init: function () {
			this.counters = $( '.qodef-counter' );

			if ( this.counters.length ) {
				this.counters.each(
					function () {
						qodefCounter.initItem( $( this ) );
					}
				);
			}
		},
		initItem: function ( $currentItem ) {
			var $counterElement = $currentItem.find( '.qodef-m-digit' ),
				options         = qodefCounter.generateOptions( $currentItem );

			qodefCore.qodefIsInViewport.check(
				$currentItem,
				function () {
					qodefCounter.counterScript( $counterElement, options );
				},
				false
			);
		},
		generateOptions: function ( $counter ) {
			var options   	  		   = {};
			options.start 	  		   = typeof $counter.data( 'start-digit' ) !== 'undefined' && $counter.data( 'start-digit' ) !== '' ? $counter.data( 'start-digit' ) : 0;
			options.end   	  		   = typeof $counter.data( 'end-digit' ) !== 'undefined' && $counter.data( 'end-digit' ) !== '' ? $counter.data( 'end-digit' ) : null;
			options.step  	  		   = typeof $counter.data( 'step-digit' ) !== 'undefined' && $counter.data( 'step-digit' ) !== '' ? $counter.data( 'step-digit' ) : 1;
			options.delay 	  		   = typeof $counter.data( 'step-delay' ) !== 'undefined' && $counter.data( 'step-delay' ) !== '' ? parseInt( $counter.data( 'step-delay' ), 10 ) : 100;
			options.txtBefore 		   = typeof $counter.data( 'digit-label-before' ) !== 'undefined' && $counter.data( 'digit-label-before' ) !== '' ? $counter.data( 'digit-label-before' ) : '';
			options.txt   	  		   = typeof $counter.data( 'digit-label' ) !== 'undefined' && $counter.data( 'digit-label' ) !== '' ? $counter.data( 'digit-label' ) : '';
			options.decimalSeparators  = typeof $counter.data( 'digit-decimal-separators' ) !== 'undefined' && $counter.data( 'digit-decimal-separators' ) !== '' ? $counter.data( 'digit-decimal-separators' ) : '';

			return options;
		},
		counterScript: function ( $counterElement, options ) {
			var defaults = {
				start: 0,
				end: null,
				step: 1,
				delay: 50,
				txtBefore: '',
				txt: '',
				decimalSeparators: '',
			};

			var settings = $.extend( defaults, options || {} );
			var nb_start = parseFloat(settings.start);
			var nb_end   = parseFloat(settings.end);

			$counterElement.text( settings.txtBefore + nb_start + settings.txt );

			// Timer
			// Launches every "settings.delay"
			var counterInterval = setInterval(
				function () {
					// Definition of conditions of arrest
					if ( nb_end !== null && nb_start >= nb_end ) {
						return;
					}

					// incrementation
					nb_start = nb_start + settings.step;

					// Check is ended
					if ( nb_start >= nb_end ) {
						nb_start = nb_end;

						clearInterval( counterInterval );
					}

					// display
					if ( settings.decimalSeparators.length && 'yes' === settings.decimalSeparators ) {
						$counterElement.text( settings.txtBefore + nb_start.toLocaleString('de-DE') + settings.txt );
					} else {
						$counterElement.text( settings.txtBefore + nb_start + settings.txt );
					}
				},
				settings.delay
			);
		}
	};

	qodefCore.shortcodes.becca_core_counter.qodefCounter = qodefCounter;

})( jQuery );

(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_cursor_trail_section = {};

	qodefCore.shortcodes.becca_core_cursor_trail_section.qodefCursorTrail = qodefCore.qodefCursorTrail;

})( jQuery );

(function ($) {
    'use strict';

    qodefCore.shortcodes.becca_core_custom_font = {};

    $( window ).on(
        'load',
        function () {
            qodefCustomFont.init();
        }
    );

    var qodefCustomFont = {
        init: function () {
            this.customfonts = $('.qodef-custom-font');

            if ( this.customfonts.length ) {
                this.customfonts.each( function () {
                    var $thisCustomFont = $(this);

                    qodefCustomFont.typeOutEffect( $thisCustomFont );
                });
            }
        },
        typeOutEffect: function ( $thisCustomFont ) {
            var $typed = $thisCustomFont.find('.qodef-cf-typed');

            if ( $typed.length ) {
                $typed.each( function () {
                    var $thisTyped        = $( this ),
                        $typedWrap        = $thisTyped.parent( '.qodef-cf-typed-wrap' ),
                        $customFontHolder = $typedWrap.parent( '.qodef-custom-font' ),
                        $strings          = $typedWrap.data( 'strings' );

                    var options = {
                        strings: $strings,
                        typeSpeed: 90,
                        backDelay: 700,
                        loop: true,
                        contentType: 'text',
                        loopCount: false,
                        cursorChar: '|'
                    };

                    $customFontHolder.appear(function () {

                        if ( ! $thisTyped.hasClass( 'qodef--initialized' ) ) {

                            var typed = new Typed(
                                $thisTyped[0],
                                options
                            );
                            $thisTyped.addClass( 'qodef--initialized' );
                        }

                    }, {accX: 0, accY: -50});
                });
            }
        }
    };

    qodefCore.shortcodes.becca_core_custom_font.qodefCustomFont  = qodefCustomFont;

})(jQuery);
(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_google_map = {};

	$( document ).ready(
		function () {
			qodefGoogleMap.init();
		}
	);

	var qodefGoogleMap = {
		init: function () {
			this.holder = $( '.qodef-google-map' );

			if ( this.holder.length ) {
				this.holder.each(
					function () {
						qodefGoogleMap.initItem( $( this ) );
					}
				);
			}
		},
		initItem: function ( $currentItem ) {
			if ( typeof window.qodefGoogleMap !== 'undefined' ) {
				window.qodefGoogleMap.init( $currentItem.find( '.qodef-m-map' ) );
			}
		},
	};

	qodefCore.shortcodes.becca_core_google_map.qodefGoogleMap = qodefGoogleMap;

})( jQuery );

(function ( $ ) {
    'use strict';

    qodefCore.shortcodes.becca_core_highlight = {};

    $( document ).ready(
        function () {
            qodefHighlight.init();
        }
    );

    var qodefHighlight = {
        init: function () {
            this.holder = $( '.qodef-highlight .qodef-highlight-text' );

            if ( this.holder.length ) {
                this.holder.each(
                    function () {
                        qodefHighlight.initItem( $( this ) );
                    }
                );
            }
        },
        initItem: function ( $currentItem ) {
            var $svgPath              = $currentItem.find( '.qodef-svg--rounding path' );

            gsap.registerPlugin(ScrollTrigger);
            gsap.registerPlugin(DrawSVGPlugin);

            if ( $svgPath.length ) {
                gsap.fromTo(
                    $svgPath[0], //[0] is for passing as pure js
                    {
                        drawSVG: "0%",
                    },
                    {
                        scrollTrigger: {
                            trigger: $svgPath[0],
                            start: '100% bottom',
                            toggleActions: 'play none none none',
                        },
                        drawSVG: "100%",
                        delay: 0.3,
                        duration: 0.7,
                        ease: Power2.easeInOut,
                    }
                );
            }
        },
    };

    qodefCore.shortcodes.becca_core_highlight.qodefHighlight = qodefHighlight;

})( jQuery );

(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_icon = {};

	$( document ).ready(
		function () {
			qodefIcon.init();
		}
	);

	var qodefIcon = {
		init: function () {
			this.icons = $( '.qodef-icon-holder' );

			if ( this.icons.length ) {
				this.icons.each(
					function () {
						qodefIcon.initItem( $( this ) );
					}
				);
			}
		},
		initItem: function ( $currentItem ) {
			qodefIcon.iconHoverColor( $currentItem );
			qodefIcon.iconHoverBgColor( $currentItem );
			qodefIcon.iconHoverBorderColor( $currentItem );
		},
		iconHoverColor: function ( $iconHolder ) {
			if ( typeof $iconHolder.data( 'hover-color' ) !== 'undefined' ) {
				var spanHolder    = $iconHolder.find( 'span' ).length ? $iconHolder.find( 'span' ) : $iconHolder;
				var originalColor = spanHolder.css( 'color' );
				var hoverColor    = $iconHolder.data( 'hover-color' );

				$iconHolder.on(
					'mouseenter',
					function () {
						qodefIcon.changeColor(
							spanHolder,
							'color',
							hoverColor
						);
					}
				);
				$iconHolder.on(
					'mouseleave',
					function () {
						qodefIcon.changeColor(
							spanHolder,
							'color',
							originalColor
						);
					}
				);
			}
		},
		iconHoverBgColor: function ( $iconHolder ) {
			if ( typeof $iconHolder.data( 'hover-background-color' ) !== 'undefined' ) {
				var hoverBackgroundColor    = $iconHolder.data( 'hover-background-color' );
				var originalBackgroundColor = $iconHolder.css( 'background-color' );

				$iconHolder.on(
					'mouseenter',
					function () {
						qodefIcon.changeColor(
							$iconHolder,
							'background-color',
							hoverBackgroundColor
						);
					}
				);
				$iconHolder.on(
					'mouseleave',
					function () {
						qodefIcon.changeColor(
							$iconHolder,
							'background-color',
							originalBackgroundColor
						);
					}
				);
			}
		},
		iconHoverBorderColor: function ( $iconHolder ) {
			if ( typeof $iconHolder.data( 'hover-border-color' ) !== 'undefined' ) {
				var hoverBorderColor    = $iconHolder.data( 'hover-border-color' );
				var originalBorderColor = $iconHolder.css( 'borderTopColor' );

				$iconHolder.on(
					'mouseenter',
					function () {
						qodefIcon.changeColor(
							$iconHolder,
							'border-color',
							hoverBorderColor
						);
					}
				);
				$iconHolder.on(
					'mouseleave',
					function () {
						qodefIcon.changeColor(
							$iconHolder,
							'border-color',
							originalBorderColor
						);
					}
				);
			}
		},
		changeColor: function ( iconElement, cssProperty, color ) {
			iconElement.css(
				cssProperty,
				color
			);
		}
	};

	qodefCore.shortcodes.becca_core_icon.qodefIcon = qodefIcon;

})( jQuery );

(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_image_gallery                    = {};
	qodefCore.shortcodes.becca_core_image_gallery.qodefSwiper        = qodef.qodefSwiper;
	qodefCore.shortcodes.becca_core_image_gallery.qodefMasonryLayout = qodef.qodefMasonryLayout;
	qodefCore.shortcodes.becca_core_image_gallery.qodefMagnificPopup = qodef.qodefMagnificPopup;
	qodefCore.shortcodes.becca_core_image_gallery.qodefCustomCursor  = qodefCore.qodefCustomCursor;

})( jQuery );

(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_image_with_text                    = {};
	qodefCore.shortcodes.becca_core_image_with_text.qodefMagnificPopup = qodef.qodefMagnificPopup;

})( jQuery );

(function ( $ ) {
    'use strict';

    qodefCore.shortcodes.becca_core_nft_info_banner = {};

})( jQuery );

(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_progress_bar = {};

	$( document ).ready(
		function () {
			qodefProgressBar.init();
		}
	);

	/**
	 * Init progress bar shortcode functionality
	 */
	var qodefProgressBar = {
		init: function () {
			this.holder = $( '.qodef-progress-bar' );

			if ( this.holder.length ) {
				this.holder.each(
					function () {
						qodefProgressBar.initItem( $( this ) );
					}
				);
			}
		},
		initItem: function ( $currentItem ) {
			var layout = $currentItem.data( 'layout' );

			qodefCore.qodefIsInViewport.check(
				$currentItem,
				function () {
					$currentItem.addClass( 'qodef--init' );

					var $container = $currentItem.find( '.qodef-m-canvas' ),
						data       = qodefProgressBar.generateBarData( $currentItem, layout ),
						number     = $currentItem.data( 'number' ) / 100;

					switch (layout) {
						case 'circle':
							qodefProgressBar.initCircleBar( $container, data, number );
							break;
						case 'semi-circle':
							qodefProgressBar.initSemiCircleBar( $container, data, number );
							break;
						case 'line':
							data = qodefProgressBar.generateLineData( $currentItem, number );
							qodefProgressBar.initLineBar( $container, data );
							break;
						case 'custom':
							qodefProgressBar.initCustomBar( $container, data, number );
							break;
					}
				},
				false
			);
		},
		generateBarData: function ( thisBar, layout ) {
			var activeWidth   = thisBar.data( 'active-line-width' );
			var activeColor   = thisBar.data( 'active-line-color' );
			var inactiveWidth = thisBar.data( 'inactive-line-width' );
			var inactiveColor = thisBar.data( 'inactive-line-color' );
			var easing        = 'linear';
			var duration      = typeof thisBar.data( 'duration' ) !== 'undefined' && thisBar.data( 'duration' ) !== '' ? parseInt( thisBar.data( 'duration' ), 10 ) : 1600;
			var textColor     = thisBar.data( 'text-color' );

			return {
				strokeWidth: activeWidth,
				color: activeColor,
				trailWidth: inactiveWidth,
				trailColor: inactiveColor,
				easing: easing,
				duration: duration,
				svgStyle: {
					width: '100%',
					height: '100%'
				},
				text: {
					style: {
						color: textColor
					},
					autoStyleContainer: false
				},
				from: {
					color: inactiveColor
				},
				to: {
					color: activeColor
				},
				step: function ( state, bar ) {
					if ( layout !== 'custom' ) {
						bar.setText( Math.round( bar.value() * 100 ) + '%' );
					}
				},
			};
		},
		generateLineData: function ( thisBar, number ) {
			var height         = thisBar.data( 'active-line-width' );
			var activeColor    = thisBar.data( 'active-line-color' );
			var inactiveHeight = thisBar.data( 'inactive-line-width' );
			var inactiveColor  = thisBar.data( 'inactive-line-color' );
			var duration       = typeof thisBar.data( 'duration' ) !== 'undefined' && thisBar.data( 'duration' ) !== '' ? parseInt( thisBar.data( 'duration' ), 10 ) : 1600;
			var textColor      = thisBar.data( 'text-color' );

			return {
				percentage: number * 100,
				duration: duration,
				fillBackgroundColor: activeColor,
				backgroundColor: inactiveColor,
				height: height,
				inactiveHeight: inactiveHeight,
				followText: thisBar.hasClass( 'qodef-percentage--floating' ),
				textColor: textColor,
			};
		},
		initCircleBar: function ( $container, data, number ) {
			if ( qodefProgressBar.checkBar( $container ) ) {
				var $bar = new ProgressBar.Circle( $container[0], data );

				$bar.animate( number );
			}
		},
		initSemiCircleBar: function ( $container, data, number ) {
			if ( qodefProgressBar.checkBar( $container ) ) {
				var $bar = new ProgressBar.SemiCircle( $container[0], data );

				$bar.animate( number );
			}
		},
		initCustomBar: function ( $container, data, number ) {
			if ( qodefProgressBar.checkBar( $container ) ) {
				var $bar = new ProgressBar.Path( $container[0], data );

				$bar.set( 0 );
				$bar.animate( number );
			}
		},
		initLineBar: function ( $container, data ) {
			$container.LineProgressbar( data );
		},
		checkBar: function ( $container ) {
			// check if svg is already in container, elementor fix
			return ! $container.find( 'svg' ).length;
		}
	};

	qodefCore.shortcodes.becca_core_progress_bar.qodefProgressBar = qodefProgressBar;

})( jQuery );

(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_single_image = {};

	$( document ).ready(
		function () {
			qodefSingleImageMask.init();
		}
	);

	$( window ).resize(
		function () {
			qodefSingleImageMask.init();
		}
	);

	var qodefSingleImageMask = {
		init: function () {
			var $holders = $( '.qodef-single-image.qodef--morph-mask' );

			if ( $holders.length ) {
				$holders.each( function () {
					var thisHolder = $( this );

					qodefSingleImageMask.initMask( thisHolder );
				} );
			}

		},
		initMask: function ( $currentItem ) {
			var $svg                     = $currentItem.find( 'svg' ),
				clipPath                 = $svg.find( 'clipPath' ),
				maskId                   = clipPath.attr( 'id' ),
				svgWidth                 = Math.floor( $svg.width() ),
				svgHeight                = Math.floor( $svg.height() ),
				normalizedSvgWidthRatio  = 1 / svgWidth,
				normalizedSvgHeightRatio = 1 / svgHeight,
				$imageHolder = $currentItem.find('.qodef-m-image');

			clipPath.css(
				'transform',
				`scale(${normalizedSvgWidthRatio} , ${normalizedSvgHeightRatio})`
			);
			$imageHolder.css(
				{
					'clip-path': `url(#${maskId})`,
				}
			);

			qodefCore.qodefIsInViewport.check(
				$currentItem,
				() => {
					$currentItem.addClass( 'qodef--appeared' );
				},
			);

			let  $revLayer = $currentItem.closest('rs-layer'),
				 isInRev = $revLayer.length;

			if ( !isInRev ){
				qodefSingleImageMask.initMorph( $currentItem );
			} else {
				qodefSingleImageMask.iniMorphOnRevSlideChange( $currentItem );
			}
		},
		initMorph: function ( $currentItem, customCall = false ) {
			gsap.registerPlugin( MorphSVGPlugin );

			let svg         = $currentItem.find( 'svg' ),
				path        = svg.find( 'path' )[0],
				initialPath = path.getAttribute( 'd' ),
				morphPath   = svg.find( 'path' )[1] ? svg.find( 'path' )[1].getAttribute( 'd' ) : initialPath,
				duration    = 3;

			let tl = gsap.timeline( {
				paused: true,
				repeat: -1,
			} );

			tl
			.fromTo(
				path,
				{
					morphSVG: {
						shape: initialPath,
					},
				},
				{
					morphSVG: {
						shape: morphPath,
					},
					duration: duration,
					ease: Linear.easeNone,
				}
			)
			.fromTo(
				path,
				{
					morphSVG: {
						shape: morphPath,
					},
				},
				{
					morphSVG: {
						shape: initialPath,
					},
					duration: duration,
					ease: Linear.easeNone,
				}
			);

			if ( ! customCall ) {
				qodefCore.qodefIsInViewport.check(
					$currentItem,
					() => {
						tl.play();
					},
					false,
					() => {
						tl.pause();
					},
				);
			} else {
				return tl;
			}
		},
		iniMorphOnRevSlideChange: function($currentItem){

			let tl  = qodefSingleImageMask.initMorph( $currentItem, true );

			tl.play();

			let revSvgMorphTl = gsap.timeline({
				paused : true,
				onStart:()=>{
					// tl.pause();
				},
				onComplete:()=>{
					// tl.play();
				}
			});

			revSvgMorphTl
			.to(
				$currentItem , {
					'--qodef--morph-shape-scale-x': '-=.1',
					'--qodef--morph-shape-scale-y': '-=.1',
					duration: .6,
				},
			)
			.to(
				$currentItem , {
					'--qodef--morph-shape-scale-x': '+=.1',
					'--qodef--morph-shape-scale-y': '+=.1',
					duration: .6,
				}
			)
			.to(
				$currentItem , {
					duration: .7,
				},
			)


			const revapi = $currentItem.closest('rs-module');

			revapi.bind('revolution.slide.onbeforeswap',
				function() {
					gsap.to(
						$currentItem , {
							'--qodef-morph-rotate': '+=30',
							duration: 1,
							onStart:()=>{
								revSvgMorphTl.play();
							},
						}
					)
				}
			);
		}
	};

	qodefCore.shortcodes.becca_core_single_image.qodefSingleImageMask = qodefSingleImageMask;

})( jQuery );

(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_tabs = {};

	$( document ).ready(
		function () {
			qodefTabs.init();
		}
	);

	var qodefTabs = {
		init: function () {
			this.holder = $( '.qodef-tabs' );

			if ( this.holder.length ) {
				this.holder.each(
					function () {
						qodefTabs.initItem( $( this ) );
					}
				);
			}
		},
		initItem: function ( $currentItem ) {
			$currentItem.children( '.qodef-tabs-content' ).each(
				function ( index ) {
					index = index + 1;

					var $that    = $( this ),
						link     = $that.attr( 'id' ),
						$navItem = $that.parent().find( '.qodef-tabs-navigation li:nth-child(' + index + ') a' ),
						navLink  = $navItem.attr( 'href' );

					link = '#' + link;

					if ( link.indexOf( navLink ) > -1 ) {
						$navItem.attr(
							'href',
							link
						);
					}
				}
			);

			$currentItem.addClass( 'qodef--init' ).tabs();
		},
		setHeight ( $holder ) {
			var $navigation      = $holder.find( '.qodef-tabs-navigation' ),
				$content         = $holder.find( '.qodef-tabs-content' ),
				navHeight,
				contentHeight,
				maxContentHeight = 0;

			if ( $navigation.length ) {
				navHeight = $navigation.outerHeight( true );
			}

			if ( $content.length ) {
				$content.each(
					function () {
						contentHeight = $( this ).outerHeight( true );
						maxContentHeight = contentHeight > maxContentHeight ? contentHeight : maxContentHeight;
					}
				)
			}

			$holder.height(navHeight + maxContentHeight);
		}
	};

	qodefCore.shortcodes.becca_core_tabs.qodefTabs = qodefTabs;

})( jQuery );

(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_video_button                    = {};
	qodefCore.shortcodes.becca_core_video_button.qodefMagnificPopup = qodef.qodefMagnificPopup;

})( jQuery );

(function ($) {
    "use strict";
	
	qodefCore.shortcodes.becca_workflow_gallery = {};

    $(window).load(function () {
        /*qodefWorkflow.init();*/
        setTimeout(function() {
            qodefWorkflow.qodefAnimateWorkflowLine();
        }, 500);
    });

    var qodefWorkflow = {
        init: function () {
            this.holder = $('.qodef-workflow');

            if (this.holder.length) {
                this.holder.each(function () {
                    var $thisHolder = $(this),
                        $links = $thisHolder.find('.qodef-m-item');

                    if ($thisHolder.hasClass('qodef-type--accordion')) {
                        var $swiperSlider = new Swiper($thisHolder.find('.swiper-container')[0], {
                            loop: true,
                            slidesPerView: 'auto',
                            centeredSlides: true,
                            speed: 1400,
                            mousewheel: true,
                            init: false
                        });

                        $thisHolder.waitForImages(function () {
                            $swiperSlider.init();
                        });

                        $swiperSlider.on('init', function () {
                            $thisHolder.find('.swiper-slide-active').addClass('qodef--active');

                            $swiperSlider.on('slideChangeTransitionStart', function () {
                                var $swiperSlides = $thisHolder.find('.swiper-slide'),
                                    $activeSlideItem = $thisHolder.find('.swiper-slide-active');
                                
                                $swiperSlides.removeClass('qodef--active');

                                $activeSlideItem.addClass('qodef--active');
                            });

                            $thisHolder.find('.swiper-slide').on('click', function (e) {
                                var $thisSwiperLink = $(this),
                                    $activeSlideItem = $thisHolder.find('.swiper-slide-active');

                                if (!$thisSwiperLink.hasClass('swiper-slide-active')) {
                                    e.preventDefault();
                                    e.stopImmediatePropagation();

                                    if (e.pageX < $activeSlideItem.offset().left) {
                                        $swiperSlider.slidePrev();
                                        return false;
                                    }

                                    if (e.pageX > $activeSlideItem.offset().left + $activeSlideItem.outerWidth()) {
                                        $swiperSlider.slideNext();
                                        return false;
                                    }
                                }
                            });

                            $thisHolder.addClass('qodef--init');
                        });
                    } else {
                        $links.eq(0).addClass('qodef--active');

                        $links.on('touchstart mouseenter', function (e) {
                            var $thisLink = $(this);

                            if (!qodef.html.hasClass('touchevents') || (!$thisLink.hasClass('qodef--active') && qodef.windowWidth > 680)) {
                                e.preventDefault();
                                $links.removeClass('qodef--active').eq($thisLink.index()).addClass('qodef--active');
                            }
                        }).on('touchend mouseleave', function () {
                            var $thisLink = $(this);

                            if (!qodef.html.hasClass('touchevents') || (!$thisLink.hasClass('qodef--active') && qodef.windowWidth > 680)) {
                                $links.removeClass('qodef--active').eq($thisLink.index()).addClass('qodef--active');
                            }
                        });

                        $thisHolder.addClass('qodef--init');
                    }
                });
            }
        },
        qodefAnimateWorkflowLine: function() {
            var workflow = $('.qodef-workflow.qodef-layout--list');
    
            if (workflow.length && qodef.windowWidth > 680) {
                workflow.each(function() {
                    var thisWorkflow = $(this),
                        workflowLine = thisWorkflow.find('.qodef-m-cover-line'),
                        workflowCircles = thisWorkflow.find('.qodef-m-circle'),
                        linesLength = workflowLine.length - 1,
                        progressMax = 0,
                        progress = 0,
                        lastScrollTop = 0,
                        st,
                        moveAmount,
                        goingDown = true,
                        elementOffsetTop = 250, // the offset to start animation inside element
                        elementOffsetBottom = 400,
                        thresholdValue = 0,
                        circleActiveBgColor = workflowLine.css('#7c2ff9');

                    // Calculate Progress Max (Combined Workflow Line Height)
                    workflowLine.each(function(i) {
                        var thisLineHeight = $(this).height();
                        if (i !== linesLength) {
                            progressMax += thisLineHeight;
                        }
                    });

                    // Set Workflow Circles threshold data
                    var thresholdDistance = progressMax / linesLength;
                    workflowCircles.each(function() {
                        var thisCircle = $(this);
                        thisCircle.data('scroll-threshold', thresholdValue);
                        thresholdValue = thresholdValue + thresholdDistance;
                    });

                    // Append follow line
                    thisWorkflow.find('.qodef-e-workflow-item:first-child').prepend('<div class="qodef-m-cover-follow-line"></div>');
                    var workflowFollowLine = thisWorkflow.find('.qodef-m-cover-follow-line');
                    workflowFollowLine.css('background-color', '#bf99fc');

                    // Calc Positions Top and Bottom for Workflow lines
                    var elementPosTop = workflowLine.first().offset().top;
                    var elementPosBottom = workflowLine.first().offset().top + progressMax;

                    // Scrolling Logic
                    $(window).on('scroll', function() {
                        st = $(this).scrollTop();

                        // Get Scroll Direction
                        if (st < lastScrollTop) {
                            goingDown = false;
                        } else {
                            goingDown = true;
                        }

                        // Get Scroll Amount
                        moveAmount = Math.abs(st - lastScrollTop);
                        lastScrollTop = st;
                        
                        // Going Down inside element
                        if (st + qodef.windowHeight > elementPosTop + elementOffsetTop) {
                            if (goingDown) {
                                progress += moveAmount;
                            }
                            if (progress >= progressMax) {
                               progress = progressMax;
                            }
                            
                            workflowFollowLine.css({'height': progress + 'px'});
                        } else if (st + qodef.windowHeight < elementPosTop + elementOffsetTop) {
                            progress = 0;
                        }

                        // Going Up inside element
                        if (st + qodef.windowHeight < elementPosBottom + elementOffsetBottom) {
                            if (!goingDown) {
                                progress -= moveAmount;
                            }
                            if (progress < 0) {
                                progress = 0;
                             }
                            workflowFollowLine.css({'height': progress + 'px'});
                        } else if (st + qodef.windowHeight > elementPosBottom + elementOffsetBottom) {
                            progress = progressMax;
                        }

                        // Fill Workflow Circles
                        workflowCircles.each(function() {
                            var thisCircle = $(this);
                            if (progress >= thisCircle.data('scroll-threshold')) {
                                thisCircle.addClass('qodef-m-circle--active');
                                thisCircle.css('background-color', '#7c2ff9');
                            } else if (progress < thisCircle.data('scroll-threshold')) {
                                thisCircle.removeClass('qodef-m-circle--active');
                                thisCircle.css('background-color', '#eadefe');
                            }
                        })
                    });
                });
            }
        }
    };
	
	qodefCore.shortcodes.becca_workflow_gallery.qodefWorkflow = qodefWorkflow;

})(jQuery);
(function ( $ ) {
	'use strict';

	$( window ).on(
		'load',
		function () {
			qodefStickySidebar.init();
		}
	);

	var qodefStickySidebar = {
		init: function () {
			var info = $( '.widget_becca_core_sticky_sidebar' );

			if ( info.length && qodefCore.windowWidth > 1024 ) {
				info.wrapper = info.parents( '#qodef-page-sidebar' );
				info.offsetM = info.offset().top - info.wrapper.offset().top;
				info.adj     = 15;

				qodefStickySidebar.callStack( info );

				$( window ).on(
					'resize',
					function () {
						if ( qodefCore.windowWidth > 1024 ) {
							qodefStickySidebar.callStack( info );
						}
					}
				);

				$( window ).on(
					'scroll',
					function () {
						if ( qodefCore.windowWidth > 1024 ) {
							qodefStickySidebar.infoPosition( info );
						}
					}
				);
			}
		},
		calc: function ( info ) {
			var content = $( '.qodef-page-content-section' ),
				headerH = qodefCore.body.hasClass( 'qodef-header-appearance--none' ) ? 0 : parseInt( qodefGlobal.vars.headerHeight, 10 );

			// If posts not found set content to have the same height as the sidebar
			if ( qodefCore.windowWidth > 1024 && content.height() < 100 ) {
				content.css( 'height', info.wrapper.height() - content.height() );
			}

			info.start = content.offset().top;
			info.end   = content.outerHeight();
			info.h     = info.wrapper.height();
			info.w     = info.outerWidth();
			info.left  = info.offset().left;
			info.top   = headerH + qodefGlobal.vars.adminBarHeight - info.offsetM;
			info.data( 'state', 'top' );
		},
		infoPosition: function ( info ) {
			if ( qodefCore.scroll < info.start - info.top && qodefCore.scroll + info.h && info.data( 'state' ) !== 'top' ) {
				gsap.to(
					info.wrapper,
					.1,
					{
						y: 5,
					}
				);
				gsap.to(
					info.wrapper,
					.3,
					{
						y: 0,
						delay: .1,
					}
				);
				info.data( 'state', 'top' );
				info.wrapper.css(
					{
						'position': 'static',
					}
				);
			} else if ( qodefCore.scroll >= info.start - info.top && qodefCore.scroll + info.h + info.adj <= info.start + info.end &&
				info.data( 'state' ) !== 'fixed' ) {
				var c = info.data( 'state' ) === 'top' ? 1 : -1;
				info.data( 'state', 'fixed' );
				info.wrapper.css(
					{
						'position': 'fixed',
						'top': info.top,
						'left': info.left,
						'width': info.w,
					}
				);
				gsap.fromTo(
					info.wrapper,
					.2,
					{
						y: 0
					},
					{
						y: c * 10,
						ease: Power4.easeInOut
					}
				);
				gsap.to(
					info.wrapper,
					.2,
					{
						y: 0,
						delay: .2,
					}
				);
			} else if ( qodefCore.scroll + info.h + info.adj > info.start + info.end && info.data( 'state' ) !== 'bottom' ) {
				info.data( 'state', 'bottom' );
				info.wrapper.css(
					{
						'position': 'absolute',
						'top': info.end - info.h - info.adj,
						'left': 'auto',
						'width': info.w,
					}
				);
				gsap.fromTo(
					info.wrapper,
					.1,
					{
						y: 0
					},
					{
						y: -5,
					}
				);
				gsap.to(
					info.wrapper,
					.3,
					{
						y: 0,
						delay: .1,
					}
				);
			}
		},
		callStack: function ( info ) {
			this.calc( info );
			this.infoPosition( info );
		}
	};

})( jQuery );

(function ( $ ) {
	'use strict';

	var shortcode = 'becca_core_blog_list';

	qodefCore.shortcodes[shortcode] = {};

	if ( typeof qodefCore.listShortcodesScripts === 'object' ) {
		$.each(
			qodefCore.listShortcodesScripts,
			function ( key, value ) {
				qodefCore.shortcodes[shortcode][key] = value;
			}
		);
	}

	qodefCore.shortcodes[shortcode].qodefResizeIframes = qodef.qodefResizeIframes;

})( jQuery );

(function ( $ ) {
	'use strict';

	$( document ).ready(
	    function () {
            qodefVerticalSlidingNavMenu.init();
        }
	);

	/**
	 * Function object that represents vertical menu area.
	 * @returns {{init: Function}}
	 */
	var qodefVerticalSlidingNavMenu = {
		openedScroll: 0,

		initNavigation: function ( $verticalSlidingMenuObject ) {
			var $verticalSlidingNavObject = $verticalSlidingMenuObject.find( '.qodef-header-vertical-sliding-navigation' );

			if ( $verticalSlidingNavObject.hasClass( 'qodef-vertical-sliding-drop-down--below' ) ) {
				qodefVerticalSlidingNavMenu.dropdownClickToggle( $verticalSlidingNavObject );
			} else if ( $verticalSlidingNavObject.hasClass( 'qodef-vertical-sliding-drop-down--side' ) ) {
				qodefVerticalSlidingNavMenu.dropdownFloat( $verticalSlidingNavObject );
			}
		},
		dropdownClickToggle: function ( $verticalSlidingNavObject ) {
			var $menuItems = $verticalSlidingNavObject.find( 'ul li.menu-item-has-children' );

			$menuItems.each(
				function () {
					var $elementToExpand = $( this ).find( ' > .qodef-drop-down-second, > ul' );
					var menuItem         = this;
					var $dropdownOpener  = $( this ).find( '> a' );
					var slideUpSpeed     = 'fast';
					var slideDownSpeed   = 'slow';

					$dropdownOpener.on(
						'click tap',
						function ( e ) {
							e.preventDefault();
							e.stopPropagation();

							if ( $elementToExpand.is( ':visible' ) ) {
								$( menuItem ).removeClass( 'qodef-menu-item--open' );
								$elementToExpand.slideUp( slideUpSpeed );
							} else if ( $dropdownOpener.parent().parent().children().hasClass( 'qodef-menu-item--open' ) && $dropdownOpener.parent().parent().parent().hasClass( 'qodef-vertical-menu' ) ) {
								$( this ).parent().parent().children().removeClass( 'qodef-menu-item--open' );
								$( this ).parent().parent().children().find( ' > .qodef-drop-down-second' ).slideUp( slideUpSpeed );

								$( menuItem ).addClass( 'qodef-menu-item--open' );
								$elementToExpand.slideDown( slideDownSpeed );
							} else {

								if ( ! $( this ).parents( 'li' ).hasClass( 'qodef-menu-item--open' ) ) {
									$menuItems.removeClass( 'qodef-menu-item--open' );
									$menuItems.find( ' > .qodef-drop-down-second, > ul' ).slideUp( slideUpSpeed );
								}

								if ( $( this ).parent().parent().children().hasClass( 'qodef-menu-item--open' ) ) {
									$( this ).parent().parent().children().removeClass( 'qodef-menu-item--open' );
									$( this ).parent().parent().children().find( ' > .qodef-drop-down-second, > ul' ).slideUp( slideUpSpeed );
								}

								$( menuItem ).addClass( 'qodef-menu-item--open' );
								$elementToExpand.slideDown( slideDownSpeed );
							}
						}
					);
				}
			);
		},
		dropdownFloat: function ( $verticalSlidingNavObject ) {
			var $menuItems = $verticalSlidingNavObject.find( 'ul li.menu-item-has-children' );
			var $allDropdowns = $menuItems.find( ' > .qodef-drop-down-second > .qodef-drop-down-second-inner > ul, > ul' );

			$menuItems.each(
				function () {
					var $elementToExpand = $( this ).find( ' > .qodef-drop-down-second > .qodef-drop-down-second-inner > ul, > ul' );
					var menuItem         = this;

					if ( Modernizr.touch ) {
						var $dropdownOpener = $( this ).find( '> a' );

						$dropdownOpener.on(
							'click tap',
							function ( e ) {
								e.preventDefault();
								e.stopPropagation();

								if ( $elementToExpand.hasClass( 'qodef-float--open' ) ) {
									$elementToExpand.removeClass( 'qodef-float--open' );
									$( menuItem ).removeClass( 'qodef-menu-item--open' );
								} else {
									if ( ! $( this ).parents( 'li' ).hasClass( 'qodef-menu-item--open' ) ) {
										$menuItems.removeClass( 'qodef-menu-item--open' );
										$allDropdowns.removeClass( 'qodef-float--open' );
									}

									$elementToExpand.addClass( 'qodef-float--open' );
									$( menuItem ).addClass( 'qodef-menu-item--open' );
								}
							}
						);
					} else {
						//must use hoverIntent because basic hover effect doesn't catch dropdown
						//it doesn't start from menu item's edge
						$( this ).hoverIntent(
							{
								over: function () {
									$elementToExpand.addClass( 'qodef-float--open' );
									$( menuItem ).addClass( 'qodef-menu-item--open' );
								},
								out: function () {
									$elementToExpand.removeClass( 'qodef-float--open' );
									$( menuItem ).removeClass( 'qodef-menu-item--open' );
								},
								timeout: 300
							}
						);
					}
				}
			);
		},
		verticalSlidingAreaScrollable: function ( $verticalSlidingMenuObject ) {
			return $verticalSlidingMenuObject.hasClass( 'qodef-with-scroll' );
		},
		initVerticalSlidingAreaScroll: function ( $verticalSlidingMenuObject ) {
			if ( qodefVerticalSlidingNavMenu.verticalSlidingAreaScrollable( $verticalSlidingMenuObject ) && typeof qodefCore.qodefPerfectScrollbar === 'object' ) {
				qodefCore.qodefPerfectScrollbar.init( $verticalSlidingMenuObject );
			}
		},
		verticalSlidingAreaShowHide: function ( $verticalSlidingMenuObject ) {
			var $verticalSlidingMenuOpener = $verticalSlidingMenuObject.find( '.qodef-vertical-sliding-menu-opener' );

			$verticalSlidingMenuOpener.on(
				'click',
				function ( e ) {
					e.preventDefault();

					var $thisOpener = $( this );

					if ( ! $verticalSlidingMenuObject.hasClass( 'qodef-vertical-sliding-menu--opened' ) ) {
						$thisOpener.addClass( 'qodef--opened' );
						$verticalSlidingMenuObject.addClass( 'qodef-vertical-sliding-menu--opened' );
						qodefVerticalSlidingNavMenu.openedScroll = qodef.window.scrollTop();
					} else {
						$thisOpener.removeClass( 'qodef--opened' );
						$verticalSlidingMenuObject.removeClass( 'qodef-vertical-sliding-menu--opened' );
					}
				}
			);
		},
		verticalSlidingAreaCloseOnScroll: function ( $verticalSlidingMenuObject ) {
			qodef.window.on(
				'scroll',
				function () {
					if ( $verticalSlidingMenuObject.hasClass( 'qodef-vertical-sliding-menu--opened' ) && Math.abs( qodef.scroll - qodefVerticalSlidingNavMenu.openedScroll ) > 400 ) {
						$verticalSlidingMenuObject.find( '.qodef-vertical-sliding-menu-opener' ).removeClass( 'qodef--opened' );
						$verticalSlidingMenuObject.removeClass( 'qodef-vertical-sliding-menu--opened' );
					}
				}
			);
		},
		init: function () {
			var $verticalSlidingMenuObject = $( '.qodef-header--vertical-sliding #qodef-page-header' );

			if ( $verticalSlidingMenuObject.length ) {
				qodefVerticalSlidingNavMenu.verticalSlidingAreaShowHide( $verticalSlidingMenuObject );
				qodefVerticalSlidingNavMenu.verticalSlidingAreaCloseOnScroll( $verticalSlidingMenuObject );
				qodefVerticalSlidingNavMenu.initNavigation( $verticalSlidingMenuObject );
				qodefVerticalSlidingNavMenu.initVerticalSlidingAreaScroll( $verticalSlidingMenuObject );
			}
		}
	};

})( jQuery );

(function ( $ ) {
	'use strict';

	var fixedHeaderAppearance = {
		showHideHeader: function ( $pageOuter, $header ) {
			if ( qodefCore.windowWidth > 1024 ) {
				if ( qodefCore.scroll <= 0 ) {
					qodefCore.body.removeClass( 'qodef-header--fixed-display' );
					$pageOuter.css( 'padding-top', '0' );
					$header.css( 'margin-top', '0' );
				} else {
					qodefCore.body.addClass( 'qodef-header--fixed-display' );
					$pageOuter.css( 'padding-top', parseInt( qodefGlobal.vars.headerHeight + qodefGlobal.vars.topAreaHeight ) + 'px' );
					$header.css( 'margin-top', parseInt( qodefGlobal.vars.topAreaHeight ) + 'px' );
				}
			}
		},
		init: function () {

			if ( ! qodefCore.body.hasClass( 'qodef-header--vertical' ) ) {
				var $pageOuter = $( '#qodef-page-outer' ),
					$header    = $( '#qodef-page-header' );

				fixedHeaderAppearance.showHideHeader( $pageOuter, $header );

				$( window ).scroll(
					function () {
						fixedHeaderAppearance.showHideHeader( $pageOuter, $header );
					}
				);

				$( window ).resize(
					function () {
						$pageOuter.css( 'padding-top', '0' );
						fixedHeaderAppearance.showHideHeader( $pageOuter, $header );
					}
				);
			}
		}
	};

	qodefCore.fixedHeaderAppearance = fixedHeaderAppearance.init;

})( jQuery );

(function ( $ ) {
	'use strict';

	var stickyHeaderAppearance = {
		header: '',
		docYScroll: 0,
		init: function () {
			var displayAmount = stickyHeaderAppearance.displayAmount();

			// Set variables
			stickyHeaderAppearance.header 	  = $( '.qodef-header-sticky' );
			stickyHeaderAppearance.docYScroll = $( document ).scrollTop();

			// Set sticky visibility
			stickyHeaderAppearance.setVisibility( displayAmount );

			$( window ).scroll(
				function () {
					stickyHeaderAppearance.setVisibility( displayAmount );
				}
			);
		},
		displayAmount: function () {
			if ( qodefGlobal.vars.qodefStickyHeaderScrollAmount !== 0 ) {
				return parseInt( qodefGlobal.vars.qodefStickyHeaderScrollAmount, 10 );
			} else {
				return parseInt( qodefGlobal.vars.headerHeight + qodefGlobal.vars.adminBarHeight, 10 );
			}
		},
		setVisibility: function ( displayAmount ) {
			var isStickyHidden = qodefCore.scroll < displayAmount;

			if ( stickyHeaderAppearance.header.hasClass( 'qodef-appearance--up' ) ) {
				var currentDocYScroll = $( document ).scrollTop();

				isStickyHidden = (currentDocYScroll > stickyHeaderAppearance.docYScroll && currentDocYScroll > displayAmount) || (currentDocYScroll < displayAmount);

				stickyHeaderAppearance.docYScroll = $( document ).scrollTop();
			}

			stickyHeaderAppearance.showHideHeader( isStickyHidden );
		},
		showHideHeader: function ( isStickyHidden ) {
			if ( isStickyHidden ) {
				qodefCore.body.removeClass( 'qodef-header--sticky-display' );
			} else {
				qodefCore.body.addClass( 'qodef-header--sticky-display' );
			}
		},
	};

	qodefCore.stickyHeaderAppearance = stickyHeaderAppearance.init;

})( jQuery );

(function ( $ ) {
	'use strict';

	$( document ).ready(
		function () {
			qodefSearchCoversHeader.init();
		}
	);

	var qodefSearchCoversHeader = {
		init: function () {
			var $searchOpener = $( 'a.qodef-search-opener' ),
				$searchForm   = $( '.qodef-search-cover-form' ),
				$searchClose  = $searchForm.find( '.qodef-m-close' );

			if ( $searchOpener.length && $searchForm.length ) {
				$searchOpener.on(
					'click',
					function ( e ) {
						e.preventDefault();
						qodefSearchCoversHeader.openCoversHeader( $searchForm );
					}
				);
				$searchClose.on(
					'click',
					function ( e ) {
						e.preventDefault();
						qodefSearchCoversHeader.closeCoversHeader( $searchForm );
					}
				);
			}
		},
		openCoversHeader: function ( $searchForm ) {
			qodefCore.body.addClass( 'qodef-covers-search--opened qodef-covers-search--fadein' );
			qodefCore.body.removeClass( 'qodef-covers-search--fadeout' );

			setTimeout(
				function () {
					$searchForm.find( '.qodef-m-form-field' ).focus();
				},
				600
			);
		},
		closeCoversHeader: function ( $searchForm ) {
			qodefCore.body.removeClass( 'qodef-covers-search--opened qodef-covers-search--fadein' );
			qodefCore.body.addClass( 'qodef-covers-search--fadeout' );

			setTimeout(
				function () {
					$searchForm.find( '.qodef-m-form-field' ).val( '' );
					$searchForm.find( '.qodef-m-form-field' ).blur();
					qodefCore.body.removeClass( 'qodef-covers-search--fadeout' );
				},
				300
			);
		}
	};

})( jQuery );

(function ( $ ) {
	'use strict';

	$( document ).ready(
		function () {
			qodefSearchFullscreen.init();
		}
	);

	var qodefSearchFullscreen = {
		init: function () {
			var $searchOpener = $( 'a.qodef-search-opener' ),
				$searchHolder = $( '.qodef-fullscreen-search-holder' ),
				$searchClose  = $searchHolder.find( '.qodef-m-close' );

			if ( $searchOpener.length && $searchHolder.length ) {
				$searchOpener.on(
					'click',
					function ( e ) {
						e.preventDefault();
						if ( qodefCore.body.hasClass( 'qodef-fullscreen-search--opened' ) ) {
							qodefSearchFullscreen.closeFullscreen( $searchHolder );
						} else {
							qodefSearchFullscreen.openFullscreen( $searchHolder );
						}
					}
				);
				$searchClose.on(
					'click',
					function ( e ) {
						e.preventDefault();
						qodefSearchFullscreen.closeFullscreen( $searchHolder );
					}
				);

				//Close on escape
				$( document ).keyup(
					function ( e ) {
						if ( e.keyCode === 27 && qodefCore.body.hasClass( 'qodef-fullscreen-search--opened' ) ) { //KeyCode for ESC button is 27
							qodefSearchFullscreen.closeFullscreen( $searchHolder );
						}
					}
				);
			}
		},
		openFullscreen: function ( $searchHolder ) {
			qodefCore.body.removeClass( 'qodef-fullscreen-search--fadeout' );
			qodefCore.body.addClass( 'qodef-fullscreen-search--opened qodef-fullscreen-search--fadein' );

			setTimeout(
				function () {
					$searchHolder.find( '.qodef-m-form-field' ).focus();
				},
				900
			);

			qodefCore.qodefScroll.disable();
		},
		closeFullscreen: function ( $searchHolder ) {
			qodefCore.body.removeClass( 'qodef-fullscreen-search--opened qodef-fullscreen-search--fadein' );
			qodefCore.body.addClass( 'qodef-fullscreen-search--fadeout' );

			setTimeout(
				function () {
					$searchHolder.find( '.qodef-m-form-field' ).val( '' );
					$searchHolder.find( '.qodef-m-form-field' ).blur();
					qodefCore.body.removeClass( 'qodef-fullscreen-search--fadeout' );
				},
				300
			);

			qodefCore.qodefScroll.enable();
		}
	};

})( jQuery );

(function ( $ ) {
	'use strict';

	$( document ).ready(
		function () {
			qodefSearch.init();
		}
	);

	var qodefSearch = {
		init: function () {
			this.search = $( 'a.qodef-search-opener' );

			if ( this.search.length ) {
				this.search.each(
					function () {
						var $thisSearch = $( this );

						qodefSearch.searchHoverColor( $thisSearch );
					}
				);
			}
		},
		searchHoverColor: function ( $searchHolder ) {
			if ( typeof $searchHolder.data( 'hover-color' ) !== 'undefined' ) {
				var hoverColor    = $searchHolder.data( 'hover-color' ),
					originalColor = $searchHolder.css( 'color' );

				$searchHolder.on(
					'mouseenter',
					function () {
						$searchHolder.css( 'color', hoverColor );
					}
				).on(
					'mouseleave',
					function () {
						$searchHolder.css( 'color', originalColor );
					}
				);
			}
		}
	};

})( jQuery );

(function ($) {
	'use strict';

	$(document).ready(
		function () {
			qodefPredefinedSpinner.init();
		}
	);


	$(window).on(
		'elementor/frontend/init',
		function () {
			const isEditMode = Boolean(elementorFrontend.isEditMode());

			if (isEditMode) {
				qodefPredefinedSpinner.init(isEditMode);
			}
		}
	);

	const qodefPredefinedSpinner = {
		init(isEditMode) {
			const $holder = $('#qodef-page-spinner.qodef-layout--predefined');

			if ($holder.length) {
				if (isEditMode) {
				} else {
					qodefPredefinedSpinner.animateSpinner($holder);
				}
			}
		},
		animateSpinner($holder) {
			let startTrail  = qodefCore.qodefCursorTrail.checkHTML($holder, true),
				timelines  = qodefCore.qodefCursorTrail.initEffect($holder, '',true),
				cursorMovementTimeline = timelines.predefinedTl,
				gradientTl = timelines.gradientTl,

				$svg = $holder.find('svg');

			let $numberLabel = $holder.find( '.qodef-m-spinner-number-label' ),
				newPercent = 0,
				restNumsInit = false;

			gsap.to(
				$svg, {
					opacity: 1,
				}
			)

			var intervalDuration = 3000;


			let tl = gsap.timeline(
				{
					paused: true,
				}
			);

			tl
			.to (
				$holder,
				{
					duration: 3,
					onStart: () =>{
						tl.timeScale( .3 );
						cursorMovementTimeline.play();
					},
					onUpdate: function(){
						newPercent = (this.progress() * 100).toFixed();

						if (newPercent < 10){
							$numberLabel.text('0' + newPercent);
						} else if(!restNumsInit) {

							restNumsInit = true;

							tl.timeScale(1);

							var numInterval = setInterval(
								function(){
									$numberLabel.text(newPercent);

									if( newPercent >= 100) {
										clearInterval(numInterval);
									}
								}, 150);
						}

						return newPercent;
					},
					onComplete: function(){
						if ( qodefCore.qodefSpinner.windowLoaded ) {
							animateOut();
						} else {
							var intervalID = setInterval(function(){
								if ( qodefCore.qodefSpinner.windowLoaded ){
									animateOut(intervalID);
								}
							}, intervalDuration);
						}
					}
				}
			)

			tl.play();

			var tlOut = gsap.timeline(
				{
					paused: true,
					onStart:()=>{
						var mainRevHolder = $('#qodef-main-rev-holder');

						mainRevHolder.length && mainRevHolder.find('rs-module').revstart();
					},
				}
			);

			tlOut
				.to(
					$holder,
					{
						autoAlpha: 0,
						duration: 1,
						onComplete: ()=>{
							$holder.addClass('qodef--finished');
							gradientTl.pause();
							cursorMovementTimeline.pause();
							$svg.remove();
						}
					},
					'<'
				)

			var animateOut = function(interval= null){
				interval && clearInterval(interval);
				tlOut.play();
				window.scrollTo(0, 0);
			}
		},
	};

})(jQuery);

(function ( $ ) {
	'use strict';

	$( document ).ready(
		function() {
			qodefProgressBarSpinner.init();
		}
	);

	$( window ).on(
		'load',
		function () {
			qodefProgressBarSpinner.windowLoaded = true;
			qodefProgressBarSpinner.completeAnimation();
		}
	);

	$( window ).on(
		'elementor/frontend/init',
		function () {
			var isEditMode = Boolean( elementorFrontend.isEditMode() );

			if ( isEditMode ) {
				qodefProgressBarSpinner.init( isEditMode );
			}
		}
	);

	var qodefProgressBarSpinner = {
		holder: '',
		windowLoaded: false,
		percentNumber: 0,
		init: function ( isEditMode ) {
			this.holder = $( '#qodef-page-spinner.qodef-layout--progress-bar' );

			if ( this.holder.length ) {
				qodefProgressBarSpinner.animateSpinner( this.holder, isEditMode );
			}
		},
		animateSpinner: function ( $holder, isEditMode ) {
			var $numberHolder = $holder.find( '.qodef-m-spinner-number-label' ),
				$spinnerLine  = $holder.find( '.qodef-m-spinner-line-front' );

			$spinnerLine.animate(
				{ 'width': '100%' },
				10000,
				'linear'
			);

			var numberInterval = setInterval(
				function () {
					qodefProgressBarSpinner.animatePercent( $numberHolder, qodefProgressBarSpinner.percentNumber );

					if ( qodefProgressBarSpinner.windowLoaded ) {
						clearInterval( numberInterval );
					}
				},
				100
			);

			if ( isEditMode ) {
				qodefProgressBarSpinner.fadeOutLoader( $holder );
			}
		},
		completeAnimation: function () {
			var $holder = qodefProgressBarSpinner.holder.length ? qodefProgressBarSpinner.holder : $( '#qodef-page-spinner.qodef-layout--progress-bar' );

			var numberIntervalFastest = setInterval(
				function () {

					if ( qodefProgressBarSpinner.percentNumber >= 100 ) {
						clearInterval( numberIntervalFastest );

						$holder.find( '.qodef-m-spinner-line-front' ).stop().animate(
							{ 'width': '100%' },
							500
						);

						$holder.addClass( 'qodef--finished' );

						setTimeout(
							function () {
								qodefProgressBarSpinner.fadeOutLoader( $holder );
							},
							600
						);
					} else {
						qodefProgressBarSpinner.animatePercent(
							$holder.find( '.qodef-m-spinner-number-label' ),
							qodefProgressBarSpinner.percentNumber
						);
					}
				},
				6
			);
		},
		animatePercent: function ( $numberHolder, percentNumber ) {
			if ( percentNumber < 100 ) {
				percentNumber += 5;
				$numberHolder.text( percentNumber );

				qodefProgressBarSpinner.percentNumber = percentNumber;
			}
		},
		fadeOutLoader: function ( $holder, speed, delay, easing ) {
			speed  = speed ? speed : 600;
			delay  = delay ? delay : 0;
			easing = easing ? easing : 'swing';

			$holder.delay( delay ).fadeOut( speed, easing );

			$( window ).on(
				'bind',
				'pageshow',
				function ( event ) {
					if ( event.originalEvent.persisted ) {
						$holder.fadeOut( speed, easing );
					}
				}
			);
		}
	};

})( jQuery );

(function ( $ ) {
	'use strict';

	$( document ).ready(
		function () {
			qodefTextualSpinner.init();
		}
	);

	$( window ).on(
		'load',
		function () {
			qodefTextualSpinner.windowLoaded = true;
		}
	);

	$( window ).on(
		'elementor/frontend/init',
		function () {
			var isEditMode = Boolean( elementorFrontend.isEditMode() );

			if ( isEditMode ) {
				qodefTextualSpinner.init( isEditMode );
			}
		}
	);

	var qodefTextualSpinner = {
		init ( isEditMode ) {
			var $holder = $( '#qodef-page-spinner.qodef-layout--textual' );

			if ( $holder.length ) {
				if ( isEditMode ) {
					qodefTextualSpinner.fadeOutLoader( $holder );
				} else {
					qodefTextualSpinner.splitText( $holder );
				}
			}
		},
		splitText ( $holder ) {
			var $textHolder = $holder.find( '.qodef-m-text' );

			if ( $textHolder.length ) {
				var text     = $textHolder.text().trim(),
					chars    = text.split( '' ),
					cssClass = '';

				$textHolder.empty();

				chars.forEach(
					( element ) => {
						cssClass = (element === ' ' ? 'qodef-m-empty-char' : ' ');
						$textHolder.append( '<span class="qodef-m-char ' + cssClass + '">' + element + '</span>' );
					}
				);

				setTimeout(
					() => {
						qodefTextualSpinner.animateSpinner( $holder );
					}, 100
				);
			}
		},
		animateSpinner ( $holder ) {
			$holder.addClass( 'qodef--init' );

			function animationLoop ( animationProps ) {
				var $chars      = $holder.find( '.qodef-m-char' ),
					charsLength = $chars.length - 1;

				if ( $chars.length ) {
					$chars.each(
						( index, element ) => {
							var $thisChar = $( element );

							setTimeout(
								() => {
									$thisChar.animate(
									    animationProps.type,
										animationProps.duration,
										animationProps.easing,
										() => {
											if ( index === charsLength ) {
												if ( 1 === animationProps.repeat ) {
													animationLoop(
													    {
                                                            type: { opacity: 0 },
                                                            duration: 1200,
                                                            easing: 'swing',
                                                            delay: 0,
                                                            repeat: 0,
                                                        }
													);
												} else {
													if ( ! qodefTextualSpinner.windowLoaded ) {
														animationLoop(
														    {
                                                                type: { opacity: 1 },
                                                                duration: 1800,
                                                                easing: 'swing',
                                                                delay: 160,
                                                                repeat: 1,
                                                            }
														);
													} else {
														qodefTextualSpinner.fadeOutLoader(
															$holder,
															600,
															0,
															'swing'
														);

														setTimeout(
															() => {
																var $revSlider = $( '.qodef-after-spinner-rev rs-module' );

																if ( $revSlider.length ) {
																	$revSlider.revstart();
																}
															}, 800
														);
													}
												}
											}
										}
									);
								}, index * animationProps.delay
							);
						}
					);
				}
			}

			animationLoop (
			    {
                    type: { opacity: 1 },
                    duration: 1800,
                    easing: 'swing',
                    delay: 160,
                    repeat: 1,
                }
			);
		},
		fadeOutLoader( $holder, speed, delay, easing ) {
			speed  = speed ? speed : 500;
			delay  = delay ? delay : 0;
			easing = easing ? easing : 'swing';

			if ( $holder.length ) {
				$holder.delay( delay ).fadeOut( speed, easing );

				$( window ).on(
					'bind',
					'pageshow',
					function( event ) {

						if ( event.originalEvent.persisted ) {
							$holder.fadeOut( speed, easing );
						}
					}
				);
			}
		}
	};

})( jQuery );

(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_instagram_list = {};

	$( document ).ready(
		function () {
			qodefInstagram.init();
		}
	);

	var qodefInstagram = {
		init: function () {
			this.holder = $( '.qodef-instagram-list #sb_instagram' );

			if ( this.holder.length ) {
				this.holder.each(
					function () {

						if ( $( this ).parent().hasClass( 'qodef-instagram-columns' ) ) {
							var $imagesHolder  = $( this ).find( '#sbi_images' ),
								$images        = $imagesHolder.find( '.sbi_item.sbi_type_image, .sbi_item.sbi_type_carousel' ),
								initialPadding = $imagesHolder.css( 'padding' );

							// remove some unnecessary paddings
							$imagesHolder.css('padding', '0');
							$imagesHolder.css('margin', '-' + initialPadding);
							$imagesHolder.css('width', 'calc(100% + ' + ( initialPadding) + ' + ' + ( initialPadding) + ')');

							$images.attr('style', 'padding: ' + initialPadding + '!important');
						} else if ( $( this ).parent().hasClass( 'qodef-instagram-slider' ) ) {
							qodefInstagram.initSlider( $( this ) );
						}
					}
				);
			}
		},
		initSlider: function ( $currentItem, $initAllItems ) {

			var $imagesHolder  = $currentItem.find( '#sbi_images' ),
				$images        = $currentItem.find( '.sbi_item.sbi_type_image' ),
				initialPadding = $imagesHolder.css( 'padding' );

			// remove some unnecessary paddings
			$imagesHolder.css('padding', '0');
			$images.css('padding', '0');

			// items will inherit this margin
			$imagesHolder.attr('style', 'margin-right: ' + (parseInt( initialPadding ) * 2) + 'px !important');

			var sliderOptions = {};

			sliderOptions.spaceBetween      = parseInt( initialPadding ) * 2;
			sliderOptions.customStages      = true;
			sliderOptions.slidesPerView     = $currentItem.data( 'cols' ) !== undefined && $currentItem.data( 'cols' ) !== '' ? $currentItem.data( 'cols' ) : 3;
			sliderOptions.slidesPerView1024 = $currentItem.data( 'cols' ) !== undefined && $currentItem.data( 'cols' ) !== '' ? $currentItem.data( 'cols' ) : 3;
			sliderOptions.slidesPerView680  = $currentItem.data( 'colstablet' ) !== undefined && $currentItem.data( 'colstablet' ) !== '' ? $currentItem.data( 'colstablet' ) : 2;
			sliderOptions.slidesPerView480  = $currentItem.data( 'colsmobile' ) !== undefined && $currentItem.data( 'colsmobile' ) !== '' ? $currentItem.data( 'colsmobile' ) : 1;

			$currentItem.attr( 'data-options', JSON.stringify(sliderOptions) );

			$imagesHolder.addClass( 'swiper-wrapper' );

			if ( $images.length ) {
				$images.each(
					function () {
						$( this ).addClass( 'qodef-e qodef-image-wrapper swiper-slide' );
					}
				);
			}

			if ( typeof qodef.qodefSwiper === 'object' ) {

				if ( false === $initAllItems ) {
					qodef.qodefSwiper.initSlider( $currentItem );
				} else {
					qodef.qodefSwiper.init( $currentItem );
				}
			}
		},
	};

	qodefCore.shortcodes.becca_core_instagram_list.qodefInstagram = qodefInstagram;
	qodefCore.shortcodes.becca_core_instagram_list.qodefSwiper    = qodef.qodefSwiper;

})( jQuery );

(function ( $ ) {
	'use strict';

	/*
	 **	Re-init scripts on gallery loaded
	 */
	$( document ).on(
		'yith_wccl_product_gallery_loaded',
		function () {

			if ( typeof qodefCore.qodefWooMagnificPopup === 'function' ) {
				qodefCore.qodefWooMagnificPopup.init();
			}
		}
	);

})( jQuery );

(function ($) {
	'use strict';

	$(document).on(
		'qv_loader_stop qv_variation_gallery_loaded',
		function () {
			qodefYithSelect2.init();
		}
	);

	var qodefYithSelect2 = {
		init: function (settings) {
			this.holder = [];
			this.holder.push(
				{
					holder: $('#yith-quick-view-modal .variations select'),
					options: {
						minimumResultsForSearch: Infinity
					}
				}
			);

			// Allow overriding the default config
			$.extend(this.holder, settings);

			if (typeof this.holder === 'object') {
				$.each(
					this.holder,
					function (key, value) {
						qodefYithSelect2.createSelect2(value.holder, value.options);
					}
				);
			}
		},
		createSelect2: function ($holder, options) {
			if (typeof $holder.select2 === 'function') {
				$holder.select2(options);
			}
		}
	};

})(jQuery);

(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_product_author_list                    = {};
	qodefCore.shortcodes.becca_core_product_author_list.qodefMasonryLayout = qodef.qodefMasonryLayout;
	qodefCore.shortcodes.becca_core_product_author_list.qodefSwiper        = qodef.qodefSwiper;

})( jQuery );

(function ( $ ) {
	'use strict';

	var shortcode = 'becca_core_product_list';

	qodefCore.shortcodes[shortcode] = {};

	if ( typeof qodefCore.listShortcodesScripts === 'object' ) {
		$.each(
			qodefCore.listShortcodesScripts,
			function ( key, value ) {
				qodefCore.shortcodes[shortcode][key] = value;
			}
		);
	}

})( jQuery );

(function ( $ ) {
	'use strict';

	var shortcode = 'becca_core_shifting_product_list';

	qodefCore.shortcodes[shortcode] = {};

	if ( typeof qodefCore.listShortcodesScripts === 'object' ) {
		$.each(
			qodefCore.listShortcodesScripts,
			function ( key, value ) {
				qodefCore.shortcodes[shortcode][key] = value;
			}
		);
	}

	$( window ).on(
		'load',
		function () {
			qodefShiftingProductList.init();
		}
	);

	var qodefShiftingProductList = {
		init: function () {
			this.shiftingProductListHolder = $('.qodef-woo-shifting-product-list');

			if ( this.shiftingProductListHolder.length ) {
				qodefShiftingProductList.itemsShifting( this.shiftingProductListHolder );
			}
		},
		itemsShifting: function ( $holder ) {
			var $listOneItems 	   = $holder.find('.qodef-woo-product-list.qodef-list-one .qodef-grid-item'),
				$listTwoItems 	   = $holder.find('.qodef-woo-product-list.qodef-list-two .qodef-grid-item'),
				$listOneItemsCount = $listOneItems.length,
				$listTwoItemsCount = $listTwoItems.length;

			if ( $listOneItemsCount && $listTwoItemsCount ) {
				var $setVisibleItemsFirst = $listOneItemsCount - $listTwoItemsCount;

				if ( $setVisibleItemsFirst > 0 ) {
					$setVisibleItemsFirst = $listOneItemsCount - $setVisibleItemsFirst;
				} else {
					$setVisibleItemsFirst = $listTwoItemsCount
				}

				var allItems = $holder.find('.qodef-woo-product-list.qodef-list-one .qodef-grid-item:not(:nth-child(-n + ' + $setVisibleItemsFirst + '))');

				allItems.addClass('qodef--always-hidden');

				let slideGroupDuration = 2.4,
					longStagger = qodefCore.windowWidth > 768 ? 1.3 : .5,
					shortStagger= qodefCore.windowWidth > 768 ? .6 : .3,
					inAnimationDuration = 1.1,
					outAnimationDuration = .6;

				let tl = gsap.timeline(
					{
						paused: true,
						onStart: ()=>{
							gsap.to(
								$holder,
								{
									opacity: 1,
								}
							)
						}
					}
				)

				tl
				.from(
					$listOneItems, {
						autoAlpha: 0,
						y: 30,
						rotateY: '40deg',
						stagger: {
							amount: longStagger,
						},
						duration: inAnimationDuration,
						ease: 'power3.out',
					},
				)
				.addLabel('listOneItemsAppeared')
				.from(
					$listOneItems, {
						duration: slideGroupDuration,
					}
				)
				.to(
					$listOneItems, {
						autoAlpha: 0,
						y: -30,
						rotateY: '-20deg',
						stagger: {
							amount: shortStagger,
						},
						duration: outAnimationDuration,
						ease: 'power2.inOut'
					}
				)
				.from(
					$listTwoItems, {
						autoAlpha: 0,
						y: 30,
						rotateY: '40deg',
						stagger: {
							amount: longStagger,
						},
						duration: inAnimationDuration,
						ease: 'power3.out'
					},
					'>-.6'
				)
				.from(
					$listTwoItems, {
						duration: slideGroupDuration,
					}
				)
				.to(
					$listTwoItems, {
						autoAlpha: 0,
						y: -30,
						rotateY: '-20deg',
						stagger: {
							amount: shortStagger,
						},
						duration: outAnimationDuration,
						ease: 'power2.inOut'
					}
				)
				.fromTo(
					$listOneItems, {
						autoAlpha: 0,
						y: 30,
						rotateY: '40deg',
					},
					{
						autoAlpha: 1,
						y: 0,
						rotateY: '0deg',
						stagger: {
							amount: longStagger,
						},
						duration: inAnimationDuration,
						ease: 'power3.out',
						onComplete: ()=>{
							tl.play('listOneItemsAppeared');
						}
					},
					'>-.6'
				)

				qodefCore.qodefIsInViewport.check(
					$holder,
					function () {
						tl.play();
					},
					false,
					function () {
						tl.pause();
					}
				);
			}
		}
	}

	qodefCore.shortcodes[shortcode].qodefShiftingProductList 			 = qodefShiftingProductList;
	qodefCore.shortcodes[shortcode].qodefShiftingProductList.qodefAppear = qodef.qodefAppear;

})( jQuery );

(function ( $ ) {
	'use strict';

	$( document ).ready(
		function () {
			qodefDropDownCart.init();
		}
	);

	var qodefDropDownCart = {
		init: function () {
			var $holder = $( '.qodef-widget-dropdown-cart-content' );

			if ( $holder.length ) {
				$holder.off().each(
					function () {
						var $thisHolder = $( this );

						qodefDropDownCart.trigger( $thisHolder );

						qodefCore.body.on(
							'added_to_cart removed_from_cart',
							function () {
								qodefDropDownCart.init();
							}
						);
					}
				);
			}
		},
		trigger: function ( $holder ) {
			var $items = $holder.find( '.qodef-woo-mini-cart' );
			if ( $items.length && typeof qodefCore.qodefPerfectScrollbar === 'object' ) {
				qodefCore.qodefPerfectScrollbar.init( $items );
			}
		},
	};

})( jQuery );

(function ($) {
    'use strict';

    $(document).ready(
        function () {
            qodefSideAreaCart.init();
        }
    );

    var qodefSideAreaCart = {
        init: function () {
            var $holder = $('.qodef-widget-side-area-cart-inner');

            if ($holder.length) {
                $holder.off().each(
                    function () {
                        var $thisHolder = $(this);

                        if (qodefCore.windowWidth > 680) {
                            qodefSideAreaCart.trigger($thisHolder);
                            qodefSideAreaCart.start($thisHolder);

                            qodefCore.body.on(
                                'added_to_cart removed_from_cart wc_fragments_refreshed',
                                function () {
                                    qodefSideAreaCart.init();
                                }
                            );

                        }
                    }
                );
            }
        },
        trigger: function ($holder) {
            var $items = $holder.find('.qodef-woo-side-area-cart');
            if ($items.length && typeof qodefCore.qodefPerfectScrollbar === 'object') {
                qodefCore.qodefPerfectScrollbar.init($items);
            }
        },
        start: function ($holder) {
            $holder.on(
                'click',
                '.qodef-m-opener',
                function (e) {
                    e.preventDefault();

                    if (!$holder.hasClass('qodef--opened')) {
                        qodefSideAreaCart.openSideArea($holder);
                        qodefSideAreaCart.trigger($holder);

                        $(document).keyup(
                            function (e) {
                                if (e.keyCode === 27) {
                                    qodefSideAreaCart.closeSideArea($holder);
                                }
                            }
                        );
                    } else {
                        qodefSideAreaCart.closeSideArea($holder);
                    }
                }
            );

            $holder.on(
                'click',
                '.qodef-m-close',
                function (e) {
                    e.preventDefault();
                    qodefSideAreaCart.closeSideArea($holder);
                }
            );
        },
        openSideArea: function ($holder) {
            qodefCore.qodefScroll.disable();

            $holder.addClass('qodef--opened');
            $('#qodef-page-wrapper').prepend('<div class="qodef-woo-side-area-cart-cover"/>');

            $('.qodef-woo-side-area-cart-cover').on(
                'click',
                function (e) {
                    e.preventDefault();

                    qodefSideAreaCart.closeSideArea($holder);
                }
            );
        },
        closeSideArea: function ($holder) {
            if ($holder.hasClass('qodef--opened')) {
                qodefCore.qodefScroll.enable();

                $holder.removeClass('qodef--opened');
                $('.qodef-woo-side-area-cart-cover').remove();
            }
        }
    };

})(jQuery);
(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_clients_list             = {};
	qodefCore.shortcodes.becca_core_clients_list.qodefSwiper = qodef.qodefSwiper;

})( jQuery );

(function ( $ ) {
	'use strict';

	var shortcode = 'becca_core_portfolio_list';

	qodefCore.shortcodes[shortcode] = {};

	if ( typeof qodefCore.listShortcodesScripts === 'object' ) {
		$.each(
			qodefCore.listShortcodesScripts,
			function ( key, value ) {
				qodefCore.shortcodes[shortcode][key] = value;
			}
		);
	}

	qodefCore.shortcodes.becca_core_portfolio_list.qodefCursorTrail = qodefCore.qodefCursorTrail;

})( jQuery );

(function ( $ ) {
	'use strict';

	var shortcode = 'becca_core_team_list';

	qodefCore.shortcodes[shortcode] = {};

	if ( typeof qodefCore.listShortcodesScripts === 'object' ) {
		$.each(
			qodefCore.listShortcodesScripts,
			function ( key, value ) {
				qodefCore.shortcodes[shortcode][key] = value;
			}
		);
	}

})( jQuery );

(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_testimonials_list             = {};
	qodefCore.shortcodes.becca_core_testimonials_list.qodefSwiper = qodef.qodefSwiper;

})( jQuery );

(function ( $ ) {
	'use strict';

	qodefCore.shortcodes.becca_core_testimonials_preview_slider = {};

	$( document ).ready(
		function () {
			qodefTestimonialsPreviewSlider.init();
		}
	);

	var qodefTestimonialsPreviewSlider = {
		init: function () {
			this.holder = $( '.qodef-testimonials-preview-slider' );

			if ( this.holder.length ) {
				this.holder.each(
					function () {
						var $thisHolder = $( this );

						qodefTestimonialsPreviewSlider.initItem( $thisHolder );
					}
				);
			}
		},
		initItem: function ( $holder ) {
			var sliderOptions     = typeof $holder.data( 'options' ) !== 'undefined' ? $holder.data( 'options' ) : {},
				sliderScroll      = sliderOptions.sliderScroll !== undefined && sliderOptions.sliderScroll !== '' ? sliderOptions.sliderScroll : false,
				loop              = sliderOptions.loop !== undefined && sliderOptions.loop !== '' ? sliderOptions.loop : true,
				autoplay          = sliderOptions.autoplay !== undefined && sliderOptions.autoplay !== '' ? sliderOptions.autoplay : true,
				speed             = sliderOptions.speed !== undefined && sliderOptions.speed !== '' ? parseInt( sliderOptions.speed, 10 ) : 5000,
				speedAnimation    = sliderOptions.speedAnimation !== undefined && sliderOptions.speedAnimation !== '' ? parseInt( sliderOptions.speedAnimation, 10 ) : 800,
				slideAnimation    = sliderOptions.slideAnimation !== undefined && sliderOptions.slideAnimation !== '' ? sliderOptions.slideAnimation : '';

			if ( autoplay !== false && speed !== 5000 ) {
				autoplay = {
					delay: speed
				};
			}

			var $swiperHolderTop  = $holder.find( '.qodef-top-slider .qodef-m-swiper' ),
				$paginationTop    = $holder.find( '.qodef-top-slider .swiper-pagination' )[0],
				slidesPerView 	   = 1;

			var $swiperTop = new Swiper(
				$swiperHolderTop[0],
				{
					direction: 'horizontal',
					effect: 'fade',
					fadeEffect: {
						crossFade: true
					},
					runCallbacksOnInit: true,
					slidesPerView: slidesPerView,
					centeredSlides: false,
					spaceBetween: 0,
					sliderScroll: sliderScroll,
					autoplay: false, // controlling with other slide so this is false
					loop: loop,
					loopedSlides: 4,
					speed: speedAnimation,
					pagination: {
						el: $paginationTop,
						type: 'bullets',
						clickable: true,
					},
					on: {
						init: function () {
							setTimeout(
								function () {
									if ( ! $holder.hasClass( 'qodef-swiper--initialized' ) ) {
										$holder.addClass( 'qodef-swiper--initialized' );
									}
								},
								1500
							);
						}
					},
				}
			);

			var $swiperHolderBottom  = $holder.find( '.qodef-bottom-slider .qodef-m-swiper' ),
				$paginationBottom    = $holder.find( '.qodef-bottom-slider .swiper-pagination' )[0],
				nextNavigationBottom = $swiperHolderBottom.find( '.swiper-button-next' )[0],
				prevNavigationBottom = $swiperHolderBottom.find( '.swiper-button-prev' )[0],
				slidesPerViewBottom	 = 4,
				slidesPerView1440Bottom = 3,
				slidesPerView1368Bottom = 3,
				slidesPerView1366Bottom = 3,
				slidesPerView1280Bottom = 3,
				slidesPerView1024Bottom = 3,
				slidesPerView768Bottom  = 2,
				slidesPerView680Bottom  = 1,
				slidesPerView480Bottom  = 1;

			var $swiperBottom = new Swiper(
				$swiperHolderBottom[0],
				{
					direction: 'horizontal',
					runCallbacksOnInit: true,
					slidesPerView: slidesPerViewBottom,
					centeredSlides: false,
					spaceBetween: 30,
					sliderScroll: sliderScroll,
					touchRatio: 0.2,
					slideToClickedSlide: true,
					autoplay: autoplay,
					loop: loop,
					loopedSlides: 4,
					speed: speedAnimation,
					navigation: { nextEl: nextNavigationBottom, prevEl: prevNavigationBottom },
					pagination: {
						el: $paginationBottom,
						type: 'bullets',
						clickable: true,
					},
					breakpoints: {
						// when window width is < 481px
						0: {
							slidesPerView: slidesPerView480Bottom
						},
						// when window width is >= 481px
						481: {
							slidesPerView: slidesPerView680Bottom
						},
						// when window width is >= 681px
						681: {
							slidesPerView: slidesPerView768Bottom
						},
						// when window width is >= 769px
						769: {
							slidesPerView: slidesPerView1024Bottom
						},
						// when window width is >= 1025px
						1025: {
							slidesPerView: slidesPerView1280Bottom
						},
						// when window width is >= 1281px
						1281: {
							slidesPerView: slidesPerView1366Bottom
						},
						// when window width is >= 1367px
						1367: {
							slidesPerView: slidesPerView1368Bottom
						},
						// when window width is >= 1369px
						1369: {
							slidesPerView: slidesPerView1440Bottom
						},
						// when window width is >= 1441px
						1441: {
							slidesPerView: slidesPerViewBottom
						}
					},
					on: {
						init: function () {
							setTimeout(
								function () {
									if ( ! $holder.hasClass( 'qodef-swiper--initialized' ) ) {
										$holder.addClass( 'qodef-swiper--initialized' );
									}
								},
								1500
							);
						}
					},
				}
			);

			$swiperTop.controller.control = $swiperBottom;
			$swiperBottom.controller.control = $swiperTop;
		}
	};

	qodefCore.shortcodes.becca_core_testimonials_preview_slider.qodefTestimonialsPreviewSlider = qodefTestimonialsPreviewSlider;

})( jQuery );

(function ( $ ) {
	'use strict';

	$( document ).ready(
		function () {
			qodefInfoFollow.init();
		}
	);

	$( document ).on(
		'becca_trigger_get_new_posts',
		function () {
			qodefInfoFollow.init();
		}
	);

	var qodefInfoFollow = {
		init: function () {
			var $gallery = $( '.qodef-hover-animation--follow' );

			if ( $gallery.length ) {
				qodefCore.body.append( '<div class="qodef-e-content-follow"><div class="qodef-e-top-holder"></div><div class="qodef-e-text"></div></div>' );

				var $contentFollow = $( '.qodef-e-content-follow' ),
					$topHolder     = $contentFollow.find( '.qodef-e-top-holder' ),
					$textHolder    = $contentFollow.find( '.qodef-e-text' );

				$gallery.each(
					function () {
						$gallery.find( '.qodef-e-inner' ).each(
							function () {
								var $thisItem = $( this );

								//info element position
								$thisItem.on(
									'mousemove',
									function ( e ) {
										if ( e.clientX + 20 + $contentFollow.width() > qodefCore.windowWidth ) {
											$contentFollow.addClass( 'qodef-right' );
										} else {
											$contentFollow.removeClass( 'qodef-right' );
										}

										$contentFollow.css(
											{
												top: e.clientY + 20,
												left: e.clientX + 20,
											}
										);
									}
								);

								//show/hide info element
								$thisItem.on(
									'mouseenter',
									function () {
										var $thisItemTopHolder  = $( this ).find( '.qodef-e-top-holder' ),
											$thisItemTextHolder = $( this ).find( '.qodef-e-text' );

										if ( $thisItemTopHolder.length ) {
											$topHolder.html( $thisItemTopHolder.html() );
										}

										if ( $thisItemTextHolder.length ) {
											$textHolder.html( $thisItemTextHolder.html() );
										}

										if ( ! $contentFollow.hasClass( 'qodef-is-active' ) ) {
											$contentFollow.addClass( 'qodef-is-active' );
										}
									}
								).on(
									'mouseleave',
									function () {
										if ( $contentFollow.hasClass( 'qodef-is-active' ) ) {
											$contentFollow.removeClass( 'qodef-is-active' );
										}
									}
								);
							}
						);
					}
				);
			}
		},
	};

	qodefCore.shortcodes.becca_core_portfolio_list.qodefInfoFollow = qodefInfoFollow;

})( jQuery );
