/**
 * Live header preview (Theme Settings → Header).
 *
 * Value-less: collects the Header-tab option values the editor is looking at, posts them to
 * admin-ajax, and points the iframe at the returned front-end preview URL (the real header rendered
 * with those pending values). Re-renders, debounced, on every fw:options:change. The device buttons
 * resize the iframe so its own media queries switch the header's responsive layout.
 */
( function ( $ ) {
	'use strict';

	var cfg = window.upwHeaderPreview || {};
	if ( ! cfg.ajaxUrl ) { return; }

	var DEVICE_W = { desktop: null, tablet: 820, mobile: 390 }; // null = full stage width

	function init( $root ) {
		if ( ! $root.length || $root.data( 'upwHpBound' ) ) { return; }
		$root.data( 'upwHpBound', true );

		var $frame = $root.find( '.upw-hdr-preview__frame' );
		var $stage = $root.find( '.upw-hdr-preview__stage' );
		var $wrap  = $root.find( '.upw-hdr-preview__frame-wrap' );
		var $state = $root.find( '.upw-hdr-preview__state' );
		if ( ! $frame.length ) { return; }

		var part     = $root.attr( 'data-part' ) === 'footer' ? 'footer' : 'header';
		var panelKey = $root.attr( 'data-panel' ) || ( part === 'footer' ? 'footer_container' : 'header_settings' );

		// The settings panel whose inputs we serialize (the Header or Footer tab container). Prefer the
		// part's tab container; fall back to the enclosing options form.
		var $panel = $root.closest( '[id*="' + panelKey + '"]' );
		if ( ! $panel.length ) { $panel = $root.closest( '.fw-backend-options-tab, .fw-options-tab' ); }
		if ( ! $panel.length ) { $panel = $root.closest( 'form' ); }
		if ( ! $panel.length ) { $panel = $( 'form' ).first(); }

		var device = 'desktop';
		var reqSeq = 0;
		var timer  = null;

		function applyDevice() {
			var w = DEVICE_W[ device ];
			$stage.attr( 'data-dev', device );
			$wrap.css( 'max-width', w ? ( w + 'px' ) : '' );
		}

		function setState( msg ) {
			if ( msg ) { $state.text( msg ).addClass( 'is-shown' ); }
			else { $state.text( '' ).removeClass( 'is-shown' ); }
		}

		function render() {
			var mySeq = ++reqSeq;
			setState( ( cfg.l10n && cfg.l10n.loading ) || 'Rendering…' );

			var payload = '';
			try { payload = $panel.find( ':input' ).serialize(); } catch ( e ) { payload = ''; }

			$.ajax( {
				url: cfg.ajaxUrl,
				method: 'POST',
				dataType: 'json',
				data: {
					action:  cfg.action || 'upw_header_preview_render',
					nonce:   cfg.nonce,
					part:    part,
					payload: payload
				}
			} ).done( function ( res ) {
				if ( mySeq !== reqSeq ) { return; } // superseded by a newer request
				if ( res && res.success && res.data && res.data.url ) {
					var url = res.data.url + ( res.data.url.indexOf( '?' ) === -1 ? '?' : '&' ) + '_t=' + Date.now();
					$frame.attr( 'src', url );
				} else {
					setState( ( cfg.l10n && cfg.l10n.failed ) || 'Preview failed' );
				}
			} ).fail( function () {
				if ( mySeq !== reqSeq ) { return; }
				setState( ( cfg.l10n && cfg.l10n.failed ) || 'Preview failed' );
			} );
		}

		function scheduleRender() {
			if ( timer ) { clearTimeout( timer ); }
			timer = setTimeout( render, 450 );
		}

		// Device toggle.
		$root.on( 'click', '.upw-hdr-preview__devices button', function ( e ) {
			e.preventDefault();
			var d = $( this ).attr( 'data-dev' );
			if ( ! DEVICE_W.hasOwnProperty( d ) ) { return; }
			device = d;
			$root.find( '.upw-hdr-preview__devices button' ).removeClass( 'is-active' );
			$( this ).addClass( 'is-active' );
			applyDevice();
		} );

		$frame.on( 'load', function () { setState( '' ); } );

		// Expose the debounced scheduler so the global fw:options:change handler can call it.
		$root.data( 'upwHpSchedule', scheduleRender );

		applyDevice();
		render(); // first paint
	}

	// The preview route posts its header height so we can fit the frame tightly in any mode.
	window.addEventListener( 'message', function ( ev ) {
		var d = ev && ev.data;
		if ( ! d || d.upwHeaderPreview !== 'height' ) { return; }
		var h = Math.max( 64, Math.min( 1400, parseInt( d.height, 10 ) || 0 ) );
		$( '.upw-hdr-preview__frame' ).each( function () {
			if ( this.contentWindow === ev.source ) { $( this ).css( 'height', h + 'px' ); }
		} );
	}, false );

	function boot() { $( '[data-upw-hdr-preview]' ).each( function () { init( $( this ) ); } ); }

	$( boot );

	if ( window.fwEvents ) {
		fwEvents.on( 'fw:options:init', boot );
		fwEvents.on( 'fw:options:change', function () {
			$( '[data-upw-hdr-preview]' ).each( function () {
				var fn = $( this ).data( 'upwHpSchedule' );
				if ( typeof fn === 'function' ) { fn(); }
			} );
		} );
	}

} )( jQuery );
