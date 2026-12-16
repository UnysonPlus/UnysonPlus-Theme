/**
 * Unyson+ Theme — Header navigation.
 *
 * - Off-canvas mobile drawer (slide-in panel, scrim, focus trap, ESC close).
 * - Desktop dropdown menus (click toggle + outside-click + ESC close).
 * - Mobile submenu accordions inside the drawer.
 * - Sticky-header shadow toggle via IntersectionObserver.
 * - Strips Bootstrap dropdown data-attrs that may have been injected
 *   upstream (legacy walker), so our handlers don't double-fire.
 */
(function () {
	'use strict';

	var DRAWER_ID    = 'primary-navigation-drawer';
	var DRAWER_OPEN  = 'is-open';
	var BODY_LOCK    = 'menu-drawer-open';
	var SUBMENU_OPEN = 'is-open';

	var drawer       = document.getElementById( DRAWER_ID );
	var header       = document.getElementById( 'masthead' );
	var lastTrigger  = null;

	/* ---------- Strip legacy Bootstrap dropdown attrs ---------- */
	function stripBootstrapDropdownAttrs() {
		var nodes = document.querySelectorAll( '.primary-menu [data-bs-toggle="dropdown"]' );
		Array.prototype.forEach.call( nodes, function ( el ) {
			el.removeAttribute( 'data-bs-toggle' );
			el.classList.remove( 'dropdown-toggle' );
		} );
	}

	/* ---------- Drawer ---------- */
	function openDrawer( triggerEl ) {
		if ( ! drawer ) { return; }
		lastTrigger = triggerEl || document.activeElement;
		drawer.hidden = false;
		drawer.classList.remove( 'is-closing' ); // in case we re-open mid-close
		drawer.setAttribute( 'aria-hidden', 'false' );
		// Force reflow so the transition fires.
		void drawer.offsetWidth;
		drawer.classList.add( DRAWER_OPEN );
		document.body.classList.add( BODY_LOCK );

		Array.prototype.forEach.call(
			document.querySelectorAll( '[aria-controls="' + DRAWER_ID + '"]' ),
			function ( btn ) { btn.setAttribute( 'aria-expanded', 'true' ); }
		);

		var firstFocusable = getFocusable( drawer )[0];
		if ( firstFocusable ) { firstFocusable.focus(); }

		document.addEventListener( 'keydown', onDrawerKeydown );
	}

	function closeDrawer() {
		if ( ! drawer ) { return; }

		var isConcentric = drawer.classList.contains( 'primary-navigation-drawer--concentric' );
		var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		drawer.classList.remove( DRAWER_OPEN );
		// Concentric: mark the drawer as closing so the rings collapse with a
		// reversed stagger (outermost first) and the labels fade — see
		// overlay-concentric.css. Removing .is-open is what starts the collapse.
		if ( isConcentric && ! reduceMotion ) { drawer.classList.add( 'is-closing' ); }
		drawer.setAttribute( 'aria-hidden', 'true' );
		document.body.classList.remove( BODY_LOCK );

		Array.prototype.forEach.call(
			document.querySelectorAll( '[aria-controls="' + DRAWER_ID + '"]' ),
			function ( btn ) { btn.setAttribute( 'aria-expanded', 'false' ); }
		);

		document.removeEventListener( 'keydown', onDrawerKeydown );

		// Keep the drawer mounted until the close animation finishes. Concentric
		// rings collapse with a per-ring stagger: total ≈ (count-1)*60ms + 550ms;
		// other modes are a short slide (~250ms).
		var hideDelay = 250;
		if ( isConcentric && ! reduceMotion ) {
			var count = drawer.querySelectorAll( '.primary-menu > li' ).length || 5;
			hideDelay = ( count - 1 ) * 60 + 550 + 120;
		}

		window.setTimeout( function () {
			if ( ! drawer.classList.contains( DRAWER_OPEN ) ) {
				drawer.hidden = true;
				drawer.classList.remove( 'is-closing' );
				if ( lastTrigger && typeof lastTrigger.focus === 'function' ) {
					lastTrigger.focus();
				}
			}
		}, hideDelay );
	}

	function onDrawerKeydown( e ) {
		if ( e.key === 'Escape' ) { e.preventDefault(); closeDrawer(); return; }
		if ( e.key !== 'Tab' )    { return; }

		var focusables = getFocusable( drawer );
		if ( focusables.length === 0 ) { return; }

		var first = focusables[0];
		var last  = focusables[ focusables.length - 1 ];

		if ( e.shiftKey && document.activeElement === first ) {
			e.preventDefault(); last.focus();
		} else if ( ! e.shiftKey && document.activeElement === last ) {
			e.preventDefault(); first.focus();
		}
	}

	function getFocusable( root ) {
		var selector = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';
		return Array.prototype.filter.call(
			root.querySelectorAll( selector ),
			function ( el ) { return el.offsetParent !== null; }
		);
	}

	function bindDrawer() {
		if ( ! drawer ) { return; }

		Array.prototype.forEach.call(
			document.querySelectorAll( '[aria-controls="' + DRAWER_ID + '"]' ),
			function ( btn ) {
				btn.addEventListener( 'click', function ( e ) {
					e.preventDefault();
					if ( drawer.classList.contains( DRAWER_OPEN ) ) { closeDrawer(); }
					else { openDrawer( btn ); }
				} );
			}
		);

		Array.prototype.forEach.call(
			drawer.querySelectorAll( '[data-drawer-close]' ),
			function ( el ) { el.addEventListener( 'click', closeDrawer ); }
		);

		// Close on link click (Phase 2, default ON — opt out via --no-close-on-click).
		// Closes when a real menu link is tapped, but NOT for submenu openers (the +/chevron
		// button, a "‹ Back" row, a parent acting as a toggle, or a bare "#" href).
		if ( ! drawer.classList.contains( 'primary-navigation-drawer--no-close-on-click' ) ) {
			drawer.addEventListener( 'click', function ( e ) {
				var a = e.target.closest && e.target.closest( 'a[href]' );
				if ( ! a || ! drawer.contains( a ) ) { return; }
				if ( a.classList.contains( 'submenu-back-btn' ) ) { return; }
				var href = a.getAttribute( 'href' ) || '';
				if ( href === '' || href === '#' ) { return; }
				var li = a.closest( '.menu-item-has-children' );
				if ( li && a === li.querySelector( ':scope > a' )
					&& drawer.classList.contains( 'primary-navigation-drawer--parent-toggle' ) ) { return; }
				closeDrawer();
			} );
		}

		// Swipe to close (Phase 2, default ON — opt out via --no-swipe). A horizontal swipe on
		// the panel toward its own edge (right for a right drawer, left for a left drawer) dismisses.
		if ( ! drawer.classList.contains( 'primary-navigation-drawer--no-swipe' ) ) {
			var panel = drawer.querySelector( '.primary-navigation-drawer__panel' );
			if ( panel ) {
				var sx = 0, sy = 0, track = false;
				panel.addEventListener( 'touchstart', function ( e ) {
					if ( e.touches.length !== 1 ) { track = false; return; }
					sx = e.touches[0].clientX; sy = e.touches[0].clientY; track = true;
				}, { passive: true } );
				panel.addEventListener( 'touchend', function ( e ) {
					if ( ! track ) { return; }
					track = false;
					var dx = e.changedTouches[0].clientX - sx;
					var dy = e.changedTouches[0].clientY - sy;
					if ( Math.abs( dx ) < 60 || Math.abs( dy ) > Math.abs( dx ) ) { return; }
					var isLeft = drawer.classList.contains( 'primary-navigation-drawer--left' );
					if ( ( isLeft && dx < 0 ) || ( ! isLeft && dx > 0 ) ) { closeDrawer(); }
				}, { passive: true } );
			}
		}
	}

	/* ---------- Dropdown menus (desktop) ---------- */
	function bindDropdowns() {
		var parents = document.querySelectorAll( '.primary-menu .menu-item-has-children' );
		Array.prototype.forEach.call( parents, function ( parent ) {
			var anchor = parent.querySelector( ':scope > a' );
			if ( ! anchor ) { return; }

			// Drawer submenus. Behaviour is chosen in Theme Settings (Header → Mobile &
			// Tablet → Submenu Behaviour) and surfaced as a class on the drawer:
			//   --submenu-accordion (default) · --submenu-flyout · --submenu-expand-all
			// Parent-as-link vs toggle-only is --parent-toggle. See style.css for the CSS.
			var drawerEl = parent.closest( '#' + DRAWER_ID );
			if ( drawerEl ) {
				var modeMatch  = drawerEl.className.match( /primary-navigation-drawer--submenu-([\w-]+)/ );
				var mode       = modeMatch ? modeMatch[1] : 'accordion';
				var parentTog  = drawerEl.classList.contains( 'primary-navigation-drawer--parent-toggle' );
				// A mega-menu parent's flyout is a `> .mega-menu` panel, not a `> .sub-menu`, so it
				// used to be skipped here — leaving its submenus unreachable on touch. Match both.
				var submenu    = parent.querySelector( ':scope > .sub-menu, :scope > .mega-menu' );

				// Expand-all: every level shown statically (CSS) — no toggle, no handlers.
				if ( mode === 'expand-all' || ! submenu ) { return; }

				var btn = document.createElement( 'button' );
				btn.type = 'button';
				btn.className = 'submenu-toggle';
				btn.setAttribute( 'aria-expanded', 'false' );
				btn.setAttribute( 'aria-label', 'Toggle submenu' );
				parent.insertBefore( btn, anchor.nextSibling );

				if ( mode === 'flyout' ) {
					// Flyout: the child list slides in as a panel with a "‹ Back" row.
					var back    = document.createElement( 'li' );
					back.className = 'submenu-back';
					var backBtn = document.createElement( 'button' );
					backBtn.type = 'button';
					backBtn.className = 'submenu-back-btn';
					backBtn.textContent = '‹ ' + ( anchor.textContent || 'Back' ).trim();
					back.appendChild( backBtn );
					submenu.insertBefore( back, submenu.firstChild );

					var openFly = function ( e ) {
						e.preventDefault();
						submenu.classList.add( 'is-flyout-open' );
						btn.setAttribute( 'aria-expanded', 'true' );
					};
					btn.addEventListener( 'click', openFly );
					backBtn.addEventListener( 'click', function ( e ) {
						e.preventDefault();
						submenu.classList.remove( 'is-flyout-open' );
						btn.setAttribute( 'aria-expanded', 'false' );
					} );
					if ( parentTog ) { anchor.addEventListener( 'click', openFly ); }
					return;
				}

				// Accordion (default): expand the child list in place.
				var toggleAccordion = function ( e ) {
					e.preventDefault();
					var open = parent.classList.toggle( SUBMENU_OPEN );
					btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
				};
				btn.addEventListener( 'click', toggleAccordion );
				if ( parentTog ) { anchor.addEventListener( 'click', toggleAccordion ); }
				return;
			}

			// Desktop: submenus open on HOVER (and keyboard :focus-within) via CSS
			// — see .primary-menu .menu-item-has-children:hover > .sub-menu. The
			// parent link is left alone so a click navigates to its own page,
			// matching the header-builder nav behaviour. The navwalker prints a
			// static aria-expanded="false" on the parent link; keep it ACCURATE
			// for screen readers by syncing it to the real open state (focus +
			// hover) so assistive tech announces expanded/collapsed correctly.
			var setExpanded = function ( open ) {
				anchor.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			};
			parent.addEventListener( 'focusin',  function () { setExpanded( true ); } );
			parent.addEventListener( 'focusout', function ( e ) {
				if ( ! parent.contains( e.relatedTarget ) ) { setExpanded( false ); }
			} );
			parent.addEventListener( 'mouseenter', function () { setExpanded( true ); } );
			parent.addEventListener( 'mouseleave', function () { setExpanded( false ); } );
		} );

		document.addEventListener( 'click', function ( e ) {
			if ( ! e.target.closest( '.primary-menu .menu-item-has-children' ) ) {
				closeAllDropdowns();
			}
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) { closeAllDropdowns(); }
		} );
	}

	function closeAllDropdowns() {
		Array.prototype.forEach.call(
			document.querySelectorAll( '.primary-menu .menu-item-has-children.' + SUBMENU_OPEN ),
			function ( el ) {
				// Don't close drawer-internal submenus (mobile accordions).
				if ( el.closest( '#' + DRAWER_ID ) ) { return; }
				el.classList.remove( SUBMENU_OPEN );
			}
		);
	}

	/* ---------- Sticky-header shadow ---------- */
	function bindStickyShadow() {
		if ( ! header || ! header.classList.contains( 'header-sticky' ) ) { return; }
		if ( ! ( 'IntersectionObserver' in window ) ) { return; }

		var sentinel = document.createElement( 'div' );
		sentinel.style.cssText = 'position:absolute;top:0;left:0;width:1px;height:1px;pointer-events:none;';
		header.parentNode.insertBefore( sentinel, header );

		var io = new IntersectionObserver( function ( entries ) {
			// .is-resting: a hide-on-scroll overlay header still leaving with the page (header-behaviors.js).
			header.classList.toggle( 'is-stuck', ! entries[0].isIntersecting && ! header.classList.contains( 'is-resting' ) );
		}, { threshold: 0 } );
		io.observe( sentinel );
	}

	/* ---------- Ring overlays (Radial + Concentric): index the menu items ---------- */
	// Sets --count + --i on the primary menu so the CSS can position each top-level
	// item (by angle for Radial, by ring size for Concentric). Radial houses the menu
	// inside a .__disc wrapper; Concentric puts the <ul> straight in the panel — so we
	// key off the <ul> itself and set --count on it (custom props inherit to the <li>).
	// No-op unless a ring overlay variant is active.
	function initRingMenus() {
		// Every overlay style (Panel / Radial / Concentric) gets --i + --count so the
		// Color Modes can spread the palette across items (rings, disc labels, or list).
		Array.prototype.forEach.call(
			document.querySelectorAll( '.primary-navigation-drawer--overlay .primary-menu' ),
			function ( ul ) {
				var count = ul.children.length;
				ul.style.setProperty( '--count', count );
				// Radial's disc::before divider reads --count too, and can't inherit it
				// from the <ul> (a child) — set it on the disc wrapper when present.
				var disc = ul.closest( '.primary-navigation-drawer__disc' );
				if ( disc ) { disc.style.setProperty( '--count', count ); }
				// Concentric makes the whole ring band the link, so the label text has to
				// live in its own span that can be positioned at the band midpoint.
				var concentric = !! ul.closest( '.primary-navigation-drawer--concentric' );
				Array.prototype.forEach.call( ul.children, function ( li, idx ) {
					li.style.setProperty( '--i', idx );
					if ( concentric ) { wrapConcentricLabel( li ); }
				} );
			}
		);
		sizeConcentricRings();
	}

	// Wrap a concentric item's <a> label text in <span class="cc-label"> (once), so
	// the label can be positioned at the band midpoint while the <a> itself is the
	// full-viewport clipped hit-disc. Finds the item's DIRECT <a> (not sub-menu links).
	function wrapConcentricLabel( li ) {
		var a = null;
		Array.prototype.some.call( li.children, function ( c ) {
			if ( c.tagName === 'A' ) { a = c; return true; }
			return false;
		} );
		if ( ! a || a.querySelector( '.cc-label' ) ) { return; }
		var span = document.createElement( 'span' );
		span.className = 'cc-label';
		while ( a.firstChild ) { span.appendChild( a.firstChild ); }
		a.appendChild( span );
	}

	// Concentric needs the exact drawer DIAGONAL (px) so the outer ring reaches the
	// far corner and the rings divide the diagonal evenly (filling the screen). CSS
	// can't compute hypot(w,h), so we set --reach here and refresh it on resize. The
	// drawer sits below the WP admin bar (--admin-bar-offset), so subtract that from
	// the height — this keeps the rings and the %-positioned labels in agreement.
	function sizeConcentricRings() {
		// Find the target menus FIRST (a plain DOM query - no layout). Almost no
		// site uses the concentric drawer, and the reads below (getComputedStyle +
		// innerWidth/innerHeight) force a style recalc / reflow right after the
		// drawer init has written to the DOM - so bail out before touching layout
		// when there is nothing to size.
		var uls = document.querySelectorAll( '.primary-navigation-drawer--concentric .primary-menu' );
		if ( ! uls.length ) { return; }

		var offRaw = getComputedStyle( document.body ).getPropertyValue( '--admin-bar-offset' );
		var off = parseInt( offRaw, 10 ) || 0;
		var h = window.innerHeight - off;
		var reach = Math.ceil( Math.sqrt(
			window.innerWidth * window.innerWidth + h * h
		) ) + 2; // +2px safety so the far corner is fully covered, not on the arc edge
		Array.prototype.forEach.call(
			uls,
			function ( ul ) { ul.style.setProperty( '--reach', reach + 'px' ); }
		);
	}

	/* ---------- Scroll Spy (Header → Layout → Scroll Spy) ---------- */
	// Mode-agnostic: every header mode renders .primary-menu > li.menu-item > a, so
	// ONE observer lights up the active section's item in the Top bar, the Vertical
	// rail and the Overlay / Off-canvas drawers alike. It moves the native
	// .current-menu-item class (already styled for every menu preset in style.css)
	// onto the item whose #section sits at the top of the viewport, and smooth-
	// scrolls on click — deferring to Lenis (Animation Engine → Scroll Loop) when it
	// owns scrolling (Lenis adds .lenis to <html> and exposes window.__upwLenis).
	function initScrollSpy() {
		if ( ! document.body.classList.contains( 'nav-scrollspy' ) ) { return; }
		if ( ! ( 'IntersectionObserver' in window ) ) { return; }

		var reduce   = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var byId     = {};   // id -> { el, lis:[] }
		var sections = [];
		var spyLis   = [];   // only these <li> ever get .current-menu-item toggled

		function headerOffset() {
			var off = 0;
			var h   = document.querySelector( '.site-header' );
			if ( h ) {
				var pos = getComputedStyle( h ).position;
				if ( h.classList.contains( 'header-sticky' ) || h.classList.contains( 'is-stuck' ) || pos === 'fixed' || pos === 'sticky' ) {
					off += h.offsetHeight;
				}
			}
			var bar = document.getElementById( 'wpadminbar' );
			if ( bar ) { off += bar.offsetHeight; }
			return off;
		}

		Array.prototype.forEach.call( document.querySelectorAll( '.primary-menu a[href*="#"]' ), function ( a ) {
			if ( ! a.hash || a.hash === '#' ) { return; }
			// Same-page anchors only — leave links to another page's #anchor to the browser.
			if ( a.pathname && a.pathname.replace( /^\/?/, '/' ) !== location.pathname.replace( /^\/?/, '/' ) ) { return; }
			var id;
			try { id = decodeURIComponent( a.hash.slice( 1 ) ); } catch ( e ) { id = a.hash.slice( 1 ); }
			var el = document.getElementById( id );
			if ( ! el ) { return; }

			if ( ! byId[ id ] ) { byId[ id ] = { el: el, lis: [] }; sections.push( byId[ id ] ); }
			var li = a.closest( 'li' );
			if ( li ) {
				byId[ id ].lis.push( li );
				if ( spyLis.indexOf( li ) === -1 ) { spyLis.push( li ); }
			}

			a.addEventListener( 'click', function ( ev ) {
				ev.preventDefault();
				var off = headerOffset();
				if ( window.__upwLenis ) {
					window.__upwLenis.scrollTo( el, { offset: -off } );
				} else {
					window.scrollTo( { top: el.getBoundingClientRect().top + window.pageYOffset - off, behavior: reduce ? 'auto' : 'smooth' } );
				}
				if ( typeof closeDrawer === 'function' && drawer && drawer.classList.contains( DRAWER_OPEN ) ) { closeDrawer(); }
				if ( history.replaceState ) { history.replaceState( null, '', a.hash ); }
			} );
		} );
		if ( ! sections.length ) { return; }

		// Enables the gated native smooth-scroll in style.css (html.nav-scrollspy).
		document.documentElement.classList.add( 'nav-scrollspy' );

		// Document order, so "the last section whose top has crossed the line" is right.
		sections.sort( function ( a, b ) {
			return ( a.el.compareDocumentPosition( b.el ) & Node.DOCUMENT_POSITION_FOLLOWING ) ? -1 : 1;
		} );

		function setActive( el ) {
			spyLis.forEach( function ( li ) { li.classList.remove( 'current-menu-item' ); } );
			var target = null;
			sections.forEach( function ( s ) { if ( s.el === el ) { target = s; } } );
			if ( ! target ) { return; }
			target.lis.forEach( function ( li ) {
				li.classList.add( 'current-menu-item' );
				// Sub-menu item → light its parent top-level item too.
				var parent = li.parentElement ? li.parentElement.closest( 'li' ) : null;
				if ( parent ) { parent.classList.add( 'current-menu-item' ); }
			} );
		}

		// Active = the LAST section whose top has passed an activation line just below
		// the sticky header (headerOffset() is read live, so sticky/shrink + resize need
		// no rebuild). Falls back to the first section above the line (very top of page).
		function pick() {
			var line   = headerOffset() + Math.round( window.innerHeight * 0.28 );
			var active = sections[0].el;
			for ( var i = 0; i < sections.length; i++ ) {
				if ( sections[ i ].el.getBoundingClientRect().top <= line ) { active = sections[ i ].el; }
			}
			setActive( active );
		}

		var ticking = false;
		function onScroll() {
			if ( ticking ) { return; }
			ticking = true;
			window.requestAnimationFrame( function () { ticking = false; pick(); } );
		}
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		window.addEventListener( 'resize', onScroll, { passive: true } );
		pick();
	}

	/* ---------- Boot ---------- */
	function init() {
		stripBootstrapDropdownAttrs();
		bindDrawer();
		bindDropdowns();
		bindStickyShadow();
		initRingMenus();
		initScrollSpy();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}

	// Keep the concentric rings sized to the viewport as it changes.
	window.addEventListener( 'resize', sizeConcentricRings );
})();

/**
 * Header OVERFLOW collapse — when the inline menu does not fit the main header row (a long menu at a
 * laptop width), switch the header to its collapsed state (hamburger + drawer) instead of letting the
 * row run past the container. The CSS breakpoint still handles phones/tablets; this covers every width
 * above it, for any item count. Measured with the class removed (same frame, so nothing paints in
 * between): the row overflows, two columns overlap, or the top-level menu wraps onto a second line.
 */
( function () {
	'use strict';
	var CLS    = 'header-nav-overflow';
	var header = document.getElementById( 'masthead' );
	if ( ! header ) { return; }
	var row = header.querySelector( '.header-main .header-row' );
	// Only a header that can collapse: an inline menu to hide and a toggle + drawer to replace it.
	if ( ! row || ! row.querySelector( '.header-element--menu, .header-element--menu_area' ) ||
		! row.querySelector( '.menu-toggle' ) || ! document.getElementById( 'primary-navigation-drawer' ) ) { return; }

	function visible( el ) { return el.offsetWidth > 0 || el.offsetHeight > 0; }

	function overflows() {
		// The row is measured by its columns, not scrollWidth: a dropdown under the last menu item is
		// absolutely positioned past the row's right edge, which scrollWidth counts as overflow.
		var cols = Array.prototype.filter.call( row.querySelectorAll( ':scope > .header-col' ), visible );
		var rowRect = row.getBoundingClientRect();
		for ( var c = 0; c < cols.length; c++ ) {
			var colRect = cols[ c ].getBoundingClientRect();
			if ( colRect.right > rowRect.right + 1 || colRect.left < rowRect.left - 1 ) { return true; }
		}
		for ( var i = 1; i < cols.length; i++ ) {
			if ( cols[ i - 1 ].getBoundingClientRect().right > cols[ i ].getBoundingClientRect().left + 1 ) { return true; }
		}
		// Top-level menu lists only (a sub-menu / mega-menu list stacks vertically by design).
		var menus = Array.prototype.filter.call(
			row.querySelectorAll( '.header-element--menu ul, .header-element--menu_area ul' ),
			function ( ul ) { return ! ( ul.parentElement && ul.parentElement.closest( 'ul' ) ); }
		);
		for ( var m = 0; m < menus.length; m++ ) {
			var items = Array.prototype.filter.call( menus[ m ].children, function ( li ) { return li.tagName === 'LI' && visible( li ); } );
			if ( items.length > 1 && items[ items.length - 1 ].offsetTop > items[ 0 ].offsetTop + items[ 0 ].offsetHeight / 2 ) { return true; }
			// Horizontal overflow with NO wrapping (flex-wrap:nowrap). Measure the top-level
			// items against the list's own content box - NOT scrollWidth. A dropdown is
			// absolutely positioned and is MEANT to stick out past the list, and absolutely
			// positioned descendants count toward scrollWidth, so the old scrollWidth test
			// read "overflowing" on every menu that has a dropdown, at every viewport width.
			// Measured on a real menu: scrollWidth 1094 vs clientWidth 1021 at 1920px, with
			// nothing actually overflowing - the header collapsed to the hamburger even at
			// 2400px and could never recover.
			if ( items.length ) {
				var listRect = menus[ m ].getBoundingClientRect();
				for ( var it = 0; it < items.length; it++ ) {
					var itemRect = items[ it ].getBoundingClientRect();
					if ( itemRect.right > listRect.right + 1 || itemRect.left < listRect.left - 1 ) { return true; }
				}
			}
		}
		return false;
	}

	function check() {
		header.classList.remove( CLS );
		// Already collapsed by the CSS breakpoint (inline menu hidden) → nothing to decide.
		var menu = row.querySelector( '.header-element--menu, .header-element--menu_area' );
		if ( ! visible( menu ) ) { return; }
		if ( overflows() ) { header.classList.add( CLS ); }
	}

	var raf = 0;
	function schedule() {
		if ( raf ) { return; }
		raf = window.requestAnimationFrame( function () { raf = 0; check(); } );
	}

	check();
	window.addEventListener( 'resize', schedule, { passive: true } );
	window.addEventListener( 'load', schedule );
	// Web fonts change the menu's width once they swap in.
	if ( document.fonts && document.fonts.ready ) { document.fonts.ready.then( schedule ); }
} )();

/**
 * Header SEARCH icon toggle — click the magnifier to reveal the field popover; click outside or
 * press Escape to close. Progressive enhancement over the CSS `:focus-within` fallback.
 */
( function () {
	'use strict';
	function closeAll( except ) {
		var open = document.querySelectorAll( '.header-search.is-open' );
		for ( var i = 0; i < open.length; i++ ) {
			if ( open[ i ] === except ) { continue; }
			open[ i ].classList.remove( 'is-open' );
			var t = open[ i ].querySelector( '.header-search-toggle' );
			if ( t ) { t.setAttribute( 'aria-expanded', 'false' ); }
		}
	}
	document.addEventListener( 'click', function ( e ) {
		var toggle = e.target.closest ? e.target.closest( '.header-search-toggle' ) : null;
		if ( toggle ) {
			var wrap = toggle.closest( '.header-search' );
			closeAll( wrap );
			var isOpen = wrap.classList.toggle( 'is-open' );
			toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
			if ( isOpen ) { var inp = wrap.querySelector( '.header-search-input' ); if ( inp ) { inp.focus(); } }
			return;
		}
		if ( ! ( e.target.closest && e.target.closest( '.header-search' ) ) ) { closeAll( null ); }
	} );
	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key !== 'Escape' && e.keyCode !== 27 ) { return; }
		var open = document.querySelector( '.header-search.is-open' );
		if ( ! open ) { return; }
		open.classList.remove( 'is-open' );
		var t = open.querySelector( '.header-search-toggle' );
		if ( t ) { t.setAttribute( 'aria-expanded', 'false' ); t.focus(); }
	} );
} )();

/* Sliding menu indicator (body.menu-style-sliding). A single .menu-slider pill glides between the
   top-level items on hover / focus and rests under the current page. Progressive enhancement: does
   nothing unless the Sliding style is active, and style.css shows a static current-item fill if this
   never runs. Positions are measured relative to the menu (which is position:relative in that style). */
( function () {
	if ( ! document.body || document.body.className.indexOf( 'menu-style-sliding' ) === -1 ) { return; }
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	function initMenu( menu ) {
		if ( menu.querySelector( ':scope > .menu-slider' ) ) { return; }
		var slider = document.createElement( 'span' );
		slider.className = 'menu-slider';
		if ( reduce ) { slider.style.transition = 'none'; }
		menu.appendChild( slider );

		function linkOf( item ) { return item ? item.querySelector( ':scope > a' ) : null; }
		function current() {
			var it = menu.querySelector( ':scope > .current-menu-item' )
			      || menu.querySelector( ':scope > .current-menu-ancestor' )
			      || menu.querySelector( ':scope > .menu-item' );
			return linkOf( it );
		}
		function moveTo( a ) {
			if ( ! a ) { return; }
			var m = menu.getBoundingClientRect(), r = a.getBoundingClientRect();
			slider.style.left   = ( r.left - m.left ) + 'px';
			slider.style.top    = ( r.top - m.top ) + 'px';
			slider.style.width  = r.width + 'px';
			slider.style.height = r.height + 'px';
		}
		function snap( a ) {
			menu.classList.add( 'has-slider' );
			var prev = slider.style.transition;
			slider.style.transition = 'none';
			moveTo( a );
			void slider.offsetWidth; // force reflow so the next move animates
			if ( ! reduce ) { slider.style.transition = prev; }
		}

		snap( current() );
		Array.prototype.forEach.call( menu.querySelectorAll( ':scope > .menu-item' ), function ( item ) {
			item.addEventListener( 'mouseenter', function () { moveTo( linkOf( item ) ); } );
			var a = linkOf( item );
			if ( a ) { a.addEventListener( 'focus', function () { moveTo( a ); } ); }
		} );
		menu.addEventListener( 'mouseleave', function () { moveTo( current() ); } );
		var rt;
		window.addEventListener( 'resize', function () { clearTimeout( rt ); rt = setTimeout( function () { snap( current() ); }, 120 ); } );
	}

	function init() {
		Array.prototype.forEach.call( document.querySelectorAll( '.site-header .primary-menu' ), initMenu );
	}
	if ( document.readyState === 'loading' ) { document.addEventListener( 'DOMContentLoaded', init ); } else { init(); }
} )();
