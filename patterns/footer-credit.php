<?php
/**
 * Title: Footer Credit
 * Slug: aldiaz-shop/footer-credit
 * Categories: aldiaz-shop
 * Block Types: core/template-part/footer
 */
?>
<!-- wp:columns {
	"verticalAlignment": "top",
	"metadata": {
		"patternName": "aldiaz-shop/footer-credit",
		"name": "Footer Credit"
	},
	"align": "wide",
	"className": "wp-blocks-pattern-footer-large"
} -->
<div class="wp-block-columns alignwide are-vertically-aligned-top is-not-stacked-on-mobile wp-blocks-pattern-footer-large">
	<!-- wp:column {"verticalAlignment":"top"} -->
	<div class="wp-block-column is-vertically-aligned-top">
		<!-- wp:site-title /-->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"top"} -->
	<div class="wp-block-column is-vertically-aligned-top">
		<!-- wp:navigation {"className":"main-nav","overlayMenu":"never","anchor":"main-nav--footer","layout":{"type":"flex","justifyContent":"center"}} /-->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"top"} -->
	<div class="wp-block-column is-vertically-aligned-top">
		<!-- wp:paragraph {"align":"right"} -->
		<p class="has-text-align-right">
		<?php
			printf(
				/* translators: 1: current year, 2: site name */
				esc_html__( '© %1$s %2$s', 'aldiaz-shop' ),
				esc_html( gmdate( 'Y' ) ),
				esc_html( get_bloginfo( 'name' ) )
			);
			?>
		</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
