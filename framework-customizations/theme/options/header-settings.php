<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = [
	'header_settings_container' => [
		'title'   => __( 'Header', 'unysonplus' ),
		'type'    => 'tab',
		'options' => [
			'header' => [
				'title'   => __( 'Header Settings', 'unysonplus' ),
				'type'    => 'box',
				'options' => [
					// Live preview of the real header, rendered with the current (pending) settings.
					// Value-less; sits above the sub-tabs so it stays visible whichever one is open.
					'header_preview' => [
						'type'  => 'header-preview',
						'label' => false,
						'desc'  => false,
					],
					'tab_options' => [
						'title'   => __( 'Identity', 'unysonplus' ),
						'type'    => 'tab',
						'options' => [
							'tab_options_box' => [
								'title'   => __( 'Site Identity', 'unysonplus' ),
								'type'    => 'box',
								'options' => [
									fw()->theme->get_options( 'header-identity' ),
								],
							],
						],
					],
					'tab_layout' => [
						'title'   => __( 'Layout', 'unysonplus' ),
						'type'    => 'tab',
						'options' => [
							'header_layout_box' => [
								'title'   => __( 'Layout Settings', 'unysonplus' ),
								'type'    => 'box',
								'options' => [
									fw()->theme->get_options( 'header-layout' ),
								],
							],
						],
					],
					'tab_mobile' => [
						'title'   => __( 'Mobile & Tablet', 'unysonplus' ),
						'type'    => 'tab',
						'options' => [
							'header_mobile_box' => [
								'title'   => __( 'Mobile & Tablet', 'unysonplus' ),
								'type'    => 'box',
								'options' => [
									fw()->theme->get_options( 'header-mobile' ),
								],
							],
						],
					],
					'tab_menu' => [
						'title'   => __( 'Menu', 'unysonplus' ),
						'type'    => 'tab',
						'options' => [
							'header_menu_box' => [
								'title'   => __( 'Navigation Menu', 'unysonplus' ),
								'type'    => 'box',
								'options' => [
									fw()->theme->get_options( 'header-menu' ),
								],
							],
						],
					],
					'tab_topbar' => [
						'title'   => __( 'Top Bar', 'unysonplus' ),
						'type'    => 'tab',
						'options' => [
							'header_topbar_box' => [
								'title'   => __( 'Top Bar', 'unysonplus' ),
								'type'    => 'box',
								'options' => [
									fw()->theme->get_options( 'header-topbar' ),
								],
							],
						],
					],
					'tab_main' => [
						'title'   => __( 'Main Header', 'unysonplus' ),
						'type'    => 'tab',
						'options' => [
							'header_main_box' => [
								'title'   => __( 'Main Header', 'unysonplus' ),
								'type'    => 'box',
								'options' => [
									fw()->theme->get_options( 'header-main' ),
								],
							],
						],
					],
					'tab_bottombar' => [
						'title'   => __( 'Bottom Bar', 'unysonplus' ),
						'type'    => 'tab',
						'options' => [
							'header_bottombar_box' => [
								'title'   => __( 'Bottom Bar', 'unysonplus' ),
								'type'    => 'box',
								'options' => [
									fw()->theme->get_options( 'header-bottombar' ),
								],
							],
						],
					],
				]
			],
		]
	]
];

/**
 * Mega Menu sub-tab — inserted directly after the "Menu" sub-tab, but ONLY when
 * the Mega Menu extension is active (its options are meaningless otherwise).
 * Backed by the header-mega-menu.php leaf (storage key `mega_menu`).
 */
if ( function_exists( 'fw_ext' ) && fw_ext( 'megamenu' ) ) {
	$mega_tab = [
		'title'   => __( 'Mega Menu', 'unysonplus' ),
		'type'    => 'tab',
		'options' => [
			'header_mega_menu_box' => [
				'title'   => __( 'Mega Menu', 'unysonplus' ),
				'type'    => 'box',
				'options' => [
					fw()->theme->get_options( 'header-mega-menu' ),
				],
			],
		],
	];

	// Splice it in right after 'tab_menu' so it sits next to the Menu sub-tab.
	$header_opts = $options['header_settings_container']['options']['header']['options'];
	$rebuilt     = [];
	foreach ( $header_opts as $key => $val ) {
		$rebuilt[ $key ] = $val;
		if ( $key === 'tab_menu' ) {
			$rebuilt['tab_mega_menu'] = $mega_tab;
		}
	}
	$options['header_settings_container']['options']['header']['options'] = $rebuilt;
}