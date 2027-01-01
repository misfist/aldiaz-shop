<?php
/**
 * Hooks
 *
 * @package Al_Diaz_Shop
 */

namespace Al_Diaz_Shop;

/**
 * Remove the default color palette from the generated CSS variables.
 *
 * @since 0.1.0
 *
 * @param \WP_Theme_JSON_Data $theme_json Default theme.json data.
 *
 * @return \WP_Theme_JSON_Data Default data without the palette.
 */
function remove_default_palette( \WP_Theme_JSON_Data $theme_json ): \WP_Theme_JSON_Data {
	$data = $theme_json->get_data();

	$data['settings']['color']['palette'] = array();

	$updated = $theme_json->update_with( $data );

	return $updated;
}
add_filter( 'wp_theme_json_data_default', __NAMESPACE__ . '\remove_default_palette' );

/**
 * Add custom classes to the array of body classes.
 *
 * @since 0.1.0
 *
 * @param string[] $classes Classes for the body element.
 *
 * @return string[] Body classes.
 */
function body_classes( array $classes ): array {
	if ( wp_is_mobile() ) {
		$classes[] = 'mobile';
	}

	if ( is_singular() ) {
		$classes[] = 'page-' . get_post_field( 'post_name', get_queried_object_id() );
	}

	if ( is_singular() && ! is_front_page() ) {
		$classes[] = 'single-' . get_post_type();
	}

	if ( is_singular() && is_front_page() ) {
		$classes[] = 'front-page';
	}

	$vendor = get_query_var( 'vendor_shop' );
	if ( '' !== $vendor ) {
		$classes[] = 'vendor-shop';
		$classes[] = 'vendor-' . $vendor;
	}

	return $classes;
}
add_filter( 'body_class', __NAMESPACE__ . '\body_classes' );

/*
 * Adds custom classes to the array of post classes.
 *
 * @param array $classes blasses for the post element.
 * @return array body classes.
 */
function post_classes( $classes, $class, $post_id ): array {

	$post_formats = array(
		'video',
		'audio',
		'image',
		'reprint',
		'quote',
	);
	foreach ( $post_formats as $format ) {
		if ( ( $format === get_post_format( $post_id ) || has_term( $format, 'article_type', $post_id ) ) &&
			in_array( 'format-' . $format, $classes )
		) {
			$classes[] = 'format-' . $format;
		}
	}

	return $classes;
}
add_filter( 'post_class', __NAMESPACE__ . '\post_classes', 10, 3 );