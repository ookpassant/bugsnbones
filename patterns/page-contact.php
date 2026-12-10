<?php
/**
 * Title: Page — Contact
 * Slug: bugs-bones/page-contact
 * Categories: bugs-bones, page, contact
 * Block Types: core/post-content
 * Post Types: page
 * Description: A contact page: how to get in touch, where collection happens, and the contact form.
 * Keywords: contact, email, form, enquiry, message
 * Viewport width: 1400
 *
 * The form is printed by the [bugs_bones_form] shortcode, which lives in
 * inc/enquiries.php along with its spam filtering.
 *
 * @package BugsBones
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"}}},"backgroundColor":"parchment","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-parchment-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"className":"bb-kicker has-rule","textColor":"specimen"} -->
	<p class="bb-kicker has-rule has-specimen-color has-text-color">Contact</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(2.5rem, 5vw, 4rem)"},"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
	<h1 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--30);font-size:clamp(2.5rem, 5vw, 4rem)">Ask anything.</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.25rem","lineHeight":"1.65"},"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"textColor":"specimen"} -->
	<p class="has-specimen-color has-text-color" style="margin-top:var(--wp--preset--spacing--40);font-size:1.25rem;line-height:1.65">A closer photograph, exact measurements, whether a piece would suit a particular room, or when something similar might be made again.</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"backgroundColor":"bone","layout":{"type":"constrained","contentSize":"1100px"}} -->
<div class="wp-block-group alignfull has-bone-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)">

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns">

		<!-- wp:column {"width":"40%"} -->
		<div class="wp-block-column" style="flex-basis:40%">

			<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"1.5rem"}}} -->
			<h2 class="wp-block-heading" style="font-size:1.5rem">Other ways to reach us</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"bb-kicker","style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"0.5rem"}}},"textColor":"specimen"} -->
			<p class="bb-kicker has-specimen-color has-text-color" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:0.5rem">Email</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><a href="mailto:boneybones10@outlook.com">boneybones10@outlook.com</a></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"bb-kicker","style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"0.5rem"}}},"textColor":"specimen"} -->
			<p class="bb-kicker has-specimen-color has-text-color" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:0.5rem">Social</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><a href="https://www.instagram.com/Bugsandbones_gifts">Instagram</a> · <a href="https://www.facebook.com/profile.php?id=61583899755439">Facebook</a></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"bb-kicker","style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"0.5rem"}}},"textColor":"specimen"} -->
			<p class="bb-kicker has-specimen-color has-text-color" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:0.5rem">Collection</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.7"}}} -->
			<p style="line-height:1.7">Lydney, Gloucestershire — by arrangement only. Please get in touch before travelling.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9375rem","lineHeight":"1.7"},"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"textColor":"specimen"} -->
			<p class="has-specimen-color has-text-color" style="margin-top:var(--wp--preset--spacing--40);font-size:0.9375rem;line-height:1.7">Thinking of a piece made specially? The <a href="/commissions/">commissions page</a> has a form for that.</p>
			<!-- /wp:paragraph -->

		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"60%"} -->
		<div class="wp-block-column" style="flex-basis:60%">

			<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"width":"1px","color":"#14110d1f"}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color has-white-background-color has-background" style="border-color:#14110d1f;border-width:1px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">

				<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"1.5rem"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}}} -->
				<h2 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--30);font-size:1.5rem">Send a message</h2>
				<!-- /wp:heading -->

				<!-- wp:shortcode -->
				[bugs_bones_form type="contact"]
				<!-- /wp:shortcode -->

			</div>
			<!-- /wp:group -->

		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
