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

/**
 * Add the author's slug to the post classes of a product.
 *
 * The author of a product is its vendor.
 *
 * @since 0.1.4
 *
 * @param string[] $classes Classes for the post element.
 * @param string[] $class   Additional classes passed to get_post_class().
 * @param int      $post_id Post ID.
 *
 * @return string[] Post classes.
 */
function add_vendor_slug_post_class( array $classes, array $class, int $post_id ): array {
	$post_type    = 'product';
	$class_prefix = 'vendor-';

	if ( $post_type !== get_post_type( $post_id ) ) {
		return $classes;
	}

	$author_id = (int) get_post_field( 'post_author', $post_id );
	$shop_slug = get_the_author_meta( 'pv_shop_slug', $author_id );

	if ( '' === $shop_slug ) {
		return $classes;
	}

	$classes[] = $class_prefix . sanitize_html_class( $shop_slug );

	return $classes;
}
add_filter( 'post_class', __NAMESPACE__ . '\add_vendor_slug_post_class', 10, 3 );

/**
 * Unhook the plugin's loop "Sold By" for products whose author is not a vendor.
 *
 * Runs before the plugin's callback for each product in the loop. The
 * callback is removed first, then added back only for a vendor's product, so
 * one product does not change the next.
 *
 * @since 0.1.5
 *
 * @return void
 */
function toggle_loop_sold_by(): void {
	$hook       = 'woocommerce_after_shop_loop_item';
	$callback   = array( 'WCV_Vendor_Shop', 'template_loop_sold_by' );
	$priority   = 9;
	$option_key = 'wcvendors_display_label_sold_by_enable';

	if ( 'yes' !== get_option( $option_key, 'no' ) ) {
		return;
	}

	remove_action( $hook, $callback, $priority );

	$vendor_id = (int) get_post_field( 'post_author', get_the_ID() );

	if ( class_exists( '\WCV_Vendors' ) && \WCV_Vendors::is_vendor( $vendor_id ) ) {
		add_action( $hook, $callback, $priority );
	}
}
add_action( 'woocommerce_after_shop_loop_item', __NAMESPACE__ . '\toggle_loop_sold_by', 1 );

/**
 * Give a legacy product grid item the markup of a Product Collection item.
 *
 * Builds the card: the image in the header, the title and price in the body,
 * and the button in the footer. The price, rating and button keep the legacy
 * markup WooCommerce builds for them. The image is built here, so the link
 * can sit inside its container.
 *
 * @since 0.1.7
 *
 * @param string      $html    Product grid item HTML.
 * @param object      $data    Parts of the item: permalink, image, title, rating, price, badge and button.
 * @param \WC_Product $product Product object.
 *
 * @return string The item as a card.
 */
function modify_product_grid_item_html( string $html, object $data, \WC_Product $product ): string {
	$item_classes = implode( ' ', wc_get_product_class( array( 'wc-block-product', 'card' ), $product ) );
	$permalink    = esc_url( $product->get_permalink() );
	$image        = $product->get_image( 'thumbnail', array( 'alt' => $product->get_name() ) );

	// The badge, image, rating, price and button are HTML WooCommerce has already escaped.
	// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped
	ob_start();
	?>
	<li class="<?php echo esc_attr( $item_classes ); ?>">
		<header class="wp-block-group card-header">
			<?php echo $data->badge; ?>
			<?php // The legacy image is empty when the block hides it. ?>
			<?php if ( '' !== $data->image ) : ?>
				<div class="wc-block-grid__product-image">
					<a href="<?php echo $permalink; ?>"><?php echo $image; ?></a>
				</div>
			<?php endif; ?>
		</header>
		<div class="wp-block-group card-body">
			<?php // The legacy title is empty when the block hides it. ?>
			<?php if ( '' !== $data->title ) : ?>
				<h2 class="card-title wp-block-post-title has-text-align-center">
					<a href="<?php echo $permalink; ?>"><?php echo wp_kses_post( $product->get_title() ); ?></a>
				</h2>
			<?php endif; ?>
			<?php echo $data->rating; ?>
			<?php echo $data->price; ?>
		</div>
		<footer class="wp-block-group card-actions">
			<?php echo $data->button; ?>
		</footer>
	</li>
	<?php
	$item = ob_get_contents();
	ob_end_clean();
	// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped

	return $item;
}
add_filter( 'woocommerce_blocks_product_grid_item_html', __NAMESPACE__ . '\modify_product_grid_item_html', 10, 3 );