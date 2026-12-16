/**
 * Unyson+ Theme — builder header scroll behaviors.
 *
 * Sticky shadow + sticky-shrink are handled in CSS off the `.is-stuck` class that
 * navigation.js already toggles on `#masthead.header-sticky`. This file adds the
 * one behavior CSS can't do alone: "hide on scroll down, reveal on scroll up".
 */
( function () {
	'use strict';

	var header = document.getElementById( 'masthead' );
	// Hide-on-scroll is now an independent toggle expressed as the .site-header--hide class (was the
	// data-hf-behavior="hide-on-scroll" enum value), so it composes with any header position.
	if ( ! header || ! header.classList.contains( 'site-header--hide' ) ) {
		return;
	}

	// A header that slides in/out on scroll IS motion — respect "reduce motion" by leaving it put.
	if ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	// Only a real move in one direction changes the header. Smooth scrolling ends with frames that move
	// 0-1px, and browsers round the position, so comparing with the previous frame alone read "has not
	// moved" as "scrolling up" and flashed the header back in as every scroll settled.
	var TOLERANCE = 5;

	// A see-through header sits on the page at the top. While it leaves for the first time it simply
	// scrolls away with the page (.is-resting; navigation.js holds .is-stuck back meanwhile), instead of
	// being pinned and filled with its scrolled colour for the moment before it hides. It gets that look
	// when it comes back.
	var rests   = header.classList.contains( 'site-header--transparent' ) &&
		header.classList.contains( 'header-sticky' ) &&
		! header.classList.contains( 'site-header--topbar-unstick' );
	var lastY   = scrollTop(); // where the header last changed its mind
	var ticking = false;

	function scrollTop() {
		return Math.max( window.pageYOffset || document.documentElement.scrollTop || 0, 0 );
	}

	function rest() {
		if ( rests && ! header.classList.contains( 'is-resting' ) ) {
			header.classList.add( 'is-resting' );
			header.classList.remove( 'is-stuck' );
		}
	}

	function stick() {
		if ( header.classList.contains( 'is-resting' ) ) {
			header.classList.remove( 'is-resting' );
			header.classList.add( 'is-stuck' );
		}
	}

	// Never hide the header while it holds keyboard focus or has an open control (a menu dropdown or
	// the mobile-drawer toggle — both flip aria-expanded="true"); hiding those strands the user on an
	// off-screen, still-focusable element.
	function headerBusy() {
		return header.contains( document.activeElement ) ||
			!! header.querySelector( '[aria-expanded="true"]' );
	}

	function update() {
		var y = scrollTop();
		// Don't hide until scrolled past the header's own height (so it never slides while still in
		// its resting zone) — falls back to 60px before the header has measured.
		var threshold = Math.max( header.offsetHeight || 0, 60 );
		ticking = false;

		if ( y < 1 ) {
			rest();
			header.classList.remove( 'is-hidden' );
			lastY = y;
		} else if ( headerBusy() ) {
			stick();
			header.classList.remove( 'is-hidden' );
			lastY = y;
		} else if ( y <= threshold ) {
			header.classList.remove( 'is-hidden' );
			lastY = y;
		} else if ( Math.abs( y - lastY ) >= TOLERANCE ) {
			if ( y < lastY ) { stick(); }
			header.classList.toggle( 'is-hidden', y > lastY );
			lastY = y;
		}
	}

	if ( lastY < 1 ) { rest(); }

	// Keyboard focus reaching a header that has scrolled away brings it back at once.
	header.addEventListener( 'focusin', function () {
		if ( scrollTop() >= 1 ) { update(); }
	} );

	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) {
			window.requestAnimationFrame( update );
			ticking = true;
		}
	}, { passive: true } );
}() );
