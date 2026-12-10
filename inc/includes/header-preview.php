<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }

/**
 * Live header preview — server side.
 *
 * Partner to the `header-preview` option type (inc/includes/option-types/header-preview/). Two jobs:
 *
 *   1. AJAX `upw_header_preview_render` (admin side): take the Header-tab form values the editor is
 *      currently looking at, compute their proper typed values, stash them in a short-lived transient
 *      and hand back a front-end URL the preview iframe can load.
 *
 *   2. The front-end render route `?upw_header_preview=<token>`: render JUST the real header, with
 *      those PENDING values merged OVER the saved Theme Settings (never persisted), so the preview is
 *      the genuine header chrome with the exact front-end CSS/JS (via wp_head()).
 *
 * Only an editor (`edit_theme_options`) who holds a valid nonce can create a token, and the token is
 * random + expires in 5 minutes; the render route additionally re-checks the capability. Nothing is
 * ever written to the stored settings.
 */

if ( ! function_exists( 'upw_header_preview_merge' ) ) :
/**
 * Deep-merge $pending over $base. Associative arrays merge recursively; a scalar or a list in
 * $pending replaces the value in $base wholesale (so e.g. a re-picked list of elements wins intact).
 */
function upw_header_preview_merge( $base, $pending ) {
	if ( ! is_array( $base ) || ! is_array( $pending ) ) {
		return $pending;
	}
	// A list (sequential keys) is replaced, not merged, so item order/removals are honoured.
	$is_list = function ( $a ) {
		return array() === $a || array_keys( $a ) === range( 0, count( $a ) - 1 );
	};
	if ( $is_list( $pending ) ) {
		return $pending;
	}
	$out = $base;
	foreach ( $pending as $k => $v ) {
		if ( isset( $out[ $k ] ) && is_array( $out[ $k ] ) && is_array( $v ) ) {
			$out[ $k ] = upw_header_preview_merge( $out[ $k ], $v );
		} else {
			$out[ $k ] = $v;
		}
	}
	return $out;
}
endif;

if ( ! function_exists( 'upw_header_preview_settings_id' ) ) :
/** The WP option name that stores Theme Settings for the active theme. */
function upw_header_preview_settings_id() {
	if ( ! function_exists( 'fw' ) ) { return ''; }
	return 'fw_theme_settings_options:' . fw()->theme->manifest->get_id();
}
endif;

if ( ! function_exists( 'upw_header_preview_part' ) ) :
/** Which chrome the current preview request renders: 'header' (default) or 'footer'. */
function upw_header_preview_part() {
	return ( isset( $_GET['upw_hp_part'] ) && 'footer' === $_GET['upw_hp_part'] ) ? 'footer' : 'header';
}
endif;

/* ============================================================================
 * 1) AJAX — build the pending-values transient, return the preview URL.
 * ========================================================================== */
if ( ! function_exists( 'upw_header_preview_render_ajax' ) ) :
function upw_header_preview_render_ajax() {
	if ( ! check_ajax_referer( 'upw_header_preview', 'nonce', false ) || ! current_user_can( 'edit_theme_options' ) ) {
		wp_send_json_error( array( 'message' => 'forbidden' ), 403 );
	}
	if ( ! function_exists( 'fw' ) || ! function_exists( 'fw_get_options_values_from_input' ) ) {
		wp_send_json_error( array( 'message' => 'framework-missing' ), 500 );
	}

	$payload = isset( $_POST['payload'] ) ? (string) wp_unslash( $_POST['payload'] ) : '';
	$parsed  = array();
	parse_str( $payload, $parsed );
	$input = ( isset( $parsed['fw_options'] ) && is_array( $parsed['fw_options'] ) ) ? $parsed['fw_options'] : array();

	if ( empty( $input ) ) {
		// Nothing collected (e.g. no sub-tab open yet) — render with saved settings as-is.
		$pending = array();
	} else {
		$present = array_keys( $input );
		// Type the raw input through the real option definitions (handles pickers, checkboxes,
		// multi-pickers exactly as a Save would), then keep only the top-level keys actually present
		// so untouched / un-opened sub-tabs fall back to the SAVED value, not a default.
		$all_options = fw()->theme->get_settings_options();
		$values      = fw_get_options_values_from_input( $all_options, $input );
		$pending     = is_array( $values ) ? array_intersect_key( $values, array_flip( $present ) ) : array();
	}

	$part  = ( isset( $_POST['part'] ) && 'footer' === $_POST['part'] ) ? 'footer' : 'header';
	$token = wp_generate_password( 24, false );
	set_transient( 'upw_hdrprev_' . $token, $pending, 5 * MINUTE_IN_SECONDS );

	wp_send_json_success( array(
		'url' => add_query_arg(
			array( 'upw_header_preview' => $token, 'upw_hp_part' => $part ),
			home_url( '/' )
		),
	) );
}
add_action( 'wp_ajax_upw_header_preview_render', 'upw_header_preview_render_ajax' );
endif;

/* ============================================================================
 * 2) Front-end render route — register the override filter AT FILE LOAD so it
 *    is active before any Theme Settings read (wp_head, header CSS vars, header
 *    markup), then render only the header on template_redirect.
 * ========================================================================== */
if ( ! is_admin()
	&& isset( $_GET['upw_header_preview'] )
	&& ( empty( $_SERVER['REQUEST_METHOD'] ) || 'GET' === strtoupper( $_SERVER['REQUEST_METHOD'] ) )
) {
	// Defer the fw()-dependent wiring to `init`: at include time (after_setup_theme) fw()->theme is
	// not yet fully resolved, so the settings option name comes back empty. `init` runs well before
	// wp_head (where the header reads its settings), so the override filter is still in place in time.
	add_action( 'init', 'upw_header_preview_boot', 1 );
}

if ( ! function_exists( 'upw_header_preview_boot' ) ) :
function upw_header_preview_boot() {
	if ( ! isset( $_GET['upw_header_preview'] ) || ! function_exists( 'fw' ) ) {
		return;
	}
	$token  = sanitize_text_field( wp_unslash( $_GET['upw_header_preview'] ) );
	$option = upw_header_preview_settings_id();
	if ( $token === '' || $option === '' ) {
		return;
	}

	// Override the saved settings with the pending values for THIS request only.
	add_filter( 'option_' . $option, function ( $saved ) use ( $token ) {
		$pending = get_transient( 'upw_hdrprev_' . $token );
		if ( ! is_array( $pending ) || empty( $pending ) ) {
			return $saved;
		}
		$saved = is_array( $saved ) ? $saved : array();
		return upw_header_preview_merge( $saved, $pending );
	}, 99 );

	// Drop any value memoized before the filter was attached, so the merged value is used. Both layers
	// matter: FW_WP_Option memoizes the raw option, and FW_Db_Options_Model caches the merged-with-
	// defaults values in FW_Cache on first read (which can happen on after_setup_theme, before this
	// init:1 boot). Clearing both forces the next read to rebuild through the override filter. Safe:
	// this request renders nothing but the preview and exits.
	if ( class_exists( 'FW_WP_Option' ) ) {
		FW_WP_Option::flush_cache( $option );
	}
	if ( class_exists( 'FW_Cache' ) ) {
		FW_Cache::clear();
	}

	add_filter( 'show_admin_bar', '__return_false', 100 );
	add_action( 'template_redirect', 'upw_header_preview_render_route', 0 );
}
endif;

if ( ! function_exists( 'upw_header_preview_render_route' ) ) :
function upw_header_preview_render_route() {
	// Editors only — the token is unguessable and short-lived, but gate the render too.
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		status_header( 403 );
		exit;
	}
	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow', true );

	// Kill the admin bar outright: the filter can be too late once an editor is logged in, and its
	// `margin-top:32px` on <html> would offset the header in the frame.
	show_admin_bar( false );
	add_filter( 'show_admin_bar', '__return_false', 100 );
	remove_action( 'wp_head', '_admin_bar_bump_cb' );
	remove_action( 'wp_footer', 'wp_admin_bar_render', 1000 );

	?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<?php wp_head(); ?>
<style>
	/* Preview page chrome: let the header sit at the very top, neutral canvas below it. */
	html { margin-top: 0 !important; } /* defeat the admin-bar bump if its CSS still loads */
	#wpadminbar { display: none !important; }
	html, body { margin: 0; padding: 0; background: #ffffff; }
	body { min-height: 60vh; padding-bottom: 40vh; } /* headroom for sticky / overlay panels */
	/* A faint "page" hint so the chrome's edge is legible on white. Below the header; a short strip
	   above the footer. */
	.upw-hp-canvas { height: 46vh; background:
		linear-gradient( 180deg, rgba(0,0,0,0.015), rgba(0,0,0,0) 40% ),
		repeating-linear-gradient( 45deg, rgba(0,0,0,0.012) 0 10px, rgba(0,0,0,0) 10px 20px ); }
	.upw-hp-part-footer .upw-hp-canvas { height: 40px; }
</style>
</head>
<body <?php body_class( 'upw-header-preview-render upw-hp-part-' . sanitize_html_class( upw_header_preview_part() ) ); ?>>
<?php
	if ( 'footer' === upw_header_preview_part() ) {
		// A faint canvas ABOVE the footer so its top edge reads, then the real footer (the full
		// <footer id="colophon"> element, via the shared renderer footer.php uses).
		echo '<div class="upw-hp-canvas" aria-hidden="true"></div>';
		if ( function_exists( 'unysonplus_render_site_footer' ) ) {
			unysonplus_render_site_footer();
		} else {
			get_template_part( 'template-parts/footer', 'builder' );
		}
		echo "\n<!-- upw-hp: part=footer -->\n";
	} else {
		get_template_part( 'template-parts/header', 'builder' );
		// Debug marker (read by the preview test / support): the resolved mode + design the override produced.
		$dbg_mode = function_exists( 'unysonplus_get_active_header_render' ) ? unysonplus_get_active_header_render() : array();
		$dbg_des  = function_exists( 'unysonplus_header_layout_get' ) ? unysonplus_header_layout_get( 'header_design', '?' ) : '?';
		echo "\n<!-- upw-hp: part=header mode=" . esc_html( is_array( $dbg_mode ) && isset( $dbg_mode['mode'] ) ? $dbg_mode['mode'] : wp_json_encode( $dbg_mode ) ) . ' design=' . esc_html( is_scalar( $dbg_des ) ? $dbg_des : wp_json_encode( $dbg_des ) ) . " -->\n";
		echo '<div class="upw-hp-canvas" aria-hidden="true"></div>';
	}
?>
<?php wp_footer(); ?>
<script>
( function () {
	function report() {
		try {
			var isFooter = document.body.classList.contains( 'upw-hp-part-footer' );
			var h = isFooter ? document.getElementById( 'colophon' ) : document.querySelector( '.site-header' );
			var height;
			if ( isFooter && h ) {
				// From the top of the frame (incl. the short canvas above) to the footer's bottom.
				height = Math.ceil( h.getBoundingClientRect().bottom );
			} else {
				height = h ? Math.ceil( h.getBoundingClientRect().height ) + 120 : 0;
			}
			height = Math.min( Math.max( height, 64 ), 1400 );
			if ( window.parent && window.parent !== window ) {
				window.parent.postMessage( { upwHeaderPreview: 'height', height: height }, '*' );
			}
		} catch ( e ) {}
	}
	window.addEventListener( 'load', function () { report(); setTimeout( report, 350 ); } );
} )();
</script>
</body>
</html>
<?php
	exit;
}
endif;
