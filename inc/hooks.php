<?php
/**
 * Hooks
 *
 * @package Al_Diaz_Shop
 */

namespace Al_Diaz_Shop;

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

	return $classes;
}
add_filter( 'body_class', __NAMESPACE__ . '\body_classes' );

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

/*
 * Adds custom classes to the array of post classes.
 *
 * @param array $classes blasses for the post element.
 * @return array body classes.
 */
function post_classes( $classes, $class, $post_id ): array {

	// if( wp_is_serving_rest_request() || is_archive() ) {
	// 	$classes[] = 'card';
	// }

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

const FEATURED_PRODUCTS_CLASS = 'featured-products';

/**
 * Modify Post Template Markup
 * 
 * @since 0.1.1
 *
 * @param string $block_content
 * @return string
 */
function add_card_class( string $block_content ): string {
	$processor = new \WP_HTML_Tag_Processor( $block_content );

	// The first tag is the list. A list with the featured products class is left alone.
	if ( $processor->next_tag() && $processor->has_class( FEATURED_PRODUCTS_CLASS ) ) {
		return $block_content;
	}

	while ( $processor->next_tag( 'li' ) ) {
		if ( $processor->has_class( 'wp-block-post' ) || $processor->has_class( 'wc-block-product' ) ) {
			$processor->add_class( 'card' );
		}
	}

	$updated = $processor->get_updated_html();

	return $updated;
}
add_filter( 'render_block_core/post-template', __NAMESPACE__ . '\add_card_class' );
add_filter( 'render_block_woocommerce/product-template', __NAMESPACE__ . '\add_card_class' );

/**
 * Show only the comment text in a product review.
 *
 * Removes the avatar, the rating, and the author and date.
 *
 * @since 0.1.1
 *
 * @return void
 */
function simplify_product_review(): void {
	remove_action( 'woocommerce_review_before', 'woocommerce_review_display_gravatar', 10 );
	remove_action( 'woocommerce_review_before_comment_meta', 'woocommerce_review_display_rating', 10 );
	remove_action( 'woocommerce_review_meta', 'woocommerce_review_display_meta', 10 );
}
add_action( 'init', __NAMESPACE__ . '\simplify_product_review' );

/**
 * Make the product visibility taxonomy public and expose it to the REST API.
 *
 * The taxonomy holds the featured designation. The editor's taxonomy filter
 * only offers taxonomies that are public and in the REST API. WooCommerce
 * keeps show_ui, show_in_nav_menus and rewrite off, and they are not changed.
 *
 * @since 0.1.1
 *
 * @param array $args Arguments the taxonomy is registered with.
 *
 * @return array Arguments with the taxonomy public and in REST.
 */
function expose_product_visibility( array $args ): array {
	$args['public']       = true;
	$args['show_in_rest'] = true;

	return $args;
}
add_filter( 'woocommerce_taxonomy_args_product_visibility', __NAMESPACE__ . '\expose_product_visibility' );