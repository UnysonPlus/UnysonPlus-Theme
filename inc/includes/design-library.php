<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }

/**
 * Design Library — curated Theme Settings image-pickers.
 *
 * The header/footer settings grew a lot of "design" tiles (menu item styles,
 * header designs, overlay colour modes …). Showing every tile inline makes the
 * settings screen feel bloated. This module keeps the settings lean: a configured
 * image-picker shows only a few ESSENTIAL tiles inline, with a "Browse all styles"
 * button that opens a Library modal holding the rest.
 *
 * It is a purely ADMIN-SIDE, UI-ONLY curation layer: every style still exists and
 * still works; the front end is unchanged. Unlike the page-builder Shortcodes
 * Library (which activates elements), a Theme Settings picker has exactly ONE
 * active value, so the Library here is a browse-and-pick modal — no activation
 * state, no AJAX, no migration. The inline strip always shows the essentials PLUS
 * the currently-selected tile (the built-in safety net: a value a live site has
 * saved never disappears from its own picker after an update).
 *
 * To curate another picker, add its leaf option id here (the id the matching
 * `select[name]` carries) with a short list of essential keys. The JS locates the
 * picker by that id, hides the non-essential tiles, and builds the modal from the
 * picker's own rendered tiles (so previews/captions come for free).
 *
 * @return array<string,array{title:string,intro:string,essentials:string[]}>
 */
function unysonplus_design_library_config() {
	$config = array(

		// Header → Menu → Menu Item Style (14 hover/active treatments). Keep the
		// three most-used inline (None, Underline, Pill); the other 11 live in the
		// Library. CSS already loads per-style on demand (inc/static.php), so this
		// only trims the admin UI, not the front end.
		'menu_item_style' => array(
			'title'      => __( 'Menu Item Style Library', 'unysonplus' ),
			'intro'      => __( 'How each top-level menu link reacts on hover and for the current page. Pick one — it applies to the whole menu.', 'unysonplus' ),
			'essentials' => array( 'none', 'underline-grow', 'pill' ),
		),

		// Header → Layout → Header Design (Top mode). Keep the two most-used inline
		// (Classic, Floating Pill); Elevated Card + Centered live in the Library, and
		// any new header design lands there too (that is the point — the settings
		// screen stays lean as designs grow). This picker is nested in the Header
		// Layout Mode multi-picker, so its select name carries `[header_design]`.
		'header_design' => array(
			'title'      => __( 'Header Design Library', 'unysonplus' ),
			'intro'      => __( 'The structural treatment of the header bar. Pick one; each reveals its own fine-tuning options below.', 'unysonplus' ),
			'essentials' => array( 'classic', 'pill' ),
		),

	);

	/**
	 * Filter the curated Theme Settings pickers.
	 *
	 * @param array $config Keyed by leaf option id → { title, intro, essentials[] }.
	 */
	return apply_filters( 'unysonplus_design_library_config', $config );
}

/**
 * Strings the Design Library JS needs, localised once.
 *
 * @return array<string,string>
 */
function unysonplus_design_library_l10n() {
	return array(
		'browse'  => __( 'Browse all styles', 'unysonplus' ),
		'close'   => __( 'Close', 'unysonplus' ),
		'use'     => __( 'Use this style', 'unysonplus' ),
		'current' => __( 'In use', 'unysonplus' ),
	);
}
