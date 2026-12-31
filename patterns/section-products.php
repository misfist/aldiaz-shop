<?php
/**
 * Title: Products Section
 * Slug: aldiaz-shop/section-products
 * Categories: aldiaz-shop, woocommerce
 * Keywords: shop, product, featured
 * BlockTypes: core/content
 * Inserter: yes
 */
?>

<!-- wp:group {"metadata":{"name":"Collection Header"},"align":"full","className":"product-collection-section-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull product-collection-section-header">
    <!-- wp:group {"metadata":{"name":"Collection Header Container"},"align":"full","backgroundColor":"contrast","layout":{"type":"constrained"}} -->
    <div class="wp-block-group alignfull has-contrast-background-color has-background">
        <!-- wp:group {"metadata":{"name":"Heading/Link"},"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
        <div class="wp-block-group alignwide">
            <!-- wp:heading {"align":"wide","fontSize":"xx-large"} -->
            <h2 class="wp-block-heading alignwide has-xx-large-font-size"><?php esc_html_e( 'More Merch', 'aldiaz-shop' ); ?></h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase"}},"fontSize":"large","fontFamily":"heading"} -->
            <p class="has-heading-font-family has-large-font-size" style="text-transform:uppercase"><a href="<?php echo get_post_type_archive_link( 'product' ); ?>" data-type="page" data-id="6"><?php esc_html_e( 'Shop All', 'aldiaz-shop' ); ?></a></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"aldiaz-shop/query-product-collection"} /-->