<?php
/**
 * Title: Commission a piece — call to action
 * Slug: bugs-bones/commission-cta
 * Categories: bugs-bones, call-to-action
 * Description: A split band inviting people to commission a custom frame or dome.
 * Keywords: commission, custom, bespoke, quote, contact
 * Viewport width: 1400
 *
 * @package BugsBones
 */

$bb_uri = get_template_directory_uri();
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"parchment","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-parchment-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">

	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">

		<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">

			<!-- wp:paragraph {"className":"bb-kicker has-rule","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"textColor":"specimen"} -->
			<p class="bb-kicker has-rule has-specimen-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--30)">Commissions</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">Something particular in mind?</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.125rem","lineHeight":"1.75"},"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
			<p style="margin-top:var(--wp--preset--spacing--30);font-size:1.125rem;line-height:1.75">A species that means something to you. A frame sized for an awkward alcove. A memorial piece for a pet, or a wedding gift with the date lettered on the mount.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.8"}},"textColor":"specimen"} -->
			<p class="has-specimen-color has-text-color" style="line-height:1.8">Send over the idea and you will get an honest answer: what is possible, what it would cost, and roughly how long it would take. There is no charge for asking, and no obligation after a quote.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/commissions/">Ask for a quote</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-bb-link"} -->
				<div class="wp-block-button is-style-bb-link"><a class="wp-block-button__link wp-element-button" href="mailto:boneybones10@outlook.com">Or just email</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-bb-frame"} -->
			<figure class="wp-block-image size-large is-style-bb-frame"><img src="<?php echo esc_url( $bb_uri ); ?>/assets/images/story-beetle.jpg" alt="<?php esc_attr_e( 'A green iridescent beetle mounted in a deep black frame', 'bugs-bones' ); ?>"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
