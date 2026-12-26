<?php
/**
 * Enqueue scripts and styles
 *
 * @package Al_Diaz_Shop
 */

namespace Al_Diaz_Shop;

const STYLE_HANDLE         = 'aldiaz-shop-style';
const SCRIPT_HANDLE        = 'aldiaz-shop-scripts';
const INTERACTIVITY_HANDLE = 'aldiaz-shop-interactivity';

/**
 * Enqueue the front-end styles, scripts and interactivity module.
 *
 * Does nothing until `yarn build` has created the build directory.
 *
 * @since 0.1.0
 *
 * @return void
 */
function enqueue_assets(): void {
	$directory  = get_template_directory();
	$uri        = get_template_directory_uri();
	$asset_file = $directory . '/build/index.asset.php';

	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = include $asset_file;

	$interactivity_dependencies = array(
		array(
			'id'     => '@wordpress/interactivity',
			'import' => 'static',
		),
	);

	wp_enqueue_style(
		STYLE_HANDLE,
		$uri . '/build/index.css',
		array(),
		$asset['version']
	);

	wp_enqueue_script(
		SCRIPT_HANDLE,
		$uri . '/build/index.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);

	wp_enqueue_script_module(
		INTERACTIVITY_HANDLE,
		$uri . '/build/interactivity.js',
		$interactivity_dependencies,
		$asset['version']
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_assets' );
