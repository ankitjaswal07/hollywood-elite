/**
 * Hollywood's Elite Escorts — front-end behaviour.
 *
 * Progressive enhancement only: navigation, the profile lightbox and the
 * accordion behave correctly with JavaScript disabled (menus stack, gallery
 * thumbs link straight to the image, FAQ uses native <details>).
 *
 * @package HollywoodsElite
 */
( function () {
	'use strict';

	/* -------------------------------------------------- Mobile menu ---- */
	var nav = document.getElementById( 'site-navigation' );
	var toggle = nav ? nav.querySelector( '.he-menu-toggle' ) : null;

	function setMenu( open ) {
		if ( ! nav || ! toggle ) {
			return;
		}
		nav.classList.toggle( 'is-open', open );
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		document.body.classList.toggle( 'he-menu-open', open );
		if ( open ) {
			var firstLink = nav.querySelector( '#primary-menu a' );
			if ( firstLink ) {
				firstLink.focus();
			}
		}
	}

	if ( toggle && nav ) {
		toggle.addEventListener( 'click', function () {
			setMenu( ! nav.classList.contains( 'is-open' ) );
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && nav.classList.contains( 'is-open' ) ) {
				setMenu( false );
				toggle.focus();
			}
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( nav.classList.contains( 'is-open' ) && ! nav.contains( event.target ) ) {
				setMenu( false );
			}
		} );

		// Close the overlay menu when the viewport returns to desktop width.
		var desktop = window.matchMedia( '(min-width: 901px)' );
		var onViewportChange = function () {
			if ( desktop.matches ) {
				setMenu( false );
			}
		};
		if ( desktop.addEventListener ) {
			desktop.addEventListener( 'change', onViewportChange );
		} else if ( desktop.addListener ) {
			desktop.addListener( onViewportChange );
		}
	}

	/* -------------------------------------------------- Header state --- */
	var header = document.querySelector( 'he-header' ) || document.querySelector( '.he-header' );
	if ( header ) {
		var ticking = false;
		var updateHeader = function () {
			header.classList.toggle( 'is-scrolled', window.scrollY > 24 );
			ticking = false;
		};
		window.addEventListener(
			'scroll',
			function () {
				if ( ! ticking ) {
					window.requestAnimationFrame( updateHeader );
					ticking = true;
				}
			},
			{ passive: true }
		);
		updateHeader();
	}

	/* -------------------------------------------------- Accordion ------ */
	// Keep one FAQ item open at a time within each accordion group.
	document.querySelectorAll( '.he-accordion' ).forEach( function ( group ) {
		group.addEventListener( 'toggle', function ( event ) {
			var target = event.target;
			if ( 'DETAILS' !== target.tagName || ! target.open ) {
				return;
			}
			group.querySelectorAll( 'details[open]' ).forEach( function ( other ) {
				if ( other !== target ) {
					other.open = false;
				}
			} );
		}, true );
	} );

	/* -------------------------------------------------- Lightbox ------- */
	var lightbox = document.getElementById( 'he-lightbox' );
	var lastFocused = null;

	function openLightbox( href, caption ) {
		if ( ! lightbox ) {
			return;
		}
		var img = lightbox.querySelector( '.he-lightbox-img' );
		var cap = lightbox.querySelector( '.he-lightbox-caption' );
		img.src = href;
		img.alt = caption || '';
		cap.textContent = caption || '';
		lastFocused = document.activeElement;
		lightbox.hidden = false;
		document.body.classList.add( 'he-lightbox-open' );
		lightbox.querySelector( '.he-lightbox-close' ).focus();
	}

	function closeLightbox() {
		if ( ! lightbox || lightbox.hidden ) {
			return;
		}
		lightbox.hidden = true;
		document.body.classList.remove( 'he-lightbox-open' );
		var img = lightbox.querySelector( '.he-lightbox-img' );
		img.src = '';
		if ( lastFocused && 'function' === typeof lastFocused.focus ) {
			lastFocused.focus();
		}
	}

	if ( lightbox ) {
		document.querySelectorAll( '[data-he-lightbox]' ).forEach( function ( thumb ) {
			thumb.addEventListener( 'click', function ( event ) {
				event.preventDefault();
				openLightbox( thumb.getAttribute( 'href' ), thumb.getAttribute( 'data-caption' ) );
			} );
		} );

		lightbox.querySelector( '.he-lightbox-close' ).addEventListener( 'click', closeLightbox );

		lightbox.addEventListener( 'click', function ( event ) {
			if ( event.target === lightbox ) {
				closeLightbox();
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( lightbox.hidden ) {
				return;
			}
			if ( 'Escape' === event.key ) {
				closeLightbox();
				return;
			}
			if ( 'Tab' === event.key ) {
				// Simple focus trap: keep Tab inside the dialog.
				var focusable = lightbox.querySelectorAll( 'button, [href]' );
				if ( ! focusable.length ) {
					return;
				}
				var first = focusable[ 0 ];
				var last = focusable[ focusable.length - 1 ];
				if ( event.shiftKey && document.activeElement === first ) {
					event.preventDefault();
					last.focus();
				} else if ( ! event.shiftKey && document.activeElement === last ) {
					event.preventDefault();
					first.focus();
				}
			}
		} );
	}
} )();
