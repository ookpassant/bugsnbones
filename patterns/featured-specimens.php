<?php
/**
 * Title: Featured specimens — product grid
 * Slug: bugs-bones/featured-specimens
 * Categories: bugs-bones, posts
 * Description: A captioned row of products pulled from the shop, with a link through to everything.
 * Keywords: products, shop, featured, popular, woocommerce
 * Viewport width: 1400
 *
 * Uses the Product Collection block rather than the [products] shortcode:
 * shortcodes are expanded by the_content, which never runs for block
 * templates, so a shortcode placed here would print as literal text on the
 * front end.
 *
 * To feature particular pieces instead of best sellers, select the grid in
 * the editor and change the Product Collection block's source.
 *
 * @package BugsBones
 */

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"parchment","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-parchment-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group">

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"bb-kicker has-rule","textColor":"specimen"} -->
			<p class="bb-kicker has-rule has-specimen-color has-text-color">Most asked for</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">Pieces people keep coming back for</h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-bb-link"} -->
			<div class="wp-block-button is-style-bb-link"><a class="wp-block-button__link wp-element-button" href="/shop/">See everything</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

	</div>
	<!-- /wp:group -->

	<!-- wp:woocommerce/product-collection {"queryId":0,"query":{"perPage":8,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"popularity","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[]},"tagName":"div","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"className":"bb-product-collection"} -->
	<div class="wp-block-woocommerce-product-collection bb-product-collection">
		<!-- wp:woocommerce/product-template -->
			<!-- wp:woocommerce/product-image {"imageSizing":"thumbnail","isDescendentOfQueryLoop":true} /-->
			<!-- wp:post-title {"textAlign":"left","level":3,"isLink":true,"style":{"typography":{"fontSize":"1.0625rem","lineHeight":"1.3"},"spacing":{"margin":{"top":"1rem","bottom":"0.35rem"}}},"fontFamily":"heading"} /-->
			<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"textAlign":"left","style":{"typography":{"fontSize":"0.9375rem"}}} /-->
			<!-- wp:woocommerce/product-button {"textAlign":"left","isDescendentOfQueryLoop":true,"className":"is-style-bb-link"} /-->
		<!-- /wp:woocommerce/product-template -->
	</div>
	<!-- /wp:woocommerce/product-collection -->

</div>
<!-- /wp:group -->
