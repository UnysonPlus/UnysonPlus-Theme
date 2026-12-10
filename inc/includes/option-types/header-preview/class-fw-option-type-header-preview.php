<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }

/**
 * `header-preview` option type — a LIVE preview of the REAL site chrome (the header OR the footer),
 * shown at the top of Theme Settings → Header / Footer so the chrome can be judged without saving +
 * viewing the front end.
 *
 * One type serves both parts: set `'part' => 'footer'` on the option (defaults to 'header').
 *
 * SAFETY BY DESIGN (same class as the Motion Gallery `gallery-3d-preview`):
 *   - VALUE-LESS. `_render()` emits an iframe host; it reads NO saved value, stores NONE
 *     (`_get_value_from_input` returns null). Nothing to migrate, nothing to corrupt.
 *   - PURELY ADDITIVE — changes no existing option's type or shape.
 *   - All logic is client-side (header-preview.js) + a value-less front-end render route. If the
 *     JS throws you get an empty frame, never a broken options-render AJAX.
 *
 * The preview is the GENUINE chrome: header-preview.js collects the current tab's option values,
 * posts them to admin-ajax, and the server renders the real header/footer template with those
 * PENDING values merged over the saved settings (never persisted), returning a front-end URL the
 * iframe loads. Because it is a real front-end request its `wp_head()` enqueues the exact chrome
 * CSS/JS, so the preview can never drift from the live site. See inc/includes/header-preview.php.
 */
class FW_Option_Type_Header_Preview extends FW_Option_Type {

	public function _init() {}

	public function get_type() {
		return 'header-preview';
	}

	/**
	 * @internal
	 */
	protected function _enqueue_static( $id, $option, $data ) {
		$ver = wp_get_theme( get_template() )->get( 'Version' );
		if ( empty( $ver ) ) { $ver = '1.0'; }

		wp_enqueue_style(
			'upw-header-preview',
			get_template_directory_uri() . '/assets/css/header-preview.css',
			array(),
			$ver
		);
		wp_enqueue_script(
			'upw-header-preview',
			get_template_directory_uri() . '/assets/js/header-preview.js',
			array( 'jquery', 'fw-events' ),
			$ver,
			true
		);
		wp_localize_script( 'upw-header-preview', 'upwHeaderPreview', array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'upw_header_preview' ),
			'action'  => 'upw_header_preview_render',
			'l10n'    => array(
				'loading' => __( 'Rendering preview…', 'unysonplus' ),
				'failed'  => __( 'Preview could not load. Save and view the site to check.', 'unysonplus' ),
			),
		) );
	}

	/**
	 * Value-less: an iframe host the JS drives, plus a device toggle.
	 * @internal
	 */
	protected function _render( $id, $option, $data ) {
		$part = ( ! empty( $option['part'] ) && 'footer' === $option['part'] ) ? 'footer' : 'header';

		if ( 'footer' === $part ) {
			$title = __( 'Live footer preview', 'unysonplus' );
			$note  = __( 'Your real footer, rendered live as you change the settings below.', 'unysonplus' );
			// CSS id substring that identifies the Footer settings panel (see footer-settings.php).
			$panel = 'footer_container';
		} else {
			$title = __( 'Live header preview', 'unysonplus' );
			$note  = __( 'Your real header, rendered live as you change the settings below. Sticky and overlay behaviours show their resting state here — open the live site to see them move.', 'unysonplus' );
			$panel = 'header_settings';
		}

		return ''
			. '<div class="upw-hdr-preview" data-upw-hdr-preview data-part="' . esc_attr( $part ) . '" data-panel="' . esc_attr( $panel ) . '">'
			. '<div class="upw-hdr-preview__bar">'
			. '<span class="upw-hdr-preview__label"><span class="dashicons dashicons-visibility" aria-hidden="true"></span>' . esc_html( $title ) . '</span>'
			. '<span class="upw-hdr-preview__devices" role="group" aria-label="' . esc_attr__( 'Preview width', 'unysonplus' ) . '">'
			. '<button type="button" class="is-active" data-dev="desktop">' . esc_html__( 'Desktop', 'unysonplus' ) . '</button>'
			. '<button type="button" data-dev="tablet">' . esc_html__( 'Tablet', 'unysonplus' ) . '</button>'
			. '<button type="button" data-dev="mobile">' . esc_html__( 'Mobile', 'unysonplus' ) . '</button>'
			. '</span>'
			. '</div>'
			. '<div class="upw-hdr-preview__stage" data-dev="desktop">'
			. '<div class="upw-hdr-preview__frame-wrap">'
			. '<iframe class="upw-hdr-preview__frame" title="' . esc_attr( $title ) . '" scrolling="no" loading="lazy"></iframe>'
			. '<div class="upw-hdr-preview__state" aria-hidden="true"></div>'
			. '</div>'
			. '</div>'
			. '<p class="upw-hdr-preview__note">' . esc_html( $note ) . '</p>'
			. '</div>';
	}

	/**
	 * Stores nothing.
	 * @internal
	 */
	protected function _get_value_from_input( $option, $input_value ) {
		return null;
	}

	protected function _get_defaults() {
		// Value-less, but the framework requires a 'value' key in the defaults.
		return array( 'value' => null, 'part' => 'header' );
	}
}

FW_Option_Type::register( 'FW_Option_Type_Header_Preview' );
