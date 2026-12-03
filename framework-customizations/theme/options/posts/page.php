<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/*
 * Per-page settings — one consolidated "Page Settings" postbox under the
 * builder, laid out as tabs that MIRROR the global Pages tab
 * (Theme Settings → Pages): Layout / Page Title-Hero / Header & Footer /
 * Elements / General / Custom Code. Every field defaults to a "Global /
 * inherit" value so an untouched page follows the site-wide cascade
 * (unysonplus_resolve_layout / unysonplus_pages_get); a page only diverges
 * where the editor deliberately overrides.
 *
 * The option IDs are unchanged from when these lived in separate side/normal
 * meta boxes, so existing saved post meta and the runtime consumers
 * (inc/includes/layout.php for the hero header + layout cascade,
 * inc/hooks.php + template-parts/header-builder.php for header behavior,
 * framework dynamic-css for page_custom_css) keep working.
 */

if ( ! function_exists( 'unysonplus_page_meta_color' ) ) :
	/**
	 * Compact color-preset field for the per-page meta, guarded so the theme
	 * still loads if the shortcodes styling helper is absent. Falls back to a
	 * plain color-picker (whose stored string the resolvers tolerate).
	 */
	function unysonplus_page_meta_color( $label, $desc = '', $kind = 'bg', $picker = 'color-picker' ) {
		if ( function_exists( 'sc_color_field_compact' ) ) {
			return sc_color_field_compact( array(
				'label'  => $label,
				'desc'   => $desc,
				'kind'   => $kind,
				'picker' => $picker,
			) );
		}
		return array( 'label' => $label, 'desc' => $desc, 'type' => $picker, 'value' => '' );
	}
endif;

/* Image-picker choices for the layout diagrams (labels baked into the SVGs);
   matches Pages → Layout + General → Sidebar. Stored value stays the plain key. */
$upw_layout_svg = get_template_directory_uri() . '/assets/svg/layout';
$upw_layout_picker = function ( array $pairs, $small = 104, $large = 150 ) use ( $upw_layout_svg ) {
	$out = [];
	foreach ( $pairs as $value => $file ) {
		$out[ $value ] = [
			'small' => [ 'height' => $small, 'src' => $upw_layout_svg . '/' . $file ],
			'large' => [ 'height' => $large, 'src' => $upw_layout_svg . '/' . $file ],
		];
	}
	return $out;
};

/* --- Layout -----------------------------------------------------------
 * Grouped (show_borders => false) so each cluster reads as one borderless
 * panel: the two structure pickers, then the page background trio. Groups
 * flatten on save, so the stored meta keys (sidebar_override, content_width,
 * page_bg_*) are unchanged and every runtime consumer keeps working. */
$layout_options = [
	'grp_layout_structure' => [
		'type'         => 'group',
		'show_borders' => false,
		'options'      => [
			'sidebar_override' => [
				'label'   => __( 'Sidebar Position', 'unysonplus' ),
				'desc'    => __( 'Override the sidebar for this page only. "Global" follows the template / Pages default.', 'unysonplus' ),
				'type'    => 'image-picker',
				'value'   => 'default',
				'choices' => $upw_layout_picker( [
					'default' => 'sb-inherit.svg',
					'none'    => 'sb-none.svg',
					'left'    => 'sb-left.svg',
					'right'   => 'sb-right.svg',
				] ),
			],
			'content_width' => [
				'label'   => __( 'Content Width', 'unysonplus' ),
				'type'    => 'image-picker',
				'value'   => 'default',
				'choices' => $upw_layout_picker( [
					'default' => 'cw-global.svg',
					'narrow'  => 'cw-narrow.svg',
					'wide'    => 'cw-wide.svg',
					'full'    => 'cw-full.svg',
				] ),
			],
		],
	],
	'grp_layout_background' => [
		'type'         => 'group',
		'show_borders' => false,
		'options'      => [
			// Colour mode (roadmap 8d): this page in one of Theme Settings → Colors → Colour Modes. Stored as the
			// `color_mode` post option; the plugin prints it on <html> as data-fw-mode (presets/color-modes.php).
			'color_mode' => function_exists( 'unysonplus_color_mode_option' )
				? unysonplus_color_mode_option( __( 'Show this page in one of the Colour Modes set in Theme Settings → Colors (for example Dark).', 'unysonplus' ), __( 'Same as the site', 'unysonplus' ) )
				: [ 'type' => 'hidden', 'value' => '' ],
			'page_bg_color' => unysonplus_page_meta_color(
				__( 'Page Background Color', 'unysonplus' ),
				__( 'Leave on the preset "Default" to inherit the site background.', 'unysonplus' ),
				'bg'
			),
			'page_bg_image' => [
				'label' => __( 'Page Background Image', 'unysonplus' ),
				'type'  => 'upload',
				'value' => [],
			],
			'page_bg_image_fixed' => [
				'label'        => __( 'Fixed background image', 'unysonplus' ),
				'desc'         => __( 'Pin the page background image so the content scrolls over it (parallax feel). Ignored on touch devices, where fixed backgrounds jump.', 'unysonplus' ),
				'type'         => 'switch',
				'value'        => 'no',
				'right-choice' => [ 'value' => 'yes', 'label' => __( 'Yes', 'unysonplus' ) ],
				'left-choice'  => [ 'value' => 'no',  'label' => __( 'No',  'unysonplus' ) ],
			],
		],
	],
];

/* --- Page Title / Hero ------------------------------------------------
 * Grouped into image, overlay and title clusters (borderless panels). */
$hero_header_options = [
	'grp_hero_image' => [
		'type'         => 'group',
		'show_borders' => false,
		'options'      => [
			'header_image' => [
				'label' => __( 'Header Image', 'unysonplus' ),
				'desc'  => __( 'Full-width banner image at the top of the page. Empty inherits the global Pages → Page Title / Hero image.', 'unysonplus' ),
				'type'  => 'upload',
				'value' => [],
			],
			'header_height' => [
				'label'   => __( 'Header Height', 'unysonplus' ),
				'type'    => 'radio',
				'value'   => 'auto',
				'choices' => [
					'auto'       => __( 'Global', 'unysonplus' ),
					'small'      => __( 'Small (220px)', 'unysonplus' ),
					'medium'     => __( 'Medium (380px)', 'unysonplus' ),
					'large'      => __( 'Large (560px)', 'unysonplus' ),
					'fullscreen' => __( 'Fullscreen (100vh)', 'unysonplus' ),
				],
			],
		],
	],
	'grp_hero_overlay' => [
		'type'         => 'group',
		'show_borders' => false,
		'options'      => [
			'header_overlay_color' => unysonplus_page_meta_color(
				__( 'Overlay Color', 'unysonplus' ),
				__( 'Tint over the header image. Preset "Default" inherits the global hero overlay.', 'unysonplus' ),
				'bg',
				'rgba-color-picker'
			),
			'header_overlay_opacity' => [
				'label'      => __( 'Overlay Opacity', 'unysonplus' ),
				'desc'       => __( '0 = inherit global, otherwise 0 transparent → 100 opaque.', 'unysonplus' ),
				'type'       => 'slider',
				'value'      => 0,
				'properties' => [ 'min' => 0, 'max' => 100, 'step' => 5 ],
			],
		],
	],
	'grp_hero_title' => [
		'type'         => 'group',
		'show_borders' => false,
		'options'      => [
			'hide_page_title' => [
				'label' => __( 'Hide Page Title', 'unysonplus' ),
				'type'  => 'checkbox',
				'value' => false,
				'text'  => __( 'Yes', 'unysonplus' ),
			],
			'header_content_position' => [
				'label'   => __( 'Title Position', 'unysonplus' ),
				'type'    => 'image-picker',
				'value'   => 'default',
				'choices' => $upw_layout_picker( [
					'default' => 'tp-global.svg',
					'top'     => 'tp-top.svg',
					'center'  => 'tp-center.svg',
					'bottom'  => 'tp-bottom.svg',
				] ),
			],
			'title_icon' => [
				'label' => __( 'Title Icon', 'unysonplus' ),
				'desc'  => __( 'Icon shown before the page title. Pick an icon font, emoji, SVG, or upload an image. Leave empty for no icon.', 'unysonplus' ),
				'type'  => 'icon',
			],
		],
	],
];

/* --- Header & Footer --------------------------------------------------
 * Header behavior in one group, the two footer toggles in another. */
$header_footer_options = [
	'grp_hf_header' => [
		'type'         => 'group',
		'show_borders' => false,
		'options'      => [
			'page_header' => [
				'label'   => __( 'Header', 'unysonplus' ),
				'desc'    => __( 'How the site header behaves on this page.', 'unysonplus' ),
				'type'    => 'select',
				'value'   => '',
				'choices' => [
					''            => __( 'Global (default header)', 'unysonplus' ),
					'transparent' => __( 'Transparent (overlays the first section)', 'unysonplus' ),
					'd-none'      => __( 'Hidden (no header on this page)', 'unysonplus' ),
				],
			],
		],
	],
	'grp_hf_footer' => [
		'type'         => 'group',
		'show_borders' => false,
		'options'      => [
			'hide_site_footer' => [
				'label'        => __( 'Hide Site Footer', 'unysonplus' ),
				'desc'         => __( 'Remove the whole footer on this page.', 'unysonplus' ),
				'type'         => 'switch',
				'value'        => 'no',
				'right-choice' => [ 'value' => 'yes', 'label' => __( 'Yes', 'unysonplus' ) ],
				'left-choice'  => [ 'value' => 'no',  'label' => __( 'No',  'unysonplus' ) ],
			],
			'hide_footer_widgets' => [
				'label'        => __( 'Hide Footer Widgets', 'unysonplus' ),
				'desc'         => __( 'Keep the footer bar but drop its widget area on this page.', 'unysonplus' ),
				'type'         => 'switch',
				'value'        => 'no',
				'right-choice' => [ 'value' => 'yes', 'label' => __( 'Yes', 'unysonplus' ) ],
				'left-choice'  => [ 'value' => 'no',  'label' => __( 'No',  'unysonplus' ) ],
			],
		],
	],
];

/* --- Elements ---------------------------------------------------------
 * The per-page element visibility toggles read as one borderless panel. */
$elements_options = [
	'grp_elements' => [
		'type'         => 'group',
		'show_borders' => false,
		'options'      => [
			'hide_featured_image' => [
				'label'        => __( 'Hide Featured Image', 'unysonplus' ),
				'type'         => 'switch',
				'value'        => 'no',
				'right-choice' => [ 'value' => 'yes', 'label' => __( 'Yes', 'unysonplus' ) ],
				'left-choice'  => [ 'value' => 'no',  'label' => __( 'No',  'unysonplus' ) ],
			],
			'show_breadcrumbs' => [
				'label'   => __( 'Show Breadcrumbs', 'unysonplus' ),
				'type'    => 'select',
				'value'   => 'default',
				'choices' => [
					'default' => __( 'Global', 'unysonplus' ),
					'yes'     => __( 'Yes', 'unysonplus' ),
					'no'      => __( 'No', 'unysonplus' ),
				],
			],
			'show_comments' => [
				'label'   => __( 'Show Comments', 'unysonplus' ),
				'type'    => 'select',
				'value'   => 'default',
				'choices' => [
					'default' => __( 'Global', 'unysonplus' ),
					'yes'     => __( 'Yes', 'unysonplus' ),
					'no'      => __( 'No', 'unysonplus' ),
				],
			],
		],
	],
];

/* --- Custom Code ------------------------------------------------------
 * The two code editors read as one borderless panel. */
$custom_code_options = [
	'grp_custom_code' => [
		'type'         => 'group',
		'show_borders' => false,
		'options'      => [
			'page_custom_css' => [
				'label' => __( 'Custom CSS (this page only)', 'unysonplus' ),
				'desc'  => __( 'Emitted inline in &lt;head&gt;. Loaded only on this page.', 'unysonplus' ),
				'type'  => 'code-editor',
				'value' => '',
				'mode'  => 'css', // top-level key the code-editor option type reads
			],
			'page_custom_js' => [
				'label' => __( 'Custom JS (this page only)', 'unysonplus' ),
				'desc'  => __( 'Emitted inline before &lt;/body&gt;. Loaded only on this page.', 'unysonplus' ),
				'type'  => 'code-editor',
				'value' => '',
				'mode'  => 'javascript',
			],
		],
	],
];

/* --- Animations (page-wide) ------------------------------------------- *
 * The Animation Engine "Add Animation" card stack (same inserter as shortcodes), scoped to the page/body and
 * limited to page-appropriate modules: Entrance, Scroll Motion, and Backgrounds. Built by the plugin helper
 * upw_page_animation_fields(). Plus a fixed/scroll toggle for the page-wide Background. Needs animation-engine. */
$bg_fixed_field = [
	'page_bg_fixed' => [
		'label'        => __( 'Background — fixed behind content', 'unysonplus' ),
		'desc'         => __( 'For a page-wide Background effect above: pin it to the viewport so sections scroll over a still scene (recommended). Off = it scrolls with the page.', 'unysonplus' ),
		'type'         => 'switch',
		'value'        => 'yes',
		'right-choice' => [ 'value' => 'yes', 'label' => __( 'Yes', 'unysonplus' ) ],
		'left-choice'  => [ 'value' => 'no',  'label' => __( 'No', 'unysonplus' ) ],
	],
];

/* --- Page Background — a SELECTABLE page-wide scene ------------------- *
 * A single picker: None or "Custom (WebGL scene)". Picking Custom reveals the Scene DOM + Scene code editors
 * and runs a page-wide canvas/three.js scene behind ALL content (the theme loads three.js r149, injects the
 * scaffold + code, and exposes window.upwScrollProgress + a 'upw:scroll' event so the scene binds to scroll).
 * Admin-only (raw code, requires unfiltered_html). Page-only — a full-viewport scene has no per-element sense.
 * Mirrors the Preloader → Custom (code) pattern: a Custom tile alongside the built-in options. */
$webgl_fields = [
	'page_webgl' => [
		'type'         => 'multi-picker',
		'label'        => __( 'Page Background — WebGL scene', 'unysonplus' ),
		'desc'         => __( 'Choose a custom canvas / three.js scene to render behind the whole page. three.js (r149) is loaded for you. Admin-only.', 'unysonplus' ),
		'popover'      => true,
		'show_borders' => false,
		'value'        => [ 'mode' => 'none' ],
		'picker'       => [
			'mode' => [
				'type'    => 'image-picker',
				'label'   => false,
				'value'   => 'none',
				'choices' => $upw_layout_picker( [
					'none'   => 'scene-none.svg',
					'custom' => 'scene-webgl.svg',
				] ),
			],
		],
		'choices' => [
			'custom' => [
				'scaffold' => [
					'label' => __( 'Scene DOM (optional)', 'unysonplus' ),
					'desc'  => __( 'Hidden markup the scene needs — including its canvas, e.g. <code>&lt;canvas id="gl" style="position:fixed;inset:0;z-index:-1;pointer-events:none"&gt;&lt;/canvas&gt;</code>. Injected before the code runs.', 'unysonplus' ),
					'type'  => 'code-editor',
					'mode'  => 'htmlmixed',
					'value' => '',
				],
				'code' => [
					'label' => __( 'Scene code (JS)', 'unysonplus' ),
					'desc'  => __( 'The scene JavaScript. Runs after three.js + the Scene DOM are ready. Bind to scroll via the <code>upw:scroll</code> event or <code>window.upwScrollProgress</code> (0–1).', 'unysonplus' ),
					'type'  => 'code-editor',
					'mode'  => 'js',
					'value' => '',
				],
			],
		],
	],
];

/* The page-wide Background fields (fixed toggle + WebGL scene picker) read as one
   borderless panel; the Animation Engine inserter above keeps its own card layout. */
$page_bg_group = [
	'grp_page_background' => [
		'type'         => 'group',
		'show_borders' => false,
		'options'      => array_merge( $bg_fixed_field, $webgl_fields ),
	],
];

$animation_options = ( function_exists( 'upw_page_animation_fields' ) && upw_page_animation_fields() )
	? array_merge( upw_page_animation_fields(), $page_bg_group )
	: array_merge(
		[
			'page_anim_notice' => [
				'type'  => 'html',
				'label' => __( 'Page Animations', 'unysonplus' ),
				'html'  => '<em>' . esc_html__( 'Activate the Animation Engine extension to add page-wide animations (Entrance, Scroll Motion, Background) here.', 'unysonplus' ) . '</em>',
			],
		],
		[ 'grp_page_background' => [ 'type' => 'group', 'show_borders' => false, 'options' => $webgl_fields ] ]
	);

$options = [
	// One postbox under the builder; tabs mirror the global Pages tab so the
	// per-page overrides read as "the same knobs, for this page only".
	'page_main_settings' => [
		'title'    => __( 'Page Settings', 'unysonplus' ),
		'type'     => 'box',
		'context'  => 'normal',
		'priority' => 'default',
		'options'  => [
			'tab_layout' => [
				'title'   => __( 'Layout', 'unysonplus' ),
				'type'    => 'tab',
				'options' => $layout_options,
			],
			'tab_hero_header' => [
				'title'   => __( 'Page Title / Hero', 'unysonplus' ),
				'type'    => 'tab',
				'options' => $hero_header_options,
			],
			'tab_header_footer' => [
				'title'   => __( 'Header / Footer', 'unysonplus' ),
				'type'    => 'tab',
				'options' => $header_footer_options,
			],
			'tab_elements' => [
				'title'   => __( 'Elements', 'unysonplus' ),
				'type'    => 'tab',
				'options' => $elements_options,
			],
			'tab_animations' => [
				'title'   => __( 'Animations', 'unysonplus' ),
				'type'    => 'tab',
				'options' => $animation_options,
			],
			'tab_general' => [
				'title'   => __( 'General', 'unysonplus' ),
				'type'    => 'tab',
				'options' => [
					fw()->theme->get_options( 'page-options' ),
				],
			],
			'tab_custom_code' => [
				'title'   => __( 'Custom Code', 'unysonplus' ),
				'type'    => 'tab',
				'options' => $custom_code_options,
			],
		],
	],
];
