<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * This is for filter functions
 * add_filter() and add_action()
 */


function unysonplus_theme_support() {

        // Add default posts and comments RSS feed links to head.
        add_theme_support( 'automatic-feed-links' );

        /*
         * Enable support for Post Thumbnails on posts and pages.
         *
         * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
         */
        add_theme_support( 'post-thumbnails' );

        // Custom logo.
        $logo_width  = 120;
        $logo_height = 90;

        // If the retina setting is active, double the recommended width and height.
        if ( get_theme_mod( 'retina_logo', false ) ) {
                $logo_width  = floor( $logo_width * 2 );
                $logo_height = floor( $logo_height * 2 );
        }

        add_theme_support( 'custom-logo',
                array(
                        'height'      => $logo_height,
                        'width'       => $logo_width,
                        'flex-height' => true,
                        'flex-width'  => true,
                )
        );

        /*
         * Let WordPress manage the document title.
         * By adding theme support, we declare that this theme does not use a
         * hard-coded <title> tag in the document head, and expect WordPress to
         * provide it for us.
         */
        add_theme_support( 'title-tag' );
        
        // WooCommerce support — declared only when WooCommerce is active so the
        // theme stays neutral without it. The full compatibility layer (content
        // wrappers, sidebar routing, shop styles) lives in inc/includes/woocommerce.php.
        if ( class_exists( 'WooCommerce' ) ) {
                add_theme_support( 'woocommerce' );
                add_theme_support( 'wc-product-gallery-zoom' );
                add_theme_support( 'wc-product-gallery-lightbox' );
                add_theme_support( 'wc-product-gallery-slider' );
        }

        /*
         * Switch default core markup for search form, comment form, and comments
         * to output valid HTML5.
         */
        add_theme_support(
                'html5',
                array(
                        'search-form',
                        'comment-form',
                        'comment-list',
                        'gallery',
                        'caption',
                        'script',
                        'style',
                )
        );
        
        /*
         * Enable support for Post Formats.
         * See http://codex.wordpress.org/Post_Formats
         */
        add_theme_support( 'post-formats', array( 'aside', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video', 'audio' ) );

        /*
         * Make theme available for translation.
         * Translations can be filed in the /languages/ directory.
         */
        load_theme_textdomain( 'unysonplus', get_template_directory() . '/languages' );

        // Add support for full and wide align images.
        add_theme_support( 'align-wide' );

        // Add support for responsive embeds.
        add_theme_support( 'responsive-embeds' );


        // Add theme support for selective refresh for widgets.
        add_theme_support( 'customize-selective-refresh-widgets' );
        
        // This theme uses its own gallery styles.
        add_filter( 'use_default_gallery_style', '__return_false' );

}

add_action( 'after_setup_theme', 'unysonplus_theme_support' );



if( ! function_exists('unysonplus_upload_filter') ) :
        function unysonplus_upload_filter( $file ){
                        $file['name'] = ucwords(str_replace( '-', ' ', $file['name']));
                        return $file;
        }
        add_filter('wp_handle_upload_prefilter', 'unysonplus_upload_filter' );
endif;


if( ! function_exists('unysonplus_move_jquery_scripts') ) :
        /**
         * Move jQuery to the footer. 
         */
        function unysonplus_move_jquery_scripts() {
                        wp_scripts()->add_data( 'jquery', 'group', 1 );
                        wp_scripts()->add_data( 'jquery-core', 'group', 1 );
                        wp_scripts()->add_data( 'jquery-migrate', 'group', 1 );
        }
        add_action( 'wp_enqueue_scripts', 'unysonplus_move_jquery_scripts' );
endif;


if(!function_exists('unysonplus_layerslider_overrides')) :
        function unysonplus_layerslider_overrides() {
        /**
         * Register your custom function to override some LayerSlider data
         */
                        // Disable auto-updates
                        $GLOBALS['lsAutoUpdateBox'] = false;
        }
        add_action('layerslider_ready', 'unysonplus_layerslider_overrides');
endif;


if(!function_exists('_action_theme_process_google_fonts')) {
        /**
        * Embed Google Font 
        */
        function _action_theme_process_google_fonts()
        {
                if ( ! function_exists( 'fw_get_google_fonts' ) || ! function_exists( 'fw_get_db_settings_option' ) ) {
                        return;
                }
                $google_fonts = fw_get_google_fonts();
                if ( ! is_array( $google_fonts ) ) {
                        return;
                }

                // Collect Google-font families from the theme Typography settings
                // (body + h1–h6). The legacy header_menu / footer_widgets /
                // footer_menu / footer_copyright reads were removed — those option
                // ids no longer exist in this theme and only produced "array offset
                // on null" warnings on every settings save. Header / footer
                // per-section typography loads its own Google fonts via
                // inc/includes/hf-custom-css.php.
                // Effective heading + body (+ per-heading) families from the Typography
                // preset / pairing — so a chosen preset's Google fonts are loaded too.
                $include_from_google = array();
                $families = array();
                if ( function_exists( 'unysonplus_typography_config' ) ) {
                        $cfg = unysonplus_typography_config( fw_get_db_settings_option( 'typography', array() ) );
                        $families = isset( $cfg['google'] ) ? $cfg['google'] : array();
                }
                // Header → Menu → Menu Font Family (typography-v2, family only): load its
                // Google font too, so a menu font that isn't the body/heading font renders.
                $menu_opts = fw_get_db_settings_option( 'header_menu', array() );
                $menu_family = ( is_array( $menu_opts ) && isset( $menu_opts['menu_font']['family'] ) )
                        ? trim( (string) $menu_opts['menu_font']['family'] ) : '';
                if ( $menu_family !== '' ) { $families[] = $menu_family; }
                foreach ( $families as $family ) {
                        if ( $family !== '' && isset( $google_fonts[ $family ] ) ) {
                                $include_from_google[ $family ] = $google_fonts[ $family ];
                        }
                }

                $google_fonts_links = fw_theme_get_remote_fonts( $include_from_google );
                // Cache the <link> markup; printed in <head> by
                // _action_theme_print_google_fonts_link().
                update_option( 'fw_theme_google_fonts_link', $google_fonts_links );
        }
        add_action('fw_settings_form_saved', '_action_theme_process_google_fonts', 999, 2);
}

if (!function_exists('fw_theme_get_remote_fonts')) :
        /**
         * Build the Google Fonts <link> for the given families (css2 API).
         *
         * The old css?family=Name:regular,500,…,900italic URL listed every variant, so a
         * variable font came back as one @font-face per weight × style × subset (e.g. two
         * families = 136 rules / ~50 KB of CSS) all pointing at the same few files. For a
         * variable font the css2 API takes a weight RANGE instead (wght@200..900), which
         * returns one rule per style × subset with every weight still available: a much
         * smaller, faster stylesheet and no risk of dropping a weight something uses.
         * Static fonts reject a range, so each family is probed once (result cached in
         * the unysonplus_gf_variable option) and falls back to its explicit weight list.
         *
         * @param array $include_from_google family => array( 'variants' => [...] )
         * @return string
         */
        function fw_theme_get_remote_fonts($include_from_google) {
                if ( ! sizeof( $include_from_google ) ) {
                                return '';
                }

                $params = array();
                foreach ( $include_from_google as $font => $styles ) {
                        $spec = unysonplus_google_font_css2_spec( $font, isset( $styles['variants'] ) ? (array) $styles['variants'] : array() );
                        $params[] = 'family=' . str_replace( '%20', '+', rawurlencode( $font ) ) . ( $spec !== '' ? ':' . $spec : '' );
                }

                return '<link href="https://fonts.googleapis.com/css2?' . implode( '&', $params ) . '&display=swap" rel="stylesheet" type="text/css">';
        }
endif;

if ( ! function_exists( 'unysonplus_google_font_css2_spec' ) ) :
        /**
         * The css2 axis spec for one family, e.g. "ital,wght@0,200..900;1,200..900"
         * (variable) or "ital,wght@0,400;0,700;1,400" (static). '' = default 400 only.
         *
         * @param string $family   Google font family name.
         * @param array  $variants v1-style variants: regular, italic, 700, 700italic …
         * @return string
         */
        function unysonplus_google_font_css2_spec( $family, $variants ) {
                $upright = array();
                $italic  = array();
                foreach ( $variants as $v ) {
                        $v = (string) $v;
                        if ( ! preg_match( '/^(\d{3})?(regular|italic)?$/', $v, $m ) || $v === '' ) { continue; }
                        $w = ! empty( $m[1] ) ? (int) $m[1] : 400;
                        if ( isset( $m[2] ) && 'italic' === $m[2] ) { $italic[ $w ] = $w; } else { $upright[ $w ] = $w; }
                }
                if ( ! $upright && ! $italic ) { return ''; }
                ksort( $upright );
                ksort( $italic );

                $all = $upright + $italic;
                if ( count( $all ) > 2 && unysonplus_google_font_is_variable( $family, min( $all ), max( $all ), ! empty( $italic ) ) ) {
                        $range = min( $all ) . '..' . max( $all );
                        return $italic ? 'ital,wght@0,' . $range . ';1,' . $range : 'wght@' . $range;
                }

                if ( ! $italic ) {
                        return ( array( 400 ) === array_values( $upright ) ) ? '' : 'wght@' . implode( ';', $upright );
                }
                $tuples = array();
                foreach ( $upright as $w ) { $tuples[] = '0,' . $w; }
                foreach ( $italic as $w )  { $tuples[] = '1,' . $w; }
                return 'ital,wght@' . implode( ';', $tuples );
        }
endif;

if ( ! function_exists( 'unysonplus_google_font_is_variable' ) ) :
        /**
         * Whether Google serves $family as a variable font over [$min, $max]. Asked once
         * per family+range and remembered; a network failure is not cached, and counts
         * as "static" so the explicit (always valid) weight list is used.
         *
         * @return bool
         */
        function unysonplus_google_font_is_variable( $family, $min, $max, $has_italic ) {
                $key   = $family . '|' . $min . '..' . $max . ( $has_italic ? '|i' : '' );
                $known = get_option( 'unysonplus_gf_variable', array() );
                if ( ! is_array( $known ) ) { $known = array(); }
                if ( isset( $known[ $key ] ) ) {
                        return (bool) $known[ $key ];
                }
                $range = $min . '..' . $max;
                $spec  = $has_italic ? 'ital,wght@0,' . $range . ';1,' . $range : 'wght@' . $range;
                $res   = wp_remote_get(
                        'https://fonts.googleapis.com/css2?family=' . str_replace( '%20', '+', rawurlencode( $family ) ) . ':' . $spec,
                        array( 'timeout' => 5 )
                );
                if ( is_wp_error( $res ) ) {
                        return false;
                }
                $code = (int) wp_remote_retrieve_response_code( $res );
                if ( 200 !== $code && 400 !== $code ) {
                        return false;
                }
                $known[ $key ] = ( 200 === $code );
                update_option( 'unysonplus_gf_variable', $known, false );
                return $known[ $key ];
        }
endif;


if ( ! function_exists( 'unysonplus_drop_self_hosted_families' ) ) :
        /**
         * Remove families the ACTIVE THEME already self-hosts from a Google Fonts <link>.
         *
         * A theme can ship a family itself — a converted site bundles its webfaces into the child theme as
         * `fonts/*.woff2` precisely so it has no CDN dependency. The Typography settings still NAME that
         * family, so this theme also requested it from Google: the same typeface downloaded twice, from two
         * origins, and the remote copy is the damaging one. It is fetched `media="print"` (non-blocking), so
         * it lands AFTER first paint, re-enters font loading, and relays every line it touches. Measured on a
         * converted page: the h1 jumped between 189px and 126px — one line — for a CLS of 0.159, which is
         * most of that page's total. Self-hosting the faces did not prevent it, because nothing told this
         * function the faces were already here.
         *
         * A theme declares what it self-hosts through `unysonplus_self_hosted_font_families` (an array of
         * family names). Anything listed is dropped from the link; if that empties it, nothing is printed and
         * the preconnect hints go too. Families NOT listed are untouched, so a theme that self-hosts one
         * family and uses Google for another still gets the second.
         *
         * @param string $link The cached <link> markup (possibly several links).
         * @return string The markup with self-hosted families removed, or '' when none remain.
         */
        function unysonplus_drop_self_hosted_families( $link ) {
                $link = (string) $link;
                if ( '' === trim( $link ) ) {
                        return '';
                }
                $self = apply_filters( 'unysonplus_self_hosted_font_families', array() );
                if ( ! is_array( $self ) || ! $self ) {
                        return $link;
                }
                // Match the family as the URL spells it: spaces become '+' and the name may carry an axis
                // spec (':ital,wght@…'). Comparison is case-insensitive because a settings value and a URL
                // do not always agree on case.
                $drop = array();
                foreach ( $self as $fam ) {
                        $fam = trim( (string) $fam );
                        if ( '' !== $fam ) {
                                $drop[] = preg_quote( str_replace( ' ', '+', $fam ), '#' );
                        }
                }
                if ( ! $drop ) {
                        return $link;
                }
                // Whether anything was ACTUALLY dropped. Without this the rewrite ran on every page that has
                // any self-hosted family and handed back an esc_url'd copy of a link it had not changed —
                // `&` re-encoded to `&#038;` for nothing. A filter that leaves its input alone should return
                // its input, not an equivalent-but-different string.
                $hit = false;
                $out = preg_replace_callback(
                        '#href=([\'"])(https?://fonts\.googleapis\.com/css[^\'"]*)\1#i',
                        function ( $m ) use ( $drop, &$hit ) {
                                $url = html_entity_decode( $m[2] );
                                $parts = explode( '?', $url, 2 );
                                if ( 2 !== count( $parts ) ) {
                                        return $m[0];
                                }
                                $kept = array();
                                foreach ( explode( '&', $parts[1] ) as $param ) {
                                        if ( 0 === stripos( $param, 'family=' ) ) {
                                                $name = substr( $param, 7 );
                                                $name = explode( ':', $name, 2 );
                                                $name = $name[0];
                                                foreach ( $drop as $d ) {
                                                        if ( preg_match( '#^' . $d . '$#i', $name ) ) { $hit = true; continue 2; }
                                                }
                                        }
                                        $kept[] = $param;
                                }
                                // No family left → signal the whole link for removal.
                                $has_family = false;
                                foreach ( $kept as $k ) {
                                        if ( 0 === stripos( $k, 'family=' ) ) { $has_family = true; break; }
                                }
                                if ( ! $has_family ) {
                                        return 'href=' . $m[1] . '' . $m[1];
                                }
                                return 'href=' . $m[1] . esc_url( $parts[0] . '?' . implode( '&', $kept ) ) . $m[1];
                        },
                        $link
                );
                if ( ! $hit ) {
                        return $link; // nothing of ours was in it — hand back exactly what we were given
                }
                // Drop any <link> whose href we emptied above.
                $out = preg_replace( '#<link\b[^>]*href=([\'"])\1[^>]*>#i', '', (string) $out );
                return '' === trim( (string) $out ) ? '' : (string) $out;
        }
endif;

if (!function_exists('_action_theme_print_google_fonts_link')) :
        /**
         * Print the Google Fonts <link> — NON render-blocking, with font-display:swap.
         *
         * Two Lighthouse wins baked in:
         *  1. `display=swap` is forced onto the CSS-API URL so text paints immediately
         *     in a fallback and swaps when the webfont arrives (no invisible text /
         *     FOIT) — fixes "Ensure text remains visible during webfont load".
         *  2. The stylesheet is fetched as `media="print"` and flipped to `all` onload,
         *     so it no longer blocks first paint (fixes "Render-blocking requests" for
         *     the fonts). A <noscript> copy keeps it working with JS disabled.
         *
         * Preconnect hints for the font hosts are added separately via
         * unysonplus_google_fonts_resource_hints() (wp_resource_hints).
         */
        function _action_theme_print_google_fonts_link() {
                $link = (string) get_option('fw_theme_google_fonts_link', '');

                // SELF-HEAL a stale cache. The link is only rebuilt on `fw_settings_form_saved`, so a
                // PROGRAMMATIC typography change — e.g. the Site Converter importing a theme's fonts, or a
                // theme switch — leaves the previous families cached (the classic "Nunito still loads, the
                // real heading font never loads" symptom). If any family the live Typography settings need is
                // missing from the cached link, rebuild it now from the current settings (once; the rebuilt
                // link then matches, so later loads skip this).
                if ( function_exists( 'unysonplus_typography_config' ) && function_exists( 'fw_get_db_settings_option' ) && function_exists( '_action_theme_process_google_fonts' ) ) {
                        $cfg  = unysonplus_typography_config( fw_get_db_settings_option( 'typography', array() ) );
                        $need = isset( $cfg['google'] ) && is_array( $cfg['google'] ) ? $cfg['google'] : array();
                        // A link cached before the css2 switch (css?family=…) is rebuilt once too.
                        $stale = ( strpos( $link, 'fonts.googleapis.com/css?' ) !== false );
                        foreach ( $need as $fam ) {
                                if ( $fam !== '' && strpos( $link, str_replace( ' ', '+', $fam ) ) === false ) { $stale = true; break; }
                        }
                        if ( ( $stale || $link === '' ) && $need ) {
                                _action_theme_process_google_fonts();
                                $link = (string) get_option( 'fw_theme_google_fonts_link', '' );
                        }
                }

                $link = unysonplus_drop_self_hosted_families( $link );

                if ($link === '') { return; }

                /*
                 * 1) Set font-display on every fonts.googleapis.com CSS URL.
                 *
                 * swap stays the default and is right most of the time: the text is
                 * readable at once in a fallback, then the real face arrives. The cost is
                 * that the swap RE-LAYOUTS whatever that text sits in, which on a long
                 * page of tables is most of the Cumulative Layout Shift a site will ever
                 * record. A site that would rather keep the layout still can choose
                 * optional: a face that is not ready in time is skipped for that page
                 * view instead of shifting it.
                 *
                 * Filter: unysonplus_google_font_display.
                 */
                $font_display = apply_filters( 'unysonplus_google_font_display', 'swap' );
                if ( ! in_array( $font_display, array( 'auto', 'block', 'swap', 'fallback', 'optional' ), true ) ) {
                        $font_display = 'swap';
                }
                $link = preg_replace_callback(
                        '#href=([\'"])(https?://fonts\.googleapis\.com/css[^\'"]*)\1#i',
                        function ($m) use ( $font_display ) {
                                $url = html_entity_decode($m[2]);
                                if (strpos($url, 'display=') === false) {
                                        $url .= (strpos($url, '?') === false ? '?' : '&') . 'display=' . $font_display;
                                } else {
                                        $url = preg_replace('/([?&])display=[^&]*/', '$1display=' . $font_display, $url);
                                }
                                return 'href=' . $m[1] . esc_url($url) . $m[1];
                        },
                        $link
                );

                // 2) Make each stylesheet <link> non-render-blocking (print → all onload),
                //    with a <noscript> fallback. Links that already set media are left as-is.
                $link = preg_replace_callback(
                        '#<link\b(?![^>]*\bmedia=)([^>]*\brel=([\'"])stylesheet\2[^>]*)>#i',
                        function ($m) {
                                return '<link' . $m[1] . ' media="print" onload="this.media=\'all\'">'
                                     . '<noscript>' . $m[0] . '</noscript>';
                        },
                        $link
                );

                echo $link; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme-built <link> markup, URLs esc_url'd above
        }
        add_action('wp_head', '_action_theme_print_google_fonts_link');
endif;


if ( ! function_exists( 'unysonplus_google_fonts_resource_hints' ) ) :
        /**
         * Speed up Google Fonts: open the connection to the font hosts early so the
         * browser doesn't pay DNS + TLS + TCP cost only after it discovers the
         * stylesheet (and again for the font files on gstatic). Only emitted when
         * the theme actually outputs a Google Fonts <link> — self-hosted Custom
         * Fonts are same-origin and need no hint. Uses the core wp_resource_hints
         * filter so WordPress dedupes and prints them in <head> before the link.
         *
         * @param array  $hints
         * @param string $relation_type
         * @return array
         */
        function unysonplus_google_fonts_resource_hints( $hints, $relation_type ) {
                $link = (string) get_option( 'fw_theme_google_fonts_link', '' );
                // …and nothing is output when every family in it is self-hosted by the theme, so the hint
                // must read the SAME answer the printer does. Reading only the raw option left a page that
                // never contacts Google still preconnecting to two Google hosts: a DNS + TLS round trip
                // spent on a connection nothing uses.
                if ( function_exists( 'unysonplus_drop_self_hosted_families' ) ) {
                        $link = unysonplus_drop_self_hosted_families( $link );
                }
                if ( '' === $link ) {
                        return $hints;
                }
                if ( 'preconnect' === $relation_type ) {
                        $hints[] = 'https://fonts.googleapis.com';
                        $hints[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
                }
                return $hints;
        }
        add_filter( 'wp_resource_hints', 'unysonplus_google_fonts_resource_hints', 10, 2 );
endif;

// Front end: typography tokens are compiled into the generated CSS file
// (inc/includes/hf-custom-css.php). Admin keeps the inline emit for the
// page-builder editor preview.
add_action( 'admin_head', 'unysonplus_emit_css_tokens', 1 );


if ( ! function_exists( 'unysonplus_theme_widgets_init' ) ) :
        /**
         * Register widget areas
         * @internal
         */
        function unysonplus_theme_widgets_init() {
                $beforeWidget = '<aside id="%1$s" class="widget %2$s pb-3 pb-md-0">';
                $afterWidget  = '</aside>';
                $beforeTitle  = '<div class="widget-title"><span>';
                $afterTitle   = '</span></div>';
                register_sidebar(array('name' => __( 'Right Sidebar Area', 'unysonplus' ), 'id' => 'sidebar-right', 'description' => '', 'before_widget' => $beforeWidget, 'after_widget'  => $afterWidget, 'before_title'  => $beforeTitle, 'after_title'   => $afterTitle, ) );
                register_sidebar(array('name' => __( 'Left Sidebar Area', 'unysonplus' ), 'id' => 'sidebar-left', 'description' => '', 'before_widget' => $beforeWidget, 'after_widget'  => $afterWidget, 'before_title'  => $beforeTitle, 'after_title'   => $afterTitle, ) );
                for ( $i = 1; $i <= 3; $i++ ) {
                        register_sidebar( array(
                                'name'          => sprintf( __( 'Header Widget Area %d', 'unysonplus' ), $i ),
                                'id'            => 'header-' . $i,
                                'before_widget' => $beforeWidget,
                                'after_widget'  => $afterWidget,
                                'before_title'  => $beforeTitle,
                                'after_title'   => $afterTitle,
                                'description'   => '',
                        ) );
                }
                for ( $i = 1; $i <= 5; $i++ ) {
                        register_sidebar( array(
                                'name'          => sprintf( __( 'Footer Column %d', 'unysonplus' ), $i ),
                                'id'            => 'footer-' . $i,
                                'before_widget' => $beforeWidget,
                                'after_widget'  => $afterWidget,
                                'before_title'  => $beforeTitle,
                                'after_title'   => $afterTitle,
                                'description'   => '',
                        ) );
                }
        }
        add_action( 'widgets_init', 'unysonplus_theme_widgets_init' );
endif;


if ( ! function_exists( 'unysonplus_add_body_class' ) ) :
/**
 * Add custom body classes based on post type, page builder, WooCommerce, and page options.
 *
 * @param array $classes Existing body classes.
 * @return array Modified body classes.
 */
function unysonplus_add_body_class( $classes ) {
    global $post;

    if ( isset( $post ) ) {
        // Add post-type and slug class
        $classes[] = $post->post_type . '-' . $post->post_name;

        // Add transparent header class if set in post options
        $page_header = fw_get_db_post_option( $post->ID, 'page_header' );
        if ( $page_header === 'transparent' ) {
            $classes[] = 'transparent';
        }

        // Add page-builder class if used
        if ( function_exists( 'fw_ext_page_builder_is_builder_post' ) 
             && fw_ext_page_builder_is_builder_post( $post->ID ) ) {
            $classes[] = 'unyson page-builder';
        }

        // Add body classes from page options
        if ( ! is_404() ) {
            $page_options = fw_get_db_post_option( $post->ID, 'page_options', array() );
            if ( ! empty( $page_options['body_class'] ) ) {
                $classes[] = sanitize_html_class( $page_options['body_class'] );
            }
        }
    }

    // Add WooCommerce classes if plugin is active
    if ( function_exists( 'unysonplus_is_woocommerce_activated' ) && unysonplus_is_woocommerce_activated() ) {
        $classes[] = 'woocommerce woocommerce-active';
    }

    return $classes;
}
add_filter( 'body_class', 'unysonplus_add_body_class' );
endif;


if(! function_exists('_filter_theme_post_classes') ) :
        /**
         * Extend the default WordPress post classes.
         *
         * Adds a post class to denote:
         * Non-password protected page with a post thumbnail.
         *
         * @param array $classes A list of existing post class values.
         *
         * @return array The filtered post class list.
         * @internal
         */
        function _filter_theme_post_classes( $classes ) {
                if ( ! post_password_required() && ! is_attachment() && has_post_thumbnail() ) {
                        $classes[] = 'has-post-thumbnail';
                }

                return $classes;
        }
        add_filter( 'post_class', '_filter_theme_post_classes' );
endif;


if(! function_exists('unysonplus_entry_title') ) :
        /**
         * Entry Title
         *
         * Wrapped by the `unysonplus_before_entry_title` and
         * `unysonplus_after_entry_title` action hooks so plugins / child
         * themes can inject markup around the heading without forking
         * a template.
         */
        function unysonplus_entry_title() {
                $page_header = fw_get_db_post_option( get_the_ID(), 'page_header' );
                $hide_page_title = fw_get_db_post_option( get_the_ID(), 'hide_page_title' );
                if( ! $hide_page_title && $page_header != 'transparent' ) :
                        /** Fires before the entry <h1>/<h2> title prints. */
                        do_action( 'unysonplus_before_entry_title' );

                        // Per-page Title Icon (Page Settings → Page Title / Hero). Rendered INSIDE
                        // the heading, before the text — so the DB title stays clean plain text
                        // and the icon never leaks into feeds / breadcrumbs / <title>.
                        $title_icon = function_exists( 'unysonplus_page_title_icon_html' ) ? unysonplus_page_title_icon_html() : '';

                        // Only a singular view (single post / page) gets the page <h1>.
                        // In any listing/archive/home/search loop the per-card title is a
                        // linked <h2>, so a results page never renders multiple <h1>s (which
                        // malforms the heading outline for AI agents + assistive tech).
                        if ( ! is_singular() ) {
                                the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2><!-- .entry-header -->' );
                        }else{
                                the_title( '<h1 class="entry-title">' . $title_icon, '</h1><!-- .entry-header -->' );
                        }

                        /** Fires after the entry <h1>/<h2> title prints. */
                        do_action( 'unysonplus_after_entry_title' );
                endif;
        }
        add_action('unysonplus_entry_header','unysonplus_entry_title');
endif;

if ( ! function_exists( 'unysonplus_page_title_icon_html' ) ) :
        /**
         * Markup for the per-page Title Icon (Page Settings → Page Title / Hero →
         * "Title Icon"). Stored as an icon-v2 value; rendered with sc_icon_render()
         * so every shape works — icon font, emoji, SVG, uploaded image.
         *
         * @param int $post_id 0 = current post.
         * @return string HTML (empty when no icon is set / not a singular view).
         */
        function unysonplus_page_title_icon_html( $post_id = 0 ) {
                if ( ! is_singular() && ! $post_id ) {
                        return '';
                }
                $post_id = $post_id ? (int) $post_id : (int) get_the_ID();
                if ( ! $post_id || ! function_exists( 'fw_get_db_post_option' ) ) {
                        return '';
                }

                $icon = fw_get_db_post_option( $post_id, 'title_icon' );

                $is_set = function_exists( 'fw_ext_mega_menu_icon_is_set' )
                        ? fw_ext_mega_menu_icon_is_set( $icon )
                        : ! empty( $icon );
                if ( ! $is_set ) {
                        return '';
                }

                if ( function_exists( 'sc_icon_render' ) ) {
                        return sc_icon_render( $icon, array( 'class' => 'entry-title__icon' ) ) . ' ';
                }

                // Fallback: icon-font shape only, no shortcodes extension loaded.
                if ( is_array( $icon ) && isset( $icon['type'], $icon['icon-class'] ) && 'icon-font' === $icon['type'] ) {
                        return '<i class="entry-title__icon ' . esc_attr( $icon['icon-class'] ) . '" aria-hidden="true"></i> ';
                }
                return '';
        }
endif;


if(! function_exists('unysonplus_breadcrumbs') ) :
        /**
         * Breadcrumbs
         */
        function unysonplus_breadcrumbs() {
                // Gated by Pages → Defaults → "Show Breadcrumbs on Pages" (default no).
                $enabled = ! function_exists( 'unysonplus_pages_get' )
                        || unysonplus_pages_get( 'pages_show_breadcrumbs', 'no' ) === 'yes';
                if( $enabled && !is_front_page() && function_exists('fw_ext_breadcrumbs') && is_page() ) {
                        fw_ext_breadcrumbs();
                }
        }
        add_action('unysonplus_entry_header','unysonplus_breadcrumbs');
endif;


if(! function_exists('unysonplus_excerpt_more') ) :
        /**
         * Add Read More
         */
        function unysonplus_excerpt_more($more) {
         global $post;
         return '<a class="read-more" href="'. get_permalink($post->ID) . '">Read More</a>';
        }
        add_filter('excerpt_more', 'unysonplus_excerpt_more');
endif;


if(! function_exists('unysonplus_get_the_archive_title') ) :
        /**
         * Remove “Category:”, “Tag:”, “Author:” from the_archive_title
         */
        function unysonplus_get_the_archive_title() {
         if ( is_category() ) {    
                        $title = single_cat_title( '', false );    
                } elseif ( is_tag() ) {    
                        $title = single_tag_title( '', false );    
                } elseif ( is_author() ) {    
                        $title = '<span class="vcard">' . get_the_author() . '</span>' ;    
                } elseif ( is_tax() ) { //for custom post types
                        $title = sprintf( __( '%1$s' ), single_term_title( '', false ) );
                } elseif (is_post_type_archive()) {
                        $title = post_type_archive_title( '', false );
                } else {
                 $title = '';
         }
        return $title; 
        }
        add_filter('get_the_archive_title', 'unysonplus_get_the_archive_title');
endif;


/* Woocommerce */

/**
* Add a custom link to the end of a specific menu that uses the wp_nav_menu() function
*/
if ( !function_exists('unysonplus_add_wc_items_to_nav_menu') && unysonplus_is_woocommerce_activated() ) :
        function unysonplus_add_wc_items_to_nav_menu( $items, $args ) {
                // Only the dedicated WooCommerce header-right location gets the account +
                // cart affordances. Previously the Cart <li> was appended to EVERY menu
                // (unconditionally, outside the location check), so it leaked onto the main
                // `primary` nav — visible on desktop wherever the Bootstrap d-md-none utility
                // CSS wasn't loaded to hide it. Scope the whole block to `primary-right`.
                if ( 'primary-right' !== $args->theme_location ) {
                        return $items;
                }
                if ( is_user_logged_in() ) {
                        $items .= '<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-account nav-item"><a href="'. get_permalink( get_option('woocommerce_myaccount_page_id') ) .'" class="nav-link">My Account</a></li>';
                } else {
                        $items .= '<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-login nav-item"><a href="' . get_permalink( wc_get_page_id( 'myaccount' ) ) . '" class="nav-link">Sign in  /  Register</a></li>';
                }
                $items .= '<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-cart nav-item d-sm-block d-md-none"><a href="' . get_permalink( wc_get_page_id( 'cart' ) ) . '" class="nav-link">Cart</a></li>';
                return $items;
        }
        add_filter( 'wp_nav_menu_items', 'unysonplus_add_wc_items_to_nav_menu', 10, 2 );
endif;


function unysonplus_wc_ajax_add_to_cart_js() {
    // Guarded with file_exists: the asset is not currently shipped, and an
    // unguarded enqueue both 404s and drags jQuery onto product pages.
    if (function_exists('is_product') && is_product() && file_exists(plugin_dir_path(__FILE__) . 'assets/ajax-add-to-cart.js')) {
        wp_enqueue_script('woocommerce-ajax-add-to-cart', plugin_dir_url(__FILE__) . 'assets/ajax-add-to-cart.js', array('jquery'), '', true);
    }
}
add_action('wp_enqueue_scripts', 'unysonplus_wc_ajax_add_to_cart_js', 99);


if(! function_exists('unysonplus_wc_bootstrap_form_field_args') ) :
        /**
         * Add Bootstrap form styling to WooCommerce fields
         *
         * @since  1.0
         * @refer  http://bit.ly/2zWFMiq
         */
        function unysonplus_wc_bootstrap_form_field_args ($args, $key, $value) { 

          $args['input_class'][] = 'form-control'; 
          return $args; 
        }
        add_filter('woocommerce_form_field_args','unysonplus_wc_bootstrap_form_field_args', 10, 3);
endif;


/**
 * Emoji removal moved to inc/includes/misc.php (Misc > Performance toggle).
 * Enable "Disable WordPress emojis" in the Miscellaneous tab to remove
 * the emoji detection script + styles.
 */


if (! function_exists('unysonplus_include_custom_option_types')) :
        /** @internal */
        function unysonplus_include_custom_option_types() {
                require_once dirname(__FILE__) . '/includes/option-types/fw-multi-inline/class-fw-option-type-fw-multi-inline.php';
                require_once dirname(__FILE__) . '/includes/option-types/preset-loader/class-fw-option-type-preset-loader.php';
                require_once dirname(__FILE__) . '/includes/option-types/header-preview/class-fw-option-type-header-preview.php';
        }
add_action('fw_option_types_init', 'unysonplus_include_custom_option_types');
endif;


if ( is_plugin_active( 'unyson/unyson.php' ) ) :
        // This will force deactivate Styling extension because I don't need it.
        add_action('admin_footer', '_action_theme_disable_fw_styling');
        function _action_theme_disable_fw_styling() {
                        if (fw()->extensions->manager->can_activate() && fw_ext('styling')) {
                                        fw()->extensions->manager->deactivate_extensions(array('styling' => array()));
                        }
        }
        // And this will hide the Styling extension activator in the Unyson dashboard
        if (defined('FW')):
                        /** @internal */
                        function _action_hide_extensions_from_the_list() {
                                        //global $current_screen; fw_print($current_screen); // debug

                                        if (fw_current_screen_match(array('only' => array('id' => 'toplevel_page_fw-extensions')))) {
                                                        echo '<style type="text/css"> #fw-ext-styling { display: none; } </style>';
                                        }
                        }
                        add_action('admin_print_scripts', '_action_hide_extensions_from_the_list');
        endif;
endif;



if(! function_exists('unysonplus_social_profiles')){
        /**
         * Social Profiles
         */
        function unysonplus_social_profiles() { ?>
                <?php if(empty($menu_atts['social_profiles'])): ?>
                <ul class="social-profiles nav navbar-nav ms-auto">
                <?php
                        $social_profiles = c_get_option('social_profiles');
                        for($i=0; $i < count($social_profiles); $i++): 
                                if(!empty($social_profiles[$i]['link'])):
                                        echo '<li><a href="'. $social_profiles[$i]['link'].'" target="_blank"><i class="fa '. $social_profiles[$i]['fa_code'].'" aria-hidden="true"></i>
                </a></li>';
                                endif;
                        endfor; 
                ?>
                </ul>
                <?php endif; 
        }
        //add_action('unysonplus_navbar_right','unysonplus_social_profiles');
}


if(! function_exists('unysonplus_header_info')){
        function unysonplus_header_info() { ?>
        <?php $header_info = fw_get_db_settings_option('header_info'); 
                if ($header_info['content']):?>
                <div class="float-lg-end"><?php 
                        echo $header_info['content']; ?>
                </div><?php 
        endif;
        }
}


if(! function_exists('unysonplus_inline_info')) :
/**
 * Main Menu
 */
function unysonplus_inline_info() {
        $header_menu    = fw_get_db_settings_option('header_menu');
        if($header_menu['inline_info']['selected'] == 'text') {
                $inline_info_class = array();
                $inline_info_class[] = 'info float-end';
                $inline_info_class[] = $header_menu['inline_info']['text']['color'];
                echo '<div '. fw_attr_to_html(array('class' => join( ' ', $inline_info_class ))) .'>'.$header_menu['inline_info']['text']['content'].'</div>';
        }
}
//add_action('unysonplus_menu','unysonplus_inline_info');
endif;




/**
 * Legacy unysonplus_back_to_top() removed in v2.1.x.
 * Use Theme Settings → Miscellaneous → Scroll to Top to enable the
 * floating button. The inline footer-builder back_to_top element
 * (placed via the Unyson footer builder) also still works.
 */


if(!function_exists('unysonplus_theme_mods')) :
  /*
   * Theme mods
   */
  function unysonplus_theme_mods() {
    $theme_layout = fw_get_db_settings_option('theme_layout'); 
                if( isset($theme_layout['layout']['selected']) && ($theme_layout['layout']['selected'] == 'container')){
                        $box_class = esc_attr( unysonplus_fw_container_class( $theme_layout['layout']['selected'] ) );
                        $box_container_start = '<box '. fw_attr_to_html( array('class' => $box_class) ) .'>';
      set_theme_mod( 'box_container_start', $box_container_start );
                        set_theme_mod( 'box_container_end', '</box>' );
                }else{
            set_theme_mod( 'box_container_start', '' );
                        set_theme_mod( 'box_container_end', '' ); 
    }
  }
  add_action( 'wp', 'unysonplus_theme_mods' );
endif;


// Add Featured Images in Admin columns
function posts_columns($defaults)
{
    $defaults['post_thumbs'] = __('Thumbs');
    return $defaults;
}
add_filter('manage_posts_columns', 'posts_columns', 5);

function posts_custom_columns($column_name, $id)
{
    if ($column_name === 'post_thumbs')
    {
        echo the_post_thumbnail(array(
            80,
            60
        ));
    }
}
add_action('manage_posts_custom_column', 'posts_custom_columns', 5, 2);

/**
 * Mega Menu — feed the extension's front-end behavior config from the
 * "Header → Mega Menu → Animation & Behavior" settings. Only the JS-driven
 * bits go here (open-on-hover vs click); animation/speed/hover-delay are pure
 * CSS via the --mm-* tokens in theme-vars.php.
 */
function unysonplus_megamenu_frontend_config( $config ) {
	if ( ! function_exists( 'fw_get_db_settings_option' ) ) {
		return $config;
	}
	$mega = fw_get_db_settings_option( 'mega_menu', array() );
	if ( is_array( $mega ) && ! empty( $mega['mm_open_on'] ) && in_array( $mega['mm_open_on'], array( 'hover', 'click' ), true ) ) {
		$config['openOn'] = $mega['mm_open_on'];
	}
	return $config;
}
add_filter( 'fw:ext:megamenu:frontend-config', 'unysonplus_megamenu_frontend_config' );