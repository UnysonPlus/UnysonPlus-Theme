<?php if ( ! defined( 'ABSPATH' ) ) die( 'Direct access forbidden.' );

if ( ! function_exists( 'unysonplus_footer_extra_bars' ) ) :
/**
 * Extra footer bars registered by child themes / extensions, rendered (and shown in
 * Theme Settings → Footer) BETWEEN Post-Footer and Copyright, in registration order.
 * Copyright always stays pinned last. Each bar reuses the standard footer columns
 * control (count + ratio + Auto Width + elements), so it has full parity with the
 * built-in bars; storage auto-keys off its prefix (`footer_x_<id>_columns`).
 *
 * Register via the `unysonplus_footer_extra_bars` filter:
 *   add_filter( 'unysonplus_footer_extra_bars', function ( $bars ) {
 *       $bars['row4'] = array( 'label' => 'Footer Row 4', 'max' => 6 );
 *       return $bars;
 *   } );
 *
 * @return array normalized map: id => [ 'label', 'max', 'prefix' ]
 */
function unysonplus_footer_extra_bars() {
	$bars = apply_filters( 'unysonplus_footer_extra_bars', array() );
	if ( ! is_array( $bars ) ) { return array(); }
	$reserved = array( 'pre', 'main', 'post', 'copyright', 'layout', 'pre_footer', 'main_footer', 'post_footer' );
	$out = array();
	foreach ( $bars as $id => $cfg ) {
		$id = sanitize_key( (string) $id );
		if ( '' === $id || in_array( $id, $reserved, true ) || isset( $out[ $id ] ) ) { continue; }
		$label = ( is_array( $cfg ) && ! empty( $cfg['label'] ) )
			? (string) $cfg['label']
			: ucwords( str_replace( array( '_', '-' ), ' ', $id ) );
		$max = ( is_array( $cfg ) && ! empty( $cfg['max'] ) ) ? max( 1, min( 8, (int) $cfg['max'] ) ) : 8;
		$out[ $id ] = array( 'label' => $label, 'max' => $max, 'prefix' => 'footer_x_' . $id );
	}
	return $out;
}
endif;

if ( ! function_exists( 'unysonplus_get_footer_col_classes' ) ) :
function unysonplus_get_footer_col_classes( $layout ) {
        $map = array(
                '1-col'         => array( 'fw-col-md-12' ),
                '2-equal'       => array( 'fw-col-md-6', 'fw-col-md-6' ),
                '2-1-3-2-3'     => array( 'fw-col-md-4', 'fw-col-md-8' ),
                '2-2-3-1-3'     => array( 'fw-col-md-8', 'fw-col-md-4' ),
                '2-1-4-3-4'     => array( 'fw-col-md-3', 'fw-col-md-9' ),
                '2-3-4-1-4'     => array( 'fw-col-md-9', 'fw-col-md-3' ),
                '3-equal'       => array( 'fw-col-md-4', 'fw-col-md-4', 'fw-col-md-4' ),
                '3-1-2-1-4-1-4' => array( 'fw-col-md-6', 'fw-col-md-3', 'fw-col-md-3' ),
                '3-1-4-1-4-1-2' => array( 'fw-col-md-3', 'fw-col-md-3', 'fw-col-md-6' ),
                '3-1-4-1-2-1-4' => array( 'fw-col-md-3', 'fw-col-md-6', 'fw-col-md-3' ),
                '3-5-2-5'       => array( 'fw-col-md-5', 'fw-col-md-2', 'fw-col-md-5' ),
                '3-5-3-4'       => array( 'fw-col-md-5', 'fw-col-md-3', 'fw-col-md-4' ),
                '4-equal'             => array( 'fw-col-md-3', 'fw-col-md-3', 'fw-col-md-3', 'fw-col-md-3' ),
                '4-1-3-1-6-1-4-1-4'  => array( 'fw-col-md-4', 'fw-col-md-2', 'fw-col-md-3', 'fw-col-md-3' ),
                '4-1-3-1-4-1-4-1-6'  => array( 'fw-col-md-4', 'fw-col-md-3', 'fw-col-md-3', 'fw-col-md-2' ),
                '4-1-3-1-3-1-6-1-6'  => array( 'fw-col-md-4', 'fw-col-md-4', 'fw-col-md-2', 'fw-col-md-2' ),
                '4-5-2-3-2-2'        => array( 'fw-col-md-5', 'fw-col-md-3', 'fw-col-md-2', 'fw-col-md-2' ),
                '4-2-2-3-5'          => array( 'fw-col-md-2', 'fw-col-md-2', 'fw-col-md-3', 'fw-col-md-5' ),
                '4-1-2-1-6-1-6-1-6'  => array( 'fw-col-md-6', 'fw-col-md-2', 'fw-col-md-2', 'fw-col-md-2' ),
                '4-1-6-1-6-1-6-1-2'  => array( 'fw-col-md-2', 'fw-col-md-2', 'fw-col-md-2', 'fw-col-md-6' ),
                '5-equal'                => array( 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-15' ),
                '5-1-3-1-6-1-6-1-6-1-6' => array( 'fw-col-md-4', 'fw-col-md-2', 'fw-col-md-2', 'fw-col-md-2', 'fw-col-md-2' ),
                '5-1-6-1-6-1-6-1-6-1-3' => array( 'fw-col-md-2', 'fw-col-md-2', 'fw-col-md-2', 'fw-col-md-2', 'fw-col-md-4' ),
                // UnysonPlus fifths (2/5..4/5 span the fifth grid): 2-col, 3-col and 4-col compositions of the 5-unit grid.
                'f5-2-1-1-1' => array( 'fw-col-12 fw-col-sm-25', 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-15' ),
                'f5-1-2-1-1' => array( 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-25', 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-15' ),
                'f5-1-1-2-1' => array( 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-25', 'fw-col-12 fw-col-sm-15' ),
                'f5-1-1-1-2' => array( 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-25' ),
                'f5-3-1-1'   => array( 'fw-col-12 fw-col-sm-35', 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-15' ),
                'f5-1-3-1'   => array( 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-35', 'fw-col-12 fw-col-sm-15' ),
                'f5-1-1-3'   => array( 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-35' ),
                'f5-2-2-1'   => array( 'fw-col-12 fw-col-sm-25', 'fw-col-12 fw-col-sm-25', 'fw-col-12 fw-col-sm-15' ),
                'f5-2-1-2'   => array( 'fw-col-12 fw-col-sm-25', 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-25' ),
                'f5-1-2-2'   => array( 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-25', 'fw-col-12 fw-col-sm-25' ),
                'f5-4-1'     => array( 'fw-col-12 fw-col-sm-45', 'fw-col-12 fw-col-sm-15' ),
                'f5-1-4'     => array( 'fw-col-12 fw-col-sm-15', 'fw-col-12 fw-col-sm-45' ),
                'f5-3-2'     => array( 'fw-col-12 fw-col-sm-35', 'fw-col-12 fw-col-sm-25' ),
                'f5-2-3'     => array( 'fw-col-12 fw-col-sm-25', 'fw-col-12 fw-col-sm-35' ),
        );
        return isset( $map[ $layout ] ) ? $map[ $layout ] : array( 'fw-col-md-12' );
}
endif;


if ( ! function_exists( 'unysonplus_footer_widths_to_grid' ) ) :
/**
 * Snap a list of column widths (percentages, any scale) to a grid and return the
 * matching column classes. Normally the page-builder 12-column grid (`fw-col-md-N`, each
 * 1..12, summing to 12). SPECIAL CASE: five EQUAL columns use the plugin's one-fifth
 * grid class (`fw-col-12 fw-col-sm-15`, 20% each) — five equal columns can't be
 * expressed on a 12-grid, and 1/5 is the only supported fifth width (no 2/5..4/5).
 *
 * @param array $widths one width per column
 * @param int   $count  expected column count (defensive fallback)
 * @return string[] e.g. array( 'fw-col-md-6', 'fw-col-md-3', 'fw-col-md-3' )
 */
function unysonplus_footer_widths_to_grid( $widths, $count ) {
        $count = max( 1, (int) $count );
        if ( ! is_array( $widths ) || count( $widths ) !== $count ) {
                $widths = array_fill( 0, $count, 100 / $count );
        }
        $sum = array_sum( $widths );
        if ( $sum <= 0 ) { $widths = array_fill( 0, $count, 100 / $count ); $sum = 100; }

        // Fifths: if every column width is a clean multiple of 20% (1/5..4/5) and they sum to
        // five fifths, use the UnysonPlus fifth grid (fw-col-sm-15/25/35/45) — the 12-grid can't
        // express fifths. Covers 5-equal (1/5x5) AND spanning layouts like 2/5 + 1/5 + 1/5 + 1/5.
        $fifth_units = array();
        $fifth_ok    = true;
        $fifth_total = 0;
        foreach ( $widths as $w ) {
                $pct = $w / $sum * 100;
                $u   = (int) round( $pct / 20 );
                if ( $u < 1 || $u > 4 || abs( $pct - $u * 20 ) > 3 ) { $fifth_ok = false; break; }
                $fifth_units[] = $u;
                $fifth_total  += $u;
        }
        if ( $fifth_ok && 5 === $fifth_total ) {
                $fifth_class = array( 1 => 'fw-col-12 fw-col-sm-15', 2 => 'fw-col-12 fw-col-sm-25', 3 => 'fw-col-12 fw-col-sm-35', 4 => 'fw-col-12 fw-col-sm-45' );
                $classes = array();
                foreach ( $fifth_units as $u ) { $classes[] = $fifth_class[ $u ]; }
                return $classes;
        }

        // Each width → nearest twelfth (at least 1), then reconcile the total to 12.
        $units = array();
        foreach ( $widths as $w ) { $units[] = max( 1, (int) round( $w / $sum * 12 ) ); }
        $total = array_sum( $units );
        $guard = 0;
        while ( $total !== 12 && $guard++ < 48 ) {
                $idx = 0; $best = -1;
                foreach ( $units as $i => $u ) { if ( $u > $best ) { $best = $u; $idx = $i; } } // largest column absorbs the diff
                if ( $total > 12 ) { if ( $units[ $idx ] > 1 ) { $units[ $idx ]--; $total--; } else { break; } }
                else { $units[ $idx ]++; $total++; }
        }

        $classes = array();
        foreach ( $units as $u ) { $classes[] = 'fw-col-md-' . max( 1, min( 12, $u ) ); }
        return $classes;
}
endif;


if ( ! function_exists( 'unysonplus_footer_resolve_tokens' ) ) :
/**
 * Resolve dynamic-content tokens inside footer text (copyright / Text element).
 *
 * The legacy proprietary {year} token is retired in favor of the unified
 * {{current_year}} Dynamic Content tag. Any old saved value is bridged to the
 * new token so existing footers keep working, then handed to the plugin's
 * resolver. If the Unyson+ plugin is inactive, {{current_year}} still degrades
 * to the current year so the footer is never left with a literal token.
 */
function unysonplus_footer_resolve_tokens( $text ) {
        if ( ! is_string( $text ) || '' === $text ) return $text;

        // Bridge the retired {year} token to the unified {{current_year}} tag.
        $text = str_replace( '{year}', '{{current_year}}', $text );

        if ( function_exists( 'fw_dynamic_content' ) ) {
                return fw_dynamic_content()->resolve( $text );
        }

        // Plugin inactive — resolve a small set of common tokens standalone so the
        // footer never shows a literal {{token}}. These IDs MUST match the plugin's
        // Dynamic Content tag ids (framework/includes/dynamic-content/tags/core.php)
        // so the SAME token works whether the plugin is active (full engine, many
        // more tags) or not (this fallback).
        return strtr( $text, array(
                '{{current_year}}'   => date_i18n( 'Y' ),
                '{{copyright_year}}' => date_i18n( 'Y' ),
                '{{site_name}}'      => get_bloginfo( 'name' ),
                '{{site_tagline}}'   => get_bloginfo( 'description' ),
        ) );
}
endif;


if ( ! function_exists( 'unysonplus_render_footer_element' ) ) :
function unysonplus_render_footer_element( $element, $feat = '' ) {
        if ( empty( $element['element_type']['element'] ) ) return;

        $type     = $element['element_type']['element'];
        $settings = ! empty( $element['element_type'][ $type ] ) ? $element['element_type'][ $type ] : array();

        switch ( $type ) {
                case 'logo':
                        unysonplus_logo();
                        break;

                case 'footer_logo':
                        unysonplus_render_footer_logo( $settings );
                        break;

                case 'primary_menu':
                        unysonplus_nav_menu( 'primary' );
                        break;

                case 'secondary_menu':
                        unysonplus_nav_menu( 'secondary' );
                        break;

                case 'heading':
                        unysonplus_render_heading_element( $settings, $feat );
                        break;

                case 'list_item':
                        unysonplus_render_list_item_element( $settings );
                        break;

                case 'link': // legacy — superseded by list_item; still rendered for older saved footers.
                        unysonplus_render_link_element( $settings );
                        break;

                case 'menu':
                        unysonplus_render_menu( $settings );
                        break;

                case 'menu_area':
                        unysonplus_render_menu_area( $settings );
                        break;

                case 'footer_menu':
                        unysonplus_render_footer_menu();
                        break;

                case 'cta_button':
                        unysonplus_render_cta_button( $settings );
                        break;

                case 'phone':
                        unysonplus_render_phone( $settings );
                        break;

                case 'icon_text':
                        unysonplus_render_icon_text( $settings );
                        break;

                case 'search':
                        unysonplus_render_search();
                        break;

                case 'social_icons':
                        unysonplus_render_social_icons();
                        break;

                case 'newsletter':
                        unysonplus_render_newsletter_element( $settings );
                        break;

                case 'custom_html':
                        unysonplus_render_custom_html( $settings );
                        break;

                case 'text':
                        unysonplus_render_text_element( $settings, $feat );
                        break;

                case 'widget_area':
                        unysonplus_render_widget_area( $settings );
                        break;

                case 'copyright_text':
                        unysonplus_render_copyright_text( $settings );
                        break;

                case 'back_to_top':
                        unysonplus_render_back_to_top( $settings );
                        break;

                case 'builder_section':
                        if ( function_exists( 'unysonplus_render_builder_section' ) ) {
                                unysonplus_render_builder_section( $settings );
                        }
                        break;

                case 'snippet':
                        if ( function_exists( 'unysonplus_render_hf_snippet' ) ) {
                                unysonplus_render_hf_snippet( $settings );
                        }
                        break;

                default:
                        // Addon-registered element types (see the unysonplus_hf_elements filter).
                        do_action( 'unysonplus_render_hf_element_' . $type, $settings, $element, 'footer' );
                        do_action( 'unysonplus_render_hf_element', $type, $settings, $element, 'footer' );
                        break;
        }
}
endif;


if ( ! function_exists( 'unysonplus_render_newsletter_element' ) ) :
/**
 * Render the Newsletter header/footer element — a working AJAX email-signup form (the `newsletter`
 * shortcode). Maps the element's fields onto the shortcode's inline attributes and renders it INLINE
 * (heading + email field + button), the shape a footer "Stay Connected" band uses. The form notifies
 * the admin via wp_mail out of the box and exposes the `fw_newsletter_subscribe` hook for ESP
 * integrations — no extra plugin needed. Degrades to nothing when the shortcode isn't available.
 *
 * @param array $settings The element's saved field values.
 */
function unysonplus_render_newsletter_element( $settings ) {
        if ( ! shortcode_exists( 'newsletter' ) ) { return; }
        $settings = is_array( $settings ) ? $settings : array();
        $g = function ( $k, $d = '' ) use ( $settings ) {
                return ( isset( $settings[ $k ] ) && $settings[ $k ] !== '' ) ? (string) $settings[ $k ] : $d;
        };
        $atts = array(
                'design'            => 'inline',
                'title'             => $g( 'newsletter_title' ),
                'description'       => $g( 'newsletter_desc' ),
                'email_placeholder' => $g( 'newsletter_email_ph', __( 'Your email', 'unysonplus' ) ),
                'button_label'      => $g( 'newsletter_button', __( 'Subscribe', 'unysonplus' ) ),
                'success_message'   => $g( 'newsletter_success' ),
                'list_id'           => $g( 'newsletter_list_id' ),
        );
        $sc = '[newsletter';
        foreach ( $atts as $k => $v ) {
                if ( $v !== '' ) { $sc .= ' ' . $k . '="' . esc_attr( $v ) . '"'; }
        }
        $sc .= ']';
        echo do_shortcode( $sc );
}
endif;


if ( ! function_exists( 'unysonplus_copyright_auto_align_class' ) ) :
/**
 * Default text-alignment for a copyright-bar column, by position — mirrors the header's
 * left/center/right slots so a copyright row "just works" without a per-column control:
 *   1 column   → centered            (the overwhelming default © line)
 *   2 columns  → left | right        (classic "© left · links right"; blank col 2 = left-only)
 *   3+ columns → left | center… | right
 * Returns a Bootstrap text-align utility class (or '' for the default-left first column).
 * An explicit text-* on an element's own CSS Class is deeper in the DOM and still wins,
 * so this is only the default. Only the copyright bar uses it; widget columns stay left.
 *
 * @param int $index 1-based column position.
 * @param int $count total columns in the row.
 * @return string '' | 'text-center' | 'text-end'
 */
function unysonplus_copyright_auto_align_class( $index, $count ) {
	$count = max( 1, (int) $count );
	$index = max( 1, (int) $index );
	if ( $count <= 1 ) {
		return 'text-center';
	}
	if ( $index >= $count ) {
		return 'text-end';   // last column → right
	}
	if ( 1 === $index ) {
		return '';           // first column → left (Bootstrap default)
	}
	return 'text-center';    // any middle column → center
}
endif;

if ( ! function_exists( 'unysonplus_render_footer_column' ) ) :
function unysonplus_render_footer_column( $column_data, $col_class ) {
        if ( empty( $column_data ) || ! is_array( $column_data ) ) return;

        if ( isset( $column_data['elements'] ) ) {
                $column_data = $column_data['elements'];
        }

        if ( empty( $column_data ) ) return;

        // Let addons inject / reorder footer elements at render time (optional).
        $column_data = apply_filters( 'unysonplus_hf_column_elements', $column_data, 'footer', '' );
        if ( empty( $column_data ) || ! is_array( $column_data ) ) return;

        // Entrance Animation (Footer → Layout): each rendered column takes the next stagger step.
        static $fcol_i = 0;
        $fanim = function_exists( 'unysonplus_footer_entrance_attr' ) ? unysonplus_footer_entrance_attr( $fcol_i ) : array();
        if ( $fanim ) {
                $fcol_i++;
                $fanim['class'] = trim( $col_class . ' ' . ( isset( $fanim['class'] ) ? $fanim['class'] : '' ) );
                echo '<div ' . ( function_exists( 'fw_attr_to_html' ) ? fw_attr_to_html( $fanim ) : 'class="' . esc_attr( $fanim['class'] ) . '"' ) . '>'; // phpcs:ignore — fw_attr_to_html escapes
        } else {
                echo '<div class="' . esc_attr( $col_class ) . '">';
        }
        echo '<div class="footer-column">';

        // Auto-group a RUN of 2+ consecutive LISTABLE elements (List Item, or the legacy Link / Icon Text)
        // into ONE semantic <ul><li> list — a menu / contact / info column reads as a real list, not a stack
        // of loose divs. A lone listable element stays standalone. This runs at RENDER, so the elements stay
        // individually editable in the builder. Pre-pass tags each listable element with its run length.
        $listable = array( 'list_item' => 1, 'link' => 1, 'icon_text' => 1 );
        $column_data = array_values( $column_data );
        $count = count( $column_data );
        $run_len = array();
        for ( $i = 0; $i < $count; ) {
                $t = ! empty( $column_data[ $i ]['element_type']['element'] ) ? $column_data[ $i ]['element_type']['element'] : '';
                if ( isset( $listable[ $t ] ) ) {
                        $j = $i;
                        while ( $j < $count && isset( $listable[ ! empty( $column_data[ $j ]['element_type']['element'] ) ? $column_data[ $j ]['element_type']['element'] : '' ] ) ) { $j++; }
                        for ( $k = $i; $k < $j; $k++ ) { $run_len[ $k ] = $j - $i; }
                        $i = $j;
                } else { $i++; }
        }

        // INLINE RUNS — an element flagged `inline_with_previous` sits on the SAME ROW as the element above,
        // and consecutive flagged elements extend that row. The source shape this exists for is the common
        // centred footer: a nav row whose links and social icons share one line. Expressed as a RELATIONSHIP
        // rather than a per-element `inline` attribute, which cannot say inline with WHAT: with two flagged
        // neighbours there is no way to tell whether they join each other or each start a row.
        // Note a run is computed over RENDERED BLOCKS, so a <ul> of grouped list items counts as one member.
        $inline_open = array(); $inline_close = array();
        $is_inline = function ( $el ) { return isset( $el['inline_with_previous'] ) && 'yes' === (string) $el['inline_with_previous']; };
        // The run must open at the start of the RENDERED BLOCK, not at the flagged element's immediate
        // neighbour: consecutive list items render as ONE <ul>, so opening the row beside the last <li>
        // would put the wrapper inside the list. Walk back to the first element of that <ul> run.
        $block_start = function ( $i ) use ( $column_data, $listable ) {
                $t = ! empty( $column_data[ $i ]['element_type']['element'] ) ? $column_data[ $i ]['element_type']['element'] : '';
                if ( ! isset( $listable[ $t ] ) ) { return $i; }
                while ( $i > 0 ) {
                        $pt = ! empty( $column_data[ $i - 1 ]['element_type']['element'] ) ? $column_data[ $i - 1 ]['element_type']['element'] : '';
                        if ( ! isset( $listable[ $pt ] ) ) { break; }
                        $i--;
                }
                return $i;
        };
        for ( $i = 0; $i < $count; ) {
                $j = $i + 1;
                while ( $j < $count && $is_inline( $column_data[ $j ] ) ) { $j++; }
                if ( $j - $i >= 2 ) {
                        $inline_open[ $block_start( $i ) ] = true;
                        $inline_close[ $j - 1 ] = true;
                        $i = $j;
                } else { $i++; }
        }
        $open_list = false;
        foreach ( $column_data as $idx => $element ) {
                if ( ! empty( $inline_open[ $idx ] ) ) { echo '<div class="hf-inline-run">'; }
                if ( empty( $element['element_type']['element'] ) ) continue;
                $type = $element['element_type']['element'];

                // Per-element CSS Class (addable-popup field) — sanitized tokens on the wrapper.
                $extra_class = '';
                if ( ! empty( $element['element_css_class'] ) ) {
                        $safe = array();
                        foreach ( preg_split( '/\s+/', trim( (string) $element['element_css_class'] ) ) as $cls ) {
                                $cls = sanitize_html_class( $cls );
                                if ( $cls !== '' ) { $safe[] = $cls; }
                        }
                        if ( $safe ) { $extra_class = ' ' . implode( ' ', $safe ); }
                }
                $vis = function_exists( 'unysonplus_element_visibility_classes' ) ? unysonplus_element_visibility_classes( $element ) : '';

                // $feat = the element's FEATURE classes (per-element visibility + custom CSS class),
                // to ride on the element's own tag instead of a wrapper. `footer-element` is only added
                // when there IS a hide-* class, because visibility CSS is `.footer-element.hide-*`.
                $feat = ( $vis !== '' ? ' footer-element' . $vis : '' ) . $extra_class;

                // Types that render a single semantic tag take $feat directly — no wrapper <div> (clean DOM).
                $self_wrapped = ( $type === 'heading' || $type === 'text' );

                $grouped = ( isset( $listable[ $type ] ) && isset( $run_len[ $idx ] ) && $run_len[ $idx ] >= 2 );
                if ( $grouped ) {
                        if ( ! $open_list ) { echo '<ul class="footer-links footer-links-list">'; $open_list = true; }
                        // Bare <li> — the redundant footer-element--list_item classes are dropped; $feat
                        // (visibility/custom) appears only when actually set.
                        $li_cls = trim( $feat );
                        echo '<li' . ( $li_cls !== '' ? ' class="' . esc_attr( $li_cls ) . '"' : '' ) . '>';
                        unysonplus_render_footer_element( $element );
                        echo '</li>';
                        // Close the <ul> at the end of the run (runs are maximal, so the next element isn't listable).
                        $next_type = ( isset( $column_data[ $idx + 1 ]['element_type']['element'] ) ) ? $column_data[ $idx + 1 ]['element_type']['element'] : '';
                        if ( ! isset( $listable[ $next_type ] ) ) { echo '</ul>'; $open_list = false; }
                } else {
                        if ( $open_list ) { echo '</ul>'; $open_list = false; }
                        if ( $self_wrapped ) {
                                // Heading / Text render their own tag with $feat — no wrapper div.
                                unysonplus_render_footer_element( $element, $feat );
                        } else {
                                echo '<div class="footer-element footer-element--' . esc_attr( $type ) . esc_attr( $vis ) . esc_attr( $extra_class ) . '">';
                                unysonplus_render_footer_element( $element );
                                echo '</div>';
                        }
                }
                // Close the inline row last, so a <ul> the run holds is already closed inside it.
                if ( ! empty( $inline_close[ $idx ] ) ) {
                        if ( $open_list ) { echo '</ul>'; $open_list = false; }
                        echo '</div>';
                }
        }
        if ( $open_list ) { echo '</ul>'; }
        echo '</div>';
        echo '</div>';
}
endif;


if ( ! function_exists( 'unysonplus_extract_footer_columns_data' ) ) :
/**
 * Resolve a footer section's columns to { col_count, classes (fw-col-md-N), columns }.
 * Shape (multi-picker): { count, '<n>':{ <prefix>_split:[{w,name}..], <prefix>_col_i } }.
 * The count select gives the column count; the Split-Slider's segment widths snap to
 * the page-builder 12-grid (→ fw-col-md-N). Falls back to a footer saved before the slider
 * (the old <prefix>_layout ratio picker) and to equal columns when neither is set.
 */
function unysonplus_extract_footer_columns_data( $section_data, $prefix ) {
        $columns_data = ! empty( $section_data[ $prefix . '_columns' ] ) ? $section_data[ $prefix . '_columns' ] : array();

        if ( empty( $columns_data ) || ! is_array( $columns_data ) ) {
                return array( 'col_count' => 0, 'classes' => array(), 'columns' => array() );
        }

        $count  = ! empty( $columns_data['count'] ) ? max( 1, (int) $columns_data['count'] ) : 1;
        $choice = ! empty( $columns_data[ (string) $count ] ) ? $columns_data[ (string) $count ]
                : ( ! empty( $columns_data[ $count ] ) ? $columns_data[ $count ] : array() );

        // Column widths → grid classes. A FIFTH composition (image-picker `f5-*` key) wins over
        // everything — the split-slider snaps to twelfths and can't carry fifths; its part-count
        // also sets the real column count (e.g. `f5-2-1-1-1` = 4 columns). Otherwise: the
        // Split-Slider ratio, then the legacy ratio image-picker, then equal columns.
        $layout_key = ! empty( $choice[ $prefix . '_layout' ] ) ? (string) $choice[ $prefix . '_layout' ] : '';
        $is_fifth   = ( strpos( $layout_key, 'f5-' ) === 0 );
        $segments   = isset( $choice[ $prefix . '_split' ] ) ? $choice[ $prefix . '_split' ] : null;
        if ( is_string( $segments ) ) {
                $decoded  = json_decode( $segments, true );
                $segments = is_array( $decoded ) ? $decoded : null;
        }
        // Auto Width mode wins over any ratio: columns are content-sized (footer-col--auto)
        // and the row becomes a flex layout distributed by $justify — the thing the 12-grid
        // snap can't express (see unysonplus_render_footer_section → footer-row--auto).
        $auto_raw = isset( $choice[ $prefix . '_auto' ] ) ? $choice[ $prefix . '_auto' ] : 'no';
        $auto     = ( 'yes' === $auto_raw || true === $auto_raw || 1 === $auto_raw || '1' === $auto_raw );
        $justify  = isset( $choice[ $prefix . '_justify' ] ) ? (string) $choice[ $prefix . '_justify' ] : 'between';
        // 7 and 8 columns are ALWAYS auto-width: the 12-grid can't express sevenths/eighths,
        // so these counts render as a content-sized flex row (matching the option UI, which
        // offers no ratio control for them).
        if ( $count >= 7 ) {
                $auto = true;
        }
        if ( $count > 1 && $auto ) {
                $classes = array_fill( 0, $count, 'footer-col--auto' );
        } elseif ( $count > 1 && $is_fifth ) {
                $classes = unysonplus_get_footer_col_classes( $layout_key );
                $count   = count( $classes ); // a spanning composition renders fewer physical columns
        } elseif ( $count > 1 && is_array( $segments ) && $segments ) {
                $widths = array();
                foreach ( $segments as $seg ) {
                        $widths[] = is_array( $seg ) ? max( 0, (float) ( isset( $seg['w'] ) ? $seg['w'] : 0 ) ) : max( 0, (float) $seg );
                }
                $classes = unysonplus_footer_widths_to_grid( $widths, $count );
        } elseif ( $count > 1 && $layout_key !== '' ) {
                $classes = unysonplus_get_footer_col_classes( $layout_key ); // legacy ratio
        } else {
                $classes = unysonplus_footer_widths_to_grid( array_fill( 0, $count, 100 / $count ), $count );
        }

        // Defensive: the resolved classes MUST match the column count. An unknown / legacy /
        // mismatched layout key returns a single 'fw-col-md-12' (see unysonplus_get_footer_col_classes),
        // which would leave the remaining columns class-less and silently break the grid. When the
        // count doesn't line up, fall back to equal columns so the grid always renders.
        if ( ! is_array( $classes ) || count( $classes ) !== $count ) {
                $classes = unysonplus_footer_widths_to_grid( array_fill( 0, $count, 100 / $count ), $count );
        }

        $columns = array();
        for ( $i = 1; $i <= $count; $i++ ) {
                $col_key       = $prefix . '_col_' . $i;
                $columns[ $i ] = ! empty( $choice[ $col_key ] ) ? $choice[ $col_key ] : array();
        }

        // COLUMN ALIGNMENT (row-level option) → a text-* class on every column of this row. It must sit on
        // the COLUMN, not on the elements: centring an inline run needs the class on an ancestor, and an
        // element's own class lands inside the run where it cannot reach it.
        $align = isset( $choice[ $prefix . '_align' ] ) ? (string) $choice[ $prefix . '_align' ] : 'inherit';
        $align_cls = ( 'center' === $align ) ? ' text-center' : ( ( 'right' === $align ) ? ' text-end' : ( ( 'left' === $align ) ? ' text-start' : '' ) );


        return array( 'col_count' => $count, 'classes' => $classes, 'columns' => $columns, 'auto' => ! empty( $auto ), 'justify' => $justify, 'align_cls' => trim( $align_cls ) );
}
endif;


if ( ! function_exists( 'unysonplus_footer_grid_template' ) ) :
/**
 * Footer column classes → a CSS Grid `grid-template-columns` value in fr units. `fw-col-md-N`
 * (twelfths) → N fr; the fifth codes `fw-col-sm-15/25/35/45` → 1..4 fr. A layout uses a single base
 * (all twelfths OR all fifths), so the fr ratios stay proportionally correct. This is the modern
 * replacement for the footer's Bootstrap 12-grid — native CSS Grid, and it expresses fifths /
 * sevenths / eighths the 12-grid could not.
 */
function unysonplus_footer_grid_template( $classes ) {
        $fr = array();
        foreach ( (array) $classes as $cls ) {
                $u = 1;
                if ( preg_match( '/fw-col-(?:xs|sm|md|lg|xl)-(\d+)/', (string) $cls, $m ) ) {
                        $n = (int) $m[1];
                        $u = in_array( $n, array( 15, 25, 35, 45 ), true ) ? intdiv( $n, 10 ) : max( 1, $n );
                }
                $fr[] = $u . 'fr';
        }
        return $fr ? implode( ' ', $fr ) : '1fr';
}
endif;


if ( ! function_exists( 'unysonplus_render_footer_section' ) ) :
function unysonplus_render_footer_section( $section_data, $prefix, $section_class = '' ) {
        $extracted   = unysonplus_extract_footer_columns_data( $section_data, $prefix );
        $col_count   = $extracted['col_count'];
        $columns     = $extracted['columns'];
        $col_classes = isset( $extracted['classes'] ) ? $extracted['classes'] : array();
        $col_align_cls = isset( $extracted['align_cls'] ) ? (string) $extracted['align_cls'] : ''; // the row's Column Alignment option

        // Row layout. Auto Width → flex row distributed by the chosen justify. Otherwise a MODERN
        // CSS Grid row: the column ratios become fr tracks (`--fcols`), replacing the Bootstrap
        // fw-row + fw-col-* 12-grid — which also expresses fifths / sevenths / eighths natively.
        $is_auto   = ! empty( $extracted['auto'] );
        $row_class = 'footer-row';
        $row_style = '';
        if ( $is_auto ) {
                $row_class = 'fw-row footer-row footer-row--auto';
                $jmap = array( 'between' => 'space-between', 'around' => 'space-around', 'center' => 'center', 'start' => 'flex-start', 'end' => 'flex-end' );
                $jkey = isset( $extracted['justify'] ) ? (string) $extracted['justify'] : 'between';
                $row_style = ' style="--fa-justify:' . esc_attr( isset( $jmap[ $jkey ] ) ? $jmap[ $jkey ] : 'space-between' ) . '"';
                // 7-8 columns: EQUAL-width flex (brand column wider) — a many-column footer reads as an even
                // grid (the source's `grid-cols-8` with a `col-span-2` brand), NOT content-sized columns that
                // wrap unevenly and get flung to the row edges by space-between.
                if ( $col_count >= 7 ) { $row_class .= ' footer-row--equal'; }
        } else {
                $row_class = 'footer-row footer-row--grid';
                $row_style = ' style="--fcols:' . esc_attr( unysonplus_footer_grid_template( $col_classes ) ) . '"';
        }

        $has_content = false;
        foreach ( $columns as $col_data ) {
                if ( ! empty( $col_data ) && is_array( $col_data ) ) {
                        $has_content = true;
                        break;
                }
        }
        if ( ! $has_content ) return;

        // Visual styling (bg / typography / link / borders) is compiled into the
        // generated CSS file (inc/includes/hf-custom-css.php), scoped to
        // .footer-section--{prefix}. Only container + css-class + padding are
        // class-based here — no inline element styles or overlay element.
        $custom_styling = ! empty( $section_data[ $prefix . '_custom_styling' ] ) ? $section_data[ $prefix . '_custom_styling' ] : array();
        $attr = function_exists( 'unysonplus_hf_section_render_attrs' )
                ? unysonplus_hf_section_render_attrs( $custom_styling, $prefix, 'container' )
                : array( 'container' => 'container', 'class' => '' );

        $classes = array( 'footer-section', 'footer-section--' . str_replace( '_', '-', $prefix ) );
        if ( ! empty( $section_class ) ) $classes[] = $section_class;
        // Column Alignment (Custom Styling → Layout): middle / bottom → a row modifier; top is the default.
        $valign = isset( $custom_styling['yes'][ $prefix . '_valign' ] ) ? (string) $custom_styling['yes'][ $prefix . '_valign' ] : '';
        if ( ! empty( $custom_styling['enabled'] ) && 'yes' === $custom_styling['enabled'] && in_array( $valign, array( 'center', 'end' ), true ) ) {
                $row_class .= ' footer-row--valign-' . $valign;
        }
        ?>
        <div class="<?php echo esc_attr( implode( ' ', $classes ) ) . $attr['class']; // phpcs:ignore — $attr['class'] is pre-escaped ?>">
                <div class="<?php echo esc_attr( unysonplus_fw_container_class( $attr['container'] ) ); ?> footer-section__inner">
                        <div class="<?php echo esc_attr( $row_class ); ?>"<?php echo $row_style; // phpcs:ignore — pre-escaped above ?>>
                                <?php
                                for ( $i = 1; $i <= $col_count; $i++ ) {
                                        $col_data  = isset( $columns[ $i ] ) ? $columns[ $i ] : array();
                                        // Grid mode: plain grid items (tracks come from --fcols); auto mode keeps its flex class.
                                        $col_class = $is_auto
                                                ? ( isset( $col_classes[ $i - 1 ] ) ? $col_classes[ $i - 1 ] : 'footer-col--auto' )
                                                : 'footer-col';
                                        // Copyright bar: auto-align columns like the header's left/center/right
                                        // slots — 1 col = centered, 2 cols = left|right, 3+ = left|center…|right.
                                        // A text-align on an element's own CSS Class (deeper in the DOM) still
                                        // wins, so this is only the default. Other footer rows (widget columns)
                                        // keep their natural left alignment.
                                        if ( 'copyright' === $prefix && function_exists( 'unysonplus_copyright_auto_align_class' ) ) {
                                                $align = unysonplus_copyright_auto_align_class( $i, $col_count );
                                                if ( '' !== $align ) { $col_class .= ' ' . $align; }
                                        }
                                        // The row's own Column Alignment option wins over the auto default. It has to land
                                        // on the COLUMN: centring an inline run needs the class on an ancestor, and an
                                        // element's own CSS class sits inside the run where it cannot reach it.
                                        if ( ! empty( $col_align_cls ) ) {
                                                $col_class = trim( preg_replace( '/\btext-(center|end|start)\b/', '', $col_class ) ) . ' ' . $col_align_cls;
                                        }
                                        unysonplus_render_footer_column( $col_data, $col_class );
                                }
                                ?>
                        </div>
                </div>
        </div>
        <?php
}
endif;


if ( ! function_exists( 'unysonplus_render_footer_logo' ) ) :
function unysonplus_render_footer_logo( $settings ) {
        // Re-resolve from the attachment id on THIS site (never trust the stored
        // localhost URL) so a cloned / deployed site can't 404 - falls back to
        // the text logo when the attachment isn't present here.
        $image = function_exists( 'unysonplus_upload_option_src' )
                ? unysonplus_upload_option_src( isset( $settings['footer_logo_image'] ) ? $settings['footer_logo_image'] : array() )
                : ( ! empty( $settings['footer_logo_image']['url'] ) ? $settings['footer_logo_image']['url'] : '' );
        $max_width = function_exists( 'unysonplus_css_length' )
                ? unysonplus_css_length( ! empty( $settings['footer_logo_width'] ) ? $settings['footer_logo_width'] : '' )
                : '';
        if ( $max_width === '' ) { $max_width = '12.5rem'; }

        if ( empty( $image ) ) {
                unysonplus_logo();
                return;
        }

        // max-width is emitted to the generated CSS file via a per-instance hash
        // class (see inc/includes/hf-custom-css.php) — no inline style here.
        $logo_class = 'footer-logo-img';
        if ( function_exists( 'unysonplus_footer_logo_class' ) ) {
                $w = unysonplus_footer_logo_class( $max_width );
                if ( $w !== '' ) { $logo_class .= ' ' . $w; }
        }
        $show_title = ! empty( $settings['footer_logo_show_title'] ) && 'yes' === $settings['footer_logo_show_title'];
		$title_text = ! empty( $settings['footer_logo_title'] ) ? $settings['footer_logo_title'] : get_bloginfo( 'name' );
		echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="footer-logo-link' . ( $show_title ? ' footer-logo-link--lockup' : '' ) . '">';
        // Explicit width/height (resolved from the file, incl. SVG) so the logo box is
        // reserved before load — no CLS. CSS (footer-logo max-width) still sizes it.
        $logo_img = '<img src="' . unysonplus_esc_image_src( $image ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="' . esc_attr( $logo_class ) . '">';
        if ( function_exists( 'unysonplus_img_add_dimensions' ) ) { $logo_img = unysonplus_img_add_dimensions( $logo_img ); }
        echo $logo_img;
        if ( $show_title ) { echo '<span class="footer-logo-title">' . esc_html( $title_text ) . '</span>'; }
        echo '</a>';
}
endif;


if ( ! function_exists( 'unysonplus_render_footer_menu' ) ) :
function unysonplus_render_footer_menu() {
        if ( ! has_nav_menu( 'footer' ) ) return;

        wp_nav_menu( array(
                'theme_location' => 'footer',
                'menu_class'     => 'footer-menu list-unstyled',
                'container'      => 'nav',
                'container_class' => 'footer-menu-nav',
                'depth'          => 1,
                'item_spacing'   => 'discard',
        ) );
}
endif;


if ( ! function_exists( 'unysonplus_render_copyright_text' ) ) :
function unysonplus_render_copyright_text( $settings ) {
        // Defensive fallback — if copyright_content is empty (user cleared it,
        // or the stored element-list never persisted it), use a sensible
        // default so the footer is never silently blank.
        $text = ! empty( $settings['copyright_content'] )
                ? $settings['copyright_content']
                : sprintf( '&copy; {{current_year}} %s. All rights reserved.', get_bloginfo( 'name' ) );

        $text = unysonplus_footer_resolve_tokens( $text );
        echo '<div class="footer-copyright-text">' . do_shortcode( wp_kses_post( $text ) ) . '</div>';
}
endif;


if ( ! function_exists( 'unysonplus_render_back_to_top' ) ) :
function unysonplus_render_back_to_top( $settings ) {
        $text  = ! empty( $settings['back_to_top_text'] ) ? $settings['back_to_top_text'] : '';
        $label = ( $text !== '' ) ? $text : __( 'Back to top', 'unysonplus' );
        echo '<a href="#top" class="footer-back-to-top" aria-label="' . esc_attr( $label ) . '">';
        echo '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708l6-6z"/></svg>';
        if ( ! empty( $text ) ) {
                echo ' <span>' . esc_html( $text ) . '</span>';
        }
        echo '</a>';
}
endif;


if ( ! function_exists( 'unysonplus_render_widget_area' ) ) :
function unysonplus_render_widget_area( $settings ) {
        $sidebar_id = ! empty( $settings['sidebar_id'] ) ? $settings['sidebar_id'] : '';
        if ( empty( $sidebar_id ) ) return;

        if ( is_active_sidebar( $sidebar_id ) ) {
                echo '<div class="footer-widget-area">';
                dynamic_sidebar( $sidebar_id );
                echo '</div>';
        }
}
endif;


if ( ! function_exists( 'unysonplus_render_text_element' ) ) :
function unysonplus_render_text_element( $settings, $feat = '' ) {
        $content = ! empty( $settings['text_content'] ) ? $settings['text_content'] : '';
        if ( empty( $content ) ) return;
        $content = unysonplus_footer_resolve_tokens( $content );

        // Single div — the element's visibility/custom classes ($feat) ride on it, so the old
        // outer `footer-element--text` wrapper div is gone (clean DOM).
        $inner = do_shortcode( wpautop( wp_kses_post( $content ) ) );
        // Give any editor-inserted images explicit width/height (no CLS).
        if ( function_exists( 'unysonplus_img_add_dimensions' ) ) { $inner = unysonplus_img_add_dimensions( $inner ); }
        echo '<div class="builder-text-element' . esc_attr( $feat ) . '">' . $inner . '</div>';
}
endif;


if ( ! function_exists( 'unysonplus_render_menu' ) ) :
function unysonplus_render_menu( $settings ) {
        $menu_id = ! empty( $settings['menu_id'] ) ? $settings['menu_id'] : '';
        if ( empty( $menu_id ) ) return;

        $menu = wp_get_nav_menu_object( $menu_id );
        if ( ! $menu ) return;

        wp_nav_menu( array(
                'menu'            => $menu_id,
                'depth'           => 2,
                'container'       => 'nav',
                'container_class' => 'builder-menu',
                'menu_class'      => 'builder-menu-list list-unstyled',
                'item_spacing'    => 'discard',
        ) );
}
endif;


if ( ! function_exists( 'unysonplus_render_heading_element' ) ) :
/**
 * Heading element — a single heading (text + level h2–h6). Titles a footer/header column,
 * typically above a stack of Link elements. Reuses the `.footer-links-title` class so it
 * inherits the heading styling footer columns already have; the tag is user-chosen (h1 is
 * excluded — reserved for the page title).
 */
function unysonplus_render_heading_element( $settings, $feat = '' ) {
	$text = ! empty( $settings['heading_text'] ) ? trim( (string) $settings['heading_text'] ) : '';
	if ( $text === '' ) { return; }
	$level = ! empty( $settings['heading_level'] ) ? (string) $settings['heading_level'] : 'h3';
	if ( ! in_array( $level, array( 'h2', 'h3', 'h4', 'h5', 'h6' ), true ) ) { $level = 'h3'; }
	// $feat carries the element's visibility (`footer-element hide-*`) + custom class, applied
	// directly on the heading tag so no extra wrapper <div> is needed (clean DOM).
	// The optional leading mark (Heading Icon). Rendered through the same helper the Icon + Text element
	// uses, so an inline SVG, a library glyph and a font class all work. Decorative: it is hidden from
	// assistive tech and the heading keeps its own text as the accessible name.
	$icon = '';
	if ( ! empty( $settings['heading_icon'] ) && function_exists( 'unysonplus_hf_toggle_icon_svg' ) ) {
		$icon = (string) unysonplus_hf_toggle_icon_svg( $settings['heading_icon'], 'hf-heading__icon' );
	}
	if ( '' === $icon && ! empty( $settings['heading_icon']['icon-class'] ) ) {
		$icon = '<i class="' . esc_attr( (string) $settings['heading_icon']['icon-class'] ) . ' hf-heading__icon" aria-hidden="true"></i>';
	}
	$cls = 'footer-links-title hf-heading' . ( '' !== $icon ? ' hf-heading--has-icon' : '' ) . $feat;
	echo '<' . $level . ' class="' . esc_attr( $cls ) . '">'
		. ( '' !== $icon ? '<span class="hf-heading__icon-wrap" aria-hidden="true">' . $icon . '</span>' : '' )
		. esc_html( unysonplus_footer_resolve_tokens( $text ) ) . '</' . $level . '>';
}
endif;


if ( ! function_exists( 'unysonplus_render_link_element' ) ) :
/**
 * Link element — a SINGLE inline link (label + URL + open-in target), rendered as one
 * `<a class="footer-link">`. Stack several (optionally under a Heading element) to build a
 * link column; each element sits in its own wrapper, so the column's flow stacks them. New
 * tab adds rel="noopener noreferrer". Replaces the old compound "Links" element.
 */
function unysonplus_render_link_element( $settings ) {
	$label = ! empty( $settings['link_label'] ) ? trim( (string) $settings['link_label'] ) : '';
	$url   = ! empty( $settings['link_url'] ) ? trim( (string) $settings['link_url'] ) : '';
	if ( $label === '' && $url === '' ) { return; }
	if ( $label === '' ) { $label = $url; }
	$href   = $url !== '' ? $url : '#';
	$target = ( ! empty( $settings['link_target'] ) && $settings['link_target'] === '_blank' )
		? ' target="_blank" rel="noopener noreferrer"'
		: '';
	echo '<a class="footer-link hf-link" href="' . esc_url( $href ) . '"' . $target . '>' . esc_html( unysonplus_footer_resolve_tokens( $label ) ) . '</a>';
}
endif;


if ( ! function_exists( 'unysonplus_render_menu_area' ) ) :
function unysonplus_render_menu_area( $settings ) {
        $location = ! empty( $settings['menu_location'] ) ? $settings['menu_location'] : '';
        if ( empty( $location ) ) return;

        if ( function_exists( 'unysonplus_nav_menu' ) ) {
                unysonplus_nav_menu( $location );
        }
}
endif;


if ( ! function_exists( 'unysonplus_render_footer_fallback' ) ) :
/**
 * Render a sensible default footer when Unyson isn't active or the user
 * hasn't configured any footer sections. Renders any populated footer
 * widget areas (footer-1..footer-5) first, then a copyright line.
 */
function unysonplus_render_footer_fallback() {
        $widget_ids = array( 'footer-1', 'footer-2', 'footer-3', 'footer-4', 'footer-5' );
        $active     = array_values( array_filter( $widget_ids, 'is_active_sidebar' ) );

        if ( ! empty( $active ) ) {
                $count     = count( $active );
                $col_class = 'fw-col-md-' . max( 2, intval( 12 / $count ) );
                ?>
                <div class="footer-section footer-section--widgets">
                        <div class="fw-container">
                                <div class="fw-row">
                                        <?php foreach ( $active as $id ) : ?>
                                                <div class="<?php echo esc_attr( $col_class ); ?>">
                                                        <?php dynamic_sidebar( $id ); ?>
                                                </div>
                                        <?php endforeach; ?>
                                </div>
                        </div>
                </div>
                <?php
        }

        ?>
        <div class="footer-section footer-section--copyright footer-fallback">
                <div class="fw-container">
                        <p>
                                <?php
                                printf(
                                        /* translators: 1: current year, 2: site name */
                                        wp_kses_post( __( '&copy; %1$s %2$s. All rights reserved.', 'unysonplus' ) ),
                                        esc_html( gmdate( 'Y' ) ),
                                        esc_html( get_bloginfo( 'name' ) )
                                );
                                ?>
                        </p>
                </div>
        </div>
        <?php
}
endif;

if ( ! function_exists( 'unysonplus_render_site_footer' ) ) :
/**
 * The whole site footer element: the `<footer id="colophon">` wrapper with its computed classes,
 * the builder body, the wordmark and the overlay-on-last-section bootstrap script.
 *
 * Extracted from footer.php so the SAME markup can be reused by the live Footer preview
 * (inc/includes/header-preview.php) without duplicating the ~40 lines of class logic. footer.php
 * keeps the hide-guard + before/after_footer actions around this call.
 */
function unysonplus_render_site_footer() {
	$footer_classes = array( 'footer' );

	if ( function_exists( 'fw_get_db_settings_option' ) ) {
		// Background Pro image (Footer → Layout → Background), or the legacy
		// footer_bg_image as a fallback for sites not yet migrated.
		$f_has_bg_image = false;
		$f_bg = fw_get_db_settings_option( 'footer_background' );
		// A gradient-only Background (no image) paints through the same --footer-bg-image var, so it
		// needs the class too — without it a gradient footer background silently rendered flat.
		if ( is_array( $f_bg ) && function_exists( 'fw_akg' ) && ( fw_akg( 'image/src/url', $f_bg ) || count( (array) fw_akg( 'gradient/data/stops', $f_bg, array() ) ) >= 2 ) ) {
			$f_has_bg_image = true;
		} else {
			$f_bg_image = fw_get_db_settings_option( 'footer_bg_image' );
			if ( ! empty( $f_bg_image['url'] ) ) { $f_has_bg_image = true; }
		}
		if ( $f_has_bg_image ) {
			$footer_classes[] = 'footer--has-bg-image';
		}
		$f_css_class = fw_get_db_settings_option( 'footer_css_class' );
		if ( ! empty( $f_css_class ) ) {
			$footer_classes[] = sanitize_html_class( $f_css_class );
		}
		// Overlay on last section (Footer → Layout): the footer pins to the bottom of the
		// last full-height section and overlays it instead of a separate band. The JS in
		// unysonplus_footer_overlay_boot() measures its height and only engages when the
		// preceding section is tall enough to sit on.
		// Footer Effect (Footer → Layout → Footer Effect): overlay / reveal / lift / slide.
		$f_fx = function_exists( 'unysonplus_footer_effect' ) ? unysonplus_footer_effect() : '';
		if ( 'overlay' === $f_fx ) {
			$footer_classes[] = 'footer--overlay';
		} elseif ( 'reveal' === $f_fx || 'lift' === $f_fx ) {
			$footer_classes[] = 'footer--fx-reveal';
			if ( 'lift' === $f_fx ) { $footer_classes[] = 'footer--fx-lift'; }
		} elseif ( 'slide' === $f_fx ) {
			$footer_classes[] = 'footer--fx-slide';
		}
		// Boxed Body (Footer → Layout → Boxed Body): the content bars sit in one inset panel
		// (.footer__body styled by --footer-box-* from theme-vars.php); the copyright can join it.
		$f_box = fw_get_db_settings_option( 'footer_body_box' );
		if ( is_array( $f_box ) && ! empty( $f_box['enabled'] ) && 'yes' === $f_box['enabled'] ) {
			$footer_classes[] = 'footer--boxed';
			if ( ! empty( $f_box['yes']['footer_box_copyright_inside'] ) && 'yes' === $f_box['yes']['footer_box_copyright_inside'] ) { $footer_classes[] = 'footer--boxed-copyright'; }
		}
		// Footer border (Footer → Layout → Border): the shared width/style/colour
		// applies to the edges chosen in Border Sides. Default 'top' preserves the
		// previous top-only behavior. The border stays invisible until a width AND
		// colour are set (the CSS vars fall back to 0 / transparent).
		$f_sides = fw_get_db_settings_option( 'footer_border_sides' );
		$f_sides = function_exists( 'unysonplus_hf_normalize_sides' )
			? unysonplus_hf_normalize_sides( $f_sides )
			: ( in_array( $f_sides, array( 'top', 'bottom', 'both' ), true )
				? ( $f_sides === 'both' ? array( 'top', 'bottom' ) : array( $f_sides ) )
				: array( 'top' ) );
		$f_side_class = array( 'top' => 'footer--bt', 'right' => 'footer--br', 'bottom' => 'footer--bb', 'left' => 'footer--bl' );
		foreach ( $f_sides as $f_side ) {
			if ( isset( $f_side_class[ $f_side ] ) ) { $footer_classes[] = $f_side_class[ $f_side ]; }
		}
		// Border extent (Border Extent): Container / Custom move the border(s) onto
		// a centered, capped pseudo-element; Full (default) keeps them edge-to-edge.
		$f_bext = fw_get_db_settings_option( 'footer_border_top_extent' );
		if ( is_array( $f_bext ) && isset( $f_bext['mode'] ) && $f_bext['mode'] !== 'full' && $f_bext['mode'] !== '' ) {
			$footer_classes[] = 'footer--bcontained';
		}
		// Footer heading colour (Footer → Layout → Colors → Heading Color). With a colour set, or
		// automatically when the footer Background is dark, footer headings stop wearing the global
		// heading colour (unreadable on a dark footer): .footer--heading-color in style.css paints
		// them var(--footer-heading-color, #fff). footer--tone-* records the detected background tone
		// for child themes. Nothing is added when no colour is set and the tone is light / unknown.
		$f_tone = function_exists( 'unysonplus_footer_bg_tone' ) ? unysonplus_footer_bg_tone() : '';
		if ( $f_tone !== '' ) { $footer_classes[] = 'footer--tone-' . $f_tone; }
		$f_heading = function_exists( 'unysonplus_preset_color_to_css' ) ? unysonplus_preset_color_to_css( fw_get_db_settings_option( 'footer_heading_color' ) ) : '';
		if ( $f_heading !== '' || 'dark' === $f_tone ) { $footer_classes[] = 'footer--heading-color'; }
		// Watermark Text (Footer → Layout): the oversized faint wordmark clips at the footer's edges.
		$f_wm = function_exists( 'unysonplus_footer_wordmark_cfg' ) ? unysonplus_footer_wordmark_cfg() : null;
		if ( $f_wm ) { $footer_classes[] = 'footer--has-wordmark'; $footer_classes[] = 'footer--wordmark-' . $f_wm['placement']; }
	}
	?>
	<footer id="colophon" class="<?php echo esc_attr( implode( ' ', $footer_classes ) ); ?>" role="contentinfo">
		<?php get_template_part( 'template-parts/footer', 'builder' ); ?>
		<?php if ( function_exists( 'unysonplus_render_footer_wordmark' ) ) { unysonplus_render_footer_wordmark(); } ?>
	</footer><!-- #colophon -->
	<?php if ( in_array( 'footer--overlay', $footer_classes, true ) ) : ?>
	<script>
	/* Footer → Overlay on Last Section: pull the footer up by its own measured height so it
	   sits on the bottom of the page's LAST full-height section, and engage only when that
	   section is tall enough to sit on (otherwise the footer stays a normal band). */
	( function () {
		var f = document.getElementById( 'colophon' );
		if ( ! f ) { return; }
		var content = document.getElementById( 'content' );
		function apply() {
			var last = ( content && content.lastElementChild ) || f.previousElementSibling;
			var h = f.offsetHeight;
			if ( h ) { f.style.setProperty( '--footer-overlay-h', h + 'px' ); }
			var tall = last && last.getBoundingClientRect().height >= ( window.innerHeight || 1 ) * 0.7;
			f.classList.toggle( 'footer--overlay-on', !! tall );
		}
		if ( document.readyState === 'loading' ) { document.addEventListener( 'DOMContentLoaded', apply ); } else { apply(); }
		window.addEventListener( 'load', apply );
		window.addEventListener( 'resize', apply, { passive: true } );
	} )();
	</script>
	<?php endif; ?>
	<?php if ( in_array( 'footer--fx-reveal', $footer_classes, true ) || in_array( 'footer--fx-slide', $footer_classes, true ) ) { echo unysonplus_footer_effect_script(); } // phpcs:ignore — static markup ?>
	<?php
}
endif;

if ( ! function_exists( 'unysonplus_footer_effect' ) ) :
/**
 * The chosen Footer Effect: '' (Normal) | overlay | reveal | lift | slide. A site that never saved the
 * new picker keeps the old "Overlay on Last Section" switch (footer_overlay_last_section = yes).
 *
 * @return string
 */
function unysonplus_footer_effect() {
	static $fx = null;
	if ( null !== $fx ) { return $fx; }
	$fx = '';
	if ( ! function_exists( 'fw_get_db_settings_option' ) ) { return $fx; }
	$v = (string) fw_get_db_settings_option( 'footer_effect', '' );
	if ( in_array( $v, array( 'overlay', 'reveal', 'lift', 'slide' ), true ) ) {
		$fx = $v;
	} elseif ( 'yes' === fw_get_db_settings_option( 'footer_overlay_last_section' ) ) {
		$fx = 'overlay';
	}
	return $fx;
}
endif;

if ( ! function_exists( 'unysonplus_footer_effect_script' ) ) :
/**
 * The runtime for Reveal / Lift-off / Slide Over. It marks the element just before the footer (the
 * page content) as the stage, checks the effect can work (Reveal and Lift-off need a footer that fits
 * on the screen; nothing runs under reduced motion) and adds .footer--fx-on. Lift-off and Slide Over
 * then write their scroll progress (0..1) as --ffx-p on the stage. Printed once.
 */
function unysonplus_footer_effect_script() {
	static $done = false;
	if ( $done ) { return ''; }
	$done = true;
	return <<<'HTML'
<script>
( function () {
	var f = document.getElementById( 'colophon' );
	if ( ! f ) { return; }
	var fx = f.classList.contains( 'footer--fx-slide' ) ? 'slide' : ( f.classList.contains( 'footer--fx-lift' ) ? 'lift' : 'reveal' );
	var st = f.previousElementSibling;
	while ( st && ( /^(SCRIPT|STYLE|LINK|TEMPLATE|NOSCRIPT)$/.test( st.tagName ) || ! st.offsetHeight ) ) { st = st.previousElementSibling; }
	if ( ! st ) { return; }
	var rm = window.matchMedia ? window.matchMedia( '(prefers-reduced-motion: reduce)' ) : { matches: false };
	var dim = null, on = false, raf = 0;
	function tick() {
		raf = 0;
		if ( ! on || fx === 'reveal' ) { return; }
		var vh = window.innerHeight || 1, p;
		if ( fx === 'lift' ) {
			p = ( vh - st.getBoundingClientRect().bottom ) / ( f.offsetHeight || 1 );
		} else {
			p = ( vh - f.getBoundingClientRect().top ) / vh;
		}
		p = Math.max( 0, Math.min( 1, p ) );
		st.style.setProperty( '--ffx-p', p.toFixed( 4 ) );
		st.classList.toggle( 'footer-fx-stage--moving', p > 0.001 );
	}
	function req() { if ( ! raf ) { raf = requestAnimationFrame( tick ); } }
	function apply() {
		var vh = window.innerHeight || 1;
		var ok = ! rm.matches && ( fx === 'slide' || f.offsetHeight <= vh * 0.95 );
		on = ok;
		f.classList.toggle( 'footer--fx-on', ok );
		st.classList.toggle( 'footer-fx-stage', ok );
		st.classList.toggle( 'footer-fx-stage--' + fx, ok );
		if ( fx === 'slide' ) {
			if ( ok && ! dim ) { dim = document.createElement( 'div' ); dim.className = 'footer-fx-dim'; dim.setAttribute( 'aria-hidden', 'true' ); st.appendChild( dim ); }
			st.style.top = ok ? Math.min( 0, vh - st.offsetHeight ) + 'px' : '';
		}
		if ( ! ok ) { st.style.removeProperty( '--ffx-p' ); st.classList.remove( 'footer-fx-stage--moving' ); }
		req();
	}
	if ( document.readyState === 'loading' ) { document.addEventListener( 'DOMContentLoaded', apply ); } else { apply(); }
	window.addEventListener( 'load', apply );
	window.addEventListener( 'resize', apply, { passive: true } );
	window.addEventListener( 'scroll', req, { passive: true } );
	if ( rm.addEventListener ) { rm.addEventListener( 'change', apply ); }
	if ( window.ResizeObserver ) { new ResizeObserver( function () { apply(); } ).observe( st ); }
} )();
</script>
HTML;
}
endif;

if ( ! function_exists( 'unysonplus_footer_entrance_attr' ) ) :
/**
 * The footer columns' Entrance Animation (Footer → Layout → Entrance Animation), built through the SAME
 * sc_build_wrapper_attr pipeline an element's Entrance card uses. Returns the attribute array for column
 * $index (0-based): the Sequence stagger is added to each column's delay. Empty when no effect is set.
 *
 * @param int $index Column number in the whole footer, from 0.
 * @return array
 */
function unysonplus_footer_entrance_attr( $index ) {
	static $base = null, $stagger = 0, $delay = 0.0;
	if ( null === $base ) {
		$base = array();
		if ( function_exists( 'fw_get_db_settings_option' ) ) {
			$anim = fw_get_db_settings_option( 'footer_animation' );
			$set  = fw_get_db_settings_option( 'footer_animation_settings' );
			$eff  = is_array( $anim ) && isset( $anim['effect'] ) ? (string) $anim['effect'] : 'none';
			if ( 'none' !== $eff && '' !== $eff ) {
				$atts  = array( 'animation' => $anim, 'animation_settings' => is_array( $set ) ? $set : array() );
				$built = apply_filters( 'sc_build_wrapper_attr', array(), $atts );
				if ( is_array( $built ) && ! empty( $built['data-sc-anim'] ) ) {
					$base    = $built;
					$seq     = ! ( is_array( $set ) && isset( $set['sequence'] ) && 'no' === $set['sequence'] );
					$stagger = $seq ? ( isset( $set['sequence_stagger'] ) ? max( 0, min( 600, (int) $set['sequence_stagger'] ) ) : 90 ) : 0;
					$delay   = is_array( $set ) && isset( $set['delay'] ) ? max( 0, (float) $set['delay'] ) : 0.0;
					unset( $base['data-sc-anim-seq'], $base['data-sc-anim-stagger'] );
				}
			}
		}
	}
	if ( ! $base ) { return array(); }
	$attr = $base;
	$d    = $delay + ( $stagger * (int) $index ) / 1000;
	if ( $d > 0 ) {
		$ds    = rtrim( rtrim( number_format( $d, 3, '.', '' ), '0' ), '.' ) . 's';
		$style = isset( $attr['style'] ) ? preg_replace( '/--animate-delay:\s*[^;]+;?\s*/', '', (string) $attr['style'] ) : '';
		$attr['style'] = trim( rtrim( trim( $style ), ';' ) . ( '' !== trim( $style ) ? '; ' : '' ) . '--animate-delay: ' . $ds . '; animation-delay: ' . $ds . ';' );
	}
	return $attr;
}
endif;

