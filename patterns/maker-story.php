<?php
/**
 * Title: Maker's story — image and text
 * Slug: bugs-bones/maker-story
 * Categories: bugs-bones, text
 * Description: A photograph beside a short piece about who makes the work and where.
 * Keywords: about, story, maker, studio
 * Viewport width: 1400
 *
 * @package BugsBones
 */

$bb_uri = get_template_directory_uri();
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"bone","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-bone-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">

	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">

		<!-- wp:column {"verticalAlignment":"center","width":"46%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:46%">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-bb-frame","style":{"color":{"duotone":"unset"}}} -->
			<figure class="wp-block-image size-large is-style-bb-frame"><img src="<?php echo esc_url( $bb_uri ); ?>/assets/images/story-dome.jpg" alt="<?php esc_attr_e( 'A large glass dome holding an autumnal arrangement of butterflies', 'bugs-bones' ); ?>"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"54%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:54%">

			<!-- wp:paragraph {"className":"bb-kicker has-rule","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"textColor":"specimen"} -->
			<p class="bb-kicker has-rule has-specimen-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--30)">Made in Lydney</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">Most people walk past these. We stop and look.</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.125rem","lineHeight":"1.75"},"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
			<p style="margin-top:var(--wp--preset--spacing--30);font-size:1.125rem;line-height:1.75">A moth on a windowsill. A fox tooth found on a walk in the Forest. The wing of a butterfly that finished its short life weeks ago. On their own they get swept up and forgotten.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.8"}},"textColor":"specimen"} -->
			<p class="has-specimen-color has-text-color" style="line-height:1.8">Bugs &amp; Bones is a small workshop in Lydney, Gloucestershire. Every specimen is relaxed, set and pinned by hand, then mounted on cotton rag and sealed behind glass — the same way a museum would do it, at a size that fits on a bookshelf. Nothing is mass-produced, and no two pieces come out quite the same.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.8"}},"textColor":"specimen"} -->
			<p class="has-specimen-color has-text-color" style="line-height:1.8">The work goes to people furnishing a first flat, to teachers building a nature table, and to anyone who has ever picked up a dead beetle to look at it properly before putting it down again.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
			<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/about/">Read the full story</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
