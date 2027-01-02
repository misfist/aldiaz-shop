<?php
/**
 * Title: Order Confirmation Content
 * Slug: aldiaz-shop/content-order-confirmation
 * Categories: aldiaz-shop
 * Block Types: core/body
 */
?>
<!-- wp:group {
    "tagName": "main",
    "metadata": {
        "patternName": "aldiaz-shop/content-order-confirmation",
        "name": "Order Confirmation Content",
        "categories": [
            "aldiaz-shop"
        ]
    },
    "style": {
        "spacing": {
            "margin": {
                "top": "var:preset|spacing|50"
            }
        }
    },
    "layout": {
        "inherit": true,
        "type": "constrained"
    }
} -->
<main class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">
	<!-- wp:group {
		"metadata": {
			"name": "Container"
		},
		"align": "wide",
		"style": {
			"spacing": {
				"padding": {
					"right": "var:preset|spacing|50",
					"left": "var:preset|spacing|50",
					"top": "var:preset|spacing|50",
					"bottom": "var:preset|spacing|50"
				}
			}
		},
		"backgroundColor": "white",
		"layout": {
			"type": "default"
		}
	} -->
	<div class="wp-block-group alignwide has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
		<!-- wp:woocommerce/order-confirmation-status {"fontSize":"large"} /-->

		<!-- wp:woocommerce/order-confirmation-summary /-->

		<!-- wp:woocommerce/order-confirmation-totals-wrapper {"align":"wide"} /-->

		<!-- wp:woocommerce/order-confirmation-downloads-wrapper {"align":"wide"} /-->

		<!-- wp:columns {"align":"wide","className":"wc-block-order-confirmation-address-wrapper"} -->
		<div class="wp-block-columns alignwide wc-block-order-confirmation-address-wrapper"><!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:woocommerce/order-confirmation-shipping-wrapper {"align":"wide"} /-->
			</div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:woocommerce/order-confirmation-billing-wrapper {"align":"wide"} /-->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->

		<!-- wp:woocommerce/order-confirmation-additional-fields-wrapper {"align":"wide"} /-->

		<!-- wp:woocommerce/order-confirmation-additional-information /-->
	</div>
	<!-- /wp:group -->
</main>
<!-- /wp:group -->