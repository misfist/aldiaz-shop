<?php
/**
 * Title: Shop
 * Slug: aldiaz-shop/query-products
 * Categories: aldiaz-shop, woocommerce
 * Keywords: shop, products
 * Inserter: yes
 */
?>

<!-- wp:woocommerce/product-filters {"align":"wide"} -->
<div class="wp-block-woocommerce-product-filters alignwide wc-block-product-filters">
    <!-- wp:woocommerce/product-filter-taxonomy {"displayStyle":"woocommerce/product-filter-chips"} -->
    <div class="wp-block-woocommerce-product-filter-taxonomy">
        <!-- wp:woocommerce/product-filter-chips -->
        <div class="wp-block-woocommerce-product-filter-chips wc-block-product-filter-chips"></div>
        <!-- /wp:woocommerce/product-filter-chips -->
    </div>
    <!-- /wp:woocommerce/product-filter-taxonomy -->
</div>
<!-- /wp:woocommerce/product-filters -->

<!-- wp:woocommerce/product-collection {
    "queryId": 0,
    "query": {
        "woocommerceAttributes": [],
        "woocommerceStockStatus": [
            "instock",
            "outofstock",
            "onbackorder"
        ],
        "taxQuery": [],
        "isProductCollectionBlock": true,
        "perPage": 10,
        "pages": 0,
        "offset": 0,
        "postType": "product",
        "order": "asc",
        "orderBy": "title",
        "author": "",
        "search": "",
        "exclude": [],
        "sticky": "",
        "inherit": true
    },
    "tagName": "div",
    "dimensions": {
        "widthType": "fill",
        "fixedWidth": ""
    },
    "displayLayout": {
        "type": "flex",
        "columns": 3,
        "shrinkColumns": true
    },
    "convertedFromProducts": false,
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
