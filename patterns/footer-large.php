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
    "layout": {
        "type": "constrained"
    }
}} -->
<div class="wp-block-group wp-blocks-pattern-footer-large">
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

        <!-- wp:column {"verticalAlignment":"center","width":"20%","style":{"spacing":{"blockGap":"16px"}}} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:20%">
            <!-- wp:navigation {"ref":212,"overlayMenu":"never","style":{"spacing":{"blockGap":"10px"}},"layout":{"overlayMenu":"never","type":"flex","orientation":"horizontal","justifyContent":"space-between"}} /-->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:epico/dynamic-year-block {"beforeElement":"© Copyright ","alignment":"center","displaySiteName":true,"fontSize":"small"} /-->
</div>
<!-- /wp:group -->