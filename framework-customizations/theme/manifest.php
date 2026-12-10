<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$manifest = array();

$manifest['id'] = 'unysonplus';

// Extensions auto-activated on plugin install (FW activates these + their
// parents). Keep this lean — only the editing essentials. Everything else
// stays available for the user to enable from Unyson+ → Extensions on demand.
// ('page-builder' and 'wp-shortcodes' pull in their hidden parent 'shortcodes'.)
$manifest['supported_extensions'] = array(
	'page-builder'    => array(),
	'wp-shortcodes'   => array(),
	'theme-builder'   => array(),
	'asset-optimizer' => array(),
	'live-editor'     => array(),
	'snippets'        => array(),
	'seo'             => array(),
	// Not an editing tool, deliberately in the list anyway: the Admin Skin is
	// what makes a fresh install LOOK like Unyson+ rather than stock wp-admin,
	// so a site that skips it never sees the product's own face. It is also
	// the one extension a user cannot discover by needing it -- nothing on a
	// page is missing without it.
	//
	// NOTE this list is NOT the Extensions catalogue. The catalogue lives in
	// the plugin (framework/core/components/extensions/manager/available-extensions.php)
	// and only governs what can be found and installed BY HAND; this one drives
	// "Install Compatible Extensions" on a new site. Adding an extension to the
	// catalogue alone leaves it out of first-run setup, which is exactly how
	// the Admin Skin came to be missing from it.
	'admin-skin'      => array(),
);
