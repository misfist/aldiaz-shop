<?php
/**
 * Title: Featured Product
 * Slug: aldiaz-shop/query-featured-product
 * Categories: aldiaz-shop, woocommerce
 * Keywords: shop, product, featured
 * Inserter: yes
 */
?>

<!-- wp:query {
    "queryId": 1,
    "query": {
        "perPage": 1,
        "pages": 0,
        "offset": 0,
        "postType": "product",
        "order": "desc",
        "orderBy": "date",
        "author": "",
        "search": "",
        "exclude": [],
        "sticky": "",
        "inherit": false,
        "taxQuery": {
            "include": {
                "product_visibility": [
                    8
                ]
            }
        },
        "parents": [],
        "format": [],
        "align": "wide",
        "excludeCurrent": null
    },
    "metadata": {
        "name": "Featured Product"
    },
    "className": "wc-block-featured-product"
} -->
<div class="wp-block-query wc-block-featured-product alignwide">
    <!-- wp:post-template {"className":"featured-products"} -->
        <!-- wp:post-title {"isLink":true,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|0","top":"var:preset|spacing|0"}}},"fontSize":"xxx-large","__woocommerceNamespace":"woocommerce/product-title"} /-->

        <!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|0"}}}} -->
        <div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--0)">
            <!-- wp:column {"width":"33.33%"} -->
            <div class="wp-block-column" style="flex-basis:33.33%">
                <!-- wp:post-featured-image {"isLink":true,"sizeSlug":"medium"} /--></div>
            <!-- /wp:column -->

            <!-- wp:column {"width":"66.66%"} -->
            <div class="wp-block-column" style="flex-basis:66.66%">
                <!-- wp:woocommerce/product-summary {"showDescriptionIfEmpty":true,"summaryLength":80,"style":{"css":"padding-block: clamp( 0rem, ( 100vw - 48.875rem ) * 0.1, 1rem );"}} /-->

                <!-- wp:woocommerce/product-price {"fontSize":"xx-large","style":{"spacing":{"padding":{"bottom":"16px"}}}} /-->

                <!-- wp:woocommerce/product-button {"textAlign":"left"} /-->
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->
    <!-- /wp:post-template -->
</div>
<!-- /wp:query -->
