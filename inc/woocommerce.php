<?php
/**
 * Woocommerce
 *
 * @package Al_Diaz_Shop
 */

namespace Al_Diaz_Shop;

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
 * Wrap the "Sold By" text in an element so it can be styled.
 *
 * @since 0.1.4
 *
 * @param string $template The sprintf template for the "Sold By" text.
 *
 * @return string The template inside a span.
 */
function wrap_vendor_sold_by( string $template ): string {
	$wrapper_class = 'wcvendors_sold_by';

	$wrapped = '<div class="' . esc_attr( $wrapper_class ) . '">' . $template . '</div>';

	return $wrapped;
}
add_filter( 'wcvendors_cart_sold_by_meta_template', __NAMESPACE__ . '\wrap_vendor_sold_by' );

/**
 * Modify Post Template Markup
 * 
 * @since 0.1.1
 *
 * @param string $block_content
 * @return string
 */
function add_card_class( string $block_content ): string {
	$target_class = 'featured-products';
	$processor = new \WP_HTML_Tag_Processor( $block_content );

	// The first tag is the list. A list with the featured products class is left alone.
	if ( $processor->next_tag() && $processor->has_class( $target_class ) ) {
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

/**
 * Label a shipping rate that costs nothing as free shipping.
 *
 * @since 0.1.4
 *
 * @param \WC_Shipping_Rate[] $rates Shipping rates for the package.
 *
 * @return \WC_Shipping_Rate[] Rates, with free ones relabeled.
 */
function label_free_rates( array $rates ): array {
	$free_label = esc_attr__( 'Free Shipping', 'aldiaz-shop' );

	foreach ( $rates as $rate ) {
		if ( 0.0 === (float) $rate->get_cost() ) {
			$rate->set_label( $free_label );
		}
	}

	return $rates;
}
add_filter( 'woocommerce_package_rates', __NAMESPACE__ . '\label_free_rates' );