/**
 * Header behaviour: mobile full-screen menu, Kits dropdown, scrolled state on home.
 * Without this script the menu stays visible as plain links (see header-footer.css).
 */
/**
 * Footer: brand line sharpens from blur once when the footer enters the viewport;
 * "Back to top" scrolls smoothly (instantly with reduced motion) and moves focus up.
 * Runs on every page, independent of the header code below.
 */
( function () {
	'use strict';

	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var slogan = document.querySelector( '.os-footer__slogan' );

	if ( slogan && ! reduce && 'IntersectionObserver' in window ) {
		slogan.classList.add( 'is-pending' );
		var observer = new IntersectionObserver( function ( entries ) {
			if ( entries[ 0 ].isIntersecting ) {
				slogan.classList.add( 'is-revealed' );
				// Next frame, so the transition runs from the pending state.
				window.requestAnimationFrame( function () {
					slogan.classList.remove( 'is-pending' );
				} );
				observer.disconnect();
			}
		}, { threshold: 0.35 } );
		observer.observe( slogan );
	}

	var toTop = document.querySelector( '.os-to-top' );
	if ( toTop ) {
		toTop.addEventListener( 'click', function ( event ) {
			event.preventDefault();
			window.scrollTo( { top: 0, behavior: reduce ? 'auto' : 'smooth' } );
			var target = document.querySelector( '.os-brand' ) || document.body;
			target.focus( { preventScroll: true } );
		} );
	}
}() );

( function () {
	'use strict';

	var header = document.getElementById( 'os-header' );
	if ( ! header ) {
		return;
	}

	var toggle = header.querySelector( '.os-nav-toggle' );
	var nav = document.getElementById( 'os-nav' );
	var kits = header.querySelector( '.os-kits' );
	var mobile = window.matchMedia( '(max-width: 899px)' );
	var root = document.documentElement;

	header.classList.add( 'os-js' );
	toggle.hidden = false;

	function isOpen() {
		return toggle.getAttribute( 'aria-expanded' ) === 'true';
	}

	function focusables() {
		return [ toggle ].concat(
			Array.prototype.slice.call( nav.querySelectorAll( 'a[href], summary, button' ) )
		).filter( function ( el ) {
			return el.offsetParent !== null || el === toggle;
		} );
	}

	function openMenu() {
		toggle.setAttribute( 'aria-expanded', 'true' );
		header.classList.add( 'is-open' );
		root.classList.add( 'os-menu-open' );
		if ( kits ) {
			kits.open = true;
		}
		var first = nav.querySelector( 'a[href], summary' );
		if ( first ) {
			first.focus();
		}
	}

	function closeMenu( returnFocus ) {
		toggle.setAttribute( 'aria-expanded', 'false' );
		header.classList.remove( 'is-open' );
		root.classList.remove( 'os-menu-open' );
		if ( returnFocus ) {
			toggle.focus();
		}
	}

	toggle.addEventListener( 'click', function () {
		if ( isOpen() ) {
			closeMenu( true );
		} else {
			openMenu();
		}
	} );

	// Close on link click.
	nav.addEventListener( 'click', function ( event ) {
		if ( isOpen() && event.target.closest( 'a[href]' ) ) {
			closeMenu( false );
		}
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( event.key === 'Escape' ) {
			if ( isOpen() ) {
				closeMenu( true );
			} else if ( kits && kits.open && kits.contains( document.activeElement ) ) {
				kits.open = false;
				kits.querySelector( 'summary' ).focus();
			}
			return;
		}

		// Trap focus inside the open menu.
		if ( event.key === 'Tab' && isOpen() ) {
			var items = focusables();
			var first = items[ 0 ];
			var last = items[ items.length - 1 ];
			if ( event.shiftKey && document.activeElement === first ) {
				event.preventDefault();
				last.focus();
			} else if ( ! event.shiftKey && document.activeElement === last ) {
				event.preventDefault();
				first.focus();
			}
		}
	} );

	// Desktop: close the Kits dropdown on outside click or when focus leaves it.
	if ( kits ) {
		document.addEventListener( 'click', function ( event ) {
			if ( ! mobile.matches && kits.open && ! kits.contains( event.target ) ) {
				kits.open = false;
			}
		} );
		kits.addEventListener( 'focusout', function ( event ) {
			if ( ! mobile.matches && ! kits.contains( event.relatedTarget ) ) {
				kits.open = false;
			}
		} );
	}

	// Leaving the mobile breakpoint closes the menu.
	mobile.addEventListener( 'change', function ( event ) {
		if ( ! event.matches && isOpen() ) {
			closeMenu( false );
		}
	} );

	// Home: solid background after a little scroll.
	if ( header.classList.contains( 'is-home' ) ) {
		var onScroll = function () {
			header.classList.toggle( 'is-scrolled', window.scrollY > 40 );
		};
		onScroll();
		window.addEventListener( 'scroll', onScroll, { passive: true } );
	}
}() );
