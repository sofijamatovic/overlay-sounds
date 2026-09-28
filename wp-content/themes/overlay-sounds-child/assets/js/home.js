/**
 * Home motion (GSAP + ScrollTrigger, bundled in the theme):
 * - hero intro: blurred -> sharp on load; skew + motion blur when scrolling away;
 * - categories: pinned, tiles revealed one by one (desktop only);
 * - story: sticky photo slowly zooms and darkens (desktop); big beats and lines
 *   revealed one by one.
 * Reduced motion or missing GSAP: nothing animates, content stays visible.
 */
( function () {
	'use strict';

	var root = document.documentElement;
	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	function reveal() {
		root.classList.add( 'os-anim-done' );
	}

	if ( reduce || ! window.gsap || ! window.ScrollTrigger ) {
		reveal();
		return;
	}

	var gsap = window.gsap;
	gsap.registerPlugin( window.ScrollTrigger );

	var header = document.getElementById( 'os-header' );

	// Distance from the top of the viewport to the bottom of the sticky header.
	function headerOffset() {
		return header ? Math.max( 0, header.getBoundingClientRect().bottom ) : 0;
	}

	// --- [1] Hero ---------------------------------------------------------
	var hero = document.querySelector( '.os-hero' );
	var title = document.querySelector( '.os-hero__title' );
	var inner = document.querySelector( '.os-hero__title-inner' );
	var cta = document.querySelector( '.os-hero__cta' );

	if ( hero && title && inner ) {
		// Set the start state in the same frame the CSS guard is removed: no flash.
		gsap.set( inner, { filter: 'blur(28px)', opacity: 0, scale: 1.08 } );
		if ( cta ) {
			gsap.set( cta, { opacity: 0, y: 16 } );
		}
		reveal();

		var intro = gsap.timeline( { defaults: { ease: 'power3.out' } } );
		intro.to( inner, { filter: 'blur(0px)', opacity: 1, scale: 1, duration: 1.6 } );
		if ( cta ) {
			intro.to( cta, { opacity: 1, y: 0, duration: 0.8 }, '-=0.7' );
		}
		intro.add( function () {
			gsap.set( inner, { clearProps: 'filter,scale' } );
		} );

		// Scrolling away: skew and motion blur out (animates the h1, not the intro span).
		gsap.to( title, {
			skewX: -16,
			xPercent: -8,
			filter: 'blur(12px)',
			opacity: 0,
			ease: 'none',
			scrollTrigger: {
				trigger: hero,
				start: 'top top',
				end: 'bottom top',
				scrub: true,
			},
		} );
	} else {
		reveal();
	}

	var mm = gsap.matchMedia();

	// --- [4] Categories: pin and reveal tiles one by one (desktop) ---------
	mm.add( '(min-width: 900px)', function () {
		var section = document.querySelector( '.os-cats' );
		var tiles = gsap.utils.toArray( '.os-cats__tile' );
		if ( ! section || ! tiles.length ) {
			return;
		}

		gsap.timeline( {
			scrollTrigger: {
				trigger: section,
				start: function () {
					return 'top ' + headerOffset();
				},
				end: '+=' + tiles.length * 55 + '%',
				pin: true,
				scrub: 0.6,
				invalidateOnRefresh: true,
			},
		} ).from( tiles, {
			opacity: 0,
			yPercent: 25,
			stagger: 1,
			duration: 1,
			ease: 'power2.out',
		} );
	} );

	// --- [5] Story scene ----------------------------------------------------
	// Desktop only: while the text scrolls past the sticky photo, the photo very
	// slowly zooms in (1 -> 1.06) and darkens (shade opacity). Nothing else.
	mm.add( '(min-width: 900px)', function () {
		var scene = document.querySelector( '.os-story__scene' );
		var img = document.querySelector( '.os-story__img' );
		var shade = document.querySelector( '.os-story__shade' );
		if ( ! scene || ! img || ! shade ) {
			return;
		}

		gsap.timeline( {
			scrollTrigger: {
				trigger: scene,
				start: 'top top',
				end: 'bottom bottom',
				scrub: true,
			},
		} )
			.fromTo( img, { scale: 1 }, { scale: 1.06, ease: 'none' }, 0 )
			.fromTo( shade, { opacity: 0 }, { opacity: 0.45, ease: 'none' }, 0 );
	} );

	// Three big beats: each comes up as it reaches the middle of the screen and
	// quiets down as the next one arrives.
	gsap.utils.toArray( '.os-story__beat' ).forEach( function ( beat ) {
		var text = beat.querySelector( '.os-story__beat-text' );
		gsap.timeline( {
			scrollTrigger: {
				trigger: beat,
				start: 'top bottom',
				end: 'bottom top',
				scrub: true,
			},
		} )
			.fromTo( text, { opacity: 0.08, y: 48 }, { opacity: 1, y: 0, ease: 'power1.out', duration: 1 } )
			.to( text, { opacity: 1, duration: 0.5 } )
			.to( text, { opacity: 0.18, ease: 'power1.in', duration: 1 } );
	} );

	// Intro and outro lines: revealed one by one.
	gsap.utils.toArray( '.os-story__line' ).forEach( function ( line ) {
		gsap.fromTo(
			line,
			{ opacity: 0.15, y: 24 },
			{
				opacity: 1,
				y: 0,
				ease: 'none',
				scrollTrigger: {
					trigger: line,
					start: 'top 88%',
					end: 'top 60%',
					scrub: true,
				},
			}
		);
	} );
}() );
