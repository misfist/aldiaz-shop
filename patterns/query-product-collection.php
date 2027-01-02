<?php
/**
 * Title: Product Collection
 * Slug: aldiaz-shop/query-product-collection
 * Categories: aldiaz-shop, woocommerce
 * Keywords: shop, products
 * BlockTypes: core/query
 * Inserter: yes
 */
?>
<!-- wp:woocommerce/product-collection {
    "queryId": 13,
    "query": {
        "perPage": 8,
        "pages": 0,
        "offset": "1",
        "postType": "product",
        "orderBy": "random",
        "search": "",
        "exclude": [],
        "inherit": false,
        "taxQuery": [],
        "isProductCollectionBlock": true,
        "featured": false,
        "woocommerceOnSale": false,
        "woocommerceStockStatus": [
            "instock"
        ],
        "woocommerceAttributes": [],
        "woocommerceHandPickedProducts": [],
        "relatedBy": {
            "categories": true,
            "tags": true
        }
    },
    "tagName": "section",
    "displayLayout": {
        "type": "flex",
        "columns": 4,
        "shrinkColumns": true
    },
    "dimensions": {
        "widthType": "fill"
    },
    "align":"wide",
    "queryContextIncludes": [
        "collection"
    ]
} -->
<section class="wp-block-woocommerce-product-collection alignwide wp-block-query">

    <!-- wp:woocommerce/product-template -->
        <!-- wp:group {"tagName":"header","metadata":{"name":"Card Header"},"className":"card-header","layout":{"type":"default"}} -->
        <header class="wp-block-group card-header">
            <!-- wp:woocommerce/product-image {"showSaleBadge":true,"imageSizing":"thumbnail"} /-->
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

</section>