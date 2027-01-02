<?php
/**
 * Title: Navigation Overlay
 * Slug: aldiaz-shop/navigation-overlay
 * Categories: navigation
 * Block Types: core/template-part/navigation-overlay
 * Viewport width: 1280
 * Description: The theme’s default navigation overlay, on an inverted background. It has a centered logo, site title and tagline, and a large vertical menu.
 *
 * @package Al_Diaz_Shop
 */
?>
<!-- wp:group {
    "metadata": {
        "name": "Navigation Overlay"
    },
    "style": {
        "spacing": {
            "padding": {
                "right": "var:preset|spacing|40",
                "left": "var:preset|spacing|40",
                "top": "var:preset|spacing|40",
                "bottom": "var:preset|spacing|40"
            }
        },
        "dimensions": {
            "minHeight": "100vh"
        },
        "elements": {
            "link": {
                "color": {
                    "text": "var:preset|color|white"
                }
            }
        }
    },
    "backgroundColor": "contrast",
    "textColor": "white",
    "layout": {
        "type": "default"
    }
} -->
<div class="wp-block-group has-white-color has-contrast-background-color has-text-color has-background has-link-color"
    style="min-height:100vh;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
    <!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
    <div class="wp-block-group alignwide"
        style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
        <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
        <div class="wp-block-group"
            style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">
            <!-- wp:woocommerce/cart-link {"content":"","fontSize":"large"} /-->

            <!-- wp:navigation {"showSubmenuIcon":false,"submenuVisibility":"always","overlayMenu":"never","style":{"typography":{"lineHeight":"1"}},"fontSize":"x-large","layout":{"type":"flex","orientation":"vertical"}} /-->
        </div>
        <!-- /wp:group -->

        <!-- wp:navigation-overlay-close {"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"textColor":"white"} /-->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->