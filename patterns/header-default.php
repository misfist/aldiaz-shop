<?php
/**
 * Title: Default Header
 * Slug: aldiaz-shop/header-default
 * Categories: aldiaz-shop
 * Block Types: core/template-part/header
 */
?>
<!-- wp:group {
    "metadata": {
        "name": "Container"
    },
    "align": "wide",
    "className": "site-header__container",
    "layout": {
        "type": "flex",
        "flexWrap": "nowrap",
        "justifyContent": "space-between"
    }
} -->
<div class="wp-block-group alignwide site-header__container">
    <!-- wp:group {"metadata":{"name":"Branding"},"className":"site-branding","layout":{"type":"flex","orientation":"vertical"}} -->
    <div class="wp-block-group site-branding">
        <!-- wp:site-title /-->

        <!-- wp:site-tagline {"className":"screen-reader-text"} /-->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"metadata":{"name":"Navigation Group"},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group">
        <!-- wp:navigation {"icon":"menu","className":"main-nav","layout":{"type":"flex","flexWrap":"wrap"},"anchor":"main-nav\u002d\u002dheader"} /-->

        <!-- wp:woocommerce/mini-cart /-->
    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->