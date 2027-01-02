<?php
/**
 * Title: Large Footer
 * Slug: aldiaz-shop/footer-large
 * Categories: aldiaz-shop
 * Block Types: core/template-part/footer
 */
?>
<!-- wp:group {
    "metadata": {
        "categories": [
            "aldiaz-shop"
        ],
        "patternName": "aldiaz-shop/footer-large",
        "name": "Large Footer"
    },
    "className": "wp-blocks-pattern-footer-large",
    "align":"wide",
    "layout": {
        "type": "constrained"
    }
}} -->
<div class="wp-block-group alignwide wp-blocks-pattern-footer-large">
    <!-- wp:columns {"className":"alignwide"} -->
    <div class="wp-block-columns alignwide">
        <!-- wp:column {"verticalAlignment":"stretch","width":"20%"} -->
        <div class="wp-block-column is-vertically-aligned-stretch" style="flex-basis:20%">
            <!-- wp:site-logo /-->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column"></div>
        <!-- /wp:column -->

        <!-- wp:column {"verticalAlignment":"center","width":"30%","style":{"spacing":{"blockGap":"16px"}}} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:30%">
           <!-- wp:group {"metadata":{"name":"Navigation Group"},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
            <div class="wp-block-group">
                <!-- wp:navigation {"overlayMenu":"never","className":"main-nav","layout":{"type":"flex","flexWrap":"wrap"}} /-->

                <!-- wp:woocommerce/cart-link {"content":""} /-->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:epico/dynamic-year-block {"beforeElement":"© Copyright ","alignment":"center","displaySiteName":true,"fontSize":"small"} /-->
</div>
<!-- /wp:group -->