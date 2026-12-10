/**
 * Design Library — curate a Theme Settings image-picker.
 *
 * For each picker named in `upwDesignLibrary.pickers` (keyed by leaf option id),
 * show only the essential tiles inline PLUS the currently-selected one, and add a
 * "Browse all styles" button that opens a modal listing every tile. Picking a tile
 * in the modal selects it (and reveals it inline). UI-only: all styles still exist
 * and still work; this just trims the settings screen. Self-guards — inert on any
 * admin page that has no configured picker.
 *
 * The picker tiles are built by the framework image-picker plugin, which exposes
 * `select.data('picker').picker_options` — an array of { value(), node (the <li>),
 * option (the <option>) } — plus `sync_picker_with_select()` to re-mark the
 * selected tile. We drive selection through that, then fire the framework's own
 * change signal so the Save button lights up.
 */
( function () {
	'use strict';

	if ( typeof jQuery === 'undefined' || ! window.upwDesignLibrary ) { return; }

	var $    = jQuery;
	var CFG  = window.upwDesignLibrary.pickers || {};
	var L10N = window.upwDesignLibrary.l10n || {};

	if ( $.isEmptyObject( CFG ) ) { return; }

	function t( key, fallback ) {
		return ( L10N[ key ] != null ) ? L10N[ key ] : fallback;
	}

	function esc( s ) {
		return String( s == null ? '' : s ).replace( /[&<>"']/g, function ( c ) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ c ];
		} );
	}

	// ---- shared modal (one node, repopulated per open) ----------------------
	var $modal = null;

	function ensureModal() {
		if ( $modal ) { return $modal; }
		$modal = $(
			'<div class="upw-dl-modal" aria-hidden="true">' +
				'<div class="upw-dl-modal__scrim"></div>' +
				'<div class="upw-dl-modal__dialog" role="dialog" aria-modal="true">' +
					'<div class="upw-dl-modal__head">' +
						'<div class="upw-dl-modal__titles">' +
							'<h2 class="upw-dl-modal__title"></h2>' +
							'<p class="upw-dl-modal__intro"></p>' +
						'</div>' +
						'<button type="button" class="upw-dl-modal__close" aria-label="' + esc( t( 'close', 'Close' ) ) + '">&times;</button>' +
					'</div>' +
					'<div class="upw-dl-modal__grid"></div>' +
				'</div>' +
			'</div>'
		).appendTo( document.body );

		$modal.on( 'click', '.upw-dl-modal__scrim, .upw-dl-modal__close', closeModal );
		$( document ).on( 'keydown.upwDl', function ( e ) {
			if ( e.key === 'Escape' || e.keyCode === 27 ) { closeModal(); }
		} );
		return $modal;
	}

	function openModal()  { ensureModal().addClass( 'is-open' ).attr( 'aria-hidden', 'false' ); }
	function closeModal() { if ( $modal ) { $modal.removeClass( 'is-open' ).attr( 'aria-hidden', 'true' ); } }

	// ---- picker helpers -----------------------------------------------------
	function optionsOf( $select ) {
		var picker = $select.data( 'picker' );
		return ( picker && picker.picker_options ) ? picker.picker_options : [];
	}

	// The transparent value-holder "off" tile the framework emits for a tile-less
	// current value — never a real, pickable style.
	function isOffOption( o ) {
		var src = o.option.attr( 'data-img-src' ) || '';
		return /^data:image\/gif;base64,R0lGOD/.test( src );
	}

	// ---- curate one picker --------------------------------------------------
	function curate( $wrap, cfg ) {
		if ( $wrap.data( 'upwDlDone' ) ) { return true; }

		var $select = $wrap.find( 'select' ).first();
		if ( ! $select.length ) { return true; } // nothing to do

		var opts = optionsOf( $select );
		if ( ! opts.length ) { return false; }   // picker not upgraded yet → caller retries

		$wrap.data( 'upwDlDone', true ).addClass( 'upw-dl-curated' );

		var essentials = cfg.essentials || [];

		function apply() {
			var current = String( $select.val() == null ? '' : $select.val() );
			var keep    = {};
			essentials.forEach( function ( k ) { keep[ k ] = 1; } );
			if ( current ) { keep[ current ] = 1; }

			var hidden = 0;
			opts.forEach( function ( o ) {
				if ( isOffOption( o ) ) { return; }
				var visible = !! keep[ String( o.value() ) ];
				$( o.node ).toggleClass( 'upw-dl-hidden', ! visible );
				if ( ! visible ) { hidden++; }
			} );

			$btn.toggle( hidden > 0 );
			$btn.find( '.upw-dl-count' ).text( hidden ? ( '(' + hidden + ')' ) : '' );
		}

		var $btn = $(
			'<button type="button" class="upw-dl-more button">' +
				'<span class="upw-dl-more__label">' + esc( t( 'browse', 'Browse all styles' ) ) + '</span> ' +
				'<span class="upw-dl-count"></span>' +
			'</button>'
		);

		var $sel = $wrap.find( '.image_picker_selector' ).first();
		if ( $sel.length ) { $sel.after( $btn ); } else { $select.after( $btn ); }

		$btn.on( 'click', function () { openPickerModal( $select, opts, cfg, apply ); } );

		apply();
		return true;
	}

	function openPickerModal( $select, opts, cfg, apply ) {
		var $m   = ensureModal();
		$m.find( '.upw-dl-modal__title' ).text( cfg.title || t( 'browse', 'Design Library' ) );
		$m.find( '.upw-dl-modal__intro' ).text( cfg.intro || '' ).toggle( !! cfg.intro );

		var $grid   = $m.find( '.upw-dl-modal__grid' ).empty();
		var current = String( $select.val() == null ? '' : $select.val() );

		opts.forEach( function ( o ) {
			if ( isOffOption( o ) ) { return; }
			var v     = String( o.value() );
			var $img  = $( o.node ).find( '.image_picker_image' ).first().clone();
			$img.removeAttr( 'style' ).removeClass( 'selected' ).addClass( 'upw-dl-card__img' );
			var label = ( o.label && o.label() ) || o.option.text() || '';

			var $card = $( '<button type="button" class="upw-dl-card"></button>' )
				.attr( 'data-val', v )
				.toggleClass( 'is-current', v === current );
			$card.append( $( '<span class="upw-dl-card__frame"></span>' ).append( $img ) );
			if ( label ) { $card.append( $( '<span class="upw-dl-card__label"></span>' ).text( label ) ); }
			$card.append(
				$( '<span class="upw-dl-card__use"></span>' ).text( v === current ? t( 'current', 'In use' ) : t( 'use', 'Use this style' ) )
			);
			$grid.append( $card );
		} );

		$grid.off( 'click.upwDl' ).on( 'click.upwDl', '.upw-dl-card', function () {
			var v      = $( this ).attr( 'data-val' );
			var picker = $select.data( 'picker' );

			$select.val( v );
			if ( picker && typeof picker.sync_picker_with_select === 'function' ) {
				picker.sync_picker_with_select();
			}
			if ( window.fw && fw.options && fw.options.trigger && fw.options.trigger.changeForEl ) {
				fw.options.trigger.changeForEl( $select[ 0 ], { value: v } );
			}
			$select.trigger( 'change' );

			apply();
			closeModal();
		} );

		openModal();
	}

	// ---- run ----------------------------------------------------------------
	function run( $scope ) {
		$.each( CFG, function ( id, cfg ) {
			var sel = 'select[name*="[' + id + ']"]';
			( $scope && $scope.length ? $scope.find( sel ) : $( sel ) ).each( function () {
				var $wrap = $( this ).closest( '.fw-option-type-image-picker' );
				if ( ! $wrap.length || $wrap.data( 'upwDlDone' ) ) { return; }
				if ( curate( $wrap, cfg ) === false ) {
					// Picker hadn't upgraded yet; try again once it has.
					var tries = 0;
					var iv = setInterval( function () {
						tries++;
						if ( curate( $wrap, cfg ) !== false || tries > 20 ) { clearInterval( iv ); }
					}, 80 );
				}
			} );
		} );
	}

	if ( window.fwEvents && typeof fwEvents.on === 'function' ) {
		fwEvents.on( 'fw:options:init', function ( data ) {
			setTimeout( function () { run( data && data.$elements ); }, 0 );
		} );
	}
	$( function () { setTimeout( function () { run( null ); }, 350 ); } );
}() );
