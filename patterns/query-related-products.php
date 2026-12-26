<?php
/**
 * Title: Shop
 * Slug: aldiaz-shop/query-related-products
 * Categories: aldiaz-shop, woocommerce
 * Keywords: shop, products
 * Inserter: yes
 */
?>

<!-- wp:group {"tagName":"section","metadata":{"name":"Related Products"},"align":"wide","className":"related-products","layout":{"type":"default"}} -->
<section class="wp-block-group alignwide related-products">
    <!-- wp:heading {"level":2} -->
    <h2 class="wp-block-heading">Related Products</h2>
    <!-- /wp:heading -->

    <!-- wp:woocommerce/product-collection {
        "queryId": 11,
        "query": {
            "perPage": 4,
            "pages": 1,
            "offset": 0,
            "postType": "product",
            "order": "asc",
            "orderBy": "title",
            "search": "",
            "exclude": [],
            "inherit": false,
            "taxQuery": {},
            "isProductCollectionBlock": true,
            "featured": false,
            "woocommerceOnSale": false,
            "woocommerceStockStatus": [
                "instock",
                "outofstock",
                "onbackorder"
            ],
            "woocommerceAttributes": [],
            "woocommerceHandPickedProducts": [],
            "relatedBy": {
                "categories": true,
                "tags": true
            },
            "productReferenceType": null
        },
        "tagName": "div",
        "displayLayout": {
            "type": "flex",
            "columns": 4,
            "shrinkColumns": true
        },
        "dimensions": {
            "widthType": "fill"
        },
        "collection": "woocommerce/product-collection/related",
        "hideControls": [
            "inherit"
        ],
        "queryContextIncludes": [
            "collection"
        ],
        "align": "wide"
    } -->
    <div class="wp-block-woocommerce-product-collection alignwide wp-block-query">

        <!-- wp:woocommerce/product-template -->
            <!-- wp:group {"tagName":"header","metadata":{"name":"Card Header"},"className":"card-header","layout":{"type":"default"}} -->
            <header class="wp-block-group card-header">
                <!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"thumbnail"} -->
                <!-- wp:woocommerce/product-sale-badge {"align":"right"} /-->
                <!-- /wp:woocommerce/product-image -->
            </header>
            <!-- /wp:group -->

            <!-- wp:group {"metadata":{"name":"Card Body"},"className":"card-body","layout":{"type":"default"}} -->
            <div class="wp-block-group card-body">
                <!-- wp:post-title {"isLink":true,"style":{"typography":{"textAlign":"center"}},"__woocommerceNamespace":"woocommerce/product-title","className":"card-title"} /-->

                <!-- wp:woocommerce/product-price {"textAlign":"center"} /-->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"tagName":"footer","metadata":{"name":"Card Actions"},"className":"card-actions","layout":{"type":"default"}} -->
            <footer class="wp-block-group card-actions">
                <!-- wp:woocommerce/product-button /-->
            </footer>
            <!-- /wp:group -->
        <!-- /wp:woocommerce/product-template -->

        <!-- wp:query-no-results -->
            <!-- wp:pattern {"slug":"aldiaz-shop/query-no-results"} /-->
        <!-- /wp:query-no-results -->

        <!-- wp:pattern {"slug":"aldiaz-shop/pagination"} /-->

    </div>
    <!-- /wp:woocommerce/product-collection -->
</secion>
<!-- /wp:group -->
