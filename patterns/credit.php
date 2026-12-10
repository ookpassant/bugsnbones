<?php
/**
 * Title: Footer credit — built by Hopkins Action
 * Slug: bugs-bones/credit
 * Categories: bugs-bones
 * Description: The small, centred "Built by" mark at the very foot of the site.
 * Inserter: no
 *
 * A pattern rather than plain markup in parts/footer.html because the image
 * lives in the theme folder, and only PHP knows where that is.
 *
 * @package BugsBones
 */

?>
<!-- wp:group {"className":"bb-credit","style":{"spacing":{"blockGap":"0.6rem","margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group bb-credit" style="margin-top:var(--wp--preset--spacing--40)">
	<!-- wp:paragraph {"align":"center","className":"bb-kicker","style":{"typography":{"fontSize":"0.6875rem"},"color":{"text":"#9b9183"}}} -->
	<p class="has-text-align-center bb-kicker has-text-color" style="color:#9b9183;font-size:0.6875rem">Built by</p>
	<!-- /wp:paragraph -->

	<!-- wp:image {"width":"96px","sizeSlug":"full","linkDestination":"custom","align":"center"} -->
	<figure class="wp-block-image aligncenter size-full is-resized"><a href="https://hopkinsaction.com"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/hopkins-action.png" alt="Hopkins Action" style="width:96px"/></a></figure>
	<!-- /wp:image -->
</div>
<!-- /wp:group -->
